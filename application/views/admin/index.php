<style>
    /* Mengatur background halaman */
    body {
        background-image: url('https://images.unsplash.com/photo-1509440159596-0249088772ff?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        margin: 0;
    }

    /* Overlay agar background lebih kalem */
    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(255, 255, 255, 0.2); 
        z-index: -1;
    }

    .container-fluid {
        min-height: 100vh;
        padding-top: 15px; 
        padding-bottom: 20px;
    }

    /* Judul Dashboard */
    .dashboard-title {
        color: #2c1810 !important; 
        text-shadow: 1px 1px 0px #fff, -1px -1px 0px #fff; 
        font-weight: 900;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .text-subtitle {
        color: #4b2c20 !important;
        font-weight: 600;
    }

    /* Kartu Statistik Modern */
    .card-stats {
        border: none !important;
        border-radius: 15px !important;
        background: rgba(255, 255, 255, 0.9) !important;
        backdrop-filter: blur(8px);
        transition: all 0.3s ease;
    }

    .card-stats:hover {
        transform: translateY(-5px);
        background: #ffffff !important;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }

    .custom-table-card {
        border-radius: 20px !important;
        overflow: hidden;
        border: none !important;
        background: rgba(255, 255, 255, 0.95) !important;
    }

    .table thead th {
        background-color: #4b2c20 !important; 
        color: #ffffff !important;
        text-transform: uppercase;
        font-size: 0.75rem;
        border: none;
    }

    .border-left-success { border-left: 5px solid #28a745 !important; }
    .border-left-warning { border-left: 5px solid #f39c12 !important; }
    .border-left-info { border-left: 5px solid #17a2b8 !important; }
    .border-left-primary { border-left: 5px solid #4b2c20 !important; }
</style>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h3 mb-0 dashboard-title">Dashboard Admin Toko Roti ✨</h1>
            <p class="text-subtitle small mb-0">Kelola panggangan dan penjualanmu hari ini.</p>
        </div>
        <div class="text-right d-none d-md-block">
            <h5 class="mb-0 font-weight-bold" style="color: #2c1810;"><?= date('d F Y'); ?></h5>
            <p class="small mb-0" style="color: #2c1810;">Status Server: <span class="text-success">● Stable</span></p>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card card-stats border-left-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pendapatan Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp <?= number_format($pendapatan_hari_ini, 0, ',', '.'); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-coins fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card card-stats border-left-warning shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Varian Roti</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_roti; ?> Macam</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bread-slice fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card card-stats border-left-info shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Stok</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_stok; ?> Pcs</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card card-stats border-left-primary shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Pelanggan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_pelanggan; ?> Orang</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 col-lg-7">
            <div class="card custom-table-card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white border-0">
                    <h6 class="m-0 font-weight-bold" style="color: #4b2c20;"><i class="fas fa-fire mr-2 text-danger"></i>Produk Paling Populer</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th class="text-center">Terjual</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="font-weight-bold text-dark">Roti Coklat Lumer</span></td>
                                    <td class="text-center"><span class="badge badge-pill badge-light shadow-sm">45 Terjual</span></td>
                                    <td><span class="badge badge-success px-3">Tersedia</span></td>
                                </tr>
                                <tr>
                                    <td><span class="font-weight-bold text-dark">Croissant Almond</span></td>
                                    <td class="text-center"><span class="badge badge-pill badge-light shadow-sm">32 Terjual</span></td>
                                    <td><span class="badge badge-warning px-3 text-white">Hampir Habis</span></td>
                                </tr>
                                <tr>
                                    <td><span class="font-weight-bold text-dark">Donat Gula Halus</span></td>
                                    <td class="text-center"><span class="badge badge-pill badge-light shadow-sm">28 Terjual</span></td>
                                    <td><span class="badge badge-success px-3">Tersedia</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4" style="background: linear-gradient(145deg, #4b2c20, #2c1810); color: white; border-radius: 20px; border: none;">
                <div class="card-body text-center py-4">
                    <?php 
                        $nama_user = isset($user['nama']) ? $user['nama'] : 'Admin'; 
                        $foto_user = (isset($user['image']) && $user['image'] != '') ? $user['image'] : 'default.jpg';
                    ?>
                    <div class="mb-3">
                        <img src="<?= base_url('assets/img/profile/') . $foto_user; ?>" class="rounded-circle shadow" style="width: 90px; height: 90px; object-fit: cover; border: 4px solid rgba(255,255,255,0.2);">
                    </div>
                    <h5 class="font-weight-bold mb-1">Halo, <?= $nama_user; ?>! 👋</h5>
                    <p class="small px-3" style="opacity: 0.8;">"Bisnis yang manis berawal dari pengelolaan yang teliti."</p>
                    
                    <div class="mt-4 px-3">
                        <a href="<?= base_url('roti'); ?>" class="btn btn-warning btn-block rounded-pill font-weight-bold shadow-sm py-2" style="color: #2c1810;">
                            <i class="fas fa-plus-circle mr-2"></i>Tambah Stok Roti
                        </a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0" style="border-radius: 15px; background: rgba(255,255,255,0.95);">
                <div class="card-body p-3 text-dark">
                    <div class="d-flex align-items-center">
                        <div class="bg-light p-3 rounded-circle mr-3 text-primary">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div>
                            <p class="mb-0 small font-weight-bold text-dark">Info Hari Ini:</p>
                            <p class="mb-0 small text-muted">Cek pesanan online secara berkala.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>