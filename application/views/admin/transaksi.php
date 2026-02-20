<style>
    /* Tema Cokelat Bakery Estetik */
    :root {
        --dark-brown: #4E342E;
        --main-brown: #6D4C41;
        --soft-brown: #8D6E63;
        --cream-bg: #EFEBE9;
        --warm-white: #FFFFFF;
        --accent-orange: #D4A373;
        --success-green: #2E7D32;
    }

    /* Layout Utama */
    #content-wrapper, #content { padding: 0 !important; margin: 0 !important; background-color: var(--cream-bg) !important; }
    body > span, .text-gray-400, footer { display: none !important; }
    .pos-wrapper { display: flex; width: 100%; min-height: 100vh; position: relative; }

    /* KATALOG (KIRI) */
    .catalog-side { flex: 1; padding: 30px; padding-right: 430px; }
    .bakery-card { 
        border-radius: 25px; 
        border: none; 
        box-shadow: 0 8px 20px rgba(78, 52, 46, 0.08); 
        transition: 0.3s; 
        background: var(--warm-white); 
    }
    .bakery-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(78, 52, 46, 0.15); }
    
    .btn-orange { 
        background: var(--main-brown); 
        color: white; 
        border-radius: 12px; 
        font-weight: bold; 
        border: none;
        transition: 0.3s;
    }
    .btn-orange:hover { background: var(--dark-brown); color: white; }

    /* KERANJANG (KANAN) */
    .cart-side-fixed {
        width: 400px; height: 100vh; position: fixed; right: 0; top: 0; 
        background: var(--warm-white); z-index: 1000; 
        box-shadow: -15px 0 35px rgba(78, 52, 46, 0.05);
        display: flex; flex-direction: column; padding: 30px; 
        border-radius: 40px 0 0 40px;
    }
    
    .bg-primary { background-color: var(--dark-brown) !important; }
    .scroll-area { flex-grow: 1; overflow-y: auto; }
    .promo-container { 
        background: #F5F1F0; 
        border: 2px dashed var(--soft-brown); 
        border-radius: 20px; 
        padding: 15px; 
    }

    .img-product { 
        height: 160px; width: 100%; object-fit: cover; 
        border-radius: 18px; background: #f0f0f0; 
    }

    .btn-checkout { background-color: var(--dark-brown); border: none; color: white; }
    .btn-checkout:hover { background-color: #3E2723; color: white; }
    .btn-checkout:disabled { background-color: #ccc; cursor: not-allowed; }

    /* STYLE MODAL VOUCHER */
    .voucher-card-modal { border-radius: 30px !important; border: none !important; }
    .promo-box-custom {
        border: 1px solid #f0f0f0; border-radius: 20px; padding: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.03); position: relative;
        margin-bottom: 20px; background: #fff;
    }
    .discount-tag-custom {
        background-color: #e74c3c; color: white; padding: 6px 14px;
        border-radius: 10px; font-weight: bold; font-size: 0.9rem; float: right;
        margin-top: -5px;
    }
    .code-container-custom {
        border: 1px dashed #d1d9e6; background-color: #f9fbff;
        border-radius: 12px; padding: 15px; text-align: center;
        margin-top: 45px; margin-bottom: 10px; clear: both;
    }
    .promo-code-custom { color: #4a90e2; font-weight: bold; font-size: 1.3rem; letter-spacing: 1px; }

    .loading-cart { opacity: 0.5; pointer-events: none; }
</style>

<?php 
    $diskon_persen = $this->session->userdata('diskon') ? $this->session->userdata('diskon') : 0;
    $total_asli = $this->cart->total();
    $potongan = ($total_asli * $diskon_persen / 100);
    $grand_total = $total_asli - $potongan;
?>

<div class="pos-wrapper">
    <div class="catalog-side">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="font-weight-bold text-dark mb-0">🍞 Katalog Roti</h2>
                <p class="text-muted small">Pilih menu roti segar untuk pelanggan</p>
            </div>
            <div class="badge badge-white border shadow-sm p-2" style="border-radius: 12px; background: white;">
                <i class="fas fa-calendar-alt mr-2 text-warning"></i> <?= date('d M Y'); ?>
            </div>
        </div>

        <div class="row">
            <?php foreach ($roti as $r) : ?>
            <div class="col-xl-4 col-lg-6 mb-4">
                <div class="card bakery-card p-3 h-100 text-center">
                    <img src="<?= base_url('assets/img/roti/') . $r['image']; ?>" 
                         class="img-product mb-3" 
                         onerror="this.onerror=null; this.src='<?= base_url('assets/img/roti/default.jpg'); ?>';">
                    
                    <h6 class="font-weight-bold text-dark mb-1 small"><?= $r['nama_roti']; ?></h6>
                    <span class="badge badge-light text-muted mb-2 mx-auto small">Stok: <?= $r['stok']; ?></span>
                    <h5 class="font-weight-bold mb-3" style="color: var(--dark-brown);">Rp <?= number_format($r['harga'], 0, ',', '.'); ?></h5>
                    
                    <button type="button" class="btn btn-orange btn-block py-2 btn-tambah-ajax" data-id="<?= $r['id_roti']; ?>">
                        <i class="fas fa-cart-plus mr-1"></i> Tambah
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="cart-side-fixed" id="cart-side-container">
        <div id="cart-content-wrapper" style="display: flex; flex-direction: column; height: 100%;">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-primary text-white p-2 rounded-circle mr-3 shadow-sm" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <h5 class="font-weight-bold text-dark mb-0">Pesanan Saya</h5>
            </div>

            <div class="scroll-area">
                <?php if (empty($this->cart->contents())) : ?>
                    <div class="text-center py-5" style="opacity: 0.3;">
                        <img src="https://cdn-icons-png.flaticon.com/512/11329/11329073.png" style="width: 80px;" class="mb-3">
                        <p class="small font-weight-bold text-muted">Belum ada item terpilih</p>
                    </div>
                <?php else : ?>
                    <?php foreach ($this->cart->contents() as $item) : ?>
                        <div class="d-flex align-items-center mb-3 p-2 border-bottom">
                            <div class="flex-grow-1">
                                <h6 class="mb-0 font-weight-bold small text-dark"><?= $item['name']; ?></h6>
                                <span class="text-muted small"><?= $item['qty']; ?> x Rp <?= number_format($item['price'], 0, ',', '.'); ?></span>
                            </div>
                            <div class="text-right d-flex align-items-center">
                                <h6 class="font-weight-bold mb-0 small mr-2" style="color: var(--main-brown);">Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></h6>
                                <button type="button" class="btn-link btn-hapus-ajax border-0 bg-transparent p-0" data-id="<?= $item['rowid']; ?>">
                                    <i class="fas fa-trash-alt text-danger"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="promo-container mb-4 mt-3 shadow-sm">
                <label class="small font-weight-bold text-muted mb-2">KODE PROMO</label>
                <div class="input-group mb-2">
                    <input type="text" id="kode_promo_input" class="form-control border-0 bg-white" placeholder="Masukkan kode..." style="border-radius: 12px 0 0 12px; font-size: 0.8rem;" value="<?= $this->session->userdata('kode_promo_aktif'); ?>">
                    <div class="input-group-append">
                        <button type="button" id="btn_cek_promo" class="btn px-3" style="border-radius: 0 12px 12px 0; background: var(--soft-brown); color: white;">Cek</button>
                    </div>
                </div>
                <a href="javascript:void(0)" data-toggle="modal" data-target="#modalLihatPromo" class="small font-weight-bold" style="color: var(--main-brown);">
                    <i class="fas fa-ticket-alt"></i> Lihat Promo Tersedia
                </a>
            </div>

            <div class="pt-3 border-top">
                <div class="d-flex justify-content-between mb-1 small">
                    <span class="text-muted">Total Harga:</span>
                    <span class="font-weight-bold text-dark">Rp <?= number_format($total_asli, 0, ',', '.'); ?></span>
                </div>

                <?php if ($diskon_persen > 0) : ?>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-danger font-weight-bold">
                            <i class="fas fa-tags mr-1"></i> Potongan (<?= $diskon_persen; ?>%):
                        </span>
                        <span class="text-danger font-weight-bold">
                            - Rp <?= number_format($potongan, 0, ',', '.'); ?>
                        </span>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="font-weight-bold text-dark">GRAND TOTAL:</span>
                    <h3 id="display_grand_total" class="font-weight-bold text-success mb-0">Rp <?= number_format($grand_total, 0, ',', '.'); ?></h3>
                </div>
                
                <button type="button" data-toggle="modal" data-target="#modalBayar" class="btn btn-checkout btn-block py-3 font-weight-bold rounded-pill shadow-lg" <?= empty($this->cart->contents()) ? 'disabled' : ''; ?>>
                    PROSES PEMBAYARAN
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBayar" tabindex="-1" role="dialog" style="z-index: 1051;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header border-0">
                <h5 class="modal-title font-weight-bold">Konfirmasi Pembayaran</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="<?= base_url('admin/checkout'); ?>" method="post" id="formPembayaran">
                <div class="modal-body text-center p-4">
                    <p class="text-muted small mb-1">TOTAL AKHIR</p>
                    <h2 id="modal_total_display" class="text-success font-weight-bold mb-4">Rp <?= number_format($grand_total, 0, ',', '.'); ?></h2>
                    <input type="hidden" id="input_total_akhir" name="total_akhir" value="<?= $grand_total; ?>">
                    <div class="form-group text-left">
                        <label class="font-weight-bold small">Uang Tunai (Rp)</label>
                        <input type="text" name="uang_tunai" id="uang_tunai" class="form-control form-control-lg" placeholder="0" required autocomplete="off" onkeyup="formatRupiah(this)">
                    </div>
                    <div class="bg-light p-3 mt-3" style="border-radius: 15px;">
                        <p class="mb-0 text-muted small">KEMBALIAN</p>
                        <h3 id="label_kembalian" class="font-weight-bold text-dark">Rp 0</h3>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary btn-block py-3 font-weight-bold rounded-pill">Selesai & Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalLihatPromo" tabindex="-1" role="dialog" style="z-index: 1052;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content voucher-card-modal">
            <div class="modal-body p-4">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h5 class="mb-4" style="color: var(--dark-brown); font-weight: bold;">Voucher Tersedia 🎟️</h5>
                <div style="max-height: 400px; overflow-y: auto;">
                    <?php if(!empty($promos)) : ?>
                        <?php foreach($promos as $p) : if($p['is_active'] == 1) : ?>
                            <div class="promo-box-custom">
                                <span class="discount-tag-custom"><?= $p['diskon']; ?>% OFF</span>
                                <p class="mb-0" style="font-weight: 600;"><?= $p['judul_promo']; ?></p>
                                <div class="code-container-custom">
                                    <span class="promo-code-custom"><?= $p['kode_promo']; ?></span>
                                </div>
                                <button type="button" class="btn btn-block btn-sm btn-outline-primary mt-2 rounded-pill font-weight-bold btn-pakai-voucher" data-kode="<?= $p['kode_promo']; ?>">
                                    PAKAI VOUCHER
                                </button>
                            </div>
                        <?php endif; endforeach; ?>
                    <?php else : ?>
                        <div class="text-center text-muted">Belum ada promo tersedia.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function formatRupiah(elemen) {
    let value = elemen.value.replace(/[^,\d]/g, "").toString();
    let split = value.split(",");
    let sisa = split[0].length % 3;
    let rupiah = split[0].substr(0, sisa);
    let ribuan = split[0].substr(sisa).match(/\d{3}/gi);
    if (ribuan) {
        let separator = sisa ? "." : "";
        rupiah += separator + ribuan.join(".");
    }
    elemen.value = rupiah;
}

$(document).ready(function() {
    var base_url = "<?= base_url('admin/'); ?>";

    // Fungsi utama refresh keranjang
    function refreshCart() {
        $('#cart-side-container').addClass('loading-cart');
        $.ajax({
            url: "<?= base_url('admin/transaksi?refresh=true'); ?>",
            type: 'GET',
            success: function(response) {
                var newContent = $(response).find('#cart-content-wrapper').html();
                $('#cart-content-wrapper').html(newContent);
                
                // Update nilai input hidden dan display
                var newTotalRaw = $(response).find('#input_total_akhir').val();
                var newTotalFormatted = $(response).find('#display_grand_total').text();
                
                $('#input_total_akhir').val(newTotalRaw);
                $('#modal_total_display').text(newTotalFormatted);
                
                $('#cart-side-container').removeClass('loading-cart');
            }
        });
    }

    // Tambah ke keranjang
    $(document).on('click', '.btn-tambah-ajax', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $.post(base_url + "tambah_ke_keranjang/" + id, function() {
            refreshCart();
        });
    });

    // Hapus dari keranjang
    $(document).on('click', '.btn-hapus-ajax', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $.post(base_url + "hapus_item_keranjang/" + id, function() {
            refreshCart();
        });
    });

    // Pakai Voucher dari Modal List
    $(document).on('click', '.btn-pakai-voucher', function() {
        let kode = $(this).data('kode');
        $('#kode_promo_input').val(kode);
        $('#modalLihatPromo').modal('hide');
        prosesCekPromo(kode);
    });

    // Cek Promo dari Input Manual
    $(document).on('click', '#btn_cek_promo', function(e) {
        e.preventDefault();
        var kode = $('#kode_promo_input').val();
        if(kode == "") return alert("Masukkan kode promo!");
        prosesCekPromo(kode);
    });

    function prosesCekPromo(kode) {
        $.ajax({
            url: base_url + "cek_promo",
            type: "POST",
            data: { kode_promo: kode },
            dataType: "json",
            success: function(response) {
                if(response.status == 'success') {
                    // Beri delay dikit biar session ke-set sempurna
                    setTimeout(function() {
                        refreshCart();
                    }, 100);
                } else {
                    alert(response.message);
                }
            }
        });
    }

    // Hitung Kembalian Real-time
    $(document).on('input', '#uang_tunai', function() {
        let total = parseInt($('#input_total_akhir').val()) || 0;
        let bayar = parseInt($(this).val().replace(/\./g, '')) || 0;
        let kembalian = bayar - total;
        
        if (kembalian < 0) {
            $('#label_kembalian').text('Rp 0').css('color', 'red');
        } else {
            $('#label_kembalian').text('Rp ' + kembalian.toLocaleString('id-ID')).css('color', 'black');
        }
    });

    // Bersihkan titik sebelum kirim form
    $('#formPembayaran').on('submit', function() {
        let inputUang = $('#uang_tunai');
        let bersih = inputUang.val().replace(/\./g, '');
        inputUang.val(bersih); 
    });
});
</script>