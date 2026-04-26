<?= $this->extend('templates/admin'); ?>
<?= $this->section('content'); ?>

<div class="page-heading">
    <h3>Data Panen</h3>
</div>

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Daftar Panen</h5>
            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-light-success color-success">
                    <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?>
                </div>
            <?php endif; ?>

            <button type="button" class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#addPanen">
                <i class="bi bi-plus-lg"></i> Tambah Data Panen
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="table1">
                    <thead class="text-center">
                        <tr>
                            <th>Tanggal</th>
                            <th>Kebun</th>
                            <th>Berat</th>
                            <th>Berat Tersisa</th>
                            <th>Komoditas</th>
                            <th>Berat Gagal</th>
                            <th>status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <?php
                    if (!empty($dataPanen)) :
                        foreach ($dataPanen as $value) :
                            // Tentukan warna badge berdasarkan status
                            $badgeClass = ($value['status_panen'] == 'tersedia')
                                ? 'badge bg-success'
                                : 'badge bg-danger';
                    ?>
                            <tr class="text-center">
                                <td><?= $value['tanggal_panen']; ?></td>
                                <td>Desa <?= $value['nama_kebun']; ?> - <?= $value['kode_kebun']; ?></td>
                                <td><?= $value['berat'] . ' ' . $value['satuan']; ?></td>
                                <td><?= $value['berat_tersisa'] . ' ' . $value['satuan']; ?></td>
                                <td><?= $value['nama_komoditas']; ?>
                                <td><?= number_format($value['kerugian'], 2, ',', '.'); ?> <?= $value['satuan']; ?></td>
                                <td><span class="<?= $badgeClass; ?>"><?= ucfirst($value['status_panen']); ?></span></td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#updatePanen<?= $value['id']; ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                </td>
                            </tr>
                    <?php
                        endforeach;
                    else :
                        echo "<tr><td colspan='7'>Belum ada data panen</td></tr>";
                    endif;
                    ?>
                </table>
            </div>
        </div>
    </div>
</section>

<?= $this->include('hris/modalPanen/modalUpdate'); ?>
<?= $this->include('hris/modalPanen/modalAdd'); ?>
<?= $this->endSection(); ?>