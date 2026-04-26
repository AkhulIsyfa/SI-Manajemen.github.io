<?php foreach ($dataSiklus as $value): ?>
    <div class="modal fade" id="modalEditSiklus<?= $value['id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <form id="formEditSiklus<?= $value['id']; ?>" action="<?= base_url('siklus/update/' . $value['id']); ?>" method="post">
                    <?= csrf_field(); ?>

                    <div class="modal-header bg-primary text">
                        <h5 class="modal-title white">Edit Siklus Tanam</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Komoditas</label>
                                <select name="id_komoditas" class="form-select" required>
                                    <?php foreach ($komoditas as $k): ?>
                                        <option value="<?= $k['id']; ?>" <?= $k['id'] == $value['id_komoditas'] ? 'selected' : ''; ?>>
                                            <?= esc($k['nama_komoditas']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Tanggal Tanam</label>
                                <input type="date" name="tanggal_tanam" class="form-control" value="<?= $value['tanggal_tanam']; ?>" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">Estimasi Panen</label>
                                <input type="date" name="estimasi_panen" class="form-control" value="<?= $value['estimasi_panen']; ?>">
                            </div>

                            <!-- PEKERJA SIKLUS -->
                            <div class="col-12">
                                <label class="form-label fw-bold">Pekerja Siklus</label>
                                <div id="listPekerjaSiklus<?= $value['id']; ?>" class="mt-2">
                                    <?php if (!empty($value['pekerja'])): ?>
                                        <?php foreach ($value['pekerja'] as $sp): ?>
                                            <div class="row pekerja-item mb-2">
                                                <input type="hidden" name="pekerja_siklus_id[]" value="<?= $sp['id']; ?>">

                                                <div class="col-5">
                                                    <select name="pekerja_id[]" class="form-select" required>
                                                        <option value="">-- Pilih Pekerja --</option>
                                                        <?php foreach ($pekerjaLepas as $pl): ?>
                                                            <option value="<?= $pl['id']; ?>" <?= $pl['id'] == $sp['pekerja_id'] ? 'selected' : ''; ?>>
                                                                <?= esc($pl['nama']); ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-3">
                                                    <input type="number" step="0.01" name="upah[]" class="form-control" placeholder="Upah" value="<?= $sp['upah']; ?>" required>
                                                </div>
                                                <div class="col-3">
                                                    <input type="number" step="0.01" name="jam_kerja[]" class="form-control" placeholder="Jam" value="<?= $sp['jam_kerja']; ?>" required>
                                                </div>
                                                <div class="col-1 d-grid">
                                                    <button type="button" class="btn btn-danger btn-sm remove-pekerja">&times;</button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <button type="button"
                                    class="btn btn-outline-primary btn-sm mt-2 addPekerja"
                                    data-target="#listPekerjaSiklus<?= $value['id']; ?>"
                                    data-form="formEditSiklus<?= $value['id']; ?>">
                                    <i class="bi bi-person-plus-fill"></i> Tambah Pekerja
                                </button>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Catatan</label>
                                <textarea name="catatan" class="form-control" rows="3"><?= $value['catatan']; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
    document.addEventListener("click", function(e) {
        // Tombol tambah pekerja
        if (e.target.classList.contains("addPekerja")) {
            let target = document.querySelector(e.target.getAttribute("data-target"));
            let formId = e.target.getAttribute("data-form");

            target.insertAdjacentHTML("beforeend", `
                <div class="row pekerja-item mb-2">
                    <input type="hidden" form="${formId}" name="pekerja_siklus_id[]" value="">
                    <div class="col-5">
                        <select form="${formId}" name="pekerja_id[]" class="form-select" required>
                            <option value="">-- Pilih Pekerja --</option>
                            <?php foreach ($pekerjaLepas as $pl): ?>
                                <option value="<?= $pl['id']; ?>"><?= esc($pl['nama']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-3">
                        <input form="${formId}" type="number" step="0.01" name="upah[]" class="form-control" placeholder="Upah" required>
                    </div>
                    <div class="col-3">
                        <input form="${formId}" type="number" step="0.01" name="jam_kerja[]" class="form-control" placeholder="Jam" required>
                    </div>
                    <div class="col-1 d-grid">
                        <button type="button" class="btn btn-danger btn-sm remove-pekerja">&times;</button>
                    </div>
                </div>
            `);
        }

        // Tombol hapus pekerja
        if (e.target.classList.contains("remove-pekerja")) {
            e.target.closest(".pekerja-item").remove();
        }
    });
</script>