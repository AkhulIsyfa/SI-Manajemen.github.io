<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Karyawan
<?= $this->endSection(); ?>
<?= $this->section('titlePage'); ?>
Edit Data Karyawan
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<section class="section">
    <?php if ($validation->hasError('foto_karyawan') or $validation->hasError('id_kebun')) { ?>
        <div class="alert alert-light-danger color-danger">
            <i class="bi bi-exclamation-circle"></i> <?= $validation->listErrors() ?>
        </div>
    <?php } ?>
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-light-success color-success">
            <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('karyawan/edit/' . $dataKaryawan['id']); ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="card">
            <div class="card-header">
            </div>
            <div class="card-body mt-4">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="">Data Kebun</label>
                            <input type="hidden" id="idKebun"
                                value="<?= $dataKaryawan['id_kebun']; ?>"
                                name="id_kebun">
                            <div class="input-group">
                                <input type="text" class="form-control"
                                    id="dataKebun"
                                    value="<?= $dataKaryawan['lokasi']; ?> <?= $dataKaryawan['luas']; ?> <?= $dataKaryawan['satuan']; ?>"
                                    readonly>
                                <button type="button" class="btn btn-primary"
                                    data-bs-toggle="modal" data-bs-target="#modalKebun"
                                    data-toggle="tooltip" data-bs-placement="top"
                                    data-bs-original-title="Pilih Data Kebun">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="">Nama Karyawan</label>
                            <input type="text" class="form-control"
                                name="nama_karyawan"
                                value="<?= $dataKaryawan['nama_karyawan']; ?>">
                        </div>

                        <div class="form-group">
                            <label for="">Tahun Gabung</label>
                            <input type="date" class="form-control"
                                name="date_gabung"
                                value="<?= $dataKaryawan['date_gabung']; ?>">
                        </div>

                        <div class="form-group">
                            <label for="">Status</label>
                            <select name="status" class="form-control">
                                <option value="Tetap" <?= $dataKaryawan['status'] == 'Tetap' ? 'selected' : '' ?>>Tetap</option>
                                <option value="Probation" <?= $dataKaryawan['status'] == 'Probation' ? 'selected' : '' ?>>Probation</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="">Pendidikan Terakhir</label>
                            <select name="pen_terakhir" class="form-control">
                                <option value="SD" <?= $dataKaryawan['pen_terakhir'] == 'SD' ? 'selected' : '' ?>>SD</option>
                                <option value="SMP" <?= $dataKaryawan['pen_terakhir'] == 'SMP' ? 'selected' : '' ?>>SMP</option>
                                <option value="SMA" <?= $dataKaryawan['pen_terakhir'] == 'SMA' ? 'selected' : '' ?>>SMA</option>
                                <option value="Strata" <?= $dataKaryawan['pen_terakhir'] == 'Strata' ? 'selected' : '' ?>>Strata</option>
                                <option value="Lainnya" <?= $dataKaryawan['pen_terakhir'] == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="">Gaji Pokok</label>
                            <input type="number" name="gaji_pokok"
                                value="<?= $dataKaryawan['gaji_pokok'] ?>"
                                class="form-control" required>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3"><?= $dataKaryawan['alamat']; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="">Pass Foto</label>
                            <input type="file" class="form-control" name="foto_karyawan">
                        </div>

                        <?php if (!empty($dataKaryawan['foto_karyawan'])): ?>
                            <div class="form-group mt-3">
                                <div style="width: 100px; height:100px; border-radius:50%; 
                                 background:url('<?= base_url('assets/images/karyawan/' . $dataKaryawan['foto_karyawan']); ?>') 
                                 center center / cover no-repeat;">
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-footer">
                    <a href="<?= base_url('karyawan'); ?>"
                        class="btn btn-primary"
                        data-toggle="tooltip" data-bs-placement="top"
                        data-bs-original-title="Kembali">
                        Kembali
                    </a>
                    <a href="<?= base_url('karyawan/editkaryawan/' . $dataKaryawan['id']); ?>"
                        class="btn btn-primary ml-2"
                        data-toggle="tooltip" data-bs-placement="top"
                        data-bs-original-title="Reset">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</section>

<?= $this->include('hris/modalKaryawan/modalView'); ?>

<?php foreach ($dataKebun as $value) : ?>
    <script>
        function tampilData<?= $value['id'] ?>() {
            var d = '#select<?= $value['id'] ?>';
            var idKebun = $(d).data('id');
            var lokasiLuas = $(d).data('lokasi') + ' ' + $(d).data('luas') + ' ' + $(d).data('satuan');
            $('#idKebun').val(idKebun);
            $('#dataKebun').val(lokasiLuas);
        }
    </script>
<?php endforeach; ?>

<?= $this->endSection(); ?>