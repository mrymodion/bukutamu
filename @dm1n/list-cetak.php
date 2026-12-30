<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Cetak Buku Tamu</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="../assets/datepicker/css/bootstrap-datepicker3.css"/>
    <link rel="stylesheet" href="../assets/open-iconic/font/css/open-iconic-bootstrap.css">
    <link rel="stylesheet" href="../assets/on-screen-keyboard/onScreenKeyboard.css">
    <link rel="stylesheet" href="../assets/css/bukutamu.css"/>
    <script src="../assets/jquery/jquery-3.3.1.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.js"></script>
    <script src="../assets/datepicker/js/bootstrap-datepicker.js"></script>
    <script src="../assets/popper/popper.min.js"></script>
    <script src="../assets/on-screen-keyboard/jquery.onScreenKeyboard.js"></script>
    <style>
		@page{
			margin: 0;
		}
    </style>
</head>
<body onload="window:print();">
	<?php
	error_reporting(E_ERROR | E_WARNING | E_PARSE);
	include '../functions.php';
	include '../connectmysql.php';
	$rset = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM settings WHERE id = '1'"));
	$jtamu = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM datatamu"));
	$qdat = mysqli_query($conn, "SELECT * FROM datatamu")
	?>
	<div class="container" style="margin-top: 50px; margin-bottom: 50px;">
		<div>
			<table>
				<tr>
					<td><img src="../img/logo_ma_low.png" style="height: 75px;"/></td>
					<td style="padding-left: 20px;">
						<span style="font-weight: bold; font-size: 2em;">Pengadilan Negeri Bale Bandung</span><br>
						<span style="font-weight: bold; font-size: 1.5em;"><em>Civil Court of the Bale Bandung</em></span>
					</td>
				</tr>
			</table>
			<hr>
			<h4><?php echo $rset['nama_acara'];?></h4>
			<p class="text-center"><strong>Daftar Nama Tamu/<em>Guests List</em></strong><br>Jumlah Tamu: <?php echo $jtamu['jumlah'];?> orang</p>
		</div>
		<?php
		$jumbarisawal = 5;
		$jumbaris = 6;
		$barisdata = 1;
		$hal = 1;
		$no = 1;
		while($rdat = mysqli_fetch_array($qdat)){
		$fotofile = '../foto/'.$rdat['id'].'.jpg';
		if(file_exists($fotofile)){
			$fotopath = '../foto/'.$rdat['id'].'.jpg';
		}else{
			$fotopath = '../img/tanpafoto.jpg';
		}
		?>
		<table class="table">
				<tr style="border-top: 3px solid #FF9900;">
					<td>No. dan Nama/<em>Serial and Name</em></td>
					<td><strong><?php echo '['.$no.'] '.$rdat['nama'];?></strong></td>
					<td rowspan="4" style="text-align: right;"><img src="<?php echo $fotopath;?>" style="height: 200px; border-radius: 10px;"></td>
				</tr>
				<tr>
					<td>Pekerjaan dan Instansi<br><em>Work and Institution</em></td>
					<td><strong><?php echo $rdat['jabatan'];?></strong></td>
				</tr>
				<tr>
					<td>Alamat/<em>Address/Country</em></td>
					<td><strong><?php echo $rdat['instansi'];?></strong></td>
				</tr>
				<tr>
					<td>Waktu Kunjungan/<em>Checktime</em></td>
					<td>
						<?php echo tulis_tgl_waktu_garing_pendek($rdat['checkin']); ?>
					</td>
				</tr>
		</table>
		<!--<p style="page-break-after: always;">&nbsp;</p>-->
		<?php
			if($hal == 1){
				if($jumbarisawal > $barisdata){
					$barisdata++;
				}else{
					$barisdata = 1;
					$hal++;
					echo '<p style="page-break-after: always;">&nbsp;</p><p>&nbsp;</p><br>';
				}
			}else{
				if($jumbaris > $barisdata){
					$barisdata++;
				}else{
					$barisdata = 1;
					$hal++;	
					echo '<p style="page-break-after: always;">&nbsp;</p><p>&nbsp;</p><br>';
				}
			}
			$no++;
		}
		?>
	</div>
</body>
</html>