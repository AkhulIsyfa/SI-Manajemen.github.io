<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Panen
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<section class="section">
    <div class="card">
        <div class="card-header">
            List Panen
        </div>
        <div class="card-body">
            <style>
                .table-responsive {
                    overflow-x: auto;
                }

                table.table {
                    min-width: 1000px;
                    white-space: nowrap;
                }

                th,
                td {
                    white-space: nowrap;
                }
            </style>
            <div class="table-responsive">
                <table class="table" id="table1">
                    <thead class="table-primary" style="text-align: center;">
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Tanggal Input</th> <!-- Kolom baru -->
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody style="text-align: center;">
                        <?php foreach ($dataPanen as $value) : ?>
                            <tr>
                                <td><?= esc($value['username']); ?></td>
                                <td><?= esc($value['email']); ?></td>
                                <td>
                                    <?php if (!empty($value['time_today'])): ?>
                                        <?= date('d-m-Y', strtotime($value['time_today'])); ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form action="<?= base_url('datapanen/detail'); ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="user_id" value="<?= esc($value['id_user']); ?>">
                                        <button type="submit" class="btn btn-info rounded-pill btn-sm" data-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Detail" target="_blank">
                                            <i class="bi bi-info"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection(); ?>