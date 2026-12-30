<?php
$id = $_POST['id'];
$page = $_POST['page'];
$nama = mysqli_real_escape_string($conn, $_POST['nama']);
$jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
$instansi = mysqli_real_escape_string($conn, $_POST['instansi']);

mysqli_query($conn, "UPDATE datatamu SET nama = '".$nama."', jabatan = '".$jabatan."', instansi = '".$instansi."' WHERE id = '".$id."'");
echo '<h4 class="text-center">Data Tamu telah diperbarui.</h4>';
$linkback = "'index.php?isi=list.php&p=".$page."'";
//auto refresh
echo '
	<html>
	<head>
	<meta http-equiv="refresh" content="1;URL='.$linkback.'">
	</head>
	<body>
	</body>
	</html>
	';
	
?>