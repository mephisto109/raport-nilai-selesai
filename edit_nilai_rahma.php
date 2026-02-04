<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css_from_rahma.css">
    <title>edit data nilai</title>
</head>

<body>
    <center>
        <div class="container">
            <?php
            include 'koneksi_rahma.php';
            $nilai = $_GET['id_nilai'];
            $datanilai = mysqli_query($koneksiRahma, "SELECT * FROM tbl_nilai_rahma WHERE id_nilai='$nilai'");
            $datasiswa = mysqli_query($koneksiRahma, "SELECT * FROM tbl_siswa_rahma");
            $datamapel = mysqli_query($koneksiRahma, "SELECT * FROM tbl_mapel_rahma");
            while ($dn = mysqli_fetch_array($datanilai)) {
                ?>
                <form action="" method="POST">
                    <table>
                        <tr>
                            <h2>Edit Data Nilai</h2>
                        </tr>
                        <tr>
                            <td> <input  type="hidden" type="number" name="id_nilai" value="<?php echo $dn['id_nilai'] ?>"
                                    required></td>
                        </tr>
                        <tr>
                            <td>Nis:</td>
                            <td>
                                <select name="nis" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    <?php
                                    mysqli_data_seek($datasiswa, 0);
                                    while ($ds = mysqli_fetch_array($datasiswa)) {
                                        $selected = ($ds['nis'] == $dn['nis']) ? 'selected' : '';
                                        ?>
                                        <option value="<?php echo $ds['nis']; ?>" <?php echo $selected; ?>>
                                            <?php echo $ds['nama']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>ID Mapel:</td>
                            <td>
                                <select name="id_mapel" required>
                                    <option value="">-- Pilih Mapel --</option>
                                    <?php
                                    mysqli_data_seek($datamapel, 0);
                                    while ($dm = mysqli_fetch_array($datamapel)) {
                                        $selected = ($dm['id_mapel'] == $dn['id_mapel']) ? 'selected' : '';
                                        ?>
                                        <option value="<?php echo $dm['id_mapel']; ?>" <?php echo $selected; ?>>
                                            <?php echo $dm['nama_mapel']; ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td>Nilai Tugas:</td>
                            <td><input type="number" name="nilai_tugas" placeholder="Masukan Nilai Tugas"
                                    value="<?php echo $dn['nilai_tugas'] ?>" required></td>
                        </tr>
                        <tr>
                            <td>Nilai UTS:</td>
                            <td><input type="number" name="nilai_uts" placeholder="Masukkan Nilai UTS"
                                    value="<?php echo $dn['nilai_uts'] ?>" required></td>
                        </tr>
                        <tr>
                            <td>Nilai UAS:</td>
                            <td><input type="number" name="nilai_uas" placeholder="Masukkan Nilai UAS"
                                    value="<?php echo $dn['nilai_uas'] ?>" required></td>
                        </tr>
                        <tr>
                            <td>Deskripsi:</td>
                            <td><input type="text" name="deskripsi" placeholder="Masukkan Deskripsi"
                                    value="<?php echo $dn['deskripsi'] ?>" required></td>
                        </tr>
                        <tr>
                            <td>Semester:</td>
                            <td><input type="text" name="semester" placeholder="Masukkan Semester"
                                    value="<?php echo $dn['semester'] ?>" required></td>
                        </tr>


                        <tr>
                            <td>Tahun Ajaran:</td>
                            <td>
                                <select name="tahun_ajaran" required>
                                    <option value="">-- Pilih Tahun Ajaran --</option>
                                    <?php
                                    $tahun_ajaran_rahma = ["2024", "2025", "2026"];
                                    for ($i = 0; $i < count($tahun_ajaran_rahma); $i++) {
                                        $tahun = $tahun_ajaran_rahma[$i];
                                        $selected = ($dn['tahun_ajaran'] == $tahun) ? 'selected' : '';
                                        echo "<option value= '$tahun' $selected>$tahun</option>";
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                    </table>
                    <button type="submit" name="update">Update</button><br>
                    <a href="read_nilai_rahma.php">&larr; kembali ke daftar nilai</a>

                </form>
                <?php
            }
            ?>
        </div>
    </center>
    <?php

    if (isset($_POST['update'])) {
        $nis_rahma = $_POST['nis'];
        $id_mapel_rahma = $_POST['id_mapel'];
        $nilai_tugas_rahma = $_POST['nilai_tugas'];
        $nilai_uts_rahma = $_POST['nilai_uts'];
        $nilai_uas_rahma = $_POST['nilai_uas'];
        $deskripsi_rahma = $_POST['deskripsi'];
        $semester_rahma = $_POST['semester'];
        $tahun_ajaran_rahma = $_POST['tahun_ajaran'];


        $updateRahma = "UPDATE tbl_nilai_rahma SET 
        nis='$nis_rahma',
        id_mapel='$id_mapel_rahma',
        nilai_tugas='$nilai_tugas_rahma',
        nilai_uts='$nilai_uts_rahma',
        nilai_uas='$nilai_uas_rahma',
        deskripsi='$deskripsi_rahma',
        semester='$semester_rahma',
        tahun_ajaran='$tahun_ajaran_rahma'
        WHERE id_nilai='$nilai'";

        if (mysqli_query($koneksiRahma, $updateRahma)) {
            echo "<script>alert('Data Berhasil Diupdate!');
            window.location='read_nilai_rahma.php';</script>";
        } else {
            echo "ERROR: " . mysqli_error($koneksiRahma);
        }

        exit;
    }
    ?>
</body>

</html>