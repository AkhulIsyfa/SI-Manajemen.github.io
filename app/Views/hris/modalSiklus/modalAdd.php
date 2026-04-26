<div class="modal fade" id="modalAddSiklus" tabindex="-1" aria-labelledby="modalAddSiklusLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('siklus/store'); ?>" method="post">
                <?= csrf_field(); ?>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalAddSiklusLabel">Tambah Siklus Tanam</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="id_kebun_komoditas" class="form-label">Kebun</label>
                            <select name="id_kebun_komoditas" id="id_kebun_komoditas" class="form-select" required>
                                <option value="">-- Pilih Kebun --</option>
                                <?php foreach ($kebunKomoditas as $kk): ?>
                                    <option value="<?= $kk['id']; ?>">
                                        <?= esc($kk['nama_kebun']); ?> - <?= esc($kk['kode_kebun']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="id_komoditas" class="form-label">Komoditas</label>
                            <select name="id_komoditas" id="id_komoditas" class="form-select" required>
                                <option value="">-- Pilih Komoditas --</option>
                                <?php foreach ($komoditas as $k): ?>
                                    <option value="<?= $k['id']; ?>"><?= esc($k['nama_komoditas']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal_tanam" class="form-label">Tanggal Tanam</label>
                            <input type="date" name="tanggal_tanam" id="tanggal_tanam" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="estimasi_panen" class="form-label">Estimasi Panen</label>
                            <input type="date" name="estimasi_panen" id="estimasi_panen" class="form-control">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Pekerja Lepas</label>

                            <div id="listPekerjaSiklus">
                                <div class="row mb-2 pekerja-item">
                                    <div class="col-5">
                                        <select name="id_pekerja_lepas[]" class="form-control" required>
                                            <option value="">-- Pilih Pekerja --</option>
                                            <?php foreach ($pekerjaLepas as $p): ?>
                                                <option value="<?= $p['id']; ?>"><?= esc($p['nama']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-3">
                                        <input type="number" name="upah_pekerja[]" class="form-control"
                                            placeholder="Upah (Rp)" required>
                                    </div>

                                    <div class="col-3">
                                        <input type="number" name="jam_kerja[]" class="form-control"
                                            placeholder="Jam Kerja" required>
                                    </div>

                                    <div class="col-1 d-grid">
                                        <button type="button" class="btn btn-danger btn-sm remove-pekerja">&times;</button>
                                    </div>
                                </div>
                            </div>

                            <button type="button" id="addPekerjaSiklus" class="btn btn-success btn-sm mt-2">
                                + Tambah Pekerja
                            </button>
                        </div>

                        <div class="col-12">
                            <label for="catatan" class="form-label">Catatan</label>
                            <textarea name="catatan" id="catatan" rows="2" class="form-control"
                                placeholder="Opsional..."></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        const list = document.getElementById('listPekerjaSiklus');
                        const addBtn = document.getElementById('addPekerjaSiklus');

                        addBtn.addEventListener('click', () => {
                            let pekerjaRow = `
        <div class="row mb-2 pekerja-item">
            <div class="col-5">
                <select name="id_pekerja_lepas[]" class="form-control" required>
                    <option value="">-- Pilih Pekerja --</option>
                    <?php foreach ($pekerjaLepas as $p): ?>
                        <option value="<?= $p['id']; ?>"><?= esc($p['nama']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-3">
                <input type="number" name="upah_pekerja[]" class="form-control"
                    placeholder="Upah (Rp)" required>
            </div>

            <div class="col-3">
                <input type="number" name="jam_kerja[]" class="form-control"
                    placeholder="Jam Kerja" required>
            </div>

            <div class="col-1 d-grid">
                <button type="button" class="btn btn-danger btn-sm remove-pekerja">&times;</button>
            </div>
        </div>`;
                            list.insertAdjacentHTML('beforeend', pekerjaRow);
                        });

                        document.addEventListener('click', function(e) {
                            if (e.target.classList.contains('remove-pekerja')) {
                                e.target.closest('.pekerja-item').remove();
                            }
                        });
                    });

                    document.getElementById("formAddSiklus").addEventListener("submit", function(e) {
                        e.preventDefault();
                        let formData = new FormData(this);

                        fetch(baseUrl + "/siklus/store", {
                                method: "POST",
                                body: formData
                            })
                            .then(res => res.json())
                            .then(result => {
                                if (result.success) {
                                    loadSiklusTanam(document.getElementById("id_kebun").value);
                                    bootstrap.Modal.getInstance(document.getElementById("modalAddSiklus")).hide();
                                    this.reset();
                                    showAlert(result.message, "success"); // alert sukses
                                } else {
                                    showAlert(result.message, "danger"); // alert gagal
                                }
                            });
                    });

                    // fungsi sederhana untuk alert di halaman
                    function showAlert(msg, type = "info") {
                        const container = document.getElementById("alertContainer"); // div di atas tabel
                        container.innerHTML = `<div class="alert alert-${type} alert-dismissible fade show" role="alert">
        ${msg}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>`;
                    }
                </script>

            </form>
        </div>
    </div>
</div>