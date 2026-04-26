<?php if (isset($value) && is_array($value)): ?>
    <div class="modal fade" id="modalDetailPanen<?= $value['id']; ?>" tabindex="-1"
        aria-labelledby="modalDetailPanenLabel<?= $value['id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalDetailPanenLabel<?= $value['id']; ?>">
                        Detail Panen
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <p><strong>Tanggal Panen:</strong> <?= $value['tanggal_panen']; ?></p>
                    <p><strong>Kebun:</strong> Desa <?= $value['nama_kebun']; ?> - <?= $value['kode_kebun']; ?></p>
                    <p><strong>Berat Panen:</strong> <?= $value['berat'] . ' ' . $value['satuan']; ?></p>
                    <p><strong>Berat Tersisa:</strong> <?= $value['berat_tersisa'] . ' ' . $value['satuan']; ?></p>
                    <p><strong>Grade:</strong> <?= $value['grade']; ?></p>
                    <p><strong>Kerugian:</strong> <?= number_format($value['kerugian'], 2, ',', '.'); ?></p>

                    <!-- Keterangan lengkap ditampilkan di modal -->
                    <hr>
                    <p><strong>Keterangan:</strong></p>
                    <p><?= nl2br(htmlspecialchars($value['ket_panen'] ?? '-')) ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>