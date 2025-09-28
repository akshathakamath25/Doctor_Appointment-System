<?php
require_once '../includes/functions.php';
checkLogin('doctor');
$doctor_id = $_SESSION['user_id'];

// Upload report
if(isset($_POST['upload'])){
    $patient_id = $_POST['patient_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    
    $file_path = null;
    if(isset($_FILES['report_file']) && $_FILES['report_file']['error']==0){
        $filename = time().'_'.$_FILES['report_file']['name'];
        move_uploaded_file($_FILES['report_file']['tmp_name'], '../uploads/reports/'.$filename);
        $file_path = 'uploads/reports/'.$filename;
    }
    
    $stmt = $pdo->prepare("INSERT INTO reports (patient_id, doctor_id, title, description, file_path) VALUES (?,?,?,?,?)");
    $stmt->execute([$patient_id, $doctor_id, $title, $description, $file_path]);
    $success = "Report uploaded successfully!";
}

// Get all patients for selection
$stmt = $pdo->query("SELECT id,name FROM users WHERE role='patient'");
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Patient Report</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f7;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin: 12px 0 5px;
            font-weight: bold;
            color: #555;
        }
        select, input[type="text"], textarea, input[type="file"] {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        textarea {
            height: 100px;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background: #45a049;
        }
        p.success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 6px;
            margin-top: 15px;
            text-align: center;
        }
        a.back {
            display: inline-block;
            margin-top: 20px;
            color: #2196F3;
            text-decoration: none;
        }
        a.back:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Upload Patient Report</h2>
    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Patient</label>
        <select name="patient_id" required>
            <?php foreach($patients as $p): ?>
                <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
            <?php endforeach; ?>
        </select>
        
        <label>Title</label>
        <input type="text" name="title" required>
        
        <label>Description</label>
        <textarea name="description" required></textarea>
        
        <label>File (optional)</label>
        <input type="file" name="report_file">
        
        <button type="submit" name="upload">Upload Report</button>
    </form>
    <a class="back" href="dashboard.php">&larr; Back to Dashboard</a>
</div>
</body>
</html>
