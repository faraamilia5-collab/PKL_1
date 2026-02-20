<style>
    /* Hero Section dengan Background Foto */
    .hero-background-section {
        /* Layer gradient gelap agar tulisan putih tetap terbaca jelas */
        background: linear-gradient(rgba(75, 44, 32, 0.6), rgba(75, 44, 32, 0.6)), 
                    url('<?= base_url('assets/img/roti/hero_roti.jpg'); ?>');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        border-radius: 30px;
        min-height: 500px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #FDF5E6; /* Warna Cream Terang agar mewah */
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        position: relative;
        overflow: hidden;
        margin-bottom: 50px;
    }

    .hero-content {
        z-index: 2;
        padding: 40px;
        max-width: 800px;
    }

    .hero-title {
        font-size: 4rem;
        font-weight: 800;
        text-shadow: 2px 4px 10px rgba(0,0,0,0.5);
        color: #fff;
    }

    .badge-premium-hero {
        background-color: rgba(210, 180, 140, 0.3);
        border: 1px solid #D2B48C;
        color: #FDF5E6;
        backdrop-filter: blur(5px);
        font-weight: bold;
    }

    .btn-hero-utama {
        background-color: #D2B48C; /* Warna Tan/Gold Soft */
        color: #4B2C20 !important;
        border-radius: 50px;
        padding: 15px 45px;
        font-weight: 800;
        transition: 0.4s;
        border: none;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-hero-utama:hover {
        background-color: #FDF5E6;
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }

    /* Styling Bagian Tentang Kami agar Serasi Sidebar */
    .text-espresso { color: #4B2C20 !important; }
    
    .card-fitur {
        border: none;
        border-radius: 25px;
        transition: 0.4s;
        background-color: #fff;
        border: 1px solid #f2ece4;
    }

    .card-fitur:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(75, 44, 32, 0.1) !important;
    }

    .icon-bulat {
        width: 90px;
        height: 90px;
        line-height: 90px;
        background-color: #FDF5E6;
        border-radius: 50%;
        display: inline-block;
        margin-bottom: 25px;
        color: #7B3F00;
    }

    #tentang-kami h2 {
        position: relative;
        padding-bottom: 15px;
    }

    #tentang-kami h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: #7B3F00;
        border-radius: 2px;
    }
</style>

<div class="container-fluid mt-4 px-4">
    <div class="hero-background-section shadow-lg">
        <div class="hero-content">
            <span class="badge badge-pill badge-premium-hero mb-3 px-3 py-2">
                <i class="fas fa-bread-slice mr-2"></i> FRESHLY BAKED EVERYDAY
            </span>
            <h1 class="hero-title mb-3">Bakery Marketing</h1>
            <p class="lead mb-4 font-weight-light" style="font-size: 1.4rem; opacity: 0.9;">
                Nikmati kelezatan roti premium kami yang dibuat dengan bahan pilihan. <br>
                Dari roti cokelat lumer hingga abon sapi spesial.
            </p>
            
            <div class="d-flex align-items-center justify-content-center mt-5">
                <a href="<?= base_url('user/katalog'); ?>" class="btn btn-hero-utama btn-lg shadow">
                    MULAI BELI SEKARANG <i class="fas fa-shopping-basket ml-2"></i>
                </a>
            </div>
        </div>
    </div>

    <div id="tentang-kami" class="py-5">
        <div class="text-center mb-5">
            <h2 class="font-weight-bold text-espresso">Tentang Kami</h2>
            <p class="text-muted mt-3">Cerita di balik setiap gigitan roti yang kami sajikan.</p>
        </div>
        
        <div class="row text-center px-2">
            <div class="col-md-4 mb-4">
                <div class="p-4 card-fitur shadow-sm h-100">
                    <div class="icon-bulat shadow-sm">
                        <i class="fas fa-medal fa-2x"></i>
                    </div>
                    <h5 class="font-weight-bold text-espresso">Bahan Premium</h5>
                    <p class="small text-muted">Hanya menggunakan tepung dan mentega kualitas terbaik untuk rasa yang tak terlupakan.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="p-4 card-fitur shadow-sm h-100">
                    <div class="icon-bulat shadow-sm text-danger">
                        <i class="fas fa-fire fa-2x"></i>
                    </div>
                    <h5 class="font-weight-bold text-espresso">Selalu Fresh</h5>
                    <p class="small text-muted">Roti kami dipanggang setiap pagi untuk memastikan kesegaran sampai ke tangan Anda.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="p-4 card-fitur shadow-sm h-100">
                    <div class="icon-bulat shadow-sm text-primary">
                        <i class="fas fa-heart fa-2x"></i>
                    </div>
                    <h5 class="font-weight-bold text-espresso">Dibuat Dengan Cinta</h5>
                    <p class="small text-muted">Resep warisan yang dijaga keasliannya untuk memberikan kehangatan di setiap gigitan.</p>
                </div>
            </div>
        </div>
    </div>
</div>