CREATE DATABASE IF NOT EXISTS perusahaan;
USE perusahaan;

CREATE TABLE IF NOT EXISTS karyawan (
    id_karyawan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    jabatan VARCHAR(100),
    alamat TEXT,
    gaji VARCHAR(50),
    nomor_telepon VARCHAR(20)
);

INSERT INTO karyawan (nama, jabatan, alamat, gaji, nomor_telepon) VALUES
('Aulia Maratus Solekhah', 'Manager', 'Jl. Contoh No. 1', '5000000', '08123456789'),
('Aulia Putri Paramitha', 'Staff', 'Jl. Contoh No. 2', '3000000', '08234567890'),
('John Doe', 'Supervisor', 'Jl. Contoh No. 3', '4000000', '08345678901');