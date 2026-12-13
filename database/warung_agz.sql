CREATE DATABASE IF NOT EXISTS warung_agz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE warung_agz;

CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT NOT NULL,
  nama_menu VARCHAR(120) NOT NULL,
  harga INT NOT NULL,
  gambar VARCHAR(255) DEFAULT NULL,
  deskripsi TEXT DEFAULT NULL,
  status ENUM('tersedia','habis') NOT NULL DEFAULT 'tersedia',
  FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pelanggan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_pelanggan VARCHAR(100) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pelanggan_id INT NOT NULL,
  tanggal_pesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  subtotal INT NOT NULL,
  diskon INT NOT NULL DEFAULT 0,
  total INT NOT NULL,
  status ENUM('baru','diproses','selesai','dibatalkan') DEFAULT 'baru',
  FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT NOT NULL,
  menu_id INT NOT NULL,
  jumlah INT NOT NULL,
  harga INT NOT NULL,
  subtotal INT NOT NULL,
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
  FOREIGN KEY (menu_id) REFERENCES menu(id)
) ENGINE=InnoDB;

INSERT IGNORE INTO admin (nama_lengkap, username, password)
VALUES ('Administrator AGZ', 'admin', '$2y$12$GmWediApa1qzL0nATW8c2ebzju2l7ayOKFJVI0E3wFW54XyiAMm4G');

INSERT IGNORE INTO kategori (nama_kategori) VALUES
('Aneka Nasi'),('Aneka Mie'),('Camilan'),('Minuman');

INSERT INTO menu (kategori_id,nama_menu,harga,gambar,deskripsi) VALUES
(1,'Nasi Pecel',13000,'Nasi Pecel.jpeg','Nasi pecel khas dengan bumbu kacang.'),
(2,'Mie Goreng Spesial',18000,'MIe Goreng Spesial.jpeg','Mie goreng spesial.'),
(3,'Lumpia',8000,'Lumpia.jpeg','Camilan lumpia.'),
(4,'Susu Oreo',8000,'Susu Oreo.jpeg','Minuman susu oreo.'),
(1,'Nasi Lalapan',15000,'Nasi Lalapan.jpeg','Nasi dengan lauk lalapan.'),
(2,'Mie Nyemek',12000,'Mie nyemek.jpeg','Mie nyemek hangat.'),
(2,'Seblak',14000,'Seblak.jpeg','Seblak pedas.'),
(3,'Pangsit Goreng',10000,'Pangsit Goreng.jpeg','Pangsit goreng renyah.'),
(3,'Kentang Goreng',10000,'Kentang Goreng.jpeg','Kentang goreng.'),
(4,'Es Teh',5000,'Es Teh.jpeg','Es teh segar.'),
(4,'Es Jeruk',7000,'Es Jeruk.jpeg','Es jeruk segar.');
