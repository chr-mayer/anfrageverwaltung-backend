<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\JwtService;
use App\Models\LoginModel;
use App\Models\RefreshTokenModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Models\UserModel;
use DateInterval;
use DateTime;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Shield\Entities\User;


class AuthController extends BaseController
{
    use ResponseTrait;
    //protected Authentication $auth;
    protected RefreshTokenModel $refreshTokens;
    protected JwtService $jwt;
    protected int $refreshTokenExpirationDays;

    public function __construct()
    {
        //$this->auth          = service('authentication');
        $this->refreshTokens = new RefreshTokenModel();
        $this->jwt           = new JwtService();
        $this->refreshTokenExpirationDays = getenv('REFRESHTOKEN_EXPIRATION_DAYS');
    }

    private function ensureAdmin()
    {
        $user = $this->request->user ?? null;

        if (! $user) {
            return $this->response->setStatusCode(401)
                ->setJSON(['message' => 'Unauthorized']);
        }

        if (! in_array('admin', $user->getGroups() ?? [], true)) {
            return $this->response->setStatusCode(403)
                ->setJSON(['message' => 'Forbidden']);
        }

        return null;
    }

    /**
     * POST /auth/login
     * Body: { loginnmme, password }
     * Throttler: 5/min/IP, Reset on success
     */
    public function login()
    {
        $throttler = service('throttler');
        $ip        = $this->request->getIPAddress();

        // IP für Cache/Throttler säubern (nur a–z, A–Z, 0–9, _)
        $safeIp      = preg_replace('/[^0-9a-zA-Z_]/', '_', $ip);
        $throttleKey = 'auth_login_' . $safeIp;

        // 5 Versuche pro Minute pro IP
        if (! $throttler->check($throttleKey, 5, MINUTE)) {
            return $this->response->setStatusCode(429)
                ->setJSON(['message' => 'Too many login attempts. Please try again later.']);
        }

        // Falls noch ein User in der Session ist, zuerst sauber ausloggen
        if (auth()->loggedIn()) {
            auth()->logout();
            service('session')->regenerate(true);
        }

        $data     = $this->request->getJSON(true) ?? $this->request->getPost();
        $username    = $data['username']    ?? null;
        $password = $data['password'] ?? null;

        if (! $username || ! $password) {
            return $this->response->setStatusCode(400)
                ->setJSON(['message' => 'Email and password are required.']);
        }

        if (! auth()->attempt(['username' => $username, 'password' => $password])) {
            return $this->response->setStatusCode(401)
                ->setJSON(['message' => 'Invalid credentials.']);
        }

        $user = auth()->user();
        if (! $user) {
            return $this->response->setStatusCode(401)
                ->setJSON(['message' => 'Invalid credentials.']);
        }

        //$throttler->reset($throttleKey);  // falls vorhanden

        $accessToken = $this->jwt->generateAccessToken($user);

        // ab hier dein vorhandener Refresh-Token- und Cookie-Code unverändert
        $refreshPlain = bin2hex(random_bytes(64));
        $refreshHash  = hash('sha256', $refreshPlain);

        $refreshTTL = 60 * 60 * 24 * $this->refreshTokenExpirationDays;
        $expiresAt  = (new DateTime())->add(new DateInterval('PT'.$refreshTTL.'S'));

        $this->refreshTokens->insert([
            'user_id'    => $user->id,
            'token_hash' => $refreshHash,
            'expires_at' => $expiresAt->format('Y-m-d H:i:s'),
        ]);

        $this->response->setCookie(
            'refresh_token',
            $refreshPlain,
            $refreshTTL, // expire timestamp
            '',                         // domain
            '/',                        // path
            '',                         // prefix
            true,                       // secure
            true,                       // httpOnly
            'Lax'                       // sameSite
        );

        return $this->response->setStatusCode(200)
            ->setJSON([
                'access_token' => $accessToken,
                'token_type'   => 'Bearer',
                'expires_in'   => getenv('JWT_EXPIRATION') ?: 900,
                'user'         => [
                    'id_shield'    => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                ],
            ]);
    }


