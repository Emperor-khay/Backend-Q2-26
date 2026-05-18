<?php

$host = "localhost";
$username = "root";
$password = "*MySQL*";
$port = 3306;
$db_name = "backend_class";


// Establish database connection
try {
  $conn = new PDO("mysql:host=$host;dbname=$db_name;port=$port;", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  echo "Dabase Connected Successfully";
} catch(PDOException $e) {
  die("Could not connect. " . $e->getMessage());
}

try{
    $sql = 
    "CREATE TABLE students(
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
    ";
    $conn->exec($sql);
    echo "Table created successfull!";
} catch (PDOException $error) {
    die("Connection error".$error->getMessage());
}