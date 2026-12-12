<?php
// Slide 14 - Method 3: PDO (PHP Data Objects)
// PDO can connect to many database systems, MySQLi only to MySQL.

try {
    $conn = new PDO(
        "mysql:host=localhost;dbname=college_db",
        "root",
        ""
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    echo "Database connected successfully.";
} catch (PDOException $e) {
    echo "Connection failed.";
}
?>
