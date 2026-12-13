<?php

namespace App\Controllers;

use App\Models\LoginModel;
use CodeIgniter\API\ResponseTrait;
use Firebase\JWT\JWT;

class Login extends BaseController
{
    use ResponseTrait;

    /*public function index()
    {
        $loginModel = new LoginModel();

        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        //$user = $loginModel->where('loginname', $username)->first();
        $user = $loginModel->getByLoginname($username);
        if (sizeof($user) == 0) {
            return $this->respond(['error' => 'Invalid username or password.'], 401);
        }

        if(is_null($user)) {
            return $this->respond(['error' => 'Invalid username or password.'], 401);
        }

        $pwd_verify = password_verify($password, $user[0]['pwd_hash']);

        if(!$pwd_verify) {
            return $this->respond(['error' => 'Invalid username or password.'], 401);
        }

        //$key = getenv('JWT_SECRET');
        $key = $_ENV['JWT_SECRET'];
        $iat = time(); // current timestamp value
        $exp = $iat + getenv('JWT_EXPIRATION');

        $payload = array(
            "iss" => "My Company",
            "aud" => "tp",
            "sub" => "auth",
            "iat" => $iat, //Time the JWT issued at
            "exp" => $exp, // Expiration time of token
            "username" => $user[0]['loginname'],
            "userrole" => $user[0]['role'],
        );

        $token = JWT::encode($payload, $key, 'HS256');

        $response = [
            'message' => 'Login Succesful',
            'token' => $token
        ];

        return $this->respond($response, 200);
    }*/

    public function getUserInfo() {
        $loginModel = new LoginModel();
        $id = trim((string) $this->request->getVar('id'));
        $info = $loginModel->getUserInfo($id);
        if ($info === null) {
            return $this->respond(['message' => 'User not found'], 404);
        }
        return $this->respond(['userInfo' => $info], 200);
    }

}




