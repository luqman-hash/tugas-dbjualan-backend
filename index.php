<?php
// Konfigurasi Database
$host = "localhost";
$user = "root";
$pass = "luqman466"; 
$db   = "db_penjualan_ayam";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Mengambil data murni dari 5 tabel tanpa JOIN
$res_kategori = $conn->query("SELECT * FROM kategori");
$res_karyawan = $conn->query("SELECT * FROM karyawan");
$res_produk   = $conn->query("SELECT * FROM produk");
$res_transaksi = $conn->query("SELECT * FROM transaksi ORDER BY tanggal_waktu DESC");
$res_detail   = $conn->query("SELECT * FROM detail_transaksi");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard D'Kriuk - Web Apps</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: #333;
            margin: 0;
            padding: 30px;
        }
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1000px;
            margin: 0 auto 20px auto;
        }
        h1 {
            color: #d35400;
            margin: 0;
        }
        .btn-adminer {
            background-color: #2980b9;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn-adminer:hover {
            background-color: #1c5980;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        h2 {
            border-bottom: 2px solid #e67e22;
            padding-bottom: 10px;
            color: #2c3e50;
            margin-top: 0;
            font-size: 1.2rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        th {
            background-color: #f8f9fa;
            color: #555;
            text-transform: uppercase;
        }
        tr:hover {
            background-color: #fdfbf9;
        }
        .format-uang {
            text-align: right;
            font-weight: 500;
        }
        .text-center {
            text-align: center;
        }
        .fk-text {
            color: #e74c3c;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="header-container">
    <h1>🍗 Sistem Informasi D'Kriuk (Raw Data)</h1>
    <a href="adminer.php" target="_blank" class="btn-adminer">⚙️ Buka Adminer</a>
</div>

<div class="container">
    <h2>1. Tabel Kategori</h2>
    <table>
        <thead>
            <tr>
                <th>id_kategori (PK)</th>
                <th>nama_kategori</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $res_kategori->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["id_kategori"] ?></td>
                    <td><?= $row["nama_kategori"] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="container">
    <h2>2. Tabel Karyawan</h2>
    <table>
        <thead>
            <tr>
                <th>id_karyawan (PK)</th>
                <th>nama_karyawan</th>
                <th>shift_kerja</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $res_karyawan->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["id_karyawan"] ?></td>
                    <td><?= $row["nama_karyawan"] ?></td>
                    <td><?= $row["shift_kerja"] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="container">
    <h2>3. Tabel Produk</h2>
    <table>
        <thead>
            <tr>
                <th>id_produk (PK)</th>
                <th>id_kategori <span class="fk-text">(FK)</span></th>
                <th>nama_produk</th>
                <th class="format-uang">harga</th>
                <th class="text-center">stok</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $res_produk->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["id_produk"] ?></td>
                    <td class="fk-text"><?= $row["id_kategori"] ?></td>
                    <td><?= $row["nama_produk"] ?></td>
                    <td class="format-uang"><?= number_format($row["harga"], 0, ',', '.') ?></td>
                    <td class="text-center"><?= $row["stok"] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="container">
    <h2>4. Tabel Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th>id_transaksi (PK)</th>
                <th>id_karyawan <span class="fk-text">(FK)</span></th>
                <th>tanggal_waktu</th>
                <th class="format-uang">total_bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $res_transaksi->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["id_transaksi"] ?></td>
                    <td class="fk-text"><?= $row["id_karyawan"] ?></td>
                    <td><?= $row["tanggal_waktu"] ?></td>
                    <td class="format-uang"><?= number_format($row["total_bayar"], 0, ',', '.') ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="container">
    <h2>5. Tabel Detail Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th>id_detail (PK)</th>
                <th>id_transaksi <span class="fk-text">(FK)</span></th>
                <th>id_produk <span class="fk-text">(FK)</span></th>
                <th class="text-center">jumlah_beli</th>
                <th class="format-uang">subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $res_detail->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["id_detail"] ?></td>
                    <td class="fk-text"><?= $row["id_transaksi"] ?></td>
                    <td class="fk-text"><?= $row["id_produk"] ?></td>
                    <td class="text-center"><?= $row["jumlah_beli"] ?></td>
                    <td class="format-uang"><?= number_format($row["subtotal"], 0, ',', '.') ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php $conn->close(); ?>

</body>
</html>