<div class="modal fade" id="modalAddSiklus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formAddSiklus" class="w-100">
            <div class="modal-content">
                <div class="modal-header bg-success text-white ">
                    <h5 class="modal-title">Tambah Siklus Tanam</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_kebun_komoditas" id="siklus_id_kebun_komoditas">

                    <div class="mb-2">
                        <label>Kode Kebun</label>
                        <input type="text" id="siklus_kode_kebun" class="form-control" readonly>
                    </div>

                    <div class="mb-2">
                        <label>Komoditas</label>
                        <select name="id_komoditas" id="siklus_id_komoditas" class="form-control" required>
                            <?php foreach ($dataKomoditas as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= $k['nama_komoditas'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label>Tanggal Tanam</label>
                        <input type="date" name="tanggal_tanam" id="siklus_tanggal_tanam" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Estimasi Panen</label>
                        <input type="date" name="estimasi_panen" id="siklus_estimasi_panen" class="form-control">
                    </div>

                    <div class="mb-2">
                        <label>Status</label>
                        <select name="status" id="siklus_status" class="form-control" required>
                            <option value="tanam">Tanam</option>
                            <option value="tumbuh">Tumbuh</option>
                            <option value="panen">Panen</option>
                            <option value="selesai">Selesai</option>
                            <option value="gagal">Gagal</option>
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