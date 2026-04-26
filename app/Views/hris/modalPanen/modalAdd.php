<!-- Modal Tambah Panen -->
<div class="modal fade text-left" id="addPanen" tabindex="-1" role="dialog" aria-labelledby="myModalLabel160" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('panen/simpan') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header bg-primary">
                    <h5 class="modal-title white fw-bold">Tambah Data Panen</h5>
                    <button type="button" class="btn-close white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <!-- Blok Kebun -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Pilih Blok Kebun</label>
                            <select name="id_kebun_komoditas" id="id_kebun_komoditas" class="form-select" required>
                                <option value="">-- Pilih Blok Kebun --</option>
                                <?php foreach ($dataKebun as $k) : ?>
                                    <option value="<?= $k['id'] ?>">Desa <?= esc($k['nama_kebun']); ?> - <?= esc($k['kode_kebun']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Siklus Tanam -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Siklus Tanam</label>
                            <select name="id_siklus_tanam" id="id_siklus_tanam" class="form-select" required>
                                <option value="">-- Pilih Siklus Tanam --</option>
                            </select>
                        </div>

                        <!-- Tanggal Panen -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Panen</label>
                            <input type="date" name="tanggal_panen" class="form-control" required>
                        </div>

                        <!-- Grade -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Grade</label>
                            <select name="grade" class="form-select" required>
                                <option value="A">Grade A</option>
                                <option value="B">Grade B</option>
                                <option value="C">Grade C</option>
                                <option value="D">Grade D</option>
                            </select>
                        </div>

                        <!-- Berat Panen -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Berat Panen</label>
                            <div class="input-group">
                                <input type="number" name="berat" class="form-control" placeholder="Kg" required>
                                <select name="id_satuan" class="form-select" required>
                                    <option value="">Satuan</option>
                                    <?php foreach ($dataSatuan as $satuan) : ?>
                                        <option value="<?= $satuan['id'] ?>"><?= $satuan['satuan'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Kerugian -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Kerugian</label>
                            <div class="input-group">
                                <input type="number" name="kerugian" class="form-control" value="0" placeholder="Kg" required>
                                <select name="id_satuan_kerugian" class="form-select" required>
                                    <option value="">Satuan</option>
                                    <?php foreach ($dataSatuan as $satuan) : ?>
                                        <option value="<?= $satuan['id'] ?>"><?= $satuan['satuan'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Pekerja Panen -->
                        <div class="col-12">
                            <label class="form-label fw-bold">Pekerja Panen</label>
                            <div id="listPekerjaPanen">
                                <div class="row mb-2 pekerja-item border-bottom pb-2">
                                    <div class="col-5">
                                        <select name="id_pekerja_lepas[]" class="form-select" required>
                                            <option value="">-- Pilih Pekerja --</option>
                                            <?php foreach ($pekerjaLepas as $p): ?>
                                                <option value="<?= $p['id'] ?>"><?= esc($p['nama']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-3">
                                        <input type="number" name="upah_pekerja[]" class="form-control" placeholder="Upah (Rp)" required>
                                    </div>
                                    <div class="col-3">
                                        <input type="number" name="jam_kerja[]" class="form-control" placeholder="Jam Kerja" required>
                                    </div>
                                    <div class="col-1 d-grid">
                                        <button type="button" class="btn btn-danger btn-sm remove-pekerja">&times;</button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="addPekerjaPanen" class="btn btn-outline-primary btn-sm mt-2">
                                <i class="bi bi-person-plus-fill"></i> Tambah Pekerja
                            </button>
                        </div>

                        <!-- Keterangan -->
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Catatan</label>
                            <textarea name="ket_panen" class="form-control" rows="3" placeholder="Isi keterangan jika perlu"></textarea>
                        </div>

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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const list = document.getElementById('listPekerjaPanen');
        document.getElementById('addPekerjaPanen').addEventListener('click', function() {
            const item = `
        <div class="row mb-2 pekerja-item border-bottom pb-2">
            <div class="col-5">
                <select name="id_pekerja_lepas[]" class="form-select" required>
                    <option value="">-- Pilih Pekerja --</option>
                    <?php foreach ($pekerjaLepas as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= esc($p['nama']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-3">
                <input type="number" name="upah_pekerja[]" class="form-control" placeholder="Upah (Rp)" required>
            </div>
            <div class="col-3">
                <input type="number" name="jam_kerja[]" class="form-control" placeholder="Jam Kerja" required>
            </div>
            <div class="col-1 d-grid">
                <button type="button" class="btn btn-danger btn-sm remove-pekerja">&times;</button>
            </div>
        </div>`;
            list.insertAdjacentHTML('beforeend', item);
        });

        list.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-pekerja')) {
                e.target.closest('.pekerja-item').remove();
            }
        });

        // Fetch siklus berdasarkan kebun
        const kebunSelect = document.getElementById('id_kebun_komoditas');
        const siklusSelect = document.getElementById('id_siklus_tanam');
        kebunSelect.addEventListener('change', function() {
            let idKebun = this.value;
            siklusSelect.innerHTML = '<option value="">Memuat...</option>';
            fetch("<?= base_url('panen/getSiklusByKebun') ?>?id_kebun_komoditas=" + idKebun)
                .then(response => response.json())
                .then(data => {
                    siklusSelect.innerHTML = '<option value="">-- Pilih Siklus Tanam --</option>';
                    if (data.length === 0) {
                        siklusSelect.innerHTML = '<option value="">Tidak ada siklus aktif</option>';
                        return;
                    }
                    data.forEach(item => {
                        siklusSelect.innerHTML += `<option value="${item.id}">${item.nama_komoditas} | Tanam: ${item.tanggal_tanam}</option>`;
                    });
                });
        });
    });
</script>