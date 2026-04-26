<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>Form Kembalikan<?= $this->endSection(); ?>
<?= $this->section('content'); ?>

<section class="section">
    <div class="card">
        <div class="card-header">
            Form Pengembalian Aset
        </div>
        <div class="card-body">
            <form action="<?= base_url('keluar/kembalikan/' . $keluar['id']); ?>" method="POST">
                <?= csrf_field(); ?>
                <div class="mb-3">
                    <label><strong><?= $aset['nama_aset']; ?></strong></label><br>
                    Kategori: <?= $keluar['nama_kategori'] ?? 'Alat'; ?><br>
                    Stok Tersedia: <?= $aset['jumlah']; ?> <?= $aset['satuan'] ?? ''; ?><br>
                    Sudah dikembalikan: <?= $keluar['jumlah_kembali']; ?><br>
                    Masih bisa dikembalikan: <?= $keluar['jumlah_keluar'] - $keluar['jumlah_kembali']; ?>
                </div>
                <div class="mb-3">
                    <label>Jumlah yang dikembalikan</label>
                    <input type="number" name="jumlah_kembali" class="form-control" min="1" max="<?= $keluar['jumlah_keluar'] - $keluar['jumlah_kembali']; ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Kembalikan</button>
                <a href="<?= base_url('keluar'); ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>