<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800 font-weight-bold" style="margin-top: -10px;">
        <i class="fas fa-shopping-basket mr-2 text-coklat"></i><?= $title; ?>
    </h1>

    <?= $this->session->flashdata('message'); ?>

    <div class="card shadow border-0" style="border-radius: 20px; overflow: hidden;">
        <div class="card-header py-3" style="background-color: #4B2C20;">
            <h6 class="m-0 font-weight-bold text-white"><i class="fas fa-list-alt mr-2"></i> List Orderan Masuk (Online)</h6>
        </div>
        <div class="card-body p-0 bg-white">
            <div class="table-responsive">
                <table class="table table-hover mb-0" width="100%" cellspacing="0">
                    <thead>
                        <tr class="text-uppercase small font-weight-bold text-muted bg-light">
                            <th class="text-center py-3" width="5%">No</th>
                            <th width="15%">Tanggal & Waktu</th>
                            <th width="25%">Nama Pelanggan</th>
                            <th width="15%">Total Bayar</th>
                            <th class="text-center" width="12%">Metode</th>
                            <th class="text-center" width="15%">Bukti Bayar</th>
                            <th class="text-center" width="10%">Status</th>
                            <th class="text-center" width="12%">Aksi</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transaksi_online)) : ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">Belum ada pesanan masuk nih bebb.</td>
                            </tr>
                        <?php else : ?>
                            <?php $i = 1; foreach ($transaksi_online as $to) : ?>
                                <tr style="border-bottom: 1px solid #eee;">
                                    <td class="text-center align-middle font-weight-bold text-secondary"><?= $i++; ?></td>
                                    <td class="align-middle">
                                        <span class="d-block font-weight-bold text-dark"><?= date('d M Y', strtotime($to['tanggal_bayar'])); ?></span>
                                        <small class="text-muted"><i class="far fa-clock mr-1"></i><?= date('H:i', strtotime($to['tanggal_bayar'])); ?> WIB</small>
                                    </td>
                                    <td class="align-middle text-dark font-weight-bold">
                                        <span class="text-capitalize"><?= $to['name']; ?></span>
                                    </td>
                                    <td class="align-middle font-weight-bold text-success">
                                        Rp<?= number_format($to['total_bayar'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-light border text-primary text-uppercase p-2 shadow-sm" style="font-size: 10px; border-radius: 8px;">
                                            <i class="fas fa-wallet mr-1"></i><?= $to['metode_pembayaran']; ?>
                                        </span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?php if(strtolower($to['metode_pembayaran']) == 'tunai') : ?>
                                            <small class="text-muted font-italic">- Tunai -</small>
                                        <?php else: ?>
                                            <?php if(!empty($to['bukti_bayar'])) : ?>
                                                <button type="button" class="btn btn-sm btn-warning font-weight-bold shadow-sm cek-bukti" 
                                                        data-img="<?= $to['bukti_bayar']; ?>"
                                                        style="border-radius: 10px; font-size: 11px; color: #4B2C20;">
                                                    <i class="fas fa-image mr-1"></i> LIHAT BUKTI
                                                </button>
                                            <?php else: ?>
                                                <span class="badge badge-danger-soft text-danger p-2 shadow-sm" style="font-size: 10px; border-radius: 8px;">
                                                    <i class="fas fa-exclamation-circle mr-1"></i> BELUM UPLOAD
                                                </span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-<?= ($to['status'] == 'Pending') ? 'warning' : 'success'; ?> py-2 px-3 text-white shadow-sm" style="border-radius: 50px; font-size: 10px;">
                                            <i class="fas fa-<?= ($to['status'] == 'Pending') ? 'hourglass-half' : 'check-circle'; ?> mr-1"></i> <?= strtoupper($to['status']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="d-flex justify-content-center" style="gap: 5px;">
                                            <button type="button" class="btn btn-info btn-sm btn-action shadow-sm" onclick="lihatDetail('<?= $to['id_transaksi']; ?>')" title="Detail Pesanan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <a href="<?= base_url('admin/update_status_pesanan/' . $to['id_transaksi'] . '/Selesai'); ?>" class="btn btn-success btn-sm btn-action shadow-sm btn-selesai" title="Selesaikan Pesanan">
                                                <i class="fas fa-check"></i>
                                            </a>
                                            <a href="<?= base_url('admin/cetak_struk/' . $to['id_transaksi']); ?>" target="_blank" class="btn btn-outline-dark btn-sm btn-action shadow-sm" title="Cetak Struk">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBukti" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
            <div class="modal-header" style="background-color: #4B2C20; color: white;">
                <h5 class="modal-title font-weight-bold">Bukti Pembayaran</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center bg-light">
                <img src="" id="imgBukti" class="img-fluid rounded shadow-sm border" style="max-height: 500px; display: block; margin: 0 auto;">
                <div id="error-msg" class="alert alert-danger mt-2" style="display:none;"></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius: 20px; border: none; overflow: hidden;">
            <div class="modal-header bg-info text-white border-0">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-shopping-cart mr-2"></i>Rincian Pesanan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr class="small font-weight-bold text-muted">
                            <th class="pl-4">Nama Roti</th>
                            <th class="text-center">Qty</th>
                            <th class="text-right pr-4">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="isiDetail"></tbody>
                </table>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" style="border-radius: 10px;">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $(document).on('click', '.cek-bukti', function() {
        const fileName = $(this).attr('data-img'); 
        const timestamp = new Date().getTime();
        const fullPath = "<?= base_url('assets/img/bukti_bayar/'); ?>" + fileName + "?t=" + timestamp;

        $('#imgBukti').attr('src', ''); 
        $('#error-msg').hide();
        $('#imgBukti').show();

        $('#imgBukti').attr('src', fullPath);

        $('#imgBukti').on('error', function() {
            $(this).hide();
            $('#error-msg').html('<i class="fas fa-search mr-2"></i>File <b>' + fileName + '</b> tidak ditemukan di folder <br><small>assets/img/bukti_bayar/</small>').show();
        });

        $('#modalBukti').modal('show');
    });
});

function lihatDetail(id) {
    $('#isiDetail').html('<tr><td colspan="3" class="text-center py-4"><i class="fas fa-spinner fa-spin mr-2"></i>Mengambil data roti...</td></tr>');
    $('#modalDetail').modal('show');

    $.ajax({
        url: "<?= base_url('admin/detail_pesanan/'); ?>" + id,
        type: "GET",
        dataType: "JSON",
        success: function(data) {
            var html = '';
            if(data && data.length > 0) {
                $.each(data, function(i, item) {
                    html += '<tr>' +
                        '<td class="pl-4 py-3 font-weight-bold text-dark">' + item.nama_roti + '</td>' +
                        '<td class="text-center py-3"><span class="badge badge-pill badge-light border px-3">' + item.jumlah + 'x</span></td>' +
                        '<td class="text-right pr-4 py-3 font-weight-bold text-success">Rp' + new Intl.NumberFormat('id-ID').format(item.subtotal) + '</td>' +
                        '</tr>';
                });
            } else {
                html = '<tr><td colspan="3" class="text-center py-4 text-muted">Detail tidak ditemukan.</td></tr>';
            }
            $('#isiDetail').html(html);
        }
    });
}
</script>

<style>
    .bg-coklat-muda { background-color: #A1887F !important; }
    .text-coklat { color: #4B2C20 !important; }
    .badge-danger-soft { background-color: #ffebee; color: #c62828; border: 1px solid #ffcdd2; }
    .btn-action { border-radius: 10px; padding: 6px 12px; transition: all 0.2s; }
    .btn-action:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
</style>