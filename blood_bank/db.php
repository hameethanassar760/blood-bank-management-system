<?php
if(session_status()===PHP_SESSION_NONE){
    session_start();
}


$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = ''; // default XAMPP
$DB_NAME = 'blood_bank';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) {
    die('DB Connect Error: ' . $mysqli->connect_error);
}

// helper: get blood stock summary
function getBloodStock($mysqli) {
    $sql = "SELECT blood_group, units_ml FROM blood_stock";
    $res = $mysqli->query($sql);
    $out = [];
    while ($r = $res->fetch_assoc()) $out[$r['blood_group']] = $r['units_ml'];
    return $out;
}

// helper: sanitize input
function e($str) {
    return htmlspecialchars(trim($str));
}
?>