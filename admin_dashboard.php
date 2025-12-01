<?php
require 'connect.php';
if (!isset($_SESSION['admin_logged'])) header('Location: admin_login.php');
$counts = [];
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM products"); $counts['products']=mysqli_fetch_assoc($res)['c'];
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM users"); $counts['users']=mysqli_fetch_assoc($res)['c'];
$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders"); $counts['orders']=mysqli_fetch_assoc($res)['c'];
?>
<!doctype html><html lang='vi'><head><meta charset='utf-8'/><meta name='viewport' content='width=device-width,initial-scale=1'/><title>Admin Dashboard</title><link rel='stylesheet' href='styles.css'></head><body>
<div class='container'><h2>Admin Dashboard</h2>
<div style='display:flex; gap:20px'>
  <div class='card' style='padding:16px'><h3>Products</h3><p><?php echo $counts['products']; ?></p></div>
  <div class='card' style='padding:16px'><h3>Users</h3><p><?php echo $counts['users']; ?></p></div>
  <div class='card' style='padding:16px'><h3>Orders</h3><p><?php echo $counts['orders']; ?></p></div>
</div>
<p><a href='admin.php' class='btn'>Quay về quản lý sản phẩm</a></p>
</div></body></html>
