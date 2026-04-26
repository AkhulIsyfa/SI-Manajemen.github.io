<?php foreach ($dataAbsensi as $value) : ?>
    <div class="modal fade text-left" id="deletePresensi<?= $value['id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title white">Hapus Data Presensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= base_url('rekapabsensi/delete/' . $value['id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-body text-center">
                        <h5 class="mt-2 mb-3">Apakah anda yakin ingin menghapus data presensi ini?</h5>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>