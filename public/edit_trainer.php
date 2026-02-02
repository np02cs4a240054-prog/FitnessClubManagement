<?php
session_start();

// Redirect if admin not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";
require_once "../config/csrf.php";
require_once "../includes/header.php";

// Get trainer ID from URL
$id = (int)($_GET['id'] ?? 0);

// Fetch trainer
$stmt = $conn->prepare("SELECT * FROM trainers WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$trainer = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$trainer) {
    die("Trainer not found!");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Use correct CSRF function
    verify_csrf_token($_POST['csrf_token']);

    $stmt = $conn->prepare("UPDATE trainers SET trainer_name=?, specialization=?, phone=? WHERE id=?");
    $stmt->bind_param(
        "sssi",
        $_POST['trainer_name'],
        $_POST['specialization'],
        $_POST['phone'],
        $id
    );
    $stmt->execute();
    $stmt->close();

    header("Location: trainers.php");
    exit;
}
?>

<div class="container">
    <h2>✏ Edit Trainer</h2>
    <a href="trainers.php" class="btn secondary">⬅ Back</a>

    <form method="post" class="form-container">
        <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">

        <label>Trainer Name</label>
        <input type="text" name="trainer_name" value="<?= htmlspecialchars($trainer['trainer_name']) ?>" required>

        <label>Specialization</label>
        <input type="text" name="specialization" value="<?= htmlspecialchars($trainer['specialization']) ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($trainer['phone'] ?? '') ?>">

        <button type="submit" class="btn">✅ Update Trainer</button>
    </form>
</div>

<?php require_once "../includes/footer.php"; ?>
