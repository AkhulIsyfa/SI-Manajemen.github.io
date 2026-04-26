<div class="modal fade" id="modalKaryawan" tabindex="-1" aria-labelledby="modalKaryawanLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalKaryawanLabel">Pilih Karyawan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>Nama Karyawan</th>
                            <th>Gaji Pokok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataKaryawan as $value) : ?>
                            <tr>
                                <td><?= esc($value['nama_karyawan']) ?></td>
                                <td><?= number_format($value['gaji_pokok'], 0, ',', '.') ?></td>
                                <td>
                                    <button class="btn btn-success btn-sm"
                                        data-id="<?= $value['id'] ?>"
                                        data-nama="<?= esc($value['nama_karyawan']) ?>"
                                        data-gaji="<?= $value['gaji_pokok'] ?>"
                                        onclick="pilihKaryawan(this)">
                                        Pilih
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function pilihKaryawan(btn) {
        var id = $(btn).data('id');
        var nama = $(btn).data('nama');
        var gaji = $(btn).data('gaji');

        $('#idKaryawan').val(id);
        $('#dataKaryawan').val(nama);
        $('#gaji_pokok').val(gaji);
        $('#modalKaryawan').modal('hide');
        hitungTotalGaji();
    }
</script>