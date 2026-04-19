<?php
require_once "db.php";

header("Content-Type: application/json");

$products = [];
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            "id" => (int) $row["id"],
            "product_name" => $row["product_name"],
            "category" => $row["category"],
            "quantity" => (int) $row["quantity"],
            "price" => (float) $row["price"]
        ];
    }
}

echo json_encode($products, JSON_PRETTY_PRINT);
exit();
?>
