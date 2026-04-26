<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Masuk
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<section class="section">
    <?php if ($validation->hasError('id_aset') or $validation->hasError('jumlah_masuk')) { ?>
        <div class="alert alert-light-danger color-danger"><i class="bi bi-exclamation-circle"></i> <?= $validation->listErrors() ?></div>
    <?php } ?>
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-light-success color-success"><i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?></div>
    <?php endif; ?>
    <div class="card">
        <div class="card-header">
            <a href="<?= base_url('masuk/addmasuk'); ?>" type="button" class="btn btn-primary rounded-pill"><i class="bi bi-plus-lg"></i> Tambah Data Masuk</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="table1">
                    <thead class="table-primary" style="text-align: center;">
                        <tr>
                            <th>Waktu</th>
                            <th>Aset</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                            <th>Keterangan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody style="text-align: center;">

                        <?php
                        $no = 1;
                        function Rupiah($angka)
                        {
                            $hasil = "Rp " . number_format($angka, 2, ',', '.');
                            return $hasil;
                        }
                        ?>
                        <?php foreach ($dataMasuk as $value) : ?>
                            <tr>
                                <td><?= $value['date_masuk']; ?></td>
                                <td><?= $value['nama_aset']; ?></td>
                                <td><?= $value['nama_kategori']; ?></td>
                                <td><?= $value['jumlah_masuk']; ?> <?= $value['satuan']; ?></td>
                                <td><?= Rupiah($value['harga_masuk']); ?></td>
                                <td><?= $value['ket']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editMasuk<?= $value['id'] ?>" data-toggle="tooltip" data-bs-placement="top" title="Edit">
                                        <i class="bi bi-pen"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteMasuk<?= $value['id'] ?>" data-toggle="tooltip" data-bs-placement="top" title="Hapus">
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
<?= $this->include('track/trackMasuk/modalDelete');; ?>
<?= $this->include('track/trackMasuk/modalEdit'); ?>

<?php foreach ($dataMasuk as $value) : ?>
    <div class="modal fade" id="editMasuk<?= $value['id'] ?>" tabindex="-1" aria-labelledby="editLabel<?= $value['id'] ?>" aria-hidden="true">
        <div class="modal-dialog">
            <form action="<?= base_url('masuk/update/' . $value['id']) ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id_aset" value="<?= $value['id_aset'] ?>">
                <input type="hidden" name="jumlah_lama" value="<?= $value['jumlah_masuk'] ?>">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title" id="editLabel<?= $value['id'] ?>">Edit Data Masuk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group mb-2">
                            <label>Jumlah Masuk</label>
                            <input type="number" name="jumlah_masuk" class="form-control" value="<?= $value['jumlah_masuk'] ?>" required>
                        </div>
                        <div class="form-group mb-2">
                            <label>Harga Masuk</label>
                            <input type="number" name="harga_masuk" class="form-control" value="<?= $value['harga_masuk'] ?>" required>
                        </div>
                        <div class="form-group mb-2">
                            <label>Keterangan</label>
                            <input type="text" name="ket" class="form-control" value="<?= $value['ket'] ?>" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<?= $this->endSection(); ?>