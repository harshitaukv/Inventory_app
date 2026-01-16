<?php
include 'conn.php';
$id = $_GET['id'];
mysqli_query($con,"DELETE FROM items WHERE id=$id");
header('location:view_items.php');
?>
