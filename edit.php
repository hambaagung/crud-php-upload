<?php
include "config.php";

$id = intval($_GET['id']); // lebih aman
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE id=$id"));

$hobi_array = explode(",", $data['hobi']);
?>

<h2>Edit Data</h2>

<form action="update.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $data['id']; ?>">
<input type="hidden" name="foto_lama" value="<?= $data['foto']; ?>">
<input type="hidden" name="dokumen_lama" value="<?= $data['dokumen']; ?>">

Nama:
<input type="text" name="nama" value="<?= $data['nama']; ?>" required><br><br>

Email:
<input type="email" name="email" value="<?= $data['email']; ?>" required><br><br>

Password:
<input type="text" name="password" value="<?= $data['password']; ?>" required><br><br>

Tanggal Lahir:
<input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir']; ?>"><br><br>

Jenis Kelamin:
<input type="radio" name="jenis_kelamin" value="Laki-laki"
<?= $data['jenis_kelamin']=="Laki-laki" ? "checked" : "" ?>> Laki-laki

<input type="radio" name="jenis_kelamin" value="Perempuan"
<?= $data['jenis_kelamin']=="Perempuan" ? "checked" : "" ?>> Perempuan
<br><br>

Hobi:
<input type="checkbox" name="hobi[]" value="Coding"
<?= in_array("Coding",$hobi_array) ? "checked" : "" ?>> Coding

<input type="checkbox" name="hobi[]" value="Gaming"
<?= in_array("Gaming",$hobi_array) ? "checked" : "" ?>> Gaming

<input type="checkbox" name="hobi[]" value="Membaca"
<?= in_array("Membaca",$hobi_array) ? "checked" : "" ?>> Membaca

<input type="checkbox" id="lainnyaCheck" onclick="toggleLainnya()"> Lainnya
<br><br>

<input type="text" name="hobi_lainnya" id="hobiLainnya"
placeholder="Tulis hobi lainnya..."
style="display:none;">
<br><br>

Alamat:
<textarea name="alamat"><?= $data['alamat']; ?></textarea><br><br>

Foto Lama:
<br>
<?php if(!empty($data['foto']) && file_exists("uploads/".$data['foto'])){ ?>
    <img src="uploads/<?= $data['foto']; ?>" width="80">
<?php } else { echo "Tidak ada foto"; } ?>
<br><br>

Upload Foto Baru:
<input type="file" name="foto" accept="image/*" onchange="previewImage(event)">
<br>
<img id="preview" width="100" style="display:none;">
<br><br>

Dokumen Lama:
<br>
<?php if(!empty($data['dokumen']) && file_exists("uploads/".$data['dokumen'])){ ?>
    <a href="uploads/<?= $data['dokumen']; ?>" target="_blank">Lihat Dokumen</a>
<?php } else { echo "Tidak ada dokumen"; } ?>
<br><br>

Upload Dokumen Baru:
<input type="file" name="dokumen" accept="application/pdf">
<br><br>

<button type="submit">Update</button>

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