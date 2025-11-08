<?php
include 'config.php';

if(isset($_POST['delete_product'])){
    $id = $_POST['id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DELETE PRODUCTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.php">
</head>
<body>
<div class="container">
    <h3 class="text-center">DELETE PRODUCTS</h3>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Action</th>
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
                <td>
                    <form method="POST" action="" onsubmit="return confirm('Are you sure you want to delete this product?');">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <button type="submit" name="delete_product" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-secondary">HOME PAGE</a>
        <a href="create.php" class="btn btn-success">ADD PAGE</a>
        <a href="update.php" class="btn btn-warning">UPDATE PAGE</a>
    </div>
</div>
</body>
</html>
