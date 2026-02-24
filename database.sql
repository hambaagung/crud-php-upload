CREATE DATABASE magang_db;
USE magang_db;

CREATE TABLE siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    tanggal_lahir DATE,
    jenis_kelamin VARCHAR(20),
    alamat TEXT,
    hobi TEXT,
    foto VARCHAR(255),
    dokumen VARCHAR(255)
);

INSERT INTO siswa
(nama,email,password,tanggal_lahir,jenis_kelamin,alamat,hobi,foto,dokumen)
VALUES
('Andi','andi@gmail.com','123456','2000-01-01','Laki-laki','Jakarta','Coding,Gaming','',''),
('Siti','siti@gmail.com','123456','2001-02-02','Perempuan','Bandung','Membaca','','');

UPDATE siswa
SET nama='Andi Update'
WHERE id=1;

DELETE FROM siswa
WHERE id=2;