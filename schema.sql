-- schema.sql (v1.2)
CREATE DATABASE IF NOT EXISTS ugm_dsh CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ugm_dsh;

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  dharma ENUM('Pendidikan','Penelitian','Pengabdian','Pendukung') NOT NULL,
  tag VARCHAR(120) DEFAULT NULL,
  description TEXT,
  url VARCHAR(500),
  accent VARCHAR(20) DEFAULT 'accent-1',
  icon VARCHAR(60) DEFAULT 'globe',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS faq (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question VARCHAR(255) NOT NULL,
  answer TEXT NOT NULL,
  category VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO services (name, dharma, tag, description, url, accent, icon) VALUES
('SIMASTER', 'Pendidikan', 'Akademik', 'Sistem Informasi Akademik untuk registrasi, nilai, dan transkrip.', 'https://simaster.ugm.ac.id/', 'accent-1','book'),
('eLOK', 'Pendidikan', 'E-Learning', 'Platform pembelajaran online dan manajemen kelas digital.', 'https://elok.ugm.ac.id/', 'accent-2','graduation'),
('UGM Online (MOOC)', 'Pendidikan', 'MOOC', 'Pembelajaran daring terbuka untuk mahasiswa & masyarakat.', 'https://mooc.ugm.ac.id/', 'accent-4','globe'),
('UGM Search (AI)', 'Pendidikan', 'AI', 'Pencarian berbasis AI & pembuatan berita SDGs cerdas.', 'https://search.ugm.ac.id/ai/', 'accent-3','bot'),
('UGM AI Showcase', 'Penelitian', 'Riset', 'Etalase inovasi AI yang dikembangkan oleh UGM.', 'https://ai.ugm.ac.id/', 'accent-1','flask'),
('UGM CORE (EA/SPBE)', 'Penelitian', 'SPBE', 'Arsitektur SPBE UGM (layanan, bisnis, data, infrastruktur, keamanan).', 'https://ea.ugm.ac.id/landing.php', 'accent-4','cog'),
('Marketplace UGM', 'Penelitian', 'Ekosistem', 'Marketplace resmi produk, jasa, & inovasi sivitas.', 'https://market.ugm.ac.id/', 'accent-3','users'),
('University Services', 'Pengabdian', 'Layanan Publik', 'Portal layanan umum bagi mahasiswa, dosen, mitra & orangtua/wali.', 'https://services.ugm.ac.id/', 'accent-5','users'),
('Kontak Darurat', 'Pengabdian', 'Safety', 'Informasi & kanal kedaruratan kampus.', 'https://k5l.ugm.ac.id/', 'accent-1','shield'),
('Aspirasi UGM (SIAP)', 'Pengabdian', 'Feedback', 'Kanal terpadu penyampaian aspirasi di lingkungan UGM.', 'https://aspirasi.ugm.ac.id/', 'accent-2','mail'),
('Peta Kampus', 'Pengabdian', 'Navigasi', 'Akses peta kampus UGM.', 'https://ugm.ac.id/id/tentang-ugm/1494-peta-kampus/', 'accent-3','map'),
('Email UGM', 'Pendukung', 'Komunikasi', 'Komunikasi resmi sivitas & pemangku kepentingan.', 'https://ugmail.ugm.ac.id/', 'accent-1','mail');

INSERT INTO faq (question, answer, category) VALUES
('Bagaimana cara reset password akun UGM?','Kunjungi halaman login dan klik “Lupa Password”. Masukkan username/email UGM lalu ikuti instruksi di email. Jika bermasalah, hubungi IT Support (0274) 588-688.','Akun'),
('Mengapa tidak bisa mengakses SIMASTER?','Kemungkinan: password salah, akun terkunci, cache browser, maintenance, atau koneksi internet. Coba refresh atau gunakan browser berbeda.','Aplikasi'),
('Bagaimana cara mengunduh transkrip nilai?','Login SIMASTER → Akademik → Transkrip Nilai → pilih semester → Cetak/Download (PDF). Pastikan popup blocker dimatikan.','Akademik');