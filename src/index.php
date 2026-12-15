<?php
$host = getenv('DB_HOST') ?: 'db-server';
$user = getenv('DB_USER') ?: 'user_wishbox';
$pass = getenv('DB_PASS') ?: 'wish12345';
$db   = getenv('DB_NAME') ?: 'db_wishbox';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("<div style='font-family:sans-serif;padding:20px;background:#fff3cd;color:#856404;'>
            ⏳ <b>Database Server sedang bersiap...</b> Silakan refresh (F5) halaman ini dalam 5 detik.
         </div>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $nama      = $conn->real_escape_string($_POST['nama_barang']);
    $kategori  = $conn->real_escape_string($_POST['kategori']);
    $harga     = (int)$_POST['estimasi_harga'];
    $prioritas = $conn->real_escape_string($_POST['prioritas']);
    $catatan   = $conn->real_escape_string($_POST['catatan']);
    $conn->query("INSERT INTO wishlist (nama_barang, kategori, estimasi_harga, prioritas, catatan) VALUES ('$nama', '$kategori', $harga, '$prioritas', '$catatan')");
    header("Location: index.php");
    exit;
}

if (isset($_GET['tercapai'])) {
    $id = (int)$_GET['tercapai'];
    $conn->query("UPDATE wishlist SET status = 'Tercapai' WHERE id = $id");
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM wishlist WHERE id = $id");
    header("Location: index.php");
    exit;
}

$data = $conn->query("SELECT * FROM wishlist ORDER BY id DESC");
$total_query = $conn->query("SELECT SUM(estimasi_harga) AS total FROM wishlist WHERE status = 'Menabung'");
$total_target = $total_query->fetch_assoc()['total'] ?: 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>WishBox - Daftar Barang Impian Berbasis Docker</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f0f2f8; color: #2c3e50; margin: 0; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: #ffffff; padding: 30px; border-radius: 14px; box-shadow: 0 8px 25px rgba(0,0,0,0.07); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #f0f2f8; padding-bottom: 15px; }
        h1 { margin: 0; color: #5c6bc0; }
        .subtitle { color: #7f8c8d; font-size: 13px; margin-top: 4px; }
        .total-box { background: #e8eaf6; padding: 10px 18px; border-radius: 8px; text-align: right; }
        .total-box span { font-size: 12px; color: #5c6bc0; display: block; }
        .total-box strong { font-size: 18px; color: #283593; }
        .form-box { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 10px; background: #f8f9fa; padding: 15px; border-radius: 10px; margin-bottom: 25px; border: 1px solid #e0e0e0; }
        .form-box input, .form-box select { padding: 10px; border: 1px solid #ccc; border-radius: 6px; }
        .catatan-input { grid-column: span 3; }
        button { background: #5c6bc0; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        button:hover { background: #3f51b5; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { color: #7f8c8d; font-size: 12px; text-transform: uppercase; }
        .badge { padding: 4px 8px; border-radius: 5px; font-size: 12px; font-weight: bold; }
        .prio-tinggi { background: #ffebee; color: #c62828; }
        .prio-sedang { background: #fff8e1; color: #f57f17; }
        .prio-rendah { background: #e8f5e9; color: #2e7d32; }
        .status-nabung { background: #e3f2fd; color: #1565c0; }
        .status-tercapai { background: #e8f5e9; color: #2e7d32; }
        .aksi a { text-decoration: none; font-size: 13px; margin-right: 8px; font-weight: 600; }
        .btn-cek { color: #2e7d32; }
        .btn-hapus { color: #e53935; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>🎁 WishBox</h1>
            <div class="subtitle">Aplikasi Pencatatan Daftar Barang Impian • Web Server (PHP) & Database (MySQL) di Docker</div>
        </div>
        <div class="total-box">
            <span>Total Target Tabungan:</span>
            <strong>Rp <?= number_format($total_target, 0, ',', '.') ?></strong>
        </div>
    </div>

    <form class="form-box" method="POST">
        <input type="text" name="nama_barang" placeholder="Nama Barang Impian..." required>
        <select name="kategori">
            <option value="Elektronik">Elektronik</option>
            <option value="Gadget">Gadget</option>
            <option value="Fashion">Fashion</option>
            <option value="Hobi">Hobi</option>
            <option value="Lainnya">Lainnya</option>
        </select>
        <input type="number" name="estimasi_harga" placeholder="Harga (Rp)" required>
        <select name="prioritas">
            <option value="Tinggi">Prioritas: Tinggi</option>
            <option value="Sedang">Prioritas: Sedang</option>
            <option value="Rendah">Prioritas: Rendah</option>
        </select>
        <input class="catatan-input" type="text" name="catatan" placeholder="Catatan (toko, warna, ukuran, dll)..." required>
        <button type="submit" name="tambah">+ Simpan</button>
    </form>

    <table>
        <tr>
            <th>Barang Impian</th>
            <th>Kategori</th>
            <th>Estimasi Harga</th>
            <th>Prioritas</th>
            <th>Status</th>
            <th>Catatan</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><b><?= htmlspecialchars($row['nama_barang']) ?></b></td>
            <td><?= htmlspecialchars($row['kategori']) ?></td>
            <td>Rp <?= number_format($row['estimasi_harga'], 0, ',', '.') ?></td>
            <td>
                <span class="badge prio-<?= strtolower($row['prioritas']) ?>">
                    <?= $row['prioritas'] ?>
                </span>
            </td>
            <td>
                <span class="badge <?= $row['status'] == 'Tercapai' ? 'status-tercapai' : 'status-nabung' ?>">
                    <?= $row['status'] ?>
                </span>
            </td>
            <td><?= htmlspecialchars($row['catatan']) ?></td>
            <td class="aksi">
                <?php if ($row['status'] != 'Tercapai'): ?>
                    <a class="btn-cek" href="?tercapai=<?= $row['id'] ?>">✔ Tercapai</a>
                <?php endif; ?>
                <a class="btn-hapus" href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus barang ini dari WishBox?')">✖ Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
