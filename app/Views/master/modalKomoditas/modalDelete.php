<?php foreach ($komoditas as $k): ?>
    <div class="modal fade" id="modalDeleteKomoditas<?= $k['id'] ?>" tabindex="-1" aria-labelledby="modalDeleteLabel<?= $k['id'] ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('komoditas/delete/' . $k['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white" id="modalDeleteLabel<?= $k['id'] ?>">Hapus Komoditas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus <b><?= esc($k['nama_komoditas']) ?></b>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>