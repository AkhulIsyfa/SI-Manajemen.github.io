<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Pemasukan
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<section class="section">
    <div class="card">
        <div class="card-header">
            <button type="button" class="btn btn-info rounded-pill btn-sm " data-bs-toggle="modal" data-bs-target="#printLaba" data-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Print Data Laba"><i class="bi bi-printer"></i></button>
            <button type="button" style="margin-right:5px;" class="btn btn-success rounded-pill btn-sm " data-bs-toggle="modal" data-bs-target="#excelExport" data-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Export Excel"><i class="bi bi-file-earmark-excel-fill"></i></button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="table1">
                    <thead class="table-primary" style="text-align: center;">
                        <tr>
                            <th>Waktu</th>
                            <th>Berita Acara</th>
                            <th>Nominal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody style="text-align: center;">
                        <?php
                        function Rupiah($angka)
                        {
                            $hasil = "Rp " . number_format($angka, 2, ',', '.');
                            return $hasil;
                        }
                        foreach ($dataLaba as $value) :
                        ?>
                            <div class="modal fade" id="deleteLaba<?= $value['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="<?= base_url('laba/delete/' . $value['id']) ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Hapus Data</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                Apakah kamu yakin ingin menghapus data ini?
                                                <br><strong>
                                                    <?= isset($value['berita_acara']) ? $value['berita_acara'] : '(tidak ada berita acara)' ?>
                                                    - <?= isset($value['nominal_cost']) ? "Rp " . number_format($value['nominal_cost'], 2, ',', '.') : '' ?>
                                                </strong>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <tr>
                                <td><?= $value['laba_time'] ?></td>
                                <td><?= $value['acara_berita'] ?></td>
                                <td><?= Rupiah($value['nominal']) ?></td>
                                <td>
                                    <button class="btn btn-danger btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#deleteLaba<?= $value['id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</section>
<?= $this->include('finance/labaFolder/modalPrint'); ?>
<?= $this->include('finance/labaFolder/excelExport'); ?>
<?= $this->endSection(); ?>