<?php foreach ($dataPengguna as $value) : ?>
    <div class="modal fade" id="modalhapus<?= $value['id'] ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('account/modalhapus/' . $value['id']); ?>" method="post">
                    <?= csrf_field(); ?>
                    <div class="modal-header bg-primary ">
                        <h5 class="modal-title text-white">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus user <strong><?= $value['username'] ?></strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>