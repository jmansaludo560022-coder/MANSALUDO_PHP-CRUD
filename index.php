

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Transaction</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Add Transaction</h2>
        
        <form class="txn-form" method="post" action="create.php">
            <div class="form-group">
                <label for="item">Item Name</label>
                <input type="text" id="item" name="item" placeholder="Enter item name" required>
            </div>
            
            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" id="price" name="price" placeholder="0.00" step="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="qty">Quantity</label>
                <input type="number" id="qty" name="qty" placeholder="1" min="1" required>
            </div>
            
            <button type="submit">Save Transaction</button>
        </form>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="Read.php" style="color: #6b7280; text-decoration: none; font-size: 14px;">← Back to Transactions</a>
        </div>
    </div>
</body>
</html>
