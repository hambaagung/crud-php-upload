<?php
$conn = mysqli_connect("localhost", "root", "", "magang_db");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>