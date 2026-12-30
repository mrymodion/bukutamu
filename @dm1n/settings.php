<h4>Pengaturan Buku Tamu</h4>
<?php
$rdat = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM settings WHERE id = '1'"));
?>
<form method="post" action="index.php?isi=settings-simpan.php">
	<table class="table table-striped table-hover">
		<tr>
			<td>Wajib Mengisi Data</td>
			<td>
				<div class="form-group">
					<select name="isi_data" class="form-control" style="max-width: 100px;">
						<option value="1" <?php if($rdat['isi_data'] == 1){echo 'selected';}?>>Ya</option>
						<option value="0" <?php if($rdat['isi_data'] == 0){echo 'selected';}?>>Tidak</option>
					</select>
				</div>
			</td>
		</tr>
		<tr>
			<td style="white-space: nowrap; width: 1%;">Jumlah Data per Halaman</td>
			<td>
				<div class="form-group">
	            	<input type="text" class="form-control" id="jum_data_hal" name="jum_data_hal" value="<?php echo $rdat['jum_data_hal'];?>" autocomplete="off" required style="max-width: 50px;">
				</div>
			</td>
		</tr>
		<tr>
			<td style="white-space: nowrap; width: 1%;">Nama Acara</td>
			<td>
				<div class="form-group">
	            	<textarea name="nama_acara" id="nama_acara" class="form-control"><?php echo $rdat['nama_acara'];?></textarea>
				</div>
			</td>
		</tr>
	</table>
	<button type="submit" class="btn btn-warning">Simpan</button>
</form>