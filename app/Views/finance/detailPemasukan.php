<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Detail Pemasukan - <?= esc($kategori); ?>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>

<section class="section">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h4 class="fw-bold mb-3">
                Detail Pemasukan: <?= esc($kategori); ?>
            </h4>

            <?php if ($kategori === 'Penjualan Panen'): ?>
                <!-- Tabel Penjualan -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle" id="table-detail-pemasukan">
                        <thead class="table-primary">
                            <tr class="text-center">
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Komoditas</th>
                                <th>Berat Terjual (Kg)</th>
                                <th>Harga/Kg</th>
                                <th>Total Harga</th>
                                <th>Pembeli</th>
                                <th>Metode</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($detail as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= date('d-m-Y', strtotime($row['tanggal_penjualan'])) ?></td>
                                    <td><?= esc($row['nama_komoditas']) ?></td>
                                    <td class="text-end"><?= number_format($row['berat_terjual'], 2) ?></td>
                                    <td class="text-end">Rp <?= number_format($row['harga_per_kg'], 0) ?></td>
                                    <td class="text-end fw-bold text-success">Rp <?= number_format($row['total_harga'], 0) ?></td>
                                    <td><?= esc($row['pembeli']) ?></td>
                                    <td><?= ucfirst($row['metode_pembayaran']) ?></td>
                                    <td><?= esc($row['keterangan']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>
                <!-- Tabel Default -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nominal</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <?php if (!empty($detail)): ?>
                                <?php foreach ($detail as $row): ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($row['tanggal'])); ?></td>
                                        <td><?= rupiah($row['nominal']); ?></td>
                                        <td><?= esc($row['keterangan']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-muted">Tidak ada data untuk kategori ini</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>


            <a href="<?= base_url('pemasukan'); ?>" class="btn btn-secondary rounded-pill mt-3">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>