<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disc Test</title>
    <style>
        body {
            background: #f4f6f8;
            font-family: Arial, sans-serif;
        }

        .disc-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .disc-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .disc-badge {
            background: #3498db;
            color: #fff;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }

        .disc-table {
            width: 100%;
            border-collapse: collapse;
        }

        .disc-table td {
            padding: 10px;
            vertical-align: middle;
        }

        .disc-table tr {
            border-bottom: 1px solid #eee;
        }

        .disc-table tr:last-child {
            border-bottom: none;
        }

        .disc-radio {
            text-align: center;
            width: 50px;
        }

        .disc-radio label {
            font-size: 12px;
            color: #555;
            display: block;
        }

        .disc-desc {
            font-size: 14px;
            color: #333;
        }

        .submit {
            width: 100%;
            padding: 16px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 12px;
            border: none;
            background: #2ecc71;
            color: #fff;
            cursor: pointer;
        }

        .submit:hover {
            background: #27ae60;
        }

        @media (max-width: 768px) {
            .disc-desc {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <center>
        <h2>Waktu: <span id="timer"></span></h2>
    </center>

    <form method="post" action="<?= base_url('test/simpanDisc') ?>" id="form_jawab">

        <?php for ($i = 0; $i <= $jumlah_soal; $i++): ?>
            <div class="disc-card">
                <div class="disc-header">
                    <span class="disc-badge">SOAL <?= $i ?></span>
                    <small><b>M</b> = Paling Menggambarkan Diri &nbsp; | &nbsp; <b>L</b> = Paling Tidak Menggambarkan Diri</small>
                </div>

                <table class="disc-table">
                    <?php
                    foreach ($soal as $index => $s): if ($s->tipe_disc == $i): ?>
                            <input type="hidden" name='tipe_disc[]' value='<?= $i ?>'>
                            <tr>
                                <td class="disc-radio">
                                    <label>M</label>
                                    <input type="radio"
                                        class="m"
                                        data-key="<?= $i . '-' . $index ?>"
                                        name="jawaban_disc_m[<?= $i ?>]"
                                        value="<?= $s->jawaban_disc_m ?>">
                                </td>

                                <td class="disc-radio">
                                    <label>L</label>
                                    <input type="radio"
                                        class="l"
                                        data-key="<?= $i . '-' . $index ?>"
                                        name="jawaban_disc_l[<?= $i ?>]"
                                        value="<?= $s->jawaban_disc_l ?>">
                                </td>

                                <td class="disc-desc">
                                    <?= $s->deskripsi_disc ?>
                                </td>
                            </tr>
                    <?php endif;
                    endforeach; ?>
                </table>
            </div>
        <?php endfor; ?>

        <button class="submit" type="submit">Simpan</button>
    </form>

    <script>
        // M & L tidak boleh sama
        $('.m,.l').on('change', function() {
            let key = $(this).data('key');
            let pair = $(this).hasClass('m') ? $('.l[data-key="' + key + '"]') : $('.m[data-key="' + key + '"]');

            if (pair.is(':checked')) {
                alert('M dan L tidak boleh sama');
                $(this).prop('checked', false);
            }

            // Simpan jawaban ke localStorage
            saveToLocalStorage();
        });

        // Fungsi untuk menyimpan data jawaban ke localStorage
        function saveToLocalStorage() {
            const answers = {};
            $('input[type="radio"]:checked').each(function() {
                const name = $(this).attr('name');
                const value = $(this).val();
                answers[name] = value;
            });

            // Simpan data jawaban ke localStorage
            localStorage.setItem('answers', JSON.stringify(answers));
        }

        // Fungsi untuk mengisi form berdasarkan data yang ada di localStorage
        function loadFromLocalStorage() {
            const storedAnswers = JSON.parse(localStorage.getItem('answers'));
            if (storedAnswers) {
                for (const [key, value] of Object.entries(storedAnswers)) {
                    // Pilih radio button yang sudah dipilih sebelumnya
                    $('input[name="' + key + '"][value="' + value + '"]').prop('checked', true);
                }
            }
        }

        // Load data dari localStorage saat halaman dimuat
        $(document).ready(function() {
            loadFromLocalStorage();
        });

        // VALIDASI
        $('#form_jawab').submit(function(event) {
            // Menyimpan jawaban sebelum submit
            saveToLocalStorage();

            for (let i = 1; i <= <?= $jumlah_soal ?>; i++) {
                if (!$('input[name="jawaban_disc_m[' + i + ']"]:checked').length ||
                    !$('input[name="jawaban_disc_l[' + i + ']"]:checked').length) {
                    alert('Semua soal wajib diisi');
                    event.preventDefault(); // Mencegah form disubmit
                    return false;
                }
            }
        });

        // TIMER
        let timeLeft = 600; // Misalnya waktu total 600 detik (10 menit)

        setInterval(() => {
            if (timeLeft <= 0) {
                alert('Waktu habis');
                $('#form_jawab').submit(); // Submit otomatis setelah waktu habis
            }
            let m = Math.floor(timeLeft / 60);
            let s = timeLeft % 60;
            $('#timer').text(m + ':' + (s < 10 ? '0' : '') + s);
            timeLeft--;
        }, 1000);
    </script>

</body>

</html>