<?php
include 'koneksi_rahma.php';
$queryRahma = "
       SELECT tbl_nilai_rahma.id_nilai, 
                tbl_nilai_rahma.nis, 
                tbl_siswa_rahma.nama,
                tbl_siswa_rahma.id_kelas,
                tbl_nilai_rahma.id_mapel,
                tbl_mapel_rahma.id_mapel,
                tbl_mapel_rahma.nama_mapel, 
                tbl_nilai_rahma.nilai_tugas, 
                tbl_nilai_rahma.nilai_uts, 
                tbl_nilai_rahma.nilai_uas,
                tbl_nilai_rahma.deskripsi, 
                tbl_nilai_rahma.semester,
                tbl_nilai_rahma.tahun_ajaran
            FROM 
                tbl_nilai_rahma 
            INNER JOIN 
                tbl_siswa_rahma 
            ON 
                tbl_nilai_rahma.nis = tbl_siswa_rahma.nis 
            INNER JOIN 
                tbl_mapel_rahma 
            ON 
                tbl_nilai_rahma.id_mapel = tbl_mapel_rahma.id_mapel 
            ORDER BY 
                tbl_nilai_rahma.id_nilai DESC LIMIT 1;";

//query yang di atas
$dataRahma = mysqli_query($koneksiRahma, $queryRahma);
$dRahma = mysqli_fetch_assoc($dataRahma);

//buat auto increment tapi varchar
if ($dRahma) {
    $noRahma = (int) substr($dRahma['id_nilai'], 2, 3);
    $noRahma++;
} else {
    $noRahma = 1;
}

$id_nilai_rahma = "N" . str_pad($noRahma, 3, "0", STR_PAD_LEFT);


if (isset($_POST['simpan'])) {
    $nis_rahma = $_POST['nis'];
    $mapel_rahma = $_POST['mapel'];
    $nilai_tugas_rahma = $_POST['nilai_tugas'];
    $nilai_uts_rahma = $_POST['nilai_uts'];
    $nilai_uas_rahma = $_POST['nilai_uas'];
    $deskripsi_rahma = $_POST['deskripsi'];
    $semester_rahma = $_POST['semester'];
    $tahun_ajaran_rahma = $_POST['tahun_ajaran'];

    $sqlRahma = "INSERT INTO tbl_nilai_rahma (id_nilai, nis, id_mapel, nilai_tugas, nilai_uts, nilai_uas, deskripsi, semester, tahun_ajaran) VALUES 
           ('$id_nilai_rahma', '$nis_rahma', '$mapel_rahma', '$nilai_tugas_rahma', '$nilai_uts_rahma', '$nilai_uas_rahma', '$deskripsi_rahma', '$semester_rahma', '$tahun_ajaran_rahma')";

    if ($koneksiRahma->query($sqlRahma) === TRUE) {
        echo "<script>alert('✅ Data Berhasil Ditambahkan!'); window.location='read_nilai_rahma.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data :" . $koneksiRahma->error . "');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css_from_rahma.css">
    <title>detail transaksi</title>
</head>

<body>
    <center>
        <div class="container">
            <h2>Form tambah data nilai</h2>
            <form method="POST">

                <!--<label>Id Nilai : </label><input type="text" name="id_nilai" required placeholder='N..'><br><br>-->

                <label> NIS :</label><br>
                <select name="nis" required style="width: 95%; padding: 8px;margin-top: 10px;">
                    <?php
                    $nislist = mysqli_query($koneksiRahma, "SELECT * FROM tbl_siswa_rahma");
                    while ($nRahma = mysqli_fetch_assoc($nislist)) { ?>
                        <option value="<?php echo $nRahma['nis']; ?>" <?php if ($nRahma['nis'] == $dRahma['nis'])
                               echo 'selected'; ?>>
                            <?php echo $nRahma['nis'] . " - " . $nRahma['nama']; ?>
                        </option>
                    <?php } ?>
                </select><br><br>

                <label> Mata Pelajaran :</label><br>
                <select name="mapel" required style="width: 95%; padding: 8px;margin-top: 10px;">
                    <?php
                    $mapelList = mysqli_query($koneksiRahma, "SELECT * FROM tbl_mapel_rahma;");
                    while ($mRahma = mysqli_fetch_assoc($mapelList)) { ?>
                        <option value="<?php echo $mRahma['id_mapel']; ?>" <?php if ($mRahma['id_mapel'] == $dRahma['id_mapel'])
                               echo 'selected'; ?>>
                            <?php echo $mRahma['nama_mapel']; ?>
                        </option>
                    <?php } ?>
                </select><br><br>

                <label>Nilai Tugas : </label><input type="number" name="nilai_tugas" min=1 required><br><br>
                <label>Nilai UTS : </label><input type="number" name="nilai_uts" min=1 required><br><br>
                <label>Nilai UAS : </label><input type="number" name="nilai_uas" min=1 required><br><br>
                <label>Deskripsi : </label><input type="text" name="deskripsi" min=1 required><br><br>
                <label>Semester : </label><input type="number" name="semester" min=1 required><br><br>
                <label>Tahun Ajaran : </label><input type="number" name="tahun_ajaran" min=1 required><br><br>

                <input type="submit" name="simpan" value="simpan">
                <br><br>
                <a href="read_nilai_rahma.php">Kembali</a>
            </form>
        </div>
    </center>
</body>

</html>