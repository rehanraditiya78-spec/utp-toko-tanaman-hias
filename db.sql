CREATE DATABASE IF NOT EXISTS tanaman_hias;
USE tanaman_hias;
CREATE TABLE produk (
id INT AUTO_INCREMENT PRIMARY KEY,
nama VARCHAR(100),
harga INT,
stok INT,
deskripsi TEXT
);
INSERT INTO produk(nama,harga,stok,deskripsi) VALUES
('Monstera Deliciosa',85000,10,'Tanaman hias daun unik'),
('Janda Bolong',65000,12,'Cocok indoor'),
('Lidah Mertua',45000,15,'Pembersih udara');