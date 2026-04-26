<?php foreach ($dataPanen as $value): ?>
    <div class="modal fade" id="updatePanen<?= $value['id']; ?>" tabindex="-1" aria-labelledby="modalUpdatePanenLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <form action="<?= base_url('panen/update/' . $value['id']); ?>" method="post">
                    <?= csrf_field(); ?>

                    <div class="modal-header bg-primary ">
                        <h5 class="modal-title white">Update Data Panen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kebun</label>
                                <input type="text" class="form-control" value="<?= esc($value['nama_kebun']); ?>" disabled>
                                <input type="hidden" name="id_kebun_komoditas" value="<?= $value['id_kebun_komoditas']; ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tanggal Panen</label>
                                <input type="date" name="tanggal_panen" class="form-control" value="<?= $value['tanggal_panen']; ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Berat Panen (Kg)</label>
                                <input type="number" step="0.01" name="berat" class="form-control" value="<?= $value['berat']; ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Berat Tersisa (Kg)</label>
                                <input type="number" step="0.01" name="berat_tersisa" class="form-control" value="<?= $value['berat_tersisa']; ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Grade</label>
                                <select name="grade" class="form-select">
                                    <option value="A" <?= $value['grade'] == 'A' ? 'selected' : ''; ?>>Grade A</option>
                                    <option value="B" <?= $value['grade'] == 'B' ? 'selected' : ''; ?>>Grade B</option>
                                    <option value="C" <?= $value['grade'] == 'C' ? 'selected' : ''; ?>>Grade C</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Berat Gagal / Kerugian (Kg)</label>
                                <input type="number" step="0.01" name="kerugian" class="form-control" value="<?= $value['kerugian'] ?? 0; ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Pekerja Panen</label>
                                <div id="listPekerjaPanen<?= $value['id']; ?>">
                                    <?php foreach ($panenPekerja[$value['id']] ?? [] as $pp): ?>
                                        <div class="row pekerja-item align-items-center mb-2">
                                            <div class="col-5">
                                                <select name="pekerja_id[]" class="form-select" required>
                                                    <option value="">-- Pilih Pekerja --</option>
                                                    <?php foreach ($pekerjaLepas as $p): ?>
                                                        <option value="<?= $p['id']; ?>" <?= $pp['pekerja_id'] == $p['id'] ? 'selected' : ''; ?>>
                                                            <?= esc($p['nama']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-3">
                                                <input type="number" step="0.01" name="upah[]" class="form-control" placeholder="Upah (Rp)" value="<?= $pp['upah']; ?>" required>
                                            </div>
                                            <div class="col-3">
                                                <input type="number" step="0.01" name="jam_kerja[]" class="form-control" placeholder="Jam" value="<?= $pp['jam_kerja']; ?>" required>
                                            </div>
                                            <div class="col-1 d-grid">
                                                <button type="button" class="btn btn-danger btn-sm remove-pekerja"><i class="bi bi-x"></i></button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm mt-2 addPekerja"
                                    data-target="#listPekerjaPanen<?= $value['id']; ?>">
                                    <i class="bi bi-person-plus-fill"></i> Tambah Pekerja
                                </button>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Catatan</label>
                                <textarea name="ket_panen" class="form-control" rows="3"><?= $value['ket_panen']; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
    document.addEventListener("click", function(e) {
        if (e.target.classList.contains("addPekerja")) {
            let target = document.querySelector(e.target.getAttribute("data-target"));
            target.insertAdjacentHTML("beforeend", `
            <div class="row pekerja-item mb-2">
                <div class="col-5">
                    <select name="pekerja_id[]" class="form-select" required>
                        <option value="">-- Pilih Pekerja --</option>
                        <?php foreach ($pekerjaLepas as $p): ?>
                            <option value="<?= $p['id']; ?>"><?= esc($p['nama']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-3">
                    <input type="number" step="0.01" name="upah[]" class="form-control" placeholder="Upah (Rp)" required>
                </div>
                <div class="col-3">
                    <input type="number" step="0.01" name="jam_kerja[]" class="form-control" placeholder="Jam" required>
                </div>
                <div class="col-1 d-grid">
                    <button type="button" class="btn btn-danger btn-sm remove-pekerja">&times;</button>
                </div>
            </div>`);
        }

        if (e.target.classList.contains("remove-pekerja")) {
            e.target.closest(".pekerja-item").remove();
        }
    });
</script>