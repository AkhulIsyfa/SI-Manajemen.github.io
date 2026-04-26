<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Presensi Tahun
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    Pilih Tahun Presensi
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="table1">
                            <thead class="table-primary" style="text-align: center;">
                                <tr>
                                    <th>Tahun</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody style="text-align: center;">
                                <?php foreach ($tahun as $thn): ?>
                                    <tr>
                                        <td><?= esc($thn); ?></td>
                                        <td>
                                            <a href="<?= base_url('rekapabsensi/tahun/' . $thn); ?>" class="btn btn-info rounded-pill btn-sm">
                                                <i class="bi bi-eye"></i> Lihat Bulan
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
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