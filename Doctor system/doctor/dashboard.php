<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor'){
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        .dashboard {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #aaa;
            text-align: center;
        }
        .dashboard a {
            display: block;
            margin: 15px 0;
            padding: 10px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .dashboard a:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
<div class="dashboard">
    <h1>Welcome, Doctor</h1>
    <p>Select an action below:</p>

    <a href="manage_appointments.php">Manage Appointments</a>
    <a href="view_reports.php">View / Upload Patient Reports</a>
    <a href="../logout.php">Logout</a>
</div>
</body>
</html>
