CREATE DATABASE IF NOT EXISTS sipus_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sipus_db;

DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS fines;
DROP TABLE IF EXISTS returns;
DROP TABLE IF EXISTS favorites;
DROP TABLE IF EXISTS borrowings;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  member_code VARCHAR(20) UNIQUE,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'anggota') NOT NULL DEFAULT 'anggota',
  phone VARCHAR(30),
  address TEXT,
  avatar VARCHAR(255),
  status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT,
  title VARCHAR(180) NOT NULL,
  author VARCHAR(120) NOT NULL,
  publisher VARCHAR(120),
  year INT,
  isbn VARCHAR(40),
  description TEXT,
  cover VARCHAR(255),
  stock INT NOT NULL DEFAULT 0,
  total_stock INT NOT NULL DEFAULT 0,
  status ENUM('tersedia', 'habis') NOT NULL DEFAULT 'tersedia',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE borrowings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  book_id INT NOT NULL,
  borrow_date DATE NOT NULL,
  due_date DATE NOT NULL,
  purpose VARCHAR(160),
  notes TEXT,
  status ENUM('pending', 'menunggu', 'disetujui', 'terkonfirmasi', 'ditolak', 'dikembalikan') NOT NULL DEFAULT 'pending',
  admin_note TEXT,
  approved_by INT,
  approved_at DATETIME,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
  FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE returns (
  id INT AUTO_INCREMENT PRIMARY KEY,
  borrowing_id INT NOT NULL,
  return_date DATE NOT NULL,
  condition_note VARCHAR(180),
  status ENUM('pending', 'terkonfirmasi', 'ditolak') NOT NULL DEFAULT 'pending',
  confirmed_by INT,
  confirmed_at DATETIME,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (borrowing_id) REFERENCES borrowings(id) ON DELETE CASCADE,
  FOREIGN KEY (confirmed_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE favorites (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  book_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_favorite (user_id, book_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

CREATE TABLE fines (
  id INT AUTO_INCREMENT PRIMARY KEY,
  borrowing_id INT NOT NULL,
  user_id INT NOT NULL,
  amount DECIMAL(12, 2) NOT NULL DEFAULT 0,
  reason VARCHAR(180),
  status ENUM('belum_lunas', 'lunas') NOT NULL DEFAULT 'belum_lunas',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  paid_at DATETIME,
  FOREIGN KEY (borrowing_id) REFERENCES borrowings(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  activity_type VARCHAR(80) NOT NULL,
  description TEXT NOT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'sukses',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO users (member_code, name, email, password, role, phone, address, avatar) VALUES
('ADM001', 'Admin SIPUS', 'admin@gmail.com', '$2y$12$bLssZBzyy1fFkJLC/8aRHOzy21kRu5q/09rcIz8eI1mCMFivgpLHK', 'admin', '0816246258', 'Jl. Tunjungan No. 1-3 Surabaya', NULL),
('A2039', 'Rani Wijaya', 'anggota@gmail.com', '$2y$12$bLssZBzyy1fFkJLC/8aRHOzy21kRu5q/09rcIz8eI1mCMFivgpLHK', 'anggota', '081234567890', 'Surabaya', NULL),
('A2040', 'Bima Pratama', 'bima@gmail.com', '$2y$12$bLssZBzyy1fFkJLC/8aRHOzy21kRu5q/09rcIz8eI1mCMFivgpLHK', 'anggota', '082233445566', 'Surabaya', NULL);

INSERT INTO categories (name) VALUES
('Fiksi'), ('Pengembangan Diri'), ('Pendidikan'), ('Novel'), ('Sosial Politik');

INSERT INTO books (category_id, title, author, publisher, year, isbn, description, cover, stock, total_stock) VALUES
(1, 'WHEN THE SKY IS BLOOMING', 'Ilana Tan', 'Gramedia', 2024, '978602000001', 'Kisah hangat tentang kehilangan, harapan, dan keberanian untuk memulai kembali.', 'WHEN THE SKY IS BLOOMING.png', 7, 10),
(4, 'KATA', 'Rintik Sedu', 'GagasMedia', 2022, '978602000002', 'Novel populer tentang rasa, jeda, dan hal-hal yang tidak selesai diucapkan.', 'kata.png', 5, 8),
(1, 'SISI TERGELAP SURGA', 'Brian Khrisna', 'Gramedia', 2023, '978602000003', 'Cerita kontemporer yang memotret sisi manusiawi dari kota dan penghuninya.', 'Sisi Tergelap Surga.png', 4, 6),
(2, 'Sebuah Seni untuk Bersikap Bodoh Amat', 'Mark Manson', 'Gramedia', 2020, '978602000004', 'Buku pengembangan diri tentang memilih hal penting dan berhenti mengejar validasi kosong.', 'sebuah seni untuk bersikap bodoh amat.png', 11, 12),
(2, 'Teruslah Bodoh Jangan Pintar', 'Tere Liye', 'Sabak Grip', 2021, '978602000005', 'Bacaan reflektif tentang kebijaksanaan, proses belajar, dan keberanian bertanya.', 'teruslah bodoh jangan pintar.png', 8, 10),
(1, 'Yang Telah Lama Pergi', 'Tere Liye', 'Sabak Grip', 2023, '978602000006', 'Petualangan emosional tentang masa lalu, keluarga, dan pilihan yang membentuk hidup.', 'yang telah lama pergi.png', 6, 8),
(1, 'Memetik Matahari', 'Agung Adiprasetyo', 'Kompas', 2019, '978602000007', 'Kumpulan cerita inspiratif tentang ketekunan dan harapan.', 'memetik matahari.png', 9, 9),
(3, 'Pendidikan Anti Korupsi', 'Tim Penulis', 'Bribery Press', 2021, '978602000008', 'Referensi pendidikan karakter dan pencegahan korupsi untuk pembelajaran umum.', 'pendidikan anti korupsi.png', 13, 15),
(5, 'Negeri Para Bedebah', 'Tere Liye', 'Gramedia', 2012, '978602000009', 'Novel thriller politik-ekonomi tentang permainan kuasa dan keberanian melawan sistem.', 'negeri para bedebah.png', 3, 7),
(1, 'Menjadi Api', 'Anonim', 'Pustaka Kota', 2020, '978602000010', 'Cerita tentang nyala kecil yang bertahan dalam situasi sulit.', 'menjadi api.png', 10, 10),
(3, 'Ensiklopedia Buku Perpustakaan', 'Dinas Perpustakaan', 'SIPUS', 2026, '978602000011', 'Buku panduan umum layanan perpustakaan dan literasi warga.', 'buku.png', 20, 20);

INSERT INTO borrowings (user_id, book_id, borrow_date, due_date, purpose, notes, status, approved_by, approved_at) VALUES
(2, 2, '2026-07-03', '2026-07-10', 'Bacaan pribadi', 'Ambil di loket utama', 'disetujui', 1, '2026-07-03 09:00:00'),
(2, 9, '2026-07-01', '2026-07-08', 'Referensi tugas', 'Butuh edisi terbaru', 'terkonfirmasi', 1, '2026-07-01 10:00:00'),
(3, 4, '2026-07-02', '2026-07-09', 'Bacaan pribadi', NULL, 'pending', NULL, NULL),
(2, 3, '2026-06-21', '2026-06-28', 'Riset', NULL, 'dikembalikan', 1, '2026-06-21 10:00:00');

INSERT INTO returns (borrowing_id, return_date, condition_note, status, confirmed_by, confirmed_at) VALUES
(4, '2026-06-30', 'Buku baik, terlambat 2 hari', 'terkonfirmasi', 1, '2026-06-30 14:10:00');

INSERT INTO fines (borrowing_id, user_id, amount, reason, status) VALUES
(4, 2, 4000, 'Terlambat 2 hari', 'belum_lunas');

INSERT INTO favorites (user_id, book_id) VALUES
(2, 1), (2, 2), (2, 3);

INSERT INTO activity_logs (user_id, activity_type, description, status, created_at) VALUES
(2, 'Peminjaman Buku', 'Buku KATA', 'Sukses', '2026-07-03 09:00:00'),
(2, 'Pengembalian Buku', 'Buku Negeri Para Bedebah', 'Tepat Waktu', '2026-07-03 11:10:00'),
(3, 'Pendaftaran Anggota', 'No. Anggota: A2040', 'Berhasil', '2026-07-02 13:00:00'),
(2, 'Peminjaman Buku', 'Buku Sebuah Seni Untuk Bersikap Bodoh Amat', 'Sukses', '2026-07-01 08:00:00'),
(2, 'Pengembalian Buku', 'Buku Sisi Tergelap Surga', 'Terlambat', '2026-06-30 14:10:00');