    /**
     * POST /auth/refresh
     * Refresh Token Rotation + 30s Grace Period
     * Throttler: 10/min/IP
     */
    public function refresh()
    {
        $throttler = service('throttler');
        $ip        = $this->request->getIPAddress();

        // IP für Cache/Throttler säubern (nur a–z, A–Z, 0–9, _)
        $safeIp      = preg_replace('/[^0-9a-zA-Z_]/', '_', $ip);
        $throttleKey = 'auth_login_' . $safeIp;

        if (! $throttler->check($throttleKey, 10, MINUTE)) {
            return $this->response->setStatusCode(429)
                ->setJSON(['message' => 'Too many refresh attempts. Please try again later.']);
        }

        $refreshPlain = $this->request->getCookie('refresh_token');

        if (! $refreshPlain) {
            return $this->response->setStatusCode(401)
                ->setJSON(['message' => 'Missing refresh token.']);
        }

        $tokenRow = $this->refreshTokens->findValidToken($refreshPlain);

        if (! $tokenRow) {
            return $this->response->setStatusCode(401)
                ->setJSON(['message' => 'Invalid or expired refresh token.']);
        }

        // User laden
        $user = (new UserModel())->find($tokenRow['user_id'] ?? 0);
        if (! $user) {
            return $this->response->setStatusCode(401)
                ->setJSON(['message' => 'User not found.']);
        }

        // Alten Token mit Grace-Periode von 30 Sekunden "revoken"
        $now         = new DateTime();
        $gracePeriod = 30;
        $graceUntil  = (clone $now)->add(new DateInterval('PT'.$gracePeriod.'S'));

        $this->refreshTokens->update($tokenRow['id'], [
            'revoked_at'  => $now->format('Y-m-d H:i:s'),
            'grace_until' => $graceUntil->format('Y-m-d H:i:s'),
        ]);

        // Neuen Refresh-Token generieren
        $newRefreshPlain = bin2hex(random_bytes(64));
        $newRefreshHash  = hash('sha256', $newRefreshPlain);

        $refreshTTL   = 60 * 60 * 24 * $this->refreshTokenExpirationDays; // 7 Tage
        $expiresAt    = (clone $now)->add(new DateInterval('PT'.$refreshTTL.'S'));

        $this->refreshTokens->insert([
            'user_id'    => $user->id,
            'token_hash' => $newRefreshHash,
            'expires_at' => $expiresAt->format('Y-m-d H:i:s'),
        ]);

        // Neuen Access-Token erstellen
        $accessToken = $this->jwt->generateAccessToken($user);

        // Cookie aktualisieren
        $cookieOptions = [
            'expires'  => $expiresAt->getTimestamp(),
            'path'     => '/',
            'domain'   => '',
            'secure'   => true,
            'httponly' => true,
            'samesite' => 'Lax',
        ];

        $this->response->setCookie(
            'refresh_token',
            $newRefreshPlain,
            $refreshTTL, // expire timestamp
            '',                         // domain
            '/',                        // path
            '',                         // prefix
            true,                       // secure
            true,                       // httpOnly
            'Lax'                       // sameSite
        );

        return $this->response->setStatusCode(200)
            ->setJSON([
                'access_token' => $accessToken,
                'token_type'   => 'Bearer',
                'expires_in'   => getenv('JWT_EXPIRATION') ?: 900,
            ]);
    }

