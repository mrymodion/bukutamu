<?php
session_start();
error_reporting(E_ERROR | E_WARNING | E_PARSE);
include 'functions.php';
include 'connectmysql.php';
date_default_timezone_set("Asia/Bangkok");
$isi = $_GET['isi'];
if(empty($isi)){
	$isi = 'depan.php';
}

if($isi == 'depan.php'){
	$mulaicam = ' onload="mulaicam();"';
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Buku Tamu PN Bale Bandung</title>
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
    	body, html {
		  height: 100%;
		  margin: 0;
		  overflow: hidden;
		}

    	.btn-xlarge {
		    padding: 16px 24px;
		    font-size: 36px;
		    line-height: normal;
		    -webkit-border-radius: 8px;
		       -moz-border-radius: 8px;
		            border-radius: 8px;
		}

		.bg {
			/* The image used */
			background-image: url("img/gedung-ma.jpg");
			opacity: 0.3;
			position: fixed;
			left: 0;
			top: 0;
			/* Full height */
			height: 100%; 
			width: 100%;
			z-index: -1;
			/* Center and scale the image nicely */
			background-position: center;
			background-repeat: no-repeat;
			background-size: cover;
		}
    </style>
</head>
<body<?php echo $mulaicam;?>>

<?php

if($isi == 'list.php'){
	$linkhome = 'depan.php';
}else{
	$linkhome = 'list.php';
}
?>
<div class="bg"></div>
<div class="container-fluid">

	<div class="row text-white" style="background-image: url('img/header.jpg'); height: 84px;" onclick="window.location.href='index.php?isi=<?php echo $linkhome;?>'">
	</div>
	<?php
	include $isi;
	?>
	
	<div class="footer text-center" style="background-color: #232223; color: #B28751">
		Pengadilan Negeri Bale Bandung Kelas IA
	</div>

</div>

</body>
</html>