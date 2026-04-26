<div class="modal fade" id="addPekerjaLepas" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('/karyawan/addPekerjaLepas'); ?>" method="POST">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white">Tambah Pekerja Lepas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Pekerja</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group mt-2">
                        <label>Kontak</label>
                        <input type="text" name="kontak" class="form-control">
                    </div>
                    <div class="form-group mt-2">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control"></textarea>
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