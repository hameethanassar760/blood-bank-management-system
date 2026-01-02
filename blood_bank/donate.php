<?php
require 'db.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type']!=='donor') {
    header('Location: donor_login.php'); exit;
}
$did = intval($_SESSION['donor_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blood_group = e($_POST['blood_group']);
    $units = (int)$_POST['units_ml'];
    $disease = e($_POST['disease']);
    $age = (int)$_POST['age'];
    $request_date = date('Y-m-d');

    $stmt = $mysqli->prepare("INSERT INTO donations (donor_id,disease,age,blood_group,units_ml,request_date,status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param('isissi',$did,$disease,$age,$blood_group,$units,$request_date);
    if ($stmt->execute()) header('Location: donation_history.php?sent=1');
    else $err = "Failed to create donation request.";
}
include 'header.php';
?>
<h2>Donate Blood</h2>
<?php if(!empty($err)) echo "<p class='error'>".e($err)."</p>"; ?>
<form method="post">
  <label>Blood group <input name="blood_group" required></label>
  <label>Units (ml) <input type="number" name="units_ml" required></label>
  <label>Age <input type="number" name="age" required></label>
  <label>Disease (if any) <input name="disease"></label>
  <button>Donate</button>
</form>
<?php include 'footer.php'; ?>