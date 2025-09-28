<?php
require_once '../includes/functions.php';
checkLogin('patient');
$patient_id = $_SESSION['user_id'];

// Book appointment
if(isset($_POST['book'])){
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];
    $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date) VALUES (?,?,?)");
    $stmt->execute([$patient_id, $doctor_id, $date]);
    $success = "Appointment requested successfully!";
}

// Get all unique specializations (departments)
$stmt = $pdo->query("SELECT DISTINCT specialization FROM users WHERE role='doctor'");
$departments = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        /* Keep the same styles from previous version */
        body { font-family: Arial; background:#f0f4f7; margin:0; padding:0; }
        .container { max-width:500px; margin:50px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 0 15px rgba(0,0,0,0.1); }
        h2 { text-align:center; color:#333; }
        label { display:block; margin:12px 0 5px; font-weight:bold; color:#555; }
        select, input { width:100%; padding:10px; border-radius:6px; border:1px solid #ccc; box-sizing:border-box; }
        button { width:100%; padding:12px; margin-top:20px; background:#2196F3; color:#fff; border:none; border-radius:6px; cursor:pointer; }
        button:hover { background:#0b7dda; }
        p.success { background:#d4edda; color:#155724; padding:10px; border-radius:6px; margin-top:15px; text-align:center; }
        a.back { display:inline-block; margin-top:20px; color:#2196F3; text-decoration:none; }
        a.back:hover { text-decoration:underline; }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container">
    <h2>Book Appointment</h2>
    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <form method="post">
        <label>Department</label>
        <select id="department" required>
            <option value="">--Select Department--</option>
            <?php foreach($departments as $dep): ?>
                <option value="<?php echo htmlspecialchars($dep); ?>"><?php echo htmlspecialchars($dep); ?></option>
            <?php endforeach; ?>
        </select>
        
        <label>Doctor</label>
        <select name="doctor_id" id="doctor" required>
            <option value="">--Select Doctor--</option>
        </select>
        
        <label>Date & Time</label>
        <input type="datetime-local" name="appointment_date" required>
        
        <button type="submit" name="book">Book Appointment</button>
    </form>
    <a class="back" href="dashboard.php">&larr; Back to Dashboard</a>
</div>

<script>
$(document).ready(function(){
    $('#department').change(function(){
        var dept = $(this).val();
        if(dept){
            $.ajax({
                url: 'get_doctors.php',
                type: 'GET',
                data: {specialization: dept},
                success: function(data){
                    $('#doctor').html(data);
                }
            });
        } else {
            $('#doctor').html('<option value="">--Select Doctor--</option>');
        }
    });
});
</script>
</body>
</html>
