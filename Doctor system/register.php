<?php
session_start();
require_once 'includes/db_connect.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $specialization = isset($_POST['specialization']) ? $_POST['specialization'] : null;

    $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role,specialization) VALUES (?,?,?,?,?)");
    try {
        $stmt->execute([$name, $email, $password, $role, $specialization]);
        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        $error = "Email already exists.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/styles.css">
    <script>
        function toggleSpecialization() {
            var role = document.getElementById('role').value;
            var specDiv = document.getElementById('specializationDiv');
            if(role === 'doctor') {
                specDiv.style.display = 'block';
            } else {
                specDiv.style.display = 'none';
            }
        }
    </script>
</head>
<body>
<div class="container">
    <h1>Register</h1>
    <?php if(isset($error)) echo "<p>$error</p>"; ?>
    <form method="post">
        <label>Name</label>
        <input type="text" name="name" required>
        
        <label>Email</label>
        <input type="email" name="email" required>
        
        <label>Password</label>
        <input type="password" name="password" required>
        
        <label>Role</label>
        <select name="role" id="role" required onchange="toggleSpecialization()">
            <option value="">--Select Role--</option>
            <option value="doctor">Doctor</option>
            <option value="patient">Patient</option>
            <option value="admin">Admin</option>
        </select>
        
        <div id="specializationDiv" style="display:none;">
            <label>Specialization</label>
            <input type="text" name="specialization" placeholder="e.g., Cardiology">
        </div>
        
        <button type="submit" name="register">Register</button>
    </form>
    <p>Already registered? <a href="index.php">Login here</a></p>
</div>
</body>
</html>
