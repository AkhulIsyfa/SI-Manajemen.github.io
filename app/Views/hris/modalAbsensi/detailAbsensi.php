<?= $this->extend('templates/admin'); ?>

<?= $this->section('title'); ?>
Okazakki | Absensi
<?= $this->endSection(); ?>

<?= $this->section('titlePage'); ?>
Detail Absensi
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    List Absensi
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table" id="table1">
                            <thead class="table-primary" style="text-align: center;">
                                <tr>
                                    <th>User</th>
                                    <th>Waktu</th>
                                    <th>Keterangan</th>
                                    <th>Hapus Data</th>
                                </tr>
                            </thead>
                            <tbody style="text-align: center;">
                                <?php foreach ($dataAbsensi as $value) : ?>
                                    <tr>
                                        <td><?= $value['username']; ?></td>
                                        <td><?= $value['date_time']; ?> | <?= $value['time_sign']; ?></td>
                                        <td><?= $value['keterangan']; ?></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteAbsensi<?= $value['id']; ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <div class="modal fade text-left" id="deleteAbsensi<?= $value['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel<?= $value['id']; ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger">
                                                    <h5 class="modal-title white">Hapus Data Absensi</h5>
                                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                        <i data-feather="x"></i>
                                                    </button>
                                                </div>
                                                <form action="<?= base_url('absensi/delete/' . $value['id']) ?>" method="POST">
                                                    <?= csrf_field() ?>
                                                    <div class="modal-body">
                                                        <center>
                                                            <h6 class="mt-2 mb-3">Apakah Anda yakin ingin menghapus data ini?</h6>
                                                            <button type="submit" class="btn btn-danger">
                                                                <span class="d-none d-sm-block">Hapus</span>
                                                            </button>
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                Batal
                                                            </button>
                                                        </center>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="<?= base_url('dataabsensi?tahun=' . $tahun . '&bulan=' . $bulan); ?>" class="btn btn-primary mb-3">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.btnDelete');
        const deleteForm = document.getElementById('deleteForm');
        const deleteMessage = document.getElementById('deleteMessage');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

        deleteButtons.forEach(button => {
            button.addEventListener('click', () => {
                const id = button.getAttribute('data-id');
                const username = button.getAttribute('data-username');
                const tanggal = button.getAttribute('data-tanggal');

                deleteForm.action = "<?= base_url('rekapabsensi/delete'); ?>/" + id;
                deleteMessage.textContent = `Apakah Anda yakin ingin menghapus presensi ${username} tanggal ${tanggal}?`;

                deleteModal.show();
            });
        });
    });
</script>

<?= $this->endSection(); ?>