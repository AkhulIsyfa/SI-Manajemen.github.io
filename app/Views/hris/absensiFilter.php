<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Presensi
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    Lihat Data Presensi Karyawan
                </div>
                <div class="card-body">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('success'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <!-- Form Filter -->
                    <div class="table-responsive" style="overflow-x:auto;">
                        <form method="get" action="<?= base_url('dataabsensi'); ?>" class="row g-2 mb-4">
                            <div class="col-md-3">
                                <select name="tahun" class="form-control" required>
                                    <option value="">-- Pilih Tahun --</option>
                                    <?php foreach ($tahunList as $thn): ?>
                                        <option value="<?= $thn ?>" <?= ($tahun == $thn) ? 'selected' : '' ?>><?= $thn ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="bulan" class="form-control" required>
                                    <option value="">-- Pilih Bulan --</option>
                                    <?php foreach ($bulanList as $key => $bln): ?>
                                        <option value="<?= $key ?>" <?= ($bulan == $key) ? 'selected' : '' ?>><?= $bln ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                            </div>
                        </form>

                        <!-- Hasil Tabel -->
                        <?php if (!empty($dataAbsensi)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>username</th>
                                            <th>Email</th>
                                            <th>Total Presensi</th>
                                            <th>Persentase</th>
                                            <th>Lihat | Sesuaikan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($dataAbsensi as $row): ?>
                                            <tr>
                                                <td><?= esc($row['username']); ?></td>
                                                <td><?= esc($row['email']); ?></td>
                                                <td><?= esc($row['total_presensi']); ?></td>
                                                <td><?= esc($row['persentase']); ?>%</td>
                                                <td>
                                                    <a href="<?= base_url('hris/modalAbsensi/detailAbsensi/' . $tahun . '/' . $bulan . '/' . $row['id']); ?>"
                                                        class="btn btn-sm btn-info bi-eye"></a>
                                                    <a href="<?= base_url('hris/editUserPresensi/' . $tahun . '/' . $bulan . '/' . $row['id']); ?>"
                                                        class="btn btn-sm btn-warning bi-pen"></a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                Silakan pilih tahun dan bulan untuk melihat data absensi.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
</section>
<?= $this->endSection(); ?>