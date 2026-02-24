<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
</head>
<body>

<h2>Tambah Data Siswa</h2>

<form action="insert.php" method="POST" enctype="multipart/form-data">

Nama:
<input type="text" name="nama" required><br><br>

Email:
<input type="email" name="email" required><br><br>

Password:
<input type="password" name="password" required><br><br>

Tanggal Lahir:
<input type="date" name="tanggal_lahir"><br><br>

Jenis Kelamin:
<input type="radio" name="jenis_kelamin" value="Laki-laki"> Laki-laki
<input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan
<br><br>

Hobi:
Hobi:
<input type="checkbox" name="hobi[]" value="Coding"> Coding
<input type="checkbox" name="hobi[]" value="Gaming"> Gaming
<input type="checkbox" name="hobi[]" value="Membaca"> Membaca

<input type="checkbox" id="lainnyaCheck" onclick="toggleLainnya()"> Lainnya
<br><br>

<input type="text" name="hobi_lainnya" id="hobiLainnya"
placeholder="Tulis hobi lainnya..."
style="display:none;">
<br><br>

Alamat:
<textarea name="alamat"></textarea><br><br>

Upload Foto (<2MB):
<input type="file" name="foto" accept="image/*" required onchange="previewImage(event)">
<br>
<img id="preview" width="150" style="display:none;">
<br><br>

Upload Dokumen PDF (<5MB):
<input type="file" name="dokumen" accept="application/pdf" required onchange="showPDFName(event)">
<br>
<span id="pdfName"></span>
<br><br>

<button type="submit">Simpan</button>

</form>

<script>
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = "block";
    }
    reader.readAsDataURL(event.target.files[0]);
}

function showPDFName(event){
    var fileName = event.target.files[0].name;
    document.getElementById("pdfName").innerHTML = "File dipilih: " + fileName;
}
</script>
<script>
function toggleLainnya() {
    var check = document.getElementById("lainnyaCheck");
    var input = document.getElementById("hobiLainnya");

    if (check.checked) {
        input.style.display = "block";
    } else {
        input.style.display = "none";
        input.value = "";
    }
}
</script>
</body>
</html>