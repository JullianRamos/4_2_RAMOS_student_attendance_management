<?php
require_once __DIR__ . '/../dbConfig.php';

class Database {
    protected $pdo;
    protected $table;
    
    // Make PDO accessible to all classes
    public function getPdo() {
        return $this->pdo;
    }

    public function __construct($table) {
        global $pdo;  // Use the PDO connection from dbConfig.php
        $this->pdo = $pdo;
        $this->table = $table;
    }
    

    // Create
    public function create($data) {
        $columns = implode(", ", array_keys($data));
        $placeholders = ":" . implode(", :", array_keys($data));
        
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute($data);
    }

    // Read (single record)
    public function read($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Read All
    public function readAll() {
        $stmt = $this->pdo->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Update
    public function update($id, $data) {
        $setPart = [];
        foreach ($data as $key => $value) {
            $setPart[] = "$key = :$key";
        }
        $setPart = implode(", ", $setPart);
        
        $sql = "UPDATE {$this->table} SET $setPart WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->pdo->prepare($sql);
        
        return $stmt->execute($data);
    }

    // Delete
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
?>
