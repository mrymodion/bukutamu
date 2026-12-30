<?php
$id = $_POST['id'];
$page = $_POST['page'];
mysqli_query($conn, "DELETE FROM datatamu  WHERE id = '".$id."'");
unlink('../foto/'.$id.'.jpg');
echo '<h4 class="text-center">Data Tamu telah <strong><span class="text-danger">DIHAPUS!.</span></strong></h4>';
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