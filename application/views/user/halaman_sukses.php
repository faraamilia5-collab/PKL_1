<style>
    /* Background dengan pattern roti halus agar senada dengan halaman keranjang */
    body { 
        background-color: #fdfaf7; 
        background-image: url('https://www.transparenttextures.com/patterns/bread.png'); 
        min-height: 100vh;
    } 

    .text-cokelat { color: #6F4E37 !important; }
    
    /* Card Sukses yang lebih estetik */
    .card-sukses { 
        border-radius: 35px !important; 
        border: none !important; 
        background: rgba(255, 255, 255, 0.9) !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 20px 40px rgba(111, 78, 55, 0.1) !important;
        margin-bottom: 20px;
    }

    /* Ikon Check dengan gradasi warna roti */
    .icon-success {
        background: linear-gradient(45deg, #8B4513, #D2691E);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-size: 100px;
    }

    /* Tombol Riwayat (Cokelat Roti) */
    .btn-riwayat { 
        background: linear-gradient(45deg, #8B4513, #D2691E); 
        color: white !important; 
        border-radius: 50px; 
        padding: 15px 30px; 
        font-weight: bold; 
        transition: 0.3s; 
        border: none;
        display: inline-block;
        text-decoration: none;
        text-align: center;
    }
    .btn-riwayat:hover { 
        background: linear-gradient(45deg, #5D2E0A, #8B4513); 
        transform: translateY(-3px); 
        box-shadow: 0 8px 20px rgba(139, 69, 19, 0.3);
        text-decoration: none;
    }

    /* Tombol Kembali (Soft) */
    .btn-kembali {
        color: #A67C52 !important;
        font-weight: bold;
        transition: 0.2s;
        text-decoration: none;
    }
    .btn-kembali:hover {
        color: #6F4E37 !important;
        letter-spacing: 0.5px;
        text-decoration: none;
    }
</style>

<div class="container-fluid text-center" style="padding-top: 50px; padding-bottom: 50px; font-family: 'Poppins', sans-serif;">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card card-sukses p-5 shadow">
                <div class="mb-4">
                    <i class="fas fa-check-circle icon-success"></i>
                </div>
                
                <h2 class="font-weight-bold text-cokelat mb-3">Pesanan Berhasil!</h2>
                <p class="text-muted px-2" style="line-height: 1.6;">
                    Terima kasih yaa sudah belanja di 
                    <strong>Bakery Marketing</strong>.<br> 
                    Pesanan kamu sudah kami terima dan sedang diproses. Siap-siap ketagihan ya!
                </p>

                <div class="my-4" style="border-top: 2px dashed #e0d5c1; width: 60%; margin: auto;"></div>

                <div class="d-flex flex-column align-items-center">
                    <a href="<?= base_url('user/riwayat'); ?>" class="btn-riwayat shadow-sm w-100 mb-4">
                        <i class="fas fa-history mr-2"></i> Lihat Riwayat Belanja
                    </a>
                    
                    <a href="<?= base_url('user/katalog'); ?>" class="btn-kembali">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali Belanja Lagi
                    </a>
                </div>
            </div>
            
            <p class="mt-4 text-muted small">
                <i class="fas fa-bread-slice mr-1 text-cokelat"></i> Fresh baked with love
            </p>
        </div>
    </div>
</div>