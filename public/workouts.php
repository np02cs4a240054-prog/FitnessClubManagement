<?php
require_once("../config/db.php");
require_once("../includes/functions.php");
include("../includes/header.php");

// Fetch all workout plans with member names
$sql = "SELECT w.*, m.member_name 
        FROM workout_plans w 
        JOIN members m ON w.member_id = m.id 
        ORDER BY w.id DESC";

$result = $conn->query($sql);
?>

<div class="container">
    <h2>💪 Workout Plans</h2>
    <a href="add_workout.php" class="btn">➕ Add Workout</a>

    <table>
        <tr>
            <th>Member</th>
            <th>Workout Plan</th>
            <th>Actions</th>
        </tr>
        <?php while($w = $result->fetch_assoc()): ?>
        <tr>
            <td><?= e($w['member_name']) ?></td>
            <td><?= e($w['plan']) ?></td>
            <td>
                <a href="edit_workout.php?id=<?= $w['id'] ?>" class="btn">✏ Edit</a>
                <a href="delete_workout.php?id=<?= $w['id'] ?>" class="btn secondary" onclick="return confirm('Delete this workout plan?')">❌ Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include("../includes/footer.php"); ?>
