<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if(isset($_POST['register'])){
  $username = $conn->real_escape_string($_POST['username']);
  $email = $conn->real_escape_string($_POST['email']);
  $password_raw = $_POST['password'] ?? '';
  $confirm_password = $_POST['confirm_password'] ?? '';
  $date_of_birth = $conn->real_escape_string($_POST['date_of_birth']);
  $gender = $conn->real_escape_string($_POST['gender']);
  $address = $conn->real_escape_string($_POST['address']);
  $contact_no = $conn->real_escape_string($_POST['contact_no']);
  $role_input = $_POST['role'] ?? 'admin';
  $role = in_array($role_input, ['admin','user'], true) ? $role_input : 'admin';

  if($password_raw !== $confirm_password){
    $msg = ['type'=>'error','text'=>'Konfirmasi password tidak sama'];
  } else {
    $password = password_hash($password_raw, PASSWORD_BCRYPT);
    $cek = $conn->query("SELECT user_id FROM users WHERE email='$email'");
    if($cek && $cek->num_rows>0){
      $msg = ['type'=>'error','text'=>'Email sudah terdaftar'];
    }else{
      $conn->query("INSERT INTO users(username,email,password,role,date_of_birth,gender,address,contact_no) VALUES('$username','$email','$password','$role','$date_of_birth','$gender','$address','$contact_no')");
      $msg = ['type'=>'notice','text'=>'Registrasi berhasil, silakan login'];
    }
  }
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/auth.css">
  <title>Register Admin</title>
</head>
<body>

<div class="register-box">
  <h2>Register Admin</h2>

  <?php if(!empty($msg)): ?>
    <div class="<?= $msg['type']=='error'?'error':'notice' ?>">
      <?= escape($msg['text']); ?>
    </div>
  <?php endif; ?>

  <form action="register.php" method="POST">
  <input type="text" name="username" placeholder="Username" required>
  
  <input type="password" name="password" placeholder="Password" required>
  <input type="password" name="confirm_password" placeholder="Confirm Password" required>
  
  <input type="email" name="email" placeholder="Email" required>
  
  <select name="role" required>
    <option value="admin" selected>Admin</option>
    <option value="user">User</option>
  </select>
  
  <input type="date" name="date_of_birth" required>
  
  <select name="gender" required>
    <option value="">-- Pilih Gender --</option>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
  </select>
  
  <input type="text" name="address" placeholder="Address" required>
  <input type="text" name="contact_no" placeholder="Contact Number" required>
  
  <button type="submit" name="register">Register</button>
</form>


  <div class="login-link">
  Already have an account? <a href="login.php">Login</a>
  </div>
</div>
</body>
</html>
