<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = e($_POST['username']); $password = $_POST['password'];
    $stmt = $mysqli->prepare("SELECT id, password, first_name, last_name FROM patients WHERE username=?");
    $stmt->bind_param('s',$username);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if ($res && password_verify($password, $res['password'])) {
        $_SESSION['user_type']='patient';
        $_SESSION['patient_id']=$res['id'];
        $_SESSION['patient_name']=$res['first_name'].' '.$res['last_name'];
        header('Location: patient_dashboard.php'); exit;
    } else $err = "Invalid patient credentials.";
}
include 'header.php';
?>
<h2>Patient Login</h2>
<?php if(!empty($_GET['registered'])) echo "<p class='success'>Registered! You can login now.</p>"; ?>
<?php if(!empty($err)) echo "<p class='error'>".e($err)."</p>"; ?>
<form method="post">
  <label>Username<input name="username" required></label>
  <label>Password<input type="password" name="password" required></label>
  <button>Login</button>
</form>
<p>Don't have an account? <a href="patient_register.php">Register here</a>.</p>
<?php include 'footer.php'; ?>