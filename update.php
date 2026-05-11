<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama_mahasiswa = $_POST['nama_mahasiswa'];
$prodi_mahasiswa= $_POST['prodi_mahasiswa'];

mysqli_query($koneksi, "UPDATE siswa SET nama='$nama_mahasiswa', prodi='$prodi_mahasiswa' WHERE id='$id'");

header("location:index.php");
?>


5. buat file hapus.php
<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id='$id'");

header("location:index.php");
?>