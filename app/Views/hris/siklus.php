<?= $this->extend('templates/admin'); ?>
<?= $this->section('content'); ?>

<div class="page-heading">
    <h3>Data Siklus Tanam</h3>
</div>

<section class="section">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">Daftar Siklus Tanam</h5>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAddSiklus">
                <i class="bi bi-plus-circle"></i> Tambah Siklus
            </button>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="table1">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Blok / Komoditas</th>
                            <th>Tanggal Tanam</th>
                            <th>Estimasi Panen</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php if (!empty($dataSiklus)) : ?>
                            <?php $no = 1; ?>
                            <?php foreach ($dataSiklus as $row) : ?>
                                <?php
                                // Otomatis ubah status jadi "Selesai" jika sudah lewat tanggal estimasi panen
                                $today = date('Y-m-d');
                                $status = $row['status'];
                                if ($row['estimasi_panen'] && $today > $row['estimasi_panen']) {
                                    $status = 'Selesai';
                                }

                                // Mapping warna badge
                                $statusClass = [
                                    'Tertanam' => 'badge bg-primary',
                                    'Selesai' => 'badge bg-success',
                                ];
                                ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= esc($row['kode_kebun']); ?> - <?= esc($row['nama_komoditas']); ?></td>
                                    <td><?= date('d M Y', strtotime($row['tanggal_tanam'])); ?></td>
                                    <td><?= $row['estimasi_panen'] ? date('d M Y', strtotime($row['estimasi_panen'])) : '-'; ?></td>
                                    <td>
                                        <span class="<?= $statusClass[$status] ?? ''; ?>">
                                            <?= esc($status); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#modalEditSiklus<?= $row['id']; ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#modalDeleteSiklus<?= $row['id']; ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Modal Edit -->
                                <?= view('hris/modalSiklus/modalEdit', ['row' => $row, 'kebun' => $kebun, 'komoditas' => $komoditas]); ?>

                                <!-- Modal Delete -->
                                <?= view('hris/modalSiklus/modalDelete', ['row' => $row]); ?>

                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="6">Belum ada data siklus tanam.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Tambah -->
<?= view('hris/modalSiklus/modalAdd', ['kebun' => $kebun, 'komoditas' => $komoditas]); ?>

<?= $this->endSection(); ?>