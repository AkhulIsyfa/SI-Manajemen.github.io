<?php foreach ($dataPekerjaLepas as $row): ?>
    <div class="modal fade" id="modalEdit<?= $row['id']; ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-primary ">
                    <h5 class="modal-title text-white">Edit Pekerja Lepas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="<?= base_url('pekerja/update/' . $row['id']); ?>" method="post">
                    <div class="modal-body">

                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" class="form-control" name="nama" value="<?= $row['nama']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label>Kontak</label>
                            <input type="text" class="form-control" name="kontak" value="<?= $row['kontak']; ?>">
                        </div>

                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea class="form-control" name="alamat" rows="3"><?= $row['alamat']; ?></textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary text-white">Update</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
<?php endforeach; ?>