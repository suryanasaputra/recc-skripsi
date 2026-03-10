<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Line Chart Example</title>
    <!-- Include Chart.js library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Add your CSS and other dependencies -->
    <link href="<?php echo base_url(); ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="<?php echo base_url(); ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="<?php echo base_url(); ?>assets/vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="<?php echo base_url(); ?>assets/vendors/iCheck/skins/flat/green.css" rel="stylesheet">
    <!-- bootstrap-wysiwyg -->
    <link href="<?php echo base_url(); ?>assets/vendors/google-code-prettify/bin/prettify.min.css" rel="stylesheet">
    <!-- Select2 -->
    <link href="<?php echo base_url(); ?>assets/vendors/select2/dist/css/select2.min.css" rel="stylesheet">
    <!-- Switchery -->
    <link href="<?php echo base_url(); ?>assets/vendors/switchery/dist/switchery.min.css" rel="stylesheet">
    <!-- starrr -->
    <link href="<?php echo base_url(); ?>assets/vendors/starrr/dist/starrr.css" rel="stylesheet">
    <!-- bootstrap-daterangepicker -->
    <link href="<?php echo base_url(); ?>assets/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <!-- <script type="text/javascript">
        window.print();
        window.addEventListener('afterprint', (event) => {
            window.location = "<?= base_url(); ?>c_psikotes/datahasilpsikotes";
        });
    </script> -->

    <!-- Custom CSS for layout -->
    <style>
        .chart-container {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
        }

        .chart-item {
            width: 20%;
            /* height: 40%; */
        }
    </style>
</head>

<body>
    <!-- Your HTML content here -->

    <div class="row " style="text-align: center;">
        <div class="col">
            <h1 class='text-center'>LINE CHART DISC PSIKOTEST</h1>
            <h1 class='text-center'>PT TEKNOLOGI INFORMATIKA SOLUSINDO</h1>
        </div>
    </div>
    <hr>
    <br>
    <div class="row mt-4">
        <div class="col mt-4">
            <table>
                <tbody>
                    <tr>
                        <th>
                            NAMA :
                        </th>
                        <th>
                            <?= $disc->usernama; ?> </th>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>
    <?php
    $hasilD = (int)$disc->MOST_D - (int)$disc->LEAST_D;
    $hasilI = (int)$disc->MOST_I - (int)$disc->LEAST_I;
    $hasilS = (int)$disc->MOST_S - (int)$disc->LEAST_S;
    $hasilC = (int)$disc->MOST_C - (int)$disc->LEAST_C;
    ?>
    <div class="row">
        <div class="col">
            <table class='table table-bordered mt-4'>
                <thead>
                    <tr>
                        <th>LINE</th>
                        <th>D</th>
                        <th>I</th>
                        <th>S</th>
                        <th>C</th>
                        <th>*</th>
                        <th>TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>

                        <td>M</td>
                        <td><?= $disc->MOST_D; ?></td>
                        <td><?= $disc->MOST_I; ?></td>
                        <td><?= $disc->MOST_S; ?></td>
                        <td><?= $disc->MOST_C; ?></td>
                        <td><?= $disc->MOST_0; ?></td>
                        <td>24</td>
                    </tr>
                    <tr>

                        <td>L</td>
                        <td><?= $disc->LEAST_D; ?></td>
                        <td><?= $disc->LEAST_I; ?></td>
                        <td><?= $disc->LEAST_S; ?></td>
                        <td><?= $disc->LEAST_C; ?></td>
                        <td><?= $disc->LEAST_0; ?></td>
                        <td>24</td>

                    </tr>
                    <tr>

                        <td>CHG</td>
                        <td><?= $hasilD ?></td>
                        <td><?= $hasilI; ?></td>
                        <td><?= $hasilS ?></td>
                        <td><?= $hasilC ?></td>
                        <td><?= $disc->MOST_0 - $disc->LEAST_0; ?></td>
                        <td>24</td>

                    </tr>

                </tbody>
            </table>
        </div>
    </div>
    <div class="chart-container">
        <!-- Chart 1 -->
        <div class="chart-item">
            <canvas id="myChart1" width="50" height="50"></canvas>
        </div>
        <!-- Chart 2 -->
        <div class="chart-item">
            <canvas id="myChart2" width="50" height="50"></canvas>
        </div>
        <!-- Chart 3 -->

        <div class="chart-item">
            <canvas id="myChart3" width="50" height="50"></canvas>
        </div>
    </div>

    <!-- Include JavaScript file where the chart will be created -->
    <script>
        // Get the canvas element from HTML using its ID
        var ctx1 = document.getElementById('myChart1').getContext('2d');
        var ctx2 = document.getElementById('myChart2').getContext('2d');
        var ctx3 = document.getElementById('myChart3').getContext('2d');

        // Create a new chart object using Chart.js
        var myChart1 = new Chart(ctx1, {
            type: 'line', // Specify the type of chart (line chart)
            data: {
                labels: ['D', 'I', 'S', 'C'],
                datasets: [{
                    label: 'MOST', // Label for the dataset
                    data: [<?= (int)$disc->MOST_D ?>, <?= $disc->MOST_I ?>, <?= $disc->MOST_S ?>, <?= $disc->MOST_C ?>], // Data to be displayed
                    borderColor: 'rgba(153, 102, 255, 0.5)', // Color of the line
                    borderWidth: 5, // Width of the line
                    fill: true // Do not fill the area under the line
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true // Start the y-axis at zero
                        }
                    }]
                }
            }
        });

        // You can create other charts similarly
        var myChart2 = new Chart(ctx2, {
            type: 'line', // Specify the type of chart (line chart)
            data: {
                labels: ['D', 'I', 'S', 'C'],
                datasets: [{
                    label: 'LEAST', // Label for the dataset
                    data: [<?= (int)$disc->LEAST_D ?>, <?= $disc->LEAST_I ?>, <?= $disc->LEAST_S ?>, <?= $disc->LEAST_C ?>], // Data to be displayed
                    borderColor: 'rgba(128, 50, 255, 0.5)', // Color of the line
                    borderWidth: 5, // Width of the line
                    fill: true // Do not fill the area under the line
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true // Start the y-axis at zero
                        }
                    }]
                }
            }
        });

        var myChart3 = new Chart(ctx3, {
            type: 'line', // Specify the type of chart (line chart)
            data: {
                labels: ['D', 'I', 'S', 'C'],
                datasets: [{
                    label: 'CHANGE', // Label for the dataset
                    data: [<?= (int)$hasilD ?>, <?= (int)$hasilI ?>, <?= (int)$hasilS ?>, <?= (int)$hasilC ?>], // Data to be displayed
                    borderColor: 'rgba(153, 102, 255, 0.5)', // Color of the line
                    borderWidth: 5, // Width of the line
                    fill: true // Do not fill the area under the line
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: false // Start the y-axis at zero
                        }
                    }]
                }
            }
        });
    </script>
</body>

</html>