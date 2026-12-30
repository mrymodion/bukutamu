<?php
$isi_data = $_POST['isi_data'];
$jum_data_hal = $_POST['jum_data_hal'];
$nama_acara = mysqli_real_escape_string($conn, $_POST['nama_acara']);

mysqli_query($conn, "UPDATE settings SET isi_data = '".$isi_data."', jum_data_hal = '".$jum_data_hal."', nama_acara = '".$nama_acara."' WHERE id = '1'");
echo '<h4 class="text-center">Pengaturan Telah Disimpan.</h4>';
$linkback = "'index.php?isi=settings.php'";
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