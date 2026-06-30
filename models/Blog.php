<?php
class Blog
{
    private $conn;
    private $tableName = 'blogs';

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAll(string $status = '', int $limit = 0, int $offset = 0): array
    {
        $sql = "SELECT b.*, u.name AS author_name, c.name AS category_name
                FROM {$this->tableName} b
                LEFT JOIN users u ON u.id = b.user_id
                LEFT JOIN categories c ON c.id = b.category_id";

        $params = [];
        if (!empty($status)) {
            $sql .= " WHERE b.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY b.created_at DESC";

        if ($limit > 0) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->conn->prepare($sql);

        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }

        if ($limit > 0) {
            $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): array|false
    {
        $sql = "SELECT b.*, u.name AS author_name, c.name AS category_name
                FROM {$this->tableName} b
                LEFT JOIN users u ON u.id = b.user_id
                LEFT JOIN categories c ON c.id = b.category_id
                WHERE b.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatus(int $id, string $status)
    {
        $sql = "UPDATE {$this->tableName} SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete(int $id)
    {
        $sql = "DELETE FROM {$this->tableName} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function countByStatus(string $status): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->tableName} WHERE status = :status";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getTotalCount(): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->tableName}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getByAuthor(int $userId, string $status = ''): array
    {
        $sql = "SELECT b.*, c.name AS category_name
                FROM {$this->tableName} b
                LEFT JOIN categories c ON c.id = b.category_id
                WHERE b.user_id = :userId";

        if (!empty($status)) {
            $sql .= " AND b.status = :status";
        }

        $sql .= " ORDER BY b.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);

        if (!empty($status)) {
            $stmt->bindParam(':status', $status);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countByAuthorAndStatus(int $userId, string $status): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->tableName}
                WHERE user_id = :userId AND status = :status";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function create(int $userId, int $categoryId, string $title, string $excerpt, string $content, string $thumbnail, string $status): bool
    {
        $slug = $this->generateSlug($title);

        $sql = "INSERT INTO {$this->tableName}
                (user_id, category_id, title, slug, excerpt, content, thumbnail, status)
            VALUES
                (:userId, :categoryId, :title, :slug, :excerpt, :content, :thumbnail, :status)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':userId',     $userId,     PDO::PARAM_INT);
        $stmt->bindParam(':categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->bindParam(':title',      $title);
        $stmt->bindParam(':slug',       $slug);
        $stmt->bindParam(':excerpt',    $excerpt);
        $stmt->bindParam(':content',    $content);
        $stmt->bindParam(':thumbnail',  $thumbnail);
        $stmt->bindParam(':status',     $status);
        return $stmt->execute();
    }

    public function update(int $id, int $userId, int $categoryId, string $title, string $excerpt, string $content, string $thumbnail, string $status): bool
    {
        $slug = $this->generateSlug($title, $id);

        $sql = "UPDATE {$this->tableName}
            SET category_id = :categoryId,
                title       = :title,
                slug        = :slug,
                excerpt     = :excerpt,
                content     = :content,
                thumbnail   = :thumbnail,
                status      = :status
            WHERE id = :id AND user_id = :userId";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->bindParam(':title',      $title);
        $stmt->bindParam(':slug',       $slug);
        $stmt->bindParam(':excerpt',    $excerpt);
        $stmt->bindParam(':content',    $content);
        $stmt->bindParam(':thumbnail',  $thumbnail);
        $stmt->bindParam(':status',     $status);
        $stmt->bindParam(':id',         $id,         PDO::PARAM_INT);
        $stmt->bindParam(':userId',     $userId,     PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteByAuthor(int $id, int $userId): bool
    {
        $sql = "DELETE FROM {$this->tableName} WHERE id = :id AND user_id = :userId";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id',     $id,     PDO::PARAM_INT);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function belongsToAuthor(int $id, int $userId): bool
    {
        $sql = "SELECT id FROM {$this->tableName} WHERE id = :id AND user_id = :userId";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id',     $id,     PDO::PARAM_INT);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return (bool) $stmt->fetch();
    }

    public function getByCategorySlug(string $slug, int $limit, int $offset): array
    {
        $sql = "SELECT b.*, u.name AS author_name, c.name AS category_name
            FROM {$this->tableName} b
            JOIN users u ON u.id = b.user_id
            JOIN categories c ON c.id = b.category_id
            WHERE b.status = 'approved' AND c.slug = :slug
            ORDER BY b.created_at DESC
            LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':slug', $slug);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countByCategorySlug(string $slug): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->tableName} b
            JOIN categories c ON c.id = b.category_id
            WHERE b.status = 'approved' AND c.slug = :slug";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':slug', $slug);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getApprovedByAuthor(int $authorId, int $limit, int $offset): array
    {
        $sql = "SELECT b.*, c.name AS category_name
            FROM {$this->tableName} b
            JOIN categories c ON c.id = b.category_id
            WHERE b.status = 'approved' AND b.user_id = :author_id
            ORDER BY b.created_at DESC
            LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':author_id', $authorId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countApprovedByAuthor(int $authorId): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->tableName}
            WHERE status = 'approved' AND user_id = :author_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':author_id', $authorId, PDO::PARAM_INT);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function searchBlogs(string $q): array
    {
        $like = '%' . $q . '%';
        $sql  = "SELECT b.*, u.name AS author_name, c.name AS category_name
             FROM {$this->tableName} b
             JOIN users u ON u.id = b.user_id
             JOIN categories c ON c.id = b.category_id
             WHERE b.status = 'approved'
               AND (
                   b.title          LIKE :q1
                OR b.excerpt        LIKE :q2
                OR u.name           LIKE :q3
                OR c.name           LIKE :q4
               )
             ORDER BY b.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':q1', $like);
        $stmt->bindParam(':q2', $like);
        $stmt->bindParam(':q3', $like);
        $stmt->bindParam(':q4', $like);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function generateSlug(string $title, int $excludeId = 0): string
    {
        // Convert title to lowercase, replace spaces/special chars with hyphens
        $slug = strtolower(trim($title));
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);   // remove non-alphanumeric
        $slug = preg_replace('/[\s-]+/', '-', $slug);          // collapse spaces/hyphens
        $slug = trim($slug, '-');

        // Check uniqueness — append counter if slug already exists
        $base    = $slug;
        $counter = 2;

        while ($this->slugExistsInBlogs($slug, $excludeId)) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function slugExistsInBlogs(string $slug, int $excludeId = 0): bool
    {
        $sql = "SELECT id FROM {$this->tableName} WHERE slug = :slug AND id != :excludeId";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':slug',      $slug);
        $stmt->bindParam(':excludeId', $excludeId, PDO::PARAM_INT);
        $stmt->execute();
        return (bool) $stmt->fetch();
    }
}
