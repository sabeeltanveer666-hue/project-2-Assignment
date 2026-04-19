<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $productName = trim($_POST["product_name"]);
    $category = trim($_POST["category"]);
    $quantity = (int) $_POST["quantity"];
    $price = (float) $_POST["price"];

    if ($productName === "" || $category === "") {
        header("Location: index.php?msg=Please fill all fields");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO products (product_name, category, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssid", $productName, $category, $quantity, $price);

    if ($stmt->execute()) {
        header("Location: index.php?msg=Product added successfully");
        exit();
    }

    header("Location: index.php?msg=Could not add product");
    exit();
}

header("Location: index.php");
exit();
?>
