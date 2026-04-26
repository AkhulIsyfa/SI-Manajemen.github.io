<?php if (!empty($blok)): ?>
    <?php foreach ($blok as $b): ?>
        <div class="modal fade" id="modalDetailBlok<?= $b['id'] ?>" tabindex="-1" aria-labelledby="modalDetailLabel<?= $b['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title" id="modalDetailLabel<?= $b['id'] ?>">Detail Blok - <?= esc($b['kode_kebun']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>Kode Kebun</th>
                                <td><?= esc($b['kode_kebun']) ?></td>
                            </tr>
                            <tr>
                                <th>Lokasi</th>
                                <td><?= esc($b['lokasi']) ?></td>
                            </tr>
                            <tr>
                                <th>Komoditas</th>
                                <td><?= esc($b['nama_komoditas']) ?></td>
                            </tr>
                            <tr>
                                <th>Luas</th>
                                <td><?= $b['luas'] ?> <?= $b['satuan'] ?></td>
                            </tr>
                            <!-- Optional jika ingin ditampilkan -->
                            <!--
                            <tr>
                                <th>Tanggal Tanam</th>
                                <td><?= esc($b['tanggal_tanam']) ?></td>
                            </tr>
                            <tr>
                                <th>Estimasi Panen</th>
                                <td><?= esc($b['estimasi_panen']) ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><?= esc($b['status']) ?></td>
                            </tr>
                            -->
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>