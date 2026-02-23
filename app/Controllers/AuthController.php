<?php
require_once __DIR__ . '/../Models/User.php';

class AuthController{
    public static function register($data) {
        return User::create($data['name'], $data['email'], $data['password']);
    }
    public static function login($data) {
        $user = User::findByEmail($data['email']);

        if ($user && password_verify($data['password'], $user['password'])) {
            $_SESSION['user'] = $user['id'];
            return true;
        }

        return false;
    }

}