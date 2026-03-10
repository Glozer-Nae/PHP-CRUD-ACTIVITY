<?php
require 'db.php';
require 'functions.php';

//validate ID from get
$id = validateId($_GET['id']);

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id"); //wrong table name, user instead of transactions
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

//check if data exists
if (!$data) {
    die("Record not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item  = htmlspecialchars(trim($_POST['item']));
    $price = $_POST['price'];
    $quantity   = $_POST['quantity'];
    //validate inputs
    if (!validatePositiveNumber($price)) {
        die("Error: Price must not be negative.");
    }
    if (!validatePositiveNumber($quantity)) {
        die("Error: Quantity must not be negative.");
    }
    //compute total
    $total = computeTotal($price, $quantity);

    //query to update record //found an error in the query which is the quantity name, it should be quantity instead of qty
    $sql = "UPDATE transactions
            SET item=:item, price=:price, quantity=:quantity, total=:total 
            WHERE id=:id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':item'  => $item,
        ':price' => $price,
        ':quantity'   => $quantity,
        ':total' => $total,
        ':id'    => $id
    ]);

    redirectTo("read.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h4 class="mb-0">Edit Transaction</h4>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Item</label>
                    <input type="text" name="item" class="form-control"
                           value="<?= htmlspecialchars($data['item']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Price</label>
                    <input type="number" step="0.01" name="price" class="form-control"
                           value="<?= htmlspecialchars($data['price']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Quantity</label>
                    <input type="number" name="quantity" class="form-control"
                           value="<?= htmlspecialchars($data['quantity']) ?>" required>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <button type="submit" class="btn btn-warning">Update</button>
                    <a href="read.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>