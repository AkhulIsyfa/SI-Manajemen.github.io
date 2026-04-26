<!-- Modal Tambah Blok Kebun -->
<div class="modal fade" id="modalAddBlok" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="table-responsive">
            <form id="formAddBlok" class="w-100">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Tambah Blok Kebun</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- ID Kebun (hidden) -->
                        <input type="hidden" name="id_kebun" id="add_id_kebun">

                        <!-- Luas -->
                        <div class="mb-2">
                            <label>Luas</label>
                            <input type="number" step="0.01" name="luas" id="add_luas" class="form-control" required>
                        </div>

                        <!-- Satuan -->
                        <div class="mb-2">
                            <label>Satuan</label>
                            <select name="id_satuan" id="add_satuan" class="form-control" required>
                                <option value="">-- Pilih Satuan --</option>
                                <?php foreach ($dataSatuan as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= $s['satuan'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Simpan</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>