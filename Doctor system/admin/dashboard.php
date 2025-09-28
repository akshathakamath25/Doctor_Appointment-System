<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin Dashboard</title></head>
<body>
    <h1>Welcome Admin</h1>
    <p>Here you can manage users and doctors.</p>
    <a href="../logout.php">Logout</a>
</body>
</html>
