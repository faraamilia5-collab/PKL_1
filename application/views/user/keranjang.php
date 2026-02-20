<?php
// AMBIL DATA PROMO DARI TABEL promo_roti
$query_promo = $this->db->get('promo_roti');
$daftar_promo = $query_promo->result_array();
?>

<style>
    body { background-color: #fdfaf7; font-family: 'Poppins', sans-serif; } 
    .text-cokelat { color: #7B3F00 !important; }
    .btn-cokelat { background: #7B3F00; color: white; border-radius: 50px; padding: 12px; font-weight: bold; transition: 0.3s; border: none; width: 100%; cursor: pointer; display: block; text-align: center; }
    .btn-cokelat:hover { background: #5a2e00; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(123, 63, 0, 0.3); color: white; text-decoration: none; }
    .card { border-radius: 20px !important; border: none !important; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    .payment-option { display: none; }
    .payment-label { cursor: pointer; transition: 0.3s; border: 1px solid #f2e9de; background: #fff; margin-bottom: 12px; display: flex; align-items: center; padding: 15px; border-radius: 12px; width: 100%; }
    .payment-option:checked + .payment-label { border-color: #7B3F00; background-color: #fdf8f3; box-shadow: 0 2px 8px rgba(123, 63, 0, 0.1); }
    
    /* STYLE UNTUK UPLOAD BOX */
    .upload-box { border: 2px dashed #ddd; border-radius: 12px; background: #fdfdfd; cursor: pointer; transition: 0.3s; margin-top: 10px; }
    .upload-box:hover { border-color: #7B3F00; background: #fffcf9; }
    
    .promo-item { cursor: pointer; border: 1px solid #eee; transition: 0.2s; border-radius: 15px; }
    .promo-item:hover { border-color: #7B3F00; background: #fffcf9; }
</style>

<div class="container-fluid mt-4 text-dark" style="min-height: 100vh;">
    <div class="d-flex align-items-center mb-4 ml-2">
        <i class="fas fa-shopping-cart text-cokelat mr-3 fa-2x"></i>
        <h2 class="font-weight-bold mb-0">Keranjang Belanja</h2>
    </div>
    
    <div class="row">
        <div class="col-lg-8">
            <div class="card p-4 mb-4">
                <div class="table-responsive">
                    <table class="table border-0">
                        <thead>
                            <tr class="text-muted small font-weight-bold text-uppercase">
                                <th>Produk Roti</th>
                                <th>Harga</th>
                                <th class="text-center">Jumlah</th>
                                <th>Subtotal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total = 0; if (!empty($keranjang)) : ?>
                                <?php foreach ($keranjang as $item) : $total += $item['subtotal']; ?>
                                    <tr class="border-bottom">
                                        <td class="py-3">
                                            <div class="d-flex align-items-center">
                                                <img src="<?= base_url('assets/img/roti/') . $item['image']; ?>" width="60" class="rounded mr-3 shadow-sm">
                                                <span class="font-weight-bold"><?= $item['nama_roti']; ?></span>
                                            </div>
                                        </td>
                                        <td class="align-middle">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                                        <td class="align-middle text-center"><?= $item['jumlah']; ?></td>
                                        <td class="align-middle text-cokelat font-weight-bold">Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                        <td class="align-middle text-center">
                                            <a href="<?= base_url('user/hapus_keranjang/') . $item['id_keranjang']; ?>" class="text-danger" onclick="return confirm('Hapus item?')"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr><td colspan="5" class="text-center py-5">Keranjang kosong..</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4 sticky-top" style="top: 25px;">
                <h5 class="font-weight-bold mb-3 text-cokelat border-bottom pb-2 text-uppercase">Ringkasan</h5>
                
                <div class="d-flex justify-content-between mb-2 small mt-2">
                    <span class="text-muted">Total Harga</span>
                    <span class="font-weight-bold">Rp <?= number_format($total, 0, ',', '.'); ?></span>
                </div>

                <div id="row_diskon" class="justify-content-between text-success mb-2 small" style="display:none;">
                    <span>Diskon Voucher <b id="display_persen"></b></span>
                    <span id="text_diskon" class="font-weight-bold">-Rp 0</span>
                </div>

                <div class="d-flex justify-content-between font-weight-bold h5 mb-4 border-top pt-2">
                    <span>Total Bayar</span>
                    <span class="text-cokelat" id="grand_total">Rp <?= number_format($total, 0, ',', '.'); ?></span>
                </div>

                <div class="mb-4 p-3 rounded border" style="background-color: #fff9f2; border-style: dashed !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="small font-weight-bold text-muted text-uppercase mb-0">Voucher Toko</label>
                        <a href="javascript:void(0)" class="small font-weight-bold text-primary" data-toggle="modal" data-target="#modalPilihPromo">Pilih Promo</a>
                    </div>
                    <div class="input-group">
                        <input type="text" id="kode_voucher" class="form-control" placeholder="Masukkan kode">
                        <div class="input-group-append">
                            <button class="btn btn-warning text-white font-weight-bold" type="button" id="btnKlaimVoucher">Klaim</button>
                        </div>
                    </div>
                </div>

                <form id="formCheckout" action="<?= base_url('user/proses_checkout'); ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="total_bayar" id="input_total_akhir" value="<?= $total; ?>">
                    <input type="hidden" name="diskon_nominal" id="input_diskon" value="0">
                    <input type="hidden" name="kode_promo" id="input_kode_promo" value="">
                    <input type="hidden" name="nominal_tunai" id="input_nominal_tunai" value="0">

                    <label class="small font-weight-bold text-muted mb-2 text-uppercase">Metode Pembayaran</label>
                    
                    <input type="radio" id="pay_tunai" name="metode_pembayaran" value="Tunai" class="payment-option" checked>
                    <label class="payment-label" for="pay_tunai">
                        <i class="fas fa-cash-register text-success mr-3"></i> 
                        <div class="flex-grow-1">
                            <span class="font-weight-bold d-block">Cash</span>
                            <small class="text-muted">Bayar tunai di outlet</small>
                        </div>
                    </label>

                    <input type="radio" id="pay_qris" name="metode_pembayaran" value="QRIS" class="payment-option">
                    <label class="payment-label" for="pay_qris">
                        <i class="fas fa-qrcode text-primary mr-3 fa-lg"></i> 
                        <div class="flex-grow-1">
                            <span class="font-weight-bold d-block">QRIS / E-Wallet</span>
                            <small class="text-muted">DANA, OVO, ShopeePay</small>
                        </div>
                    </label>

                    <input type="radio" id="pay_trf" name="metode_pembayaran" value="Transfer" class="payment-option">
                    <label class="payment-label" for="pay_trf">
                        <i class="fas fa-university text-info mr-3"></i> 
                        <div class="flex-grow-1">
                            <span class="font-weight-bold d-block">Transfer Bank</span>
                            <small class="text-muted">Transfer Manual BCA</small>
                        </div>
                    </label>

                    <button type="button" id="btnKonfirmasi" class="btn-cokelat mt-3 shadow">KONFIRMASI PESANAN</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPilihPromo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header border-0">
                <h5 class="modal-title font-weight-bold text-cokelat">Promo Tersedia</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <?php if (!empty($daftar_promo)) : ?>
                    <?php foreach ($daftar_promo as $p) : ?>
                        <div class="promo-item p-3 mb-3" onclick="pilihKode('<?= $p['kode_promo']; ?>')">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="font-weight-bold mb-1 text-dark"><?= $p['judul_promo']; ?></h6>
                                    <p class="small text-success mb-0 font-weight-bold">Potongan <?= $p['diskon']; ?></p>
                                    <small class="text-muted">Kode: <b><?= $p['kode_promo']; ?></b></small>
                                </div>
                                <span class="badge badge-warning text-white p-2">Pakai</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKasir" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-body text-center p-4">
                <i class="fas fa-cash-register text-success fa-3x mb-3"></i>
                <h4 class="font-weight-bold">Bayar di Kasir</h4>
                <div class="bg-light p-3 rounded mb-3">
                    <p class="mb-1 small text-muted">Total Tagihan:</p>
                    <h3 class="text-cokelat font-weight-bold" id="pop_total_kasir">Rp 0</h3>
                </div>
                <div class="form-group text-left">
                    <label class="small font-weight-bold text-muted">Uang Pembeli (Rp)</label>
                    <input type="number" id="input_uang_pembeli" class="form-control form-control-lg" placeholder="0" style="border-radius: 10px;">
                </div>
                <div class="d-flex justify-content-between h5 mb-4">
                    <span class="text-muted small">Kembalian:</span>
                    <span class="text-danger font-weight-bold" id="pop_kembalian">Rp 0</span>
                </div>
                
                <button type="button" onclick="submitFinal()" class="btn-cokelat mb-3">SELESAIKAN PESANAN</button>
                <a href="javascript:void(0)" class="d-block text-muted small font-weight-bold mt-2" data-dismiss="modal" style="text-decoration: none;">GANTI METODE</a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalQRIS" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-body text-center p-4">
                <h5 class="font-weight-bold mb-0">Pembayaran QRIS</h5>
                <p class="small text-muted mb-3">DANA, OVO, ShopeePay, GoPay</p>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=PEMBAYARAN_ROTI" class="img-fluid mb-2 p-2 border shadow-sm" style="border-radius: 10px; width: 180px;">
                <h4 class="text-cokelat font-weight-bold mb-3" id="pop_total_qris">Rp 0</h4>
                
                <div class="form-group text-left">
                    <label class="small font-weight-bold text-muted">Upload Bukti Pembayaran:</label>
                    <div class="upload-box text-center p-3" onclick="document.getElementById('file_qris').click()">
                        <i class="fas fa-cloud-upload-alt text-muted fa-2x mb-2"></i>
                        <p class="small text-muted mb-0" id="file_name_qris">Klik untuk upload foto struk</p>
                        <input type="file" name="bukti_pembayaran" id="file_qris" accept="image/*" form="formCheckout" style="display:none;" onchange="updateFileName(this, 'file_name_qris')">
                    </div>
                </div>

                <button type="button" onclick="validateAndSubmit('file_qris')" class="btn-cokelat mb-3 mt-2">SUDAH BAYAR</button>
                <a href="javascript:void(0)" class="d-block text-muted small font-weight-bold" data-dismiss="modal" style="text-decoration: none;">GANTI METODE</a>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTransfer" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-body text-center p-4">
                <i class="fas fa-university text-info fa-3x mb-3"></i>
                <h5 class="font-weight-bold">Transfer Bank BCA</h5>
                <div class="bg-light p-3 rounded mb-3 text-left">
                    <p class="mb-0 small text-muted">Nomor Rekening: <b>882-091-111</b></p>
                    <p class="mb-0 small text-muted">Atas Nama: <b>BakeryMarketing</b></p>
                </div>
                <h4 class="text-cokelat font-weight-bold mb-3" id="pop_total_trf">Rp 0</h4>

                <div class="form-group text-left">
                    <label class="small font-weight-bold text-muted">Upload Bukti Transfer:</label>
                    <div class="upload-box text-center p-3" onclick="document.getElementById('file_trf').click()">
                        <i class="fas fa-cloud-upload-alt text-muted fa-2x mb-2"></i>
                        <p class="small text-muted mb-0" id="file_name_trf">Klik untuk upload foto bukti</p>
                        <input type="file" name="bukti_pembayaran_trf" id="file_trf" accept="image/*" form="formCheckout" style="display:none;" onchange="updateFileName(this, 'file_name_trf')">
                    </div>
                </div>
                
                <button type="button" onclick="validateAndSubmit('file_trf')" class="btn-cokelat mb-3 mt-2">KONFIRMASI TRANSFER</button>
                <a href="javascript:void(0)" class="d-block text-muted small font-weight-bold" data-dismiss="modal" style="text-decoration: none;">GANTI METODE</a>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const formatter = new Intl.NumberFormat('id-ID');

    // Tampilkan Nama File saat dipilih
    function updateFileName(input, targetId) {
        if (input.files && input.files[0]) {
            document.getElementById(targetId).innerText = "File: " + input.files[0].name;
            document.getElementById(targetId).style.color = "green";
            document.getElementById(targetId).style.fontWeight = "bold";
        }
    }

    // HITUNG KEMBALIAN OTOMATIS
    document.getElementById('input_uang_pembeli').addEventListener('input', function() {
        let total = parseInt(document.getElementById('input_total_akhir').value);
        let bayar = parseInt(this.value) || 0;
        let sisa = Math.max(0, bayar - total);
        document.getElementById('pop_kembalian').innerText = 'Rp ' + formatter.format(sisa);
    });

    // LOGIKA TOMBOL KONFIRMASI (Membuka Modal)
    document.getElementById('btnKonfirmasi').onclick = function() {
        let totalAwal = <?= (int)$total; ?>;
        if (totalAwal <= 0) { alert('Keranjang kosong!'); return; }

        let totalAkhir = document.getElementById('input_total_akhir').value;
        let metode = document.querySelector('input[name="metode_pembayaran"]:checked').value;

        if (metode === "Tunai") {
            document.getElementById('pop_total_kasir').innerText = 'Rp ' + formatter.format(totalAkhir);
            $('#modalKasir').modal('show');
        } else if (metode === "QRIS") {
            document.getElementById('pop_total_qris').innerText = 'Rp ' + formatter.format(totalAkhir);
            $('#modalQRIS').modal('show');
        } else if (metode === "Transfer") {
            document.getElementById('pop_total_trf').innerText = 'Rp ' + formatter.format(totalAkhir);
            $('#modalTransfer').modal('show');
        }
    };

    // Validasi Upload sebelum Submit
    function validateAndSubmit(fileId) {
        let fileInput = document.getElementById(fileId);
        if (fileInput.files.length === 0) {
            alert("Harap upload foto bukti pembayaran terlebih dahulu!");
        } else {
            submitFinal();
        }
    }

    function submitFinal() {
        document.getElementById('input_nominal_tunai').value = document.getElementById('input_uang_pembeli').value;
        document.getElementById('formCheckout').submit();
    }

    // FUNGSI PROMO
    function pilihKode(kode) {
        document.getElementById('kode_voucher').value = kode;
        $('#modalPilihPromo').modal('hide');
        prosesKlaim(); 
    }

    function prosesKlaim() {
        let totalAwal = <?= (int)$total; ?>;
        const promoData = <?= json_encode($daftar_promo ?? []); ?>;
        const kode = document.getElementById('kode_voucher').value.trim().toUpperCase();
        const promo = promoData.find(p => p.kode_promo.toUpperCase() === kode);
        
        if (promo) {
            let diskonRaw = promo.diskon.toString();
            let nominal = (diskonRaw.includes('%') || parseInt(diskonRaw) <= 100) 
                          ? (totalAwal * parseInt(diskonRaw) / 100) 
                          : parseInt(diskonRaw.replace(/[^0-9]/g, ''));

            let akhir = Math.max(0, totalAwal - nominal);
            document.getElementById('row_diskon').style.display = 'flex';
            document.getElementById('text_diskon').innerText = '-Rp ' + formatter.format(nominal);
            document.getElementById('grand_total').innerText = 'Rp ' + formatter.format(akhir);
            document.getElementById('input_total_akhir').value = akhir;
            document.getElementById('input_diskon').value = nominal;
            document.getElementById('input_kode_promo').value = kode;
        } else {
            alert("Kode promo tidak valid");
        }
    }

    document.getElementById('btnKlaimVoucher').onclick = prosesKlaim;
</script>