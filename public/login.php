<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once "../config/db.php";
require_once "../config/csrf.php";

$error = "";

if($_SERVER['REQUEST_METHOD']=="POST"){
    verify_csrf_token($_POST['csrf_token']);

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=? AND password=SHA2(?,256)");
    $stmt->bind_param("ss",$username,$password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows==1){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="form-container">
<h2>🔐 Admin Login</h2>

<?php if($error): ?>
<p class="expired"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <input name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>

    <button class="btn">Login</button>
</form>
</div>

</body>
</html>
