<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Komoditas
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<section class="section">
    <?php if ($validation->hasError('nama_komoditas') or $validation->hasError('deskripsi') or $validation->hasError('id_satuan')) { ?>
        <div class="alert alert-light-danger color-danger">
            <i class="bi bi-exclamation-circle"></i> <?= $validation->listErrors() ?>
        </div>
    <?php } ?>
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-light-success color-success">
            <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <button type="button" class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#modalAddKomoditas">
                <i class="bi bi-plus-lg"></i> Tambah Data Komoditas
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table text-center" id="table1">
                    <thead class="table-primary ">
                        <tr>
                            <th>No</th>
                            <th>Nama Komoditas</th>
                            <th>Deskripsi</th>
                            <th>Tombol</th>
                        </tr>
                    </thead>
                    <tbody class="text-left">
                        <?php $no = 1; ?>
                        <?php foreach ($komoditas as $k) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($k['nama_komoditas']) ?></td>
                                <td><?= esc($k['deskripsi']) ?></td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalUpdateKomoditas<?= $k['id'] ?>" data-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Edit">
                                        <i class="bi bi-pen"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalDeleteKomoditas<?= $k['id'] ?>" data-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Hapus">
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

<?= $this->include('master/modalKomoditas/modalAdd'); ?>
<?= $this->include('master/modalKomoditas/modalUpdate'); ?>
<?= $this->include('master/modalKomoditas/modalDelete'); ?>
<?= $this->endSection(); ?>