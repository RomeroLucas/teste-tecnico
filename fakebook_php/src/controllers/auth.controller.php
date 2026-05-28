<?php
require_once ROOT_PATH . '/src/models/auth.model.php';

class AuthController {
    public static function logout() {
        unset($_SESSION['auth_token']);
        unset($_SESSION['user_id']);
        header('Location: index.php?p=login');
    }

    public static function validateToken() {
        if(isset($_SESSION['auth_token'])) {
            $result = AuthModel::validateToken();
            if(isset($result['success'])) {
                if(Crypto::validateToken($_SESSION['auth_token'], $result['token'])) {
                    return;
                } else {
                    header('Location: index.php?p=login');
                }
            } 
        } else {
            header('Location: index.php?p=login');
        }
    }
}