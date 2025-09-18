<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

$msg = null;
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $res = $conn->query("SELECT * FROM users WHERE email='".$conn->real_escape_string($email)."' LIMIT 1");
    if($res && $res->num_rows===1){
        $u = $res->fetch_assoc();
        $ok = password_verify($password, $u['password']) || (md5($password) === $u['password']);
        if($ok && $u['role']==='admin'){
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $u['user_id'];
            $_SESSION['admin_name'] = $u['nama'];
            header("Location: index.php"); exit;
        } else {
            $msg = 'Email/password salah atau bukan admin';
        }
    } else {
        // optional fallback hardcoded
        if($email==='admin@tokoobat.com' && $password==='admin123'){
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_name'] = 'Admin';
            header("Location: index.php"); exit;
        }
        $msg = 'Email/password salah';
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
  <title>Login Admin</title>
</head>
<body>

<div class="login-box">
  <h2>Login Admin</h2>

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

</body>
</html>
