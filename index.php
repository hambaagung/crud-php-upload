<?php include "config.php"; ?>

<h2>Data Siswa</h2>

<a href="create.php">Tambah Data</a>
<br><br>

<form method="GET">
Search:
<input type="text" name="keyword" value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
<button type="submit">Cari</button>
</form>

<br>

<?php
$order = "ASC";
if(isset($_GET['sort'])){
    $order = $_GET['sort'] == "DESC" ? "DESC" : "ASC";
}

if(isset($_GET['keyword']) && $_GET['keyword'] != ""){
    $keyword = mysqli_real_escape_string($conn, $_GET['keyword']);
    $query = "SELECT * FROM siswa 
              WHERE nama LIKE '%$keyword%' 
              ORDER BY nama $order";
}else{
    $query = "SELECT * FROM siswa ORDER BY nama $order";
}

$result = mysqli_query($conn,$query);
?>

<a href="?sort=ASC">Sort A-Z</a> |
<a href="?sort=DESC">Sort Z-A</a>

<table border="1" cellpadding="10">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Jenis Kelamin</th>
    <th>Foto</th>
    <th>Dokumen</th>
    <th>Aksi</th>
</tr>

<?php
$no=1;
while($row = mysqli_fetch_assoc($result)){
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['jenis_kelamin']; ?></td>

    <td>
        <?php if(!empty($row['foto']) && file_exists("uploads/".$row['foto'])){ ?>
            <img src="uploads/<?= $row['foto']; ?>" width="70">
        <?php } else { ?>
            Tidak ada foto
        <?php } ?>
    </td>

    <td>
        <?php if(!empty($row['dokumen']) && file_exists("uploads/".$row['dokumen'])){ ?>
            <a href="uploads/<?= $row['dokumen']; ?>" target="_blank">Lihat PDF</a>
        <?php } else { ?>
            Tidak ada dokumen
        <?php } ?>
    </td>

    <td>
        <a href="edit.php?id=<?= $row['id']; ?>">Edit</a> |
        <a href="delete.php?id=<?= $row['id']; ?>" 
           onclick="return confirm('Yakin ingin hapus?')">Delete</a>
    </td>
</tr>

<?php } ?>

</table>