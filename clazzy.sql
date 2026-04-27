-- ============================================================
-- CLAZZY E-LEARNING DATABASE
-- ============================================================

CREATE DATABASE IF NOT EXISTS clazzy_elearning CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clazzy_elearning;

-- Users table (admin, mahasiswa, dosen)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','mahasiswa','dosen') NOT NULL,
    nim VARCHAR(20) NULL,
    nip VARCHAR(20) NULL,
    program VARCHAR(100) NULL,
    phone VARCHAR(20) NULL,
    address TEXT NULL,
    avatar VARCHAR(255) DEFAULT 'default.png',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    credits INT DEFAULT 3,
    semester INT DEFAULT 1,
    lecturer_id INT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lecturer_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Student-Course enrollment
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_enrollment (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Assignments table
CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    due_date DATETIME NOT NULL,
    max_score INT DEFAULT 100,
    file_path VARCHAR(255) NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Submissions table
CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL,
    student_id INT NOT NULL,
    file_path VARCHAR(255),
    notes TEXT,
    score INT NULL,
    feedback TEXT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    graded_at TIMESTAMP NULL,
    status ENUM('submitted','late','graded') DEFAULT 'submitted',
    UNIQUE KEY unique_submission (assignment_id, student_id),
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Materials table
CREATE TABLE materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    file_path VARCHAR(255),
    file_type VARCHAR(50),
    uploaded_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Material downloads tracking
CREATE TABLE material_downloads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    material_id INT NOT NULL,
    student_id INT NOT NULL,
    downloaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_download (material_id, student_id),
    FOREIGN KEY (material_id) REFERENCES materials(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Forum discussions
CREATE TABLE forums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Forum replies
CREATE TABLE forum_replies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    forum_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (forum_id) REFERENCES forums(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Notifications
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('assignment','material','submission','forum','system') DEFAULT 'system',
    is_read TINYINT(1) DEFAULT 0,
    link VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Announcements
CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    created_by INT NOT NULL,
    target_role ENUM('all','mahasiswa','dosen') DEFAULT 'all',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Admin
INSERT INTO users (name, email, password, role) VALUES
('Super Admin', 'admin@clazzy.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Dosen (password: password)
INSERT INTO users (name, email, password, role, nip, program) VALUES
('Dr. Ahmad Fauzi, M.Kom', 'ahmad.fauzi@clazzy.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dosen', '197801012005011001', 'Teknik Informatika'),
('Dr. Siti Rahayu, M.T', 'siti.rahayu@clazzy.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dosen', '198203152008012002', 'Sistem Informasi'),
('Budi Santoso, S.Kom, M.Cs', 'budi.santoso@clazzy.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dosen', '198905202015031003', 'Teknik Informatika');

-- Mahasiswa (password: password)
INSERT INTO users (name, email, password, role, nim, program) VALUES
('Rizky Pratama', 'rizky.pratama@mhs.clazzy.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa', '2021001', 'Teknik Informatika'),
('Dewi Anggraini', 'dewi.anggraini@mhs.clazzy.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa', '2021002', 'Sistem Informasi'),
('Fajar Nugroho', 'fajar.nugroho@mhs.clazzy.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa', '2021003', 'Teknik Informatika'),
('Ayu Puspitasari', 'ayu.puspita@mhs.clazzy.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa', '2021004', 'Sistem Informasi'),
('Dimas Saputra', 'dimas.saputra@mhs.clazzy.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa', '2021005', 'Teknik Informatika'),
('Nur Halimah', 'nur.halimah@mhs.clazzy.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa', '2021006', 'Teknik Informatika'),
('Bagas Wicaksono', 'bagas.wicaksono@mhs.clazzy.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mahasiswa', '2021007', 'Sistem Informasi');

-- Courses
INSERT INTO courses (code, name, description, credits, semester, lecturer_id) VALUES
('IF101', 'Algoritma dan Pemrograman', 'Mata kuliah dasar algoritma, struktur data, dan pemrograman dengan Python', 3, 1, 2),
('IF201', 'Pemrograman Web', 'Pengembangan aplikasi web dengan HTML, CSS, JavaScript, dan PHP', 3, 3, 2),
('SI101', 'Basis Data', 'Perancangan dan implementasi sistem basis data relasional dengan MySQL', 3, 2, 3),
('IF301', 'Jaringan Komputer', 'Konsep, protokol, dan implementasi jaringan komputer', 3, 4, 4),
('SI201', 'Sistem Informasi Manajemen', 'Pengembangan sistem informasi untuk mendukung manajemen organisasi', 3, 3, 3);

-- Enrollments
INSERT INTO enrollments (student_id, course_id) VALUES
(5,1),(5,2),(5,3),(5,4),(5,5),
(6,1),(6,3),(6,5),
(7,1),(7,2),(7,4),
(8,3),(8,5),
(9,1),(9,2),(9,4),
(10,1),(10,2),(10,3),
(11,3),(11,5);

-- Assignments
INSERT INTO assignments (course_id, title, description, due_date, created_by) VALUES
(1, 'Tugas 1: Algoritma Sorting', 'Implementasikan algoritma Bubble Sort, Quick Sort, dan Merge Sort dalam Python. Bandingkan kompleksitas waktu masing-masing.', '2025-05-15 23:59:00', 2),
(1, 'Tugas 2: Rekursi dan Iterasi', 'Buat program yang menyelesaikan masalah menggunakan pendekatan rekursif dan iteratif. Contoh: Fibonacci, Faktorial, dan Tower of Hanoi.', '2025-05-30 23:59:00', 2),
(2, 'Tugas 1: HTML dan CSS Dasar', 'Buat halaman web profil pribadi menggunakan HTML5 dan CSS3. Terapkan prinsip responsive design.', '2025-05-10 23:59:00', 2),
(2, 'Tugas 2: JavaScript Interaktif', 'Buat aplikasi kalkulator sederhana menggunakan JavaScript murni (tanpa framework).', '2025-05-25 23:59:00', 2),
(3, 'Tugas 1: ERD dan Normalisasi', 'Rancang Entity Relationship Diagram untuk sistem perpustakaan. Lakukan normalisasi hingga 3NF.', '2025-05-12 23:59:00', 3),
(3, 'Tugas 2: Query SQL Lanjutan', 'Implementasikan query JOIN, subquery, view, stored procedure untuk database perpustakaan.', '2025-05-28 23:59:00', 3),
(4, 'Tugas 1: Analisis Protokol TCP/IP', 'Analisis paket data menggunakan Wireshark dan buat laporan protokol TCP/IP.', '2025-05-20 23:59:00', 4),
(5, 'Tugas 1: Analisis Kebutuhan Sistem', 'Buat dokumen Software Requirements Specification (SRS) untuk sistem informasi kampus.', '2025-05-18 23:59:00', 3);

-- Submissions
INSERT INTO submissions (assignment_id, student_id, file_path, notes, score, status, graded_at) VALUES
(1, 5, 'submissions/rizky_tugas1_if101.pdf', 'Sudah implementasi ketiga algoritma', 88, 'graded', NOW()),
(1, 7, 'submissions/fajar_tugas1_if101.pdf', 'Implementasi lengkap dengan analisis', 92, 'graded', NOW()),
(1, 9, 'submissions/dimas_tugas1_if101.pdf', 'Tugas sudah selesai', 78, 'graded', NOW()),
(2, 5, 'submissions/rizky_tugas2_if101.pdf', 'Rekursi dan iterasi selesai', NULL, 'submitted', NULL),
(3, 5, 'submissions/rizky_tugas1_if201.zip', 'HTML dan CSS sudah responsif', 90, 'graded', NOW()),
(3, 7, 'submissions/fajar_tugas1_if201.zip', 'Menggunakan Flexbox dan Grid', 85, 'graded', NOW()),
(5, 6, 'submissions/dewi_tugas1_si101.pdf', 'ERD dan normalisasi lengkap', 95, 'graded', NOW()),
(5, 8, 'submissions/ayu_tugas1_si101.pdf', 'Sudah dinormalisasi 3NF', 82, 'graded', NOW());

-- Materials
INSERT INTO materials (course_id, title, description, file_path, file_type, uploaded_by) VALUES
(1, 'Slide 1: Pengantar Algoritma', 'Materi pertemuan 1 tentang konsep dasar algoritma dan flowchart', 'materials/if101_slide1.pdf', 'pdf', 2),
(1, 'Slide 2: Array dan List', 'Struktur data Array dan Linked List beserta operasinya', 'materials/if101_slide2.pdf', 'pdf', 2),
(1, 'Modul Praktikum Python', 'Panduan lengkap praktikum pemrograman Python', 'materials/if101_modul.pdf', 'pdf', 2),
(2, 'Slide 1: Pengantar Web Development', 'Sejarah dan ekosistem pengembangan web modern', 'materials/if201_slide1.pdf', 'pdf', 2),
(2, 'Slide 2: HTML5 Semantik', 'Elemen semantik HTML5 dan struktur dokumen', 'materials/if201_slide2.pdf', 'pdf', 2),
(3, 'Slide 1: Konsep Basis Data', 'Pengantar sistem manajemen basis data dan model relasional', 'materials/si101_slide1.pdf', 'pdf', 3),
(3, 'Slide 2: SQL Dasar', 'DDL, DML, dan DCL dalam SQL', 'materials/si101_slide2.pdf', 'pdf', 3),
(4, 'Slide 1: Model OSI dan TCP/IP', 'Layer model OSI dan perbandingan dengan TCP/IP', 'materials/if301_slide1.pdf', 'pdf', 4),
(5, 'Slide 1: Konsep SIM', 'Pengantar sistem informasi manajemen dalam organisasi', 'materials/si201_slide1.pdf', 'pdf', 3);

-- Material downloads
INSERT INTO material_downloads (material_id, student_id) VALUES
(1,5),(1,7),(1,9),(1,10),(2,5),(2,7),(3,5),(4,5),(4,7),(5,5),(6,6),(6,8),(6,11),(7,6),(8,9),(9,6);

-- Announcements
INSERT INTO announcements (title, content, created_by, target_role) VALUES
('Selamat Datang di Clazzy E-Learning!', 'Semester baru telah dimulai. Silakan cek jadwal kuliah dan tugas masing-masing. Semangat belajar!', 1, 'all'),
('Jadwal UTS Semester Genap 2024/2025', 'UTS akan dilaksanakan pada tanggal 2-13 Juni 2025. Pastikan Anda telah menyelesaikan semua tugas sebelum UTS.', 1, 'mahasiswa'),
('Pengumpulan Nilai Akhir', 'Batas pengumpulan nilai akhir adalah 30 Juni 2025. Harap segera menginputkan nilai tugas dan UTS mahasiswa.', 1, 'dosen');

-- Notifications
INSERT INTO notifications (user_id, title, message, type, link) VALUES
(5, 'Tugas Baru: Rekursi dan Iterasi', 'Dr. Ahmad Fauzi telah menambahkan tugas baru di mata kuliah Algoritma dan Pemrograman', 'assignment', '/student/assignments/'),
(5, 'Nilai Tugas 1 Keluar', 'Nilai tugas Algoritma Sorting Anda telah keluar. Nilai: 88', 'assignment', '/student/assignments/'),
(6, 'Materi Baru: SQL Dasar', 'Dr. Siti Rahayu telah mengupload materi baru di Basis Data', 'material', '/student/materials/'),
(7, 'Tugas Baru: JavaScript Interaktif', 'Dr. Ahmad Fauzi telah menambahkan tugas baru', 'assignment', '/student/assignments/');

-- Forums
INSERT INTO forums (course_id, user_id, title, content) VALUES
(1, 5, 'Pertanyaan tentang Merge Sort', 'Saya masih bingung mengenai cara kerja Merge Sort pada array yang ganjil. Bisa dijelaskan?'),
(2, 7, 'Cara membuat layout responsif', 'Ada yang bisa bantu cara terbaik membuat layout responsif tanpa framework CSS?'),
(3, 6, 'Perbedaan JOIN dan UNION', 'Kapan kita harus menggunakan JOIN dan kapan UNION dalam SQL?');

INSERT INTO forum_replies (forum_id, user_id, content) VALUES
(1, 2, 'Merge Sort bekerja dengan membagi array menjadi dua bagian, lalu rekursif mengurutkan masing-masing bagian. Untuk array ganjil, satu bagian akan memiliki satu elemen lebih banyak, tapi prosesnya tetap sama.'),
(1, 7, 'Oh begitu, jadi tidak ada masalah dengan array ganjil ya Pak? Terima kasih!'),
(3, 3, 'JOIN digunakan untuk menggabungkan kolom dari tabel berbeda berdasarkan kondisi, sedangkan UNION menggabungkan baris dari query yang berbeda dengan kolom yang sama.');