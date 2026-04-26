<?= $this->extend('templates/admin'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">
    <h4 class="mb-4">Data Panen</h4>

    <div class="card">
        <div class="card-body">
            <!-- Filter Bulan dan Tahun -->
            <form method="get" class="row mb-4">
                <div class="col-auto">
                    <select name="bulan" class="form-select">
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i ?>" <?= ($i == $bulan) ? 'selected' : '' ?>>
                                <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <select name="tahun" class="form-select">
                        <?php for ($t = 2023; $t <= date('Y'); $t++): ?>
                            <option value="<?= $t ?>" <?= ($t == $tahun) ? 'selected' : '' ?>>
                                <?= $t ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                </div>
            </form>

            <!-- Tabel Data Panen -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center">
                    <thead class="table-secondary">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Panen</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($dataPanen)): ?>
                            <?php $no = 1;
                            foreach ($dataPanen as $value): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <?php if (!empty($value['time_today'])): ?>
                                            <?= date('d-m-Y', strtotime($value['time_today'])); ?>
                                        <?php else: ?>
                                            <span class="text-muted">Belum Ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($value['username']); ?></td>
                                    <td><?= esc($value['email']); ?></td>
                                    <td>
                                        <form action="<?= base_url('datapanen/detail'); ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="user_id" value="<?= esc($value['id_user']); ?>">
                                            <button type="submit" class="btn btn-info btn-sm rounded-pill">
                                                <i class="bi bi-info-circle"></i> Detail
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-muted">Tidak ada data panen untuk bulan dan tahun ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>