<?php
require 'db.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type']!=='patient') header('Location: patient_login.php');
$pid = intval($_SESSION['patient_id']);
$res = $mysqli->query("SELECT * FROM blood_requests WHERE patient_id=$pid ORDER BY created_at DESC");
include 'header.php';
if (!empty($_GET['sent'])) echo "<p class='success'>Request submitted.</p>";
echo "<h2>Request History</h2><table class='table'><tr><th>Date</th><th>Blood</th><th>Units</th><th>Reason</th><th>Status</th></tr>";
while ($r = $res->fetch_assoc()) {
    echo "<tr><td>".e($r['request_date'])."</td><td>".e($r['blood_group'])."</td><td>".intval($r['units_ml'])."</td><td>".e($r['reason'])."</td><td>".e($r['status'])."</td></tr>";
}
echo "</table>";
include 'footer.php';
?>