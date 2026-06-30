<?php
class Category {
    private $conn;
    private $tableName = 'categories';

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function getAll(){
        $sql = "SELECT c.*, COUNT(b.id) AS post_count
                FROM {$this->tableName} c
                LEFT JOIN blogs b ON b.category_id = c.id
                GROUP BY c.id
                ORDER BY c.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id){
        $sql = "SELECT * FROM {$this->tableName} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function slugExists(string $slug, int $excludeId = 0): bool {
        $sql = "SELECT id FROM {$this->tableName} WHERE slug = :slug AND id != :excludeId";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':slug', $slug);
        $stmt->bindParam(':excludeId', $excludeId, PDO::PARAM_INT);
        $stmt->execute();
        return (bool) $stmt->fetch();
    }

    public function create(string $name, string $slug){
        $sql = "INSERT INTO {$this->tableName} (name, slug) VALUES (:name, :slug)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':slug', $slug);
        return $stmt->execute();
    }

    public function update(int $id, string $name, string $slug){
        $sql = "UPDATE {$this->tableName} SET name = :name, slug = :slug WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':slug', $slug);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete(int $id){
        $sql = "DELETE FROM {$this->tableName} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getTotalCount(): int {
        $sql = "SELECT COUNT(*) FROM {$this->tableName}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function findBySlug(string $slug): array|false {
    $sql = "SELECT * FROM {$this->tableName} WHERE slug = :slug LIMIT 1";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':slug', $slug);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}
