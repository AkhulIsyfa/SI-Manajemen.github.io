<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki | Salary
<?= $this->endSection(); ?>

<?= $this->section('titlePage'); ?>
Edit Data Salary
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<section class="section">
    <?php if ($validation->hasError('price_salary')) : ?>
        <div class="alert alert-light-danger color-danger">
            <i class="bi bi-exclamation-circle"></i> <?= $validation->listErrors() ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-light-success color-success">
            <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('salary/update/' . $salary['id']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="card">
            <div class="card-body mt-4">

                <div class="form-group mb-3">
                    <label class="form-label">Nama Karyawan</label>
                    <input type="text" class="form-control" value="<?= $salary['nama_karyawan'] ?>" disabled>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">Gaji</label>
                    <input type="number" class="form-control" name="price_salary"
                        value="<?= old('price_salary', $salary['price_salary']) ?>">
                    <?php if ($validation->hasError('price_salary')) : ?>
                        <small class="text-danger"><?= $validation->getError('price_salary') ?></small>
                    <?php endif; ?>
                </div>

                <div class="form-group mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea class="form-control" name="catatan" rows="3"><?= old('catatan', $salary['catatan'] ?? '') ?></textarea>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="<?= base_url('salary'); ?>" class="btn btn-primary ">
                        Kembali
                    </a>
                    <button type="submit" class=" btn-primary">
                        Simpan
                    </button>
                </div>
            </div>
        </div>
    </form>
</section>
<?= $this->endSection(); ?>