<?php
// Include header and DB connection
require_once("../includes/header.php");
require_once("../config/db.php");

// Handle form submission
if(isset($_POST['save'])){
    $name = trim($_POST['trainer_name']);
    $spec = trim($_POST['specialization']);
    $phone = trim($_POST['phone']);

    // Prepared statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO trainers (trainer_name, specialization, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $spec, $phone);
    $stmt->execute();

    // Redirect to trainers list after adding
    header("Location: trainers.php");
    exit();
}
?>

<div class="container">
    <h2>➕ Add Trainer</h2>
    <form method="post" class="form-container">
        <input type="text" name="trainer_name" placeholder="Trainer Name" required>
        <input type="text" name="specialization" placeholder="Specialization" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <button name="save" class="btn">Save Trainer</button>
    </form>
</div>

<?php require_once("../includes/footer.php"); ?>
