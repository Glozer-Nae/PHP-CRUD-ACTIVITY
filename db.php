<?php 
$host = "localhost";
$dbname = "pdo_transactions"; //kulang ug s
$username = "root";
$password = "";
 
 
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // the error was the db variable which is undefined. The correct is pdo, which is the variable we created for the PDO connection.
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

?>