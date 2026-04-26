<div class="modal fade" id="modalPenyesuaian" tabindex="-1" aria-labelledby="modalPenyesuaianLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('transaksi-keuangan/penyesuaianStore'); ?>" method="post">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalPenyesuaianLabel">Form Penyesuaian Keuangan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal Penyesuaian</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control" required value="<?= date('Y-m-d'); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="jenis" class="form-label">Jenis Transaksi</label>
                        <select name="jenis" id="jenis" class="form-select" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="pemasukan">Pemasukan (Saldo Bertambah)</option>
                            <option value="pengeluaran">Pengeluaran (Saldo Berkurang)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nominal" class="form-label">Nominal</label>
                        <input type="number" name="nominal" id="nominal" class="form-control" required placeholder="Masukkan nominal...">
                    </div>

                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" rows="2" class="form-control" placeholder="Contoh: Koreksi saldo kas harian..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Penyesuaian</button>
                </div>
            </form>
        </div>
    </div>
</div>