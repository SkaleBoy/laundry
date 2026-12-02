<?php
session_start();
if(!isset($_SESSION['id_user'])) header("location:login.php");
if($_SESSION['role'] != 'Admin' && $_SESSION['role'] != 'Kasir'){ echo "<script>alert('Akses ditolak!'); window.location='index.php';</script>"; exit; }
include 'koneksi.php';

if(isset($_POST['tambah_customer'])){
  $nama = $_POST['nama'];
  $hp = $_POST['no_hp'];
  $alamat = $_POST['alamat'];
  mysqli_query($conn, "INSERT INTO customer (nama, no_hp, alamat) VALUES ('$nama', '$hp', '$alamat')");
  echo "<script>alert('Customer baru ditambahkan!'); window.location='transaksi.php';</script>";
  exit;
}

$struk = null;
if(isset($_POST['simpan'])){
  $u = $_SESSION['id_user']; $c = $_POST['id_customer']; $l = $_POST['id_layanan'];
  $b = $_POST['berat_kg']; $t = $_POST['total_harga']; $tgl = date('Y-m-d');
  mysqli_query($conn, "INSERT INTO transaksi (id_user, id_customer, id_layanan, tanggal, berat_kg, total_harga, status_cucian) VALUES ('$u', '$c', '$l', '$tgl', '$b', '$t', 'Proses Cuci')");
  $id = mysqli_insert_id($conn);
  $struk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT t.*, c.nama, l.nama_layanan FROM transaksi t JOIN customer c ON t.id_customer=c.id_customer JOIN layanan l ON t.id_layanan=l.id_layanan WHERE t.id_transaksi='$id'"));
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Transaksi - Fresh Clean Laundry</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <style>.btn-primary{background:#0284C7;border-color:#0284C7;} @media print{.no-print{display:none;}}</style>
</head>
<body style="background:#F8FAFC; color:#1E293B;">
<nav class="navbar navbar-expand navbar-dark no-print" style="background:#1E293B;">
  <div class="container">
    <a class="navbar-brand" href="index.php"><b>Fresh Clean Laundry</b></a>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
      <?php if($_SESSION['role'] == 'Admin'){ ?><li class="nav-item"><a class="nav-link" href="layanan.php">Layanan</a></li><?php } ?>
      <li class="nav-item"><a class="nav-link active" href="transaksi.php">Transaksi</a></li>
      <li class="nav-item"><a class="nav-link" href="laporan.php">Laporan</a></li>
      <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
    </ul>
  </div>
</nav>
<div class="container mt-4">
  <?php if($struk){ ?>
  <div class="bg-white p-3 border mb-3" style="max-width:360px; font-family:monospace;">
    <b>FRESH CLEAN LAUNDRY - STRUK</b><hr>
    No: #<?php echo $struk['id_transaksi']; ?> | <?php echo $struk['tanggal']; ?><br>
    Customer: <?php echo $struk['nama']; ?><br>
    Layanan: <?php echo $struk['nama_layanan']; ?> (<?php echo $struk['berat_kg']; ?> Kg)<br>
    <b>Total: Rp <?php echo number_format($struk['total_harga']); ?></b><hr>
    <button onclick="window.print()" class="btn btn-primary btn-sm no-print">Cetak Struk</button>
    <a href="transaksi.php" class="btn btn-secondary btn-sm no-print">Tutup</a>
  </div>
  <?php } ?>
  <h3 class="no-print">Data Transaksi Laundry</h3>

  <div class="mb-3 no-print">
    <button type="button" class="btn btn-success btn-sm" onclick="var f=document.getElementById('boxCust'); f.style.display = f.style.display=='none' ? 'block' : 'none';">+ Tambah Customer Baru</button>
    <form method="POST" id="boxCust" class="bg-white p-3 border mt-2" style="display:none;">
      <b>Input Customer Baru</b>
      <div class="form-row mt-2">
        <div class="col-md-4 mb-2"><input type="text" name="nama" class="form-control" placeholder="Nama Customer" required></div>
        <div class="col-md-4 mb-2"><input type="text" name="no_hp" class="form-control" placeholder="No. HP" required></div>
        <div class="col-md-4 mb-2"><input type="text" name="alamat" class="form-control" placeholder="Alamat" required></div>
      </div>
      <button type="submit" name="tambah_customer" class="btn btn-success btn-sm">Simpan Customer</button>
    </form>
  </div>

  <form method="POST" class="bg-white p-3 border no-print">
    <div class="form-group">
      <label>Customer</label>
      <select name="id_customer" class="form-control" required>
        <option value="">-- Pilih Customer --</option>
        <?php $qc = mysqli_query($conn, "SELECT * FROM customer"); while($d = mysqli_fetch_assoc($qc)) echo "<option value='$d[id_customer]'>$d[nama]</option>"; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Layanan</label>
      <select name="id_layanan" id="lyn" class="form-control" onchange="hitung()" required>
        <option value="" data-harga="0">-- Pilih Layanan --</option>
        <?php $ql = mysqli_query($conn, "SELECT * FROM layanan"); while($d = mysqli_fetch_assoc($ql)) echo "<option value='$d[id_layanan]' data-harga='$d[harga_per_kg]'>$d[nama_layanan] - Rp $d[harga_per_kg]/Kg</option>"; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Berat (Kg)</label>
      <input type="number" step="0.1" name="berat_kg" id="brt" class="form-control" placeholder="Masukan berat" oninput="hitung()" required>
    </div>
    <div class="form-group">
      <label>Total Harga (Rp)</label>
      <input type="number" name="total_harga" id="tot" class="form-control" readonly required>
    </div>
    <button type="submit" name="simpan" class="btn btn-primary">Simpan &amp; Cetak Struk</button>
  </form>
</div>
<script>
function hitung(){
  var h = document.getElementById("lyn").selectedOptions[0].getAttribute("data-harga");
  var b = document.getElementById("brt").value;
  document.getElementById("tot").value = Math.round(h * b);
}
</script>
</body>
</html>