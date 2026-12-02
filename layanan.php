<?php
session_start();
if(!isset($_SESSION['id_user'])) header("location:login.php");
if($_SESSION['role'] != 'Admin'){ echo "<script>alert('Akses ditolak!'); window.location='index.php';</script>"; exit; }
include 'koneksi.php';

if(isset($_GET['hapus'])){
    mysqli_query($conn, "DELETE FROM layanan WHERE id_layanan='$_GET[hapus]'");
    header("location:layanan.php");
    exit;
}
if(isset($_POST['simpan'])){
  $n = $_POST['nama_layanan'];
  $h = $_POST['harga_per_kg'];
  if($_POST['id_layanan'] != ""){
    mysqli_query($conn, "UPDATE layanan SET nama_layanan='$n', harga_per_kg='$h' WHERE id_layanan='$_POST[id_layanan]'");
  } else {
    mysqli_query($conn, "INSERT INTO layanan (nama_layanan, harga_per_kg) VALUES ('$n', '$h')");
  }
  echo "<script>alert('Data layanan disimpan'); window.location='layanan.php';</script>";
  exit;
}
$e = isset($_GET['edit']) ? mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM layanan WHERE id_layanan='$_GET[edit]'")) : null;
?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Layanan - Fresh Clean Laundry</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <style>.btn-primary{background:#0284C7;border-color:#0284C7;}</style>
</head>
<body style="background:#F8FAFC; color:#1E293B;">
<nav class="navbar navbar-expand navbar-dark" style="background:#1E293B;">
  <div class="container">
    <a class="navbar-brand" href="index.php"><b>Fresh Clean Laundry</b></a>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
      <li class="nav-item"><a class="nav-link active" href="layanan.php">Layanan</a></li>
      <li class="nav-item"><a class="nav-link" href="transaksi.php">Transaksi</a></li>
      <li class="nav-item"><a class="nav-link" href="laporan.php">Laporan</a></li>
      <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
    </ul>
  </div>
</nav>
<div class="container mt-4">
  <h3>Data Layanan &amp; Harga</h3>
  <form method="POST" class="bg-white p-3 border">
    <input type="hidden" name="id_layanan" value="<?php echo $e ? $e['id_layanan'] : ''; ?>">
    <div class="form-group">
      <label>Nama Layanan</label>
      <input type="text" name="nama_layanan" class="form-control" placeholder="Masukan nama layanan" value="<?php echo $e ? $e['nama_layanan'] : ''; ?>" required>
    </div>
    <div class="form-group">
      <label>Harga per Kg</label>
      <input type="number" name="harga_per_kg" class="form-control" placeholder="Masukan harga per kg" value="<?php echo $e ? $e['harga_per_kg'] : ''; ?>" required>
    </div>
    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
    <?php if($e) echo "<a href='layanan.php' class='btn btn-secondary'>Batal</a>"; ?>
  </form>
  <hr>
  <table class="table table-bordered bg-white">
    <tr><th>No</th><th>Nama Layanan</th><th>Harga/Kg</th><th>Aksi</th></tr>
    <?php
    $no = 1;
    $q = mysqli_query($conn, "SELECT * FROM layanan");
    while($r = mysqli_fetch_assoc($q)){
      echo "<tr><td>".$no++."</td><td>$r[nama_layanan]</td><td>Rp ".number_format($r['harga_per_kg'])."</td>
        <td><a href='layanan.php?edit=$r[id_layanan]' class='btn btn-warning btn-sm'>Edit</a>
        <a href='layanan.php?hapus=$r[id_layanan]' class='btn btn-danger btn-sm' onclick=\"return confirm('Hapus?')\">Hapus</a></td></tr>";
    }
    ?>
  </table>
</div>
</body>
</html>
