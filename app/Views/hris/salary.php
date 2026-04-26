<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Gaji
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <?php if ($validation->hasError('id_karyawan') or $validation->hasError('price_salary') or $validation->hasError('status')) { ?>
        <div class="alert alert-light-danger color-danger">
            <i class="bi bi-exclamation-circle"></i> <?= $validation->listErrors() ?>
        </div>
    <?php } ?>
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-light-success color-success">
            <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <a href="<?= base_url('salary/addsalary'); ?>" class="btn btn-primary rounded-pill">
                        <i class="bi bi-plus-lg"></i> Tambah Data Gaji
                    </a>
                    <a href="<?= base_url('salary/printPDF?bulan=' . $bulan . '&tahun=' . $tahun); ?>"
                        class="btn btn-danger rounded-pill btn-sm float-end ms-2" target="_blank">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </a>
                    <a href="<?= base_url('salary/exportExcel?bulan=' . $bulan . '&tahun=' . $tahun); ?>"
                        class="btn btn-success rounded-pill btn-sm float-end ms-2">
                        <i class="bi bi-file-earmark-excel"></i>
                    </a>
                </div>

                <div class="card-body">
                    <!-- Filter Bulan dan Tahun -->
                    <form method="get" class="row mb-4">
                        <div class="col-auto">
                            <select name="bulan" class="form-select">
                                <?php for ($i = 1; $i <= 12; $i++) : ?>
                                    <option value="<?= $i ?>" <?= ($i == $bulan) ? 'selected' : '' ?>>
                                        <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <select name="tahun" class="form-select">
                                <?php for ($t = 2023; $t <= date('Y'); $t++) : ?>
                                    <option value="<?= $t ?>" <?= ($t == $tahun) ? 'selected' : '' ?>><?= $t ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Tampilkan</button>
                        </div>
                    </form>

                    <!-- Tabel Data Salary -->
                    <div class="table-responsive">
                        <table class="table" id="table1">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th>Tanggal Input</th>
                                    <th>Nama</th>
                                    <th>Gaji</th>
                                    <th>Catatan</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php
                                function Rupiah($angka)
                                {
                                    return "Rp " . number_format($angka, 2, ',', '.');
                                }

                                if (empty($dataSalary)) : ?>
                                    <tr>
                                        <td colspan="4"><em>Tidak ada data salary pada bulan ini.</em></td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($dataSalary as $value) : ?>
                                        <tr>
                                            <td><?= date('d M Y', strtotime($value['tanggal_input'])); ?></td>
                                            <td><?= $value['nama_karyawan']; ?></td>
                                            <td><?= Rupiah($value['price_salary']); ?></td>
                                            <td><?= esc($value['catatan']) ?></td>
                                            <td>
                                                <a href="<?= base_url('salary/editsalary/' . $value['id']); ?>" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pen"></i>
                                                </a>
                                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteKaryawan<?= $value['id'] ?>">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->include('hris/modalSalary/modalDelete'); ?>
<?= $this->endSection(); ?>