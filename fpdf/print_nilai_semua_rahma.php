<?php
require('fpdf.php');
include('../koneksi_rahma.php');

if (!isset($_GET['kelas'])) {
    die('kelas tidak ditemukan');
}

if (!isset($_GET['semester'])) {
    die('semester tidak ditemukan');
}

if (!isset($_GET['tahun_ajaran'])) {
    die('semester tidak ditemukan');
}

$kelas = $_GET['kelas'];
$semester = $_GET['semester'];
$tahun_ajaran = $_GET['tahun_ajaran'];

if ($kelas != 'NOT NULL'){
    $kelas = "= '$kelas'";
}

if ($semester != 'NOT NULL'){
    $semester = "= '$semester'";
}

if ($tahun_ajaran != 'NOT NULL'){
    $tahun_ajaran = "= '$tahun_ajaran'";
}

$query = "
    SELECT
        s.nis,
        s.nama,
        m.nama_mapel,
        n.nilai_tugas,
        n.nilai_uts,
        n.nilai_uas,
        n.deskripsi,
        n.semester,
        n.tahun_ajaran,
        k.id_kelas
    FROM tbl_nilai_rahma n
    JOIN tbl_siswa_rahma s ON n.nis = s.nis
    JOIN tbl_mapel_rahma m ON n.id_mapel = m.id_mapel
    JOIN tbl_kelas_rahma k ON s.id_kelas = k.id_kelas
    WHERE k.id_kelas $kelas AND n.semester $semester AND n.tahun_ajaran $tahun_ajaran
    
";

$dataRahma = mysqli_query($koneksiRahma, $query);

if (mysqli_num_rows($dataRahma) == 0) {
    die('Data nilai tidak ditemukan');
}

$dRahma = mysqli_fetch_assoc($dataRahma);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->Image("../kop surat.jpg",5,5,200,0,"JPG");
$pdf->Ln(40);

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Rapot Siswa',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',12);

$noRahma = 0;
    $pdf->SetFont('Arial','B',8);
    $pdf->SetFillColor(220,220,220);
    $pdf->SetDrawColor(0,0,0);
    $pdf->Cell(10,7,'No',1,0,'C',true);
    $pdf->Cell(20,7,'NIS',1,0,'C',true);
    $pdf->Cell(35,7,'Nama',1,0,'C',true);
    $pdf->Cell(30,7,'Mata Pelajaran',1,0,'C',true);
    $pdf->Cell(20,7,'Nilai Akhir',1,0,'C',true);
    $pdf->Cell(35,7,'Keterangan',1,0,'C',true);
    $pdf->Cell(20,7,'Tahun Ajaran',1,0,'C',true);
    $pdf->Cell(20,7,'Semester',1,1,'C',true);

    mysqli_data_seek($dataRahma, 0);
    while ( $dRahma = mysqli_fetch_array($dataRahma)) {
        $noRahma++;
        $pdf->SetFont('Arial','',8 );
        $pdf->Cell(10,7,$noRahma,1,0,'C');
        $pdf->Cell(20,7,$dRahma['nis'],1,0,'C');
        $pdf->Cell(35,7,$dRahma['nama'],1,0,'L');
        $pdf->Cell(30,7,$dRahma['nama_mapel'],1,0,'L');
        $nilaiAkhir = round(($dRahma['nilai_tugas'] + $dRahma['nilai_uts'] + $dRahma['nilai_uas']) / 3);
        $pdf->Cell(20,7,$nilaiAkhir,1,0,'C');
        $pdf->Cell(35,7,$dRahma['deskripsi'],1,0,'C');
        $pdf->Cell(20,7,$dRahma['tahun_ajaran'],1,0,'C');
        $pdf->Cell(20,7,$dRahma['semester'],1,1,'C');
        }
$pdf->Ln(5);


$pdf->Ln(80);
$pdf->SetFont('Arial','',11);
$pdf->cell(130);
$pdf->cell(60, 6, 'cimahi, '. date('d M Y'), 0, 1, 'C');
$pdf->Ln(20);
$pdf->cell(130);
$pdf->SetFont('Arial','BU',11);
$pdf->cell(60, 6, 'Taka Radjiman.sp.d', 0, 1, 'C');

$pdf->Output("I");
