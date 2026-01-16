<?php
include 'conn.php';
if(isset($_POST['add'])){
    $code = $_POST['item_code'];
    $name = $_POST['item_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    $q = "INSERT INTO items(item_code, item_name, category, quantity, price) 
          VALUES ('$code','$name','$category','$quantity','$price')";
    if(mysqli_query($con,$q)){
        header("Location:view_items.php");
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Item</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5 col-lg-6">
    <div class="card">
        <div class="card-header bg-dark text-white text-center">
            <h2>Add Item</h2>
        </div>
        <div class="card-body">
            <form method="post">
                <div class="form-group">
                    <label>Item Code:</label>
                    <input type="text" name="item_code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Item Name:</label>
                    <input type="text" name="item_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Category:</label>
                    <input type="text" name="category" class="form-control">
                </div>
                <div class="form-group">
                    <label>Quantity:</label>
                    <input type="number" name="quantity" class="form-control" min="0" required>
                </div>
                <div class="form-group">
                    <label>Price:</label>
                    <input type="number" name="price" step="0.01" class="form-control" min="0" required>
                </div>
                <button type="submit" name="add" class="btn btn-success mt-3">Add Item</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
