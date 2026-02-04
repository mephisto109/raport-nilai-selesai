<?php
include 'koneksi_rahma.php';
$id_kelas = $_GET['id_kelas'] ?? '';
$semester = $_GET['semester'] ?? '';
$tahun_ajaran = $_GET['tahun_ajaran'] ?? '';
$where = [];

if ($id_kelas != '') {
    $where[] = "tbl_siswa_rahma.id_kelas = '$id_kelas'";
}

$where_sql = '';
if (!empty($where)) {
    $where_sql = 'WHERE ' . implode(' AND ', $where);
}

$dataRahma = mysqli_query(
    $koneksiRahma,
    "SELECT tbl_siswa_rahma.nis, 
            tbl_siswa_rahma.nama, 
            tbl_siswa_rahma.tempat_lahir, 
            tbl_siswa_rahma.tanggal_lahir, 
            tbl_siswa_rahma.alamat, 
            tbl_kelas_rahma.nama_kelas
     FROM tbl_siswa_rahma
     INNER JOIN tbl_kelas_rahma 
        ON tbl_siswa_rahma.id_kelas = tbl_kelas_rahma.id_kelas
     INNER JOIN tbl_nilai_rahma
        ON tbl_nilai_rahma.nis = tbl_siswa_rahma.nis
     $where_sql
     GROUP BY 
            tbl_nilai_rahma.nis"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css_tampilan_rahma.css">
    <title>Data Siswa</title>
</head>

<body>
    <center>
        <h2>Data Siswa</h2>

        <form method="GET">
            Kelas :
            <select name='id_kelas'>
                <option value="">-- Semua Kelas --</option>
                <?php
                $queryKelasRahma = mysqli_query($koneksiRahma, "SELECT * FROM tbl_kelas_rahma ORDER BY nama_kelas");
                while ($kelasRahma = mysqli_fetch_assoc($queryKelasRahma)) {
                    $listRahma = ($id_kelas == $kelasRahma['id_kelas']) ? 'selected' : '';
                    echo "<option value= '{$kelasRahma['id_kelas']}' $listRahma >{$kelasRahma['nama_kelas']}></option>";
                }
                ?>
            </select>

            <button type='submit'>filter</button>
            <a href="read_nilai_persiswa_rahma.php">Reset</a>
        </form>

        <table>
            <tr>
                <th>Nis</th>
                <th>Nama</th>
                <th>Tempat, Tanggal Lahir</th>
                <th>Alamat</th>
                <th>Kelas</th>
                <th>Cetak </th>
            </tr>

            <?php while ($dRahma = mysqli_fetch_assoc($dataRahma)) { ?>
                <tr>
                    <td><?php echo $dRahma["nis"]; ?></td>
                    <td><?php echo $dRahma["nama"]; ?></td>
                    <td><?php echo $dRahma["tempat_lahir"] . ", " . $dRahma["tanggal_lahir"]; ?></td>
                    <td><?php echo $dRahma["alamat"]; ?></td>
                    <td><?php echo $dRahma["nama_kelas"]; ?></td>

                    <td><a style="padding: 7px;background-color:rgb(130, 209, 255);color: white;border: none;border-radius: 5px;cursor: pointer;text-decoration: none;"
                            href="fpdf/print_nilai_rahma.php?nis=<?php echo $dRahma['nis']; ?>&semester=1">Semester 1</a>
                        <a style="padding: 7px;background-color:rgb(130, 209, 255);color: white;border: none;border-radius: 5px;cursor: pointer;text-decoration: none;"
                            href="fpdf/print_nilai_rahma.php?nis=<?php echo $dRahma['nis']; ?>&semester=2">Semester 2</a><br>
                    </td>
                </tr>
            <?php } ?>

        </table>
        <a href="read_nilai_rahma.php"><input type=submit value="kembali"></a>
    </center>
</body>

</html>