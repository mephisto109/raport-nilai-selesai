<?php
include 'koneksi_rahma.php';

$where = [];

if (!empty($_GET['kelas'])) {
    $qkelas = $_GET['kelas'];
    $where[] = "k.id_kelas = '$qkelas'";
}

if (!empty($_GET['semester'])) {
    $semester = $_GET['semester'];
    $where[] = "n.semester = '$semester'";
}

if (!empty($_GET['tahun_ajaran'])) {
    $tahun_ajaran = $_GET['tahun_ajaran'];
    $where[] = "n.tahun_ajaran = '$tahun_ajaran '";
}

$whereSQL = '';
if (!empty($where)) {
    $whereSQL = "WHERE " . implode(" AND ", $where);
}


$dataRahma = mysqli_query(
    $koneksiRahma,
    "SELECT n.id_nilai, 
            s.nis, 
            s.nama,
            s.id_kelas,
            k.nama_kelas,
            n.id_mapel, 
            m.nama_mapel, 
            n.nilai_tugas, 
            n.nilai_uts, 
            n.nilai_uas,
            n.deskripsi, 
            n.semester,
            n.tahun_ajaran
    FROM tbl_nilai_rahma n
    INNER JOIN tbl_siswa_rahma s
        ON n.nis = s.nis
    INNER JOIN tbl_mapel_rahma m
        ON n.id_mapel = m.id_mapel
    INNER JOIN tbl_kelas_rahma k
        ON s.id_kelas = k.id_kelas
    $whereSQL
    ORDER BY nis, semester, tahun_ajaran"
);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Data Nilai</title>
    <link rel="stylesheet" href="css_tampilan_rahma.css">
</head>

<body>
    <center>
        <h2>Data Nilai</h2>

        <form method="GET">
            <label>Kelas :</label>
            <select name="kelas">
                <option value="">-- Semua --</option>
                <?php
                $listkelas = mysqli_query($koneksiRahma, "SELECT * FROM tbl_kelas_rahma");
                while ($k = mysqli_fetch_assoc($listkelas)) {
                    $selected = ($_GET['kelas'] ?? '') == $k['id_kelas'] ? 'selected' : '';
                    echo "<option value='$k[id_kelas]' $selected>$k[nama_kelas]</option>";
                }
                ?>
            </select>

            <label>Semester :</label>
            <select name="semester">
                <option value="">-- Semua --</option>
                <option value="1" <?= ($_GET['semester'] ?? '') == '1' ? 'selected' : '' ?>>1</option>
                <option value="2" <?= ($_GET['semester'] ?? '') == '2' ? 'selected' : '' ?>>2</option>
            </select>

            <label>Tahun Ajaran :</label>
            <select name="tahun_ajaran">
                <option value="">-- Semua --</option>
                <?php
                $tahun = mysqli_query($koneksiRahma, "SELECT DISTINCT tahun_ajaran FROM tbl_nilai_rahma");
                while ($t = mysqli_fetch_assoc($tahun)) {
                    $selected = ($_GET['tahun_ajaran'] ?? '') == $t['tahun_ajaran'] ? 'selected' : '';
                    echo "<option value='$t[tahun_ajaran]' $selected>$t[tahun_ajaran]</option>";
                }
                ?>
            </select>

            <button type="submit">Filter</button>
            <a href="read_nilai_rahma.php">Reset</a>

            <a style="padding: 7px;background-color:rgb(130, 209, 255);color: white;border: none;border-radius: 5px;cursor: pointer;text-decoration: none;"
                href="fpdf/print_nilai_semua_rahma.php?kelas=<?php echo isset($qkelas) ? $qkelas : 'NOT NULL'; ?>&semester=<?php echo isset($semester) ? $semester : 'NOT NULL'; ?>&tahun_ajaran=<?php echo isset($tahun_ajaran) ? $tahun_ajaran : 'NOT NULL'; ?>"> cetak semua </a>

            <br><br>
        </form>

        <table>
            <tr>
                <th>Nama</th>
                <th>NIS</th>
                <th>Kelas</th>
                <th>Semester</th>
                <th>Tahun Ajaran</th>
                <th>Mata Pelajaran</th>
                <th>Nilai Akhir</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>

            <?php
            while ($dRahma = mysqli_fetch_assoc($dataRahma)) {
                $ratarataRahma = number_format(
                    ($dRahma['nilai_tugas'] + $dRahma['nilai_uts'] + $dRahma['nilai_uas']) / 3,
                    2
                );
                ?>
                <tr>
                    <td><?= $dRahma['nama']; ?></td>
                    <td><?= $dRahma['nis']; ?></td>
                    <td><?= $dRahma['nama_kelas']; ?></td>
                    <td><?= $dRahma['semester']; ?></td>
                    <td><?= $dRahma['tahun_ajaran']; ?></td>
                    <td><?= $dRahma['nama_mapel']; ?></td>
                    <td style="color:red;"><?= $ratarataRahma; ?></td>
                    <td><?= $dRahma['deskripsi']; ?></td>
                    <td>
                        <a class="buttonKecil" href="edit_nilai_rahma.php?id_nilai=<?= $dRahma['id_nilai']; ?>">Edit</a>
                        <a class="buttonKecilH" href="delete_nilai_rahma.php?id_nilai=<?= $dRahma['id_nilai']; ?>"
                            onclick="return confirm('Yakin mau dihapus?')">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </table>

        <br>
        <a href="create_nilai_rahma.php"><input type="submit" value="+ Tambah Data"></a><br>
        <a href="read_nilai_persiswa_rahma.php"><input type="submit" value="Data Siswa"></a>
    </center>
</body>

</html>