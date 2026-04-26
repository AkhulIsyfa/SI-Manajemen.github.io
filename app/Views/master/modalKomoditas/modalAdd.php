<div class="modal fade" id="modalAddKomoditas" tabindex="-1" aria-labelledby="modalAddLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="modalAddLabel">Tambah Komoditas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('komoditas/store') ?>" method="post">
                <div class="modal-body">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="nama_komoditas" class="form-label">Nama Komoditas</label>
                        <input type="text" class="form-control" id="nama_komoditas" name="nama_komoditas" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="id_satuan" class="form-label">Satuan</label>
                        <select class="form-control" id="id_satuan" name="id_satuan" required>
                            <option value="">-- Pilih Satuan --</option>
                            <?php foreach ($satuan as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= esc($s['satuan']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>