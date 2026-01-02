<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fn=e($_POST['first_name']); $ln=e($_POST['last_name']); $username=e($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $age=(int)$_POST['age']; $bg=e($_POST['blood_group']); $disease=e($_POST['disease']);
    $doctor=e($_POST['doctor_name']); $address=e($_POST['address']); $mobile=e($_POST['mobile']);

    $profile_pic = null;
    if (!empty($_FILES['profile_pic']['name'])) {
        $targetDir = 'uploads/';
        if (!is_dir($targetDir)) mkdir($targetDir,0777,true);
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $fileName = 'patient_'.time().'.'.$ext;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetDir.$fileName);
        $profile_pic = $targetDir.$fileName;
    }
    $stmt = $mysqli->prepare("INSERT INTO patients (first_name,last_name,username,password,age,blood_group,disease,doctor_name,address,mobile,profile_pic) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param('ssssissssss',$fn,$ln,$username,$password,$age,$bg,$disease,$doctor,$address,$mobile,$profile_pic);
    if ($stmt->execute()) header('Location: patient_login.php?registered=1'); else $err="Registration failed";
}
include 'header.php';
?>
<h2>Patient Register</h2>
<?php if(!empty($err)) echo "<p class='error'>".e($err)."</p>"; ?>
<form method="post" enctype="multipart/form-data">
  <label>First name <input name="first_name" required></label>
  <label>Last name <input name="last_name" required></label>
  <label>Username <input name="username" required></label>
  <label>Password <input type="password" name="password" required></label>
  <label>Age <input type="number" name="age" required></label>
  <label>Blood group <input name="blood_group" required></label>
  <label>Disease <input name="disease"></label>
  <label>Doctor name <input name="doctor_name"></label>
  <label>Address <textarea name="address"></textarea></label>
  <label>Mobile <input name="mobile"></label>
  <label>Profile pic <input type="file" name="profile_pic" accept="image/*"></label>
  <button>Register</button>
</form>
<?php include 'footer.php'; ?>