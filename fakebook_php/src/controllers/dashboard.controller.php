<?php
include_once ROOT_PATH . '/src/models/publi.model.php';
include_once ROOT_PATH . '/src/models/account.model.php';

class DashboardController {
    public static function mountDash() {
        if(isset($_SESSION['auth_token'])) {
            AuthController::validateToken();
            $postList = PubliModel::getById($_SESSION['user_id']);
            $accountList = AccountModel::getByActivity(50);

            if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['publiForm'])) {
                $data = [
                    'account_id' => $_SESSION['user_id'],
                    'content' => $_POST['description'],
                    'image' => $_FILES['image']['tmp_name']
                ];

                $result = PubliModel::create($data);

                if($result['success']) {
                    header('Location: index.php?p=dashboard');
                } else {
                    CustomAlerts::showErrors($result['error'], $result['message']);
                }
            }

            require_once ROOT_PATH . '/src/views/pages/dash.php';
        }
    }
}