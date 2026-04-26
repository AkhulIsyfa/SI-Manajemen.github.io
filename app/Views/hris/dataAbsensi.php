<?= $this->extend('templates/admin'); ?>
<?= $this->section('css'); ?>
<?= $this->section('title'); ?>
Okazakki | Presensi Tahun
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    Pilih Tahun & Bulan Presensi
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="table1">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th>Tahun</th>
                                    <th>Pilih Bulan</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php foreach ($tahun as $thn): ?>
                                    <tr>
                                        <td><?= esc($thn); ?></td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-info btn-sm rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-calendar3"></i> Pilih Bulan
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <?php
                                                    $bulan = [
                                                        1  => 'januari',
                                                        2  => 'februari',
                                                        3  => 'maret',
                                                        4  => 'april',
                                                        5  => 'mei',
                                                        6  => 'juni',
                                                        7  => 'juli',
                                                        8  => 'agustus',
                                                        9  => 'september',
                                                        10 => 'oktober',
                                                        11 => 'november',
                                                        12 => 'desember'
                                                    ];
                                                    foreach ($bulan as $num => $nama): ?>
                                                        <li>
                                                            <a class="dropdown-item" href="<?= base_url('rekapabsensi/tahun/' . $thn . '/' . $num); ?>">
                                                                <?= ucfirst($nama); ?>
                                                            </a>
                                                        </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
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
    <style>
        .table-responsive {
            overflow: visible !important;
        }

        .dropdown-menu {
            position: absolute !important;
            z-index: 9999 !important;
        }


        .table td {
            position: relative;
            overflow: visible !important;
        }
    </style>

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
<?= $this->endSection(); ?>