<?php 
require_once ROOT_PATH . '/src/models/account.model.php';


class AccountController {
    public static function mountLogin() {

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            if(isset($_POST['email']) && isset($_POST['password'])) {
                $data = [
                    'email' => $_POST['email'],
                    'password' => $_POST['password']
                ];

                $result = AuthModel::login($data);

                if(isset($result['success'])) {
                    $_SESSION['auth_token'] = $result['auth_token'];
                    $_SESSION['user_id'] = $result['user_id'];
                    header('Location: index.php?p=dashboard');
                } else {
                    CustomAlerts::showErrors($result['error'], $result['message']);
                }

            } else {
                CustomAlerts::showErrors(true, 'Preencha todos os campos');
            }
        }
        require_once ROOT_PATH . '/src/views/pages/login.php';
    }

    public static function mountRegister() {

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'email' => $_POST['email'],
                'password' => $_POST['password'],
                'name' => $_POST['name']
            ];

            $result = AccountModel::create($data);

            if($result['success']) {
                header('Location: index.php?p=login');
            }
            if($result['error']) {
                CustomAlerts::showErrors($result['error'], $result['message']);
            }
        }

        require_once ROOT_PATH . '/src/views/pages/register.php';
    }    
}