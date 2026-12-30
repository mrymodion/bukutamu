<?php
error_reporting(E_ERROR | E_WARNING | E_PARSE);
$servername = "localhost";
$serveruser = "root";
$serverpass = "Bandung22";

//koneksi
$conn = new MySQLi($servername, $serveruser, $serverpass);

//cek koneksi
if($conn->connect_error){
	die("Koneksi ke Database Gagal: ".$conn->connect_error);
}

mysqli_select_db($conn, "bukutamu");
?>
