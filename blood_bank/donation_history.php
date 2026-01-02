<?php
require 'db.php';
if (!isset($_SESSION['user_type']) || $_SESSION['user_type']!=='donor') header('Location: donor_login.php');
$did = intval($_SESSION['donor_id']);
$res = $mysqli->query("SELECT * FROM donations WHERE donor_id=$did ORDER BY created_at DESC");
include 'header.php';
if (!empty($_GET['sent'])) echo "<p class='success'>Donation request sent.</p>";
echo "<h2>Donation History</h2><table class='table'><tr><th>Date</th><th>Blood</th><th>Units</th><th>Age</th><th>Disease</th><th>Status</th></tr>";
while ($r = $res->fetch_assoc()) {
    echo "<tr><td>".e($r['request_date'])."</td><td>".e($r['blood_group'])."</td><td>".intval($r['units_ml'])."</td><td>".intval($r['age'])."</td><td>".e($r['disease'])."</td><td>".e($r['status'])."</td></tr>";
}
echo "</table>";
include 'footer.php';
?>