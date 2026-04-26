<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Kebun
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<section class="section">
    <?php if ($validation->hasError('luas') or $validation->hasError('tahun') or $validation->hasError('jenis_tanaman') or $validation->hasError('lokasi')) { ?>
        <div class="alert alert-light-danger color-danger"><i class="bi bi-exclamation-circle"></i> <?= $validation->listErrors() ?></div>
    <?php } ?>
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-light-success color-success"><i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <button type="button" class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#addKebun">
                <i class="bi bi-plus-lg"></i> Tambah Data Kebun
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="table1">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Desa</th>
                            <th>Alamat</th>
                            <th>Luas</th>
                            <th>Tahun Beli</th>
                            <th>Tombol</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php $no = 1; ?>
                        <?php foreach ($dataKebun as $value) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <button type="button"
                                        class="btn"
                                        onclick="openBlokModal(<?= $value['id'] ?>)">
                                        <?= $value['nama_kebun'] ?>
                                    </button>
                                </td>
                                <!-- <td><?= $value['lokasi'] ?></td> -->
                                <td>
                                    <button type="button"
                                        class="btn"
                                        onclick="openBlokModal(<?= $value['id'] ?>)">
                                        <?= $value['lokasi'] ?>
                                    </button>
                                </td>
                                <td><?= $value['luas'] ?> <?= $value['satuan'] ?></td>
                                <td><?= $value['tahun'] ?></td>
                                <td>
                                    <!-- Tombol edit -->
                                    <button type="button"
                                        class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#updateKebun<?= $value['id'] ?>">
                                        <i class="bi bi-pen"></i>
                                    </button>

                                    <!-- Tombol hapus -->
                                    <button type="button"
                                        class="btn btn-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteKebun<?= $value['id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</section>

<?= $this->include('master/modalKebun/modalAdd'); ?>
<?= $this->include('master/modalKebun/modalUpdate'); ?>
<?= $this->include('master/modalKebun/modalDelete'); ?>

<!-- Modal Blok Kebun -->
<div class="modal fade" id="modalBlok" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="table-responsive">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Data Blok Kebun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <div class="d-flex justify-content-end mb-2">
                            <button class="btn btn-success btn-sm" id="btnOpenAddBlok">
                                <i class="bi bi-plus-circle"></i> Tambah Blok
                            </button>
                        </div>
                        <input type="hidden" name="id_kebun" id="id_kebun">
                        <table class="table table-bordered" id="tabel-blok">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Kebun</th>
                                    <th>Komoditas</th>
                                    <th>Luas</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="kebun_komoditas">
                                <tr>
                                    <td colspan="6" class="text-center">Pilih kebun untuk melihat data</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <?= $this->include('master/modalBlok/modalAdd'); ?>
        <?= $this->include('master/modalBlok/modalEdit'); ?>
        <?= $this->include('master/modalBlok/modalDelete'); ?>
        <?= $this->include('master/modalSiklus/modalAdd'); ?>
        <?= $this->include('master/modalSiklus/modalEdit'); ?>
        <?= $this->include('master/modalSiklus/modalDelete'); ?>

        <script>
            const baseUrl = "<?= base_url() ?>";
        </script>

        <script src="<?= base_url('assets/js/kebun.js') ?>"></script>
        <script src="<?= base_url('assets/js/siklus.js') ?>"></script>

        <?= $this->endSection(); ?>