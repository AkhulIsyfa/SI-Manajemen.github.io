<div class="modal fade" id="modalEditSiklus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formEditSiklus" class="w-100">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">Edit Siklus Tanam</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_siklus_id">

                    <div class="mb-2">
                        <label>Komoditas</label>
                        <select name="id_komoditas" id="edit_siklus_komoditas" class="form-control" required>
                            <?php foreach ($dataKomoditas as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= $k['nama_komoditas'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label>Tanggal Tanam</label>
                        <input type="date" name="tanggal_tanam" id="edit_siklus_tanggal_tanam" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Estimasi Panen</label>
                        <input type="date" name="estimasi_panen" id="edit_siklus_estimasi_panen" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Status</label>
                        <select name="status" id="edit_siklus_status" class="form-control" required>
                            <option value="tanam">Tanam</option>
                            <option value="tumbuh">Tumbuh</option>
                            <option value="panen">Panen</option>
                            <option value="selesai">Selesai</option>
                            <option value="gagal">Gagal</option>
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