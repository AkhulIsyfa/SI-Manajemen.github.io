<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Rekap Presensi <?= esc($bulan) ?> <?= esc($tahun) ?>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    Rekap Presensi Bulan <?= esc($bulan) ?> Tahun <?= esc($tahun) ?>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="table1">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th>Nama</th>
                                    <th>Jumlah Hadir</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php foreach ($rekap as $r): ?>
                                    <tr>
                                        <td><?= esc($r['nama']); ?></td>
                                        <td><?= esc($r['hadir']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <a href="<?= base_url('rekapabsensi/tahun/' . $tahun); ?>"
                            class="btn btn-primary rounded-pill">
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
            ordering: true,
            paging: true,
            searching: true,
            info: true
        });
    });
</script>
<?= $this->endSection(); ?>