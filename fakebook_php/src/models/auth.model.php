<?php

class AuthModel {
    public static function login(array $data) {
        $pdo = Database::getInstance();
        try {
            $sql = "SELECT * FROM accounts WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':email' => $data['email'],
            ]);
            $result = $stmt->fetchAll();
    
            if(count($result) > 0) {
                $result = reset($result);
                if(Crypto::validadte_password($data['password'], $result['password'])) {
                    $newToken = Crypto::generateToken();
        
                    $sql = "UPDATE accounts SET token = :token WHERE id = :id";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':token' => $newToken['hash'],
                        ':id' => $result['id']
                    ]);
                    $result_token = $stmt->rowCount();
        
                    if($result_token > 0) {
                        return [
                            'success' => true,
                            'user_id' => $result['id'],
                            'auth_token' => $newToken['token']
                        ];
                    } else {
                        return [
                            'error' => true,
                            'message' => 'Erro ao atualizar o token'
                        ];
                    }
                } else {
                    return [
                        'error' => true,
                        'message' => 'Senha incorreta'
                    ];
                }
            } else {
                return [
                    'error' => true,
                    'message' => 'Nenhum usuário encontrado comm esse email.'
                ];
            }

        } catch (PDOException $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }

    public static function validateToken() {
        $pdo = Database::getInstance();
        $sql = "SELECT * FROM accounts WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $_SESSION['user_id']]);
        $result = $stmt->fetchAll();

        if($result) {
            $result = reset($result);
            return [
                'success' => true,
                'token' => $result['token'],
                'id' => $result['id']
            ];
        } else {
            return [
                'error' => true,
                'message' => 'Usuário não encontrado'
            ];
        }
    }
}