    /**
     * POST /auth/logout
     * Löscht Refresh-Token aus DB und Cookie.
     */
    public function logout()
    {
        $refreshPlain = $this->request->getCookie('refresh_token');

        if ($refreshPlain) {
            $hash = hash('sha256', $refreshPlain);
            $now  = date('Y-m-d H:i:s');

            $this->refreshTokens
                ->where('token_hash', $hash)
                ->set([
                    'revoked_at'  => $now,
                    'grace_until' => $now,
                ])
                ->update();
        }

        // Cookie löschen
        $this->response->deleteCookie('refresh_token', '', '/');

        return $this->response->setStatusCode(200)
            ->setJSON(['message' => 'Logged out']);
    }

    public function me()
    {
        // User wurde vom JwtAuthFilter gesetzt
        $user = $this->request->user ?? null;

        if (! $user) {
            return $this->response->setStatusCode(401)
                ->setJSON(['message' => 'Unauthorized']);
        }

        return $this->response->setStatusCode(200)
            ->setJSON([
                'id_shield'    => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'roles' => $user->getGroups(),
            ]);
    }

    public function disableUser($id_feuser) {
        $users = auth()->getProvider();
        $loginModel = new LoginModel;
        $userInfo = $loginModel->getUserInfoByIdFeUser($id_feuser);
        if ($userInfo == null) return $this->response->setStatusCode(404)
            ->setJSON(['message' => 'User not found']);
        $id_shield = $userInfo['id_shield'];
        if ($id_shield == null) return $this->response->setStatusCode(404)
            ->setJSON(['message' => 'User not found']);
        $user = $users->findById($id_shield);
        $isBanned = $user->isBanned();
        if ($isBanned) return $this->response->setStatusCode(404)
            ->setJSON(['message' => 'User is already disabled']);
        $user->ban();
        return $this->response->setStatusCode(200)
            ->setJSON(['success' => [
                'isBanned' => $user->isBanned(),
                'id_feuser' => $id_feuser,
                'id_shield' => $id_shield,
                'username' => $userInfo['username'],
                'vorname' => $userInfo['vorname'],
                'nachname' => $userInfo['nachname'],
                'email' => $userInfo['email']
            ]]);

        return $this->respond($response, 200);

    }

    public function enableUser($id_feuser) {
        $users = auth()->getProvider();
        $loginModel = new LoginModel;
        $userInfo = $loginModel->getUserInfoByIdFeUser($id_feuser);
        if ($userInfo == null) return $this->response->setStatusCode(404)
            ->setJSON(['message' => 'User not found']);
        $id_shield = $userInfo['id_shield'];
        if ($id_shield == null) return $this->response->setStatusCode(404)
            ->setJSON(['message' => 'User not found']);
        $user = $users->findById($id_shield);
        $isBanned = $user->isBanned();
        if (!$isBanned) return $this->response->setStatusCode(404)
            ->setJSON(['message' => 'User is already enabled']);
        $user->unBan();
        return $this->response->setStatusCode(200)
            ->setJSON(['success' => [
                'isBanned' => $user->isBanned(),
                'id_feuser' => $id_feuser,
                'id_shield' => $id_shield,
                'username' => $userInfo['username'],
                'vorname' => $userInfo['vorname'],
                'nachname' => $userInfo['nachname'],
                'email' => $userInfo['email']
            ]]);
    }

    public function setPassword() {
        $id_feuser = trim($this->request->getVar('id_feuser'));
        $password = trim($this->request->getVar('password'));

        $users = auth()->getProvider();
        $loginModel = new LoginModel;
        $userInfo = $loginModel->getUserInfoByIdFeUser($id_feuser);
        if ($userInfo == null) return $this->response->setStatusCode(404)
            ->setJSON(['message' => 'User not found']);
        $id_shield = $userInfo['id_shield'];
        if ($id_shield == null) return $this->response->setStatusCode(404)
            ->setJSON(['message' => 'User not found']);
        $user = $users->findById($id_shield);
        $user->setPassword($password);
        $users->save($user);
        return $this->response->setStatusCode(200)
            ->setJSON([
                'message' => 'password changed '
            ]);
    }


