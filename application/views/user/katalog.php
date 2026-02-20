<style>
    /* Kostumisasi Tema Toko Roti Premium */
    body { background-color: #fdfaf7; }
    .text-cokelat { color: #4B2C20 !important; } 
    .bg-cokelat { background-color: #4B2C20 !important; }
    
    /* Card Produk */
    .card-produk { border: none; border-radius: 20px; transition: 0.3s; overflow: hidden; background: #fff; border: 1px solid #f2ece4; }
    .card-produk:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(75, 44, 32, 0.1) !important; }
    
    .btn-tambah { background-color: #C19A6B; color: white; border: none; border-radius: 12px; transition: 0.3s; font-weight: bold; }
    .btn-tambah:hover { background-color: #4B2C20; color: white; transform: scale(1.02); }
    
    .price-tag { color: #7B3F00; font-weight: bold; font-size: 1.1rem; }
    .badge-stok { background-color: #fdf5e6; color: #7B3F00; border-radius: 8px; padding: 5px 10px; font-size: 11px; font-weight: 600; border: 1px solid #eee1d5; }
    
    /* STYLE UNTUK STICKY KERANJANG */
    #pesanan-container {
        transition: all 0.3s ease;
        z-index: 1000;
    }

    .melayang-manja {
        position: fixed !important;
        top: 20px;
        z-index: 1000;
    }

    .cart-sidebar { border-radius: 25px; border: none; background-color: #ffffff; border: 1px solid #f2ece4; }
    .cart-header { border-bottom: 2px solid #fcf6f0; padding-bottom: 15px; }
    .btn-checkout { background: #7B3F00; color: white; border-radius: 15px; font-weight: bold; transition: 0.3s; border: none; padding: 15px; }
    .btn-checkout:hover { background: #4B2C20; color: white; box-shadow: 0 5px 15px rgba(123, 63, 0, 0.3); }

    /* Scrollbar Minimalis */
    .cart-items::-webkit-scrollbar { width: 5px; }
    .cart-items::-webkit-scrollbar-thumb { background: #e0d5c1; border-radius: 10px; }

    /* Style Promo */
    .promo-card { border-radius: 15px; border: 1px dashed #C19A6B; background: #fffcf9; transition: 0.3s; }
    .promo-card:hover { border-style: solid; background: #fff; }
</style>

<div class="container-fluid mt-4">
    <div class="row align-items-start"> 
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-4 ml-2">
                <div class="d-flex align-items-center">
                    <div class="bg-cokelat p-2 rounded-lg mr-3 shadow-sm text-white">
                        <i class="fas fa-bread-slice fa-lg"></i>
                    </div>
                    <h2 class="font-weight-bold text-dark mb-0">Katalog Roti Fresh</h2>
                </div>
                <button type="button" class="btn btn-warning shadow-sm fw-bold px-4" data-toggle="modal" data-target="#modalPromo" style="border-radius: 12px; font-weight: bold;">
                    <i class="fas fa-ticket-alt mr-2"></i> Promo Tersedia
                </button>
            </div>
            
            <div class="row">
                <?php foreach ($roti as $r) : ?>
                    <div class="col-md-6 col-xl-4 mb-4">
                        <div class="card card-produk shadow-sm h-100">
                            <div class="position-relative">
                                <?php 
                                    $path_cek = FCPATH . 'assets/img/roti/' . $r['image'];
                                    if (!empty($r['image']) && file_exists($path_cek)) {
                                        $img_url = base_url('assets/img/roti/') . $r['image'];
                                    } else {
                                        $img_url = 'https://placehold.co/600x400/fdf5e6/7B3F00?text=Roti+Bakery';
                                    }
                                ?>
                                <img src="<?= $img_url; ?>" class="card-img-top" style="height: 190px; object-fit: cover;" alt="<?= $r['nama_roti']; ?>">
                            </div>
                            <div class="card-body text-center d-flex flex-column">
                                <h6 class="font-weight-bold text-dark mb-2"><?= $r['nama_roti']; ?></h6>
                                <div class="mb-2">
                                    <span class="badge-stok">Stok: <?= $r['stok']; ?> pcs</span>
                                </div>
                                <p class="price-tag mb-3 mt-auto">Rp <?= number_format($r['harga'], 0, ',', '.'); ?></p>
                                <button type="button" class="btn btn-block btn-tambah py-2 btn-add-cart" 
                                    data-id="<?= $r['id_roti']; ?>" 
                                    data-nama="<?= $r['nama_roti']; ?>">
                                    <i class="fas fa-cart-plus mr-2"></i>Tambah
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-4" id="kolom-kanan">
            <div id="pesanan-container">
                <div class="card cart-sidebar shadow-lg p-4">
                    <div class="cart-header d-flex align-items-center mb-4">
                        <div class="bg-cokelat p-2 rounded-lg mr-3 shadow-sm text-white text-center" style="width: 40px;">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <h5 class="font-weight-bold text-dark mb-0">Pesanan Kamu</h5>
                    </div>

                    <div id="isi-keranjang-ajax">
                        <div class="cart-items mb-3" style="max-height: 400px; overflow-y: auto; overflow-x: hidden;">
                            <?php 
                            $total_hitung = 0; 
                            if (!empty($keranjang)) : 
                                foreach ($keranjang as $k) : 
                                    $total_hitung += $k['subtotal'];
                                    $path_cek_k = FCPATH . 'assets/img/roti/' . $k['image'];
                                    $img_k = (!empty($k['image']) && file_exists($path_cek_k)) ? base_url('assets/img/roti/') . $k['image'] : 'https://placehold.co/100x100/fdf5e6/7B3F00?text=Roti';
                            ?>
                                    <div class="d-flex align-items-center mb-3 p-2 rounded-lg" style="background: #fdfaf7; border: 1px solid #f2ece4;">
                                        <img src="<?= $img_k; ?>" width="55" height="55" class="rounded shadow-sm mr-3" style="object-fit: cover;">
                                        <div class="flex-grow-1 text-truncate">
                                            <h6 class="small font-weight-bold mb-0 text-dark text-truncate"><?= $k['nama_roti']; ?></h6>
                                            <small class="text-muted"><?= $k['jumlah']; ?>x @ Rp <?= number_format($k['harga'], 0, ',', '.'); ?></small>
                                        </div>
                                        <a href="<?= base_url('user/hapus_keranjang_katalog/') . $k['id_keranjang']; ?>" class="text-danger ml-2 p-2" onclick="return confirm('Hapus item?')">
                                            <i class="fas fa-trash-alt fa-sm"></i>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" width="90" class="opacity-50 mb-3" style="filter: sepia(1);">
                                    <p class="text-muted small">Keranjang masih kosong!</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between align-items-center mt-2 mb-3">
                                <span class="text-muted font-weight-bold small">SUBTOTAL</span>
                                <h4 class="font-weight-bold text-cokelat mb-0">Rp <?= number_format($total_hitung, 0, ',', '.'); ?></h4>
                            </div>

                            <a href="<?= base_url('user/keranjang'); ?>" class="btn btn-block btn-checkout shadow text-white">
                                Lanjut Bayar <i class="fas fa-chevron-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPromo" tabindex="-1" role="dialog" aria-labelledby="modalPromoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none;">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-weight-bold text-cokelat" id="modalPromoLabel">Promo Tersedia ✨</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php if (!empty($daftar_promo)) : ?>
                    <?php foreach ($daftar_promo as $dp) : ?>
                        <div class="card promo-card mb-3 shadow-sm border-0">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="font-weight-bold text-dark mb-1"><?= $dp['judul_promo']; ?></h6>
                                    <p class="text-success small font-weight-bold mb-1">Potongan <?= $dp['diskon']; ?></p>
                                    <div class="badge badge-light p-2 border" style="font-family: monospace; font-size: 13px;">
                                        <?= $dp['kode_promo']; ?>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-cokelat text-white px-3 py-2" style="border-radius: 10px;" onclick="copyCode('<?= $dp['kode_promo']; ?>')">
                                    Salin
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div class="text-center py-4">
                        <p class="text-muted small">Belum ada promo baru nih bebb. 🥐</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Fungsi Salin Kode Promo
    function copyCode(code) {
        navigator.clipboard.writeText(code);
        Swal.fire({
            icon: 'success',
            title: 'Kode Berhasil Disalin!',
            text: 'Gunakan kode ' + code + ' saat checkout ya bebb!',
            timer: 2000,
            showConfirmButton: false
        });
    }

    $(document).ready(function() {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true
        });

        // Sticky Sidebar
        $(window).scroll(function() {
            var container = $('#pesanan-container');
            var kolomKanan = $('#kolom-kanan');
            if (container.length && kolomKanan.length) {
                var lebarKolom = kolomKanan.width();
                if ($(window).scrollTop() > 50) {
                    container.addClass('melayang-manja').css('width', lebarKolom + 'px');
                } else {
                    container.removeClass('melayang-manja').css('width', 'auto');
                }
            }
        });

        // AJAX Tambah Keranjang
        $(document).on('click', '.btn-add-cart', function(e) {
            e.preventDefault();
            var id_roti = $(this).data('id');
            var nama_roti = $(this).data('nama');
            var btn = $(this);

            btn.html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);

            $.ajax({
                url: "<?= base_url('user/tambah_keranjang/'); ?>" + id_roti,
                type: "GET",
                success: function() {
                    $("#isi-keranjang-ajax").load(window.location.href + " #isi-keranjang-ajax > *", function() {
                        Toast.fire({
                            icon: 'success',
                            title: nama_roti + ' berhasil ditambah! 🥐'
                        });
                        btn.html('<i class="fas fa-cart-plus mr-2"></i>Tambah').prop('disabled', false);
                    });
                },
                error: function() {
                    $("#isi-keranjang-ajax").load(window.location.href + " #isi-keranjang-ajax > *", function() {
                        Toast.fire({
                            icon: 'success',
                            title: nama_roti + ' berhasil ditambah! 🥐'
                        });
                        btn.html('<i class="fas fa-cart-plus mr-2"></i>Tambah').prop('disabled', false);
                    });
                }
            });
        });
    });
</script>