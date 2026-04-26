// === render tabel blok ===
function renderTable(data) {
  let tbody = document.getElementById("kebun_komoditas");
  tbody.innerHTML = "";

  if (!data || data.length === 0) {
    tbody.innerHTML = `<tr><td colspan="6" class="text-center">Belum ada data blok</td></tr>`;
    return;
  }

  data.forEach((row, index) => {
    tbody.innerHTML += `
        <tr>
            <td>${index + 1}</td>
            <td>${row.kode_kebun ?? "-"}</td>
            <td>${row.komoditas ?? "-"}</td>
            <td>${row.luas} ${row.satuan ?? ""}</td>
            <td>${row.status ?? "-"}</td>
            <td>
                <button class="btn btn-warning btn-sm btn-edit" 
                    data-id="${row.id}" 
                    data-kode="${row.kode_kebun}" 
                    data-luas="${row.luas}" 
                    data-satuan="${row.id_satuan}">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-danger btn-sm btn-delete" 
                    data-id="${row.id}">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>`;
  });

  // === tombol edit blok ===
  document.querySelectorAll(".btn-edit").forEach((btn) => {
    btn.addEventListener("click", function () {
      document.getElementById("edit_id").value = this.dataset.id;
      document.getElementById("edit_kode_kebun").value = this.dataset.kode;
      document.getElementById("edit_luas").value = this.dataset.luas;
      document.getElementById("edit_satuan").value = this.dataset.satuan;
      document.getElementById("edit_id_kebun").value =
        document.getElementById("id_kebun").value;
      new bootstrap.Modal(document.getElementById("modalEditBlok")).show();
    });
  });

  // === tombol delete blok ===
  document.querySelectorAll(".btn-delete").forEach((btn) => {
    btn.addEventListener("click", function () {
      document.getElementById("delete_id").value = this.dataset.id;
      new bootstrap.Modal(document.getElementById("modalDeleteBlok")).show();
    });
  });
}

// === load blok ketika buka modal kebun ===
function openBlokModal(idKebun) {
  document.getElementById("id_kebun").value = idKebun;
  fetch(baseUrl + "/kebun/detailBlok/" + idKebun)
    .then((res) => res.json())
    .then((data) => renderTable(data.blok));
  new bootstrap.Modal(document.getElementById("modalBlok")).show();
}

// === tombol buka add blok ===
document
  .getElementById("btnOpenAddBlok")
  .addEventListener("click", function () {
    document.getElementById("add_id_kebun").value =
      document.getElementById("id_kebun").value;
    new bootstrap.Modal(document.getElementById("modalAddBlok")).show();
  });

// === submit add blok ===
document.getElementById("formAddBlok").addEventListener("submit", function (e) {
  e.preventDefault();
  let formData = new FormData(this);

  fetch(baseUrl + "/kebun_komoditas/store", {
    method: "POST",
    body: formData,
  })
    .then((res) => res.json())
    .then((result) => {
      if (result.success) {
        let idKebun = document.getElementById("id_kebun").value;
        fetch(baseUrl + "/kebun/detailBlok/" + idKebun)
          .then((res) => res.json())
          .then((data) => renderTable(data.blok));
        bootstrap.Modal.getInstance(
          document.getElementById("modalAddBlok")
        ).hide();
        this.reset();
      } else {
        alert("Gagal tambah blok: " + result.message);
      }
    });
});

// === submit edit blok ===
document
  .getElementById("formEditBlok")
  .addEventListener("submit", function (e) {
    e.preventDefault();
    let id = document.getElementById("edit_id").value;
    let formData = new FormData(this);

    fetch(baseUrl + "/kebun_komoditas/update/" + id, {
      method: "POST",
      body: formData,
    })
      .then((res) => res.json())
      .then((result) => {
        if (result.success) {
          let idKebun = document.getElementById("id_kebun").value;
          fetch(baseUrl + "/kebun/detailBlok/" + idKebun)
            .then((res) => res.json())
            .then((data) => renderTable(data.blok));
          bootstrap.Modal.getInstance(
            document.getElementById("modalEditBlok")
          ).hide();
        } else {
          alert("Gagal update blok");
        }
      });
  });

// === submit delete blok ===
document
  .getElementById("formDeleteBlok")
  .addEventListener("submit", function (e) {
    e.preventDefault();
    let id = document.getElementById("delete_id").value;

    fetch(baseUrl + "/kebun_komoditas/delete/" + id, {
      method: "POST",
    })
      .then((res) => res.json())
      .then((result) => {
        if (result.success) {
          let idKebun = document.getElementById("id_kebun").value;
          fetch(baseUrl + "/kebun/detailBlok/" + idKebun)
            .then((res) => res.json())
            .then((data) => renderTable(data.blok));
          bootstrap.Modal.getInstance(
            document.getElementById("modalDeleteBlok")
          ).hide();
        } else {
          alert("Gagal hapus blok");
        }
      });
  });
