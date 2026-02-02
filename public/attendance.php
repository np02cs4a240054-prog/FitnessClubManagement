<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once "../config/db.php";
require_once "../config/csrf.php";
require_once "../includes/header.php";

//ADD ATTENDANCE 
if (isset($_POST['add_attendance'])) {
    // ✅ Correct CSRF function
    verify_csrf_token($_POST['csrf_token']);

    $stmt = $conn->prepare(
        "INSERT INTO attendance (member_id, status, attendance_date) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("iss", $_POST['member_id'], $_POST['status'], $_POST['attendance_date']);
    $stmt->execute();
    $stmt->close();

    header("Location: attendance.php");
    exit;
}

//  DELETE ATTENDANCE 
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $csrf = $_GET['csrf'] ?? '';

    verify_csrf_token($csrf);

    $stmt = $conn->prepare("DELETE FROM attendance WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: attendance.php");
    exit;
}

// FETCH RECORD FOR EDIT 
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM attendance WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

//  UPDATE ATTENDANCE 
if (isset($_POST['update_attendance'])) {
    verify_csrf_token($_POST['csrf_token']);

    $stmt = $conn->prepare(
        "UPDATE attendance SET member_id=?, status=?, attendance_date=? WHERE id=?"
    );
    $stmt->bind_param("issi", $_POST['member_id'], $_POST['status'], $_POST['attendance_date'], $_POST['id']);
    $stmt->execute();
    $stmt->close();

    header("Location: attendance.php");
    exit;
}

//  FETCH ATTENDANCE LIST 
$query = "SELECT a.*, m.member_name 
          FROM attendance a 
          JOIN members m ON a.member_id = m.id 
          ORDER BY a.attendance_date DESC";
$result = $conn->query($query);
?>

<div class="container">

<h2>📅 Attendance Management</h2>

<div style="margin-bottom:10px;">
    <a href="dashboard.php" class="btn secondary">⬅ Back</a>
</div>

<hr>

<!-- Add / Edit Attendance Form -->
<h3><?= $editData ? "✏ Edit Attendance" : "➕ Add Attendance" ?></h3>

<form method="post" class="form-container">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <?php if($editData): ?>
        <input type="hidden" name="id" value="<?= $editData['id'] ?>">
    <?php endif; ?>

    <label>Member</label>
    <select name="member_id" required>
        <?php
        $members = $conn->query("SELECT * FROM members");
        while ($m = $members->fetch_assoc()):
        ?>
            <option value="<?= $m['id'] ?>"
                <?= ($editData && $editData['member_id'] == $m['id']) ? "selected" : "" ?>>
                <?= htmlspecialchars($m['member_name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Status</label>
    <select name="status" required>
        <option value="Present" <?= ($editData && $editData['status']=="Present") ? "selected" : "" ?>>Present</option>
        <option value="Absent" <?= ($editData && $editData['status']=="Absent") ? "selected" : "" ?>>Absent</option>
    </select>

    <label>Date</label>
    <input type="date" name="attendance_date" value="<?= $editData['attendance_date'] ?? date('Y-m-d') ?>" required>

    <button type="submit" name="<?= $editData ? 'update_attendance' : 'add_attendance' ?>" class="btn">
        <?= $editData ? "Update Attendance" : "Mark Attendance" ?>
    </button>

    <?php if($editData): ?>
        <a href="attendance.php" class="btn secondary">Cancel</a>
    <?php endif; ?>
</form>

<hr>

<!-- Attendance Table -->
<h3>📋 Attendance Records</h3>

<table>
<tr>
    <th>Member</th>
    <th>Date</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= htmlspecialchars($row['member_name']) ?></td>
    <td><?= htmlspecialchars($row['attendance_date']) ?></td>
    <td><?= htmlspecialchars($row['status']) ?></td>
    <td>
        <a href="attendance.php?edit=<?= $row['id'] ?>" class="btn">✏ Edit</a>
        <a href="attendance.php?delete=<?= $row['id'] ?>&csrf=<?= csrf_token() ?>" 
           class="btn secondary" 
           onclick="return confirm('Delete this record?')">❌ Delete</a>
    </td>
</tr>
<?php endwhile; ?>
</table>

</div>

<?php require_once "../includes/footer.php"; ?>
