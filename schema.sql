CREATE TABLE karyawan (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    alamat        VARCHAR(255) NOT NULL,
    umur          TINYINT UNSIGNED NOT NULL,
    jenis_kelamin ENUM('Laki-laki', 'Perempuan') NOT NULL
) DEFAULT CHARSET = utf8mb4;

-- Sample data
INSERT INTO karyawan (nama, alamat, umur, jenis_kelamin) VALUES
    ('Andi Pratama', 'Jl. Melati 12, Bandung', 29, 'Laki-laki'),
    ('Budi Santoso', 'Jl. Kenanga 4, Semarang', 41, 'Laki-laki'),
    ('Citra Lestari', 'Jl. Anggrek 27, Surabaya', 34, 'Perempuan'),
    ('Dewi Anggraini', 'Jl. Mawar 8, Yogyakarta', 26, 'Perempuan'),
    ('Eko Saputra', 'Jl. Flamboyan 19, Malang', 38, 'Laki-laki'),
    ('Fitri Handayani', 'Jl. Dahlia 3, Bogor', 31, 'Perempuan');
