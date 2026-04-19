<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_FILES["xml_file"])) {
    header("Location: index.php?msg=Please upload an XML file");
    exit();
}

if ($_FILES["xml_file"]["error"] !== 0) {
    header("Location: index.php?msg=There was a problem uploading the file");
    exit();
}

$xmlFile = $_FILES["xml_file"]["tmp_name"];
$xmlData = simplexml_load_file($xmlFile);

if ($xmlData === false) {
    header("Location: index.php?msg=Invalid XML file");
    exit();
}

foreach ($xmlData->product as $product) {
    $productName = trim((string) $product->product_name);
    $category = trim((string) $product->category);
    $quantity = (int) $product->quantity;
    $price = (float) $product->price;

    if ($productName === "" || $category === "") {
        continue;
    }

    $stmt = $conn->prepare("INSERT INTO products (product_name, category, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssid", $productName, $category, $quantity, $price);
    $stmt->execute();
}

header("Location: index.php?msg=XML imported successfully");
exit();
?>
