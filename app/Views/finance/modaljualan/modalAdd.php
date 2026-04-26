<div class="modal fade" id="addPenjualan" tabindex="-1" aria-labelledby="modalLabelAdd" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalLabelAdd">
                    <i class="bi bi-basket2 me-1"></i> Tambah Penjualan Hasil Panen
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="<?= base_url('penjualan/simpan') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="id_panen" class="form-label fw-bold">Pilih Panen</label>
                        <select name="id_panen" id="id_panen" class="form-select" required>
                            <option value="">-- Pilih Panen Tersedia --</option>
                            <?php foreach ($panenTersedia as $p) : ?>
                                <option value="<?= $p['id'] ?>">
                                    <?= "{$p['nama_komoditas']} | Berat: {$p['berat_tersisa']} kg | Tanggal: " . date('d-m-Y', strtotime($p['tanggal_panen'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="tanggal_penjualan" class="form-label fw-bold">Tanggal Penjualan</label>
                        <input type="date" class="form-control" name="tanggal_penjualan" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Berat Terjual (Kg)</label>
                            <input type="number" class="form-control" name="berat_terjual" step="0.01" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Harga per Kg</label>
                            <input type="number" class="form-control" name="harga_per_kg" step="0.01" required>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">Pembeli</label>
                        <input type="text" class="form-control" name="pembeli" placeholder="Nama pembeli">
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select" required>
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer</option>
                            <option value="lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea class="form-control" name="keterangan" rows="3"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>