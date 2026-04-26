<div class="modal fade" id="modalEditBlok" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="table-responsive">
            <form id="formEditBlok" class="w-100">
                <div class="modal-content">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title">Edit Blok Kebun</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- ID Blok (hidden) -->
                        <input type="hidden" name="id" id="edit_id">

                        <!-- ID Kebun (hidden) -->
                        <input type="hidden" name="id_kebun" id="edit_id_kebun">

                        <!-- Kode Kebun (readonly, auto-generated) -->
                        <div class="mb-2">
                            <label>Kode Kebun</label>
                            <input type="text" id="edit_kode_kebun" class="form-control" readonly>
                        </div>

                        <!-- Luas -->
                        <div class="mb-2">
                            <label>Luas</label>
                            <input type="number" step="0.01" name="luas" id="edit_luas" class="form-control" required>
                        </div>

                        <!-- Satuan -->
                        <div class="mb-2">
                            <label>Satuan</label>
                            <select name="id_satuan" id="edit_satuan" class="form-control" required>
                                <option value="">-- Pilih Satuan --</option>
                                <?php foreach ($dataSatuan as $s): ?>
                                    <option value="<?= $s['id'] ?>"><?= $s['satuan'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-warning">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>