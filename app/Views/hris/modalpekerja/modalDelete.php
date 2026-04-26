<?php foreach ($dataPekerjaLepas as $row): ?>
    <div class="modal fade" id="modalDelete<?= $row['id']; ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white">Hapus Pekerja Lepas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="<?= base_url('pekerja/delete/' . $row['id']); ?>" method="post">
                    <div class="modal-body">
                        <p>Yakin ingin menghapus <strong><?= $row['nama']; ?></strong> dari daftar pekerja lepas?</p>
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