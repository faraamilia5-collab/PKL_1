<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Bakery Marketing</title>
    <style>
        body { 
            /* Background gambar yang sama dengan Login/Register */
            background-image: url('https://images.unsplash.com/photo-1509440159596-0249088772ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }

        /* Overlay gelap agar background tidak terlalu menusuk mata */
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .card { 
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.9); /* Putih transparan sedikit */
            backdrop-filter: blur(10px); /* Efek blur di belakang kotak */
            padding: 45px 40px; 
            border-radius: 35px; 
            width: 100%; 
            max-width: 400px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.3); 
            text-align: center; 
        }

        h2 { margin-bottom: 5px; color: #4B2C20; font-size: 28px; font-weight: bold; }
        .subtitle { color: #666; font-size: 14px; margin-bottom: 35px; line-height: 1.5; }
        
        .form-group { text-align: left; margin-bottom: 25px; }
        label { display: block; font-size: 14px; font-weight: bold; margin-bottom: 8px; color: #4B2C20; }
        
        input { 
            width: 100%; 
            padding: 15px 18px; 
            border: 1px solid #ddd; 
            border-radius: 15px; 
            box-sizing: border-box; 
            background-color: #fff; 
            outline: none; 
            font-size: 14px; 
            transition: 0.3s;
        }
        
        input:focus { border-color: #a67c52; box-shadow: 0 0 8px rgba(166, 124, 82, 0.2); }

        button { 
            width: 100%; 
            padding: 16px; 
            background-color: #a67c52; 
            border: none; 
            color: white; 
            border-radius: 15px; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 16px; 
            transition: 0.3s; 
            box-shadow: 0 4px 15px rgba(166, 124, 82, 0.3);
        }
        
        button:hover { 
            background-color: #8b6643; 
            transform: translateY(-2px);
        }

        .footer-link { 
            display: block; 
            margin-top: 25px; 
            text-decoration: none; 
            color: #a67c52; 
            font-weight: bold; 
            font-size: 14px; 
        }

        .footer-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Forgot Password?</h2>
        <p class="subtitle">Masukkan email terdaftar untuk reset password</p>

        <?= $this->session->flashdata('message'); ?>

        <form action="<?= base_url('auth/forgotpassword') ?>" method="post">
            <div class="form-group">
                <label>Email*</label>
                <input type="email" name="email" placeholder="mail@example.com" value="<?= set_value('email'); ?>" required>
                <?= form_error('email', '<small style="color:red; font-weight:bold;">', '</small>'); ?>
            </div>

            <button type="submit">Reset Password</button>
        </form>
        
        <a href="<?= base_url('auth'); ?>" class="footer-link">Kembali ke Login</a>
    </div>
</body>
</html>