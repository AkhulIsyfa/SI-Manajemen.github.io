<div class="modal fade" id="modalDeleteSiklus<?= $row['id']; ?>" tabindex="-1" aria-labelledby="modalDeleteSiklusLabel<?= $row['id']; ?>" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('siklus/delete/' . $row['id']); ?>" method="post">
                <?= csrf_field(); ?>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalDeleteSiklusLabel<?= $row['id']; ?>">Hapus Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <div class="row g-3">
                        <p class="col grey">Apakah yakin ingin menghapus siklus tanam ini?</p>
                        <strong><?= esc($row['kode_kebun']); ?> - <?= esc($row['nama_komoditas']); ?></strong>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Hapus</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>