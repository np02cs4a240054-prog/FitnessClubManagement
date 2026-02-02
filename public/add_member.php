<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../config/csrf.php";
require_once __DIR__ . "/../includes/header.php";

$trainers = $conn->query("SELECT * FROM trainers");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    verify_csrf_token($_POST['csrf_token']);

    $member_name = trim($_POST['member_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $membership_type = $_POST['membership_type'];
    $expiry_date = $_POST['expiry_date'];
    $trainer_id = !empty($_POST['trainer_id']) ? (int)$_POST['trainer_id'] : null;

    $stmt = $conn->prepare("SELECT id FROM members WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "❌ Email already exists!";
        $stmt->close();
    } else {
        $stmt->close();

        $stmt = $conn->prepare(
            "INSERT INTO members 
            (member_name, email, membership_type, expiry_date, trainer_id, phone) 
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssis",
            $member_name,
            $email,
            $membership_type,
            $expiry_date,
            $trainer_id,
            $phone
        );

        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit;
    }
}
?>

<div class="container">

<h2>➕ Add Member</h2>

<a href="index.php" class="btn secondary">⬅ Back</a>

<?php if($error): ?>
<p class="expired"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" class="form-container">

<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

<label>Full Name</label>
<input type="text" name="member_name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Phone Number</label>
<input type="text" name="phone">

<label>Membership Type</label>
<select name="membership_type">
    <option value="Monthly">Monthly</option>
    <option value="Quarterly">Quarterly</option>
    <option value="Yearly">Yearly</option>
</select>

<label>Expiry Date</label>
<input type="date" name="expiry_date" required>

<label>Trainer</label>
<select name="trainer_id">
<option value="">-- No Trainer --</option>
<?php while($t = $trainers->fetch_assoc()): ?>
<option value="<?= $t['id'] ?>">
<?= htmlspecialchars($t['trainer_name']) ?>
</option>
<?php endwhile; ?>
</select>

<button class="btn">✅ Save Member</button>

</form>
</div>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
