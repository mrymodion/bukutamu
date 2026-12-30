<?php
$p = $_GET['p'];
//settings
$rset = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM settings WHERE id = '1'"));

//paging-----
$jtamu = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) AS jumlah FROM datatamu"));
$jumdata = $jtamu['jumlah'];
if(empty($p)){
	$p = 1;
}

$limdata = $rset['jum_data_hal']; //data perhalaman
$q = ($p-1)*$limdata;
$jumhal = ceil($jumdata/$limdata);
//paging-----
$qdat = mysqli_query($conn, "SELECT * FROM datatamu ORDER BY id DESC LIMIT ".$q.", ".$limdata);
/*
if($p > 1){
	$no = $q+1;
}else{
	$no = 1;
}
*/
if(mysqli_num_rows($qdat) < 1){
	echo '<p><em>Belum Ada Data</em></p>';
}
$no = $jtamu['jumlah']-$q;
?>
<h4>Data Pengunjung/<em>Visitors</em> (<?php echo $jumdata;?>)</h4>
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
<!-- Modal Lihat Data -->
<div class="modal fade" id="modal<?php echo $rdat['id'];?>">
	<div class="modal-dialog">
		<div class="modal-content">
			<!-- Modal Header -->
			<div class="modal-header" style="background-color: #B28751; color: wheat;">
				<h4 class="modal-title"><?php echo $rdat['nama'] ?></h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<!-- Modal body -->
			<div class="modal-body">
				<?php
				$fotofile = 'foto/'.$rdat['id'].'.jpg';
				if(file_exists($fotofile)){
					$fotopath = 'foto/'.$rdat['id'].'.jpg';
				}else{
					$fotopath = 'img/tanpafoto.jpg';
				}

				?>
				
				<img src="<?php echo $fotopath;?>" style="width: 100%;">
				<h4 class="text-center"><?php 
				echo $rdat['jabatan'].'<br>'.$rdat['instansi'];
				?>
				</h4>
			</div>
			<div class="modal-footer">
				<?php echo tulis_tgl_waktu_garing_pendek($rdat['checkin']); ?>&nbsp;&nbsp;
				<button class="btn" style="background-color: #232223; color: wheat;" onclick="window.location.href='cetak.php?id=<?php echo $rdat['id'];?>&p=<?php echo $p;?>&row=<?php echo $no;?>'">PRINT</button>
			</div>
		</div>
	</div>
</div>
<!--- end modal-->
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
				echo '<li class="page-item"><a class="page-link" href="index.php?isi=list.php&p='.$i.'" style="color: #232223;">'.$i.'</a></li>';
			}else{
				echo '<li class="page-item active"><a class="page-link" style="background-color: #B28751; border-color: #B28751;">'.$i.'</a></li>';
			}
			$i++;
		}
		echo '</ul>';
	echo '</nav>';
}
?>