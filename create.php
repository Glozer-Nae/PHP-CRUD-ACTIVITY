<?php
require 'db.php';
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {        
    $item  = htmlspecialchars(trim($_POST['item']), ENT_QUOTES, 'UTF-8');
    $price = $_POST['price'];
    $quantity   = $_POST['quantity'];
    //validate inputs
    if (!validatePositiveNumber($price)) {
        die("Error: Price must not be negative.");
    }
    if (!validatePositiveNumber($quantity)) {
        die("Error: Quantity must not be negative.");
    }

    $total = computeTotal($price, $quantity);

    $sql = "INSERT INTO transactions (item, price, quantity, total)
            VALUES (:item, :price, :quantity, :total)";  

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':item'  => $item,
        ':price' => $price,
        ':quantity'   => $quantity,
        ':total' => $total
    ]);

    redirectTo("read.php");

}                                                  
?>