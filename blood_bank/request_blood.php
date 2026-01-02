<?php
require 'db.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type']!=='patient') header('Location: patient_login.php');
$pid = intval($_SESSION['patient_id']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_name = e($_POST['patient_name']);
    $age = (int)$_POST['age'];
    $reason = e($_POST['reason']);
    $bg = e($_POST['blood_group']);
    $units = (int)$_POST['units_ml'];
    $request_date = date('Y-m-d');

    $stmt = $mysqli->prepare("INSERT INTO blood_requests (patient_id, patient_name, age, reason, blood_group, units_ml, request_date) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param('isissis',$pid,$patient_name,$age,$reason,$bg,$units,$request_date);
    if ($stmt->execute()) header('Location: request_history.php?sent=1');
    else $err = "Failed to create request.";
}
include 'header.php';
?>
<h2>Request Blood</h2>
<?php if(!empty($err)) echo "<p class='error'>".e($err)."</p>"; ?>
<form method="post">
  <label>Your name <input name="patient_name" required></label>
  <label>Age <input type="number" name="age" required></label>
  <label>Reason <textarea name="reason" required></textarea></label>
  <label>Blood group <input name="blood_group" required></label>
  <label>Units (ml) <input type="number" name="units_ml" required></label>
  <button>Request</button>
</form>
<?php include 'footer.php'; ?>