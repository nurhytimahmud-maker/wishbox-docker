CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    estimasi_harga INT NOT NULL,
    prioritas VARCHAR(30) NOT NULL,
    catatan VARCHAR(255),
    status VARCHAR(30) DEFAULT 'Menabung'
);

INSERT INTO wishlist (nama_barang, kategori, estimasi_harga, prioritas, catatan, status) VALUES
('Keyboard Mechanical Wireless', 'Elektronik', 550000, 'Tinggi', 'Beli di Official Store pas tanggal kembar', 'Menabung'),
('Sepatu Lari Harian', 'Fashion', 450000, 'Sedang', 'Cari warna hitam/putih ukuran 42', 'Menabung'),
('TWS Earbuds Noise Cancelling', 'Gadget', 300000, 'Rendah', 'Sudah kebeli bulan lalu', 'Tercapai');