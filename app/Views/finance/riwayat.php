<?= $this->extend('templates/admin'); ?>

<?= $this->section('title'); ?>
Okazakki | Riwayat Transaksi
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>

<section class="section">
    <div class="card">
        <div class="card-header">
            <h5>Riwayat Transaksi Keuangan</h5>
            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#printRiwayat" data-toggle="tooltip" data-bs-placement="top" title="Print Riwayat">
                <i class="bi bi-printer"></i>
            </button>
            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#excelRiwayat" data-toggle="tooltip" data-bs-placement="top" title="Export Excel">
                <i class="bi bi-file-earmark-excel-fill"></i>
            </button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPenyesuaian">
                <i class="bi bi-cash-stack"></i> Sesuaikan Keuangan
            </button>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="table1">
                    <thead class="text-center">
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Kategori</th>
                            <th>Keterangan</th>
                            <th>Nominal</th>
                        </tr>
                    </thead>

                    <tbody style="text-align: center;">
                        <?php
                        function Rupiah($angka)
                        {
                            return "Rp " . number_format($angka, 2, ',', '.');
                        }

                        if (!empty($riwayat)) :
                            foreach ($riwayat as $value) :
                        ?>
                                <tr>
                                    <td><?= date('d-m-Y H:i', strtotime($value['tanggal'])); ?></td>
                                    <td>
                                        <?php if ($value['jenis'] == 'pemasukan') : ?>
                                            <span class="badge bg-success">Pemasukan</span>
                                        <?php else : ?>
                                            <span class="badge bg-danger">Pengeluaran</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($value['kategori']); ?></td>
                                    <td><?= esc($value['keterangan']); ?></td>
                                    <td><?= Rupiah($value['nominal']); ?></td>
                                </tr>
                            <?php
                            endforeach;
                        else :
                            ?>
                            <tr>
                                <td colspan="5" class="text-center">Belum ada transaksi</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Print -->
<div class="modal fade" id="printRiwayat" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Print Riwayat Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Fitur print akan segera tersedia.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Excel -->
<div class="modal fade" id="excelRiwayat" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Export ke Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Fitur export ke Excel akan segera tersedia.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>


<?= $this->include('finance/penyesuaianmodal/addmodal'); ?>

<?= $this->endSection(); ?>