    public function addUser() {
        $loginModel = new LoginModel;

        $username = trim($this->request->getVar('username'));
        $password = trim($this->request->getVar('password'));
        $email = trim($this->request->getVar('email'));
        $vorname = trim($this->request->getVar('vorname'));
        $nachname = trim($this->request->getVar('nachname'));
        $beschreibung = trim($this->request->getVar('beschreibung'));

        $users = auth()->getProvider();
        $user = new User([
            'username' => $username,
            'email'    => $email,
            'password' => $password,
            ]);
        $users->save($user);
        $id_shield = $users->getInsertID();
        $user = $users->findById($id_shield);
        $users->addToDefaultGroup($user);

        $loginModel->addUser($id_shield, $username, $vorname, $nachname, $email, $beschreibung);

        return $this->response->setStatusCode(200)
            ->setJSON([
                'message' => 'user has been added',
                'id_shield' => $id_shield
            ]);
    }

    public function listUsers()
    {
        $adminCheck = $this->ensureAdmin();
        if ($adminCheck !== null) {
            return $adminCheck;
        }

        $db = db_connect();
        $sql = "select
                    frontend_users.id as id_feuser,
                    frontend_users.id_shield as id_shield,
                    shield_users.username as username,
                    frontend_users.vorname as vorname,
                    frontend_users.nachname as nachname,
                    frontend_users.email as email,
                    frontend_users.beschreibung as beschreibung,
                    shield_users.status as status,
                    shield_users.status_message as status_message,
                    shield_users.active as active
                from frontend_users
                join shield_users on frontend_users.id_shield = shield_users.id
                order by shield_users.username asc";

        $rows = $db->query($sql)->getResultArray();
        $users = auth()->getProvider();

        $result = array_map(static function ($row) use ($users) {
            $shieldUser = $users->findById($row['id_shield']);
            $row['groups'] = $shieldUser ? ($shieldUser->getGroups() ?? []) : [];
            $row['is_banned'] = $shieldUser ? $shieldUser->isBanned() : false;
            return $row;
        }, $rows);

        return $this->response->setStatusCode(200)
            ->setJSON(['users' => $result]);
    }

    public function changeName()
    {
        $adminCheck = $this->ensureAdmin();
        if ($adminCheck !== null) {
            return $adminCheck;
        }

        $id_feuser = trim($this->request->getVar('id_feuser'));
        $username = trim($this->request->getVar('username'));

        if ($id_feuser === '' || $username === '') {
            return $this->response->setStatusCode(400)
                ->setJSON(['message' => 'id_feuser and username are required']);
        }

        $loginModel = new LoginModel();
        $userInfo = $loginModel->getUserInfoByIdFeUser($id_feuser);

        if ($userInfo == null || empty($userInfo['id_shield'])) {
            return $this->response->setStatusCode(404)
                ->setJSON(['message' => 'User not found']);
        }

        $users = auth()->getProvider();
        $user = $users->findById($userInfo['id_shield']);

        if (! $user) {
            return $this->response->setStatusCode(404)
                ->setJSON(['message' => 'Shield user not found']);
        }

        $user->username = $username;
        $users->save($user);

        db_connect()
            ->table('frontend_users')
            ->where('id', $id_feuser)
            ->update(['loginname' => $username]);

        return $this->response->setStatusCode(200)
            ->setJSON(['message' => 'username changed']);
    }

