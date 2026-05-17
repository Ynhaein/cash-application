-- CREATE DATABASE
CREATE DATABASE db_uangkas;
USE db_uangkas; 

-- CREATE TABLE

-- TABLE MURID
CREATE TABLE murid (
    id_murid INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(50) NOT NULL, 
    status ENUM('aktif','non-aktif') NOT NULL DEFAULT 'non-aktif'
);

-- TABLE transaksi
CREATE TABLE transaksi (
    id_transaksi INT PRIMARY KEY AUTO_INCREMENT, 
    id_murid INT NULL,  
    tanggal DATE NOT NULL,  
    periode_bulan CHAR(7) NOT NULL,  
    jenis ENUM('masuk','keluar') NOT NULL,
    jumlah INT NOT NULL,  
    keterangan TEXT NOT NULL
);

-- TABLE TRANSAKSI
CREATE TABLE users(
    id_user INT PRIMARY KEY AUTO_INCREMENT, 
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('bendahara','walikelas','ketuakelas') NOT NULL
);