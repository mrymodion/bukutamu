<?php
session_start();
error_reporting(E_ERROR | E_WARNING | E_PARSE);
include '../functions.php';
include '../connectmysql.php';
date_default_timezone_set("Asia/Bangkok");
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Buku Tamu Pengadilan Negeri Bale Bandung</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="../assets/datepicker/css/bootstrap-datepicker3.css"/>
    <link rel="stylesheet" href="../assets/css/bukutamu.css"/>
    <script src="../assets/jquery/jquery-3.3.1.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.js"></script>
    <script src="../assets/datepicker/js/bootstrap-datepicker.js"></script>
    <script src="../assets/popper/popper.min.js"></script>
</head>
<body>
<?php
$isi = $_GET['isi'];
?>
<div class="container-fluid">
	<div class="row text-white">
		<div class="col bg-warning">
			<h4>Admin Buku Tamu Pengadilan Negeri Bale Bandung</h4>
			<p><a href="index.php">Beranda</a> | <a href="index.php?isi=settings.php">Pengaturan</a> | <a href="list-cetak.php" target="_blank">Cetak Daftar Tamu</a> | <a href="../index.php">ke Buku Tamu</a></p>
		</div>
	</div><br>
	<?php
	
	if(empty($isi)){
		$isi = 'list.php';
	}
	include $isi;
	?>
	
	<div class="footer bg-warning text-center text-white">
		Pengadilan Negeri Bale Bandung Kelas IA
	</div>

</div>

</body>
</html>