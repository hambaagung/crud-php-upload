<?php
include "config.php";

$id = $_POST['id'];
$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];

$hobi = isset($_POST['hobi']) ? implode(",", $_POST['hobi']) : "";

// Ambil data lama
$lama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM siswa WHERE id=$id"));

$foto = $lama['foto'];
$dokumen = $lama['dokumen'];

// Jika upload foto baru
if($_FILES['foto']['name'] != ""){
    $foto = $_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'],"uploads/".$foto);
}

// Jika upload dokumen baru
if($_FILES['dokumen']['name'] != ""){
    $dokumen = $_FILES['dokumen']['name'];
    move_uploaded_file($_FILES['dokumen']['tmp_name'],"uploads/".$dokumen);
}

mysqli_query($conn,"UPDATE siswa SET
nama='$nama',
email='$email',
password='$password',
tanggal_lahir='$tanggal_lahir',
jenis_kelamin='$jenis_kelamin',
alamat='$alamat',
hobi='$hobi',
foto='$foto',
dokumen='$dokumen'
WHERE id=$id");

header("Location: index.php");