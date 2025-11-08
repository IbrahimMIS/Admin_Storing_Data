<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME PAGE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.php">
</head>
<body>
<div class="container">
    <h3 class="text-center">PRODUCT LIST</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Quantity</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $select = mysqli_query($conn,"SELECT * FROM products");
        while($row = mysqli_fetch_assoc($select)){ ?>
            <tr>
                <td><?= htmlspecialchars($row['name']); ?></td>
                <td><?= htmlspecialchars($row['description']); ?></td>
                <td><?= htmlspecialchars($row['price']); ?>.00 $</td>
                <td><?= htmlspecialchars($row['quantity']); ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <div class="text-center">
        <a href="create.php" class="btn btn-success">ADD PRODUCT</a>
        <a href="update.php" class="btn btn-warning">UPDATE PRODUCTS</a>
        <a href="delete.php" class="btn btn-danger">DELETE PRODUCTS</a>
    </div>
</div>
</body>
</html>
