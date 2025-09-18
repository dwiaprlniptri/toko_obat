-- phpMyAdmin SQL Dump
-- Database: toko_obat
CREATE DATABASE IF NOT EXISTS toko_obat;
USE toko_obat;

-- Drop tables if exist (optional for re-import)
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

-- users
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- products
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255) DEFAULT 'default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- orders
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('pending','paid','shipped','selesai','batal') DEFAULT 'pending',
    tanggal_pemesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- order_items
CREATE TABLE order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- seed users (MD5 used for simplicity; switch to bcrypt in app-side register)
INSERT INTO users (nama, email, password, role) VALUES
('Admin', 'admin@tokoobat.com', MD5('admin123'), 'admin'),
('Budi Santoso', 'budi@example.com', MD5('user123'), 'user'),
('Siti Aminah', 'siti@example.com', MD5('user123'), 'user'),
('Andi Wijaya', 'andi@example.com', MD5('user123'), 'user'),
('Rina Marlina', 'rina@example.com', MD5('user123'), 'user'),
('Dewi Lestari', 'dewi@example.com', MD5('user123'), 'user');

-- seed products (20 contoh; bisa ditambah)
INSERT INTO products (nama_produk, deskripsi, harga, stok, gambar) VALUES
('Paracetamol 500mg', 'Obat penurun panas dan pereda nyeri.', 5000, 100, 'paracetamol.jpg'),
('Amoxicillin 500mg', 'Antibiotik untuk infeksi bakteri.', 12000, 80, 'amoxicillin.jpg'),
('Vitamin C 500mg', 'Suplemen vitamin C.', 8000, 150, 'vitamin_c.jpg'),
('Antasida Doen', 'Mengurangi asam lambung.', 6000, 90, 'antasida.jpg'),
('Ibuprofen 400mg', 'Antiinflamasi & pereda nyeri.', 15000, 70, 'ibuprofen.jpg'),
('CTM', 'Antihistamin untuk alergi.', 4000, 200, 'ctm.jpg'),
('Betadine Solution', 'Antiseptik luka luar.', 18000, 50, 'betadine.jpg'),
('OBH Combi', 'Obat batuk sirup.', 12000, 60, 'obh.jpg'),
('Panadol Extra', 'Pereda nyeri & demam.', 10000, 90, 'panadol.jpg'),
('Sanmol Syrup', 'Penurun panas anak.', 9000, 70, 'sanmol.jpg'),
('Promag', 'Obat maag kunyah.', 7000, 100, 'promag.jpg'),
('Mixagrip', 'Obat flu kombinasi.', 7500, 120, 'mixagrip.jpg'),
('Decolgen', 'Obat flu & pusing.', 7000, 110, 'decolgen.jpg'),
('Loperamide', 'Obat diare.', 6000, 95, 'loperamide.jpg'),
('Cetirizine 10mg', 'Antialergi.', 7000, 85, 'cetirizine.jpg'),
('Mupirocin Ointment', 'Antibiotik topikal.', 15000, 40, 'mupirocin.jpg'),
('Gentamicin Ointment', 'Antibiotik topikal.', 12000, 60, 'gentamicin.jpg'),
('Albendazole 400mg', 'Obat cacing.', 8000, 100, 'albendazole.jpg'),
('Tolak Angin', 'Herbal masuk angin.', 5000, 200, 'tolakangin.jpg'),
('Woods Peppermint', 'Sirup batuk.', 12000, 80, 'woods.jpg');

-- seed orders (10)
INSERT INTO orders (user_id, total_harga, status, tanggal_pemesanan) VALUES
(2, 25000.00, 'pending', '2025-08-01 10:15:00'),
(3, 48000.00, 'paid', '2025-08-02 14:20:00'),
(4, 15000.00, 'selesai', '2025-08-03 09:30:00'),
(5, 70000.00, 'shipped', '2025-08-04 16:10:00'),
(6, 34000.00, 'pending', '2025-08-05 11:45:00'),
(2, 9000.00,  'selesai', '2025-08-06 08:20:00'),
(3, 31000.00, 'paid', '2025-08-07 19:00:00'),
(4, 12000.00, 'batal', '2025-08-08 12:40:00'),
(5, 6000.00,  'selesai', '2025-08-09 17:25:00'),
(6, 45000.00, 'paid', '2025-08-10 15:15:00');

-- seed order_items (10)
INSERT INTO order_items (order_id, product_id, jumlah, harga_satuan) VALUES
(1, 1, 2, 5000.00),
(1, 3, 1, 8000.00),
(2, 2, 2, 12000.00),
(2, 5, 1, 15000.00),
(3, 6, 3, 4000.00),
(4, 7, 2, 18000.00),
(4, 8, 1, 12000.00),
(5, 4, 4, 6000.00),
(6, 10, 1, 9000.00),
(7, 9, 2, 10000.00);
