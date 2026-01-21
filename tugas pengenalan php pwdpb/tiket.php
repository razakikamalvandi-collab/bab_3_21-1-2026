<?php
$hasil = false;
$total = 0;
$harga = 0;

$maskapai = [
    "Garuda" => [
        "Eksekutif" => 1500000,
        "Bisnis" => 900000,
        "Ekonomi" => 500000
    ],
    "Merpati" => [
        "Eksekutif" => 1200000,
        "Bisnis" => 800000,
        "Ekonomi" => 400000
    ],
    "Batavia" => [
        "Eksekutif" => 1000000,
        "Bisnis" => 700000,
        "Ekonomi" => 300000
    ]
];

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $pesawat = $_POST['pesawat'];
    $kelas = $_POST['kelas'];
    $jumlah = $_POST['jumlah'];

    $harga = $maskapai[$pesawat][$kelas];
    $total = $harga * $jumlah;

    $hasil = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SkyTicket - Booking Pesawat</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: url('pesawat.jfif');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }


        .app {
            max-width: 520px;
            margin: auto;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 30px;
            letter-spacing: 1px;
        }

        .header span {
            font-size: 14px;
            opacity: 0.85;
        }

        .card {
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(8px);
            padding: 25px;
            border-radius: 22px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.45);
            border: 1px solid rgba(255,255,255,0.3);
        }


        @keyframes fade {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        table {
            width: 100%;
        }

        td {
            padding: 8px 4px;
            font-weight: 500;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border-radius: 12px;
            border: 1px solid #ccc;
            font-size: 14px;
            transition: 0.3s;
        }

        input:focus, select:focus {
            border-color: #1e88e5;
            box-shadow: 0 0 10px rgba(30,136,229,0.5);
            outline: none;
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            background: linear-gradient(135deg, #1e88e5, #0d47a1);
            color: white;
            font-size: 16px;
            border-radius: 14px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        button:hover {
            transform: scale(1.04);
            box-shadow: 0 12px 25px rgba(0,0,0,0.4);
        }

                .hasil {
            margin-top: 25px;
            padding: 20px;
            border-radius: 16px;
            background: rgba(255,255,255,0.25);
            backdrop-filter: blur(6px);
            border-left: 6px solid #0d47a1;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }


        .hasil h3 {
            text-align: center;
            margin-top: 0;
            color: #0d47a1;
        }

        .row {
            display: flex;
            justify-content: space-between;
            margin: 7px 0;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            background: #1e88e5;
            color: white;
        }

        .total {
            margin-top: 15px;
            padding: 14px;
            border-radius: 12px;
            background: linear-gradient(135deg, #1e88e5, #0d47a1);
            color: white;
            font-size: 18px;
            text-align: center;
            font-weight: bold;
        }

        footer {
            text-align: center;
            margin-top: 15px;
            font-size: 12px;
            color: white;
            opacity: 0.8;
        }
        .card, .hasil, td, .row {
            color: #fff;
        }

        input, select {
            background: rgba(255,255,255,0.85);
        }

    </style>
</head>
<body>

<div class="app">

    <div class="header">
        <h1>✈️ SkyTicket</h1>
        <span>Jakarta ⇄ Malaysia • Online Booking System</span>
    </div>

    <div class="card">
        <form method="post">
            <table>
                <tr>
                    <td>👤 Nama</td>
                    <td><input type="text" name="nama" required></td>
                </tr>
                <tr>
                    <td>🛫 Maskapai</td>
                    <td>
                        <select name="pesawat" required>
                            <option value="">-- Pilih --</option>
                            <option value="Garuda">Garuda</option>
                            <option value="Merpati">Merpati</option>
                            <option value="Batavia">Batavia</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>💺 Kelas</td>
                    <td>
                        <select name="kelas" required>
                            <option value="">-- Pilih --</option>
                            <option value="Eksekutif">Eksekutif</option>
                            <option value="Bisnis">Bisnis</option>
                            <option value="Ekonomi">Ekonomi</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>🎟️ Jumlah Tiket</td>
                    <td><input type="number" name="jumlah" min="1" required></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button type="submit" name="simpan">💳 PROSES PEMESANAN</button>
                    </td>
                </tr>
            </table>
        </form>

        <?php if ($hasil): ?>
        <div class="hasil">
            <h3>🧾 E-Ticket Receipt</h3>

            <div class="row"><span>Nama</span><b><?= $nama ?></b></div>
            <div class="row"><span>Maskapai</span><b><?= $pesawat ?></b></div>
            <div class="row"><span>Kelas</span><b><span class="badge"><?= $kelas ?></span></b></div>
            <div class="row"><span>Harga Tiket</span><b>Rp <?= number_format($harga,0,',','.') ?></b></div>
            <div class="row"><span>Jumlah</span><b><?= $jumlah ?></b></div>

            <div class="total">
                Total Bayar: Rp <?= number_format($total,0,',','.') ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <footer>
        © 2026 SkyTicket • Simple Airline Booking System
    </footer>

</div>

</body>
</html>
