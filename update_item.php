<?php
include 'conn.php';
$id = $_GET['id'];
$res = mysqli_query($con,"SELECT * FROM items WHERE id=$id");
$row = mysqli_fetch_assoc($res);

if(isset($_POST['update'])){
    $code = $_POST['item_code'];
    $name = $_POST['item_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    mysqli_query($con,"UPDATE items SET 
        item_code='$code', item_name='$name', category='$category', 
        quantity='$quantity', price='$price' WHERE id=$id");

    header('location:view_items.php');
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Item</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5 col-lg-6">
    <div class="card">
        <div class="card-header bg-dark text-white text-center">
            <h2>Update Item</h2>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="form-group">
                    <label>Item Code:</label>
                    <input type="text" name="item_code" class="form-control" value="<?= $row['item_code']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Item Name:</label>
                    <input type="text" name="item_name" class="form-control" value="<?= $row['item_name']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Category:</label>
                    <input type="text" name="category" class="form-control" value="<?= $row['category']; ?>">
                </div>
                <div class="form-group">
                    <label>Quantity:</label>
                    <input type="number" name="quantity" class="form-control" min="0" value="<?= $row['quantity']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Price:</label>
                    <input type="number" name="price" step="0.01" min="0" class="form-control" value="<?= $row['price']; ?>" required>
                </div>
                <button type="submit" name="update" class="btn btn-success mt-3">Update Item</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
