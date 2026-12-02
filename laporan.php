<?php
session_start();
if(!isset($_SESSION['id_user'])) header("location:login.php");
include 'koneksi.php';

if(isset($_POST['ubah']) && $_SESSION['role'] != 'Customer'){
  mysqli_query($conn, "UPDATE transaksi SET status_cucian='$_POST[status_cucian]' WHERE id_transaksi='$_POST[id_transaksi]'");
  echo "<script>alert('Status diupdate'); window.location='laporan.php';</script>";
  exit;
}
$dari = isset($_GET['dari']) ? $_GET['dari'] : date('Y-m-01');
$sampai = isset($_GET['sampai']) ? $_GET['sampai'] : date('Y-m-d');
?>
<!DOCTYPE html>
<html>
<head>
  <title>Laporan - Fresh Clean Laundry</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
  <style>.btn-primary{background:#0284C7;border-color:#0284C7;} @media print{.no-print{display:none;}}</style>
</head>
<body style="background:#F8FAFC; color:#1E293B;">
<nav class="navbar navbar-expand navbar-dark no-print" style="background:#1E293B;">
  <div class="container">
    <a class="navbar-brand" href="index.php"><b>Fresh Clean Laundry</b></a>
    <ul class="navbar-nav ml-auto">
      <?php if($_SESSION['role'] != 'Customer'){ ?><li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li><?php } ?>
      <?php if($_SESSION['role'] == 'Admin'){ ?><li class="nav-item"><a class="nav-link" href="layanan.php">Layanan</a></li><?php } ?>
      <?php if($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Kasir'){ ?><li class="nav-item"><a class="nav-link" href="transaksi.php">Transaksi</a></li><?php } ?>
      <li class="nav-item"><a class="nav-link active" href="laporan.php">Laporan</a></li>
      <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
    </ul>
  </div>
</nav>
<div class="container mt-4">
  <h3>Laporan Transaksi &amp; Status Pencucian</h3>
  <form method="GET" class="form-inline bg-white p-3 border mb-3 no-print">
    Dari Tanggal <input type="date" name="dari" class="form-control mx-2" value="<?php echo $dari; ?>">
    Sampai Tanggal <input type="date" name="sampai" class="form-control mx-2" value="<?php echo $sampai; ?>">
    <button type="submit" class="btn btn-primary mr-2">Filter</button>
    <?php if($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Kasir'){ ?><button type="button" class="btn text-white" style="background:#1E293B;" onclick="window.print()">Cetak Laporan</button><?php } ?>
  </form>
  <table class="table table-bordered bg-white">
    <tr><th>No</th><?php if($_SESSION['role'] != 'Customer'){ ?><th>Tanggal</th><?php } ?><th>Customer</th><?php if($_SESSION['role'] != 'Customer'){ ?><th>No. HP</th><th>Layanan</th><th>Berat</th><th>Total</th><?php } ?><th>Status</th></tr>
    <?php
    $no = 1; $tot = 0;
    $q = mysqli_query($conn, "SELECT t.*, c.nama, c.no_hp, l.nama_layanan FROM transaksi t JOIN customer c ON t.id_customer=c.id_customer JOIN layanan l ON t.id_layanan=l.id_layanan WHERE t.tanggal BETWEEN '$dari' AND '$sampai' ORDER BY t.id_transaksi DESC");
    while($d = mysqli_fetch_assoc($q)){
      $tot += $d['total_harga'];
    ?>
    <tr>
      <td><?php echo $no++; ?></td><?php if($_SESSION['role'] != 'Customer'){ ?><td><?php echo $d['tanggal']; ?></td><?php } ?><td><?php echo $d['nama']; ?></td><?php if($_SESSION['role'] != 'Customer'){ ?><td><?php echo $d['no_hp']; ?></td><td><?php echo $d['nama_layanan']; ?></td><td><?php echo $d['berat_kg']; ?> Kg</td><td>Rp <?php echo number_format($d['total_harga']); ?></td><?php } ?>
      <td>
        <?php if($_SESSION['role'] != 'Customer'){ ?>
        <form method="POST" class="form-inline">
          <input type="hidden" name="id_transaksi" value="<?php echo $d['id_transaksi']; ?>">
          <select name="status_cucian" class="form-control form-control-sm mr-1">
            <option <?php if($d['status_cucian']=='Proses Cuci') echo 'selected'; ?>>Proses Cuci</option>
            <option <?php if($d['status_cucian']=='Selesai') echo 'selected'; ?>>Selesai</option>
            <option <?php if($d['status_cucian']=='Dikeringkan') echo 'selected'; ?>>Dikeringkan</option>
            <option <?php if($d['status_cucian']=='Diambil') echo 'selected'; ?>>Diambil</option>
          </select>
          <button type="submit" name="ubah" class="btn btn-success btn-sm no-print">Update</button>
        </form>
        <?php } else { echo "<b>$d[status_cucian]</b>"; } ?>
      </td>
    </tr>
    <?php } ?>
    <?php if($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Kasir'){ ?><tr><td colspan="6"><b>Total Pendapatan</b></td><td colspan="2"><b>Rp <?php echo number_format($tot); ?></b></td></tr><?php } ?>
  </table>
</div>  
</body>
</html>