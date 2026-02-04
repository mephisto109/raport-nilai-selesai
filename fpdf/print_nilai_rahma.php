<?php
require('fpdf.php');
include('../koneksi_rahma.php');

if (!isset($_GET['nis'])) {
    die('NIS tidak ditemukan');
}

if (!isset($_GET['semester'])) {
    die('semester tidak ditemukan');
}

$nis = $_GET['nis'];
$semester = $_GET['semester'];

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
        n.tahun_ajaran
    FROM tbl_nilai_rahma n
    JOIN tbl_siswa_rahma s ON n.nis = s.nis
    JOIN tbl_mapel_rahma m ON n.id_mapel = m.id_mapel
    WHERE s.nis = '$nis'
    AND n.semester = '$semester'
";

$dataRahma = mysqli_query($koneksiRahma, $query);

$absen_queryRahma = mysqli_query($koneksiRahma,
"Select sakit, izin, alfa from tbl_absensi_rahma WHERE nis = '$nis'"
);

$absenRahma = mysqli_fetch_assoc($absen_queryRahma);
if(!$absenRahma){
    $absenRahma = ['sakit'=>0, 'izin'=>0, 'alfa'=>0];
}

if (mysqli_num_rows($dataRahma) == 0) {
    die('Data nilai tidak ditemukan');
}

$header = mysqli_fetch_assoc($dataRahma);

$pdf = new FPDF();
$pdf->AddPage();
$pdf->Image("../kop surat.jpg",5,5,200,0,"JPG");
$pdf->Ln(40);

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Rapot Siswa',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',12);

$pdf->Cell(50,8,'Nama',0,0);
$pdf->Cell(5,8,' : ',0,0);
$pdf->Cell(55,8, $header['nama'],0,0);

$pdf->Cell(50,8,'Semester',0,0);
$pdf->Cell(5,8,' : ',0,0);
$pdf->Cell(55,8, $header['semester'],0,1);

$pdf->Cell(50,8,'NIS',0,0);
$pdf->Cell(5,8,' : ',0,0);
$pdf->Cell(55,8, $header['nis'],0,0);

$pdf->Cell(50,8,'Tahun Ajaran',0,0);
$pdf->Cell(5,8,' : ',0,0);
$pdf->Cell(55,8, $header['tahun_ajaran'],0,1);

$pdf->Ln(6);

$pdf->SetFont('Arial','B',11);
$pdf->SetFillColor(230,230,230);
$pdf->Cell(63,8,'Mata Pelajaran',1,0,'C',true);
$pdf->Cell(30,8,'Nilai',1,0,'C',true);
$pdf->Cell(100,8,'Keterangan',1,1,'C',true);

mysqli_data_seek($dataRahma, 0);

$pdf->SetFont('Arial','',11);
while ($dRahma = mysqli_fetch_assoc($dataRahma)) {

    $rata = number_format(
        ($dRahma['nilai_tugas'] + $dRahma['nilai_uts'] + $dRahma['nilai_uas']) / 3,
        2
    );

    $pdf->Cell(63,8,$dRahma['nama_mapel'],1);
    $pdf->Cell(30,8,$rata,1,0,'C');
    $pdf->Cell(100,8,$dRahma['deskripsi'],1,1);
}
$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(63,8,'Rekap Absensi',0,1);
$pdf->SetFont('Arial','B',11);
$pdf->SetFillColor(230,230,230);
$pdf->Cell(30,8,'sakit',1,0,'C',true);
$pdf->Cell(30,8,'izin',1,0,'C',true);
$pdf->Cell(30,8,'alfa',1,0,'C',true);
$pdf->Ln();

$pdf->Cell(30,8,$absenRahma['sakit'],1);
$pdf->Cell(30,8,$absenRahma['izin'],1);
$pdf->Cell(30,8,$absenRahma['alfa'],1);

$pdf->Ln(80);
$pdf->SetFont('Arial','',11);
$pdf->cell(130);
$pdf->cell(60, 6, 'cimahi, '. date('d M Y'), 0, 1, 'C');
$pdf->Ln(20);
$pdf->cell(130);
$pdf->SetFont('Arial','BU',11);
$pdf->cell(60, 6, 'Taka Radjiman.sp.d', 0, 1, 'C');

$pdf->Output("I", "raport_nilai_" . $header['nama'] . "_semester " . $header['semester']);
