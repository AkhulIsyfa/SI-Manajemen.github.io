<?= $this->extend('templates/admin'); ?>
<?= $this->section('title'); ?>
Okazakki Farm | Dashboard
<?= $this->endSection(); ?>
<link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
<?= $this->section('titlePage'); ?>
<?= $this->endSection(); ?>
<?= $this->section('content'); ?>
<?php
$no = 1;
function Rupiah($angka)
{
    $hasil = "Rp " . number_format($angka, 2, ',', '.');
    return $hasil;
}
?>
<div class="col-12 col-lg-12">
    <?php if (in_groups('admin') == true) { ?>
        <div class="row justify-content-center">
            <!-- <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-3 py-4-5">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="stats-icon purple">
                                    <i class="iconly-boldLogin"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="text-muted font-semibold">Barang Masuk</h6>
                                <h6 class="font-extrabold mb-0 bs-teal"><?= Rupiah($totalMasuk); ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-3 py-4-5">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="stats-icon blue">
                                    <i class="iconly-boldLogout"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="text-muted font-semibold">Barang Keluar</h6>
                                <h6 class="font-extrabold mb-0"><?= $totalUnitKeluar; ?> Unit</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-3 py-4-5">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="stats-icon green">
                                    <i class="iconly-boldChart"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="text-muted font-semibold">Laba</h6>
                                <h6 class="font-extrabold mb-0 bs-teal"><?= Rupiah($totalLabaBersih); ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body px-3 py-4-5">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="stats-icon red">
                                    <i class="iconly-boldChart"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="text-muted font-semibold"> Pengeluaran</h6>
                                <h6 class="font-extrabold mb-0"><?= Rupiah($totalCost); ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Hasil Panen</h4>
                </div>
                <div class="card-body">
                    <div id="mychart"></div>
                </div>
            </div>
        </div>

        <!-- GLOBAL FILTER (tahun) tetap ada jika mau dipakai sebagai shortcut -->
        <div class="d-flex justify-content-end align-items-center mb-3 gap-2">
            <label for="filter-tahun-global" class="fw-bold mb-0">Tahun:</label>
            <select id="filter-tahun-global" class="form-select form-select-sm w-auto">
                <?php for ($y = date('Y'); $y >= 2020; $y--) : ?>
                    <option value="<?= $y; ?>"><?= $y; ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="row g-4">
            <!-- Bar Chart – Hasil Panen per Bulan -->
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">📊 Hasil Panen per Bulan</h5>
                        <div class="d-flex gap-2">
                            <select id="filter-bulan-tahun-panen" class="form-select form-select-sm w-auto">
                                <?php for ($y = date('Y'); $y >= 2020; $y--) : ?>
                                    <option value="<?= $y; ?>"><?= $y; ?></option>
                                <?php endfor; ?>
                            </select>
                            <select id="filter-komoditas-panen" class="form-select form-select-sm w-auto">
                                <option value="">Semua Komoditas</option>
                                <!-- option isi dari backend -->
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="chart-panen-bulanan" style="min-height:320px"></div>
                    </div>
                </div>
            </div>

            <!-- Pie Chart – Persentase Panen per Kebun -->
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">🥬 Persentase Panen per Kebun</h5>
                        <div class="d-flex gap-2">
                            <select id="filter-tahun-pie-kebun" class="form-select form-select-sm w-auto">
                                <?php for ($y = date('Y'); $y >= 2020; $y--) : ?>
                                    <option value="<?= $y; ?>"><?= $y; ?></option>
                                <?php endfor; ?>
                            </select>
                            <select id="filter-komoditas-pie-kebun" class="form-select form-select-sm w-auto">
                                <option value="">Semua Komoditas</option>
                                <!-- option isi dari backend -->
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="chart-panen-kebun" style="min-height:320px"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <!-- Line Chart – Tren Panen & Kerugian -->
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">📈 Tren Panen & Kerugian per Bulan</h5>
                        <div class="d-flex gap-2">
                            <select id="filter-tahun-line" class="form-select form-select-sm w-auto">
                                <?php for ($y = date('Y'); $y >= 2020; $y--) : ?>
                                    <option value="<?= $y; ?>"><?= $y; ?></option>
                                <?php endfor; ?>
                            </select>
                            <select id="filter-komoditas-line" class="form-select form-select-sm w-auto">
                                <option value="">Semua Komoditas</option>
                                <!-- option isi dari backend -->
                            </select>
                            <select id="filter-kebun-line" class="form-select form-select-sm w-auto">
                                <option value="">Semua Kebun</option>
                                <!-- option isi dari backend -->
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="chart-tren-panen" style="min-height:320px"></div>
                    </div>
                </div>
            </div>

            <!-- Bar Chart – Grade Panen -->
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">🏷️ Grade Panen</h5>
                        <div class="d-flex gap-2">
                            <select id="filter-tahun-grade" class="form-select form-select-sm w-auto">
                                <?php for ($y = date('Y'); $y >= 2020; $y--) : ?>
                                    <option value="<?= $y; ?>"><?= $y; ?></option>
                                <?php endfor; ?>
                            </select>
                            <select id="filter-komoditas-grade" class="form-select form-select-sm w-auto">
                                <option value="">Semua Komoditas</option>
                                <!-- option isi dari backend -->
                            </select>
                            <select id="filter-kebun-grade" class="form-select form-select-sm w-auto">
                                <option value="">Semua Kebun</option>
                                <!-- option isi dari backend -->
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="chart-grade-panen" style="min-height:320px"></div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>


<script src="<?= base_url('assets/apex/apexcharts.js') ?>"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="<?= base_url('assets/js/dashboard.js') ?>"></script>


<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>
<script src="<?= base_url('assets/apex/apexcharts.js') ?>"></script>
<script>
    console.log('test')
</script>
<script>
    function valueYear() {
        var mm = $('#selected_year').val();
        $.ajax({
            url: "<?php echo site_url('dashboard/getDataReport') ?>",
            type: 'POST',
            ml: mm,
            success: function(ml) {
                console.log(ml)

            },
        });

    };
</script>
<script>
    $(document).ready(function() {
        getDataReport()
    })

    function getDataReport(thn) {

        // $("#penjualan_charts").html("Loading...");
        $.ajax({
            type: "POST",
            url: "<?php echo site_url('dashboard/getDataReport') ?>",
            data: {
                "tahun": thn
            },
            dataType: "json",
            async: true,
            cache: false,
            success: function(response) {
                console.log(response); // cek data

                chart.updateOptions({
                    tooltip: {
                        y: {
                            formatter: function(value, {
                                series,
                                seriesIndex,
                                dataPointIndex,
                                w
                            }) {
                                let berat = response.kg[dataPointIndex] ?? 0;
                                return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",") +
                                    ' | Berat: ' + berat + ' Kg';
                            }
                        }
                    }
                });

                chart.updateSeries([{
                    name: 'Total Panen',
                    data: response.rupiah
                }]);
            }

        });
    }
    var options = {
        series: [],
        chart: {
            type: 'bar',
            height: 350
        },
        xaxis: {
            categories: ['Jan', 'Feb', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agust', 'Sept', 'Okt', 'Nov', 'Des']
        },
    };
    var chart = new ApexCharts(document.querySelector("#mychart"), options);
    chart.render();
</script>

<?= $this->endSection(); ?>