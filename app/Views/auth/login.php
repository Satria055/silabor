<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>User Login - Sistem Informasi Laboratorium</title>
    <link rel="icon" type="image/png" href="<?= base_url('favicon.ico?v=2') ?>">
    <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
    <style> 
        .toggle-password { 
            cursor: pointer;
            background: #f8f9fc;
            border-left: 1px solid #e3e6f0;
            transition: all 0.3s ease;
        }
        .toggle-password:hover {
            background: #eaecf4;
        }
        .login-container {
            background: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid #e3e6f0;
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
        }
        .lab-logo {
            text-align: center;
            margin-bottom: 1rem;
            padding-top: 2rem;
        }
        .lab-logo img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border: 3px solid #f8f9fc;
            background: #f8f9fc;
        }
        .login-header {
            text-align: center;
            margin-bottom: 1.5rem;
            padding: 0 2rem;
        }
        .login-title {
            color: #2e4a8d;
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 0.3rem;
            line-height: 1.3;
        }
        .login-subtitle {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0;
            font-weight: 500;
        }
        .login-form {
            padding: 0 2rem 2rem 2rem;
        }
        .input-group {
            margin-bottom: 1.2rem;
        }
        .input-group-prepend .input-group-text {
            background: linear-gradient(135deg, #4e73df 0%, #3a56d6 100%);
            border: none;
            border-radius: 8px 0 0 8px;
            color: white;
            width: 45px;
            justify-content: center;
            font-size: 1rem;
            z-index: 5;
        }
        .form-control {
            border: 2px solid #e3e6f0;
            border-left: none;
            border-radius: 0 8px 8px 0;
            padding: 10px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8f9fc;
            height: 45px;
            position: relative;
            z-index: 4;
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 2px rgba(78, 115, 223, 0.1);
            background: white;
            outline: none;
        }
        .btn-login {
            background: linear-gradient(135deg, #4e73df 0%, #3a56d6 100%);
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(78, 115, 223, 0.3);
            height: 45px;
            margin-top: 0.5rem;
            color: white !important;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
            background: linear-gradient(135deg, #3a56d6 0%, #2e46b8 100%);
            color: white;
        }
        .floating-label {
            position: relative;
            margin-bottom: 1.2rem;
        }
        .floating-label .input-label {
            position: absolute;
            top: 50%;
            left: 50px;
            transform: translateY(-50%);
            color: #6c757d;
            transition: all 0.3s ease;
            pointer-events: none;
            background: #f8f9fc;
            padding: 0 8px;
            font-size: 0.9rem;
            z-index: 3;
            border-radius: 4px;
        }
        .floating-label input:focus + .input-label,
        .floating-label input:not(:placeholder-shown) + .input-label {
            top: 0;
            left: 45px;
            font-size: 0.75rem;
            color: #4e73df;
            background: white;
            font-weight: 500;
            z-index: 6;
        }
        .copyright {
            text-align: center;
            margin-top: 1.5rem;
            color: #6c757d;
            font-size: 0.8rem;
        }
        .tech-icons {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin: 1rem 0;
            color: #4e73df;
        }
        .tech-icons i {
            font-size: 1.1rem;
            opacity: 0.7;
            transition: opacity 0.3s ease;
        }
        .tech-icons i:hover {
            opacity: 1;
        }
        .alert {
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 1.2rem;
            border: none;
            padding: 0.75rem 1rem;
        }
        
        /* Additional features for user login */
        .user-features {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #e3e6f0;
        }
        .user-features a {
            color: #4e73df;
            text-decoration: none;
            font-size: 0.9rem;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        .user-features a:hover {
            color: #2e46b8;
            text-decoration: underline;
        }
        
        /* Fix untuk border radius yang konsisten */
        .input-group {
            border-radius: 8px;
        }
        .input-group > .form-control {
            border-radius: 0 8px 8px 0;
        }
        .input-group > .input-group-prepend > .input-group-text {
            border-radius: 8px 0 0 8px;
        }
        
        /* Responsive adjustments - Fokus pada penempatan vertikal */
        @media (max-width: 576px) {
            .login-container {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 15px;
                min-height: 100vh;
                box-sizing: border-box;
            }
            
            .container {
                width: 100%;
                max-width: 100%;
                padding: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100%;
            }
            
            .row.justify-content-center {
                margin: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                width: 100%;
                min-height: 100%;
                flex: 1;
            }
            
            .col-12 {
                padding: 0 15px;
                display: flex;
                justify-content: center;
                align-items: center;
                flex-direction: column;
                width: 100%;
            }
            
            .login-card {
                width: 100%;
                max-width: 100%;
                margin: 0 auto;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            
            .copyright {
                margin-top: auto;
                padding-top: 1.5rem;
                width: 100%;
            }
        }
        
        @media (max-width: 400px) {
            .login-container {
                padding: 10px;
            }
            
            .col-12 {
                padding: 0 10px;
            }
        }
        
        /* Penanganan khusus untuk tinggi layar yang pendek */
        @media (max-height: 700px) and (max-width: 576px) {
            .login-container {
                align-items: flex-start;
                padding-top: 20px;
                padding-bottom: 20px;
                min-height: 100vh;
            }
            
            .row.justify-content-center {
                align-items: flex-start;
                min-height: auto;
            }
            
            .col-12 {
                justify-content: flex-start;
            }
            
            .copyright {
                margin-top: 1.5rem;
            }
        }
        
        /* Untuk orientasi landscape di smartphone */
        @media (max-width: 576px) and (orientation: landscape) {
            .login-container {
                padding: 10px;
                align-items: center;
                min-height: 100vh;
            }
            
            .row.justify-content-center {
                min-height: 100%;
                padding: 10px 0;
            }
            
            .col-12 {
                justify-content: center;
            }
            
            .login-card {
                max-height: 90vh;
                overflow-y: auto;
            }
        }
        
        /* Memastikan konten selalu di tengah vertikal */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        body {
            display: flex;
            flex-direction: column;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="login-card">
                        <!-- Logo Laboratorium -->
                        <div class="lab-logo">
                            <img src="<?= base_url('assets/img/lab-logo.png') ?>" alt="Lab Logo" class="img-fluid">
                        </div>
                        
                        <!-- Header -->
                        <div class="login-header">
                            <h1 class="login-title">SISTEM INFORMASI LABORATORIUM</h1>
                            <p class="login-subtitle">Login Pengguna</p>
                        </div>
                        
                        <!-- Form Login -->
                        <div class="login-form">
                            <?php if (session()->getFlashdata('error')): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i> 
                                    <?= session()->getFlashdata('error') ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i> 
                                    <?= session()->getFlashdata('success') ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Ikon Teknologi -->
                            <div class="tech-icons">
                                <i class="fas fa-flask" title="Laboratorium"></i>
                                <i class="fas fa-microscope" title="Mikroskop"></i>
                                <i class="fas fa-vial" title="Percobaan"></i>
                                <i class="fas fa-atom" title="Sains"></i>
                                <i class="fas fa-laptop-code" title="Teknologi"></i>
                            </div>
                            
                            <!-- PERBAIKAN: Ganti action form sesuai dengan route yang ada -->
                            <form class="user" action="<?= site_url('login') ?>" method="post">
                                <?= csrf_field() ?>
                                
                                <div class="form-group floating-label">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-user"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control" name="username" 
                                               placeholder=" " required autocomplete="username">
                                        <label class="input-label">Username</label>
                                    </div>
                                </div>
                                
                                <div class="form-group floating-label">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-key"></i>
                                            </span>
                                        </div>
                                        <input type="password" class="form-control" id="password" name="password" 
                                               placeholder=" " required autocomplete="current-password">
                                        <label class="input-label">Password</label>
                                        <div class="input-group-append">
                                            <span class="input-group-text toggle-password">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-login btn-block w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i> MASUK AKUN
                                </button>
                            </form>
                            
                            <!-- Fitur tambahan untuk pengguna -->
                            <div class="user-features">
                                <a href="<?= site_url('register') ?>"><i class="fas fa-user-plus me-1"></i> Buat Akun</a>
                                <a href="<?= site_url('/') ?>"><i class="fas fa-home me-1"></i> Beranda</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Copyright -->
                    <div class="copyright">
                        <p>&copy; 2025 Sistem Informasi Laboratorium MIHA by satrify.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    
    <script>
    $(document).ready(function() {
        // Toggle Password Visibility
        $('.toggle-password').click(function() {
            $(this).find('i').toggleClass('fa-eye fa-eye-slash');
            var input = $(this).closest('.input-group').find('input');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
            } else {
                input.attr('type', 'password');
            }
        });
        
        // Floating Label Enhancement
        $('.form-control').each(function() {
            if ($(this).val() !== '') {
                $(this).addClass('has-value');
                $(this).siblings('.input-label').addClass('active');
            }
        });
        
        // Add loading animation on form submit
        $('form').submit(function() {
            $('.btn-login').html('<i class="fas fa-spinner fa-spin"></i> MEMPROSES...');
            $('.btn-login').prop('disabled', true);
        });
        
        // Fix z-index issue on focus
        $('.form-control').focus(function() {
            $(this).siblings('.input-label').css('z-index', '6');
        }).blur(function() {
            if ($(this).val() === '') {
                $(this).siblings('.input-label').css('z-index', '3');
            }
        });
        
        // Penyesuaian vertikal untuk smartphone
        function adjustVerticalAlignment() {
            const loginCard = document.querySelector('.login-card');
            const container = document.querySelector('.login-container');
            const windowHeight = window.innerHeight;
            const cardHeight = loginCard.offsetHeight;
            
            if (window.innerWidth <= 576) {
                if (cardHeight < windowHeight * 0.8) {
                    container.style.alignItems = 'center';
                    container.style.justifyContent = 'center';
                } else {
                    container.style.alignItems = 'flex-start';
                    container.style.paddingTop = '20px';
                    container.style.paddingBottom = '20px';
                }
            }
        }
        
        // Jalankan saat halaman dimuat dan diresize
        adjustVerticalAlignment();
        window.addEventListener('resize', adjustVerticalAlignment);
    });
    </script>
</body>
</html>