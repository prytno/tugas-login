<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem RBAC UNWAHA</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            margin: 0;
            background: #f8fafc;
        }

        .login-shell {
            width: min(980px, 100%);
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            overflow: hidden;
            border-radius: 22px;
            background: #ffffff;
            box-shadow: 0 24px 70px rgba(15, 32, 51, .16);
            border: 1px solid rgba(223, 231, 239, .9);
        }

        .login-brand {
            padding: 48px;
            background: linear-gradient(145deg, #073b2a, #0f8f4c);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 560px;
        }

        .brand-copy h1 {
            font-size: 2.45rem;
            line-height: 1.1;
            margin: 28px 0 12px;
        }

        .brand-copy p,
        .brand-footer {
            color: rgba(255,255,255,.82);
            line-height: 1.7;
            font-size: .95rem;
        }

        .brand-pills {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .brand-pills span {
            background: rgba(255,255,255,.15);
            padding: 8px 14px;
            border-radius: 999px;
            font-size: .85rem;
            font-weight: 600;
        }

        .login-panel {
            padding: 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            margin-bottom: 28px;
        }

        .login-header span {
            display: inline-flex;
            padding: 7px 11px;
            border-radius: 999px;
            background: #e8f7ef;
            color: #065f46;
            font-size: .78rem;
            font-weight: 800;
            margin-bottom: 14px;
        }

        .login-header h2 {
            font-size: 1.9rem;
            color: #102033;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #64748b;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: .9rem;
            font-weight: 700;
            color: #102033;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            font-size: .95rem;
            font-family: inherit;
            background: #f8fafc;
            color: #102033;
            border: 1px solid #dbe4ee;
            border-radius: 12px;
            box-sizing: border-box;
            transition: .2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #0f8f4c;
            box-shadow: 0 0 0 4px rgba(15,143,76,.15);
        }

        .password-field {
            position: relative;
        }

        .password-field input {
            padding-right: 50px;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            color: #64748b;
            font-size: 20px;
            padding: 0;
            transition: .2s;
        }

        .toggle-password:hover {
            color: #0f8f4c;
        }

        .login-btn {
            width: 100%;
            padding: 13px 16px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #0f8f4c, #0a6e3a);
            color: white;
            font-size: .95rem;
            font-weight: 800;
            font-family: inherit;
            cursor: pointer;
            margin-top: 4px;
            transition: .2s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(15,143,76,.25);
        }

        .error-alert {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 18px;
            font-size: .9rem;
            font-weight: 600;
        }

        .info-note {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
            font-size: .82rem;
            text-align: center;
            color: #64748b;
        }

        @media (max-width: 820px) {
            .login-shell {
                grid-template-columns: 1fr;
            }

            .login-brand {
                min-height: auto;
                padding: 32px;
            }

            .brand-copy h1 {
                font-size: 2rem;
            }

            .login-panel {
                padding: 32px;
            }
        }
    </style>

    <link rel="stylesheet" href="../assets/css/professional.css">
</head>
<body>

    <div class="login-shell">
        <section class="login-brand">
            <div>
                <div class="brand-copy">
                    <h1>Sistem Akses Akademik</h1>
                    <p>Portal autentikasi dan otorisasi berbasis role untuk Admin, Dosen, dan Mahasiswa.</p>

                    <div class="brand-pills">
                        <span>Admin</span>
                        <span>Dosen</span>
                        <span>Mahasiswa</span>
                    </div>
                </div>
            </div>

            <div class="brand-footer">
                Universitas KH. A. Wahab Hasbullah Tambakberas Jombang
            </div>
        </section>

        <section class="login-panel">
            <div class="login-header">
                <span>SELAMAT DATANG KEMBALI</span>
                <h2>Masuk ke Akun</h2>
                <p>Gunakan username dan password yang sudah terdaftar.</p>
            </div>

            <?php if (isset($_GET['error'])) { ?>
                <div class="error-alert">
                    Username atau password salah.
                </div>
            <?php } ?>

            <form method="POST" action="proses_login.php">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        required
                        autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="password-field">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password">

                        <button
                            type="button"
                            class="toggle-password"
                            aria-label="Tampilkan password"
                            aria-pressed="false">

                            <i class="bi bi-eye"></i>

                        </button>
                    </div>
                </div>

                <button type="submit" class="login-btn">
                    Login
                </button>

            </form>

            <div class="info-note">
                Sistem Manajemen Internal UNWAHA
            </div>
        </section>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.querySelector('.toggle-password');
        const icon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function () {

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            if (isHidden) {
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }

            this.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );

            this.setAttribute(
                'aria-pressed',
                isHidden ? 'true' : 'false'
            );
        });
    </script>

</body>
</html>