$(document).ready(function () {
  console.log("Dashboard JS loaded ✅");

  // ===============================
  // 📊 1. Hasil Panen per Bulan
  // ===============================
  const chartPanenBulanan = new ApexCharts(
    document.querySelector("#chart-panen-bulanan"),
    {
      chart: { type: "bar", height: 320 },
      series: [{ name: "Total Panen (Rp)", data: [] }],
      xaxis: {
        categories: [
          "Jan",
          "Feb",
          "Mar",
          "Apr",
          "Mei",
          "Jun",
          "Jul",
          "Ags",
          "Sep",
          "Okt",
          "Nov",
          "Des",
        ],
      },
      dataLabels: { enabled: false },
      colors: ["#00b894"],
      tooltip: {
        y: { formatter: (val) => "Rp " + val.toLocaleString("id-ID") },
      },
    }
  );
  chartPanenBulanan.render();

  function loadPanenBulanan() {
    $.ajax({
      url: "<?= site_url('dashboard/getDataReport') ?>",
      type: "POST",
      data: {
        tahun: $("#filter-bulan-tahun-panen").val(),
        komoditas: $("#filter-komoditas-panen").val(),
      },
      dataType: "json",
      success: function (res) {
        chartPanenBulanan.updateSeries([
          { name: "Total Panen", data: res.rupiah },
        ]);
      },
    });
  }
  loadPanenBulanan();
  $("#filter-bulan-tahun-panen, #filter-komoditas-panen").change(
    loadPanenBulanan
  );

  // ===============================
  // 🥬 2. Persentase Panen per Kebun
  // ===============================
  const chartPieKebun = new ApexCharts(
    document.querySelector("#chart-panen-kebun"),
    {
      chart: { type: "pie", height: 320 },
      series: [],
      labels: [],
      legend: { position: "bottom" },
    }
  );
  chartPieKebun.render();

  function loadPanenPerKebun() {
    $.ajax({
      url: "<?= site_url('dashboard/getPanenPerKebun') ?>",
      type: "POST",
      data: {
        tahun: $("#filter-tahun-pie-kebun").val(),
        komoditas: $("#filter-komoditas-pie-kebun").val(),
      },
      dataType: "json",
      success: function (res) {
        chartPieKebun.updateSeries(res.series);
        chartPieKebun.updateOptions({ labels: res.labels });
      },
    });
  }
  loadPanenPerKebun();
  $("#filter-tahun-pie-kebun, #filter-komoditas-pie-kebun").change(
    loadPanenPerKebun
  );

  // ===============================
  // 📈 3. Tren Panen & Kerugian
  // ===============================
  const chartTren = new ApexCharts(
    document.querySelector("#chart-tren-panen"),
    {
      chart: { type: "line", height: 320 },
      stroke: { curve: "smooth" },
      series: [
        { name: "Total Panen (Kg)", data: [] },
        { name: "Kerugian (Kg)", data: [] },
      ],
      colors: ["#00b894", "#d63031"],
      xaxis: {
        categories: [
          "Jan",
          "Feb",
          "Mar",
          "Apr",
          "Mei",
          "Jun",
          "Jul",
          "Ags",
          "Sep",
          "Okt",
          "Nov",
          "Des",
        ],
      },
      yaxis: { title: { text: "Kg" } },
      tooltip: { shared: true },
    }
  );
  chartTren.render();

  function loadTrenPanen() {
    $.ajax({
      url: "<?= site_url('dashboard/getTrenPanen') ?>",
      type: "POST",
      data: {
        tahun: $("#filter-tahun-line").val(),
        komoditas: $("#filter-komoditas-line").val(),
        kebun: $("#filter-kebun-line").val(),
      },
      dataType: "json",
      success: function (res) {
        chartTren.updateSeries([
          { name: "Total Panen (Kg)", data: res.panen },
          { name: "Kerugian (Kg)", data: res.kerugian },
        ]);
      },
    });
  }
  loadTrenPanen();
  $("#filter-tahun-line, #filter-komoditas-line, #filter-kebun-line").change(
    loadTrenPanen
  );

  // ===============================
  // 🏷️ 4. Grade Panen
  // ===============================
  const chartGrade = new ApexCharts(
    document.querySelector("#chart-grade-panen"),
    {
      chart: { type: "bar", height: 320 },
      plotOptions: { bar: { horizontal: true } },
      series: [{ name: "Jumlah Panen (Kg)", data: [] }],
      xaxis: { categories: ["Grade A", "Grade B", "Grade C", "Grade D"] },
      colors: ["#0984e3"],
    }
  );
  chartGrade.render();

  function loadGradePanen() {
    $.ajax({
      url: "<?= site_url('dashboard/getGradePanen') ?>",
      type: "POST",
      data: {
        tahun: $("#filter-tahun-grade").val(),
        komoditas: $("#filter-komoditas-grade").val(),
        kebun: $("#filter-kebun-grade").val(),
      },
      dataType: "json",
      success: function (res) {
        chartGrade.updateSeries([{ data: res.series }]);
      },
    });
  }
  loadGradePanen();
  $("#filter-tahun-grade, #filter-komoditas-grade, #filter-kebun-grade").change(
    loadGradePanen
  );

  // ===============================
  // 🧩 5. Master Dropdown (Komoditas & Kebun)
  // ===============================
  $.ajax({
    url: "<?= site_url('dashboard/getMasterData') ?>",
    type: "GET",
    dataType: "json",
    success: function (res) {
      const komoditas = res.komoditas;
      const kebun = res.kebun;

      // isi dropdown komoditas
      $('select[id*="komoditas"]').each(function () {
        $(this).append(
          komoditas.map((k) => `<option value="${k.id}">${k.nama}</option>`)
        );
      });

      // isi dropdown kebun
      $('select[id*="kebun"]').each(function () {
        $(this).append(
          kebun.map((k) => `<option value="${k.id}">${k.nama}</option>`)
        );
      });
    },
  });
});

<script src="<?= base_url('assets/js/dashboard.js') ?>"></script>;
