<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki Farm | User
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<section class="section">
    <div class="row">
        <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-light-success color-success">
                <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?>
            </div>
        <?php endif; ?>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Profil</div>
                <div class="card-body p-4 pb-1">
                    <center>
                        <form action="<?= base_url('user/image'); ?>" method="POST" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <div alt="<?= user()->image_user; ?>" style="width: 250px;border-radius:50%; height:250px; background:url('<?= base_url('assets/images/user/' . user()->image_user); ?>') center center; background-size: 350px;background-repeat: no-repeat;"></div>
                            <div class="mt-5">
                                <label for="formFile" class="form-label">Update Profil</label>
                                <input class="form-control" type="file" id="formFile" name="image_user" required>
                                <input type="hidden" value="<?= user()->id; ?>" name="id">
                                <input type="hidden" value="<?= user()->image_user; ?>" name="nama_foto">
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </center>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">Informasi Profi</div>
                <div class="card-body">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <!-- <a class="nav-link active" id="home-tab" data-bs-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Edit</a> -->
                        </li>
                        <!-- <li class="nav-item" role="presentation">
                            <a class="nav-link" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Reset Password</a>
                        </li> -->
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <!-- Edit Fullname -->
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <form action="<?= base_url('user/username') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" value="<?= user()->id; ?>" name="id">
                                <div class="form-group mt-4">
                                    <label>Username</label>
                                    <input type="text" class="form-control" value="<?= user()->username; ?>" disabled>
                                </div>
                                <div class="form-group mt-4">
                                    <label>Fullname</label>
                                    <input type="text" class="form-control" name="fullname" value="<?= user()->fullname; ?>" required>
                                </div>
                                <div class="form-group mt-4">
                                    <label>Email</label>
                                    <input type="text" class="form-control" value="<?= user()->email; ?>" disabled>
                                </div>
                                <div class="mt-4 mb-2">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                        <!-- Reset Password
                        <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <?= view('Myth\Auth\Views\_message_block') ?>
                            <form action="<?= base_url('user/resetPassword') ?>" method="post">
                                <?= csrf_field() ?>
                                <div class="form-group mt-4">
                                    <label for="current_password">Password Lama</label>
                                    <input type="password" class="form-control" name="current_password" required>
                                </div>
                                <div class="form-group mt-4">
                                    <label for="new_password">Password Baru</label>
                                    <input type="password" class="form-control" name="new_password" required>
                                </div>
                                <div class="form-group mt-4">
                                    <label for="confirm_password">Konfirmasi Password Baru</label>
                                    <input type="password" class="form-control" name="confirm_password" required>
                                </div>
                                <button class="btn btn-primary shadow-lg mt-3">Ganti Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    function setupTogglePassword(inputId, toggleId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const toggleButton = document.getElementById(toggleId);
        const icon = document.getElementById(iconId);

        toggleButton.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        });
    }

    setupTogglePassword('new_password', 'toggleNewPassword', 'iconNewPassword');
    setupTogglePassword('confirm_password', 'toggleConfirmPassword', 'iconConfirmPassword'); -->
                        </script>
                        <?= $this->endSection(); ?>