<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = e($_POST['username']); $password = $_POST['password'];
    $stmt = $mysqli->prepare("SELECT id, password, first_name, last_name FROM donors WHERE username=?");
    $stmt->bind_param('s',$username);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if ($res && password_verify($password, $res['password'])) {
        $_SESSION['user_type']='donor';
        $_SESSION['donor_id']=$res['id'];
        $_SESSION['donor_name']=$res['first_name'].' '.$res['last_name'];
        header('Location: donor_dashboard.php'); exit;
    } else $err = "Invalid donor credentials.";
}
include 'header.php';
?>
<h2>Donor Login</h2>
<?php if(!empty($_GET['registered'])) echo "<p class='success'>Registered! You can login now.</p>"; ?>
<?php if(!empty($err)) echo "<p class='error'>".e($err)."</p>"; ?>
<form method="post">
  <label>Username<input name="username" required></label>
  <label>Password<input type="password" name="password" required></label>
  <button>Login</button>
</form>
<p>Don't have an account? <a href="donor_register.php">Register here</a>.</p>
<?php include 'footer.php'; ?>