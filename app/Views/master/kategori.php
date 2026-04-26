<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Kategori
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<section class="section">
    <?php if ($validation->hasError('nama_kategori')) { ?>
        <div class="alert alert-light-danger color-danger"><i class="bi bi-exclamation-circle"></i> <?= $validation->listErrors() ?></div>
    <?php } ?>
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-light-success color-success"><i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?></div>
    <?php endif; ?>
    <div class="row">
        <div class="col-12 col-lg-9">
            <div class="card">
                <div class="card-header">
                    <button type="button" class="btn btn-primary " data-bs-toggle="modal" data-bs-target="#addKategori">
                        <i class="bi bi-plus-lg"></i> Tambah Kategori
                    </button>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="table1">
                            <thead class="table-primary" style="text-align: center;">
                                <tr>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody style="text-align: center;">
                                <?php foreach ($dataKategori as $value) : ?>
                                    <tr>
                                        <td><?= $value['nama_kategori'] ?></td>
                                        <td><?= $value['status'] ?></td>
                                        <td>
                                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#updateKategori<?= $value['id'] ?>" data-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Edit"><i class="bi bi-pen"></i></button>
                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteKategori<?= $value['id'] ?>"><i class="bi bi-trash" data-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Hapus"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <a href="<?= base_url('/aset'); ?>" target="_self" class="btn btn-primary">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-3">
            <div class="card">
                <div class="card-header">
                    <h4>Status Count</h4>
                </div>
                <div class="card-content pb-4">
                    <div class="recent-message d-flex px-4 py-3">
                        <div class="avatar avatar-lg">
                            <img src="<?= base_url('assets/images/icon/checked.png') ?>">
                        </div>
                        <div class="name ms-4">
                            <h5 class="mb-1">Active</h5>
                            <h6 class="text-muted mb-0"><?= $getActive ?></h6>
                        </div>
                    </div>
                    <div class="recent-message d-flex px-4 py-3 mt-3">
                        <div class="avatar avatar-lg">
                            <img src="<?= base_url('assets/images/icon/cancel.png') ?>">
                        </div>
                        <div class="name ms-4">
                            <h5 class="mb-1">Inactive</h5>
                            <h6 class="text-muted mb-0"><?= $getInactive ?></h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->include('master/modalKategori/modalAdd'); ?>
<?= $this->include('master/modalKategori/modalUpdate'); ?>
<?= $this->include('master/modalKategori/modalDelete'); ?>
<?= $this->endSection(); ?>