<?= $this->extend('templates/admin'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Daftar Penyesuaian Modal</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPenyesuaianModal">
            + Tambah Penyesuaian
        </button>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Nominal</th>
                    <th>Keterangan</th>
                    <th>Dibuat Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($penyesuaian)): ?>
                    <?php $no = 1;
                    foreach ($penyesuaian as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                            <td><?= ucfirst($row['jenis']) ?></td>
                            <td>Rp <?= number_format($row['nominal'], 0, ',', '.') ?></td>
                            <td><?= esc($row['keterangan']) ?></td>
                            <td><?= esc($row['created_by']) ?></td>
                            <td>
                                <button class="btn btn-danger btn-sm btnDelete"
                                    data-id="<?= $row['id']; ?>"
                                    data-bs-toggle="modal"
                                    data-bs-target="#DeleteModal">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data penyesuaian</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<?= $this->include('finance/penyesuaianmodal/Addmodal'); ?>
<?= $this->include('finance/penyesuaianmodal/DeleteModal'); ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.btnDelete');
        const formDelete = document.getElementById('formDelete');

        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                formDelete.action = `/penyesuaian/delete/${id}`;
                console.log('Form action set to:', formDelete.action); // Debug
            });
        });
    });
</script>
<?= $this->endSection(); ?>