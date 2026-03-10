<?php
require 'db.php';
require 'functions.php'; 

//validate ID from GET
$id = validateId($_GET['id']);

$stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);

// ✅ Redirect using function
redirectTo("read.php");
?>