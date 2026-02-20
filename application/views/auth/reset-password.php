<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Toko Roti Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #fdf8f3; /* Krem bakery */
            display: flex; 
            align-items: center; 
            height: 100vh; 
        }
        .login-box { 
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 10px 25px rgba(160, 107, 62, 0.1); 
            width: 100%; 
            max-width: 400px; 
            margin: auto; 
            border: 1px solid #eee;
        }
        .btn-primary { 
            background: #a06b3e; /* Cokelat bakery */
            border: none; 
            border-radius: 12px; 
            padding: 12px; 
            font-weight: 600; 
        }
        .btn-primary:hover {
            background: #855933;
        }
        .form-control { 
            border-radius: 12px; 
            padding: 12px; 
            background: #fcfcfc; 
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
        }
    </style>
</head>
<body>
    <div class="login-box text-center">
        <h3 class="fw-bold mb-2">Reset Password</h3>
        <p class="text-muted mb-4 small">Silakan masukkan password baru untuk akun <br><b><?= $this->session->userdata('reset_email'); ?></b></p>

        <?php if($this->session->flashdata('message')): ?>
            <?= $this->session->flashdata('message'); ?>
        <?php endif; ?>

        <form action="<?= base_url('auth/change_password_process') ?>" method="post">
            
            <div class="mb-3 text-start">
                <label class="small fw-bold">New Password*</label>
                <div class="password-group">
                    <input type="password" name="password1" id="password1" class="form-control" placeholder="Password Baru" required>
                    <span class="toggle-password" onclick="togglePass('password1', 'icon1')">
                        <i class="fa fa-eye-slash" id="icon1"></i>
                    </span>
                </div>
                <?= form_error('password1', '<small class="text-danger ps-2">', '</small>'); ?>
            </div>
            
            <div class="mb-4 text-start">
                <label class="small fw-bold">Confirm Password*</label>
                <div class="password-group">
                    <input type="password" name="password2" id="password2" class="form-control" placeholder="Ulangi Password" required>
                    <span class="toggle-password" onclick="togglePass('password2', 'icon2')">
                        <i class="fa fa-eye-slash" id="icon2"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">Change Password</button>
            <a href="<?= base_url('auth') ?>" class="small text-decoration-none text-muted">Kembali ke Login</a>
        </form>
    </div>

    <script>
        function togglePass(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            }
        }
    </script>
</body>
</html>