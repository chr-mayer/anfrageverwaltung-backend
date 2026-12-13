<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginModel extends Model
{
    protected $DBGroup              = 'default';
    protected $table                = 'frontend_users';
    protected $primaryKey           = 'id';
    protected $useAutoIncrement     = true;
    protected $insertID             = 0;
    protected $returnType           = 'array';
    protected $useSoftDeletes       = false;
    protected $protectFields        = true;
    protected $allowedFields        = ['loginname', 'pwd_hash', 'id_user_role'];

    // Dates
    protected $useTimestamps        = true;
    protected $dateFormat           = 'datetime';
    protected $createdField         = 'date_created';
    protected $updatedField         = 'date_updated';
    //protected $deletedField         = 'date_deleted';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks       = true;
    protected $beforeInsert         = [];
    protected $afterInsert          = [];
    protected $beforeUpdate         = [];
    protected $afterUpdate          = [];
    protected $beforeFind           = [];
    protected $afterFind            = [];
    protected $beforeDelete         = [];
    protected $afterDelete          = [];

    /*public function getIdUserrole($id_login)
    {
        return $this->select('id_user_role')
            ->where(['id' => $id_login])
            ->first();
    }*/

    /*public function getByLoginname($loginname)
    {
        $sql = "select frontend_users.id as id, loginname, pwd_hash, role from frontend_users
                                 join user_roles on user_roles.id = frontend_users.id_user_role
                                 where frontend_users.disabled = 0
                                 and loginname != 'Datenimport'
                                 and loginname = ?";

        $db = db_connect();
        $res = $db->query($sql, array($loginname));
        return $res->getResultArray()[0];
    }*/

    public function getUserInfo($id_shield)
    {
        if ($id_shield == null) return null;
        $sql = "select frontend_users.id as id_feuser, frontend_users.id_shield as id_shield, shield_users.username as username, frontend_users.vorname as vorname, frontend_users.nachname as nachname, frontend_users.email as email 
from frontend_users join shield_users
on frontend_users.id_shield = shield_users.id 
where frontend_users.id_shield = ?";

        $db = db_connect();
        $res = $db->query($sql, array($id_shield));
        return $res->getResultArray()[0];
    }


/*    public function loginnameExists($loginname)
    {
        return $this->select('id')
            ->where(['loginname' => $loginname])
            ->first() == null ? false : true;
    }*/

    public function getUserInfoByIdFeUser($id_feuser)
    {
        if ($id_feuser == null) return null;
        $sql = "select frontend_users.id as id_feuser, frontend_users.id_shield as id_shield, shield_users.username as username, frontend_users.vorname as vorname, frontend_users.nachname as nachname, frontend_users.email as email 
from frontend_users join shield_users
on frontend_users.id_shield = shield_users.id 
where frontend_users.id = ?";
        $db = db_connect();
        $res = $db->query($sql, array($id_feuser));
        return $res->getResultArray() == null ? null : $res->getResultArray()[0];
    }

    public function addUser($id_shield, $username, $vorname, $nachname, $email, $beschreibung)
    {
        $db = db_connect();
        $sql = "insert into frontend_users (id_shield, loginname, vorname, nachname, email, beschreibung) values (?, ?, ?, ?, ?, ?)";
        $res = $db->query($sql, array($id_shield, $username, $vorname, $nachname, $email, $beschreibung));
        return $res;
    }


}