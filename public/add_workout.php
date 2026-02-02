<?php
require_once("../config/db.php");
require_once("../includes/functions.php");
include("../includes/header.php");

$member_id = $_GET['id'] ?? null;

if(isset($_POST['save'])) {
    // Use the correct column name 'plan'
    $stmt = $conn->prepare("INSERT INTO workout_plans (member_id, plan) VALUES (?, ?)");
    $stmt->bind_param("is", $_POST['member_id'], $_POST['plan']);
    $stmt->execute();
    header("Location: workouts.php");
    exit;
}

// Fetch members for dropdown
$members = $conn->query("SELECT * FROM members ORDER BY member_name ASC");
?>

<div class="container">
    <h2>➕ Add Workout Plan</h2>

    <form method="post" class="form-container">
        <label>Member</label>
        <select name="member_id" required>
            <option value="">--Select Member--</option>
            <?php while($m = $members->fetch_assoc()): ?>
                <option value="<?= $m['id'] ?>" <?= ($member_id==$m['id']) ? 'selected' : '' ?>>
                    <?= e($m['member_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Plan</label>
        <textarea name="plan" required></textarea>

        <button name="save" class="btn">Save</button>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
