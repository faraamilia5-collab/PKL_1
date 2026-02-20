<style>
    :root {
        --primary-brown: #7B3F00;
        --secondary-tan: #D4A373;
        --light-bg: #f8f9fa;
        --white: #ffffff;
    }

    body { background-color: var(--light-bg); font-family: 'Segoe UI', Roboto, sans-serif; }

    /* Katalog Styling */
    .card-roti {
        border-radius: 20px;
        transition: all 0.3s ease;
        border: none;
        background: var(--white);
    }
    .card-roti:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    .img-container {
        border-radius: 20px 20px 0 0;
        height: 160px;
        overflow: hidden;
    }
    .btn-tambah-custom {
        background: linear-gradient(135deg, var(--secondary-tan), #A67C52);
        color: #583101;
        border: none;
        border-radius: 12px;
        font-weight: bold;
        transition: 0.3s;
    }
    .btn-tambah-custom:hover {
        background: var(--primary-brown);
        color: white;
    }

    /* Keranjang Styling */
    .keranjang-sticky {
        position: sticky;
        top: 20px;
        border-radius: 25px;
        border: none;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05) !important;
    }
    .item-list {
        max-height: 300px;
        overflow-y: auto;
        scrollbar-width: thin;
    }
    .promo-section {
        background: #fff9f2;
        border-radius: 15px;
        padding: 15px;
        border: 1px dashed var(--secondary-tan);
    }
    
    /* Modal Styling */
    #modalCustom {
        backdrop-filter: blur(5px);
    }
    .promo-card {
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 12px;
        margin-bottom: 10px;
        background: white;
        transition: 0.2s;
    }
    .promo-card:hover { border-color: var(--secondary-tan); }
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="font-weight-bold text-dark">Katalog Roti 🥐</h2>
                <span class="badge badge-white shadow-sm py-2 px-3" style="border-radius: 10px;">
                    <i class="fas fa-clock text-warning"></i> <?= date('d M Y'); ?>
                </span>
            </div>

            <div class="row">
                <?php foreach ($roti as $r) : ?>
                <div class="col-md-4 mb-4">
                    <div class="card card-roti shadow-sm h-100">
                        <?php 
                            $nama_roti = trim($r['nama_roti']);
                            $gambar = base_url('assets/img/roti/') . $nama_roti . '.jpg';
                            $harga_fix = $r['harga'] < 1000 ? $r['harga'] * 1000 : $r['harga'];
                        ?>
                        <div class="img-container">
                            <img src="<?= $gambar; ?>" class="w-100 h-100" style="object-fit: cover;"
                                 onerror="this.onerror=null; this.src='<?= base_url('assets/img/roti/') . $nama_roti . '.png'; ?>'; this.alt='https://cdn-icons-png.flaticon.com/512/3014/3014535.png';">
                        </div>
                        <div class="card-body d-flex flex-column text-center">
                            <h6 class="font-weight-bold text-dark mb-1"><?= $r['nama_roti']; ?></h6>
                            <p class="text-success font-weight-bold mb-3">Rp <?= number_format($harga_fix, 0, ',', '.'); ?></p>
                            <button type="button" class="btn btn-tambah-custom btn-sm btn-block mt-auto py-2" 
                                    onclick="gasTambah('<?= $r['nama_roti']; ?>', <?= $harga_fix; ?>)">
                                <i class="fas fa-plus-circle mr-1"></i> Tambah
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card keranjang-sticky shadow-sm">
                <div class="card-body p-4">
                    <h5 class="font-weight-bold mb-4" style="color: var(--primary-brown);">
                        <i class="fas fa-shopping-basket mr-2"></i>Pesanan Saya
                    </h5>
                    
                    <div id="box-list" class="item-list mb-3">
                        <div class="text-center py-4">
                            <img src="https://cdn-icons-png.flaticon.com/512/11329/11329073.png" width="50" style="opacity: 0.3;">
                            <p class="text-muted small mt-2">Belum ada item terpilih</p>
                        </div>
                    </div>

                    <div class="promo-section mb-4">
                        <label class="small font-weight-bold text-muted">KODE PROMO</label>
                        <div class="input-group input-group-sm mb-2">
                            <input type="text" id="input-promo" class="form-control border-0" placeholder="Masukkan kode..." style="border-radius: 8px 0 0 8px;">
                            <div class="input-group-append">
                                <button class="btn btn-dark px-3" type="button" onclick="gasCekPromo()" style="border-radius: 0 8px 8px 0;">Cek</button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span onclick="bukaModal()" class="text-primary small font-weight-bold" style="cursor: pointer; text-decoration: underline;">
                                <i class="fas fa-ticket-alt mr-1"></i> Lihat Promo
                            </span>
                            <div id="notif-promo"></div>
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-lg border mb-4" style="border-radius: 15px;">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Total Harga:</span>
                            <span id="txt-subtotal" class="font-weight-bold text-dark">Rp 0</span>
                        </div>
                        <div id="row-diskon" class="d-flex justify-content-between text-danger mb-2" style="display: none;">
                            <span class="small">Potongan Promo:</span>
                            <span id="txt-diskon" class="font-weight-bold"></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold text-dark">GRAND TOTAL:</span>
                            <h4 class="font-weight-bold text-success mb-0" id="total-angka">Rp 0</h4>
                        </div>
                    </div>

                    <button type="button" class="btn btn-block btn-lg text-white font-weight-bold shadow" 
                            id="btn-bayar" style="background-color: var(--primary-brown); border-radius: 15px; display:none;" 
                            onclick="gasBayar()">
                        BAYAR SEKARANG <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modalCustom" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.6);">
    <div style="background:#fff; width:340px; margin:10% auto; padding:25px; border-radius:25px; position:relative; box-shadow: 0 20px 50px rgba(0,0,0,0.2);">
        <span onclick="tutupModal()" style="position:absolute; right:20px; top:15px; cursor:pointer; font-size:24px; color:#aaa;">&times;</span>
        <h5 class="font-weight-bold mb-4" style="color: var(--primary-brown);">Voucher Tersedia 🎟️</h5>
        
        <div style="max-height: 350px; overflow-y: auto;">
            <?php 
                $data_promo = $this->db->get('promo_roti')->result_array(); 
                foreach($data_promo as $p): 
            ?>
            <div class="promo-card shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="font-weight-bold text-dark small"><?= $p['judul_promo']; ?></span>
                    <span class="badge badge-danger"><?= $p['diskon']; ?>% OFF</span>
                </div>
                <div class="bg-light p-2 text-center rounded border" style="border-style: dashed !important;">
                    <code class="h6 font-weight-bold text-primary mb-0"><?= $p['kode_promo']; ?></code>
                </div>
                <button class="btn btn-sm btn-link btn-block p-0 mt-2 text-muted" style="font-size: 10px;" onclick="salinPromo('<?= $p['kode_promo']; ?>')">Gunakan Kode</button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
