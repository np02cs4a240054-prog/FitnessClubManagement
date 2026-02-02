<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";

// Check ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Trainer ID!");
}

$id = (int)$_GET['id'];

// Delete trainer using mysqli prepared statement
$stmt = $conn->prepare("DELETE FROM trainers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// Redirect back to trainers page
header("Location: trainers.php");
exit;
