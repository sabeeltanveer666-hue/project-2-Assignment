<?php
require_once "db.php";

$totalProducts = 0;
$lowStockCount = 0;
$message = "";

$countResult = $conn->query("SELECT COUNT(*) AS total FROM products");
if ($countResult && $row = $countResult->fetch_assoc()) {
    $totalProducts = (int) $row["total"];
}

$lowResult = $conn->query("SELECT COUNT(*) AS low_total FROM products WHERE quantity <= 5");
if ($lowResult && $row = $lowResult->fetch_assoc()) {
    $lowStockCount = (int) $row["low_total"];
}

if (isset($_GET["msg"])) {
    $message = $_GET["msg"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Inventory Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page">
        <header class="top-box">
            <h1>Simple Inventory Tracker</h1>
            <p>Sabeel Tanveer - CC204531</p>
        </header>

        <?php if ($message !== ""): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <section class="cards">
            <div class="card">
                <h2>Total Products</h2>
                <p><?php echo $totalProducts; ?></p>
            </div>
            <div class="card warning-card">
                <h2>Low Stock Items</h2>
                <p><?php echo $lowStockCount; ?></p>
            </div>
        </section>

        <section class="two-column">
            <div class="panel">
                <h2>Add Product</h2>
                <form action="add_product.php" method="post">
                    <label for="product_name">Product Name</label>
                    <input type="text" id="product_name" name="product_name" required>

                    <label for="category">Category</label>
                    <input type="text" id="category" name="category" required>

                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="0" required>

                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" min="0" step="0.01" required>

                    <button type="submit">Add Product</button>
                </form>
            </div>

            <div class="panel">
                <h2>XML Options</h2>
                <p>You can export all products as XML or import products from an XML file.</p>

                <div class="button-row">
                    <a class="button-link" href="export_xml.php">Export XML</a>
                </div>

                <form action="import_xml.php" method="post" enctype="multipart/form-data">
                    <label for="xml_file">Import XML File</label>
                    <input type="file" id="xml_file" name="xml_file" accept=".xml" required>
                    <button type="submit">Import XML</button>
                </form>
            </div>
        </section>

        <section class="panel">
            <div class="inventory-head">
                <h2>Live Inventory</h2>
                <button type="button" id="refreshBtn">Refresh</button>
            </div>
            <div id="inventoryTable">
                <?php include "inventory.php"; ?>
            </div>
        </section>
    </div>

    <script src="script.js"></script>
</body>
</html>
