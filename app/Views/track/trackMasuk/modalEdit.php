<?php foreach ($dataMasuk as $value): ?>
    <div class="modal fade" id="editMasuk<?= $value['id'] ?>" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form action="<?= base_url('masuk/updateMasuk/' . $value['id']) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white">Edit Data Masuk</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="bi bi-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Hidden input untuk referensi -->
                        <input type="hidden" name="id_aset" value="<?= $value['id_aset']; ?>">
                        <input type="hidden" name="jumlah_lama" value="<?= $value['jumlah_masuk']; ?>">
                        <input type="hidden" name="total_lama" value="<?= $value['jumlah_masuk'] * $value['harga_masuk']; ?>">

                        <div class="form-group">
                            <label>Jumlah Masuk</label>
                            <input type="number" name="jumlah_masuk" class="form-control" value="<?= $value['jumlah_masuk']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Harga Masuk (Satuan)</label>
                            <input type="number" name="harga_masuk" class="form-control" value="<?= $value['harga_masuk']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <input type="text" name="ket" class="form-control" value="<?= $value['ket']; ?>">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php endforeach; ?>