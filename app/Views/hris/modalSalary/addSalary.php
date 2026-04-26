<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?> Okazakki | Gaji <?= $this->endSection(); ?>
<?= $this->section('titlePage'); ?> Tambah Data Gaji <?= $this->endSection(); ?>
<?= $this->section('content'); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<section class="section">
    <?php if ($validation->hasError('id_karyawan') or $validation->hasError('price_salary')) { ?>
        <div class="alert alert-light-danger color-danger">
            <i class="bi bi-exclamation-circle"></i> <?= $validation->listErrors() ?>
        </div>
    <?php } ?>
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-light-success color-success">
            <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('pesan') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('salary/simpan'); ?>" method="POST" id="formSalary">
        <?= csrf_field() ?>
        <div class="card">
            <div class="card-body mt-4">
                <!-- Pilih Karyawan -->
                <div class="form-group col-md-7">
                    <label>Data Karyawan</label>
                    <div class="input-group">
                        <input type="hidden" name="id_karyawan" id="idKaryawan" required>
                        <input type="text" class="form-control" id="dataKaryawan" readonly>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalKaryawan">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <!-- Filter Bulan & Tahun -->
                <div class="row mt-3 align-items-end">
                    <div class="col-md-3">
                        <label>Bulan</label>
                        <select id="filter_bulan" class="form-control">
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?= $m ?>" <?= date('m') == $m ? 'selected' : '' ?>>
                                    <?= date('F', mktime(0, 0, 0, $m, 1)) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Tahun</label>
                        <select id="filter_tahun" class="form-control">
                            <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                                <option value="<?= $y ?>" <?= date('Y') == $y ? 'selected' : '' ?>>
                                    <?= $y ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary w-50" id="btnTampilkanRekap">
                            Cari
                        </button>
                    </div>
                </div>

                <!-- Tabel Rekap Presensi -->
                <table class="table table-bordered mt-3" id="tableRekap">
                    <thead>
                        <tr>
                            <th>Hadir</th>
                            <th>Izin</th>
                            <th>Sakit</th>
                            <th>Total</th>
                            <th>Hari Kerja</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td id="rekap_hadir">0</td>
                            <td id="rekap_izin">0</td>
                            <td id="rekap_sakit">0</td>
                            <td id="rekap_total">0</td>
                            <td id="rekap_hari_kerja"><?= $totalHariKerja ?? 0 ?></td>
                        </tr>
                    </tbody>
                </table>
                <!-- Gaji Pokok -->
                <div class="form-group mt-3">
                    <label>Gaji Pokok</label>
                    <input type="number" id="gaji_pokok" class="form-control" readonly>
                </div>

                <!-- Input Manual Jumlah Hari Hadir & Hari Kerja -->
                <div class="form-group mt-3">
                    <label>Jumlah Hari Hadir</label>
                    <input type="number" id="jumlah_hadir" name="jumlah_presensi_input" class="form-control" required>
                </div>
                <div class="form-group mt-3">
                    <label>Jumlah Hari Kerja Bulan Ini</label>
                    <input type="number" id="hari_kerja" name="total_hari_kerja_input" class="form-control" required>
                </div>

                <!-- Total Gaji -->
                <div class="form-group mt-3">
                    <label>Total Gaji</label>
                    <input type="number" id="total_gaji_display" class="form-control" readonly>
                    <input type="hidden" id="price_salary" name="price_salary" required>
                </div>

                <!-- Catatan -->
                <div class="form-group mt-3">
                    <label for="catatan">Catatan</label>
                    <textarea name="catatan" id="catatan" class="form-control"><?= old('catatan') ?></textarea>
                </div>

                <!-- Button -->
                <div class="d-flex mt-3">
                    <a href="<?= base_url('salary'); ?>" class="btn btn-primary me-2"> Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</section>

<?= $this->include('hris/modalSalary/modalView'); ?>

<script>
    <?php foreach ($dataKaryawan as $value) : ?>

        function tampilData<?= $value['id'] ?>() {
            const d = '#select<?= $value['id'] ?>';
            const idKaryawan = $(d).data('id');
            const namaKaryawan = $(d).data('nama');
            const gajiPokok = $(d).data('gaji');

            $('#idKaryawan').val(idKaryawan);
            $('#dataKaryawan').val(namaKaryawan);
            $('#gaji_pokok').val(gajiPokok);
            hitungTotalGaji();
        }
    <?php endforeach; ?>

    function hitungTotalGaji() {
        const gajiPokok = parseFloat($('#gaji_pokok').val()) || 0;
        const jumlahHadir = parseFloat($('#jumlah_hadir').val()) || 0;
        const hariKerja = parseFloat($('#hari_kerja').val()) || 1;
        const totalGaji = (gajiPokok / hariKerja) * jumlahHadir;
        $('#total_gaji_display').val(Math.round(totalGaji));
        $('#price_salary').val(Math.round(totalGaji));
    }

    $(document).ready(function() {
        // Hitung total gaji otomatis
        $('#jumlah_hadir, #hari_kerja').on('input', hitungTotalGaji);
        $('#formSalary').on('submit', hitungTotalGaji);

        // Tombol tampilkan rekap
        $('#btnTampilkanRekap').on('click', function() {
            var idKaryawan = $('#idKaryawan').val();
            var bulan = $('#filter_bulan').val();
            var tahun = $('#filter_tahun').val();

            if (!idKaryawan) {
                alert('Pilih karyawan terlebih dahulu');
                return;
            }

            $.ajax({
                url: "<?= base_url('salary/getPresensiSummary') ?>",
                type: "POST",
                data: {
                    id_karyawan: idKaryawan,
                    bulan: bulan,
                    tahun: tahun
                },
                dataType: "json",
                success: function(data) {
                    $('#rekap_hadir').text(data.hadir);
                    $('#rekap_izin').text(data.izin);
                    $('#rekap_sakit').text(data.sakit);
                    $('#rekap_total').text(data.total);
                    $('#rekap_hari_kerja').text(data.hari_kerja); // Senin–Jumat
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    alert('Gagal mengambil data rekap presensi');
                }
            });
        });
    });
</script>

<?= $this->endSection(); ?>