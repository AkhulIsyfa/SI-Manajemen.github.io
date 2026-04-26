<!-- Modal Blok Kebun -->
<div class="modal fade" id="modalBlok" tabindex="-1" aria-labelledby="modalBlokLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="table-responsive">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalBlokLabel">Data Blok Kebun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <!-- Tombol Tambah Blok -->
                    <div class="mb-3 text-end">
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAddBlok">
                            <i class="bi bi-plus-circle"></i> Tambah Blok
                        </button>
                    </div>

                    <!-- Hidden input untuk id kebun -->
                    <input type="hidden" id="id_kebun">

                    <!-- Tabel Blok Kebun -->
                    <h6 class="fw-bold">Blok Kebun</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover w-100">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Kebun</th>
                                    <th>Komoditas</th>
                                    <th>Luas</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="kebun_komoditas">
                                <tr>
                                    <td colspan="6" class="text-center">Pilih kebun untuk melihat data</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <!-- Tabel Histori Siklus Tanam -->
                    <h6 class="fw-bold">Histori Siklus Tanam</h6>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Kebun</th>
                                    <th>Komoditas</th>
                                    <th>Tanggal Tanam</th>
                                    <th>Estimasi Panen</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="siklus_tanam_list">
                                <tr>
                                    <td colspan="6" class="text-center">Pilih kebun untuk melihat data</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <?= $this->include('master/modalBlok/modalAdd'); ?>
    <?= $this->include('master/modalBlok/modalEdit'); ?>
    <?= $this->include('master/modalBlok/modalDelete'); ?>