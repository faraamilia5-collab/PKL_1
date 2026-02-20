<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Toko Roti Kita</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=2072&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        
        .card { 
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 40px; 
            border-radius: 30px; 
            width: 100%;
            max-width: 420px; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3); 
            text-align: center; 
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        h2 { margin-bottom: 5px; color: #4B2C20; font-size: 32px; font-weight: bold; }
        .subtitle { color: #555; font-size: 15px; margin-bottom: 30px; }

        .form-group { text-align: left; margin-bottom: 20px; }
        input { 
            width: 100%; padding: 15px; border: 1px solid #ddd; border-radius: 15px; 
            box-sizing: border-box; background-color: rgba(255, 255, 255, 0.8);
            outline: none; font-size: 14px; transition: 0.3s;
        }
        input:focus { border-color: #a06b3e; background-color: #fff; box-shadow: 0 0 0 3px rgba(160, 107, 62, 0.2); }

        .password-container { position: relative; }
        .toggle-password { 
            position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
            cursor: pointer; color: #a06b3e; z-index: 10; font-size: 18px;
        }

        button { 
            width: 100%; padding: 15px; background-color: #a06b3e; border: none; 
            color: white; border-radius: 15px; cursor: pointer; font-weight: bold;
            font-size: 16px; margin-top: 15px; transition: 0.3s;
        }
        button:hover { background-color: #855933; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(160, 107, 62, 0.4); }

        .footer-text { margin-top: 25px; font-size: 14px; color: #333; }
        .footer-link { text-decoration: none; color: #a06b3e; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Create Account</h2>
        <p class="subtitle">Gabung sekarang dan nikmati rotinya!</p>

        <form action="<?= base_url('auth/process_register') ?>" method="post">
            <div class="form-group">
                <input type="text" name="full_name" placeholder="Nama Lengkap" value="<?= set_value('full_name'); ?>" required>
                <?= form_error('full_name', '<small style="color: #b02a37; padding-left: 10px;">', '</small>'); ?>
            </div>
            
            <div class="form-group">
                <input type="email" name="email" placeholder="mail@example.com" value="<?= set_value('email'); ?>" required>
                <?= form_error('email', '<small style="color: #b02a37; padding-left: 10px;">', '</small>'); ?>
            </div>

            <div class="form-group">
                <div class="password-container">
                    <input type="password" name="password" id="password" placeholder="Min. 8 characters" required>
                    <span class="toggle-password" id="btnToggle">
                        <i class="fa fa-eye-slash" id="eyeIcon"></i>
                    </span>
                </div>
                <?= form_error('password', '<small style="color: #b02a37; padding-left: 10px;">', '</small>'); ?>
            </div>

            <button type="submit">Sign Up</button>
        </form>
        
        <div class="footer-text">
            Sudah punya akun? <a href="<?= base_url('auth'); ?>" class="footer-link">Login</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // 1. Script Toggle Mata
        const btnToggle = document.querySelector('#btnToggle');
        const passwordInput = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        btnToggle.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });

        // 2. Notifikasi SweetAlert dari Flashdata
        <?php if($this->session->flashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '<?= $this->session->flashdata('success'); ?>',
                confirmButtonColor: '#a06b3e'
            });
        <?php elseif($this->session->flashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: '<?= $this->session->flashdata('error'); ?>',
                confirmButtonColor: '#a06b3e'
            });
        <?php endif; ?>
    </script>
</body>
</html>