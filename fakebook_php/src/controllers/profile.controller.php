<?php

require_once ROOT_PATH . '/src/models/account.model.php';
require_once ROOT_PATH . '/src/models/publi.model.php';
require_once ROOT_PATH . '/src/models/friendship.model.php';

class ProfileController {
    public static function mountProfile() {
        $profile = AccountModel::getBy($_GET['id'], 'id');
        $isEditable = false;
        $postList = PubliModel::getById($_GET['id']);
        $friendshipStatus = FriendshipModel::getFriendshipStatus($_GET['id']);
        if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $_GET['id']) $isEditable = true;

        if($_SERVER['REQUEST_METHOD'] == 'POST' ) {
            if(isset($_POST['editProfileForm'])) {
                $data = [
                    'email' => $_POST['email'],
                    'name' => $_POST['name']
                ];

                $result = AccountModel::update($_GET['id'], $data);

                if(isset($result['success'])) {
                    header('Location: index.php?p=perfil&id=' . $_GET['id']);
                } else {
                    CustomAlerts::showErrors($result['error'], $result['message']);
                }
            }

            if(isset($_POST['editPasswordForm'])) {
                $data = [
                    'password' => $_POST['password'],
                    'password_confirmation' => $_POST['password_confirmation']
                ];

                $result = AccountModel::updatePassword($_GET['id'], $data);

                if(isset($result['success'])) {
                    header('Location: index.php?p=perfil&id=' . $_GET['id']);
                } else {
                    CustomAlerts::showErrors($result['error'], $result['message']);
                }
            }
            
            if(isset($_POST['send_invitation'])) {
                $data = [
                    'requester_id' => $_SESSION['user_id'],
                    'receiver_id' => $_POST['friend_id'],
                    'status' => 'pending'
                ];

                $result = FriendshipModel::create($_POST['friend_id']);

                if(isset($result['success'])) {
                    header('Location: index.php?p=perfil&id=' . $_GET['id']);
                } else {
                    CustomAlerts::showErrors($result['error'], $result['message']);
                }
            }

            if(isset($_POST['response_invitation'])) {
                
                if(isset($_POST['friend_accept'])) {
                    $result = FriendshipModel::acept($_POST['friend_id']);
                } else {
                    $result = FriendshipModel::reject($_POST['friend_id']);
                }

                if(isset($result['success'])) {
                    header('Location: index.php?p=perfil&id=' . $_GET['id']);
                } else {
                    CustomAlerts::showErrors($result['error'], $result['message']);
                }
            }
        }

        require_once ROOT_PATH . '/src/views/pages/profile.php';
    }
}