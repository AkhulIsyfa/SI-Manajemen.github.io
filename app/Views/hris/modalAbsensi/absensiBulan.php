<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Presensi Bulan <?= esc($tahun) ?>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    Pilih Bulan Presensi Tahun <?= esc($tahun) ?>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="table1">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th>Bulan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php foreach ($bulan as $b): ?>
                                    <tr>
                                        <td><?= esc($b['nama']); ?></td>
                                        <td>
                                            <a href="<?= base_url('rekapabsensi/tahun/' . $tahun . '/' . $b['angka']); ?>"
                                                class="btn btn-info rounded-pill btn-sm">
                                                <i class="bi bi-eye"></i> Lihat Rekap
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <a href="<?= base_url('rekapabsensi/tahun'); ?>" class="btn btn-primary rounded-pill">
                            <i class="bi bi-caret-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        $('#table1').DataTable({
            ordering: false,
            paging: false,
            searching: false,
            info: false
        });
    });
</script>
<?= $this->endSection(); ?>