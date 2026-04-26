// === render siklus ===
function loadSiklusTanam(idKebun) {
  fetch(baseUrl + "/siklus/blok/" + idKebun)
    .then((res) => res.json())
    .then((data) => {
      let tbody = document.getElementById("siklus_tanam_list");
      tbody.innerHTML = "";

      if (!data || data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" class="text-center">Belum ada data siklus</td></tr>`;
      } else {
        data.forEach((row, index) => {
          tbody.innerHTML += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${row.kode_kebun ?? "-"}</td>
                            <td>${row.nama_komoditas ?? "-"}</td>
                            <td>${row.tanggal_tanam ?? "-"}</td>
                            <td>${row.estimasi_panen ?? "-"}</td>
                            <td>${row.status ?? "-"}</td>
                            <td>
                                <button class="btn btn-warning btn-sm btn-edit-siklus"
                                    data-id="${row.id}"
                                    data-komoditas="${row.id_komoditas}"
                                    data-tanggal="${row.tanggal_tanam}"
                                    data-estimasi="${row.estimasi_panen}"
                                    data-status="${row.status}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-danger btn-sm btn-delete-siklus"
                                    data-id="${row.id}"
                                    data-nama="${row.nama_komoditas}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
        });
      }
    });
}

// === tambah siklus ===
document
  .getElementById("formAddSiklus")
  .addEventListener("submit", function (e) {
    e.preventDefault();
    let formData = new FormData(this);

    fetch(baseUrl + "/siklus/store", {
      method: "POST",
      body: formData,
    })
      .then((res) => res.json())
      .then((result) => {
        if (result.success) {
          let idKebun = document.getElementById("id_kebun").value;
          loadSiklusTanam(idKebun);
          bootstrap.Modal.getInstance(
            document.getElementById("modalAddSiklus")
          ).hide();
          this.reset();
        } else {
          alert("Gagal tambah siklus: " + result.message);
        }
      });
  });

// === edit siklus ===
document
  .getElementById("formEditSiklus")
  .addEventListener("submit", function (e) {
    e.preventDefault();
    let id = document.getElementById("edit_siklus_id").value;
    let formData = new FormData(this);

    fetch(baseUrl + "/siklus/update/" + id, {
      method: "POST",
      body: formData,
    })
      .then((res) => res.json())
      .then((result) => {
        if (result.success) {
          let idKebun = document.getElementById("id_kebun").value;
          loadSiklusTanam(idKebun);
          bootstrap.Modal.getInstance(
            document.getElementById("modalEditSiklus")
          ).hide();
        } else {
          alert("Gagal update siklus: " + result.message);
        }
      });
  });

// === hapus siklus ===
document
  .getElementById("formDeleteSiklus")
  .addEventListener("submit", function (e) {
    e.preventDefault();
    let id = document.getElementById("delete_siklus_id").value;

    fetch(baseUrl + "/siklus/delete/" + id, {
      method: "POST",
    })
      .then((res) => res.json())
      .then((result) => {
        if (result.success) {
          let idKebun = document.getElementById("id_kebun").value;
          loadSiklusTanam(idKebun);
          bootstrap.Modal.getInstance(
            document.getElementById("modalDeleteSiklus")
          ).hide();
        } else {
          alert("Gagal hapus siklus: " + result.message);
        }
      });
  });
