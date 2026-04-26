<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Panen Siap Dijual
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">

    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="mb-4">
                <h4 class="fw-bold">Jual Hasil Kebun</h4>
                <p class="text-grey mb-3">List hasil pertanian yang masih tersedia</p>
                <div class="d-flex flex-wrap gap-3">
                    <button class="btn btn-primary rounded-pill"
                        data-bs-toggle="modal"
                        data-bs-target="#addPenjualan">
                        <i class="bi bi-cart-plus me-1"></i>Jual
                    </button>
                    <button type="button" class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#excelExport">
                        <i class="bi bi-file-earmark-excel-fill me-1"></i> Export
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center " id="table1">
                    <thead class="table-primary ">
                        <tr>
                            <th>No</th>
                            <th>Komoditas</th>
                            <th>Berat Tersisa (Kg)</th>
                            <th>Grade</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($panenTersedia as $row) : ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= esc($row['nama_komoditas']) ?></td>
                                <td class="text-center fw-semibold"><?= number_format($row['berat_tersisa'], 2) ?></td>
                                <td class="text-center"><?= esc($row['grade']) ?></td>
                                <td class="text-center">
                                    <span class="badge bg-success"><?= ucfirst($row['status_panen']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<?= $this->include('finance/modaljualan/modalAdd') ?>

<?= $this->endSection() ?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        new simpleDatatables.DataTable("#table-penjualan");
    });

    function pilihPanen(id, namaKomoditas, beratTersisa) {
        document.querySelector("#addPenjualan input[name='id_panen']").value = id;
        document.querySelector("#addPenjualan input[name='berat_tersisa']").value = beratTersisa;
        document.querySelector("#namaKomoditas").innerHTML = namaKomoditas;
        let modal = new bootstrap.Modal(document.getElementById("addPenjualan"));
        modal.show();
    }
</script>