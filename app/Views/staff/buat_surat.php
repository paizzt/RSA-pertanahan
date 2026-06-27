<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Surat Baru - Dashboard Staff Desa</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            overflow: hidden; /* Mencegah scroll full page, kita atur scroll per kolom */
        }

        /* Navbar Styling */
        .navbar-custom {
            background-color: #198754;
            color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        /* Layout Split Screen */
        .split-layout {
            height: calc(100vh - 60px); /* 100% viewport dikurangi tinggi navbar */
            display: flex;
        }

        /* Kolom Kiri: Form Input */
        .form-pane {
            width: 40%;
            height: 100%;
            overflow-y: auto;
            padding: 25px;
            background-color: #ffffff;
            border-right: 1px solid #dee2e6;
            box-shadow: 5px 0 15px rgba(0,0,0,0.02);
        }

        .form-control, .form-select {
            font-size: 0.9rem;
            border-radius: 8px;
        }
        
        .form-label {
            font-weight: 500;
            font-size: 0.85rem;
            color: #495057;
        }

        /* Kolom Kanan: Area Preview Kertas A4 */
        .preview-pane {
            width: 60%;
            height: 100%;
            overflow-y: auto;
            background-color: #e9ecef;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        /* Styling Kertas Surat A4 */
        .paper-a4 {
            width: 210mm; height: 297mm; max-height: 297mm; overflow: hidden; background: white; padding: 15mm 20mm;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15); font-family: 'Times New Roman', Times, serif; 
            font-size: 11pt; line-height: 1.3; color: #000; box-sizing: border-box; position: relative;
        }
        .paper-a4 p, .paper-a4 ol { margin: 5px 0; }

        /* Kop Surat */
        .kop-surat { text-align: center; border-bottom: 3px solid #000; padding-bottom: 5px; margin-bottom: 10px; }
        .kop-surat img { width: 65px; height: auto; margin-bottom: 3px; }
        .kop-surat h4 { margin: 0; font-weight: bold; font-size: 13pt; line-height: 1.1; }
        .kop-surat h3 { margin: 0; font-weight: bold; font-size: 14pt; line-height: 1.1; }

        /* Detail Isi Surat */
        .judul-surat { text-align: center; font-weight: bold; text-decoration: underline; margin-bottom: 0; font-size: 13pt; }
        .nomor-surat { text-align: center; margin-bottom: 10px; font-size: 11pt; }
        .table-data { margin-bottom: 5px; }
        .table-data td { padding: 1px 5px; vertical-align: top; }

        /* Placeholder */
        .empty-placeholder { color: #dc3545; font-style: italic; background-color: #ffe6e6; padding: 0 4px; border-radius: 3px; }

        /* Area Tanda Tangan */
        .signature-area { margin-top: 20px; text-align: center; }
        .qr-placeholder {
            width: 80px; height: 80px; border: 2px dashed #ccc; margin: 5px auto;
            display: flex; align-items: center; justify-content: center; font-size: 0.7rem; color: #999; background: #f8f9fa;
        }

        /* Custom Scrollbar agar terlihat rapi */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom py-2">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="#">
                <i class=" "></i>
                Portal Staff | Desa Pakatto
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3 small"><i class="bi bi-person-circle me-1"></i> Staff Desa</span>
                <a href="login.php" class="btn btn-sm btn-light text-success fw-bold" style="border-radius: 20px;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="split-layout">
        
        <div class="form-pane">
            <h5 class="fw-bold mb-1"><i class="bi bi-file-earmark-plus text-success me-2"></i>Buat Surat Baru</h5>
            <p class="text-muted small mb-4">Isi form di bawah ini, perhatikan tampilan *live preview* di sebelah kanan.</p>

            <form id="formSurat" onsubmit="submitSurat(event)">
                
                <div class="card mb-3 border-0 bg-light">
                    <div class="card-body p-3">
                        <div class="mb-3">
                            <label class="form-label">Pilih Jenis Surat</label>
                            <select class="form-select" id="in_jenis_surat" onchange="updatePreview()">
                                <option value="SURAT KETERANGAN KEPEMILIKAN TANAH">Keterangan Kepemilikan Tanah</option>
                                <option value="SURAT KETERANGAN TIDAK SENGKETA">Keterangan Tidak Sengketa</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Nomor Surat</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="in_nomor" placeholder="015" oninput="updatePreview()" required>
                                <span class="input-group-text bg-white">/SKKT/DP/VII/2026</span>
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-success mt-4 mb-3 border-bottom pb-2">Data Identitas</h6>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="in_nama" placeholder="" oninput="updatePreview()" required>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" class="form-control" id="in_tempat_lahir" placeholder="Makassar" oninput="updatePreview()" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="text" class="form-control" id="in_tgl_lahir" placeholder="29 Desember 1974" oninput="updatePreview()" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pekerjaan</label>
                    <input type="text" class="form-control" id="in_pekerjaan" placeholder="Buruh Harian Lepas" oninput="updatePreview()" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea class="form-control" id="in_alamat" rows="2" placeholder="Jl Sermani No 3..." oninput="updatePreview()" required></textarea>
                </div>

                <h6 class="fw-bold text-success mt-4 mb-3 border-bottom pb-2">Detail Objek Tanah</h6>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Rincik Persil No.</label>
                        <input type="text" class="form-control" id="in_persil" placeholder="145 DII" oninput="updatePreview()" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kohir Nomor</label>
                        <input type="text" class="form-control" id="in_kohir" placeholder="1046 CI" oninput="updatePreview()" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Luas Tanah (M2)</label>
                        <input type="text" class="form-control" id="in_luas" placeholder="1.624" oninput="updatePreview()" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NOP</label>
                        <input type="text" class="form-control" id="in_nop" placeholder="73.06.050..." oninput="updatePreview()" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tercatat Atas Nama</label>
                    <input type="text" class="form-control" id="in_pembeli" placeholder="Nama Pemilik" oninput="updatePreview()" required>
                </div>

                <h6 class="fw-bold text-success mt-4 mb-3 border-bottom pb-2">Batas-Batas Tanah</h6>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Sebelah Utara</label>
                        <input type="text" class="form-control" id="in_utara" placeholder="Jalan" oninput="updatePreview()" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sebelah Timur</label>
                        <input type="text" class="form-control" id="in_timur" placeholder="Jalan" oninput="updatePreview()" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Sebelah Selatan</label>
                        <input type="text" class="form-control" id="in_selatan" placeholder="Tanah Milik Dg Ratu" oninput="updatePreview()" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sebelah Barat</label>
                        <input type="text" class="form-control" id="in_barat" placeholder="Jalan" oninput="updatePreview()" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Tanggal Surat</label>
                    <input type="text" class="form-control" id="in_tanggal_surat" placeholder="17 Juni 2026" oninput="updatePreview()" required>
                </div>

                <button type="submit" class="btn btn-success w-100 py-3 mb-5 fw-bold shadow-sm" style="border-radius: 10px;">
                    <i class="bi bi-send-check me-2"></i> Simpan & Ajukan ke Kepala Desa
                </button>
            </form>
        </div>

        <div class="preview-pane">
            <div class="paper-a4">
                
                <div class="kop-surat" style="text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px;">
                    <img src="assets/img/logo.png" alt="Logo Gowa" style="width: 70px; height: auto; margin-bottom: 5px;">
                    <h4 style="margin:0; font-weight:bold; font-size:16px;">PEMERINTAH KABUPATEN GOWA</h4>
                    <h3 style="margin:0; font-weight:bold; font-size:18px;">KECAMATAN BONTOMARANNU</h3>
                    <h3 style="margin:0; font-weight:bold; font-size:18px;">DESA PAKATTO</h3>
                </div>

                <div class="judul-surat" id="out_jenis_surat">SURAT KETERANGAN KEPEMILIKAN TANAH</div>
                <div class="nomor-surat">Nomor : <span id="out_nomor" class="empty-placeholder">[Nomor]</span>/SKKT/DP/VII/2026</div>

                <div id="template_skkt">
                    <p>Yang bertanda tangan di bawah ini Kepala Desa Pakatto dan Kepala Dusun Pakatto Lompo Kecamatan Bontomarannu Kabupaten Gowa, menerangkan bahwa :</p>
                    
                    <table class="table-data" style="width: 100%; margin-bottom: 10px;">
                        <tr><td width="25%">Nama</td><td width="2%">:</td><td><b id="out_nama" class="empty-placeholder">[Nama Lengkap]</b></td></tr>
                        <tr><td>Tempat/Tgl Lahir</td><td>:</td><td><span id="out_tempat_lahir" class="empty-placeholder">[Tempat]</span>, <span id="out_tgl_lahir" class="empty-placeholder">[Tgl Lahir]</span></td></tr>
                        <tr><td>Pekerjaan</td><td>:</td><td><span id="out_pekerjaan" class="empty-placeholder">[Pekerjaan]</span></td></tr>
                        <tr><td>Alamat</td><td>:</td><td><span id="out_alamat" class="empty-placeholder">[Alamat Lengkap]</span></td></tr>
                    </table>

                    <p style="text-align: justify;">
                        Benar nama tersebut memiliki, menguasai sebidang tanah Kering/Darat berdasarkan Rincik Persil Nomor <b id="out_persil" class="empty-placeholder">[Persil]</b> DI Kohir Nomor <b id="out_kohir" class="empty-placeholder">[Kohir]</b> CI dengan luas <b id="out_luas" class="empty-placeholder">[Luas]</b> M² tercatat atas nama : <b id="out_pembeli" class="empty-placeholder">[Nama Pemilik]</b>, dengan SPPT PBB Nomor : <span id="out_nop" class="empty-placeholder">[NOP]</span> Yang diperoleh secara hibah langsung dengan luas <span id="out_luas2" class="empty-placeholder">[Luas]</span> M² yang terletak di Dusun Pakatto Lompo Desa Pakatto Kecamatan Bontomarannu Kabupaten Gowa., Adapun batas-batas tanah tersebut sebagai berikut :
                    </p>

                    <table class="table-data" style="width: 100%; margin-left: 20px; margin-bottom: 10px;">
                        <tr><td width="25%">Sebelah Utara</td><td width="2%">:</td><td><span id="out_utara" class="empty-placeholder">[Utara]</span></td></tr>
                        <tr><td>Sebelah Timur</td><td>:</td><td><span id="out_timur" class="empty-placeholder">[Timur]</span></td></tr>
                        <tr><td>Sebelah Selatan</td><td>:</td><td><span id="out_selatan" class="empty-placeholder">[Selatan]</span></td></tr>
                        <tr><td>Sebelah Barat</td><td>:</td><td><span id="out_barat" class="empty-placeholder">[Barat]</span></td></tr>
                    </table>

                    <p style="text-align: justify;">
                        Demikian Surat Keterangan Kepemilikan Tanah ini dibuat untuk dipergunakan sebagaimana mestinya dan apabila Surat Keterangan Kepemilikan ini tidak benar, maka kami siap di tuntut sesuai hukum yang berlaku.
                    </p>
                </div>

                <div id="template_skts" style="display: none;">
                    <p>Yang bertanda tangan di bawah ini :</p>
                    
                    <table class="table-data" style="width: 100%; margin-bottom: 10px;">
                        <tr><td width="25%">Nama</td><td width="2%">:</td><td><b id="out_nama_2" class="empty-placeholder">[Nama Lengkap]</b></td></tr>
                        <tr><td>Tempat/Tgl Lahir</td><td>:</td><td><span id="out_tempat_lahir_2" class="empty-placeholder">[Tempat]</span>, <span id="out_tgl_lahir_2" class="empty-placeholder">[Tgl Lahir]</span></td></tr>
                        <tr><td>Pekerjaan</td><td>:</td><td><span id="out_pekerjaan_2" class="empty-placeholder">[Pekerjaan]</span></td></tr>
                        <tr><td>Alamat</td><td>:</td><td><span id="out_alamat_2" class="empty-placeholder">[Alamat Lengkap]</span></td></tr>
                    </table>

                    <p style="text-align: justify;">
                        Dengan ini kami menyatakan dengan sebenarnya bahwa kami betul memiliki sebidang Tanah yang terletak di Dusun Pakatto Lompo Desa Pakatto Kecamatan Bontomarannu kabupaten Gowa. Dengan Persil Nomor <b id="out_persil_2" class="empty-placeholder">[Persil]</b> DI Kohir Nomor <b id="out_kohir_2" class="empty-placeholder">[Kohir]</b> CI dengan luas <b id="out_luas_3" class="empty-placeholder">[Luas]</b> M² tercatat atas nama : <b id="out_pembeli_2" class="empty-placeholder">[Nama Pemilik]</b>, dengan SPPT PBB Nomor : <span id="out_nop_2" class="empty-placeholder">[NOP]</span> Yang diperoleh secara hibah langsung dengan luas <span id="out_luas_4" class="empty-placeholder">[Luas]</span> M² dengan Batas-Batas sebagai Berikut:
                    </p>

                    <table class="table-data" style="width: 100%; margin-left: 20px; margin-bottom: 10px;">
                        <tr><td width="25%">Sebelah Utara</td><td width="2%">:</td><td><span id="out_utara_2" class="empty-placeholder">[Utara]</span></td></tr>
                        <tr><td>Sebelah Timur</td><td>:</td><td><span id="out_timur_2" class="empty-placeholder">[Timur]</span></td></tr>
                        <tr><td>Sebelah Selatan</td><td>:</td><td><span id="out_selatan_2" class="empty-placeholder">[Selatan]</span></td></tr>
                        <tr><td>Sebelah Barat</td><td>:</td><td><span id="out_barat_2" class="empty-placeholder">[Barat]</span></td></tr>
                    </table>

                    <p style="text-align: justify; margin-bottom: 5px;">
                        Surat-Surat Bukti foto copy terlampir, Bahwa pada saat di buat surat pernyataan ini tanah tersebut
                    </p>
                    <ol style="margin-top: 0; margin-bottom: 10px; padding-left: 20px; text-align: justify;">
                        <li>Tidak sengketa baik haknya maupun batas-Batasnya</li>
                        <li>Tidak pernah dijual belikan kepada siapapun</li>
                        <li>Tidak menjadi jaminan di Bank Pemerintah maupun swasta</li>
                        <li>Tidak pernah dikuasai kepada orang lain, dengan hak apapun jua</li>
                        <li>Belum pernah dibuatkan/dikeluarkan sertifikat.</li>
                    </ol>

                    <p style="text-align: justify;">
                        Demikian surat pernyataan ini kami buat dengan sebenarnya dan apabila di kemudian hari surat pernyataan ini tidak benar, Maka kami tidak melibatkan pihak lain. Bersedia dituntut berdasarkan hukum yang berlaku.
                    </p>
                </div>

                <table style="width: 100%; margin-top: 40px;" class="signature-area">
                    <tr>
                        <td width="50%">
                            </td>
                        <td width="50%">
                            Pakatto, <span id="out_tanggal_surat" class="empty-placeholder">[Tanggal]</span>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            Mengetahui Oleh :<br>
                            <b>Kepala Desa Pakatto</b>
                            
                            <div class="qr-placeholder">
                                <i class="bi bi-qr-code"></i><br>
                                QR TTE<br>(Menunggu)
                            </div>
                            
                            <u><b>B A S I R, SE</b></u>
                        </td>
                    </tr>
                </table>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Fungsi Utama untuk memetakan Input ke Output (Live Preview)
        function updatePreview() {
            let jenisSurat = document.getElementById('in_jenis_surat') ? document.getElementById('in_jenis_surat').value : '';
            if (jenisSurat.includes("TIDAK SENGKETA")) {
                if (document.getElementById('template_skkt')) document.getElementById('template_skkt').style.display = 'none';
                if (document.getElementById('template_skts')) document.getElementById('template_skts').style.display = 'block';
            } else {
                if (document.getElementById('template_skkt')) document.getElementById('template_skkt').style.display = 'block';
                if (document.getElementById('template_skts')) document.getElementById('template_skts').style.display = 'none';
            }
            // Mapping ID input form ke ID span output di kertas A4
            const mapping = {
                'in_jenis_surat': 'out_jenis_surat',
                'in_nomor': 'out_nomor',
                'in_nama': ['out_nama', 'out_nama_2'],
                'in_tempat_lahir': ['out_tempat_lahir', 'out_tempat_lahir_2'],
                'in_tgl_lahir': ['out_tgl_lahir', 'out_tgl_lahir_2'],
                'in_pekerjaan': ['out_pekerjaan', 'out_pekerjaan_2'],
                'in_alamat': ['out_alamat', 'out_alamat_2'],
                'in_persil': ['out_persil', 'out_persil_2'],
                'in_kohir': ['out_kohir', 'out_kohir_2'],
                'in_luas': ['out_luas', 'out_luas2', 'out_luas_3', 'out_luas_4'],
                'in_nop': ['out_nop', 'out_nop_2'],
                'in_pembeli': ['out_pembeli', 'out_pembeli_2'],
                'in_utara': ['out_utara', 'out_utara_2'],
                'in_timur': ['out_timur', 'out_timur_2'],
                'in_selatan': ['out_selatan', 'out_selatan_2'],
                'in_barat': ['out_barat', 'out_barat_2'],
                'in_tanggal_surat': 'out_tanggal_surat'
            };

            // Loop untuk mengganti teks secara real-time
            for (let inputId in mapping) {
                let inputElement = document.getElementById(inputId);
                if (!inputElement) continue;
                let outputId = mapping[inputId];
                let value = inputElement.value;

                // Jika input kosong, tampilkan nama placeholder default
                let displayValue = value.trim() === '' ? `[${inputElement.placeholder || 'Kosong'}]` : value;
                
                // Menghapus/Menambahkan class warna merah (empty-placeholder)
                let isFilled = value.trim() !== '';

                if (Array.isArray(outputId)) {
                    // Jika satu input mengisi lebih dari satu output (seperti Luas Tanah)
                    outputId.forEach(id => {
                        let el = document.getElementById(id);
                        if (el) {
                            el.innerText = displayValue;
                            if(isFilled) el.classList.remove('empty-placeholder');
                            else el.classList.add('empty-placeholder');
                        }
                    });
                } else {
                    let el = document.getElementById(outputId);
                    if (el) {
                        el.innerText = displayValue;
                        if(isFilled) el.classList.remove('empty-placeholder');
                        else el.classList.add('empty-placeholder');
                    }
                }
            }
        }

        // Fungsi Simulasi Submit Data ke Kepala Desa
        function submitSurat(event) {
            event.preventDefault(); // Mencegah reload halaman
            
            Swal.fire({
                title: 'Kirim Dokumen?',
                text: "Dokumen ini akan masuk ke antrean Kepala Desa untuk ditandatangani secara elektronik (TTE).",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Kirim Sekarang!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    
                    // Simulasi Proses Loading Penyimpanan
                    Swal.fire({
                        title: 'Menyimpan Dokumen...',
                        allowEscapeKey: false,
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Simulasi delay 1.5 detik seolah sedang memproses data ke server
                    setTimeout(() => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil Terkirim!',
                            text: 'Dokumen sedang menunggu pengesahan & enkripsi SHA-256 oleh Kepala Desa.',
                            confirmButtonColor: '#198754'
                        }).then(() => {
                            // Reset form setelah sukses
                            document.getElementById('formSurat').reset();
                            updatePreview(); // Kembalikan preview ke kosong
                        });
                    }, 1500);
                }
            });
        }
    </script>
</body>
</html>