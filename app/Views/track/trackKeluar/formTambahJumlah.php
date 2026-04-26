<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>Tambah Jumlah<?= $this->endSection(); ?>
<?= $this->section('titlePage'); ?>Tambah Jumlah Keluar<?= $this->endSection(); ?>
<?= $this->section('content'); ?>

<section class="section">
    <div class="card">
        <div class="card-header">
            Tambahkan jumlah keluar untuk: <strong><?= $aset['nama_aset']; ?></strong>
        </div>
        <div class="card-body">
            <form action="<?= base_url('keluar/prosesTambahJumlah/' . $keluar['id']); ?>" method="POST">
                <?= csrf_field(); ?>
                <div class="form-group">
                    <label>Stok tersedia: <?= $aset['jumlah']; ?> <?= $kategori['satuan']; ?></label>
                </div>
                <div class="form-group">
                    <label>Jumlah Tambahan</label>
                    <input type="number" name="jumlah_tambah" min="1" max="<?= $aset['jumlah']; ?>" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Tambah</button>
                <a href="<?= base_url('keluar'); ?>" class="btn btn-secondary mt-3">Batal</a>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>