var cart = [];
var disc = 0;
var grand = 0;

// Data promo dari database ke JS
const listPromoDB = [
    <?php 
    $promos = $this->db->get('promo_roti')->result_array();
    foreach($promos as $p) {
        echo "{ kode: '".$p['kode_promo']."', diskon: ".$p['diskon']." },";
    }
    ?>
];

function bukaModal() { document.getElementById('modalCustom').style.display = 'block'; }
function tutupModal() { document.getElementById('modalCustom').style.display = 'none'; }

function salinPromo(kode) {
    document.getElementById('input-promo').value = kode;
    tutupModal();
    gasCekPromo();
}

function gasTambah(n, h) {
    let ada = cart.find(x => x.nama === n);
    if(ada) { ada.qty++; } else { cart.push({nama: n, harga: h, qty: 1}); }
    render();
}

function gasCekPromo() {
    let k = document.getElementById('input-promo').value.toUpperCase();
    let cari = listPromoDB.find(p => p.kode === k);
    
    if(cari) {
        disc = cari.diskon;
        document.getElementById('notif-promo').innerHTML = '<span class="badge badge-success">Berhasil!</span>';
    } else {
        disc = 0;
        document.getElementById('notif-promo').innerHTML = '<span class="badge badge-danger">Kode Salah</span>';
    }
    render();
}

function render() {
    let list = document.getElementById('box-list');
    let sub = 0;
    let html = '';
    
    if(cart.length > 0) {
        cart.forEach((it, index) => {
            let t = it.harga * it.qty; sub += t;
            html += `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div style="flex: 1;">
                    <div class="font-weight-bold text-dark small">${it.nama}</div>
                    <div class="text-muted small">${it.qty} x Rp ${it.harga.toLocaleString('id-ID')}</div>
                </div>
                <div class="text-right">
                    <div class="font-weight-bold text-dark small">Rp ${t.toLocaleString('id-ID')}</div>
                    <span class="text-danger small" style="cursor:pointer; font-size:10px;" onclick="hapusItem(${index})"><i class="fas fa-trash"></i></span>
                </div>
            </div>`;
        });
        document.getElementById('btn-bayar').style.display = 'block';
    } else {
        html = '<div class="text-center py-4"><img src="https://cdn-icons-png.flaticon.com/512/11329/11329073.png" width="50" style="opacity: 0.3;"><p class="text-muted small mt-2">Belum ada item terpilih</p></div>';
        document.getElementById('btn-bayar').style.display = 'none';
    }
    
    list.innerHTML = html;
    let nominalPotongan = (sub * disc / 100);
    grand = sub - nominalPotongan;
    
    document.getElementById('txt-subtotal').innerText = 'Rp ' + sub.toLocaleString('id-ID');
    document.getElementById('total-angka').innerText = 'Rp ' + grand.toLocaleString('id-ID');

    if(disc > 0) {
        document.getElementById('row-diskon').style.display = 'flex';
        document.getElementById('txt-diskon').innerText = '- Rp ' + nominalPotongan.toLocaleString('id-ID');
    } else {
        document.getElementById('row-diskon').style.display = 'none';
    }
}

function hapusItem(index) {
    cart.splice(index, 1);
    render();
}

function gasBayar() {
    // Gunakan 'cart' karena tadi kamu sudah Ctrl+Z ke awal
    if (cart.length === 0) {
        alert("Keranjang masih kosong!");
        return;
    }

    // Pastikan variabel total harga kamu adalah 'grand'
    let uang = prompt("Total Tagihan: Rp " + grand.toLocaleString('id-ID') + "\nMasukkan Jumlah Uang:");
    
    if (uang) {
        let nominal = parseInt(uang.replace(/[^0-9]/g, ''));
        
        if (nominal >= grand) {
            fetch('<?= base_url("transaksi/simpan_transaksi"); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    items: cart,      
                    total: grand,     
                    bayar: nominal,   
                    kembalian: nominal - grand
                })
            })
            .then(response => response.json())
            .then(res => {
                if(res.status === 'success') {
                    alert("TRANSAKSI BERHASIL!\nKembalian: Rp " + (nominal - grand).toLocaleString('id-ID'));
                    window.location.href = '<?= base_url("transaksi/laporan"); ?>'; 
                } else {
                    alert("Gagal menyimpan: " + res.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert("Terjadi kesalahan koneksi ke server!");
            });
        } else {
            alert("Uang Anda kurang!");
        }
    }
}
</script>