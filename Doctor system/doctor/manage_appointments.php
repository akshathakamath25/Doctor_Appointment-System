<?php
require_once '../includes/functions.php';
checkLogin('doctor');
$doctor_id = $_SESSION['user_id'];

// Approve or cancel
if(isset($_GET['action'], $_GET['id'])){
    $id = $_GET['id'];
    if($_GET['action'] == 'approve'){
        $stmt = $pdo->prepare("UPDATE appointments SET status='approved' WHERE id=?");
        $stmt->execute([$id]);
    } elseif($_GET['action'] == 'cancel'){
        $stmt = $pdo->prepare("UPDATE appointments SET status='cancelled' WHERE id=?");
        $stmt->execute([$id]);
    }
    header("Location: manage_appointments.php");
    exit();
}

$appointments = getAppointmentsByDoctor($doctor_id);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Appointments</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f7;
            margin: 0;
            padding: 0;
        }
.container {
    width: 95%;          /* almost full width of screen */
    max-width: 1400px;   /* large enough to fit table */
    margin: 50px auto;
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    table-layout: auto; /* let columns expand naturally */
}

table th, table td {
    padding: 18px 20px;      /* more space in cells */
    border: 1px solid #ddd;
    text-align: left;
    min-width: 150px;        /* ensures columns are wide enough */
    word-wrap: break-word;
}

table th {
    background-color: #2196F3;
    color: white;
}

table tr:nth-child(even) {
    background-color: #f9f9f9;
}

table tr:hover {
    background-color: #f1f1f1;
}

a.action-link {
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 5px;
    color: #fff;
    margin-right: 5px;
    font-weight: bold;
}
a.approve { background-color: #4CAF50; }
a.approve:hover { background-color: #45a049; }
a.cancel { background-color: #f44336; }
a.cancel:hover { background-color: #da190b; }

span.status {
    padding: 6px 14px;
    border-radius: 5px;
    color: #fff;
    font-weight: bold;
    text-transform: capitalize;
}
span.pending { background-color: #ff9800; }
span.approved { background-color: #4CAF50; }
span.cancelled { background-color: #f44336; }

a.back {
    display: inline-block;
    margin-top: 25px;
    color: #2196F3;
    text-decoration: none;
    font-weight: bold;
}
a.back:hover { text-decoration: underline; }

    </style>
</head>
<body>
<div class="container">
    <h2>Manage Appointments</h2>
    <table>
        <tr>
            <th>Patient</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php foreach($appointments as $a): ?>
        <tr>
            <td><?php echo htmlspecialchars($a['patient_name']); ?></td>
            <td><?php echo $a['appointment_date']; ?></td>
            <td>
                <span class="status <?php echo $a['status']; ?>">
                    <?php echo $a['status']; ?>
                </span>
            </td>
            <td>
                <?php if($a['status']=='pending'): ?>
                    <a class="action-link approve" href="?action=approve&id=<?php echo $a['id']; ?>">Approve</a>
                    <a class="action-link cancel" href="?action=cancel&id=<?php echo $a['id']; ?>">Cancel</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <a class="back" href="dashboard.php">&larr; Back to Dashboard</a>
</div>
</body>
</html>
