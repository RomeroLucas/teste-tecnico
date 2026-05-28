<?php 
require_once 'config.php';

$controllerMap = [
    'login' => ['auth', 'account'],
    'register' => ['auth', 'account'],
    'dashboard' => ['auth', 'dashboard'],
    'perfil' => ['auth', 'profile'],
    'logout' => ['auth']
];

$page = $_GET['p'] ?? 'login';

if(isset($controllerMap[$page])) {
    foreach($controllerMap[$page] as $controller) {
        require_once ROOT_PATH . '/src/controllers/' . $controller . '.controller.php';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fakebook - php</title>
    <link rel="stylesheet" href="_css/global.css">
    <link rel="stylesheet" href="_css/forms.css">
    <link rel="stylesheet" href="_css/posts.css">
    <link rel="stylesheet" href="_css/people_list.css">
</head>
<body>
    <div id='ajax-container'></div>
    <?php require_once ROOT_PATH . '/src/views/header.php'; ?>
    <?php 
        if(!isset($_GET['p'])) {
            if(isset($_SESSION['auth_token'])) {
                $auth = new AuthController();
                $auth->validateToken();
            }
            header('Location: index.php?p=login');
        }

        switch($_GET['p']) {
            case 'login':
                AccountController::mountLogin();
                break;
            case 'register':
                AccountController::mountRegister();
                break;
            case 'dashboard':
                AuthController::validateToken();
                DashboardController::mountDash();
                break;
            case 'perfil':
                ProfileController::mountProfile();
                break;
            case 'logout':
                AuthController::logout();
                break;
            default:
                include_once ROOT_PATH . '/src/views/pages/not_found.php';
                break;
        }
    ?>

    <script src="_js/ajax.js"></script>
</body>
</html>