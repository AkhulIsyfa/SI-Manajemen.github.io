<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Edit Presensi Manual
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <div class="card">
        <div class="card-header">
            Tambah Presensi Manual - <?= esc($user->username) ?> Bulan <?= $namaBulan ?> Tahun <?= $tahun ?>
        </div>
        <div class="card-body">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('rekapabsensi/manual/save') ?>" method="post">
                <?= csrf_field(); ?>
                <input type="hidden" name="user_id" value="<?= $user->id; ?>">
                <input type="hidden" name="bulan" value="<?= $bulan; ?>">
                <input type="hidden" name="tahun" value="<?= $tahun; ?>">

                <div class="table-responsive" style="overflow-x:auto;">
                    <table class="table table-bordered" id="presensiTable">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Tanggal</th>
                                <th>Status Presensi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <tr>
                                <td><input type="date" name="tanggal[]" class="form-control" required></td>
                                <td>
                                    <select name="presensi[]" class="form-control" required>
                                        <option value="hadir">Hadir</option>
                                        <option value="izin">Izin</option>
                                        <option value="sakit">Sakit</option>
                                    </select>
                                </td>
                                <td><button type="button" class="btn btn-danger btn-sm removeRow bi-trash"></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="<?= base_url('dataabsensi?tahun=' . $tahun . '&bulan=' . $bulan); ?>" class="btn btn-primary">
                        Kembali
                    </a>
                    <button type="button" id="addRow" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Baris
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addRowBtn = document.getElementById('addRow');
        const tableBody = document.querySelector('#presensiTable tbody');

        addRowBtn.addEventListener('click', () => {
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
            <td><input type="date" name="tanggal[]" class="form-control" required></td>
            <td>
                <select name="presensi[]" class="form-control" required>
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                </select>
            </td>
            <td><button type="button" class="btn btn-danger btn-sm removeRow bi-trash"></button></td>
        `;
            tableBody.appendChild(newRow);
        });

        tableBody.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('removeRow')) {
                e.target.closest('tr').remove();
            }
        });
    });
</script>
<?= $this->endSection(); ?>