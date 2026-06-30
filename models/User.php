<?php
class User {
    private $conn;
    private $tableName = "users";

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function create(string $name, string $email, string $password) {
        $sql = "INSERT INTO {$this->tableName} (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password);
        return $stmt->execute();
    }

    public function findByEmail(string $email){
        $sql = "SELECT * FROM {$this->tableName} WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): array|false {
    $sql = "SELECT * FROM {$this->tableName} WHERE id = :id";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function countByRole(string $role): int {
        $sql = "SELECT COUNT(*) FROM {$this->tableName} WHERE role = :role";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':role', $role);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getAllAuthors(): array {
        $sql = "SELECT u.id, u.name, u.email, u.created_at,
                    COUNT(b.id)                                      AS total_count,
                    SUM(b.status = 'approved')                       AS approved_count,
                    SUM(b.status = 'pending')                        AS pending_count
                FROM {$this->tableName} u
                LEFT JOIN blogs b ON b.user_id = u.id
                WHERE u.role = 'author'
                GROUP BY u.id
                ORDER BY total_count DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}