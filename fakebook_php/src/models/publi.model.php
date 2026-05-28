<?php

class PubliModel {
    public static function create(array $data) {
        $pdo = Database::getInstance();
        try {
            $sql = "INSERT INTO publications (account_id, content) VALUES (:account_id, :content)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':account_id' => $data['account_id'],
                ':content' => $data['content'],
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

    public static function getById($id) {
        $pdo = Database::getInstance();
        try {
            $sql = "
                SELECT 
                    p.id AS publication_id,
                    p.content,
                    p.created_at AS publication_date,
                    a.name AS author_name,
                    a.email AS author_email
                FROM publications p
                INNER JOIN accounts a ON p.account_id = a.id
                WHERE p.account_id = :id
            ";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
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

    public function update($id, $data) {
        $pdo = Database::getInstance();
        $sql = "UPDATE publi SET description = :description, image = :image, updated_at = :updated_at WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':description' => $data['description'],
            ':image' => $data['image'],
            ':updated_at' => date('Y-m-d H:i:s'),
            ':id' => $id
        ]);

        return $stmt->rowCount();
    }

    public function delete($id) {
        $pdo = Database::getInstance();
        $sql = "DELETE FROM publi WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount();
    }
}