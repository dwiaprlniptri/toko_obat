<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if(isset($_POST['login'])){
  $email = $conn->real_escape_string($_POST['email']);
  $password = $_POST['password'];

  $res = $conn->query("SELECT * FROM users WHERE email='$email'");
  if($res && $res->num_rows===1){
    $u = $res->fetch_assoc();
    $ok = password_verify($password, $u['password']) or md5($password)===$u['password']; // fallback MD5 for seeded admin
    if($ok){
      $_SESSION['user_id']=$u['user_id'];
      $_SESSION['role']=$u['role'];
      $_SESSION['username']=$u['username'];
      header("Location: " . ($u['role']==='admin' ? "../admin/index.php" : "../user/index.php"));
      exit;
    } else { $msg=['type'=>'error','text'=>'Password salah']; }
  } else { $msg=['type'=>'error','text'=>'Email tidak ditemukan']; }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="../assets/css/main.css">
  <link rel="stylesheet" href="../assets/css/auth.css">
  <title>Login</title>
</head>
<body>

<div class="login-container">
  <div class="login-box">
    <div class="login-logo">
      <img src="../assets/img/Logo_Login.png" alt="Logo Apotekku">
    </div>
    <div class="login-form">
      <h2>Welcome to ApotekKu</h2>

      <?php if(!empty($msg)): ?>
        <div class="<?= $msg['type']=='error'?'error':'notice' ?>">
          <?= escape($msg['text']); ?>
        </div>
      <?php endif; ?>

      <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn" name="login">Login</button>
      </form>

      <div class="register-link">
      Don't have an account? <a href="register.php">Register</a>
      </div>
    </div>
  </div>
</div>

</html>

