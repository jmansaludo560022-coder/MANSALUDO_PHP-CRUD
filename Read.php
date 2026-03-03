<?php
require 'database.php';
$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
 
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Transactions</h2>
        
        <a class="btn-add" href="index.php">+ Add New Transaction</a>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th>Item</th>
                    <th style="width: 100px;">Price</th>
                    <th style="width: 60px;">Qty</th>
                    <th style="width: 100px;">Total</th>
                    <th style="width: 140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($rows) > 0): ?>
                    <?php foreach ($rows as $row): ?>
                    <tr>
                        <td>#<?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['item']) ?></td>
                        <td>$<?= number_format($row['price'], 2) ?></td>
                        <td><?= $row['qty'] ?></td>
                        <td><strong>$<?= number_format($row['total'], 2) ?></strong></td>
                        <td>
                            <div class="action-links">
                                <a href="Update.php?id=<?= $row['id'] ?>">Edit</a>
                                <a href="Delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this transaction?');">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #9ca3af;">
                            No transactions yet. <a href="index.php" style="color: #2563eb;">Add one now</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>