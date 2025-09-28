<?php
require_once 'db_connect.php';

function getUserById($id){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function checkLogin($role){
    session_start();
    if(!isset($_SESSION['user_id']) || $_SESSION['role'] != $role){
        header("Location: ../index.php");
        exit();
    }
}

function getAppointmentsByDoctor($doctor_id){
    global $pdo;
    $stmt = $pdo->prepare("SELECT a.*, u.name as patient_name FROM appointments a 
                           JOIN users u ON a.patient_id = u.id 
                           WHERE a.doctor_id=? ORDER BY appointment_date DESC");
    $stmt->execute([$doctor_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAppointmentsByPatient($patient_id){
    global $pdo;
    $stmt = $pdo->prepare("SELECT a.*, u.name as doctor_name, u.specialization FROM appointments a 
                           JOIN users u ON a.doctor_id = u.id 
                           WHERE a.patient_id=? ORDER BY appointment_date DESC");
    $stmt->execute([$patient_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getReportsByPatient($patient_id){
    global $pdo;
    $stmt = $pdo->prepare("SELECT r.*, u.name as doctor_name FROM reports r 
                           JOIN users u ON r.doctor_id = u.id 
                           WHERE r.patient_id=? ORDER BY created_at DESC");
    $stmt->execute([$patient_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
