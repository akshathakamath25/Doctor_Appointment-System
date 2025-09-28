<?php
require_once '../includes/functions.php';
checkLogin('patient');
$patient_id = $_SESSION['user_id'];

$reports = getReportsByPatient($patient_id);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Reports</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f7;
            margin: 0;
            padding: 0;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .container {
            width: 95%;
            max-width: 1400px; /* larger container to fit table */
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
            padding: 18px 20px; /* more spacing for readability */
            border: 1px solid #ddd;
            text-align: left;
            min-width: 150px; /* avoid cramped columns */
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
        a.back {
            display: inline-block;
            margin-top: 25px;
            color: #2196F3;
            text-decoration: none;
            font-weight: bold;
        }
        a.back:hover { text-decoration: underline; }

        a.view-link {
            color: #fff;
            background: #4CAF50;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
        }
        a.view-link:hover {
            background: #45a049;
        }

        p.no-reports {
            text-align: center;
            color: #777;
            font-style: italic;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>My Reports</h2>

    <?php if(empty($reports)): ?>
        <p class="no-reports">No reports available.</p>
    <?php else: ?>
    <table>
        <tr>
            <th>Title</th>
            <th>Doctor</th>
            <th>Description</th>
            <th>File</th>
            <th>Date</th>
        </tr>
        <?php foreach($reports as $r): ?>
        <tr>
            <td><?php echo htmlspecialchars($r['title']); ?></td>
            <td><?php echo htmlspecialchars($r['doctor_name']); ?></td>
            <td><?php echo htmlspecialchars($r['description']); ?></td>
            <td>
                <?php if($r['file_path']): ?>
                    <a class="view-link" href="../<?php echo $r['file_path']; ?>" target="_blank">View</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
            <td><?php echo $r['created_at']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>

    <a class="back" href="dashboard.php">&larr; Back to Dashboard</a>
</div>
</body>
</html>
