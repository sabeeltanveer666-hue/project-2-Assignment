<?php
require_once "db.php";

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row["id"]; ?></td>
                        <td><?php echo htmlspecialchars($row["product_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["category"]); ?></td>
                        <td><?php echo $row["quantity"]; ?></td>
                        <td>$<?php echo number_format((float) $row["price"], 2); ?></td>
                        <td>
                            <?php if ((int) $row["quantity"] <= 5): ?>
                                <span class="low-stock">Low Stock</span>
                            <?php else: ?>
                                <span class="in-stock">In Stock</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No products found yet.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
