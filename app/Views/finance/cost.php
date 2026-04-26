<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Pengeluaran
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>

<section class="section">
    <!-- Card Tombol Aksi -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="mb-4">
                <h4 class="fw-bold">
                    Pengeluaran
                </h4>
                <p class="text-bold mb-3">
                    Kelola seluruh data biaya dan pembelian kebutuhan pertanian.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <button type="button" class="btn btn-primary btn-sm rounded-pill btn-lg " data-bs-toggle="modal" data-bs-target="#printCost">
                        <i class="bi bi-printer me-1"></i> Cetak Data
                    </button>
                    <button type="button" class="btn btn-success btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#excelExport">
                        <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Tabel Data -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0" id="table1">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Waktu</th>
                            <th>Berita Acara</th>
                            <th>Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php
                        function Rupiah($angka)
                        {
                            return "Rp " . number_format($angka, 2, ',', '.');
                        }

                        $total = 0;
                        foreach ($dataCost as $value) :
                            $total += $value['nominal_cost'];
                        ?>
                            <div class="modal fade" id="deleteCost<?= $value['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="<?= base_url('cost/delete/' . $value['id']) ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Hapus Data</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                Apakah kamu yakin ingin menghapus data ini?
                                                <br><strong><?= esc($value['berita_acara']) ?> - <?= Rupiah($value['nominal_cost']) ?></strong>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <tr>
                                <td><?= esc($value['cost_time']) ?></td>
                                <td><?= esc($value['berita_acara']) ?></td>
                                <td><?= Rupiah($value['nominal_cost']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-danger rounded" data-bs-toggle="modal" data-bs-target="#deleteCost<?= $value['id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                    <!-- Footer Total -->
                    <tfoot class="fw-bold">
                        <tr>
                            <td colspan="2" class="text-end">Total Pengeluaran:</td>
                            <td><?= Rupiah($total) ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>

<?= $this->include('finance/costFolder/modalPrint'); ?>
<?= $this->include('finance/costFolder/excelExport'); ?>

<?= $this->endSection(); ?>