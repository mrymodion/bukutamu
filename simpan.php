<?php
session_start();
include 'connectmysql.php';
$id = $_SESSION['idbukutamu'];
$nama = mysqli_real_escape_string($conn, $_POST['nama']);
$jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
$instansi = mysqli_real_escape_string($conn, $_POST['instansi']);
$keperluan = mysqli_real_escape_string($conn, $_POST['keperluan']);

$jtamu = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) + 1 AS jumlah FROM datatamu"));
$jum = $jtamu['jumlah'];

//simpan
mysqli_query($conn, "INSERT INTO datatamu (id, nama, jabatan, instansi,keperluan, checkin) VALUES ('".$id."', '".$nama."', '".$jabatan."', '".$instansi."', '".$keperluan."', '".date('Y-m-d H:i:s')."')");
echo mysqli_error($conn);
copy('foto/tmp/'.$id.'.jpg', 'foto/'.$id.'.jpg');
unlink('foto/tmp/'.$id.'.jpg');
echo '<p>&nbsp;</p>';
echo '<h3 class="text-center">Terima Kasih</h3>';
echo '<h4 class="text-center">Anda adalah tamu ke '.$jum.' hari ini.</h4>';
$linkback = "'index.php'";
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
