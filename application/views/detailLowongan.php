<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>CareerHub | Lowongan Pekerjaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4b2aad;
            --primary-dark: #2e186a;
            --secondary: #8f7cf3;
            --bg: #f4f2ff;
            --white: #ffffff;
            --text: #2b2b2b;
        }

        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
        }

        /* NAV */
        .navbar {
            background: #fff;
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .05);
        }

        .navbar h2 {
            color: var(--primary);
            margin: 0
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            padding: 100px 60px;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 15px
        }

        /* JOB LIST */
        .section {
            padding: 80px 60px
        }

        .jobs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .job-card {
            background: #fff;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .07);
        }

        .job-card h3 {
            color: var(--primary)
        }

        .job-card button {
            margin-top: 20px;
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
        }

        /* MODAL DETAIL */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, .5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 100;
        }

        .modal-content {
            background: #fff;
            width: 90%;
            max-width: 800px;
            border-radius: 20px;
            padding: 40px;
            max-height: 90vh;
            overflow: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            color: var(--primary)
        }

        .close {
            cursor: pointer;
            font-size: 22px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }

        .badge {
            display: inline-block;
            background: var(--secondary);
            color: #fff;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .apply-btn {
            width: 100%;
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
        }

        ul {
            padding-left: 18px
        }

        @media(max-width:768px) {
            .detail-grid {
                grid-template-columns: 1fr
            }

            .section,
            .hero {
                padding: 60px 20px
            }
        }
    </style>
</head>

<body>

    <div class="navbar">
        <h2>CareerHub</h2>
    </div>

    <section class="hero">
        <h1>Lowongan Pekerjaan</h1>
        <p>Temukan posisi terbaik sesuai keahlian Anda</p>
    </section>

    <section class="section">
        <div class="jobs">
            <div class="job-card">
                <h3>Web Developer</h3>
                <p>Full Time • Remote</p>
                <button onclick="openDetail()">Lihat Detail</button>
            </div>
        </div>
    </section>

    <!-- MODAL DETAIL -->
    <div class="modal" id="jobDetail">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Web Developer</h2>
                <span class="close" onclick="closeDetail()">✖</span>
            </div>

            <span class="badge">Full Time • Remote</span>

            <div class="detail-grid">
                <div>
                    <h3>Deskripsi Pekerjaan</h3>
                    <p>
                        Bertanggung jawab dalam pengembangan dan pemeliharaan aplikasi web
                        menggunakan teknologi modern dan best practice.
                    </p>

                    <h3>Kualifikasi</h3>
                    <ul>
                        <li>Minimal D3/S1 Teknik Informatika</li>
                        <li>Menguasai HTML, CSS, JavaScript</li>
                        <li>Pengalaman Framework Laravel / CI</li>
                    </ul>

                    <h3>Tanggung Jawab</h3>
                    <ul>
                        <li>Mengembangkan fitur baru</li>
                        <li>Maintenance sistem</li>
                        <li>Kolaborasi dengan tim UI/UX</li>
                    </ul>
                </div>

                <div>
                    <h3>Benefit</h3>
                    <ul>
                        <li>Gaji Kompetitif</li>
                        <li>Work From Home</li>
                        <li>BPJS & Asuransi</li>
                    </ul>

                    <h3>Info Rekrutmen</h3>
                    <p>
                        HRD: recruitment@careerhub.id<br>
                        Lokasi: Jakarta
                    </p>

                    <button class="apply-btn">Apply Sekarang</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openDetail() {
            document.getElementById("jobDetail").style.display = "flex";
        }

        function closeDetail() {
            document.getElementById("jobDetail").style.display = "none";
        }
    </script>

</body>

</html>