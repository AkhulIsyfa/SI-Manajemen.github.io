<?php foreach ($komoditas as $k): ?>
    <div class="modal fade" id="modalUpdateKomoditas<?= $k['id'] ?>" tabindex="-1" aria-labelledby="modalUpdateLabel<?= $k['id'] ?>" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="<?= base_url('komoditas/update/' . $k['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title" id="modalUpdateLabel<?= $k['id'] ?>">Edit Komoditas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama Komoditas</label>
                            <input type="text" name="nama_komoditas" class="form-control" value="<?= esc($k['nama_komoditas']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control"><?= esc($k['deskripsi']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Satuan</label>
                            <select name="id_satuan" class="form-control" required>
                                <option value="">-- Pilih Satuan --</option>
                                <?php foreach ($satuan as $s): ?>
                                    <option value="<?= $s['id'] ?>" <?= $s['id'] == $k['id_satuan'] ? 'selected' : '' ?>>
                                        <?= esc($s['satuan']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>