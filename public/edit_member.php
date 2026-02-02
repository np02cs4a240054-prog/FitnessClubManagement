<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../config/csrf.php";
require_once __DIR__ . "/../includes/header.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("Invalid member ID");
}

/* Fetch member */
$stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$member = $result->fetch_assoc();
$stmt->close();

if (!$member) {
    die("Member not found");
}

/* Fetch trainers */
$trainers = $conn->query("SELECT * FROM trainers");

/* Handle update */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_token($_POST['csrf_token']);

    $trainer_id = !empty($_POST['trainer_id']) ? (int)$_POST['trainer_id'] : NULL;

    $stmt = $conn->prepare(
        "UPDATE members 
         SET member_name=?, email=?, phone=?, membership_type=?, expiry_date=?, trainer_id=?
         WHERE id=?"
    );

    $stmt->bind_param(
        "ssssssi",
        $_POST['member_name'],
        $_POST['email'],
        $_POST['phone'],
        $_POST['membership_type'],
        $_POST['expiry_date'],
        $trainer_id,
        $id
    );

    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}
?>

<div class="container">
    <h2>Edit Member</h2>

    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrf_token(); ?>">

        <label>Full Name</label>
        <input type="text" name="member_name" value="<?= htmlspecialchars($member['member_name']); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($member['email']); ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($member['phone'] ?? ''); ?>">

        <label>Membership Type</label>
        <select name="membership_type" required>
            <option value="Monthly" <?= $member['membership_type'] == 'Monthly' ? 'selected' : ''; ?>>Monthly</option>
            <option value="Quarterly" <?= $member['membership_type'] == 'Quarterly' ? 'selected' : ''; ?>>Quarterly</option>
            <option value="Yearly" <?= $member['membership_type'] == 'Yearly' ? 'selected' : ''; ?>>Yearly</option>
        </select>

        <label>Expiry Date</label>
        <input type="date" name="expiry_date" value="<?= htmlspecialchars($member['expiry_date']); ?>" required>

        <label>Trainer</label>
        <select name="trainer_id">
            <option value="">-- No Trainer --</option>
            <?php while ($t = $trainers->fetch_assoc()): ?>
                <option value="<?= $t['id']; ?>" <?= $t['id'] == $member['trainer_id'] ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($t['trainer_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Update Member</button>
    </form>
</div>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
