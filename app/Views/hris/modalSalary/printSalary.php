<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Gaji</title>
    <link rel="icon" type="image/x-icon" href="/assets/images/logo/favicon.svg">
    <style type="text/css">
        body {
            width: 100%;
            height: 100%;
            margin: -50;
            padding: 0;
            background-color: #FAFAFA;
            font: 10pt "Tahoma";
        }

        #customers {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
            text-align: center;
        }

        #customers td,
        #customers th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        #customers tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        #customers tr:hover {
            background-color: #ddd;
        }

        #customers th {
            padding: 12px 8px;
            background-color: #435ebe;
            color: white;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            padding: 20mm;
            margin: 10mm auto;
            border: 1px #D3D3D3 solid;
            border-radius: 5px;
            background: white;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .subpage {
            padding: 1cm;
            height: 257mm;
        }

        @page {
            size: A4;
            margin: 0;
        }

        @media print {

            html,
            body {
                width: 210mm;
                height: 297mm;
            }

            .page {
                margin: 0;
                border: initial;
                border-radius: initial;
                width: initial;
                min-height: initial;
                box-shadow: initial;
                background: initial;
                page-break-after: always;
            }
        }
    </style>
</head>

<body>
    <div class="book">
        <div class="page">
            <div class="subpage">
                <center>
                    <h2>List Data Gaji</h2>
                    <?php $bulanName = date('F', mktime(0, 0, 0, $bulan, 1)); ?>
                    <p>Periode: <?= $bulanName ?> <?= $tahun ?></p>
                </center>
                <div class="table-responsive">
                    <table id="customers">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal Input</th>
                                <th>Nama Karyawan</th>
                                <th>Gaji</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($dataSalary as $value): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= date('d-m-Y', strtotime($value['tanggal_input'])); ?></td>
                                    <td><?= $value['nama_karyawan']; ?></td>
                                    <td><?= 'Rp ' . number_format($value['price_salary'], 0, ',', '.'); ?></td>
                                    <td><?= esc($value['catatan']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        window.print();
    </script>
</body>

</html>