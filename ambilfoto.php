<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Ambil Foto</title>
</head>

<body onload="mulaicam()">
<h2>Ambil Foto Menggunakan Webcam</h2>
<p style="font-size:small">Kode dibuat oleh: <strong>PTIP</strong> - 2021</p>
<!-- AMBIL FOTO MULAI -->
<video id="video" width="320" height="240" autoplay="autoplay" style="display:none"></video>
          <canvas id="canvas" width="320" height="240" style="display:none"></canvas>
          <br />
          <input type="button" id="startcam" value="Ambil Foto" style="display:block" onclick="mulaicam()"/>
          <input type="button" id="snap" value="Simpan Foto" style="display:none"/>
          <input type="button" id="retake" value="Ulangi" style="display:none"/>
          <!--<button id="snap">Ambil Foto</button>-->
          <button id="retake" style="display:none">Ulangi</button>
          <script type="text/javascript">
// Grab elements, create settings, etc.
var video = document.getElementById('video');

// Get access to the camera!
function mulaicam(){
	if(navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
		// Not adding `{ audio: true }` since we only want video now
		navigator.mediaDevices.getUserMedia({ video: true }).then(function(stream) {
			video.src = window.URL.createObjectURL(stream);
			video.play();
		});
	}
	document.getElementById("video").style.display = "block";
	document.getElementById("snap").style.display = "block";
	document.getElementById("startcam").style.display = "none";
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
	document.getElementById("retake").style.display = "block";
	//save to disk
	var canvasData = canvas.toDataURL("image/jpg");
	var ajax = new XMLHttpRequest();
	ajax.open("POST",'ajax_imgsave.php',true);
	ajax.setRequestHeader('Content-Type', 'application/upload');
	ajax.send(canvasData);
	//id foto
});
//ulangi

document.getElementById("retake").addEventListener("click", function() {
	document.getElementById("video").style.display = "block";
	document.getElementById("snap").style.display = "block";
	document.getElementById("canvas").style.display = "none";
	document.getElementById("retake").style.display = "none";
}); 
      </script>
          <!-- AMBIL FOTO SELESAI-->
</body>
</html>