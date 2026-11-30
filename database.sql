DROP DATABASE IF EXISTS db_laundry;
CREATE DATABASE db_laundry;
USE db_laundry;

CREATE TABLE user (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(40),
  username VARCHAR(50),
  password VARCHAR(255),
  role VARCHAR(20)
) ENGINE=InnoDB;

CREATE TABLE customer (
  id_customer INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  no_hp VARCHAR(15),
  alamat TEXT
) ENGINE=InnoDB;

CREATE TABLE layanan (
  id_layanan INT AUTO_INCREMENT PRIMARY KEY,
  nama_layanan VARCHAR(50),
  harga_per_kg INT
) ENGINE=InnoDB;

CREATE TABLE transaksi (
  id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT,
  id_customer INT,
  id_layanan INT,
  tanggal DATE,
  berat_kg FLOAT,
  total_harga INT,
  status_cucian VARCHAR(20),
  FOREIGN KEY (id_user) REFERENCES user(id_user),
  FOREIGN KEY (id_customer) REFERENCES customer(id_customer),
  FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan)
) ENGINE=InnoDB;

INSERT INTO user (nama, username, password, role) VALUES
('Admin Utama', 'admin', '123', 'Admin'),
('Rina Kasir', 'kasir', '123', 'Kasir'),
('Dedi Petugas', 'petugas', '123', 'Petugas'),
('Budi Santoso', 'customer', '123', 'Customer');

INSERT INTO customer (nama, no_hp, alamat) VALUES
('Budi Santoso', '081234567890', 'Jl. Merdeka No. 12'),
('Siti Aminah', '082198765432', 'Jl. Sudirman No. 45'),
('Ahmad Fauzi', '085711223344', 'Jl. Melati No. 8');

INSERT INTO layanan (nama_layanan, harga_per_kg) VALUES
('Cuci Kering', 7000),
('Cuci Setrika', 10000),
('Cuci Express', 15000);

INSERT INTO transaksi (id_user, id_customer, id_layanan, tanggal, berat_kg, total_harga, status_cucian) VALUES
(2, 1, 2, CURDATE(), 3, 30000, 'Proses Cuci'),
(2, 2, 3, CURDATE(), 2, 30000, 'Selesai'),
(2, 3, 1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 4, 28000, 'Diambil');
