<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>DISC Test Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            margin: 20px;
            font-family: Arial, sans-serif;
        }

        h2 {
            text-align: center;
            font-weight: bold;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 20px;
        }

        .table th,
        .table td {
            text-align: center;
            vertical-align: middle;
        }

        .chart-container {
            width: 100%;
            height: 300px;
        }

        .section-title {
            font-weight: bold;
            margin-top: 20px;
        }

        /* Setting ukuran A4 */
        @page {
            size: A4;
            margin: 20mm;
        }

        @media print {
            body {
                margin: 0;
                -webkit-print-color-adjust: exact;
            }

            .container {
                width: 210mm;
                min-height: 297mm;
                padding: 20mm;
                box-sizing: border-box;
            }
        }



        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #000;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }

        .header-left img {
            height: 60px;
        }

        .header-center {
            text-align: center;
            flex-grow: 1;
        }

        .header-center h2 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
        }

        .header-center p {
            margin: 0;
            font-size: 14px;
        }

        .header-right img {
            height: 60px;
        }


        .info-table td {
            padding: 4px 8px;
            vertical-align: top;
        }

        .info-table .label {
            width: 120px;
            /* atur lebar kolom label */
            white-space: nowrap;
        }

        .info-table .value {
            padding-left: 10px;
        }
    </style>
</head>


