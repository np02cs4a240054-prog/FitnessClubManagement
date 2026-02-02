<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";
include "../includes/header.php";

$members = $conn->query("SELECT COUNT(*) as total FROM members")->fetch_assoc();
$trainers = $conn->query("SELECT COUNT(*) as total FROM trainers")->fetch_assoc();
$attendance = $conn->query("SELECT COUNT(*) as total FROM attendance")->fetch_assoc();
?>

<div class="form-container">
    <h2>📊 Admin Dashboard</h2>
    <p><b>👥 Total Members:</b> <?= $members['total'] ?></p>
    <p><b>👤 Total Trainers:</b> <?= $trainers['total'] ?></p>
    <p><b>📅 Attendance Records:</b> <?= $attendance['total'] ?></p>
</div>

<?php include "../includes/footer.php"; ?>
