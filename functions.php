<?php
// Function 1: Validate number (reject negatives)
function validatePositiveNumber($value) {
    return is_numeric($value) && $value >= 0;
}

// Function 2: Compute total
function computeTotal($price, $quantity) {
    return $price * $quantity;
}

// Function 3: Redirect
function redirectTo($page) {
    header("Location: $page");
    exit();
}

function validateId($id) {
    $id = filter_var($id, FILTER_VALIDATE_INT);
    if (!$id || $id <= 0) {
        die("Error: Invalid record ID.");
    }
    return $id;
}
?>

