<?php
namespace App\Core;

use App\Models\User;
use App\Models\AdminUser;

class Auth {
    public static function attempt($email, $password, $guard = 'user') {
        $model = $guard === 'admin' ? new AdminUser() : new User();
        $user = $model->findByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            Session::set($guard . '_id', $user['id']);
            return true;
        }
        return false;
    }

    public static function check($guard = 'user') {
        return Session::get($guard . '_id') !== null;
    }

    public static function user($guard = 'user') {
        $id = Session::get($guard . '_id');
        if (!$id) return null;

        $model = $guard === 'admin' ? new AdminUser() : new User();
        return $model->find($id);
    }

    public static function logout($guard = 'user') {
        Session::remove($guard . '_id');
    }
}
?>