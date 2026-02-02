<?php
require_once("../config/db.php");
require_once("../includes/functions.php");
include("../includes/header.php");

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<p>Invalid workout ID.</p>";
    exit;
}

// Fetch the workout plan
$stmt = $conn->prepare("SELECT * FROM workout_plans WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$workout = $stmt->get_result()->fetch_assoc();

// Fetch all members for dropdown
$members = $conn->query("SELECT * FROM members ORDER BY member_name ASC");

// Handle form submission
if (isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE workout_plans SET member_id = ?, plan = ? WHERE id = ?");
    $stmt->bind_param("isi", $_POST['member_id'], $_POST['plan'], $id);
    $stmt->execute();
    header("Location: workouts.php");
    exit;
}
?>

<div class="container">
    <h2>✏ Edit Workout Plan</h2>

    <form method="post" class="form-container">
        <label>Member</label>
        <select name="member_id" required>
            <?php while ($m = $members->fetch_assoc()): ?>
                <option value="<?= $m['id'] ?>" <?= ($m['id'] == $workout['member_id']) ? 'selected' : '' ?>>
                    <?= e($m['member_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Plan</label>
        <textarea name="plan" required><?= e($workout['plan']) ?></textarea>

        <button name="update" class="btn">Update</button>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
