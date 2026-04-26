<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Keluar
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<section class="section">
    <?php if ($validation->hasError('id_aset') or $validation->hasError('jumlah_keluar')) : ?>
        <div class="alert alert-light-danger color-danger"><i class="bi bi-exclamation-circle"></i> <?= $validation->listErrors() ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-light-success color-success"><i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <a href="<?= base_url('keluar/addkeluar'); ?>" type="button" class="btn btn-primary rounded-pill col">
                <i class="bi bi-plus-lg"></i> Tambah Data Keluar
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="table1">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Waktu</th>
                            <th>Aset</th>
                            <th>Kategori</th>
                            <th>Jumlah Awal</th>
                            <th>Keterangan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php
                        function Rupiah($angka)
                        {
                            return "Rp " . number_format($angka, 2, ',', '.');
                        }
                        foreach ($dataKeluar as $value) :
                        ?>
                            <tr>
                                <td><?= $value['date_keluar']; ?></td>
                                <td><?= $value['nama_aset']; ?></td>
                                <td><?= $value['nama_kategori']; ?></td>
                                <td><?= $value['jumlah_keluar']; ?> <?= $value['satuan']; ?>
                                    <?php if ($value['jumlah_kembali'] > 0): ?>
                                        <br><small class="text-success">(Sisa: <?= $value['jumlah_keluar'] - $value['jumlah_kembali']; ?>)</small>
                                    <?php endif; ?>
                                </td>
                                <!-- BATAS BACK -->
                                <td><?= $value['ket_keluar']; ?></td>
                                <td>
                                    <?php if ($value['nama_kategori'] == 'Alat') : ?>
                                        <?php if ($value['jumlah_kembali'] < $value['jumlah_keluar']) : ?>
                                            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalKembali<?= $value['id'] ?>">
                                                Kembalikan
                                            </button>
                                        <?php else : ?>
                                            <button class="btn btn-secondary btn-sm" disabled>Sudah dikembalikan</button>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteKeluar<?= $value['id'] ?>">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php foreach ($dataKeluar as $value) : ?>
                            <?php if ($value['nama_kategori'] == 'Alat') : ?>
                                <div class="modal fade" id="modalKembali<?= $value['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="<?= base_url('keluar/kembalikan/' . $value['id']); ?>" method="post">
                                                <?= csrf_field(); ?>
                                                <div class="modal-header bg-success text-white">
                                                    <h5 class="modal-title">Kembalikan Alat</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong><?= $value['nama_aset']; ?></strong> - Kategori: <?= $value['nama_kategori']; ?></p>
                                                    <p>Jumlah keluar: <?= $value['jumlah_keluar']; ?> <?= $value['satuan']; ?></p>
                                                    <p>Jumlah sudah kembali: <?= $value['jumlah_kembali']; ?> <?= $value['satuan']; ?></p>
                                                    <div class="form-group">
                                                        <label for="jumlah_kembali">Jumlah yang dikembalikan:</label>
                                                        <input type="number" name="jumlah_kembali" class="form-control" min="1" max="<?= $value['jumlah_keluar'] - $value['jumlah_kembali']; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-success">Kembalikan</button>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?= $this->include('track/trackKeluar/modalDelete'); ?>
<?= $this->endSection(); ?>