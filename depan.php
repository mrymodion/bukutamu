<?php
$id = buatid();
$_SESSION['idbukutamu'] = $id;
//settings
$rset = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM settings WHERE id = '1'"));
if($rset['isi_data'] == '1'){
	$btnsnap = 'disabled';
}
?>
<form action="index.php?isi=simpan.php" method="post" name="form1">
	<div class="row">
		<div class="col-sm-6">
			<img src="img/angka-satu.png" /><strong>Silahkan isi data diri Anda/<em>Please fill in your data</em></strong>
			<div class="form-group">
				<input type="input" class="form-control" style="max-width: 560px;" id="nama" name="nama" placeholder="Nama/Name" autocomplete="off" onkeyup="tombolaktif(); this.value = this.value.toUpperCase();">
			</div>
			<div class="form-group">
				<input type="input" class="form-control" style="max-width: 560px;" id="jabatan" name="jabatan" placeholder="Pekerjaan & Instansi/Work & Institution" autocomplete="off" onkeyup="tombolaktif(); this.value = this.value.toUpperCase();">
			</div>
			<div class="form-group">
				<input type="input" class="form-control" style="max-width: 560px;" id="instansi" name="instansi" placeholder="Alamat/Address/Country" autocomplete="off" onkeyup="tombolaktif(); this.value = this.value.toUpperCase();">
			</div>
			<div class="form-group">
				<input type="input" class="form-control" style="max-width: 560px;" id="keperluan" name="keperluan" placeholder="Keperluan/Tujuan" autocomplete="off" onkeyup="tombolaktif(); this.value = this.value.toUpperCase();">
			</div>
			<div>
				<video id="video" width="320" height="240" autoplay="autoplay" style="display:none"></video>
				<canvas id="canvas" width="320" height="240" style="display:none"></canvas>
			</div>
			
			
		</div>
		<div class="col-sm-6">
			<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>
			<h1 class="text-center">Buku Tamu Digital</h1>
			<h3 class="text-center"><em>Digital Guestbook</em></h3>
			<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>
			<table>
				<tr>
					<td><img src="img/angka-dua.png" alt=""></td>
					<td style="font-weight: bold;">Pandang ke kamera, kemudian klik tombol di bawah untuk mengambil foto<br><em>Look in the direction of the camera, then click the button below to take a photo</em></td>
				</tr>
			</table>
			<div style="float: right;">
				<button class="btn btn-xlarge" type="button" id="snap" <?php echo $btnsnap;?> style="border-radius: 50%; background-color: #B28751; border-color: #232223; border-width: 5px;"><span class="oi oi-camera-slr" aria-hidden="true"></span></button>
				<button class="btn btn-xlarge" type="button" id="retake" value="Ulangi" style="display:none; border-radius: 50%; border-color: #B28751; border-width: 5px;"><span class="oi oi-reload" aria-hidden="true"></button>
				<button type="submit" id="simpandata" class="btn btn-xlarge" style="display: none; border-radius: 50%; background-color: #B28751; border-color: #232223; border-width: 5px;""><span class="oi oi-check" aria-hidden="true"></button>
			</div>
		</div>
	</div>
</form>
<script>
$('#nama, #jabatan, #instansi,#keperluan').onScreenKeyboard({
		'draggable': true,
		'rewireReturn': 'search',
		'rewireTab': true,
		'topPosition': '140px',
		'leftPosition': '665px'
	});


function tombolaktif(){
	var sett = "<?php echo $rset['isi_data'];?>";
	if(sett == '1'){
		if(document.getElementById("nama").value.length > 0 && document.getElementById("jabatan").value.length > 0 && document.getElementById("instansi").value.length > 0 && document.getElementById("keperluan").value.length > 0 ){
			document.getElementById("snap").disabled = false;
		}else{
			document.getElementById("snap").disabled = true;
		}
	}
}

// Grab elements, create settings, etc.
var video = document.getElementById('video');

// Get access to the camera!
function mulaicam(){
	if(navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
		// Not adding `{ audio: true }` since we only want video now
		navigator.mediaDevices.getUserMedia({ video: true }).then(function(stream) {
			//video.src = window.URL.createObjectURL(stream);
			video.srcObject = stream;
			video.play();
		});
	}
	document.getElementById("video").style.display = "block";
	document.getElementById("snap").style.display = "block";
	//document.getElementById("startcam").style.display = "none";
}

// Elements for taking the snapshot
var canvas = document.getElementById('canvas');
var context = canvas.getContext('2d');
var video = document.getElementById('video');

// Trigger photo take
document.getElementById("snap").addEventListener("click", function() {
	context.drawImage(video, 0, 0, 320, 240);
	document.getElementById("video").style.display = "none";
	document.getElementById("snap").style.display = "none";
	document.getElementById("canvas").style.display = "block";
	document.getElementById("retake").style.display = "inline";
	document.getElementById("simpandata").style.display = "inline";
	//save to disk
	var canvasData = canvas.toDataURL("image/jpg");
	var ajax = new XMLHttpRequest();
	ajax.open("POST",'ajax_imgsave.php',true);
	ajax.setRequestHeader('Content-Type', 'application/octet-stream');
	ajax.send(canvasData);
	//id foto
});
//ulangi

document.getElementById("retake").addEventListener("click", function() {
	document.getElementById("video").style.display = "block";
	document.getElementById("snap").style.display = "block";
	document.getElementById("canvas").style.display = "none";
	document.getElementById("retake").style.display = "none";
	document.getElementById("simpandata").style.display = "none";
}); 


</script>