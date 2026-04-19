<?php
require_once "db.php";

$result = $conn->query("SELECT * FROM products ORDER BY id ASC");

$xml = new SimpleXMLElement("<inventory/>");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $product = $xml->addChild("product");
        $product->addChild("id", (string) $row["id"]);
        $product->addChild("product_name", htmlspecialchars($row["product_name"]));
        $product->addChild("category", htmlspecialchars($row["category"]));
        $product->addChild("quantity", (string) $row["quantity"]);
        $product->addChild("price", (string) $row["price"]);
    }
}

header("Content-Type: application/xml");
header("Content-Disposition: attachment; filename=inventory.xml");
echo $xml->asXML();
exit();
?>
