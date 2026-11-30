<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
  $u = $_POST['username'];
  $p = $_POST['password'];
  $q = mysqli_query($conn, "SELECT * FROM user WHERE username='$u' AND password='$p'");
  if(mysqli_num_rows($q) > 0){
    $d = mysqli_fetch_assoc($q);
    $_SESSION['id_user'] = $d['id_user'];
    $_SESSION['nama'] = $d['nama'];
    $_SESSION['role'] = $d['role'];
    header("location:index.php");
    exit;
  } else {
    $err = "Username atau password salah!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - Fresh Clean Laundry</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <style>.btn-primary{background:#0284C7;border-color:#0284C7;}</style>
</head>
<body style="background:#F8FAFC; color:#1E293B;">
<div class="container">
  <div class="row justify-content-center" style="margin-top:110px;">
    <div class="col-md-4 bg-white p-3 border">
      <h5 class="text-center"><b>Fresh Clean Laundry</b></h5>
      <hr>
      <?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
      <form method="POST">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-control" placeholder="Masukan username" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" placeholder="Masukan password" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary btn-block">Login</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
