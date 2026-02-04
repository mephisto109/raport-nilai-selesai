<?php 

include 'koneksi_rahma.php';

$id_nilai_rahma = $_GET['id_nilai'];
 
mysqli_query($koneksiRahma,"DELETE from tbl_nilai_rahma where id_nilai='$id_nilai_rahma'");
 
echo "<script>alert('✅ Data Berhasil Dihapus!'); window.location='read_nilai_rahma.php';</script>";
 
?>