<?php
// ============================================================
// app/Core/Model.php
// This is the BASE (parent) Model
// ALL other models "extend" this one
//
// SIMPLE EXPLANATION:
// This class handles ALL database communication.
// Every model that extends this can talk to the database.
// ============================================================

class Model {
    
    // The database connection shared by all models
    protected $db;
    
    // The table name this model works with
    // Each child model sets this: protected $table = 'users';
    protected $table;
    
    public function __construct() {
        // Get the single database connection we set up in database.php
        $this->db = Database::getInstance();
    }
    
    // -------------------------------------------------------
    // findAll()
    // Gets ALL rows from the table
    // Example: $users = $userModel->findAll();
    // Returns: array of all rows
    // -------------------------------------------------------
    public function findAll($orderBy = 'id DESC') {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY {$orderBy}");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // -------------------------------------------------------
    // findById($id)
    // Gets ONE row by its ID
    // Example: $user = $userModel->findById(5);
    // -------------------------------------------------------
    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // -------------------------------------------------------
    // findBy($column, $value)
    // Gets rows where a column equals a value
    // Example: $user = $userModel->findBy('email', 'john@email.com');
    // -------------------------------------------------------
    public function findBy($column, $value) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$column} = ?");
        $stmt->execute([$value]);
        return $stmt->fetch();
    }
    
    // -------------------------------------------------------
    // findAllBy($column, $value)
    // Gets ALL rows where column equals value
    // -------------------------------------------------------
    public function findAllBy($column, $value) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$column} = ? ORDER BY id DESC");
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }
    
    // -------------------------------------------------------
    // create($data)
    // Inserts a new row into the table
    // Example: $userModel->create(['name' => 'John', 'email' => 'j@j.com']);
    // Returns: the ID of the new row
    // -------------------------------------------------------
    public function create($data) {
        // Build SQL from the data array keys
        // ['name' => 'John', 'email' => 'j@j.com']
        // Becomes: INSERT INTO users (name, email) VALUES (?, ?)
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(array_values($data));
        
        return $this->db->lastInsertId(); // Return the new row's ID
    }
    
    // -------------------------------------------------------
    // update($id, $data)
    // Updates a row by its ID
    // Example: $userModel->update(5, ['name' => 'Jane']);
    // -------------------------------------------------------
    public function update($id, $data) {
        // Build "name = ?, email = ?" part of SQL
        $setParts = array_map(fn($col) => "{$col} = ?", array_keys($data));
        $setString = implode(', ', $setParts);
        
        $sql = "UPDATE {$this->table} SET {$setString} WHERE id = ?";
        $values = array_values($data);
        $values[] = $id; // Add ID at the end for WHERE clause
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($values);
    }
    
    // -------------------------------------------------------
    // delete($id)
    // Deletes a row by ID
    // Example: $userModel->delete(5);
    // -------------------------------------------------------
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    // -------------------------------------------------------
    // count()
    // Counts total rows in the table
    // -------------------------------------------------------
    public function count() {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table}");
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    // -------------------------------------------------------
    // countBy($column, $value)
    // Counts rows matching a condition
    // -------------------------------------------------------
    public function countBy($column, $value) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE {$column} = ?");
        $stmt->execute([$value]);
        $result = $stmt->fetch();
        return $result['total'];
    }
    
    // -------------------------------------------------------
    // query($sql, $params)
    // Run a custom SQL query
    // Use this when the above methods aren't enough
    // -------------------------------------------------------
    public function query($sql, $params = []) {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
