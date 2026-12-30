<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Cetak Buku Tamu</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="assets/datepicker/css/bootstrap-datepicker3.css"/>
    <link rel="stylesheet" href="assets/open-iconic/font/css/open-iconic-bootstrap.css">
    <link rel="stylesheet" href="assets/on-screen-keyboard/onScreenKeyboard.css">
    <link rel="stylesheet" href="assets/css/bukutamu.css"/>
    <script src="assets/jquery/jquery-3.3.1.min.js"></script>
    <script src="assets/bootstrap/js/bootstrap.js"></script>
    <script src="assets/datepicker/js/bootstrap-datepicker.js"></script>
    <script src="assets/popper/popper.min.js"></script>
    <script src="assets/on-screen-keyboard/jquery.onScreenKeyboard.js"></script>
    <style>
		@page{
			margin: 0;
		}
    </style>
</head>
<body onload="window:print();">
	<?php
	include 'functions.php';
	include 'connectmysql.php';
	error_reporting(E_ERROR | E_WARNING | E_PARSE);
	$rset = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM settings WHERE id = '1'"));
	$id = $_GET['id'];
	$p = $_GET['p'];
	$no = $_GET['row'];
	if(empty($p)){
		$p = 1;
	}
	$rdat = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM datatamu WHERE id = '$id'"));
	$fotofile = 'foto/'.$rdat['id'].'.jpg';
	if(file_exists($fotofile)){
		$fotopath = 'foto/'.$rdat['id'].'.jpg';
	}else{
		$fotopath = 'img/tanpafoto.jpg';
	}
	?>
	<div class="container" style="margin-top: 20px;">
		<div onclick="window.location.href='index.php?isi=list.php&p=<?php echo $p;?>'">
			<br>
			<img src="img/logo_ma_low.png" style="height: 100px; display: block; margin-right: auto; margin-left: auto;" />
			<br>
			<h2 class="text-center">Pengadilan Negeri Bale Bandung Kelas IA </h2>
			<h3 class="text-center"><em>Civil Court Bale Bandung</em></h3>
			<hr>
			<h3 class="text-center"><em><?php echo $rset['nama_acara'];?></em></h3>
			<br>
			<h4 class="text-center">Buku Tamu Digital/<em>Digital Guestbook</em></h4>
		</div>

		<table class="table">
				<tr style="border-top: 3px solid #FF9900;">
					<td>#Tamu/<em>#Guest</em></td>
					<td><strong><?php echo $no;?></strong></td>
					<td rowspan="5" style="text-align: right;"><img src="<?php echo $fotopath; ?>" style="height: 300px; border-radius: 10px;"></td>
				</tr>
				<tr>
					<td>Nama<br><em>Name</em></td>
					<td><strong><?php echo $rdat['nama'];?></strong></td>
				</tr>
				<tr>
					<td style="white-space: nowrap; width: 1%;">Pekerjaan dan Instansi<br><em>Work and Institution</em></td>
					<td><strong><?php echo $rdat['jabatan'];?></strong></td>
				</tr>
				<tr>
					<td>Alamat<br><em>Address/Country</em></td>
					<td><strong><?php echo $rdat['instansi'];?></strong></td>
				</tr>
				<tr>
					<td>Keperluan<br><em>Keperluan/Tujaun</em></td>
					<td><strong><?php echo $rdat['keperluan'];?></strong></td>
				</tr>
				<tr>
					<td>Waktu Kunjungan<br><em>Checktime</em></td>
					<td>
						<?php echo tulis_tglpanjang_waktu($rdat['checkin']) ?><br>
						<?php echo tulis_tglpanjang_waktu_en($rdat['checkin']) ?>
					</td>
				</tr>
		</table>
		<p style="text-align: center;">Terima kasih atas kunjungan Anda.<br><em>Thank you for your visit.</em></p>
	</div>
</body>
</html>