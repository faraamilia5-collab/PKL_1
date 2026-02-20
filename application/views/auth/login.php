<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Toko Roti Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            /* LINK GAMBAR: Ganti URL di bawah dengan path gambar lokal kamu jika sudah ada */
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=2072&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex; 
            align-items: center; 
            height: 100vh; 
            margin: 0;
        }

        .login-box { 
            background: rgba(255, 255, 255, 0.9); /* Transparansi sedikit */
            backdrop-filter: blur(10px); /* Efek kaca buram */
            padding: 40px; 
            border-radius: 30px; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3); 
            width: 100%; 
            max-width: 400px; 
            margin: auto; 
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-primary { 
            background: #a06b3e; 
            border: none; 
            border-radius: 12px; 
            padding: 12px; 
            font-weight: 600; 
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #4B2C20;
            transform: scale(1.02);
        }

        .form-control { 
            border-radius: 12px; 
            padding: 12px; 
            background: rgba(252, 252, 252, 0.8); 
            border: 1px solid #ddd;
        }

        .password-group {
            position: relative;
        }

        .password-group .form-control {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #a06b3e;
            z-index: 10;
        }

        .form-control:focus {
            border-color: #a06b3e;
            box-shadow: 0 0 0 0.25rem rgba(160, 107, 62, 0.25);
            background: #fff;
        }

        .text-primary-custom { 
            color: #a06b3e; 
        }
        
        h3 { color: #4B2C20; }
    </style>
</head>
<body>
    <div class="login-box text-center">
        <h3 class="fw-bold mb-2">Welcome Back!</h3>
        <p class="text-muted mb-4">Silakan masuk untuk membeli roti</p>

        <?php if($this->session->flashdata('message')): ?>
            <div class="mb-3 small">
                <?= $this->session->flashdata('message'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/process_login') ?>" method="POST">
            <div class="mb-3 text-start">
                <label class="small fw-bold">Email*</label>
                <input type="email" name="email" class="form-control" placeholder="mail@example.com" value="<?= set_value('email'); ?>" required>
                <?= form_error('email', '<small class="text-danger ps-2">', '</small>'); ?>
            </div>
            
            <div class="mb-2 text-start">
                <label class="small fw-bold">Password*</label>
                <div class="password-group">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Min. 8 characters" required>
                    <span class="toggle-password" id="btnToggle">
                        <i class="fa fa-eye-slash" id="eyeIcon"></i>
                    </span>
                </div>
                <?= form_error('password', '<small class="text-danger ps-2">', '</small>'); ?>
            </div>
            
            <div class="text-end mb-4">
                <a href="<?= base_url('auth/forgotpassword') ?>" class="small text-decoration-none fw-semibold text-primary-custom">Lupa Password?</a>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3 text-white">Sign In</button>
        </form>
        
        <p class="small">Belum punya akun? <a href="<?= base_url('auth/register') ?>" class="text-decoration-none fw-bold text-primary-custom">Buat Akun</a></p>
    </div>

    <script>
        const btnToggle = document.querySelector('#btnToggle');
        const passwordInput = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        btnToggle.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle Class Ikon
            if (type === 'password') {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>