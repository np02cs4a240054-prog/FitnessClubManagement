<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "../config/db.php"; // mysqli connection ($conn)

// Validate email input
if (!isset($_GET['email']) || trim($_GET['email']) === "") {
    echo "<span class='expired'>No email provided ❌</span>";
    exit;
}

$email = trim($_GET['email']);

// Prepared statement
$stmt = $conn->prepare("SELECT expiry_date FROM members WHERE email = ?");
if (!$stmt) {
    echo "<span class='expired'>SQL prepare error: {$conn->error}</span>";
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<span class='expired'>Member not found ❌</span>";
    exit;
}

$row = $result->fetch_assoc();
$expiry_timestamp = strtotime($row['expiry_date']);

// Output status
if ($expiry_timestamp >= time()) {
    echo "<span class='active'>Active Membership ✅</span>";
} else {
    echo "<span class='expired'>Expired Membership ❌</span>";
}

$stmt->close();
$conn->close();
?>
