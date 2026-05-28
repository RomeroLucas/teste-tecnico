<?php
require_once __DIR__ . '/../config.php';

$api = new ApiClient('http://localhost:5047/api/Account/login', [
    'Content-Type: application/json',
    'Authorization: Bearer secret'
]);

$response = $api->post([
    'email' => 'lucas@mail.com',
    'password' => '123'
]);

if(isset($response['success'])) {
    $_SESSION['auth_token'] = $response['data']['token'];
    $_SESSION['user_id'] = $response['data']['account_id'];
}

echo json_encode($response);