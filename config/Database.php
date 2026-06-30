<?php
class Database {
    private const PDO_OPTIONS = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    private ?PDO $conn = null;

    public function __construct()
    {
        $this->connect();
    }

    private function connect(): void{
        $config = require __DIR__ . '/config.php';
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
        try{
            $this->conn = new PDO(
                $dsn,
                $config['user'],
                $config['password'],
                self::PDO_OPTIONS
            );
        }catch(PDOException $e) {
            throw new PDOException("Connection Failed" . $e->getMessage());
        }
    }

    public function getConnection(): ?PDO {
        if($this->conn instanceof PDO){
            return $this->conn;
        }
        
        return $this->conn;
    }
}