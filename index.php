<?php
session_start();
if(!isset($_SESSION['id_user'])) header("location:login.php");
if($_SESSION['role'] == 'Customer'){ header("location:laporan.php"); exit; }
include 'koneksi.php';

$c = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM customer"));
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM transaksi WHERE status_cucian='Proses Cuci'"));
$t = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM transaksi"));
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - Fresh Clean Laundry</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>
<body style="background:#F8FAFC; color:#1E293B;">
<nav class="navbar navbar-expand navbar-dark" style="background:#1E293B;">
  <div class="container">
    <a class="navbar-brand" href="index.php"><b>Fresh Clean Laundry</b></a>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a class="nav-link active" href="index.php">Dashboard</a></li>
      <?php if($_SESSION['role'] == 'Admin'){ ?><li class="nav-item"><a class="nav-link" href="layanan.php">Layanan</a></li><?php } ?>
      <?php if($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Kasir'){ ?><li class="nav-item"><a class="nav-link" href="transaksi.php">Transaksi</a></li><?php } ?>
      <li class="nav-item"><a class="nav-link" href="laporan.php">Laporan</a></li>
      <li class="nav-item"><a class="nav-link" href="logout.php" onclick="return confirm('Yakin logout?')">Logout</a></li>
    </ul>
  </div>
</nav>
<div class="container mt-4">
  <div class="alert alert-info">
    Selamat datang, <b><?php echo $_SESSION['nama']; ?></b> (<?php echo $_SESSION['role']; ?>)!
  </div>
  <br>
  <div class="row">
    <div class="col-md-4"><div class="p-3 bg-white border"><h6>Total Customer</h6><h3><?php echo $c['jml']; ?></h3></div></div>
    <div class="col-md-4"><div class="p-3 bg-white border"><h6>Cucian Proses</h6><h3><?php echo $p['jml']; ?></h3></div></div>
    <div class="col-md-4"><div class="p-3 bg-white border"><h6>Total Transaksi</h6><h3><?php echo $t['jml']; ?></h3></div></div>
  </div>
</div>
</body>
</html>