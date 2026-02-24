<?php
include "config.php";

// ================= DATA FORM =================
$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];

$hobi_array = isset($_POST['hobi']) ? $_POST['hobi'] : [];

if (!empty($_POST['hobi_lainnya'])) {
    $hobi_array[] = $_POST['hobi_lainnya'];
}

$hobi = implode(",", $hobi_array);

// ================= VALIDASI FOTO WAJIB =================
if(!isset($_FILES['foto']) || $_FILES['foto']['error'] != 0){
    die("Foto wajib diupload!");
}

$foto = $_FILES['foto']['name'];
$tmp_foto = $_FILES['foto']['tmp_name'];
$size_foto = $_FILES['foto']['size'];

$ext_foto = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
$allowed_ext = ['jpg','jpeg','png'];

if(!in_array($ext_foto, $allowed_ext)){
    die("Foto harus JPG, JPEG, atau PNG!");
}

$mime_foto = mime_content_type($tmp_foto);
if(!in_array($mime_foto, ['image/jpeg','image/png'])){
    die("File bukan gambar asli!");
}

if($size_foto > 2000000){
    die("Foto maksimal 2MB!");
}

$foto_baru = time()."_".$foto;
move_uploaded_file($tmp_foto, "uploads/".$foto_baru);


// ================= VALIDASI DOKUMEN WAJIB =================
if(!isset($_FILES['dokumen']) || $_FILES['dokumen']['error'] != 0){
    die("Dokumen wajib diupload!");
}

$dokumen = $_FILES['dokumen']['name'];
$tmp_dok = $_FILES['dokumen']['tmp_name'];
$size_dok = $_FILES['dokumen']['size'];

$ext = strtolower(pathinfo($dokumen, PATHINFO_EXTENSION));

if($ext !== "pdf"){
    die("Dokumen harus format PDF!");
}

$mime = mime_content_type($tmp_dok);
if($mime !== "application/pdf"){
    die("File bukan PDF asli!");
}

if($size_dok > 5000000){
    die("Dokumen maksimal 5MB!");
}

$dok_baru = time()."_".$dokumen;
move_uploaded_file($tmp_dok, "uploads/".$dok_baru);


// ================= INSERT DATABASE =================
$query = "INSERT INTO siswa
(nama,email,password,tanggal_lahir,jenis_kelamin,alamat,hobi,foto,dokumen)
VALUES
('$nama','$email','$password','$tanggal_lahir','$jenis_kelamin','$alamat','$hobi','$foto_baru','$dok_baru')";

mysqli_query($conn, $query);

header("Location: index.php");
exit;
?>