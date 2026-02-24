<?php
// cetak_surat.php
require_once 'koneksi.php';

// Ambil ID dokumen dari URL
$id_dokumen = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_dokumen === 0) {
    die("ID Dokumen tidak valid.");
}

// Ambil data dokumen dan nama Kepala Desa dari database
$query = "SELECT d.*, u.nama_lengkap AS nama_kades 
          FROM dokumen_pertanahan d 
          LEFT JOIN users u ON d.disahkan_oleh = u.id_user 
          WHERE d.id_dokumen = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_dokumen);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Dokumen tidak ditemukan di database.");
}

$data = $result->fetch_assoc();

if ($data['status'] !== 'disahkan') {
    die("Dokumen ini belum disahkan oleh Kepala Desa. QR Code TTE belum tersedia.");
}

$tanggal_surat = date('d F Y', strtotime($data['tanggal_surat']));
$tanggal_surat = str_replace(
    ['January','February','March','April','May','June','July','August','September','October','November','December'],
    ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'],
    $tanggal_surat
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Dokumen - <?= htmlspecialchars($data['nomor_surat']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            background-color: #525659;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .kertas-a4 {
            background-color: #fff;
            width: 210mm;
            min-height: 297mm;
            padding: 20mm 25mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
            margin-bottom: 20px;
            box-sizing: border-box;
        }
        .kop-surat {
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        /* Styling khusus untuk area logo di halaman cetak */
        .kop-logo {
            width: 90px; text-align: center;
        }
        .kop-teks { flex: 1; text-align: center; }
        .kop-teks h4 { margin: 0; font-weight: bold; font-size: 14pt; line-height: 1.2;}
        .kop-teks h3 { margin: 0; font-weight: bold; font-size: 16pt; line-height: 1.2;}
        .judul-surat { text-align: center; font-weight: bold; text-decoration: underline; font-size: 14pt; margin-bottom: 0; }
        .nomor-surat { text-align: center; margin-bottom: 20px; }
        .tabel-data { width: 100%; margin-bottom: 10px; border-collapse: collapse; }
        .tabel-data td { vertical-align: top; padding: 2px 0; }
        
        .area-ttd { width: 100%; margin-top: 50px; text-align: center; }
        .area-ttd td { vertical-align: top; }
        .qr-box { margin: 10px auto; width: 90px; height: 90px; }
        
        .action-buttons { margin-bottom: 20px; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; font-family: Arial; font-size: 14px; font-weight: bold; cursor: pointer; border: none; border-radius: 5px; color: white; display: flex; align-items: center; gap: 8px; }
        .btn-print { background-color: #0d6efd; }
        .btn-back { background-color: #6c757d; }
        
        @media print {
            @page { size: A4 portrait; margin: 0; }
            body { background-color: #fff; margin: 0; padding: 0; }
            .kertas-a4 { margin: 0; box-shadow: none; padding: 20mm 25mm; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="action-buttons no-print">
        <button class="btn btn-back" onclick="window.history.back()">
            <i class=""></i> Kembali
        </button>
        <button class="btn btn-print" onclick="window.print()">
            <i class=""></i> Cetak
        </button>
    </div>

    <div class="kertas-a4">
        
        <div class="kop-surat">
            <div class="kop-logo">
                <img src="assets/img/logo.png" alt="Logo Gowa" style="width: 80px; height: auto;">
            </div>
            <div class="kop-teks">
                <h4>PEMERINTAH KABUPATEN GOWA</h4>
                <h3>KECAMATAN BONTOMARANNU</h3>
                <h3>DESA PAKATTO</h3>
            </div>
            <div style="width: 90px;"></div> 
        </div>

        <div class="judul-surat"><?= htmlspecialchars(strtoupper($data['jenis_surat'])) ?></div>
        <div class="nomor-surat">Nomor : <?= htmlspecialchars($data['nomor_surat']) ?></div>

        <p>Yang bertanda tangan di bawah ini Kepala Desa Pakatto Kecamatan Bontomarannu Kabupaten Gowa, menerangkan bahwa :</p>
        
        <table class="tabel-data" style="margin-left: 30px; width: 90%;">
            <tr><td width="35%">Nama</td><td width="3%">:</td><td><b><?= htmlspecialchars($data['nama_pemilik']) ?></b></td></tr>
            <tr><td>Tempat/Tgl Lahir</td><td>:</td><td><?= htmlspecialchars($data['tempat_lahir']) ?>, <?= date('d-m-Y', strtotime($data['tgl_lahir'])) ?></td></tr>
            <tr><td>Pekerjaan</td><td>:</td><td><?= htmlspecialchars($data['pekerjaan']) ?></td></tr>
            <tr><td>Alamat</td><td>:</td><td><?= htmlspecialchars($data['alamat']) ?></td></tr>
        </table>

        <p style="text-align: justify; text-indent: 30px;">
            Benar nama tersebut memiliki, menguasai sebidang tanah Kering/Darat berdasarkan Rincik Persil Nomor <b><?= htmlspecialchars($data['no_persil']) ?></b> Kohir Nomor <b><?= htmlspecialchars($data['no_kohir']) ?></b> dengan luas <b><?= htmlspecialchars($data['luas_tanah']) ?></b> M2, dengan NOP <?= htmlspecialchars($data['nop']) ?> yang terletak di Dusun Pakatto Lompo Desa Pakatto Kecamatan Bontomarannu Kabupaten Gowa.
        </p>

        <p style="text-align: justify; text-indent: 30px;">
            Dan dijual kepada Saudara/i <b><?= htmlspecialchars($data['nama_pembeli']) ?></b> dengan luas <?= htmlspecialchars($data['luas_tanah']) ?> M2. Adapun batas-batas tanah tersebut sebagai berikut :
        </p>

        <table class="tabel-data" style="margin-left: 30px; width: 90%;">
            <tr><td width="35%">Sebelah Utara</td><td width="3%">:</td><td><?= htmlspecialchars($data['batas_utara']) ?></td></tr>
            <tr><td>Sebelah Timur</td><td>:</td><td><?= htmlspecialchars($data['batas_timur']) ?></td></tr>
            <tr><td>Sebelah Selatan</td><td>:</td><td><?= htmlspecialchars($data['batas_selatan']) ?></td></tr>
            <tr><td>Sebelah Barat</td><td>:</td><td><?= htmlspecialchars($data['batas_barat']) ?></td></tr>
        </table>

        <p style="text-align: justify; text-indent: 30px;">
            Demikian Surat Keterangan ini dibuat untuk dipergunakan sebagaimana mestinya dan apabila Surat Keterangan ini tidak benar, maka kami siap dituntut sesuai hukum yang berlaku.
        </p>

        <table class="area-ttd">
            <tr>
                <td width="50%"></td>
                <td width="50%">Pakatto, <?= $tanggal_surat ?></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    Mengetahui Oleh :<br>
                    <b>Kepala Desa Pakatto</b>
                    
                    <div class="qr-box">
                        <img src="<?= htmlspecialchars($data['qr_code_path']) ?>" alt="QR Code TTE" style="width: 100%; height: 100%;">
                    </div>
                    
                    <u><b><?= htmlspecialchars($data['nama_kades']) ?></b></u>
                </td>
            </tr>
        </table>

    </div>
</body>
</html>