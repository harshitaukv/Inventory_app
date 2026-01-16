<?php
include 'conn.php';
$search = '';
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $q = "SELECT * FROM items WHERE item_name LIKE '%$search%' OR item_code LIKE '%$search%'";
} else {
    $q = "SELECT * FROM items";
}
$result = mysqli_query($con, $q);
?>

<!DOCTYPE html>
<html>
<head>
<title>Inventory</title>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Departmental Store Management
        <a href="add_item.php" class="btn btn-warning float-right">Add Item</a>
    </h2>

    <form method="get" class="mb-3">
        <input type="text" name="search" placeholder="Search by name/code" class="form-control col-md-4 float-left" value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary ml-2">Search</button>
        <a href="view_items.php" class="btn btn-secondary ml-2">Reset</a>
    </form>

    <table id="itemsTable" class="table table-striped table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['item_code']; ?></td>
                <td><?= $row['item_name']; ?></td>
                <td><?= $row['category']; ?></td>
                <td><?= $row['quantity']; ?></td>
                <td><?= $row['price']; ?></td>
                <td><a href="update_item.php?id=<?= $row['id']; ?>" class="btn btn-primary">Update</a></td>
                <td><a href="delete_item.php?id=<?= $row['id']; ?>" class="btn btn-danger">Delete</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<script>
$(document).ready(function(){
    $('#itemsTable').DataTable();
});
</script>
</body>
</html>
