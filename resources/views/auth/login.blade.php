<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0c4a26">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_tbm.png') }}">
    <title>Login Petugas - TBM Bale Aksara</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background: linear-gradient(135deg, #052e16 0%, #0c4a26 55%, #14532d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
            margin: 0;
            padding: 1.5rem;
        }

        /* Decorative blur elements for modern touch */
        body::before {
            content: '';
            position: absolute;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(74, 222, 128, 0.15) 0%, transparent 70%);
            top: -150px;
            left: -150px;
            pointer-events: none;
            z-index: 1;
        }
        body::after {
            content: '';
            position: absolute;
            width: 550px;
            height: 550px;
            background: radial-gradient(circle, rgba(34, 197, 94, 0.12) 0%, transparent 70%);
            bottom: -200px;
            right: -200px;
            pointer-events: none;
            z-index: 1;
        }

        .login-card {
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(6, 47, 23, 0.6), 0 15px 35px -15px rgba(6, 47, 23, 0.4);
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(12px);
            width: 100%;
            max-width: 440px;
            overflow: hidden;
            position: relative;
            z-index: 10;
            transition: transform 0.3s ease;
        }

        .login-brand {
            padding: 3rem 2.25rem 1.75rem 2.25rem;
            text-align: center;
            border-bottom: 1px solid #f1f5f9;
            background: linear-gradient(to bottom, #ffffff 0%, rgba(248, 250, 252, 0.5) 100%);
        }
        .login-brand img {
            width: 76px;
            height: 76px;
            object-fit: contain;
            margin-bottom: 1.25rem;
            filter: drop-shadow(0 6px 12px rgba(12, 74, 38, 0.15));
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .login-card:hover .login-brand img {
            transform: scale(1.06) rotate(3deg);
        }
        .login-brand h4 {
            font-weight: 800;
            color: #0c4a26;
            margin: 0;
            font-size: 1.45rem;
            letter-spacing: -0.02em;
        }
        .login-brand p {
            color: #64748b;
            font-size: 0.78rem;
            font-weight: 600;
            margin-top: 0.4rem;
            margin-bottom: 0;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .login-body {
            padding: 2.25rem;
        }

        .form-label {
            font-weight: 600;
            color: #334155;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }

        .input-group {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }
        
        .input-group-text {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-right: none;
            border-radius: 10px 0 0 10px;
            color: #64748b;
            padding-left: 1.1rem;
            padding-right: 0.9rem;
            transition: all 0.2s ease;
        }
        
        .form-control {
            border: 1px solid #cbd5e1;
            border-left: none;
            border-radius: 0 10px 10px 0;
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
            color: #0f172a;
            transition: all 0.2s ease;
        }
        .form-control::placeholder {
            color: #94a3b8;
        }
        
        .form-control:focus {
            border-color: #16a34a;
            box-shadow: none;
        }
        
        .input-group:focus-within {
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.12);
        }
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: #16a34a;
        }

        /* Validation Style Overrides */
        .form-control.is-invalid {
            border-color: #dc3545;
            box-shadow: none;
        }
        .input-group:focus-within .form-control.is-invalid {
            border-color: #dc3545;
        }
        .form-control.is-invalid ~ .invalid-feedback {
            display: block;
        }

        .form-check-input {
            border-radius: 4px;
            border-color: #cbd5e1;
            cursor: pointer;
        }
        .form-check-input:checked {
            background-color: #16a34a;
            border-color: #16a34a;
        }
        .form-check-label {
            cursor: pointer;
            user-select: none;
        }

        .btn-login {
            border-radius: 10px;
            padding: 0.85rem;
            font-weight: 700;
            font-size: 0.95rem;
            background: linear-gradient(90deg, #15803d 0%, #16a34a 100%);
            border: none;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(22, 163, 74, 0.25);
            transition: all 0.2s ease;
        }
        .btn-login:hover {
            background: linear-gradient(90deg, #166534 0%, #15803d 100%);
            box-shadow: 0 6px 20px rgba(22, 163, 74, 0.35);
            transform: translateY(-1px);
        }
        .btn-login:active {
            transform: translateY(1px);
            box-shadow: 0 2px 10px rgba(22, 163, 74, 0.25);
        }

        /* Custom Alert Styles */
        .custom-alert {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid transparent;
        }
        .custom-alert-danger {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }
        .custom-alert-success {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        /* Responsive styling for small devices */
        @media (max-width: 480px) {
            body {
                padding: 1rem;
            }
            .login-card {
                border-radius: 18px;
            }
            .login-brand {
                padding: 2rem 1.5rem 1.25rem;
            }
            .login-brand img {
                width: 62px;
                height: 62px;
                margin-bottom: 1rem;
            }
            .login-brand h4 {
                font-size: 1.25rem;
            }
            .login-brand p {
                font-size: 0.72rem;
            }
            .login-body {
                padding: 1.5rem;
            }
            .form-label {
                font-size: 0.8rem;
            }
            .form-control {
                padding: 0.7rem 0.85rem;
                font-size: 0.9rem;
            }
            .btn-login {
                padding: 0.75rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-brand">
            <img src="{{ asset('images/logo_tbm.png') }}" alt="Logo TBM Bale Aksara" width="76" height="76" style="border-radius: 22%;">
            <h4>TBM Bale Aksara</h4>
            <p>Yayasan Madania Universal Nusantara</p>
        </div>
        <div class="login-body">
            <!-- Alert for manual redirect messages -->
            @if(session('error'))
                <div class="custom-alert custom-alert-danger" role="alert">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if(session('success'))
                <div class="custom-alert custom-alert-success" role="alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group @error('username') has-validation @enderror">
                        <span class="input-group-text" id="username-addon"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" autocomplete="username" autocapitalize="none" spellcheck="false" aria-describedby="username-addon" required autofocus>
                    </div>
                    @error('username')
                        <div class="invalid-feedback d-block mt-1 ps-1 small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group @error('password') has-validation @enderror">
                        <span class="input-group-text" id="password-addon"><i class="fa-solid fa-key"></i></span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" aria-describedby="password-addon" required>
                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="password" aria-label="Tampilkan password" title="Tampilkan password">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block mt-1 ps-1 small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4 form-check d-flex align-items-center gap-2">
                    <input type="checkbox" class="form-check-input mt-0" id="remember" name="remember">
                    <label class="form-check-label small text-secondary" for="remember">Ingat Saya</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-login">
                    Masuk ke Dashboard <i class="fa-solid fa-right-to-bracket ms-1"></i>
                </button>
            </form>
            <p class="text-center small mt-4 mb-0"><a href="{{ route('home') }}" class="text-decoration-none fw-semibold" style="color:#15803d"><i class="fa-solid fa-arrow-left me-1"></i>Kembali ke beranda</a></p>
        </div>
    </div>

    <script>
        document.querySelectorAll('.toggle-password').forEach(function (button) {
            button.addEventListener('click', function () {
                const passwordInput = document.getElementById(button.dataset.target);
                const isHidden = passwordInput.type === 'password';

                passwordInput.type = isHidden ? 'text' : 'password';
                button.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                button.setAttribute('title', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                button.querySelector('i').className = isHidden ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
            });
        });
    </script>
</body>
</html>
