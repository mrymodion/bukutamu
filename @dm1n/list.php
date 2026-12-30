<?php
$p = $_GET['p'];
//settings
$rset = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM settings WHERE id = '1'"));

//paging-----
$jtamu = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM datatamu"));
$jumdata = $jtamu['jumlah'];
if($jumdata < 1){
	die("Belum ada data tamu.");
}
if(empty($p)){
	$p = 1;
}

$limdata = $rset['jum_data_hal']; //data perhalaman
$q = ($p-1)*$limdata;
$jumhal = ceil($jumdata/$limdata);
if($p > $jumhal){
	header("Location:index.php?isi=list.php&p=$jumhal");
}
//paging-----
$qdat = mysqli_query($conn, "SELECT * FROM datatamu ORDER BY id DESC LIMIT ".$q.", ".$limdata);
/*
if($p > 1){
	$no = $q+1;
}else{
	$no = 1;
}*/
$no = $jumdata - $q;
if(mysqli_num_rows($qdat) < 1){
	echo '<p><em>Belum Ada Data</em></p>';
}

?>
<h4>Data Pengunjung (<?php echo $jumdata;?>)</h4>
<table class="table table-striped table-hover">
<?php
while($rdat = mysqli_fetch_array($qdat)){
?>
	<tr data-toggle="modal" data-target="#modal<?php echo $rdat['id'];?>">
		<td style="white-space: nowrap; width: 1%;">
			<?php echo $no; ?>.
		</td>
		<td>
			<?php echo '<strong>'.$rdat['nama'].'</strong> - '.$rdat['jabatan'].' - '.$rdat['instansi']; ?>
		</td>
		<td class="text-right">
			<?php echo tulis_tgl_waktu_garing_pendek($rdat['checkin']); ?>
		</td>
	</tr>
<!-- Modal Edit Data -->
<div class="modal fade" id="modal<?php echo $rdat['id'];?>">
	<div class="modal-dialog">
		<div class="modal-content">
			<!-- Modal Header -->
			<div class="modal-header bg-warning">
				<h4 class="modal-title">Edit Data Tamu</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<!-- Modal body -->
			<div class="modal-body">
				<form method="post" action="index.php?isi=update.php" id="edit<?php echo $rdat['id'];?>">
					<input type="hidden" name="id" id="id" value="<?php echo $rdat['id'];?>">
					<input type="hidden" name="page" id="page" value="<?php echo $p;?>">
					<div class="form-group text-center">
						<img src="../foto/<?php echo $rdat['id'].'.jpg';?>" style="width: 75%;">
					</div>
					</h4>
					<div class="form-group">
	            		<input type="text" class="form-control" id="nama" name="nama" value="<?php echo $rdat['nama'];?>" placeholder="Nama Tamu" autocomplete="off" required onkeyup="this.value = this.value.toUpperCase();">
					</div>
					<div class="form-group">
	            		<input type="text" class="form-control" id="jabatan" name="jabatan" value="<?php echo $rdat['jabatan'];?>" placeholder="Pekerjaan/Instansi" autocomplete="off" required onkeyup="this.value = this.value.toUpperCase();">
					</div>
					<div class="form-group">
	            		<input type="text" class="form-control" id="instansi" name="instansi" value="<?php echo $rdat['instansi'];?>" placeholder="Alamat" autocomplete="off" required onkeyup="this.value = this.value.toUpperCase();">
					</div>
					<button type="submit" class="btn btn-warning">Simpan</button>
					<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modalhapus<?php echo $rdat['id'];?>" data-dismiss="modal">Hapus!</button>
				</form>
			</div>
			<div class="modal-footer">
				<?php echo tulis_tgl_waktu_garing_pendek($rdat['checkin']); ?>
			</div>
		</div>
	</div>
</div>
<!-- Modal Edit Selesai -->
<!-- Modal Hapus Data -->
<div class="modal fade" id="modalhapus<?php echo $rdat['id'];?>">
	<div class="modal-dialog">
		<div class="modal-content">
			<!-- Modal Header -->
			<div class="modal-header bg-danger">
				<h4 class="modal-title text-white">Hapus Data</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<!-- Modal body -->
			<div class="modal-body">
				<form method="post" action="index.php?isi=hapus.php" id="hapus<?php echo $rdat['id'];?>">
					Apakah Anda Yakin akan <strong><span class="text-danger">MENGHAPUS</span></strong> Data Tamu<br>
					<strong><?php echo $rdat['nama'];?></strong><br><br>
					<input type="hidden" name="id" name="id" value="<?php echo $rdat['id'];?>">
					<input type="hidden" name="page" id="page" value="<?php echo $p;?>">
					<button type="submit" class="btn btn-danger">Hapus</button>
				</form>
			</div>
		</div>
	</div>
</div>
<!-- Modal Hapus Selesai -->
<?php
$no--;
}
?>
</table>
<?php
if($jumdata > $limdata){
	echo '<nav>';
		echo '<ul class="pagination">';
		$i = 1;
		while($i <= $jumhal){
			if($i != $p){
				echo '<li class="page-item"><a class="page-link text-warning" href="index.php?isi=list.php&p='.$i.'">'.$i.'</a></li>';
			}else{
				echo '<li class="page-item active"><a class="page-link bg-warning border-warning" >'.$i.'</a></li>';
			}
			$i++;
		}
		echo '</ul>';
	echo '</nav>';
}
?>
<br>