<?php

class AccountModel {
    public static function create($data) {
        $pdo = Database::getInstance();
        $sql = "INSERT INTO accounts (email, password, name, created_at, updated_at) VALUES (:email, :password, :name, :created_at, :updated_at)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':email' => $data['email'],
            ':password' => Crypto::encrypt($data['password']),
            ':name' => $data['name'],
            ':created_at' => date('Y-m-d H:i:s'),
            ':updated_at' => date('Y-m-d H:i:s')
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
    }

    public static function getByEmail($email) {
        $pdo = Database::getInstance();
        try {
            $sql = "SELECT * FROM accounts WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $result = $stmt->fetch();
            
            if($result) {
                return [
                    'success' => true,
                    'data' => $result
                ];
            } else {
                return [
                    'error' => true,
                    'message' => 'Nenhum registro encontrado com este email'
                ];
            }
        } catch (PDOException $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }

    public static function getBy($value, $label) {
        $pdo = Database::getInstance();
        try {
            $sql = "SELECT * FROM accounts WHERE $label = :value";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':value' => $value]);
            $result = $stmt->fetchAll();
            
            if(count($result) > 0) {
                return [
                    'success' => true,
                    'data' => $result
                ];
            } else {
                return [
                    'error' => true,
                    'message' => 'Nenhum registro encontrado nos parâmetros de pesquisa'
                ];
            }
            
        } catch (PDOException $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }

    public static function getByActivity($limit, $offset = 0) {
        $pdo = Database::getInstance();
        $limit = intval($limit);
        try {
            $sql = "
                SELECT 
                    id,
                    name,
                    updated_at
                FROM accounts
                ORDER BY updated_at DESC
                LIMIT :limit OFFSET :offset
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll();

            return [
                'success' => true,
                'data' => $result
            ];
        } catch (PDOException $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }

    public static function update($id, $data) {
        $pdo = Database::getInstance();
        try {
            $sql = "UPDATE accounts SET email = :email, name = :name WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':email' => $data['email'],
                ':name' => $data['name'],
                ':id' => $id
            ]);
    
            return [
                'success' => true,
                'data' => $stmt->rowCount()
            ];
        } catch (PDOException $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }

    public static function updatePassword($id, $data) {
        $pdo = Database::getInstance();
        try {
            $sql = "UPDATE accounts SET password = :password WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':password' => Crypto::encrypt($data['password']),
                ':id' => $id
            ]);

            return [
                'success' => true,
                'data' => $stmt->rowCount()
            ];
        } catch (PDOException $e) {
            return [
                'error' => true,
                'message' => $e->getMessage()
            ];
        }
    }

    public function delete($id) {
        $pdo = Database::getInstance();
        $sql = "DELETE FROM accounts WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount();
    }
}