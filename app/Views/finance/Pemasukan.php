<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Pemasukan
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>

<section class="section">
    <!-- Card Tombol Aksi -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="mb-4">
                <h4 class="fw-bold">Pemasukan</h4>
                <p class="text-dark mb-3">Kelola data pemasukan hasil pertanian.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= base_url('penjualan'); ?>" class="btn btn-primary rounded-pill">
                        <i class="bi bi-cash-coin me-1"></i> Jual Panen
                    </a>
                    <button type="button" class="btn btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#excelExport">
                        <i class="bi bi-file-earmark-excel-fill me-1"></i> Export
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Tabel Data Rekap -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0 text-center" id="table1">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Berita Acara</th>
                            <th>Total Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($rekapPemasukan)): ?>
                            <?php $no = 1;
                            foreach ($rekapPemasukan as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($row['kategori']) ?></td>
                                    <td><?= rupiah($row['total_nominal']) ?></td>
                                    <td>
                                        <a href="<?= base_url('pemasukan/detail/' . urlencode($row['kategori'])) ?>"
                                            class="btn btn-sm btn-primary rounded">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada data pemasukan</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot class="fw-bold">
                        <tr>
                            <td colspan="2" class="text-end">Total Keseluruhan:</td>
                            <td><?= rupiah($totalPemasukan ?? 0) ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>