<?php
include 'config.php';
$message = [];

if(isset($_POST['update_product'])){
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $quantity = trim($_POST['quantity']);

    if(empty($name) || empty($description) || empty($price) || empty($quantity)){
        $message[] = 'PLEASE FILL ALL DETAILS';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE products SET name=?, description=?, price=?, quantity=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssiii", $name, $description, $price, $quantity, $id);
        if(mysqli_stmt_execute($stmt)){
            header('Location: index.php');
            exit();
        } else {
            $message[] = 'COULD NOT UPDATE PRODUCT';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPDATE PRODUCTS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.php">
</head>
<body>
<div class="container">
    <h3 class="text-center">UPDATE PRODUCTS</h3>
    <?php if(!empty($message)) { foreach($message as $msg) { echo "<div class='alert alert-danger'>$msg</div>"; }} ?>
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
                <form method="POST" action="">
                    <td><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($row['name']); ?>"></td>
                    <td><input type="text" name="description" class="form-control" value="<?= htmlspecialchars($row['description']); ?>"></td>
                    <td><input type="number" name="price" class="form-control" value="<?= htmlspecialchars($row['price']); ?>"></td>
                    <td><input type="number" name="quantity" class="form-control" value="<?= htmlspecialchars($row['quantity']); ?>"></td>
                    <td>
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                        <button type="submit" name="update_product" class="btn btn-success">Update</button>
                    </td>
                </form>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-secondary">HOME PAGE</a>
        <a href="create.php" class="btn btn-warning">ADD PAGE</a>
        <a href="delete.php" class="btn btn-danger">DELETE PAGE</a>
    </div>
</div>
</body>
</html>
