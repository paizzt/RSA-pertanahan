<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Verifikasi Dokumen Desa Pakatto</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* Background gradient hijau halus */
            background: linear-gradient(135deg, #f8f9fa 0%, #e8f5e9 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            background-color: #fff;
        }

        .login-image {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            color: white;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .login-form-area {
            padding: 50px 40px;
        }

        .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }

        /* Styling Floating Label khusus Bootstrap */
        .form-floating > label {
            color: #6c757d;
        }

        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 10;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card login-card row flex-row">
                    
                    <div class="col-md-5 login-image d-none d-md-flex">
                        <i class="" style="font-size: 5rem; margin-bottom: 20px;"></i>
                        <img src="assets/img/logo.png" alt="Deskripsi gambar" width="200" height="200">
                        <h3 class="fw-bold mb-3">Portal Internal</h3>
                        <p class="mb-0" style="font-size: 0.9rem; opacity: 0.9;">
                            Sistem Informasi Verifikasi Keaslian Dokumen Pertanahan Berbasis Kriptografi.<br><br>
                            <strong>Desa Pakatto</strong><br>Kec. Bontomarannu, Kab. Gowa
                        </p>
                    </div>

                    <div class="col-md-7 login-form-area">
                        <div class="text-center mb-4 d-md-none">
                            <i class="bi bi-shield-lock text-success" style="font-size: 3rem;"></i>
                            <h4 class="fw-bold mt-2">Portal Internal</h4>
                        </div>
                        
                        <h4 class="fw-bold text-dark mb-1">Selamat Datang!</h4>
                        <p class="text-muted small mb-4">Silakan login menggunakan akun Staff atau Kepala Desa.</p>

                        <form id="loginForm" onsubmit="handleLogin(event)">
                            
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" id="username" placeholder="Masukkan Username">
                                <label for="username"><i class="bi bi-person me-2"></i>Username</label>
                            </div>

                            <div class="form-floating mb-4 position-relative">
                                <input type="password" class="form-control" id="password" placeholder="Masukkan Password">
                                <label for="password"><i class="bi bi-key me-2"></i>Password</label>
                                <i class="bi bi-eye-slash password-toggle" id="togglePassword" onclick="togglePasswordVisibility()"></i>
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-3 mb-3 fw-bold" style="border-radius: 10px;">
                                <i class=""></i> Login 
                            </button>

                            <div class="text-center mt-4">
                                <a href="index.php" class="text-decoration-none text-muted small hover-success">
                                    <i class=""></i> Kembali 
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Fitur Tampil/Sembunyikan Password
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePassword');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            }
        }

        // Simulasi Validasi Form & Login
        function handleLogin(event) {
            event.preventDefault(); // Mencegah form reload

            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            // Validasi input kosong dengan SweetAlert2 (Pengganti alert bawaan)
            if(username.trim() === '' || password.trim() === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Akses Ditolak',
                    text: 'Username dan Password tidak boleh kosong!',
                    confirmButtonColor: '#198754'
                });
                return;
            }

            // Simulasi Loading Login
            Swal.fire({
                title: 'Memeriksa Kredensial...',
                allowEscapeKey: false,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                    
                    // Simulasi delay cek database (misal: 1.5 detik)
                    setTimeout(() => {
                        // Simulasi Pembagian Role
                        if (username === 'staff') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Login Berhasil!',
                                text: 'Selamat datang, Staff Desa.',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                // Redirect ke halaman staff
                                window.location.href = 'buat_surat.php'; 
                            });
                        } else if (username === 'kades') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Login Berhasil!',
                                text: 'Selamat datang, Kepala Desa.',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                // Redirect ke halaman kades
                                window.location.href = 'dashboard_kades.php';
                            });
                        } else {
                            // Jika username salah
                            Swal.fire({
                                icon: 'error',
                                title: 'Login Gagal',
                                text: 'Username atau Password salah!',
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    }, 1500);
                }
            });
        }
    </script>
</body>
</html>