    public function changeEmail()
    {
        $adminCheck = $this->ensureAdmin();
        if ($adminCheck !== null) {
            return $adminCheck;
        }

        $id_feuser = trim($this->request->getVar('id_feuser'));
        $email = trim($this->request->getVar('email'));

        if ($id_feuser === '' || $email === '') {
            return $this->response->setStatusCode(400)
                ->setJSON(['message' => 'id_feuser and email are required']);
        }

        $loginModel = new LoginModel();
        $userInfo = $loginModel->getUserInfoByIdFeUser($id_feuser);

        if ($userInfo == null || empty($userInfo['id_shield'])) {
            return $this->response->setStatusCode(404)
                ->setJSON(['message' => 'User not found']);
        }

        $users = auth()->getProvider();
        $user = $users->findById($userInfo['id_shield']);

        if (! $user) {
            return $this->response->setStatusCode(404)
                ->setJSON(['message' => 'Shield user not found']);
        }

        $user->email = $email;
        $users->save($user);

        db_connect()
            ->table('frontend_users')
            ->where('id', $id_feuser)
            ->update(['email' => $email]);

        return $this->response->setStatusCode(200)
            ->setJSON(['message' => 'email changed']);
    }

    public function deleteUser()
    {
        $adminCheck = $this->ensureAdmin();
        if ($adminCheck !== null) {
            return $adminCheck;
        }

        $id_feuser = trim($this->request->getVar('id_feuser'));

        if ($id_feuser === '') {
            return $this->response->setStatusCode(400)
                ->setJSON(['message' => 'id_feuser is required']);
        }

        $loginModel = new LoginModel();
        $userInfo = $loginModel->getUserInfoByIdFeUser($id_feuser);

        if ($userInfo == null || empty($userInfo['id_shield'])) {
            return $this->response->setStatusCode(404)
                ->setJSON(['message' => 'User not found']);
        }

        db_connect()->table('frontend_users')->where('id', $id_feuser)->delete();
        (new UserModel())->delete($userInfo['id_shield']);

        return $this->response->setStatusCode(200)
            ->setJSON(['message' => 'user deleted']);
    }

    public function addGroup()
    {
        $adminCheck = $this->ensureAdmin();
        if ($adminCheck !== null) {
            return $adminCheck;
        }

        $id_feuser = trim($this->request->getVar('id_feuser'));
        $group = trim($this->request->getVar('group'));

        if ($id_feuser === '' || $group === '') {
            return $this->response->setStatusCode(400)
                ->setJSON(['message' => 'id_feuser and group are required']);
        }

        $loginModel = new LoginModel();
        $userInfo = $loginModel->getUserInfoByIdFeUser($id_feuser);

        if ($userInfo == null || empty($userInfo['id_shield'])) {
            return $this->response->setStatusCode(404)
                ->setJSON(['message' => 'User not found']);
        }

        $users = auth()->getProvider();
        $user = $users->findById($userInfo['id_shield']);

        if (! $user) {
            return $this->response->setStatusCode(404)
                ->setJSON(['message' => 'Shield user not found']);
        }

        $user->addGroup($group);

        return $this->response->setStatusCode(200)
            ->setJSON([
                'message' => 'group added',
                'groups' => $user->getGroups(),
            ]);
    }

    public function removeGroup()
    {
        $adminCheck = $this->ensureAdmin();
        if ($adminCheck !== null) {
            return $adminCheck;
        }

        $id_feuser = trim($this->request->getVar('id_feuser'));
        $group = trim($this->request->getVar('group'));

        if ($id_feuser === '' || $group === '') {
            return $this->response->setStatusCode(400)
                ->setJSON(['message' => 'id_feuser and group are required']);
        }

        $loginModel = new LoginModel();
        $userInfo = $loginModel->getUserInfoByIdFeUser($id_feuser);

        if ($userInfo == null || empty($userInfo['id_shield'])) {
            return $this->response->setStatusCode(404)
                ->setJSON(['message' => 'User not found']);
        }

        $users = auth()->getProvider();
        $user = $users->findById($userInfo['id_shield']);

        if (! $user) {
            return $this->response->setStatusCode(404)
                ->setJSON(['message' => 'Shield user not found']);
        }

        $user->removeGroup($group);

        return $this->response->setStatusCode(200)
            ->setJSON([
                'message' => 'group removed',
                'groups' => $user->getGroups(),
            ]);
    }
}
