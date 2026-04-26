<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Kebun Komoditas
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('pesan') ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addKebunKomoditas">Tambah Kebun Komoditas</button>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kebun</th>
                        <th>Komoditas</th>
                        <th>Luas</th>
                        <th>Tanggal Tanam</th>
                        <th>Estimasi Panen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataKebunKomoditas as $item): ?>
                        <tr>
                            <td><?= $item['lokasi'] ?> - <?= $item['jenis_tanaman'] ?></td>
                            <td><?= $item['nama_komoditas'] ?></td>
                            <td><?= $item['luas'] ?></td>
                            <td><?= $item['tanggal_tanam'] ?></td>
                            <td><?= $item['estimasi_panen'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal Add -->
<div class="modal fade" id="addKebunKomoditas" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('kebun-komoditas/simpan') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kebun Komoditas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kebun</label>
                        <select name="id_kebun" class="form-control" required>
                            <option value="">-- Pilih Kebun --</option>
                            <?php foreach ($dataKebun as $kebun): ?>
                                <option value="<?= $kebun['id'] ?>"><?= $kebun['lokasi'] ?> - <?= $kebun['jenis_tanaman'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Komoditas</label>
                        <select name="id_komoditas" class="form-control" required>
                            <option value="">-- Pilih Komoditas --</option>
                            <?php foreach ($dataKomoditas as $kom): ?>
                                <option value="<?= $kom['id'] ?>"><?= $kom['nama_komoditas'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Luas</label>
                        <input type="number" name="luas" class="form-control" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Tanam</label>
                        <input type="date" name="tanggal_tanam" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Estimasi Panen</label>
                        <input type="date" name="estimasi_panen" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection(); ?>