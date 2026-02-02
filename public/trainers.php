<?php
require_once("../config/db.php");
require_once("../includes/functions.php");
include("../includes/header.php");

// Fetch all trainers
$result = $conn->query("SELECT * FROM trainers ORDER BY id DESC");
?>

<div class="container">
    <h2>🏋️ Trainers Management</h2>
    <a href="add_trainer.php" class="btn">➕ Add Trainer</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Specialization</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>

        <?php while($t = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($t['id']) ?></td>
            <td><?= htmlspecialchars($t['trainer_name']) ?></td>
            <td><?= htmlspecialchars($t['specialization']) ?></td>
            <td><?= htmlspecialchars($t['phone'] ?? '-') ?></td>
            <td>
                <a href="edit_trainer.php?id=<?= $t['id'] ?>" class="btn">✏️ Edit</a>
                <a href="delete_trainer.php?id=<?= $t['id'] ?>" class="btn secondary" onclick="return confirm('Delete trainer?')">🗑 Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <a href="index.php" class="btn secondary" style="margin-top:10px;">⬅ Back to Dashboard</a>
</div>

<?php include("../includes/footer.php"); ?>
