<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Buat Akun Baru - Sistem Informasi Laboratorium</title>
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
        .register-container {
            background: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid #e3e6f0;
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
        }
        .lab-logo {
            text-align: center;
            margin-bottom: 1rem;
            padding-top: 2rem;
        }
        .lab-logo img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border: 3px solid #f8f9fc;
            background: #f8f9fc;
        }
        .register-header {
            text-align: center;
            margin-bottom: 1.5rem;
            padding: 0 2rem;
        }
        .register-title {
            color: #2e4a8d;
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 0.3rem;
            line-height: 1.3;
        }
        .register-subtitle {
            color: #6c757d;
            font-size: 0.85rem;
            margin-bottom: 0;
            font-weight: 500;
        }
        .register-form {
            padding: 0 2rem 2rem 2rem;
        }
        .input-group {
            margin-bottom: 1rem;
        }
        .input-group-prepend .input-group-text {
            background: linear-gradient(135deg, #4e73df 0%, #3a56d6 100%);
            border: none;
            border-radius: 8px 0 0 8px;
            color: white;
            width: 42px;
            justify-content: center;
            font-size: 0.9rem;
        }
        .form-control {
            border: 2px solid #e3e6f0;
            border-left: none;
            border-radius: 0 8px 8px 0;
            padding: 10px 12px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: #f8f9fc;
            height: 42px;
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 2px rgba(78, 115, 223, 0.1);
            background: white;
            outline: none;
        }
        .btn-register {
            background: linear-gradient(135deg, #4e73df 0%, #3a56d6 100%);
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(78, 115, 223, 0.3);
            height: 42px;
            margin-top: 0.5rem;
            color: white !important;
        }
        .btn-register:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
            background: linear-gradient(135deg, #3a56d6 0%, #2e46b8 100%);
        }
        .copyright {
            text-align: center;
            margin-top: 1.5rem;
            color: #6c757d;
            font-size: 0.75rem;
        }
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #e3e6f0;
            color: #6c757d;
            font-size: 0.85rem;
        }
        .login-link a {
            color: #4e73df;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .login-link a:hover {
            color: #2e46b8;
            text-decoration: underline;
        }
        .alert {
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
            border: none;
            padding: 0.7rem 1rem;
        }
        
        /* Fix untuk border radius */
        .input-group {
            border-radius: 8px;
        }
        .input-group > .form-control {
            border-radius: 0 8px 8px 0;
        }
        .input-group > .input-group-prepend > .input-group-text {
            border-radius: 8px 0 0 8px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 576px) {
            .register-container {
                padding: 15px;
            }
            
            .register-card {
                max-width: 100%;
            }
            
            .register-header {
                padding: 0 1.5rem;
            }
            
            .register-form {
                padding: 0 1.5rem 1.5rem 1.5rem;
            }
            
            .register-title {
                font-size: 1.2rem;
            }
            
            .lab-logo img {
                width: 60px;
                height: 60px;
            }
        }
        
        @media (max-width: 400px) {
            .register-container {
                padding: 10px;
            }
            
            .register-header {
                padding: 0 1rem;
            }
            
            .register-form {
                padding: 0 1rem 1rem 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="register-card">
                        <!-- Logo -->
                        <div class="lab-logo">
                            <img src="<?= base_url('assets/img/lab-logo.png') ?>" alt="Logo Laboratorium" class="img-fluid">
                        </div>
                        
                        <!-- Header -->
                        <div class="register-header">
                            <h1 class="register-title">SISTEM INFORMASI LABORATORIUM</h1>
                            <p class="register-subtitle">Buat Akun Baru</p>
                        </div>
                        
                        <!-- Form Register -->
                        <div class="register-form">
                            <?php $errors = session()->getFlashdata('errors'); if ($errors): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <ul class="mb-0" style="padding-left: 1rem;">
                                        <?php foreach ($errors as $error) : ?>
                                            <li style="font-size: 0.8rem;"><?= esc($error) ?></li>
                                        <?php endforeach ?>
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <?php if(session()->getFlashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i> 
                                    <span style="font-size: 0.85rem;"><?= trim(session()->getFlashdata('success')) ?></span>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form class="user" action="<?= site_url('register') ?>" method="post">
                                <?= csrf_field() ?>
                                
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-id-card"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control" name="nama_lengkap" 
                                               placeholder="Nama Lengkap" value="<?= old('nama_lengkap') ?>" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-user"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control" name="username" 
                                               placeholder="Username" value="<?= old('username') ?>" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-envelope"></i>
                                            </span>
                                        </div>
                                        <input type="email" class="form-control" name="email" 
                                               placeholder="Alamat Email" value="<?= old('email') ?>" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-phone"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control" name="nomor_hp" 
                                               placeholder="Nomor HP" value="<?= old('nomor_hp') ?>" required>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-lock"></i>
                                            </span>
                                        </div>
                                        <input type="password" class="form-control password-field" name="password" 
                                               placeholder="Password" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text toggle-password">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="fas fa-redo-alt"></i>
                                            </span>
                                        </div>
                                        <input type="password" class="form-control password-field" name="passconf" 
                                               placeholder="Ulangi Password" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text toggle-password">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-register btn-block w-100">
                                    <i class="fas fa-user-plus me-2"></i> DAFTAR AKUN
                                </button>
                            </form>
                            
                            <div class="login-link">
                                <span>Sudah punya akun?</span> 
                                <a href="<?= site_url('login') ?>">Login di sini</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Copyright -->
                    <div class="copyright">
                        <p>&copy; <?= date('Y') ?> Sistem Informasi Laboratorium MIHA by satrify.com</p>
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
            var input = $(this).closest('.input-group').find('.password-field');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
            } else {
                input.attr('type', 'password');
            }
        });
        
        // Add loading animation on form submit
        $('form').submit(function() {
            $('.btn-register').html('<i class="fas fa-spinner fa-spin"></i> MEMPROSES...');
            $('.btn-register').prop('disabled', true);
        });

        // Clean success message from any special characters
        $(document).ready(function() {
            var successAlert = $('.alert-success span');
            if (successAlert.length) {
                var text = successAlert.text().trim();
                // Remove any special characters or invisible characters
                text = text.replace(/[^\x20-\x7E]/g, '');
                successAlert.text(text);
            }
        });
    });
    </script>
</body>
</html>