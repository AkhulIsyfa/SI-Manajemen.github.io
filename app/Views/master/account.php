<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Akun
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<section class="section">
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-light-success color-success"><i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?></div>
    <?php endif; ?>
    <div class="card">
        <div class="card-body">
            <button type="button" class="btn btn-primary rounded-pill mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahAkun">
                Tambah Akun
            </button>
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Oops!</strong> Email Sudah Terdaftar
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('error') as $error) : ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <div class="table-responsive">
                <table class="table" id="table1">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Username</th>
                            <th>Fullname</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php foreach ($dataPengguna as $value) : ?>
                            <tr>
                                <td><?= $value['username'] ?></td>
                                <td><?= $value['fullname'] ?></td>
                                <td><?= $value['email'] ?></td>
                                <td><?= $value['name'] ?></td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#resetPassword<?= $value['id'] ?>"
                                        data-toggle="tooltip"
                                        title="Reset Password">
                                        <i class="bi bi-key"></i>
                                    </button>
                                    <button type="button" class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#updateRole<?= $value['id'] ?>"
                                        data-toggle="tooltip"
                                        title="Edit Role">
                                        <i class="bi bi-pen"></i>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteUser<?= $value['id']; ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <!-- Modal Reset Password -->
                            <div class="modal fade" id="resetPassword<?= $value['id'] ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="<?= base_url('account/resetPassword/' . $value['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary">
                                                <h5 class="modal-title text-white">Reset Password</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah Anda yakin ingin mereset password untuk <strong><?= $value['username'] ?></strong>?</p>
                                                <p>Password akan direset ke <strong>default: <code>password123</code></strong>.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Reset</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="modal fade" id="deleteUser<?= $value['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="<?= base_url('account/delete/' . $value['id']); ?>" method="POST">
                                        <?= csrf_field(); ?>
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary ">
                                                <h5 class="modal-title text-white">Hapus Pengguna</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                Apakah Anda yakin ingin menghapus pengguna <strong><?= $value['username']; ?></strong>?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Hapus</button>
                                            </div>
                                    </form>
                                </div>
                            </div>
                            <div class="modal fade" id="modalTambahAkun" tabindex="-1" aria-labelledby="modalTambahAkunLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="<?= base_url('account/save') ?>" method="post">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalTambahAkunLabel">Tambah Akun Baru</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="username" class="form-label">Username</label>
                                                    <input type="text" class="form-control" name="username" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="email" class="form-label">Email</label>
                                                    <input type="email" class="form-control" name="email" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="fullname" class="form-label">Fullname</label>
                                                    <input type="text" class="form-control" name="fullname" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Simpan Akun</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->include('master/modalAccount/modalUpdate'); ?>
<?= $this->endSection(); ?>