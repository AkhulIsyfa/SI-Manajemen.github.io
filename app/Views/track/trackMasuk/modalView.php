<div class="modal fade text-left" id="dataAset" tabindex="-1" role="dialog" aria-labelledby="myModalLabel160" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title white" id="myModalLabel160">Data Aset</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <i data-feather="x"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table" id="table1">
                        <thead class="table-primary" style="text-align: center;">
                            <tr>
                                <th>Action</th>
                                <th>Aset</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Satuan</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody style="text-align: center;">
                            <?php
                            function Rupiah($angka)
                            {
                                return "Rp " . number_format($angka, 2, ',', '.');
                            }
                            foreach ($dataAset as $value) : ?>
                                <tr>
                                    <td>
                                        <button type="button"
                                            class="btn btn-primary rounded-pill btn-sm btn-select-aset"
                                            data-id="<?= $value['id']; ?>"
                                            data-aset="<?= $value['nama_aset']; ?>"
                                            data-kategori="<?= $value['nama_kategori']; ?>"
                                            data-satuan="<?= $value['satuan']; ?>"
                                            data-jumlah="<?= $value['jumlah']; ?>"
                                            data-hargasatuan="0">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </td>
                                    <td><?= $value['nama_aset']; ?></td>
                                    <td><?= $value['nama_kategori']; ?></td>
                                    <td><?= $value['jumlah']; ?></td>
                                    <td><?= $value['satuan']; ?></td>
                                    <td><?= Rupiah($value['total']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $(document).on('click', '.btn-select-aset', function() {
            const btn = $(this);
            const id = btn.data('id');
            const aset = btn.data('aset');
            const kategori = btn.data('kategori');
            const jumlah = btn.data('jumlah');
            const satuan = btn.data('satuan');

            if ($(`#row-aset-${id}`).length > 0) return;

            let html = `
                <tr id="row-aset-${id}">
                    <input type="hidden" name="id_aset[]" value="${id}">
                    <input type="hidden" name="jumlah[]" value="${jumlah}">
                    <input type="hidden" name="berita_acara[]" value="${aset}">
                    <td>${aset}</td>
                    <td>${kategori}</td>
                    <td>
                        <div class="input-group">
                            <input type="number" class="form-control" name="jumlah_masuk[]" required>
                            <span class="input-group-text">${satuan}</span>
                        </div>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-text">IDR</span>
                            <input type="number" class="form-control" name="harga_masuk[]" required>
                        </div>
                    </td>
                    <td>
                        <input type="text" class="form-control" name="ket[]" required>
                    </td>
                </tr>
            `;

            $('#tableData').append(html);
            btn.prop('disabled', true);

            // ✅ Tutup modal setelah pilih
            const modal = document.getElementById('dataAset');
            const modalInstance = bootstrap.Modal.getInstance(modal);
            modalInstance.hide();
        });
    });
</script>