<body>
    <div class="header">
        <!-- Logo Kiri -->
        <div class="header-left">
            <img src="<?= base_url() ?>assets/images/logotvip.png" alt="Logo TVIP">
        </div>

        <!-- Teks Tengah -->
        <div class="header-center">
            <h2>PT. TIRTA VARIA INTIPRATAMA</h2>
            <p>Hasil Psikotes Online Calon Kandidat</p>
        </div>

        <!-- Logo Kanan -->
        <div class="header-right">
        </div>
    </div>



    <!-- Judul -->

    <!-- Biodata -->
    <table class="table text-left table-borderless w-50">
        <tr>
            <td><b>Name</b></td>
            <td> : <?= $psikotest->usernama ?></td>
        </tr>

        <tr>
            <td><b>Tgl</b></td>
            <td> :<?= $psikotest->tanggal_user ?></td>
        </tr>
    </table>
    <hr>
    <!-- Tabel Skor -->


    <h2>DISC TEST</h2>
    <p class="subtitle">Personality System Graph Page</p>

    <?php
    $hasilD = (int)$psikotest->MOST_D - (int)$psikotest->LEAST_D;
    $hasilI = (int)$psikotest->MOST_I - (int)$psikotest->LEAST_I;
    $hasilS = (int)$psikotest->MOST_S - (int)$psikotest->LEAST_S;
    $hasilC = (int)$psikotest->MOST_C - (int)$psikotest->LEAST_C;


    // echo $keyTertinggi;




    $most = [(int)$psikotest->MOST_D, (int)$psikotest->MOST_I, (int)$psikotest->MOST_S, (int)$psikotest->MOST_C];
    $least = [(int)$psikotest->LEAST_D, (int)$psikotest->LEAST_I, (int)$psikotest->LEAST_S, (int)$psikotest->LEAST_C];
    $chg = [$hasilD, $hasilI, $hasilS, $hasilC];
    ?>

    <table class="table table-bordered">
        <thead class="table-secondary">
            <tr>
                <th>LINE</th>
                <th>D</th>
                <th>I</th>
                <th>S</th>
                <th>C</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>M</td>
                <td><?= $psikotest->MOST_D ?></td>
                <td><?= $psikotest->MOST_I ?></td>
                <td><?= $psikotest->MOST_S ?></td>
                <td><?= $psikotest->MOST_C ?></td>
                <td><?= $hasilD ?></td>
            </tr>
            <tr>
                <td>L</td>
                <td><?= $psikotest->LEAST_D ?></td>
                <td><?= $psikotest->LEAST_I ?></td>
                <td><?= $psikotest->LEAST_S ?></td>
                <td><?= $psikotest->LEAST_C ?></td>
                <td><?= $hasilD ?></td>
            </tr>
            <tr>
                <td>CHG</td>
                <td><?= $hasilD ?></td>
                <td><?= $hasilI ?></td>
                <td><?= $hasilS ?></td>
                <td><?= $hasilC ?></td>
                <td><?php echo ($psikotest->MOST_0 - $psikotest->LEAST_0) ?></td>
            </tr>
        </tbody>
    </table>

    <!-- Charts -->
    <div class="row">
        <div class="col-md-4">
            <h6 class="text-center">GRAPH 1 MOST</h6>
            <canvas id="chartMost" class="chart-container"></canvas>
        </div>
        <div class="col-md-4">
            <h6 class="text-center">GRAPH 2 LEAST</h6>
            <canvas id="chartLeast" class="chart-container"></canvas>
        </div>
        <div class="col-md-4">
            <h6 class="text-center">GRAPH 3 CHANGE</h6>
            <canvas id="chartChange" class="chart-container"></canvas>
        </div>
    </div>

    <!-- Deskripsi -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="section-title">Mask Public Self</div>
            <ul>
                <li><?php

                    if (!empty($maskPublicSelf) && isset($maskPublicSelf->strStrengths)) {
                        echo $maskPublicSelf->strStrengths;
                    } else {
                        echo "Data tidak ditemukan";
                    }


                    ?></li>
            </ul>
        </div>
        <div class="col-md-4">
            <div class="section-title">Core Private Self</div>
            <ul>
                <li>
                    <?php
                    if (!empty($corePrivateSelf) && isset($corePrivateSelf->strStrengths)) {
                        echo $corePrivateSelf->strStrengths;
                    } else {
                        echo "Data tidak ditemukan";
                    }

                    ?>
                </li>
            </ul>
        </div>
        <div class="col-md-4">
            <div class="section-title">Mirror Perceived Self</div>
            <ul>
                <li> <?php

                        echo $mirrorPerceivedSelf->strStrengths;
                        ?>
                </li>
            </ul>
        </div>
    </div>

    <div class="section-title">Deskripsi Kepribadian</div>
    <p>
        <?php
        echo $deskripsiKepribadian->strDescription;
        ?>
    </p>



    <hr>

    <div class="section-title">2. HASIL M. B. T. I</div>
    <table class="table table-bordered ">
        <thead>
            <tr>
                <th>Kelebihan</th>
                <th>Kekurangan</th>
                <th>Hasil</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <?php echo $psikotest->jawaban_mbti_kelebihan; ?>
                </td>
                <td>

                    <?php echo $psikotest->jawaban_mbti_kekurangan; ?>
                </td>
                <td>
                    <?php echo $psikotest->jawaban_mbti; ?>

                </td>
            </tr>
        </tbody>
    </table>

    <hr>
    <!-- Hasil Ketelitian -->
    <div class="section-title">3. HASIL KETELITIAN</div>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>B</th>
                <th>S</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= $psikotest->HASIL_B ?></td>
                <td><?= $psikotest->HASIL_S ?></td>
                <td><?= $psikotest->TOTAL_KETELITIAN_1 ?></td>
            </tr>
        </tbody>
    </table>

    <hr>

    <div class="section-title">4. HASIL KETELITIAN 2</div>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Jawaban 1</th>
                <th>Jawaban 2</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $psikotest->HASIL_JAWABAN_1 ?></td>
                <td><?php echo $psikotest->HASIL_JAWABAN_1 ?></td>
                <td> <?php $ketelitian = ($psikotest->HASIL_JAWABAN_1 + $psikotest->HASIL_JAWABAN_2) / 2; ?>
                    <?php echo $ketelitian; ?>
                </td>
            </tr>
        </tbody>
    </table>

    <script>
        // Data chart
        const labels = ['D', 'I', 'S', 'C'];
        // const most = [6, 8, 6, 4];
        const most = [<?= (int)$psikotest->MOST_D ?>, <?= (int)$psikotest->MOST_I ?>, <?= (int)$psikotest->MOST_S ?>, <?= (int) $psikotest->MOST_C ?>];

        const least = [<?= (int)$psikotest->LEAST_D ?>, <?= (int)$psikotest->LEAST_I ?>, <?= (int)$psikotest->LEAST_S ?>, <?= (int) $psikotest->LEAST_C ?>];
        const change = [<?= (int)$hasilD ?>, <?= (int)$hasilI ?>, <?= (int)$hasilS ?>, <?= (int) $hasilC ?>];

        // Config function
        function createChart(ctx, label, data, color) {
            return new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: label,
                        data: data,
                        borderColor: color,
                        backgroundColor: color,
                        fill: false,
                        tension: 0.3,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // Render charts
        createChart(document.getElementById('chartMost'), 'MOST', most, 'blue');
        createChart(document.getElementById('chartLeast'), 'LEAST', least, 'green');
        createChart(document.getElementById('chartChange'), 'CHANGE', change, 'red');

        // Auto Print setelah halaman selesai render
        window.onload = function() {
            setTimeout(() => {
                window.print();
            }, 1000); // kasih delay 1 detik supaya chart ter-render dulu
        }
    </script>
</body>

</html>