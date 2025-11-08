<?php
include 'config.php';
$message = [];

if(isset($_POST['add_product'])){
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $quantity = trim($_POST['quantity']);

    if(empty($name) || empty($description) || empty($price) || empty($quantity)){
        $message[] = 'PLEASE FILL ALL DETAILS';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO products(name, description, price, quantity) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssii", $name, $description, $price, $quantity);
        if(mysqli_stmt_execute($stmt)){
            header('Location: index.php');
            exit();
        } else {
            $message[] = 'COULD NOT ADD NEW PRODUCT';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD PRODUCT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.php">
</head>
<body>
<div class="container">
    <h3 class="text-center">ADD PRODUCT</h3>
    <?php if(!empty($message)) { foreach($message as $msg) { echo "<div class='alert alert-danger'>$msg</div>"; }} ?>
    <form action="" method="post">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <input type="text" name="description" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control">
        </div>
        <button type="submit" name="add_product" class="btn btn-primary">Submit</button>
    </form>
    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-secondary">HOME PAGE</a>
        <a href="update.php" class="btn btn-warning">UPDATE PRODUCTS</a>
        <a href="delete.php" class="btn btn-danger">DELETE PRODUCTS</a>
    </div>
</div>
</body>
</html>
