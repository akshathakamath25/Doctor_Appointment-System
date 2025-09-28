<?php
require_once '../includes/functions.php';
checkLogin('patient');

if(isset($_GET['specialization'])){
    $specialization = $_GET['specialization'];
    $stmt = $pdo->prepare("SELECT id, name FROM users WHERE role='doctor' AND specialization=?");
    $stmt->execute([$specialization]);
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($doctors as $d){
        echo "<option value='".$d['id']."'>".htmlspecialchars($d['name'])."</option>";
    }
}
?>
