<?php
require_once '../includes/functions.php';
checkLogin('admin');

// Delete user
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=? AND role!='admin'");
    $stmt->execute([$id]);
    header("Location: manage_users.php");
    exit();
}

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users WHERE role!='admin'");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head><title>Manage Users</title></head>
<body>
<h2>Manage Users</h2>
<table border="1" cellpadding="5">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
    <th>Specialization</th>
    <th>Action</th>
</tr>
<?php foreach($users as $u): ?>
<tr>
    <td><?php echo htmlspecialchars($u['name']); ?></td>
    <td><?php echo htmlspecialchars($u['email']); ?></td>
    <td><?php echo $u['role']; ?></td>
    <td><?php echo htmlspecialchars($u['specialization']); ?></td>
    <td><a href="?delete=<?php echo $u['id']; ?>" onclick="return confirm('Delete user?')">Delete</a></td>
</tr>
<?php endforeach; ?>
</table>
<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
