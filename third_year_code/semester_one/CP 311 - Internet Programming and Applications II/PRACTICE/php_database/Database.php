<?php
// Slide 31 - Example: Database.php
// A reusable connection. Other files use it like this:
//     require_once "Database.php";
//     $database = new Database();
//     $conn = $database->connect();

class Database {
    private $host = "localhost";
    private $dbname = "college_db";
    private $username = "root";
    private $password = "";

    public function connect() {
        $conn = new PDO(
            "mysql:host=$this->host;dbname=$this->dbname;charset=utf8mb4",
            $this->username,
            $this->password
        );
        $conn->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
        return $conn;
    }
}
?>
