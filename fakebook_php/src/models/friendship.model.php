<?php

class FriendshipModel {
    public static function create($id) {
        $pdo = Database::getInstance();
        try {
            $sql = "INSERT INTO friendships (requester_id, receiver_id, status) VALUES (:requester_id, :receiver_id, 'pending')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':requester_id' => $_SESSION['user_id'],
                ':receiver_id' => $id
            ]);
    
            if($stmt->rowCount() > 0) {
                return [
                    'success' => true,
                    'inserted_id' => $pdo->lastInsertId()
                ];
            } else {
                return [
                    'error' => true,
                    'message' => 'Erro ao inserir o registro'
                ];
            }
        } catch (PDOException $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }

    public static function acept($id) {
        $pdo = Database::getInstance();
        try {
            $sql = "UPDATE friendships SET status = 'accepted' WHERE requester_id = :requester_id AND receiver_id = :receiver_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':requester_id' => $id,
                ':receiver_id' => $_SESSION['user_id']
            ]);
    
            if($stmt->rowCount() > 0) {
                return [
                    'success' => true,
                    'inserted_id' => $pdo->lastInsertId()
                ];
            } else {
                return [
                    'error' => true,
                    'message' => 'Erro ao inserir o registro'
                ];
            }
        } catch (PDOException $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }

    public static function reject($id) {
        $pdo = Database::getInstance();
        try {
            $sql = "UPDATE friendships SET status = 'rejected' WHERE requester_id = :requester_id AND receiver_id = :receiver_id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':requester_id' => $id,
                ':receiver_id' => $_SESSION['user_id']
            ]);
    
            if($stmt->rowCount() > 0) {
                return [
                    'success' => true,
                    'inserted_id' => $pdo->lastInsertId()
                ];
            } else {
                return [
                    'error' => true,
                    'message' => 'Erro ao inserir o registro'
                ];
            }
        } catch (PDOException $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }

    public static function getFriendshipStatus($id) {
        $pdo = Database::getInstance();
        try {
            $sql = "
                SELECT 
                    *
                FROM friendships
                WHERE 
                    (requester_id = :user_id AND receiver_id = :id) 
                    OR
                    (requester_id = :id AND receiver_id = :user_id);
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id, ':user_id' => $_SESSION['user_id']]);
            $result = $stmt->fetchAll();
            
            if(count($result) > 0) {
                return [
                    'success' => true,
                    'data' => $result
                ];
            } else {
                return [
                    'error' => true,
                    'message' => 'Nenhum pedido de amizade solicitado'
                ];
            }

        } catch (PDOException $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }
}