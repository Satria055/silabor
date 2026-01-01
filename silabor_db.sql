-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 01 Jan 2026 pada 09.55
-- Versi server: 10.11.14-MariaDB-cll-lve
-- Versi PHP: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `silq3886_silabor_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `articles`
--

CREATE TABLE `articles` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL COMMENT 'ID admin yang membuat artikel',
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL COMMENT 'Nama file gambar thumbnail',
  `status` enum('published','draft') NOT NULL DEFAULT 'draft',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `articles`
--

INSERT INTO `articles` (`id`, `user_id`, `title`, `slug`, `content`, `thumbnail`, `status`, `created_at`, `updated_at`) VALUES
(1, 10, 'Sistem Manajemen Laboratorium Yayasan Pondok Pesantren Mabadi’ul Ihsan', 'sistem-manajemen-laboratorium-yayasan-pondok-pesantren-mabadiul-ihsan', '<h3 style=\"text-align: center;\" data-start=\"465\" data-end=\"487\">&nbsp;</h3>\r\n<h4 style=\"text-align: center;\" data-start=\"465\" data-end=\"487\">KATA PENGANTAR</h4>\r\n<p data-start=\"489\" data-end=\"726\">Puji syukur kehadirat Allah SWT atas segala limpahan rahmat dan karunia-Nya, sehingga saya dapat menyelesaikan pembuatan Aplikasi Website Sistem Manajemen Laboratorium untuk Yayasan Pondok Pesantren Mabadi&rsquo;ul Ihsan dengan baik.</p>\r\n<p data-start=\"728\" data-end=\"1113\">Website ini saya rancang dan kembangkan sebagai bentuk kontribusi nyata dalam mendukung transformasi digital di lingkungan pendidikan, khususnya dalam pengelolaan laboratorium. Melalui sistem ini, diharapkan kegiatan laboratorium dapat terkelola dengan lebih efektif, mulai dari pendataan alat dan bahan, pengaturan jadwal, pengajuan peminjaman, hingga pelaporan kegiatan praktikum.</p>\r\n<p data-start=\"1115\" data-end=\"1619\">Sebagai Kepala Laboratorium, Guru Informatika di SMP Plus Cordova, sekaligus pengembang website, proses pembuatan sistem ini bukanlah hal yang mudah. Di tengah berbagai tanggung jawab mengajar dan tugas administrasi, saya berusaha meluangkan waktu untuk merancang, menulis kode, menguji, serta mengonlinekan website ini secara mandiri. Tantangan tersebut justru menjadi motivasi bagi saya untuk terus belajar dan berinovasi agar sistem ini dapat berjalan dengan optimal dan bermanfaat bagi lembaga.</p>\r\n<p data-start=\"1621\" data-end=\"1803\">Kini, website Sistem Manajemen Laboratorium ini telah berhasil dipublikasikan secara online dan dapat diakses melalui:<br data-start=\"1743\" data-end=\"1746\">🌐 <strong data-start=\"1749\" data-end=\"1801\"><a class=\"decorated-link\" href=\"https://silabor.my.id/\" target=\"_new\" rel=\"noopener\" data-start=\"1751\" data-end=\"1799\">https://silabor.my.id/</a></strong></p>\r\n<p data-start=\"1805\" data-end=\"2050\">Saya menyampaikan rasa terima kasih yang sebesar-besarnya kepada Yayasan Pondok Pesantren Mabadi&rsquo;ul Ihsan, para guru, rekan sejawat, serta semua pihak yang telah memberikan dukungan moral dan masukan selama proses pengembangan website ini.</p>\r\n<p data-start=\"2052\" data-end=\"2384\">Semoga aplikasi ini dapat menjadi langkah kecil menuju pengelolaan laboratorium yang lebih modern, efisien, dan bermanfaat bagi dunia pendidikan. Saya menyadari bahwa sistem ini masih jauh dari sempurna, oleh karena itu kritik dan saran yang membangun sangat saya harapkan demi perbaikan dan pengembangan di masa yang akan datang.</p>\r\n<p data-start=\"2052\" data-end=\"2384\">&nbsp;</p>\r\n<p data-start=\"2389\" data-end=\"2539\"><strong data-start=\"2389\" data-end=\"2413\"><img src=\"https://silabor.my.id/uploads/articles/1760906272_c3f2b29f2ad619fd9b21.jpg\" alt=\"\" width=\"150\" height=\"150\"></strong></p>\r\n<p data-start=\"2389\" data-end=\"2539\"><strong data-start=\"2389\" data-end=\"2413\">Satria Yudha Pratama, S.Kom.</strong><br data-start=\"2413\" data-end=\"2416\">Guru Informatika SMP Plus Cordova<br data-start=\"2451\" data-end=\"2454\">Kepala Laboratorium<br data-start=\"2473\" data-end=\"2476\">Pengembang Website Sistem Manajemen Laboratorium<br data-start=\"2524\" data-end=\"2527\">Tahun 2025</p>', '1760906345_3fe07742eba3bf0e76ae.jpg', 'published', '2025-10-19 20:39:05', '2025-10-19 20:46:09'),
(2, 21, 'Berita: Santri dan Akademisi Ikuti Pelatihan Public Speaking dan Content Creator', 'berita-santri-dan-akademisi-ikuti-pelatihan-public-speaking-dan-content-creator', '<h2>Berita: Santri dan Akademisi Ikuti Pelatihan Public Speaking dan Content Creator</h2>\r\n<p style=\"text-align: left;\"><strong>Banyuwangi, 27 November 2025</strong> &ndash; Yayasan Pondok Pesantren Mabadi\'ul Ihsan Karangdoro menggelar <strong>Tailor Made Training (TMT) Program Pelatihan Public Speaking dan Content Creator</strong> selama empat hari, 24&ndash;27 November 2025. Kegiatan ini terselenggara berkat kerja sama dengan <strong>SMK Cordova</strong> sebagai panitia dan dukungan <a href=\"https://blkbanyuwangi.kemnaker.go.id/category/kegiatan-pelatihan/\"><strong>Balai Pelatihan Vokasi dan Produktivitas (BPVP) Kabupaten Banyuwangi</strong></a>.</p>\r\n<p style=\"text-align: left;\">Pelatihan menghadirkan pemateri berpengalaman, yakni praktisi dari <a href=\"https://bintangtenggara.net\" target=\"_blank\" rel=\"noopener\"><strong>Radio Bintang Tenggara</strong></a> untuk sesi public speaking dan tim kreatif <a href=\"https://bwi24jam.co.id\" target=\"_blank\" rel=\"noopener\"><strong>Bwi24jam</strong></a> untuk sesi content creator. Peserta terdiri dari mahasiswa, guru, dosen, serta santri di lingkungan yayasan.</p>\r\n<p style=\"text-align: left;\">Ketua Yayasan Mabadi\'ul Ihsan Karangdoro menyampaikan bahwa pelatihan ini menjadi langkah strategis dalam menyiapkan generasi muda menghadapi era digital. &ldquo;Kemampuan berbicara di depan umum dan keterampilan membuat konten kreatif bukan hanya modal komunikasi, tetapi juga peluang karier dan dakwah di ruang digital,&rdquo; ujarnya.</p>\r\n<p style=\"text-align: left;\">Selama pelatihan, peserta mengikuti berbagai sesi interaktif, mulai dari workshop, simulasi presentasi, hingga praktik pembuatan konten digital di Laboratorium Bahasa. Setiap karya peserta dipresentasikan dan mendapat evaluasi langsung dari pemateri.</p>\r\n<p style=\"text-align: left;\">Dengan adanya program TMT ini, diharapkan para peserta mampu mengasah kepercayaan diri, meningkatkan keterampilan komunikasi, serta menciptakan konten yang bermanfaat bagi masyarakat. Pelatihan ini sekaligus menjadi bukti nyata bahwa pesantren dapat beradaptasi dengan perkembangan zaman tanpa meninggalkan nilai-nilai keislaman.</p>\r\n<p><img style=\"display: block; margin-left: auto; margin-right: auto; max-width: 100%; height: auto;\" src=\"https://silabor.my.id/uploads/articles/1764384436_4cf3447e866f6e528020.jpg\" alt=\"Foto Pelatihan 1\" width=\"500\"></p>\r\n<p><img style=\"display: block; margin-left: auto; margin-right: auto; max-width: 100%; height: auto;\" src=\"https://silabor.my.id/uploads/articles/1764384436_a569b310fb1ef8f10ef5.jpg\" alt=\"Foto Pelatihan 2\" width=\"500\"></p>\r\n<p>&nbsp;</p>', '1764384075_5591423d3ba5e22ef72e.jpeg', 'published', '2025-11-29 02:37:24', '2025-11-29 05:10:14'),
(4, 21, 'Berita: Yayasan Mabadi’ul Ihsan Sukses Gelar Pekan Sumatif di Laboratorium', 'berita-yayasan-mabadiul-ihsan-sukses-gelar-pekan-sumatif-di-laboratorium', '<h1>Yayasan Mabadi&rsquo;ul Ihsan Sukses Gelar Pekan Sumatif di Laboratorium</h1>\r\n<p data-path-to-node=\"3\"><strong>KARANGDORO (12/12/2025)</strong> &ndash; Yayasan Pondok Pesantren Mabadi&rsquo;ul Ihsan Karangdoro kembali menunjukkan komitmennya dalam peningkatan mutu dan digitalisasi pendidikan. Selama dua pekan terakhir, yayasan ini sukses menyelenggarakan kegiatan Pekan Sumatif Akhir Semester (SAS) yang terintegrasi untuk seluruh unit pendidikan di bawah naungannya.</p>\r\n<p data-path-to-node=\"4\">Kegiatan evaluasi pembelajaran ini melibatkan siswa dari berbagai jenjang, mulai dari Sekolah Menengah Pertama (SMP), Madrasah Tsanawiyah (MTs), Sekolah Menengah Atas (SMA), Madrasah Aliyah (MA), hingga Sekolah Menengah Kejuruan (SMK).</p>\r\n<p data-path-to-node=\"4\"><img style=\"display: block; margin-left: auto; margin-right: auto; max-width: 100%; height: auto;\" src=\"https://silabor.my.id/uploads/articles/1764557629_f4382f677dcfd0943e74.png\" alt=\"Suasana Ujian\" width=\"1000\" height=\"563\"></p>\r\n<p data-path-to-node=\"6\"><strong>Pemanfaatan Laboratorium Terpusat</strong></p>\r\n<p data-path-to-node=\"7\">Pekan Sumatif ini dilaksanakan mulai tanggal <strong>1 hingga 12 Desember 2025</strong>. Berbeda dengan metode konvensional berbasis kertas, pelaksanaan ujian kali ini dipusatkan di <strong>Laboratorium Komputer Yayasan Ponpes Mabadi&rsquo;ul Ihsan Karangdoro</strong>.</p>\r\n<p data-path-to-node=\"8\">Penggunaan laboratorium ini bertujuan untuk membiasakan siswa dengan sistem ujian berbasis komputer (<em>Computer Based Test</em>), menjamin integritas kejujuran akademik, serta efisiensi dalam pengolahan nilai. Mengingat banyaknya jumlah unit pendidikan dan siswa yang terlibat, panitia menerapkan sistem jadwal bergilir yang tertata rapi sehingga seluruh siswa dapat menggunakan fasilitas laboratorium secara optimal tanpa kendala teknis yang berarti.</p>\r\n<p data-path-to-node=\"9\"><strong>Pelaksanaan Berjalan Sukses</strong></p>\r\n<p data-path-to-node=\"10\">Hingga hari terakhir pelaksanaan pada 12 Desember, kegiatan dilaporkan berjalan dengan <strong>sukses dan lancar</strong>. Infrastruktur jaringan dan perangkat komputer di laboratorium yayasan terbukti mumpuni melayani ratusan akses siswa setiap harinya. Para siswa tampak antusias dan tertib mengikuti prosedur ujian yang telah ditetapkan oleh panitia gabungan unit.</p>\r\n<p data-path-to-node=\"11\">Keberhasilan penyelenggaraan SAS berbasis laboratorium ini menjadi tolak ukur kesiapan Yayasan Mabadi&rsquo;ul Ihsan dalam menghadapi tantangan pendidikan di era digital, sekaligus mempererat sinergi antar unit pendidikan di lingkungan pesantren.</p>\r\n<p data-path-to-node=\"11\"><img style=\"display: block; margin-left: auto; margin-right: auto; max-width: 100%; height: auto;\" src=\"https://silabor.my.id/uploads/articles/1764557712_a64906653677c152b776.png\" alt=\"Dokumentasi 1\" width=\"1000\" height=\"563\"></p>\r\n<p data-path-to-node=\"11\"><img style=\"display: block; margin-left: auto; margin-right: auto; max-width: 100%; height: auto;\" src=\"https://silabor.my.id/uploads/articles/1764557726_b9861655175cd2acc0af.png\" alt=\"Dokumentasi 2\" width=\"1000\" height=\"563\"></p>\r\n<p data-path-to-node=\"11\"><img style=\"display: block; margin-left: auto; margin-right: auto; max-width: 100%; height: auto;\" src=\"https://silabor.my.id/uploads/articles/1764557738_d6d77a188433953c69cd.png\" alt=\"Dokumentasi 3\" width=\"1000\" height=\"563\"></p>', '1764557806_f6f92a8e9223592b65af.png', 'published', '2025-12-01 02:56:46', '2025-12-12 06:09:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `assets`
--

CREATE TABLE `assets` (
  `id` int(10) UNSIGNED NOT NULL,
  `lab_id` int(10) UNSIGNED NOT NULL,
  `kode_aset` varchar(50) NOT NULL,
  `nama_aset` varchar(100) NOT NULL,
  `spesifikasi` text DEFAULT NULL,
  `foto_dokumen` varchar(255) DEFAULT NULL,
  `status` enum('baik','perbaikan','rusak') NOT NULL DEFAULT 'baik',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data untuk tabel `assets`
--

INSERT INTO `assets` (`id`, `lab_id`, `kode_aset`, `nama_aset`, `spesifikasi`, `foto_dokumen`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'WR840N', 'Router TP-LINK WR840N', '300Mbps', '1757705381_6b2aa7cf98b11289bd50.jpg', 'baik', '2025-09-10 14:31:57', '2025-09-12 19:29:41'),
(4, 2, 'WR840N2', 'Router TP-LINK WR840N', '300Mbps', '1757705594_0a89181b53087436d238.jpg', 'baik', '2025-09-12 19:33:14', '2025-09-12 19:33:14'),
(5, 4, 'WR840N3', 'Router TP-LINK WR840N', '300Mbps', '1757705612_0dc571c2e735f5206684.jpg', 'baik', '2025-09-12 19:33:32', '2025-09-12 19:33:32'),
(6, 5, 'WR840N4', 'Router TP-LINK WR840N', '300Mbps', '1757705628_fef3e90f13e463d49ca9.jpg', 'baik', '2025-09-12 19:33:48', '2025-09-12 19:33:48'),
(10, 5, 'ServerXEON', 'PC Server', 'Spesifikasi Singkat Produk :\r\n❖ Processor intel Xeon E5 2630 V3 8C, 16T, 2.4ghz\r\n❖ Motherboard X99 FCLGA 2011-3 DDR4\r\n❖ Cooler Processor PCCooler Tower\r\n❖ Memory RAM ECC DDR4 16GB/32GB 2133MHz\r\n❖ VGA Card 1GB DDR3 Support HDMI\r\n❖ SSD M.2 NVMe 128GB/256GB/512GB/1TB [Windows]\r\n❖ Power Supply 420 Watt 80+ Bronze\r\n❖ Casing Gaming ATX + 4 Fan\r\n❖ LAN Card PCI-E Gigabit', '1760419627_d25fa18e6b993a737a81.jpeg', 'baik', '2025-10-14 05:27:07', '2025-10-14 05:27:07'),
(11, 5, 'PC001/4', 'PC FULL SET 001', 'PC Client 001', '1760428128_9ef69201bc28e106b2f5.jpeg', 'baik', '2025-10-14 07:48:48', '2025-10-14 07:48:48'),
(12, 5, 'PC002/4', 'PC FULL SET 002', 'Laboratorium Komputer 4', '1760428405_55a0b54bbd106477ccee.jpeg', 'baik', '2025-10-14 07:53:25', '2025-10-14 07:53:25'),
(13, 5, 'PC003/4', 'PC FULL SET 003', 'Laboratorium Komputer 4', '1760428471_6338d4c9f1a52e8c9684.jpeg', 'baik', '2025-10-14 07:54:31', '2025-10-14 07:54:31'),
(14, 5, 'PC004/4', 'PC FULL SET 004', 'Laboratorium Komputer 4', '1760428643_c7e01ce28ecdc5f9c5f3.jpeg', 'baik', '2025-10-14 07:57:23', '2025-10-14 07:57:23'),
(15, 5, 'PC005/4', 'PC FULL SET 005', 'Laboratorium Komputer 4', '1760428691_b12d5bb7afdda34518da.jpeg', 'baik', '2025-10-14 07:58:11', '2025-10-14 07:58:11'),
(16, 5, 'PC006/4', 'PC FULL SET 006', 'Laboratorium Komputer 4', '1760428756_b5f13f7b84c9dd9f01f2.jpeg', 'baik', '2025-10-14 07:59:16', '2025-10-14 07:59:16'),
(17, 5, 'PC007/4', 'PC FULL SET 007', 'Laboratirium Komputer 4', '1760428853_97aba6bfcffef82ab0d4.jpeg', 'baik', '2025-10-14 08:00:53', '2025-10-14 08:00:53'),
(18, 5, 'PC008/4', 'PC FULL SET 008', 'Laboratorium Komputer 4', '1760429021_60a3c0f958a6a36b540f.jpeg', 'baik', '2025-10-14 08:03:41', '2025-10-14 08:03:41'),
(19, 5, 'PC009/4', 'PC FULL SET 009', 'Laboratorium Komputer 4', '1760429100_064a872697f730fccecb.jpeg', 'baik', '2025-10-14 08:05:00', '2025-10-14 08:05:00'),
(20, 5, 'PC010/4', 'PC FULL SET 010', 'Laboratorium Komputer 4', '1760429179_f1980b37bde0f5a43a60.jpeg', 'baik', '2025-10-14 08:06:19', '2025-10-14 08:06:19'),
(21, 5, 'PC011/4', 'PC FULL SET 011', 'Laboratorium Komputer 4', '1760429234_5f2ebe2ffc67db6c67fd.jpeg', 'baik', '2025-10-14 08:07:14', '2025-10-14 08:07:14'),
(22, 5, 'PC012/4', 'PC FULL SET 012', 'Laboratorium Komputer 4', '1760429395_2aeffcd0c7688a29a7ba.jpeg', 'baik', '2025-10-14 08:09:55', '2025-10-14 08:09:55'),
(23, 5, 'PC013/4', 'PC FULL SET 013', 'Laboratorium Komputer 4', '1760429430_33d49b93a98b6c6ad1cf.jpeg', 'baik', '2025-10-14 08:10:30', '2025-10-14 08:10:30'),
(24, 5, 'PC014/4', 'PC FULL SET 014', 'Laboratorium Komputer 4', '1760429497_9c109a7fffc58ee90544.jpeg', 'baik', '2025-10-14 08:11:37', '2025-10-14 08:11:37'),
(25, 5, 'PC015/4', 'PC FULL SET 015', 'Laboratorium Komputer 4', '1760429536_f26a43b7a5b3ef816c7f.jpeg', 'baik', '2025-10-14 08:12:16', '2025-10-14 08:12:16'),
(26, 5, 'PC016/4', 'PC FULL SET 016', 'Laboratorium Komputer 4', '1760429565_f5d827afdc366bd91d8e.jpeg', 'baik', '2025-10-14 08:12:45', '2025-10-14 08:21:37'),
(27, 5, 'PC017/4', 'PC FULL SET 017', 'Laboratorium Komputer 4', '1760429706_47ddf24605aa897695e5.jpeg', 'baik', '2025-10-14 08:15:06', '2025-10-14 08:15:06'),
(28, 5, 'PC018/4', 'PC FULL SET 018', 'Laboratorium Komputer 4', '1760429737_a2d2c451af345eb4e8a8.jpeg', 'baik', '2025-10-14 08:15:37', '2025-10-14 08:30:41'),
(29, 5, 'PC019/4', 'PC FULL SET 019', 'Laboratorium Komputer 4', '1760429768_1fa9d681b3ea884317b4.jpeg', 'baik', '2025-10-14 08:16:08', '2025-10-14 08:16:08'),
(30, 5, 'PC020/4', 'PC FULL SET 020', 'Laboratorium Komputer 4', '1760429825_e329b942e07db9069388.jpeg', 'baik', '2025-10-14 08:17:05', '2025-10-14 08:17:05'),
(31, 5, 'PC021/4', 'PC FULL SET 021', 'Laboratorium Komputer 4', '1760429851_6663ad5a82e44eb62a82.jpeg', 'baik', '2025-10-14 08:17:31', '2025-10-14 08:17:31'),
(32, 5, 'PC022/4', 'PC FULL SET 022', 'Laboratorium Komputer 4', '1760429907_d9c6c2117df7d9a03ab7.jpeg', 'baik', '2025-10-14 08:18:27', '2025-10-14 08:18:27'),
(33, 5, 'PC023/4', 'PC FULL SET 023', 'Laboratorium Komputer 4', '1760429940_d3b20b85f517642cca1c.jpeg', 'baik', '2025-10-14 08:19:00', '2025-10-14 08:19:00'),
(34, 5, 'PC024/4', 'PC FULL SET 024', 'Laboratorium Komputer 4', '1760430157_181186386b1a037904a8.jpeg', 'baik', '2025-10-14 08:22:37', '2025-10-14 08:22:37'),
(35, 5, 'PC025/4', 'PC FULL SET 025', 'Laboratorium Komputer 4', '1760430183_059fceb22e1948f952c4.jpeg', 'baik', '2025-10-14 08:23:03', '2025-10-14 08:23:03'),
(36, 5, 'PC026/4', 'PC FULL SET 026', 'Laboratorium Komputer 4', '1760430233_b7decd53fa45645c439b.jpeg', 'baik', '2025-10-14 08:23:53', '2025-10-14 08:23:53'),
(37, 5, 'PC027/4', 'PC FULL SET 027', 'Laboratorium Komputer 4', '1760430263_05368466d6f4c0803476.jpeg', 'baik', '2025-10-14 08:24:23', '2025-10-14 08:24:23'),
(38, 5, 'PC028/4', 'PC FULL SET 028', 'Laboratorium Komputer 4', '1760430312_c61382ca919954abd873.jpeg', 'baik', '2025-10-14 08:25:12', '2025-10-14 08:25:12'),
(39, 5, 'PC029/4', 'PC FULL SET 029', 'Laboratorium Komputer 4', '1760430353_aa9ceb2b1249f6b02b9b.jpeg', 'baik', '2025-10-14 08:25:53', '2025-10-14 08:25:53'),
(40, 5, 'PC030/4', 'PC FULL SET 030', 'Laboratorium Komputer 4', '1760430393_49a74d3fb5402bec91ef.jpeg', 'baik', '2025-10-14 08:26:33', '2025-10-14 08:26:33'),
(41, 5, 'PC031/4', 'PC FULL SET 031', 'Laboratorium Komputer 4', '1760430417_c2fcef052e4fb373dc0c.jpeg', 'baik', '2025-10-14 08:26:57', '2025-10-14 08:26:57'),
(42, 5, 'PC032/4', 'PC FULL SET 032', 'Laboratorium Komputer 4', '1760430460_52e6f6dbcae14b3baee5.jpeg', 'baik', '2025-10-14 08:27:40', '2025-10-14 08:27:40'),
(43, 5, 'PC033/4', 'PC FULL SET 033', 'Laboratorium Komputer 4', '1760430567_9e1444b6b1cd469d6874.jpeg', 'baik', '2025-10-14 08:29:27', '2025-10-14 08:29:27'),
(44, 5, 'PC034/4', 'PC FULL SET 034', 'Laboratorium Komputer 4', '1760430605_39528690323524b025a6.jpeg', 'baik', '2025-10-14 08:30:05', '2025-10-14 08:30:05'),
(45, 5, 'PC035/4', 'PC FULL SET 035', 'Laboratorium Komputer 4', '1760430673_d25f1776b47d5a4444d2.jpeg', 'baik', '2025-10-14 08:31:13', '2025-10-14 08:31:13'),
(46, 5, 'PC036/4', 'PC FULL SET 036', 'Laboratorium Komputer 4', '1760430718_54e5eb32f99d5aed3432.jpeg', 'baik', '2025-10-14 08:31:58', '2025-10-14 08:31:58'),
(47, 4, 'PC001/3', 'PC FULL SET 001', 'Laboratorium Komputer 3', '1760441431_e01a1a2476138eca4b72.jpeg', 'baik', '2025-10-14 11:30:31', '2025-10-14 11:30:31'),
(49, 4, 'PC003/3', 'PC FULL SET 003', 'Laboratorium Komputer 3', '1760441534_063595a50cc896a82331.jpeg', 'baik', '2025-10-14 11:32:14', '2025-10-14 11:32:14'),
(50, 4, 'PC004/3', 'PC FULL SET 004', 'Laboratorium Komputer 3', '1760441727_e9808ebc2f4d11d01b09.jpeg', 'baik', '2025-10-14 11:35:27', '2025-10-14 11:35:27'),
(51, 4, 'PC006/3', 'PC FULL SET 006', 'Laboratorium Komputer 3', '1760441878_5d82ba42913f38bebe5e.jpeg', 'baik', '2025-10-14 11:37:58', '2025-10-14 11:37:58'),
(52, 4, 'PC008/3', 'PC FULL SET 008', 'Laboratorium Komputer 3', '1760441940_e875456ac545419b279d.jpeg', 'baik', '2025-10-14 11:39:00', '2025-10-14 11:39:00'),
(53, 4, 'PC009/3', 'PC FULL SET 009', 'Laboratorium Komputer 3', '1760441968_3ae0b4694ac1e16726b7.jpeg', 'baik', '2025-10-14 11:39:28', '2025-10-14 11:39:28'),
(54, 4, 'PC010/3', 'PC FULL SET 010', 'Laboratorium Komputer 3', '1760442079_bb54fe2bebe26106d6a5.jpeg', 'baik', '2025-10-14 11:41:19', '2025-10-14 11:41:19'),
(55, 4, 'PC011/3', 'PC FULL SET 011', 'Laboratorium Komputer 3', '1760442117_3af9b6aeb8218fe23f64.jpeg', 'baik', '2025-10-14 11:41:57', '2025-10-14 11:41:57'),
(56, 4, 'PC012/3', 'PC FULL SET 012', 'Laboratorium Komputer 3', '1760442173_f03265e4562e1c0ffd3b.jpeg', 'baik', '2025-10-14 11:42:53', '2025-10-14 11:42:53'),
(57, 4, 'PC013/3', 'PC FULL SET 013', 'Laboratorium Komputer 3', '1760442198_08233c63a3b61209ca61.jpeg', 'baik', '2025-10-14 11:43:18', '2025-10-14 11:43:18'),
(58, 4, 'PC014/3', 'PC FULL SET 014', 'Laboratorium Komputer 3', '1760442227_e761321f55624a22cc62.jpeg', 'baik', '2025-10-14 11:43:47', '2025-10-14 11:43:47'),
(59, 4, 'PC015/3', 'PC FULL SET 015', 'Laboratorium Komputer 3', '', 'baik', '2025-10-14 11:44:12', '2025-10-14 11:51:56'),
(60, 4, 'PC016/3', 'PC FULL SET 016', 'Laboratorium Komputer 3', '', 'baik', '2025-10-14 11:45:04', '2025-10-14 11:45:04'),
(61, 4, 'PC017/3', 'PC FULL SET 017', 'Laboratorium Komputer 3', '1760442347_da0a6b36d5e70ffe9348.jpeg', 'baik', '2025-10-14 11:45:47', '2025-10-14 11:45:47'),
(62, 4, 'PC018/3', 'PC FULL SET 018', 'Laboratorium Komputer 3', '1760442380_51cbf55a4cdd00710208.jpeg', 'baik', '2025-10-14 11:46:20', '2025-10-14 11:46:20'),
(63, 4, 'PC019/3', 'PC FULL SET 019', 'Laboratorium Komputer 3', '1760442414_6ec55ac695343a374033.jpeg', 'baik', '2025-10-14 11:46:54', '2025-10-14 11:46:54'),
(64, 4, 'PC021/3', 'PC FULL SET 021', 'Laboratorium Komputer 3', '1760442480_bb1ec987a2fffe2f5389.jpeg', 'baik', '2025-10-14 11:48:00', '2025-10-14 11:48:00'),
(65, 4, 'PC022/3', 'PC FULL SET 022', 'Laboratorium Komputer 3', '1760442515_81e82de5ac603fd3638a.jpeg', 'baik', '2025-10-14 11:48:35', '2025-10-14 11:48:35'),
(66, 4, 'PC023/3', 'PC FULL SET 023', 'Laboratorium Komputer 3', '1760442539_46092a2faa3f06e59214.jpeg', 'baik', '2025-10-14 11:48:59', '2025-10-14 22:13:05'),
(67, 4, 'PC024/3', 'PC FULL SET 024', 'Laboratorium Komputer 3', '', 'baik', '2025-10-14 11:49:49', '2025-10-14 11:49:49'),
(68, 4, 'PC005/3', 'PC FULL SET 005', 'Laboratorium Komputer 3', '1760442652_1672cc4160c78e0d8649.jpeg', 'baik', '2025-10-14 11:50:52', '2025-10-14 11:50:52'),
(69, 4, 'PC007/3', 'PC FULL SET 007', 'Laboratorium Komputer 3', '1760442696_d89d81b0225486da1602.jpeg', 'baik', '2025-10-14 11:51:36', '2025-10-14 11:51:36'),
(70, 4, 'PC020/3', 'PC FULL SET 020', 'Laboratorium Komputer 3', '', 'baik', '2025-10-14 11:52:55', '2025-10-14 11:52:55'),
(71, 4, 'PC025/3', 'PC FULL SET 025', 'Laboratorium Komputer 3', '1760480104_ed320e50dd3d471803f6.jpeg', 'perbaikan', '2025-10-14 11:53:44', '2025-10-14 22:15:04'),
(72, 4, 'PC026/3', 'PC FULL SET 026', 'Laboratorium Komputer 3', '1760442852_3d0ff1d1d2c123cfae6a.jpeg', 'baik', '2025-10-14 11:54:12', '2025-10-14 11:54:12'),
(73, 4, 'PC027/3', 'PC FULL SET 027', 'Laboratorium Komputer 3', '1760442879_dd53d2760880dfd139c3.jpeg', 'baik', '2025-10-14 11:54:39', '2025-10-14 11:54:39'),
(74, 4, 'PC028/3', 'PC FULL SET 028', 'Laboratorium Komputer 3', '1760442928_140c7f91800f8a4e9569.jpeg', 'baik', '2025-10-14 11:55:28', '2025-10-14 22:13:40'),
(75, 5, 'PC029/3', 'PC FULL SET 029', 'Laboratorium Komputer 3', '1760442977_a23f107e8a87588b52c6.jpeg', 'baik', '2025-10-14 11:56:17', '2025-10-14 11:56:17'),
(76, 4, 'PC030/3', 'PC FULL SET 030', 'Laboratorium Komputer 3', '1760443002_34d3d58f8b6e65936220.jpeg', 'perbaikan', '2025-10-14 11:56:42', '2025-10-14 12:42:13'),
(77, 4, 'PC031/3', 'PC FULL SET 031', 'Laboratorium Komputer 3', '1760443085_dbcc5c1ab5e7ebc7fc48.jpeg', 'perbaikan', '2025-10-14 11:58:05', '2025-10-14 12:42:23'),
(78, 4, 'PC032/3', 'PC FULL SET 032', 'Laboratorium Komputer 3', '1760443531_d391da6ab3403a331c34.jpeg', 'perbaikan', '2025-10-14 12:05:31', '2025-10-14 12:42:35'),
(79, 4, 'PC033/3', 'PC FULL SET 033', 'Laboratorium Komputer 3', '1760443647_991493712c36f3d1b5ea.jpeg', 'perbaikan', '2025-10-14 12:07:27', '2025-10-14 12:40:04'),
(80, 4, 'PC035/3', 'PC FULL SET 035', 'Laboratorium Komputer 3', '1760443766_98be6d16f2680bb8613f.jpeg', 'baik', '2025-10-14 12:09:26', '2025-10-14 12:09:26'),
(81, 4, 'PC034/3', 'PC FULL SET 034', 'Laboratorium Komputer 3', '1760443837_0e74f768c82e704c6f8f.jpeg', 'perbaikan', '2025-10-14 12:10:37', '2025-10-14 12:40:16'),
(82, 4, 'PC036/3', 'PC FULL SET 036', 'Laboratorium Komputer 3', '1760445540_e3e99bd31c4da05e427f.jpeg', 'baik', '2025-10-14 12:39:00', '2025-10-14 12:39:00'),
(83, 4, 'KR001/3', 'KURSI LAB KOMPUTER 001', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666143_cbe7b85d656fe634750b.jpg', 'baik', '2025-10-17 01:55:43', '2025-10-17 01:55:43'),
(84, 4, 'KR002/3', 'KURSI LAB KOMPUTER 002', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666274_ad4f070a52bfb7396630.jpg', 'baik', '2025-10-17 01:57:54', '2025-10-17 01:57:54'),
(85, 4, 'KR003/3', 'KURSI LAB KOMPUTER 003', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666329_db2b9ab71a40e056c3cf.jpg', 'baik', '2025-10-17 01:58:49', '2025-10-17 01:58:49'),
(86, 4, 'KR004/3', 'KURSI LAB KOMPUTER 004', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666363_39a075c18c68953db763.jpg', 'baik', '2025-10-17 01:59:11', '2025-10-17 02:02:11'),
(87, 4, 'KR005/3', 'KURSI LAB KOMPUTER 005', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666571_ac04916890c3ca041413.jpg', 'baik', '2025-10-17 02:02:51', '2025-10-17 02:02:51'),
(88, 4, 'KR006/3', 'KURSI LAB KOMPUTER 006', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666597_50046755f4f30add8d33.jpg', 'baik', '2025-10-17 02:03:17', '2025-10-17 02:03:17'),
(89, 4, 'KR007/3', 'KURSI LAB KOMPUTER 007', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666617_4c43692878e86675b76c.jpg', 'baik', '2025-10-17 02:03:37', '2025-10-17 02:03:37'),
(90, 4, 'KR008/3', 'KURSI LAB KOMPUTER 008', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666719_5d070a8b0d5cdf8c3a00.jpg', 'baik', '2025-10-17 02:05:19', '2025-10-17 02:05:19'),
(91, 4, 'KR009/3', 'KURSI LAB KOMPUTER 009', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666742_84a66f146b34c4e50551.jpg', 'baik', '2025-10-17 02:05:42', '2025-10-17 02:05:42'),
(92, 4, 'KR010/3', 'KURSI LAB KOMPUTER 010', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666773_b77e3192969eee8b2d49.jpg', 'baik', '2025-10-17 02:06:13', '2025-10-17 02:06:13'),
(93, 4, 'KR011/3', 'KURSI LAB KOMPUTER 011', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666808_232e6ce4dee099a04c45.jpg', 'baik', '2025-10-17 02:06:48', '2025-10-17 02:08:40'),
(94, 4, 'KR012/3', 'KURSI LAB KOMPUTER 012', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760666905_45a9086c77ec55ebaddd.jpg', 'baik', '2025-10-17 02:08:25', '2025-10-17 02:08:25'),
(95, 4, 'KR013/3', 'KURSI LAB KOMPUTER 013', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668143_6f9454b160f5d9140138.jpg', 'baik', '2025-10-17 02:29:03', '2025-10-17 02:29:03'),
(96, 4, 'KR014/3', 'KURSI LAB KOMPUTER 014', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668197_9d4523ce69cf64653949.jpg', 'baik', '2025-10-17 02:29:57', '2025-10-17 02:29:57'),
(97, 4, 'KR015/3', 'KURSI LAB KOMPUTER 015', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668225_f82d74fdadb258f40858.jpg', 'baik', '2025-10-17 02:30:25', '2025-10-17 02:30:25'),
(98, 4, 'KR016/3', 'KURSI LAB KOMPUTER 016', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668259_268577a5108bc0675e86.jpg', 'baik', '2025-10-17 02:30:59', '2025-10-17 02:30:59'),
(99, 4, 'KR017/3', 'KURSI LAB KOMPUTER 017', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668289_5d1c154eedb79ca40315.jpg', 'baik', '2025-10-17 02:31:29', '2025-10-17 02:31:29'),
(100, 4, 'KR018/3', 'KURSI LAB KOMPUTER 018', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668341_d2a67314c6f7d90cdc72.jpg', 'baik', '2025-10-17 02:32:21', '2025-10-17 02:32:21'),
(101, 4, 'KR019/3', 'KURSI LAB KOMPUTER 019', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668462_1649a244d76623cfa05f.jpg', 'baik', '2025-10-17 02:34:22', '2025-10-17 02:34:22'),
(102, 4, 'KR020/3', 'KURSI LAB KOMPUTER 020', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668498_6f0b2bd482949f2ad81b.jpg', 'baik', '2025-10-17 02:34:58', '2025-10-17 02:34:58'),
(103, 4, 'KR021/3', 'KURSI LAB KOMPUTER 021', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668558_e5e166b6f662e879d58e.jpg', 'baik', '2025-10-17 02:35:58', '2025-10-17 02:35:58'),
(104, 4, 'KR022/3', 'KURSI LAB KOMPUTER 022', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668719_611cdb6449bb3c7ddc99.jpg', 'baik', '2025-10-17 02:36:37', '2025-10-17 02:38:39'),
(105, 4, 'KR023/3', 'KURSI LAB KOMPUTER 023', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668625_0449fab0bf8ecbe95f96.jpg', 'baik', '2025-10-17 02:37:05', '2025-10-17 02:37:05'),
(106, 4, 'KR024/3', 'KURSI LAB KOMPUTER 024', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668658_2b3fe74740531ad336c0.jpg', 'baik', '2025-10-17 02:37:38', '2025-10-17 02:37:38'),
(107, 4, 'KR025/3', 'KURSI LAB KOMPUTER 025', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668691_6edb6e0057ad4e91ce91.jpg', 'baik', '2025-10-17 02:38:11', '2025-10-17 02:38:11'),
(108, 4, 'KR026/3', 'KURSI LAB KOMPUTER 026', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668762_d5c9bcdbb67d0022fb7d.jpg', 'baik', '2025-10-17 02:39:22', '2025-10-17 02:39:22'),
(109, 4, 'KR027/3', 'KURSI LAB KOMPUTER 027', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668791_552f6bcbeb1590bb1126.jpg', 'baik', '2025-10-17 02:39:51', '2025-10-17 02:39:51'),
(110, 4, 'KR028/3', 'KURSI LAB KOMPUTER 028', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668819_600b7ab05b4d4cd0dd1d.jpg', 'baik', '2025-10-17 02:40:19', '2025-10-17 02:40:19'),
(111, 4, 'KR029/3', 'KURSI LAB KOMPUTER 029', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668848_1d57f2414f9d15cddd4a.jpg', 'baik', '2025-10-17 02:40:48', '2025-10-17 02:40:48'),
(112, 4, 'KR030/3', 'KURSI LAB KOMPUTER 030', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668878_0c224832205459241527.jpg', 'baik', '2025-10-17 02:41:18', '2025-10-17 02:41:18'),
(113, 4, 'KR031/3', 'KURSI LAB KOMPUTER 031', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668947_2fb2f5af2e20e52c239b.jpg', 'baik', '2025-10-17 02:42:27', '2025-10-17 02:42:27'),
(114, 4, 'KR032/3', 'KURSI LAB KOMPUTER 032', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760668972_a14860563563e029720a.jpg', 'baik', '2025-10-17 02:42:52', '2025-10-17 02:42:52'),
(115, 4, 'KR033/3', 'KURSI LAB KOMPUTER 3', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760669012_5145534b787f37edd9dd.jpg', 'baik', '2025-10-17 02:43:32', '2025-10-17 02:43:32'),
(116, 4, 'KR034/3', 'KURSI LAB KOMPUTER 034', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760669045_8490fff8f6860f1f2ec0.jpg', 'baik', '2025-10-17 02:44:05', '2025-10-17 02:44:05'),
(117, 4, 'KR035/3', 'KURSI LAB KOMPUTER 035', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760669079_79d46a47e59657c1609f.jpg', 'baik', '2025-10-17 02:44:39', '2025-10-17 02:44:39'),
(118, 4, 'KR036/3', 'KURSI LAB KOMPUTER 036', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 3.', '1760669117_53e05bc20f650248e37f.jpg', 'baik', '2025-10-17 02:45:17', '2025-10-17 02:45:17'),
(119, 5, 'KR001/4', 'KURSI LAB KOMPUTER 001', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760679478_e078e041af776b4e37d1.jpg', 'baik', '2025-10-17 05:37:58', '2025-10-17 05:37:58'),
(120, 5, 'KR002/4', 'KURSI LAB KOMPUTER 002', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760679509_4b6bacae550422021a4b.jpg', 'baik', '2025-10-17 05:38:29', '2025-10-17 05:38:29'),
(121, 5, 'KR004/4', 'KURSI LAB KOMPUTER 004', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4', '1760680276_2f34cd8c01e0d00f968f.jpg', 'baik', '2025-10-17 05:51:16', '2025-10-17 05:51:16'),
(122, 5, 'KR005/4', 'KURSI LAB KOMPUTER 005', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760680918_f04b14a140a141100494.jpg', 'baik', '2025-10-17 06:01:41', '2025-10-17 06:01:58'),
(123, 5, 'KR006/4', 'KURSI LAB KOMPUTER 006', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760680951_cd713074703e9fe9f574.jpg', 'baik', '2025-10-17 06:02:31', '2025-10-17 06:02:31'),
(124, 5, 'KR007/4', 'KURSI LAB KOMPUTER 007', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760680986_ed22f728a9a6345edcc7.jpg', 'baik', '2025-10-17 06:03:06', '2025-10-17 06:03:06'),
(125, 5, 'KR008/4', 'KURSI LAB KOMPUTER 008', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760681072_0481133c409591f079c9.jpg', 'baik', '2025-10-17 06:04:32', '2025-10-17 06:04:32'),
(126, 5, 'KR009/4', 'KURSI LAB KOMPUTER 009', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760681430_184efe50cb93910efe4c.jpg', 'baik', '2025-10-17 06:10:30', '2025-10-17 06:10:30'),
(127, 5, 'KR010/4', 'KURSI LAB KOMPUTER 010', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760681464_d3a3c0bcbf201ef473c4.jpg', 'baik', '2025-10-17 06:11:04', '2025-10-17 06:11:04'),
(128, 5, 'KR011/4', 'KURSI LAB KOMPUTER 011', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760681516_26da1bb1e21d0c25e3d6.jpg', 'baik', '2025-10-17 06:11:56', '2025-10-17 06:11:56'),
(129, 5, 'KR012/4', 'KURSI LAB KOMPUTER 012', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760681554_e48af148c2630f5e68f9.jpg', 'baik', '2025-10-17 06:12:34', '2025-10-17 06:12:34'),
(130, 5, 'KR013/4', 'KURSI LAB KOMPUTER 4', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760681579_4b2bb28bad76bfaaa9ac.jpg', 'baik', '2025-10-17 06:12:59', '2025-10-17 06:12:59'),
(131, 5, 'KR014/4', 'KURSI LAB KOMPUTER 014', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760681618_52001b8faa2bb13aadae.jpg', 'baik', '2025-10-17 06:13:38', '2025-10-17 06:13:38'),
(132, 5, 'KR015/4', 'KURSI LAB KOMPUTER 015', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760681870_3f6e45f402aeb923ad66.jpg', 'baik', '2025-10-17 06:17:50', '2025-10-17 06:17:50'),
(133, 5, 'KR016/4', 'KURSI LAB KOMPUTER 016', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760681962_846f45965cfc5f7a23f8.jpg', 'baik', '2025-10-17 06:19:22', '2025-10-17 06:19:22'),
(134, 5, 'KR017/4', 'KURSI LAB KOMPUTER 017', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760681993_9b43d0bc64063d4c1737.jpg', 'baik', '2025-10-17 06:19:53', '2025-10-17 06:19:53'),
(135, 5, 'KR018/4', 'KURSI LAB KOMPUTER 018', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682021_c61072f202f8ae9dbd58.jpg', 'baik', '2025-10-17 06:20:21', '2025-10-17 06:20:21'),
(136, 5, 'KR019/4', 'KURSI LAB KOMPUTER 019', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682050_09afffee3c20f32c5785.jpg', 'baik', '2025-10-17 06:20:50', '2025-10-17 06:20:50'),
(137, 5, 'KR020/4', 'KURSI LAB KOMPUTER 020', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682134_29ad4b674823fbc28147.jpg', 'baik', '2025-10-17 06:22:14', '2025-10-17 06:22:14'),
(138, 5, 'KRO21/4', 'KURSI LAB KOMPUTER 021', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682168_0dbc965a918b738f05fc.jpg', 'baik', '2025-10-17 06:22:48', '2025-10-17 06:22:48'),
(139, 5, 'KR022/4', 'KURSI LAB KOMPUTER 022', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682207_6bf9611faee4a4c1829a.jpg', 'baik', '2025-10-17 06:23:27', '2025-10-17 06:23:27'),
(140, 5, 'KR023/4', 'KURSI LAB KOMPUTER 023', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682233_ecfd23a63dd862b23562.jpg', 'baik', '2025-10-17 06:23:53', '2025-10-17 06:23:53'),
(141, 5, 'KR025/4', 'KURSI LAB KOMPUTER 025', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682265_ad40978bd79f2c28de7e.jpg', 'baik', '2025-10-17 06:24:25', '2025-10-17 06:24:25'),
(142, 5, 'KR026/4', 'KURSI KOMPUTER LAB 026', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682299_e84944f8f936280c28d0.jpg', 'baik', '2025-10-17 06:24:59', '2025-10-17 06:24:59'),
(143, 5, 'KR027/4', 'KURSI LAB KOMPUTER 027', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682335_a52f27f6097da0fa5532.jpg', 'baik', '2025-10-17 06:25:35', '2025-10-17 06:25:35'),
(144, 5, 'KR028/4', 'KURSI LAB KOMPUTER 028', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682372_a3ac6f189e99b8c562a8.jpg', 'baik', '2025-10-17 06:26:12', '2025-10-17 06:26:12'),
(145, 5, 'KR029/4', 'KURSI LAB KOMPUTER 029', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682414_2686fdf9466a909f8890.jpg', 'baik', '2025-10-17 06:26:54', '2025-10-17 06:26:54'),
(146, 5, 'KR030/4', 'KURSI LAB KOMPUTER 030', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682452_04c0644748263f20cabc.jpg', 'baik', '2025-10-17 06:27:32', '2025-10-17 06:27:32'),
(147, 5, 'KR031/4', 'KURSI LAB KOMPUTER 031', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682480_0874364a25793ee8f164.jpg', 'baik', '2025-10-17 06:28:00', '2025-10-17 06:28:00'),
(148, 5, 'KR032/4', 'KURSI LAB KOMPUTER 032', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682510_eaa71b27d728966d7702.jpg', 'baik', '2025-10-17 06:28:30', '2025-10-17 06:28:30'),
(149, 5, 'KR033/4', 'KURSI LAB KOMPUTER 033', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682661_c3764d5b464c02c98aa5.jpg', 'baik', '2025-10-17 06:31:01', '2025-10-17 06:31:01'),
(150, 5, 'KR034/4', 'KURSI LAB KOMPUTER 034', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682735_ed288be7c900877929f8.jpg', 'baik', '2025-10-17 06:32:15', '2025-10-17 06:32:15'),
(151, 5, 'KR035/4', 'KURSI LAB KOMPUTER 035', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682775_27602763e7ac5862eb70.jpg', 'baik', '2025-10-17 06:32:55', '2025-10-17 06:32:55'),
(152, 5, 'KR036/4', 'KURSI LAB KOMPUTER 036', 'Kursi besi dengan sandaran, warna Merah, digunakan di Laboratorium Komputer 4.', '1760682798_f52f7f619d96dfa7d892.jpg', 'baik', '2025-10-17 06:33:18', '2025-10-17 06:33:18'),
(153, 6, 'PC001/LB', 'PC FULL SET 001', 'PC full set dengan Earphone + booth channel Orbit', '1760694817_b6c433b0db5d304fc18c.jpg', 'baik', '2025-10-17 09:53:37', '2025-10-17 09:53:37'),
(154, 6, 'PC002/LB', 'PC FULL SET 002', 'PC full set dengan Earphone + booth channel Orbit', '1760694902_49458b25e5db1bb39054.jpg', 'baik', '2025-10-17 09:55:02', '2025-10-17 09:55:02'),
(155, 6, 'PC003/LB', 'PC FULL SET 003', 'PC full set dengan Earphone + booth channel Orbit', '1760694952_da3aa38c711e3fe08fe6.jpg', 'baik', '2025-10-17 09:55:52', '2025-10-17 09:55:52'),
(156, 6, 'PC004/LB', 'PC FULL SET 004', 'PC full set dengan Earphone + booth channel Orbit', '1760695089_1dd448dac1ff8b425a2d.jpg', 'baik', '2025-10-17 09:58:09', '2025-10-17 09:58:09'),
(157, 6, 'PC005/LB', 'PC FULL SET 005', 'PC full set dengan Earphone + booth channel Orbit', '1760695154_2518e3ca93a24aa7a36f.jpg', 'baik', '2025-10-17 09:59:14', '2025-10-17 09:59:14'),
(158, 6, 'PC006/LB', 'PC FULL SET 006', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760695526_45e4626dd52ee81e96b0.jpg', 'baik', '2025-10-17 10:05:26', '2025-10-17 10:05:26'),
(159, 6, 'PC007/LB', 'PC FULL SET 007', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760695559_a889f5229a29e2dd3a99.jpg', 'baik', '2025-10-17 10:05:59', '2025-10-17 10:05:59'),
(160, 6, 'PC008/LB', 'PC FULL SET 008', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760695662_70aabfa299e7b647c8c7.jpg', 'baik', '2025-10-17 10:07:42', '2025-10-17 10:07:42'),
(161, 6, 'PC009/LB', 'PC FULL SET 009', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760695688_b76bc1e00c11613707c6.jpg', 'baik', '2025-10-17 10:08:08', '2025-10-17 10:08:08'),
(162, 6, 'PC010/LB', 'PC FULL SET 010', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760695755_553427ed42ca1af0a2b0.jpg', 'baik', '2025-10-17 10:09:15', '2025-10-17 10:09:15'),
(163, 6, 'PC011/LB', 'PC FULL SET 011', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760695785_26c1b3bb824857214cf1.jpg', 'baik', '2025-10-17 10:09:45', '2025-10-17 10:09:45'),
(164, 6, 'PC012/LB', 'PC FULL SET 012', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760695814_444af450dedf69702477.jpg', 'baik', '2025-10-17 10:10:14', '2025-10-17 10:10:14'),
(165, 6, 'PC013/LB', 'PC FULL SET 013', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760695839_1a6d30310e66bd63e164.jpg', 'baik', '2025-10-17 10:10:39', '2025-10-17 10:10:39'),
(166, 6, 'PC014/LB', 'PC FULL SET 014', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696009_c03419c58f0f36d91dec.jpg', 'baik', '2025-10-17 10:13:29', '2025-10-17 10:13:29'),
(167, 6, 'PC015/LB', 'PC FULL SET 015', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696056_72420580864e00ffe4cf.jpg', 'baik', '2025-10-17 10:14:16', '2025-10-17 10:14:16'),
(168, 6, 'PC016/LB', 'PC FULL SET 016', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696108_6a1148cac983ec35668a.jpg', 'baik', '2025-10-17 10:15:08', '2025-10-17 10:15:08'),
(169, 6, 'PC017/LB', 'PC FULL SET 017', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696139_79348659c68132f0f3df.jpg', 'baik', '2025-10-17 10:15:39', '2025-10-17 10:15:39'),
(170, 6, 'PC018/LB', 'PC FULL SET 018', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696203_e6e192a9cdca3318bb7a.jpg', 'baik', '2025-10-17 10:16:43', '2025-10-17 10:16:43'),
(171, 6, 'PC019/LB', 'PC FULL SET 019', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696233_27e8af2173db39b2b552.jpg', 'baik', '2025-10-17 10:17:13', '2025-10-17 10:17:13'),
(172, 6, 'PC020/LB', 'PC FULL SET 020', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696256_9a6b6c1d275681f92c35.jpg', 'baik', '2025-10-17 10:17:36', '2025-10-17 10:17:36'),
(173, 6, 'PC021/LB', 'PC FULL SET 021', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696282_32b5f881dfedf396c4d8.jpg', 'baik', '2025-10-17 10:18:02', '2025-10-17 10:18:02'),
(174, 6, 'PC022/LB', 'PC FULL SET 022', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696324_d7bb073ce9ba31ea7ebb.jpg', 'baik', '2025-10-17 10:18:44', '2025-10-17 10:18:44'),
(175, 6, 'PC023/LB', 'PC FULL SET 023', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696350_a44700384c54e1069d9d.jpg', 'baik', '2025-10-17 10:19:10', '2025-10-17 10:19:10'),
(176, 6, 'PC024/LB', 'PC FULL SET 024', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696374_5a033d4c2b1617706465.jpg', 'baik', '2025-10-17 10:19:34', '2025-10-17 10:19:34'),
(177, 6, 'PC025/LB', 'PC FULL SET 025', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696400_83ddc0ab1b2aac1199e0.jpg', 'baik', '2025-10-17 10:20:00', '2025-10-17 10:20:00'),
(178, 6, 'PC026/LB', 'PC FULL SET 026', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696426_f429d3963d9d6dacd225.jpg', 'baik', '2025-10-17 10:20:26', '2025-10-17 10:20:26'),
(179, 6, 'PC027/LB', 'PC FULL SET 027', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696454_3f48473bb2de6fa8dbe9.jpg', 'baik', '2025-10-17 10:20:54', '2025-10-17 10:20:54'),
(180, 6, 'PC028/LB', 'PC FULL SET 028', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696487_d23a7fea517d5a2758d8.jpg', 'baik', '2025-10-17 10:21:27', '2025-10-17 10:21:27'),
(181, 6, 'PC029/LB', 'PC FULL SET 029', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696521_f3293b5a6eaabfb80f7e.jpg', 'baik', '2025-10-17 10:22:01', '2025-10-17 10:22:01'),
(182, 6, 'PC030/LB', 'PC FULL SET 030', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696561_f4ddf6cf4c1a142b6bf0.jpg', 'baik', '2025-10-17 10:22:41', '2025-10-17 10:22:41'),
(183, 6, 'PC031/LB', 'PC FULL SET 031', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696586_b642d49a769273273334.jpg', 'baik', '2025-10-17 10:23:06', '2025-10-17 10:23:06'),
(184, 6, 'PC032/LB', 'PC FULL SET 032', 'PC full set dengan Earphone + booth channel Orbit\r\n', '1760696613_8ea56a8775d1ac803db4.jpg', 'baik', '2025-10-17 10:23:33', '2025-10-17 10:23:33'),
(185, 6, 'VSt01/LB', 'SAMOTO SVC-20KN', 'Voltage Stabilizer Lab Bahasa', '1760696761_5186612fb12bdfe10d21.jpg', 'baik', '2025-10-17 10:26:01', '2025-10-17 10:26:01'),
(186, 6, 'PRL001/LB', 'PROLINK', 'Prolink charging speed', '1760696911_cf14cc5355ad48462fbf.jpg', 'baik', '2025-10-17 10:28:31', '2025-10-17 10:28:31'),
(187, 6, 'PCOP/LB', 'PC FULL SET OP', 'PC fullset operator dengan 2 monitor, orbit, dan earphone (earphone butuh perbaikan, kulitnya sudah banyak yang ngeletek)', '1760697089_5eb3ab1d198bc4e45560.jpg', 'baik', '2025-10-17 10:31:29', '2025-10-17 10:31:29'),
(188, 6, 'AC001/LB', 'AC FTC35NV14', 'AC lab Bahasa', '1760697189_a751466de28ea5c6fd54.jpg', 'baik', '2025-10-17 10:33:09', '2025-10-17 10:33:09'),
(189, 6, 'AC002/LB', 'AC FTC35NV14	', 'AC 2 Lab Bahasa', '1760697248_c5487922ea343cd14eeb.jpg', 'baik', '2025-10-17 10:34:08', '2025-10-17 10:34:08'),
(190, 6, 'TVOO1/LB', 'TV SONY', 'TV Monitor/ layar utama depan', '1760697587_c0adb33052a967686669.jpg', 'baik', '2025-10-17 10:39:47', '2025-10-17 10:39:47'),
(191, 6, 'SND01/LB', 'BMB SPEAKER', 'BMB Speaker', '1760697667_d3d4906077564c5355d2.jpg', 'baik', '2025-10-17 10:41:07', '2025-10-17 10:41:07'),
(192, 6, 'SND02/LB', 'BMB SPEAKER', 'BMB Speaker', '1760697704_908e5c8d062450a7a04c.jpg', 'baik', '2025-10-17 10:41:44', '2025-10-17 10:41:44'),
(193, 6, 'KRG01/LB', 'KURSI GURU/OP', 'Kursi guru depan', '1760697840_6040c4934b8964c135f9.jpg', 'baik', '2025-10-17 10:44:00', '2025-10-17 10:44:00'),
(194, 6, 'KSG02/LB', 'KURSI GURU/OP', 'Kursi guru depan', '1760697892_54aa2a379d097f666cd5.jpg', 'rusak', '2025-10-17 10:44:52', '2025-10-17 10:44:52'),
(195, 6, 'KRS01/LB', 'KURSI SISWA', 'Kursi biru yang dipakai oleh siswa/mahasiswa', '1760698024_16ca2585a7bfa75674d3.jpg', 'baik', '2025-10-17 10:47:04', '2025-10-17 10:47:04'),
(196, 5, 'MJ001/3', 'MEJA LAB KOMPUTER 001', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760750970_20f3479403ab737e3908.jpeg', 'baik', '2025-10-18 01:29:30', '2025-10-18 01:29:30'),
(197, 4, 'MJ002/3', 'MEJA LAB KOMPUTER 002', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751046_06cf21fb1cfe5b01ee30.jpeg', 'baik', '2025-10-18 01:30:46', '2025-10-18 01:30:46'),
(198, 4, 'MJ003/3', 'MEJA LAB KOMPUTER 003', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '', 'baik', '2025-10-18 01:31:22', '2025-10-18 01:31:22'),
(199, 4, 'MJ004/3', 'MEJA LAB KOMPUTER 004', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751152_3b7b229b7943a06d2ae7.jpeg', 'baik', '2025-10-18 01:32:32', '2025-10-18 01:32:32'),
(200, 4, 'MJ005/3', 'MEJA LAB KOMPUTER 005', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751185_782c2152003f131e4000.jpeg', 'baik', '2025-10-18 01:33:05', '2025-10-18 01:33:05'),
(201, 4, 'MJ006/3', 'MEJA LAB KOMPUTER 006', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751214_3d0ec822b4a8bbe7afb6.jpeg', 'baik', '2025-10-18 01:33:34', '2025-10-18 01:33:34'),
(202, 4, 'MJ007/3', 'MEJA LAB KOMPUTER 007', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751250_639a4d05dbffc6c66a8d.jpeg', 'baik', '2025-10-18 01:34:10', '2025-10-18 01:34:10'),
(203, 4, 'MJ008/3', 'MEJA LAB KOMPUTER 008', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751279_f00e830a5a3b817d3ab7.jpeg', 'baik', '2025-10-18 01:34:39', '2025-10-18 01:34:39'),
(204, 4, 'MJ009/3', 'MEJA LAB KOMPUTER 009', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751321_fbfea4ed2a32ba77469c.jpeg', 'baik', '2025-10-18 01:35:21', '2025-10-18 01:35:21'),
(205, 4, 'MJ010/3', 'MEJA LAB KOMPUTER 010', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751369_5dbc5227951beed3eeb4.jpeg', 'baik', '2025-10-18 01:36:09', '2025-10-18 01:36:09'),
(206, 4, 'MJ011/3', 'MEJA LAB KOMPUTER 011', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751403_d79b6d004cfce64736b3.jpeg', 'baik', '2025-10-18 01:36:43', '2025-10-18 01:36:43'),
(207, 4, 'MJ012/3', 'MEJA LAB KOMPUTER 012', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751433_14e68b9b3630c641fdec.jpeg', 'baik', '2025-10-18 01:37:13', '2025-10-18 01:37:13'),
(208, 4, 'MJ013/3', 'MEJA LAB KOMPUTER 013', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751467_72d276130045d0336ceb.jpeg', 'baik', '2025-10-18 01:37:47', '2025-10-18 01:37:47'),
(209, 4, 'MJ014/3', 'MEJA LAB KOMPUTER 014', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751503_735c3a25be4354f3a09f.jpeg', 'baik', '2025-10-18 01:38:23', '2025-10-18 01:38:23'),
(210, 4, 'MJ015/3', 'MEJA LAB KOMPUTER 015', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751538_aa3d0e8b00671e9078bc.jpeg', 'baik', '2025-10-18 01:38:58', '2025-10-18 01:38:58'),
(211, 4, 'MJ016/3', 'MEJA LAB KOMPUTER 016', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751573_a4f5980ea833450356c5.jpeg', 'baik', '2025-10-18 01:39:33', '2025-10-18 01:39:33'),
(212, 4, 'MJ017/3', 'MEJA LAB KOMPUTER 017', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751604_83d27e5c474f3af58546.jpeg', 'baik', '2025-10-18 01:40:04', '2025-10-18 01:40:04'),
(213, 4, 'MJ018/3', 'MEJA LAB KOMPUTER 018', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751632_ac81873d6c8191be8f05.jpeg', 'baik', '2025-10-18 01:40:32', '2025-10-18 01:40:32'),
(214, 4, 'MJ019/3', 'MEJA LAB KOMPUTER 019', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751733_3e58e3c330f3257ce890.jpeg', 'baik', '2025-10-18 01:42:13', '2025-10-18 01:42:13'),
(215, 4, 'MJ020/3', 'MEJA LAB KOMPUTER 020', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751768_0210340ec13a3d291d98.jpeg', 'baik', '2025-10-18 01:42:48', '2025-10-18 01:42:48'),
(216, 4, 'MJ021/3', 'MEJA LAB KOMPUTER 021', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751803_5f2287b3fd728fc4912c.jpeg', 'baik', '2025-10-18 01:43:23', '2025-10-18 01:43:23'),
(217, 4, 'MJ022/3', 'MEJA LAB KOMPUTER 022', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751886_61793162c3558ec7d391.jpeg', 'baik', '2025-10-18 01:44:46', '2025-10-18 01:44:46'),
(218, 4, 'MJ023/3', 'MEJA LAB KOMPUTER 023', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760751970_9d9fcf2b31e082fcaa24.jpeg', 'baik', '2025-10-18 01:46:10', '2025-10-18 01:46:10'),
(219, 4, 'MJ024/3', 'MEJA LAB KOMPUTER 024', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752072_e481799a543d90fe171c.jpeg', 'baik', '2025-10-18 01:47:52', '2025-10-18 01:47:52'),
(220, 4, 'MJ025/3', 'MEJA LAB KOMPUTER 025', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752105_c66a16611b576aa007a9.jpeg', 'baik', '2025-10-18 01:48:25', '2025-10-18 01:48:25'),
(221, 4, 'MJ026/3', 'MEJA LAB KOMPUTER 026', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752152_46b2d80726b111e01b54.jpeg', 'baik', '2025-10-18 01:49:12', '2025-10-18 01:49:12'),
(222, 4, 'MJ027/3', 'MEJA LAB KOMPUTER 027', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752181_c1dc1f9851e14662910e.jpeg', 'baik', '2025-10-18 01:49:41', '2025-10-18 01:49:41'),
(223, 4, 'MJ028/3', 'MEJA LAB KOMPUTER 028', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752212_5b17061e485e6efe795e.jpeg', 'baik', '2025-10-18 01:50:12', '2025-10-18 01:50:12'),
(224, 4, 'MJ029/3', 'MEJA LAB KOMPUTER 029', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752262_5fb16f83ebca7a1c298b.jpeg', 'baik', '2025-10-18 01:51:02', '2025-10-18 01:51:02'),
(225, 4, 'MJ030/3', 'MEJA LAB KOMPUTER 030', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752295_a3d5c513ce2ca76041ca.jpeg', 'baik', '2025-10-18 01:51:35', '2025-10-18 01:51:35'),
(226, 4, 'MJ031/3', 'MEJA LAB KOMPUTER 031', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752328_9dd7e7cf7c477f4ec9f1.jpeg', 'baik', '2025-10-18 01:52:08', '2025-10-18 01:52:08'),
(227, 4, 'MJ032/3', 'MEJA LAB KOMPUTER 032', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752366_c0a3a770ee2755c3f8a0.jpeg', 'baik', '2025-10-18 01:52:46', '2025-10-18 01:52:46'),
(228, 4, 'MJ033/3', 'MEJA LAB KOMPUTER 033', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752397_580d451e63fb17f943de.jpeg', 'baik', '2025-10-18 01:53:17', '2025-10-18 01:53:17'),
(229, 4, 'MJ034/3', 'MEJA LAB KOMPUTER 034', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752423_89f59d9258753d8709a0.jpeg', 'baik', '2025-10-18 01:53:43', '2025-10-18 01:53:43'),
(230, 4, 'MJ035/3', 'MEJA LAB KOMPUTER 035', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752453_2b3f66418294d472ff0d.jpeg', 'baik', '2025-10-18 01:54:13', '2025-10-18 01:54:13'),
(231, 4, 'MJ036/3', 'MEJA LAB KOMPUTER 036', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 3.', '1760752480_4b935db4dd2ac528523b.jpeg', 'baik', '2025-10-18 01:54:40', '2025-10-18 01:54:40'),
(232, 5, 'MJ001/4', 'MEJA LAB KOMPUTER 001', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752529_680dece1387557184eee.jpeg', 'baik', '2025-10-18 01:55:29', '2025-10-18 01:55:29'),
(233, 5, 'MJ002/4', 'MEJA LAB KOMPUTER 002', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752559_15b0a358b28cbfdbcddd.jpeg', 'baik', '2025-10-18 01:55:59', '2025-10-18 01:55:59'),
(234, 5, 'MJ003/4', 'MEJA LAB KOMPUTER 003', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752588_34e53845d4f29c228166.jpeg', 'baik', '2025-10-18 01:56:28', '2025-10-18 01:56:28'),
(235, 5, 'MJ004/4', 'MEJA LAB KOMPUTER 004', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752622_e80a355ae1d8be242b46.jpeg', 'baik', '2025-10-18 01:57:02', '2025-10-18 01:57:02'),
(236, 5, 'MJ005/4', 'MEJA LAB KOMPUTER 005', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752658_7633c12a365f0228c2a7.jpeg', 'baik', '2025-10-18 01:57:38', '2025-10-18 01:57:38'),
(237, 5, 'MJ006/4', 'MEJA LAB KOMPUTER 006', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752680_0848463b0e31efd280aa.jpeg', 'baik', '2025-10-18 01:58:00', '2025-10-18 01:58:00'),
(238, 5, 'MJ007/4', 'MEJA LAB KOMPUTER 007', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752716_7f3264fddd80abba17db.jpeg', 'baik', '2025-10-18 01:58:36', '2025-10-18 01:58:36'),
(239, 5, 'MJ008/4', 'MEJA LAB KOMPUTER 008', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752763_04e038ad018b7a777edd.jpeg', 'baik', '2025-10-18 01:59:23', '2025-10-18 01:59:23'),
(240, 5, 'MJ009/4', 'MEJA LAB KOMPUTER 009', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752789_76859528ea94250e7e4a.jpeg', 'baik', '2025-10-18 01:59:49', '2025-10-18 01:59:49'),
(241, 5, 'MJ010/4', 'MEJA LAB KOMPUTER 010', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752817_f87351ea562e8511111f.jpeg', 'baik', '2025-10-18 02:00:17', '2025-10-18 02:00:17'),
(242, 5, 'MJ011/4', 'MEJA LAB KOMPUTER 011', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752841_ea37c0a2c0619bbdcade.jpeg', 'baik', '2025-10-18 02:00:41', '2025-10-18 02:00:41'),
(243, 5, 'MJ012/4', 'MEJA LAB KOMPUTER 012', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752878_0c3d914581821f7ce672.jpeg', 'baik', '2025-10-18 02:01:18', '2025-10-18 02:01:18'),
(244, 5, 'MJ013/4', 'MEJA LAB KOMPUTER 013', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752920_5d8f3f6949877c3a7659.jpeg', 'baik', '2025-10-18 02:02:00', '2025-10-18 02:02:00'),
(245, 5, 'MJ014/4', 'MEJA LAB KOMPUTER 014', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760752986_828323e7a7b40de613e0.jpeg', 'baik', '2025-10-18 02:03:06', '2025-10-18 02:03:06'),
(246, 5, 'MJ015/4', 'MEJA LAB KOMPUTER 015', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753019_8044515808c453fa4e31.jpeg', 'baik', '2025-10-18 02:03:39', '2025-10-18 02:03:39'),
(247, 5, 'MJ016/4', 'MEJA LAB KOMPUTER 016', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753045_fe65478fe125e52f4c2c.jpeg', 'baik', '2025-10-18 02:04:05', '2025-10-18 02:04:05'),
(248, 5, 'MJ017/4', 'MEJA LAB KOMPUTER 017', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753076_5ff604101d9a70fac103.jpeg', 'baik', '2025-10-18 02:04:36', '2025-10-18 02:04:36'),
(249, 5, 'MJ018/4', 'MEJA LAB KOMPUTER 018', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753104_34784f5fba764cb78d91.jpeg', 'baik', '2025-10-18 02:05:04', '2025-10-18 02:05:04'),
(250, 5, 'MJ019/4', 'MEJA LAB KOMPUTER 019', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753133_8c19c9ab7098409676a0.jpeg', 'baik', '2025-10-18 02:05:33', '2025-10-18 02:05:33'),
(251, 5, 'MJ020/4', 'MEJA LAB KOMPUTER 020', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753160_9aa810890671699f687c.jpeg', 'baik', '2025-10-18 02:06:00', '2025-10-18 02:06:00'),
(252, 5, 'MJ021/4', 'MEJA LAB KOMPUTER 021', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753195_041fcb6575fb78a62d3b.jpeg', 'baik', '2025-10-18 02:06:35', '2025-10-18 02:06:35'),
(253, 5, 'MJ022/4', 'MEJA LAB KOMPUTER 022', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753224_aed17a5110f79e20d7ae.jpeg', 'baik', '2025-10-18 02:07:04', '2025-10-18 02:07:04'),
(254, 5, 'MJ023/4', 'MEJA LAB KOMPUTER 023', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753249_74859e28e4f366921eba.jpeg', 'baik', '2025-10-18 02:07:29', '2025-10-18 02:07:29'),
(255, 5, 'MJ024/4', 'MEJA LAB KOMPUTER 024', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753297_64b60aa2c778c804176f.jpeg', 'baik', '2025-10-18 02:08:17', '2025-10-18 02:08:17'),
(256, 5, 'MJ025/4', 'MEJA LAB KOMPUTER 025', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753332_6e35264c944b7ced6cfd.jpeg', 'baik', '2025-10-18 02:08:52', '2025-10-18 02:08:52'),
(257, 5, 'MJ026/4', 'MEJA LAB KOMPUTER 026', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753377_d14892c18019c24eb20a.jpeg', 'baik', '2025-10-18 02:09:37', '2025-10-18 02:09:37'),
(258, 5, 'MJ027/4', 'MEJA LAB KOMPUTER 027', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753402_6f77f1487f04a76402dc.jpeg', 'baik', '2025-10-18 02:10:02', '2025-10-18 02:10:02'),
(259, 5, 'MJ028/4', 'MEJA LAB KOMPUTER 028', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753433_e46d96f1ce7f29f38477.jpeg', 'baik', '2025-10-18 02:10:33', '2025-10-18 02:10:33'),
(260, 5, 'MJ029/4', 'MEJA LAB KOMPUTER 029', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753458_ed298e0f6f4bdb937a43.jpeg', 'baik', '2025-10-18 02:10:58', '2025-10-18 02:10:58'),
(261, 5, 'MJ030/4', 'MEJA LAB KOMPUTER 030', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753485_a75682907ca769f69639.jpeg', 'baik', '2025-10-18 02:11:25', '2025-10-18 02:11:25'),
(262, 5, 'MJ031/4', 'MEJA LAB KOMPUTER 031', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753516_eed96e1760777de422e6.jpeg', 'baik', '2025-10-18 02:11:56', '2025-10-18 02:11:56'),
(263, 5, 'MJ032/4', 'MEJA LAB KOMPUTER 032', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753541_ebb933d679f86c02a38f.jpeg', 'baik', '2025-10-18 02:12:21', '2025-10-18 02:12:21'),
(264, 5, 'MJ033/4', 'MEJA LAB KOMPUTER 033', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753565_2e49f4cae4824e79cf6c.jpeg', 'baik', '2025-10-18 02:12:45', '2025-10-18 02:12:45'),
(265, 5, 'MJ034/4', 'MEJA LAB KOMPUTER 034', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753590_078c3699e001ae7a47be.jpeg', 'baik', '2025-10-18 02:13:10', '2025-10-18 02:13:10'),
(266, 5, 'MJ035/4', 'MEJA LAB KOMPUTER 035', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753620_e22fe8d2be6f341b4571.jpeg', 'baik', '2025-10-18 02:13:40', '2025-10-18 02:13:40');
INSERT INTO `assets` (`id`, `lab_id`, `kode_aset`, `nama_aset`, `spesifikasi`, `foto_dokumen`, `status`, `created_at`, `updated_at`) VALUES
(267, 5, 'MJ036/4', 'MEJA LAB KOMPUTER 036', 'Meja kayu warna coklat, digunakan di Laboratorium Komputer 4.', '1760753646_391625ebb319b88c9934.jpeg', 'baik', '2025-10-18 02:14:06', '2025-10-18 02:14:06'),
(268, 2, 'PC001/2', 'PC Full Set 32 Unit', 'PC Build UP HP', '1767234829_198dabb36afebd312df3.jpg', 'baik', '2025-12-21 12:54:39', '2026-01-01 02:33:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bookings`
--

CREATE TABLE `bookings` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_group_id` varchar(50) DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `judul_kegiatan` varchar(255) NOT NULL,
  `waktu_mulai` datetime NOT NULL,
  `waktu_selesai` datetime NOT NULL,
  `status` enum('pending','approved','rejected','completed','canceled') NOT NULL DEFAULT 'pending',
  `tipe_waktu` enum('jam_pelajaran','manual') NOT NULL DEFAULT 'manual',
  `id_jam_pelajaran` int(10) UNSIGNED DEFAULT NULL,
  `tipe_kegiatan` enum('kbm','khusus') NOT NULL DEFAULT 'kbm',
  `catatan_admin` text DEFAULT NULL,
  `surat_peminjaman` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data untuk tabel `bookings`
--

INSERT INTO `bookings` (`id`, `event_group_id`, `user_id`, `judul_kegiatan`, `waktu_mulai`, `waktu_selesai`, `status`, `tipe_waktu`, `id_jam_pelajaran`, `tipe_kegiatan`, `catatan_admin`, `surat_peminjaman`, `created_at`, `updated_at`) VALUES
(196, 'evt_68f113c23c9304.28813975', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-10-29 12:00:00', '2025-10-29 17:00:00', 'rejected', 'manual', NULL, 'khusus', 'Perbaiki Tanggalnya', '1760629698_1050324c5b3261d805de.pdf', '2025-10-16 15:48:18', '2025-10-16 23:02:32'),
(197, 'evt_68f113c23c9304.28813975', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-10-30 12:00:00', '2025-10-30 17:00:00', 'rejected', 'manual', NULL, 'khusus', 'Perbaiki Tanggalnya', '1760629698_1050324c5b3261d805de.pdf', '2025-10-16 15:48:18', '2025-10-16 23:02:32'),
(200, 'evt_68f113c23c9304.28813975', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-02 12:00:00', '2025-11-02 17:00:00', 'rejected', 'manual', NULL, 'khusus', 'Perbaiki Tanggalnya', '1760629698_1050324c5b3261d805de.pdf', '2025-10-16 15:48:18', '2025-10-16 23:02:32'),
(201, 'evt_68f113c23c9304.28813975', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-03 12:00:00', '2025-11-03 17:00:00', 'rejected', 'manual', NULL, 'khusus', 'Perbaiki Tanggalnya', '1760629698_1050324c5b3261d805de.pdf', '2025-10-16 15:48:18', '2025-10-16 23:02:32'),
(202, 'evt_68f113c23c9304.28813975', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-04 12:00:00', '2025-11-04 17:00:00', 'rejected', 'manual', NULL, 'khusus', 'Perbaiki Tanggalnya', '1760629698_1050324c5b3261d805de.pdf', '2025-10-16 15:48:18', '2025-10-16 23:02:32'),
(205, 'evt_68f17a2d46acb7.76178261', 37, 'STS Semester Ganjil, Bu Rifa (Agenda Khusus) (maaf tidak ada suratnya karna sebelumnya sudah upload)', '2025-10-13 07:30:00', '2025-10-13 14:05:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-16 23:05:17', '2025-10-16 23:05:17'),
(206, 'evt_68f17a2d46acb7.76178261', 37, 'STS Semester Ganjil, Bu Rifa (Agenda Khusus) (maaf tidak ada suratnya karna sebelumnya sudah upload)', '2025-10-14 07:30:00', '2025-10-14 14:05:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-16 23:05:17', '2025-10-16 23:05:17'),
(207, 'evt_68f17a2d46acb7.76178261', 37, 'STS Semester Ganjil, Bu Rifa (Agenda Khusus) (maaf tidak ada suratnya karna sebelumnya sudah upload)', '2025-10-15 07:30:00', '2025-10-15 14:05:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-16 23:05:17', '2025-10-16 23:05:17'),
(210, 'evt_68f17a2d46acb7.76178261', 37, 'STS Semester Ganjil, Bu Rifa (Agenda Khusus) (maaf tidak ada suratnya karna sebelumnya sudah upload)', '2025-10-18 07:30:00', '2025-10-18 14:05:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-16 23:05:17', '2025-10-16 23:05:17'),
(211, 'evt_68f17aa4dcf868.98515528', 33, 'KBM KKA, Dedy Aprilian, S.Kom.', '2025-10-17 10:25:00', '2025-10-17 11:45:00', 'approved', 'jam_pelajaran', 3, 'kbm', NULL, NULL, '2025-10-16 23:07:16', '2025-10-16 23:07:16'),
(213, 'evt_68f1a483bc68d0.78608983', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-10-29 07:00:00', '2025-10-29 17:00:00', 'rejected', 'manual', NULL, 'khusus', 'Perbaiki Alokasi Waktu', '1760666755_c5849fb1ceb6f2a0ac02.pdf', '2025-10-17 02:05:55', '2025-10-17 02:10:06'),
(214, 'evt_68f1a483bc68d0.78608983', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-10-30 12:00:00', '2025-10-30 17:00:00', 'rejected', 'manual', NULL, 'khusus', 'Perbaiki Alokasi Waktu', '1760666755_c5849fb1ceb6f2a0ac02.pdf', '2025-10-17 02:05:55', '2025-10-17 02:10:06'),
(217, 'evt_68f1a483bc68d0.78608983', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-02 12:00:00', '2025-11-02 17:00:00', 'rejected', 'manual', NULL, 'khusus', 'Perbaiki Alokasi Waktu', '1760666755_c5849fb1ceb6f2a0ac02.pdf', '2025-10-17 02:05:55', '2025-10-17 02:10:06'),
(218, 'evt_68f1a483bc68d0.78608983', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-03 12:00:00', '2025-11-03 17:00:00', 'rejected', 'manual', NULL, 'khusus', 'Perbaiki Alokasi Waktu', '1760666755_c5849fb1ceb6f2a0ac02.pdf', '2025-10-17 02:05:55', '2025-10-17 02:10:06'),
(219, 'evt_68f1a483bc68d0.78608983', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-04 12:00:00', '2025-11-04 17:00:00', 'rejected', 'manual', NULL, 'khusus', 'Perbaiki Alokasi Waktu', '1760666755_c5849fb1ceb6f2a0ac02.pdf', '2025-10-17 02:05:55', '2025-10-17 02:10:06'),
(223, 'evt_68f1ac966041a6.56975654', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-10-29 07:00:00', '2025-10-29 17:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1760668822_2cd834e8ce81217a288b.pdf', '2025-10-17 02:40:22', '2025-10-17 02:40:22'),
(224, 'evt_68f1ac966041a6.56975654', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-10-30 07:00:00', '2025-10-30 17:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1760668822_2cd834e8ce81217a288b.pdf', '2025-10-17 02:40:22', '2025-10-17 02:40:22'),
(228, 'evt_68f1ac966041a6.56975654', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-03 07:00:00', '2025-11-03 17:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1760668822_2cd834e8ce81217a288b.pdf', '2025-10-17 02:40:22', '2025-10-17 02:40:22'),
(229, 'evt_68f1ac966041a6.56975654', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-04 07:00:00', '2025-11-04 17:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1760668822_2cd834e8ce81217a288b.pdf', '2025-10-17 02:40:22', '2025-10-17 02:40:22'),
(230, 'evt_68f1ac966041a6.56975654', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-05 07:00:00', '2025-11-05 17:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1760668822_2cd834e8ce81217a288b.pdf', '2025-10-17 02:40:22', '2025-10-17 02:40:22'),
(231, 'evt_68f1ac966041a6.56975654', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-06 07:00:00', '2025-11-06 17:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1760668822_2cd834e8ce81217a288b.pdf', '2025-10-17 02:40:22', '2025-10-17 02:40:22'),
(232, 'evt_68f1b2108ab1b9.28817113', 28, 'Matkul Creative Writing + EEW Miss Nia', '2025-10-17 14:00:00', '2025-10-17 16:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-17 03:03:44', '2025-10-17 03:14:56'),
(233, 'evt_68f1b66ee917b0.89257591', 29, 'Kuliah Mahasiswa Ekonomi Syariah', '2025-10-18 08:00:00', '2025-10-18 16:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-17 03:22:22', '2025-10-17 08:18:20'),
(234, 'evt_68f1b6e180b781.45153961', 29, 'Kuliah Mahasiswa Ekonomi Syariah (Pak Hadi Mubarok)', '2025-10-25 08:00:00', '2025-10-25 16:00:00', 'canceled', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-17 03:24:17', '2025-10-24 02:24:38'),
(235, 'evt_68f1ccea971ee6.33232806', 28, 'TO TKA 2 QUIPPER', '2025-10-23 07:00:00', '2025-10-23 12:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-17 04:58:18', '2025-10-19 11:22:17'),
(236, 'evt_68f1ccea971ee6.33232806', 28, 'TO TKA 2 QUIPPER', '2025-10-24 07:00:00', '2025-10-24 12:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-17 04:58:18', '2025-10-19 11:22:17'),
(237, 'evt_68f27a450bdca7.39896757', 29, 'Kuliah Extensive Listening Mahasiswa Tadris Bahasa Inggris (Aulia Rahmatika NA)', '2025-10-21 13:40:00', '2025-10-21 14:40:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-17 17:17:57', '2025-10-18 10:35:27'),
(238, 'evt_68f58e6ae5cd36.44466110', 28, 'TRY OUT OLIMPIADE ', '2025-10-25 08:35:00', '2025-10-25 09:55:00', 'approved', 'jam_pelajaran', 2, 'kbm', NULL, NULL, '2025-10-20 01:20:42', '2025-10-20 16:34:05'),
(239, 'evt_68f59d81388b57.40343466', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-10-28 12:00:00', '2025-10-28 17:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1760927105_0baf1941a4dfad9ab7a3.pdf', '2025-10-20 02:25:05', '2025-10-20 02:25:05'),
(240, 'evt_68f6c06197aa36.29106535', 37, 'KBM TKA, Pak Wawan', '2025-10-21 09:00:00', '2025-10-21 11:45:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-20 23:06:09', '2025-10-20 23:06:09'),
(241, 'evt_68f6c0cbf35fe3.47338135', 30, 'KBM Informatika, Dedy Aprilian,S.Kom.', '2025-10-21 07:15:00', '2025-10-21 11:45:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-20 23:07:55', '2025-10-20 23:07:55'),
(242, 'evt_68f724ed413710.10379185', 29, 'Pengajaran MK Kalkulus multivariabel', '2025-10-21 12:45:00', '2025-10-21 14:05:00', 'approved', 'jam_pelajaran', 4, 'kbm', NULL, NULL, '2025-10-21 06:15:09', '2025-10-21 13:52:52'),
(243, 'evt_68f72ef2789d91.97348114', 29, 'Pengajaran MK Kalkulus Multivariabel', '2025-10-23 13:40:00', '2025-10-23 14:40:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-21 06:57:54', '2025-10-21 08:06:09'),
(244, 'evt_68f886af033b95.79128890', 28, 'GLADI BERSIH TKA GEL.2', '2025-10-29 06:00:00', '2025-10-29 16:00:00', 'rejected', 'manual', NULL, 'khusus', '', '1761117870_a2ecd085e6ca17442112.docx', '2025-10-22 07:24:31', '2025-10-22 13:14:24'),
(245, 'evt_68f886af033b95.79128890', 28, 'GLADI BERSIH TKA GEL.2', '2025-10-30 06:00:00', '2025-10-30 16:00:00', 'rejected', 'manual', NULL, 'khusus', '', '1761117870_a2ecd085e6ca17442112.docx', '2025-10-22 07:24:31', '2025-10-22 13:14:24'),
(250, 'evt_68f964a9bef4a6.55930116', 37, 'TO TKA QUIPPER, Pak Wawan, S.Pd.', '2025-10-23 07:15:00', '2025-10-23 11:45:00', 'approved', 'manual', NULL, 'khusus', NULL, '1761174697_af41efb56ec59dc2cb5b.pdf', '2025-10-22 23:11:37', '2025-10-22 23:11:37'),
(251, 'evt_68f964a9bef4a6.55930116', 37, 'TO TKA QUIPPER, Pak Wawan, S.Pd.', '2025-10-24 07:15:00', '2025-10-24 11:45:00', 'approved', 'manual', NULL, 'khusus', NULL, '1761174697_af41efb56ec59dc2cb5b.pdf', '2025-10-22 23:11:37', '2025-10-22 23:11:37'),
(252, 'evt_68f965f6c99512.02595927', 33, 'KBM Koding & Kecerdasan Artifisial, Dedy Aprilian, S.Kom.', '2025-10-23 07:15:00', '2025-10-23 08:35:00', 'approved', 'jam_pelajaran', 1, 'kbm', NULL, NULL, '2025-10-22 23:17:10', '2025-10-22 23:17:10'),
(253, 'evt_68f97b13283eb3.24370516', 28, 'ISTIMA\' mapel BAP XI', '2025-10-28 07:15:00', '2025-10-28 08:35:00', 'approved', 'jam_pelajaran', 1, 'kbm', NULL, NULL, '2025-10-23 00:47:15', '2025-10-23 02:12:54'),
(254, 'evt_68f9a5ba612803.22605096', 29, 'Matakuliah Living Quran & Islam Nusantara - Moh. Nurun Alan Nurin PK', '2025-10-24 08:35:00', '2025-10-24 09:55:00', 'approved', 'jam_pelajaran', 2, 'kbm', NULL, NULL, '2025-10-23 03:49:14', '2025-10-23 03:59:48'),
(256, 'evt_68fa3673969428.03384532', 28, 'GLADI BERSIH TKA GEL.2', '2025-10-29 06:00:00', '2025-10-29 16:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1761228403_51d15e1ad5b560291396.pdf', '2025-10-23 14:06:43', '2025-10-24 02:08:59'),
(257, 'evt_68fa3673969428.03384532', 28, 'GLADI BERSIH TKA GEL.2', '2025-10-30 06:00:00', '2025-10-30 16:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1761228403_51d15e1ad5b560291396.pdf', '2025-10-23 14:06:43', '2025-10-24 02:08:59'),
(258, 'evt_68fa36b838db08.25189522', 28, 'PELAKSANAAN TKA GEL.2', '2025-11-05 06:00:00', '2025-11-05 16:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1761228472_5409d9daf0ec0804ce1c.docx', '2025-10-23 14:07:52', '2025-10-24 02:08:57'),
(259, 'evt_68fa36b838db08.25189522', 28, 'PELAKSANAAN TKA GEL.2', '2025-11-06 06:00:00', '2025-11-06 16:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1761228472_5409d9daf0ec0804ce1c.docx', '2025-10-23 14:07:52', '2025-10-24 02:08:57'),
(260, 'evt_68fae72ed00ef4.32325106', 33, 'KBM Koding & Kecerdasan Artifisial, Dedy Aprilian, S.Kom.', '2025-10-24 10:00:00', '2025-10-24 10:45:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-24 02:40:46', '2025-10-24 02:40:46'),
(261, 'evt_68faea536db6e4.31229077', 29, 'ILMU PENDIDIKAN - Rifda Izza', '2025-10-24 12:30:00', '2025-10-24 13:40:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-24 02:54:11', '2025-10-24 02:56:09'),
(262, 'evt_68feafef7cf5f9.62993868', 30, 'KBM IPS, Ustadzah Nindi', '2025-10-27 08:35:00', '2025-10-27 09:55:00', 'approved', 'jam_pelajaran', 2, 'kbm', NULL, NULL, '2025-10-26 23:34:07', '2025-10-26 23:34:07'),
(263, 'evt_68feb02a70f801.12226062', 30, 'KBM Informatika, Dedy Aprilian,S.Kom.', '2025-10-27 07:15:00', '2025-10-27 08:35:00', 'approved', 'jam_pelajaran', 1, 'kbm', NULL, NULL, '2025-10-26 23:35:06', '2025-10-26 23:35:06'),
(264, 'evt_69000c3c89de57.53125563', 30, 'KBM Informatika, Dedy Aprilian, S.Kom.', '2025-10-28 07:15:00', '2025-10-28 11:45:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-28 00:20:12', '2025-10-28 00:20:12'),
(265, 'evt_69003aea163f75.56910160', 33, 'Praktik Hotel Informasi Sistem', '2025-10-29 07:15:00', '2025-10-29 08:35:00', 'rejected', 'jam_pelajaran', 1, 'kbm', '', NULL, '2025-10-28 03:39:22', '2025-10-28 03:42:49'),
(266, 'evt_69003c05e2a275.02703632', 37, 'Gladi Bersih TKA, Pak Wawan SMA', '2025-10-29 07:15:00', '2025-10-29 13:30:00', 'approved', 'manual', NULL, 'khusus', NULL, '1761623045_58825d115ee5a7fd18a8.pdf', '2025-10-28 03:44:05', '2025-10-28 03:44:05'),
(267, 'evt_69003c05e2a275.02703632', 37, 'Gladi Bersih TKA, Pak Wawan SMA', '2025-10-30 07:15:00', '2025-10-30 13:30:00', 'approved', 'manual', NULL, 'khusus', NULL, '1761623045_58825d115ee5a7fd18a8.pdf', '2025-10-28 03:44:05', '2025-10-28 03:44:05'),
(268, 'evt_690331dacce0a0.64548362', 29, 'UTS Ekonomi Syariah (Pak Mubarok)', '2025-11-01 08:00:00', '2025-11-01 12:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-30 09:37:30', '2025-10-30 10:59:39'),
(269, 'evt_6903320c784985.10862111', 29, 'Kuliah Mahasiswa Ekonomi Syariah (Pak Hadi Mubarok)', '2025-11-08 08:00:00', '2025-11-08 16:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-30 09:38:20', '2025-11-03 01:15:12'),
(270, 'evt_690332368ca8f4.26371669', 29, 'Kuliah Mahasiswa Ekonomi Syariah (Pak Hadi Mubarok)', '2025-11-15 08:00:00', '2025-11-15 16:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-30 09:39:02', '2025-11-03 01:15:23'),
(271, 'evt_69033252d5c5a9.11561652', 29, 'Kuliah Mahasiswa Ekonomi Syariah (Pak Hadi Mubarok)', '2025-11-22 08:00:00', '2025-11-22 16:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-30 09:39:30', '2025-11-03 01:15:31'),
(272, 'evt_69033279b42116.79062437', 29, 'Kuliah Mahasiswa Ekonomi Syariah (Pak Hadi Mubarok)', '2025-11-29 08:00:00', '2025-11-29 16:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-30 09:40:09', '2025-11-03 01:15:39'),
(273, 'evt_690332952e1e17.26539425', 29, 'Kuliah Mahasiswa Ekonomi Syariah (Pak Hadi Mubarok)', '2025-12-06 08:00:00', '2025-12-06 16:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-30 09:40:37', '2025-11-03 01:15:50'),
(274, 'evt_690332b28b4496.39645226', 29, 'Kuliah Mahasiswa Ekonomi Syariah (Pak Hadi Mubarok)', '2025-12-13 08:00:00', '2025-12-13 16:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-30 09:41:06', '2025-11-03 01:15:59'),
(275, 'evt_690332d320e0a2.26125458', 29, 'Kuliah Mahasiswa Ekonomi Syariah (Pak Hadi Mubarok)', '2025-12-20 08:00:00', '2025-12-20 16:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-10-30 09:41:39', '2025-11-03 01:16:05'),
(276, 'evt_69041acb14b837.57278900', 33, 'KBM Koding & Kecerdasan Artifisial, Dedy Aprilian, S.Kom.', '2025-10-31 10:25:00', '2025-10-31 11:45:00', 'approved', 'jam_pelajaran', 3, 'kbm', NULL, NULL, '2025-10-31 02:11:23', '2025-10-31 02:11:23'),
(277, 'evt_69041b86b577a3.61101520', 42, 'Sosialisasi Psikologi RSUD Genteng', '2025-11-01 10:00:00', '2025-11-01 12:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1761876870_1e24105bf566b130aab4.pdf', '2025-10-31 02:14:30', '2025-10-31 02:14:30'),
(280, 'evt_6908004b8c1612.66654466', 37, 'Pelaksanaan TKA Dinas, Pak Wawan, S.Pd.', '2025-11-05 07:00:00', '2025-11-05 16:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1762132043_fa0fd5e4338aeb18362e.pdf', '2025-11-03 01:07:23', '2025-11-03 01:07:23'),
(281, 'evt_6908004b8c1612.66654466', 37, 'Pelaksanaan TKA Dinas, Pak Wawan, S.Pd.', '2025-11-06 07:00:00', '2025-11-06 16:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1762132043_fa0fd5e4338aeb18362e.pdf', '2025-11-03 01:07:23', '2025-11-03 01:07:23'),
(282, 'evt_69082ec7726d59.09965259', 29, 'Perkuliahan Media Pembelajaran', '2025-11-03 12:45:00', '2025-11-03 14:05:00', 'approved', 'jam_pelajaran', 4, 'kbm', NULL, NULL, '2025-11-03 04:25:43', '2025-11-03 05:40:01'),
(283, 'evt_69084a3f3462e7.07340218', 29, 'Perkuliahan Evaluasi Pembelajaran', '2025-11-04 12:45:00', '2025-11-04 14:05:00', 'rejected', 'jam_pelajaran', 4, 'kbm', 'pemebalajaran dibatalkan', NULL, '2025-11-03 06:22:55', '2025-11-04 02:08:45'),
(284, 'evt_690866be236f19.19101126', 29, 'Evaluasi Pembelajaran', '2025-11-04 12:45:00', '2025-11-04 14:05:00', 'rejected', 'jam_pelajaran', 4, 'kbm', 'pemebalajaran dibatalkan', NULL, '2025-11-03 08:24:30', '2025-11-04 02:08:52'),
(285, 'evt_6909424778bdd4.62100576', 30, 'KBM Informatika, Dedy Aprilian,S.Kom.', '2025-11-04 07:15:00', '2025-11-04 11:45:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-04 00:01:11', '2025-11-04 00:01:11'),
(286, 'evt_69095fcf67eda9.34194142', 29, 'Review Jurnal ', '2025-11-04 08:35:00', '2025-11-04 09:55:00', 'approved', 'jam_pelajaran', 2, 'kbm', NULL, NULL, '2025-11-04 02:07:11', '2025-11-04 02:08:16'),
(287, 'evt_69096c8a2365d9.11524297', 29, 'kuliah algoritma pemrograman (RIFDA)', '2025-11-04 12:30:00', '2025-11-04 13:05:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-04 03:01:30', '2025-11-04 03:21:55'),
(290, 'evt_69112e89a1aaf0.72539927', 30, 'KBM Informatika, Dedy Aprilian, S.Kom.', '2025-11-10 07:15:00', '2025-11-10 08:35:00', 'approved', 'jam_pelajaran', 1, 'kbm', NULL, NULL, '2025-11-10 00:15:05', '2025-11-10 00:15:05'),
(291, 'evt_69112efa17e0c8.55994950', 30, 'KBM Informatika, Dedy Aprilian, S.Kom.', '2025-11-10 10:25:00', '2025-11-10 11:45:00', 'approved', 'jam_pelajaran', 3, 'kbm', NULL, NULL, '2025-11-10 00:16:58', '2025-11-10 00:16:58'),
(292, 'evt_6911335af20644.68179787', 33, 'Shooting Video Kreatif', '2025-11-10 08:30:00', '2025-11-10 14:30:00', 'rejected', 'manual', NULL, 'kbm', 'revisi', NULL, '2025-11-10 00:35:39', '2025-11-10 00:41:33'),
(293, 'evt_69113550932874.75931992', 33, 'Pembelajaran Produktif DKV - Riski Eko Hidayat', '2025-11-11 08:35:00', '2025-11-11 09:55:00', 'approved', 'jam_pelajaran', 2, 'kbm', NULL, NULL, '2025-11-10 00:44:00', '2025-11-10 00:44:00'),
(294, 'evt_691142a3db20e1.34745904', 20, 'Kegiatan Akreditasi SMP ', '2025-11-11 07:00:00', '2025-11-11 15:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-10 01:40:51', '2025-11-10 07:43:41'),
(295, 'evt_691142a3db20e1.34745904', 20, 'Kegiatan Akreditasi SMP ', '2025-11-12 07:00:00', '2025-11-12 15:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-10 01:40:51', '2025-11-10 07:43:41'),
(296, 'evt_691142a3db20e1.34745904', 20, 'Kegiatan Akreditasi SMP ', '2025-11-13 07:00:00', '2025-11-13 15:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-10 01:40:51', '2025-11-10 07:43:41'),
(297, 'evt_691142a3db20e1.34745904', 20, 'Kegiatan Akreditasi SMP ', '2025-11-14 07:00:00', '2025-11-14 15:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-10 01:40:51', '2025-11-10 07:43:41'),
(299, 'evt_69128a8d842989.08035831', 28, 'Asesmen Bahasa Inggris ', '2025-11-20 07:15:00', '2025-11-20 08:35:00', 'rejected', 'jam_pelajaran', 1, 'kbm', 'Silakan ajukan kembali untuk memberikan informasi mengenai guru penanggung jawab.', NULL, '2025-11-11 00:59:57', '2025-11-11 02:02:49'),
(300, 'evt_6913b6efd4b136.82803543', 37, 'Try Out TKA (Quipper), Pak Indra', '2025-11-12 07:15:00', '2025-11-12 13:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-11 22:21:35', '2025-11-11 22:21:35'),
(305, 'evt_69149f53d57ee5.60964592', 33, 'KBM ULP - Bu Devian', '2025-11-13 07:15:00', '2025-11-13 09:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-12 14:53:07', '2025-11-12 14:53:07'),
(312, 'evt_6915a835dc3e64.96507299', 29, 'Algoritma (Rifda)', '2025-11-18 12:30:00', '2025-11-18 14:30:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-13 09:43:17', '2025-11-13 10:48:50'),
(316, 'evt_6919763b7b2b64.18103818', 28, 'Listening Class - X IPA - Miss Nia ', '2025-11-17 10:25:00', '2025-11-17 11:45:00', 'approved', 'jam_pelajaran', 3, 'kbm', NULL, NULL, '2025-11-16 06:59:07', '2025-11-16 23:00:54'),
(317, 'evt_691a6f7a290384.50339384', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-19 07:00:00', '2025-11-19 12:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763340153_a818333b3781df2ea500.pdf', '2025-11-17 00:42:34', '2025-11-17 00:42:34'),
(318, 'evt_691a6f7a290384.50339384', 33, 'Tes Kemampuan Akademik (TKA) 2025 - PUGUD A. ARUM MARISA, S.Psi', '2025-11-20 07:00:00', '2025-11-20 12:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763340153_a818333b3781df2ea500.pdf', '2025-11-17 00:42:34', '2025-11-17 00:42:34'),
(319, 'evt_691a73f8dd8c98.08351561', 28, 'Asesmen Bahasa Inggris - Miss Nia', '2025-11-20 07:15:00', '2025-11-20 08:35:00', 'approved', 'jam_pelajaran', 1, 'kbm', NULL, NULL, '2025-11-17 01:01:44', '2025-11-17 01:34:13'),
(320, 'evt_691b1d25659b81.73705137', 20, 'Agenda Quipper', '2025-11-18 10:00:00', '2025-11-18 01:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763384612_1ee8084de447ea51da11.docx', '2025-11-17 13:03:33', '2025-11-17 13:04:57'),
(321, 'evt_691bbea4dd6411.83510009', 46, 'Pembuatan LJP', '2025-11-24 07:00:00', '2025-11-24 12:00:00', 'rejected', 'manual', NULL, 'kbm', '', NULL, '2025-11-18 00:32:36', '2025-11-19 07:33:33'),
(323, 'evt_691bbea4dd6411.83510009', 46, 'Pembuatan LJP', '2025-11-26 07:00:00', '2025-11-26 12:00:00', 'rejected', 'manual', NULL, 'kbm', '', NULL, '2025-11-18 00:32:36', '2025-11-19 07:33:33'),
(327, 'evt_691bbf13992963.63658012', 46, 'PAS quipper', '2025-12-08 07:00:00', '2025-12-08 12:00:00', 'rejected', 'manual', NULL, 'khusus', '', '1763426067_e104562b7d9653f90f66.pdf', '2025-11-18 00:34:27', '2025-11-19 07:33:29'),
(328, 'evt_691bbf13992963.63658012', 46, 'PAS quipper', '2025-12-09 07:00:00', '2025-12-09 12:00:00', 'rejected', 'manual', NULL, 'khusus', '', '1763426067_e104562b7d9653f90f66.pdf', '2025-11-18 00:34:27', '2025-11-19 07:33:29'),
(329, 'evt_691bbf13992963.63658012', 46, 'PAS quipper', '2025-12-10 07:00:00', '2025-12-10 12:00:00', 'rejected', 'manual', NULL, 'khusus', '', '1763426067_e104562b7d9653f90f66.pdf', '2025-11-18 00:34:27', '2025-11-19 07:33:29'),
(330, 'evt_691bbf13992963.63658012', 46, 'PAS quipper', '2025-12-11 07:00:00', '2025-12-11 12:00:00', 'rejected', 'manual', NULL, 'khusus', '', '1763426067_e104562b7d9653f90f66.pdf', '2025-11-18 00:34:27', '2025-11-19 07:33:29'),
(331, 'evt_691bbf13992963.63658012', 46, 'PAS quipper', '2025-12-12 07:00:00', '2025-12-12 12:00:00', 'rejected', 'manual', NULL, 'khusus', '', '1763426067_e104562b7d9653f90f66.pdf', '2025-11-18 00:34:27', '2025-11-19 07:33:29'),
(332, 'evt_691bbf13992963.63658012', 46, 'PAS quipper', '2025-12-13 07:00:00', '2025-12-13 12:00:00', 'rejected', 'manual', NULL, 'khusus', '', '1763426067_e104562b7d9653f90f66.pdf', '2025-11-18 00:34:27', '2025-11-19 07:33:29'),
(333, 'evt_691bca362a17a3.52998440', 30, 'KBM Informatika, Dedy Aprilian, S.Kom.', '2025-11-18 07:15:00', '2025-11-18 08:35:00', 'approved', 'jam_pelajaran', 1, 'kbm', NULL, NULL, '2025-11-18 01:21:58', '2025-11-18 01:21:58'),
(334, 'evt_691bf7762cf5e1.91747117', 42, 'Refreshment Training Persiapan SAS Genap', '2025-11-19 10:00:00', '2025-11-19 12:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763440502_ae9bd91af7e101ccec3c.pdf', '2025-11-18 04:35:02', '2025-11-18 04:35:02'),
(335, 'evt_691c505f8a5cd4.18585354', 33, 'Praktik Reservasi Hotel Room - Devian Putri Monikasari S.Tr.Par', '2025-11-19 07:15:00', '2025-11-19 08:35:00', 'approved', 'jam_pelajaran', 1, 'kbm', NULL, NULL, '2025-11-18 10:54:23', '2025-11-18 11:13:15'),
(336, 'evt_691c660de61d28.50009143', 28, 'Pelatihan Quipper', '2025-11-19 08:00:00', '2025-11-19 10:00:00', 'rejected', 'manual', NULL, 'kbm', '', NULL, '2025-11-18 12:26:53', '2025-11-19 23:14:34'),
(337, 'evt_691c7775be8781.07353809', 37, 'KBM INFORMATIKA Kelas XI - Indra Aditya Pratama, S.Sn', '2025-11-19 10:25:00', '2025-11-19 11:45:00', 'approved', 'jam_pelajaran', 3, 'kbm', NULL, NULL, '2025-11-18 13:41:09', '2025-11-18 14:07:31'),
(338, 'evt_691d2ada100f87.29152936', 29, 'KBM MK EvalPembelajaran & StatPendidikan', '2025-11-19 12:30:00', '2025-11-19 14:40:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-19 02:26:34', '2025-11-19 02:27:27'),
(339, 'evt_691d7346404cd1.80653458', 25, 'LJP', '2025-11-24 07:00:00', '2025-11-24 14:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763537734_a656e21b396409a4a94d.pdf', '2025-11-19 07:35:34', '2025-11-19 07:35:34'),
(340, 'evt_691d7346404cd1.80653458', 25, 'LJP', '2025-11-25 07:00:00', '2025-11-25 14:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763537734_a656e21b396409a4a94d.pdf', '2025-11-19 07:35:34', '2025-11-19 07:35:34'),
(341, 'evt_691d7346404cd1.80653458', 25, 'LJP', '2025-11-26 07:00:00', '2025-11-26 14:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763537734_a656e21b396409a4a94d.pdf', '2025-11-19 07:35:34', '2025-11-19 07:35:34'),
(342, 'evt_691d7346404cd1.80653458', 25, 'LJP', '2025-11-27 07:00:00', '2025-11-27 14:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763537734_a656e21b396409a4a94d.pdf', '2025-11-19 07:35:34', '2025-11-19 07:35:34'),
(343, 'evt_691d7346404cd1.80653458', 25, 'LJP', '2025-11-28 07:00:00', '2025-11-28 14:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763537734_a656e21b396409a4a94d.pdf', '2025-11-19 07:35:34', '2025-11-19 07:35:34'),
(344, 'evt_691d73ac143ca8.54052123', 25, 'UJIAN PAS', '2025-12-08 07:00:00', '2025-12-08 14:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763537836_58e2372662681a6743c3.pdf', '2025-11-19 07:37:16', '2025-11-19 07:37:16'),
(345, 'evt_691d73ac143ca8.54052123', 25, 'UJIAN PAS', '2025-12-09 07:00:00', '2025-12-09 14:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763537836_58e2372662681a6743c3.pdf', '2025-11-19 07:37:16', '2025-11-19 07:37:16'),
(346, 'evt_691d73ac143ca8.54052123', 25, 'UJIAN PAS', '2025-12-10 07:00:00', '2025-12-10 14:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763537836_58e2372662681a6743c3.pdf', '2025-11-19 07:37:16', '2025-11-19 07:37:16'),
(347, 'evt_691d73ac143ca8.54052123', 25, 'UJIAN PAS', '2025-12-11 07:00:00', '2025-12-11 14:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763537836_58e2372662681a6743c3.pdf', '2025-11-19 07:37:16', '2025-11-19 07:37:16'),
(348, 'evt_691d73ac143ca8.54052123', 25, 'UJIAN PAS', '2025-12-12 07:00:00', '2025-12-12 14:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763537836_58e2372662681a6743c3.pdf', '2025-11-19 07:37:16', '2025-11-19 07:37:16'),
(349, 'evt_691d73ac143ca8.54052123', 25, 'UJIAN PAS', '2025-12-13 07:00:00', '2025-12-13 14:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763537836_58e2372662681a6743c3.pdf', '2025-11-19 07:37:16', '2025-11-19 07:37:16'),
(350, 'evt_691dca759d4f95.76109376', 37, 'KBM Seni Rupa Digital - P. Indra', '2025-11-20 10:25:00', '2025-11-20 14:05:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-19 13:47:33', '2025-11-19 23:14:55'),
(351, 'evt_691e518e23d398.49006357', 33, 'KBM Koding & Kecerdasan Artifisial, Dedy Aprilian, S.Kom.', '2025-11-20 07:15:00', '2025-11-20 08:35:00', 'approved', 'jam_pelajaran', 1, 'kbm', NULL, NULL, '2025-11-19 23:23:58', '2025-11-19 23:23:58'),
(352, 'evt_691e51a8861b46.91989170', 33, 'KBM Informatika, Dedy Aprilian, S.Kom.', '2025-11-20 12:45:00', '2025-11-20 14:05:00', 'approved', 'jam_pelajaran', 4, 'kbm', NULL, NULL, '2025-11-19 23:24:24', '2025-11-19 23:24:24'),
(353, 'evt_691e69e498a007.67403814', 30, 'KBM Akidah Akhlak, Sri Niatus Sholeha, S.Pd.Gr', '2025-11-20 10:25:00', '2025-11-20 11:45:00', 'approved', 'jam_pelajaran', 3, 'kbm', NULL, NULL, '2025-11-20 01:07:48', '2025-11-20 01:07:48'),
(354, 'evt_691fc3e48ed5a4.81596343', 33, 'Tailor Made Training (TMT) - SLAMET HARIYADI, S.T', '2025-11-24 06:00:00', '2025-11-24 17:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763689444_3a79abe26f96d70bffdc.docx', '2025-11-21 01:44:04', '2025-11-21 02:24:28'),
(355, 'evt_691fc3e48ed5a4.81596343', 33, 'Tailor Made Training (TMT) - SLAMET HARIYADI, S.T', '2025-11-25 06:00:00', '2025-11-25 17:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763689444_3a79abe26f96d70bffdc.docx', '2025-11-21 01:44:04', '2025-11-21 02:24:28'),
(356, 'evt_691fc3e48ed5a4.81596343', 33, 'Tailor Made Training (TMT) - SLAMET HARIYADI, S.T', '2025-11-26 06:00:00', '2025-11-26 17:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763689444_3a79abe26f96d70bffdc.docx', '2025-11-21 01:44:04', '2025-11-21 02:24:28'),
(357, 'evt_691fc3e48ed5a4.81596343', 33, 'Tailor Made Training (TMT) - SLAMET HARIYADI, S.T', '2025-11-27 06:00:00', '2025-11-27 17:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763689444_3a79abe26f96d70bffdc.docx', '2025-11-21 01:44:04', '2025-11-21 02:24:28'),
(358, 'evt_691fc8053d2446.36080851', 29, 'Ilpen (Rifda)', '2025-11-21 12:30:00', '2025-11-21 13:30:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-21 02:01:41', '2025-11-21 05:30:55'),
(359, 'evt_69201da5af54b2.13837694', 28, 'SUMATIF AKHIR SEMESTER 2025/2026', '2025-12-01 07:00:00', '2025-12-01 14:30:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763712421_d3b792d1f44120706f41.docx', '2025-11-21 08:07:01', '2025-11-24 03:10:19'),
(360, 'evt_69201da5af54b2.13837694', 28, 'SUMATIF AKHIR SEMESTER 2025/2026', '2025-12-02 07:00:00', '2025-12-02 14:30:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763712421_d3b792d1f44120706f41.docx', '2025-11-21 08:07:01', '2025-11-24 03:10:19'),
(361, 'evt_69201da5af54b2.13837694', 28, 'SUMATIF AKHIR SEMESTER 2025/2026', '2025-12-03 07:00:00', '2025-12-03 14:30:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763712421_d3b792d1f44120706f41.docx', '2025-11-21 08:07:01', '2025-11-24 03:10:19'),
(362, 'evt_69201da5af54b2.13837694', 28, 'SUMATIF AKHIR SEMESTER 2025/2026', '2025-12-04 07:00:00', '2025-12-04 14:30:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763712421_d3b792d1f44120706f41.docx', '2025-11-21 08:07:01', '2025-11-24 03:10:19'),
(363, 'evt_69201da5af54b2.13837694', 28, 'SUMATIF AKHIR SEMESTER 2025/2026', '2025-12-05 07:00:00', '2025-12-05 14:30:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763712421_d3b792d1f44120706f41.docx', '2025-11-21 08:07:01', '2025-11-24 03:10:19'),
(364, 'evt_69201da5af54b2.13837694', 28, 'SUMATIF AKHIR SEMESTER 2025/2026', '2025-12-06 07:00:00', '2025-12-06 14:30:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763712421_d3b792d1f44120706f41.docx', '2025-11-21 08:07:01', '2025-11-24 03:10:19'),
(365, 'evt_692381d5d5bd09.44234977', 37, 'Kuisioner kepuasan layanan siswa dan guru - P. Indra', '2025-11-24 07:30:00', '2025-11-24 12:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1763934677_9ae2dca53a165c6f7017.docx', '2025-11-23 21:51:17', '2025-11-24 03:08:28'),
(366, 'evt_69253c7d03c379.97516061', 37, 'Sumatif Akhir Semester Ganjil - Bu Rifa', '2025-12-01 07:00:00', '2025-12-01 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764047996_81b80391335ce5674e33.docx', '2025-11-25 05:19:57', '2025-11-25 05:19:57'),
(367, 'evt_69253c7d03c379.97516061', 37, 'Sumatif Akhir Semester Ganjil - Bu Rifa', '2025-12-02 07:00:00', '2025-12-02 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764047996_81b80391335ce5674e33.docx', '2025-11-25 05:19:57', '2025-11-25 05:19:57'),
(368, 'evt_69253c7d03c379.97516061', 37, 'Sumatif Akhir Semester Ganjil - Bu Rifa', '2025-12-03 07:00:00', '2025-12-03 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764047996_81b80391335ce5674e33.docx', '2025-11-25 05:19:57', '2025-11-25 05:19:57'),
(369, 'evt_69253c7d03c379.97516061', 37, 'Sumatif Akhir Semester Ganjil - Bu Rifa', '2025-12-04 07:00:00', '2025-12-04 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764047996_81b80391335ce5674e33.docx', '2025-11-25 05:19:57', '2025-11-25 05:19:57'),
(370, 'evt_69253c7d03c379.97516061', 37, 'Sumatif Akhir Semester Ganjil - Bu Rifa', '2025-12-05 07:00:00', '2025-12-05 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764047996_81b80391335ce5674e33.docx', '2025-11-25 05:19:57', '2025-11-25 05:19:57'),
(371, 'evt_69253c7d03c379.97516061', 37, 'Sumatif Akhir Semester Ganjil - Bu Rifa', '2025-12-06 07:00:00', '2025-12-06 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764047996_81b80391335ce5674e33.docx', '2025-11-25 05:19:57', '2025-11-25 05:19:57'),
(372, 'evt_69253c7d03c379.97516061', 37, 'Sumatif Akhir Semester Ganjil - Bu Rifa', '2025-12-07 07:00:00', '2025-12-07 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764047996_81b80391335ce5674e33.docx', '2025-11-25 05:19:57', '2025-11-25 05:19:57'),
(373, 'evt_69253c7d03c379.97516061', 37, 'Sumatif Akhir Semester Ganjil - Bu Rifa', '2025-12-08 07:00:00', '2025-12-08 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764047996_81b80391335ce5674e33.docx', '2025-11-25 05:19:57', '2025-11-25 05:19:57'),
(374, 'evt_6925e2a9f39853.62398604', 37, 'KBM INFORMATIKA - P. INDRA', '2025-11-26 07:00:00', '2025-11-26 12:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-25 17:08:58', '2025-11-28 06:06:09'),
(378, 'evt_69278019a392a0.32889687', 37, 'Pendampingan SLC - Bu Khoir', '2025-11-27 10:25:00', '2025-11-27 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764196377_f74a3064b73eaad2b4eb.pdf', '2025-11-26 22:32:57', '2025-11-26 22:32:57'),
(380, 'evt_6927813e990da2.50606029', 37, 'Pendampingan SLC - Bu Khoir', '2025-11-28 07:00:00', '2025-11-28 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764196670_26738e38ac7b93016315.pdf', '2025-11-26 22:37:50', '2025-11-26 22:37:50'),
(381, 'evt_6927813e990da2.50606029', 37, 'Pendampingan SLC - Bu Khoir', '2025-11-29 07:00:00', '2025-11-29 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764196670_26738e38ac7b93016315.pdf', '2025-11-26 22:37:50', '2025-11-26 22:37:50'),
(382, 'evt_692781cc011ec5.60191366', 30, 'Pendampingan APR - Pratika Maharani, S.Pd.', '2025-01-27 08:35:00', '2025-01-27 09:55:00', 'approved', 'jam_pelajaran', 2, 'kbm', NULL, NULL, '2025-11-26 22:40:12', '2025-11-26 22:40:12'),
(383, 'evt_6927825926fae6.22017675', 30, 'Pendampingan APR - Pratika Maharani, S.Pd.', '2025-11-27 08:35:00', '2025-11-27 09:55:00', 'approved', 'jam_pelajaran', 2, 'kbm', NULL, NULL, '2025-11-26 22:42:33', '2025-11-26 22:42:33'),
(384, 'evt_6927f5609ecad0.40742337', 33, 'Laporan PKL Kelas XII - Tatagraha Rahmanda', '2025-11-28 10:25:00', '2025-11-28 11:45:00', 'approved', 'jam_pelajaran', 3, 'kbm', NULL, NULL, '2025-11-27 06:53:20', '2025-11-27 06:53:20'),
(385, 'evt_6927f5706cd465.85102394', 33, 'Laporan PKL Kelas XII - Tatagraha Rahmanda', '2025-11-28 12:45:00', '2025-11-28 14:05:00', 'approved', 'jam_pelajaran', 4, 'kbm', NULL, NULL, '2025-11-27 06:53:36', '2025-11-27 06:53:36'),
(386, 'evt_692805900af106.79339278', 33, 'Pendampingan UTBK - Rurroh', '2025-11-27 14:05:00', '2025-11-27 15:25:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-27 08:02:24', '2025-11-28 06:05:38'),
(387, 'evt_692805900af106.79339278', 33, 'Pendampingan UTBK - Rurroh', '2025-11-28 14:05:00', '2025-11-28 15:25:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-27 08:02:24', '2025-11-28 06:05:27'),
(388, 'evt_692909bb789d27.62466734', 28, 'TO UTBK QUIPPER', '2025-11-29 07:15:00', '2025-11-29 10:30:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-11-28 02:32:27', '2025-11-28 06:05:55'),
(390, 'evt_69297bd42d4ff9.11578505', 33, 'Pengerjaan Laporan Praktik Kerja Lapangan - Devian Putri Monikasari, S.Tr.Par', '2025-11-29 07:15:00', '2025-11-29 14:05:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764326356_dde0b661884d38fa794d.pdf', '2025-11-28 10:39:16', '2025-11-28 10:39:16'),
(391, 'evt_692d147ccc12e1.83377238', 29, 'Kuliah Bersama Fellow Asing (Cici Wijayanti)', '2025-12-01 11:20:00', '2025-12-01 13:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764562044_f13b04d9dbe253258e9f.pdf', '2025-12-01 04:07:24', '2025-12-01 04:08:01'),
(392, 'evt_692dc330a35233.20925338', 29, 'Kuliah Extensive Listening Mahasiswa Tadris Bahasa Inggris (Aulia Rahmatika NA)', '2025-12-02 12:30:00', '2025-12-02 15:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-01 16:32:48', '2025-12-02 00:40:52'),
(399, 'evt_692e423db86e68.39135547', 30, 'Sumatif Akhir Semester Ganjil - Ustadzah Tika', '2025-12-01 07:30:00', '2025-12-01 13:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764639293_b31c54081c5e76256a2e.pdf', '2025-12-02 01:34:53', '2025-12-02 01:34:53'),
(400, 'evt_692e423db86e68.39135547', 30, 'Sumatif Akhir Semester Ganjil - Ustadzah Tika', '2025-12-02 07:30:00', '2025-12-02 13:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764639293_b31c54081c5e76256a2e.pdf', '2025-12-02 01:34:53', '2025-12-02 01:34:53'),
(401, 'evt_692e423db86e68.39135547', 30, 'Sumatif Akhir Semester Ganjil - Ustadzah Tika', '2025-12-03 07:30:00', '2025-12-03 13:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764639293_b31c54081c5e76256a2e.pdf', '2025-12-02 01:34:53', '2025-12-02 01:34:53'),
(402, 'evt_692e423db86e68.39135547', 30, 'Sumatif Akhir Semester Ganjil - Ustadzah Tika', '2025-12-04 07:30:00', '2025-12-04 13:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764639293_b31c54081c5e76256a2e.pdf', '2025-12-02 01:34:53', '2025-12-02 01:34:53'),
(403, 'evt_692e423db86e68.39135547', 30, 'Sumatif Akhir Semester Ganjil - Ustadzah Tika', '2025-12-05 07:30:00', '2025-12-05 13:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764639293_b31c54081c5e76256a2e.pdf', '2025-12-02 01:34:53', '2025-12-02 01:34:53'),
(404, 'evt_692e423db86e68.39135547', 30, 'Sumatif Akhir Semester Ganjil - Ustadzah Tika', '2025-12-06 07:30:00', '2025-12-06 13:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764639293_b31c54081c5e76256a2e.pdf', '2025-12-02 01:34:53', '2025-12-02 01:34:53'),
(405, 'evt_692e423db86e68.39135547', 30, 'Sumatif Akhir Semester Ganjil - Ustadzah Tika', '2025-12-07 07:30:00', '2025-12-07 13:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764639293_b31c54081c5e76256a2e.pdf', '2025-12-02 01:34:53', '2025-12-02 01:34:53'),
(406, 'evt_692e423db86e68.39135547', 30, 'Sumatif Akhir Semester Ganjil - Ustadzah Tika', '2025-12-08 07:30:00', '2025-12-08 13:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1764639293_b31c54081c5e76256a2e.pdf', '2025-12-02 01:34:53', '2025-12-02 01:34:53'),
(410, 'evt_692e7ea2c5ccd3.20526406', 47, 'PEMELIHARAAN', '2025-12-12 07:00:00', '2025-12-12 17:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-02 05:52:34', '2025-12-02 05:52:34'),
(411, 'evt_692e7efb5169f2.91192252', 47, 'PEMELIHARAAN', '2025-12-13 07:00:00', '2025-12-13 17:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-02 05:54:03', '2025-12-02 05:54:03'),
(412, 'evt_692e7f73debcf3.29317732', 47, 'PEMELIHARAAN', '2025-12-08 13:00:00', '2025-12-08 17:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-02 05:56:03', '2025-12-02 05:56:03'),
(413, 'evt_692e7fc83201d1.48054134', 47, 'PEMELIHARAAN', '2025-12-08 14:05:00', '2025-12-08 17:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-02 05:57:28', '2025-12-02 05:57:28'),
(414, 'evt_693116c5bf0209.33008712', 29, 'Kalkulus Multivariabel', '2025-12-04 12:45:00', '2025-12-04 14:05:00', 'approved', 'jam_pelajaran', 4, 'kbm', NULL, NULL, '2025-12-04 05:06:13', '2025-12-04 05:06:59'),
(415, 'evt_69325b85dfc9e1.54455157', 29, 'kuliah ilpen', '2025-12-05 13:00:00', '2025-12-05 14:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-05 04:11:49', '2025-12-05 04:12:43'),
(416, 'evt_69358fa8520d80.45224029', 30, 'Try Out Kelas IX - Ustadzah Lia & Ustadzah Tika', '2025-12-09 07:15:00', '2025-12-09 14:05:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-07 14:31:04', '2025-12-07 14:31:04'),
(422, 'evt_69365548b38f68.22572609', 37, 'Pendampingan SLC - Bu Khoir', '2025-12-09 07:15:00', '2025-12-09 14:05:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-08 04:34:16', '2025-12-08 04:34:16'),
(423, 'evt_69365cd23df734.59524585', 30, 'Pendampingan APR & Ujian Praktek KKA - Ustadzah Elok & Ustadz Dedy', '2025-12-10 07:15:00', '2025-12-10 14:05:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-08 05:06:26', '2025-12-08 05:06:26'),
(424, 'evt_69365cd23df734.59524585', 30, 'Pendampingan APR & Ujian Praktek KKA - Ustadzah Elok & Ustadz Dedy', '2025-12-11 07:15:00', '2025-12-11 14:05:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-08 05:06:26', '2025-12-08 05:06:26'),
(425, 'evt_6936bf3990d095.56356186', 29, 'Kuliah algoritma (Rifda)', '2025-12-09 12:30:00', '2025-12-09 13:30:00', 'canceled', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-08 12:06:17', '2025-12-09 00:15:20'),
(426, 'evt_69376a339f1fa5.32105920', 29, 'Kuliah Extensive Listening Mahasiswa Tadris Bahasa Inggris (Aulia Rahmatika NA)', '2025-12-09 13:40:00', '2025-12-09 15:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-09 00:15:47', '2025-12-09 06:30:36'),
(427, 'evt_6938d3637ec3b3.03588848', 29, 'kelas PAI (SP dan EP)', '2025-12-10 12:45:00', '2025-12-10 14:05:00', 'approved', 'jam_pelajaran', 4, 'kbm', NULL, NULL, '2025-12-10 01:56:51', '2025-12-10 02:00:00'),
(428, 'evt_6938d3e31ad049.77682719', 29, 'kuliah strategi PAI', '2025-12-15 12:30:00', '2025-12-15 15:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-10 01:58:59', '2025-12-10 02:00:06'),
(429, 'evt_6939333005ed20.21791064', 29, 'Pelatihan pengisian BKD Dosen UI Cordoba - Dr. Ubaidillah Afief, M.Pd', '2025-12-11 10:00:00', '2025-12-11 13:30:00', 'rejected', 'manual', NULL, 'khusus', 'Dokumen tidak sesuai', '1765356336_84d6fc19063fb43f9f07.pdf', '2025-12-10 08:45:36', '2025-12-10 08:47:50'),
(430, 'evt_693937afda0d22.61625998', 29, 'Pelatihan pengisian BKD Dosen UI Cordoba - Dr. Ubaidillah Afief, M.Pd', '2025-12-11 10:00:00', '2025-12-11 15:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1765357487_b49c4c918b69e4042447.pdf', '2025-12-10 09:04:47', '2025-12-10 10:19:33'),
(431, 'evt_69396e52069e94.28238828', 29, 'Raker DEMA UI Cordoba - Abdul Munib', '2025-12-12 12:00:00', '2025-12-12 16:00:00', 'approved', 'manual', NULL, 'khusus', NULL, '1765371474_8d735eda6df4435b22fa.pdf', '2025-12-10 12:57:54', '2025-12-10 12:58:21'),
(432, 'evt_694071545f4a94.41885236', 29, 'Perkuliahan Kombinatorika', '2025-12-16 15:00:00', '2025-12-16 16:00:00', 'rejected', 'manual', NULL, 'kbm', '', NULL, '2025-12-15 20:36:36', '2025-12-17 10:15:16'),
(433, 'evt_6940b105a12452.39842430', 29, 'Kuliah Extensive Listening Mahasiswa Tadris Bahasa Inggris (Aulia Rahmatika NA)', '2025-12-16 13:30:00', '2025-12-16 14:50:00', 'rejected', 'manual', NULL, 'kbm', '', NULL, '2025-12-16 01:08:21', '2025-12-17 10:15:19'),
(434, 'evt_6940d21f4a0a93.11345480', 29, 'Kuliah algoritma pemrograman ', '2025-12-16 12:30:00', '2025-12-16 13:30:00', 'rejected', 'manual', NULL, 'kbm', '', NULL, '2025-12-16 03:29:35', '2025-12-17 10:15:22'),
(436, 'evt_6943593b397050.83138634', 29, 'Kuliah Strategi dan perencanaan PAI', '2025-12-18 12:00:00', '2025-12-18 15:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-18 01:30:35', '2025-12-18 01:41:27'),
(437, 'evt_6944dd0a3fbfd4.18340498', 29, 'Kuliah Ekonomi Syariah (Miss Cici)', '2025-12-19 13:00:00', '2025-12-19 16:00:00', 'approved', 'manual', NULL, 'kbm', NULL, NULL, '2025-12-19 05:05:14', '2025-12-19 05:05:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking_labs`
--

CREATE TABLE `booking_labs` (
  `booking_id` int(10) UNSIGNED NOT NULL,
  `lab_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data untuk tabel `booking_labs`
--

INSERT INTO `booking_labs` (`booking_id`, `lab_id`) VALUES
(196, 5),
(197, 5),
(200, 5),
(201, 5),
(202, 5),
(205, 1),
(205, 2),
(206, 1),
(206, 2),
(207, 1),
(207, 2),
(210, 1),
(210, 2),
(211, 6),
(213, 5),
(214, 5),
(217, 5),
(218, 5),
(219, 5),
(223, 5),
(224, 5),
(228, 5),
(229, 5),
(230, 5),
(231, 5),
(232, 6),
(233, 6),
(234, 6),
(235, 1),
(235, 2),
(236, 1),
(236, 2),
(237, 6),
(238, 1),
(238, 2),
(239, 5),
(240, 5),
(241, 4),
(242, 1),
(243, 6),
(244, 1),
(244, 2),
(245, 1),
(245, 2),
(250, 5),
(251, 5),
(252, 6),
(253, 6),
(254, 6),
(256, 1),
(256, 2),
(257, 1),
(257, 2),
(258, 1),
(258, 2),
(259, 1),
(259, 2),
(260, 6),
(261, 6),
(262, 4),
(263, 6),
(264, 1),
(265, 6),
(266, 4),
(266, 6),
(267, 4),
(267, 6),
(268, 6),
(269, 6),
(270, 6),
(271, 6),
(272, 6),
(273, 6),
(274, 6),
(275, 6),
(276, 4),
(277, 1),
(277, 2),
(277, 4),
(277, 5),
(280, 6),
(281, 6),
(282, 1),
(283, 1),
(284, 6),
(285, 2),
(286, 6),
(287, 6),
(290, 2),
(291, 2),
(292, 5),
(293, 5),
(294, 1),
(294, 2),
(294, 6),
(295, 1),
(295, 2),
(295, 6),
(296, 1),
(296, 2),
(296, 6),
(297, 1),
(297, 2),
(297, 6),
(299, 6),
(300, 5),
(305, 5),
(312, 6),
(316, 6),
(317, 5),
(318, 5),
(319, 1),
(320, 6),
(321, 1),
(321, 2),
(323, 1),
(323, 2),
(327, 1),
(327, 2),
(328, 1),
(328, 2),
(329, 1),
(329, 2),
(330, 1),
(330, 2),
(331, 1),
(331, 2),
(332, 1),
(332, 2),
(333, 2),
(334, 1),
(335, 2),
(336, 1),
(337, 2),
(338, 6),
(339, 1),
(339, 2),
(340, 1),
(340, 2),
(341, 1),
(341, 2),
(342, 1),
(342, 2),
(343, 1),
(343, 2),
(344, 1),
(344, 2),
(345, 1),
(345, 2),
(346, 1),
(346, 2),
(347, 1),
(347, 2),
(348, 1),
(348, 2),
(349, 1),
(349, 2),
(350, 2),
(351, 6),
(352, 6),
(353, 4),
(354, 6),
(355, 6),
(356, 6),
(357, 6),
(358, 6),
(359, 1),
(359, 2),
(360, 1),
(360, 2),
(361, 1),
(361, 2),
(362, 1),
(362, 2),
(363, 1),
(363, 2),
(364, 1),
(364, 2),
(365, 5),
(366, 5),
(367, 5),
(368, 5),
(369, 5),
(370, 5),
(371, 5),
(372, 5),
(373, 5),
(374, 5),
(378, 4),
(378, 5),
(380, 5),
(381, 5),
(382, 4),
(383, 4),
(384, 6),
(385, 6),
(386, 5),
(387, 5),
(388, 1),
(388, 2),
(390, 4),
(391, 6),
(392, 6),
(399, 4),
(400, 4),
(401, 4),
(402, 4),
(403, 4),
(404, 4),
(405, 4),
(406, 4),
(410, 4),
(410, 5),
(411, 4),
(411, 5),
(412, 4),
(413, 5),
(414, 6),
(415, 6),
(416, 4),
(422, 5),
(423, 4),
(423, 5),
(424, 4),
(424, 5),
(425, 6),
(426, 6),
(427, 6),
(428, 6),
(429, 6),
(430, 6),
(431, 6),
(432, 6),
(433, 6),
(434, 6),
(436, 6),
(437, 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `documents`
--

CREATE TABLE `documents` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` int(11) DEFAULT NULL,
  `file_type` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data untuk tabel `documents`
--

INSERT INTO `documents` (`id`, `title`, `description`, `file_path`, `file_size`, `file_type`, `created_at`, `updated_at`) VALUES
(2, 'Format Surat Peminjaman Agenda Khusus', 'Berikut adalah format dokumen peminjaman laboratorium komputer agenda khusus.', 'Format Surat Peminjaman.docx', 19162, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', '2025-09-14 16:07:29', '2025-09-14 16:07:29'),
(4, 'Manual Book Aplikasi SILABOR V.1', 'buku panduan penggunaan aplikasi silabor', 'Manual Book V.1.pdf', 1164237, 'application/pdf', '2025-09-15 18:21:33', '2025-09-15 18:21:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `frontend_settings`
--

CREATE TABLE `frontend_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data untuk tabel `frontend_settings`
--

INSERT INTO `frontend_settings` (`setting_key`, `setting_value`) VALUES
('home_subtitle', 'Sistem terpusat untuk memudahkan peminjaman dan pengelolaan jadwal penggunaan Laboratorium, mendukung kebutuhan pembelajaran dan aktivitas lain melalui pengajuan akun pengguna.'),
('home_title', 'Sistem Peminjaman Laboratorium MIHA'),
('tata_tertib_content', '<h3>Peraturan laboratorium</h3>\r\n<p>1. Gunakan laboratorium sesuai dengan prosedur operasional standar yang telah di instruksikan</p>\r\n<p>2. Dilarang untuk memasuki ruangan sebelum diijinkan oleh Guru/Instruktur/Asisten/Staff/Kepala laboratorium Komputer</p>\r\n<p>3. Dilarang main game, arogan, merokok, makan atau minum di dalam ruangan laboratorium komputer</p>\r\n<p>4. Apabila terjadi kerusakan peralatan, agar siswa segera melaporkan kepada Guru/Instruktur/Asisten/Staff/Kepala Laboratorium Komputer, adapun jika kerusakan disebabkan oleh kelalaian siswa maka yang bersangkutan diharuskan mengganti kerusakan tersebut</p>\r\n<p>5. Apabila siswa tidak mengikuti ketentuan diatas maka akan dikenakan sanksi baik administrasi maupun akademik.</p>');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galleries`
--

CREATE TABLE `galleries` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `order_no` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data untuk tabel `galleries`
--

INSERT INTO `galleries` (`id`, `title`, `image`, `order_no`, `created_at`, `updated_at`) VALUES
(6, 'ANBK SMP Plus Cordova', '1757706280_050f6b9455008300196a.jpg', 0, '2025-09-12 19:44:40', '2025-09-12 19:44:40'),
(7, 'Lab Bahasa', '1757706293_ea44c9f21609b87e19ab.jpg', 0, '2025-09-12 19:44:53', '2025-09-12 19:44:53'),
(8, 'Kunjungan MI', '1757706313_d73e8a6450328d0dc302.jpg', 0, '2025-09-12 19:45:13', '2025-09-12 19:45:13'),
(9, 'Penilaian Akhir Sekolah', '1757706342_8c456be527fb3fb27a89.jpg', 0, '2025-09-12 19:45:42', '2025-09-12 19:45:42'),
(10, 'KBM MA Mabadi\'ul Ihsan', '1757706380_fce62b24a3be8aa2453c.jpg', 0, '2025-09-12 19:46:20', '2025-09-12 19:46:20'),
(11, 'Penilaian Tengah Semester 2024', '1757940025_9fb26dea47831b323827.jpg', 0, '2025-09-15 12:40:25', '2025-09-15 12:40:25'),
(12, 'Santri dan Akademisi Ikuti Pelatihan Public Speaking dan Content Creator', '1764384705_9935367d43f3f65f868d.jpeg', 0, '2025-11-29 02:51:45', '2025-11-29 02:51:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jam_pelajaran`
--

CREATE TABLE `jam_pelajaran` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_jam` varchar(100) NOT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data untuk tabel `jam_pelajaran`
--

INSERT INTO `jam_pelajaran` (`id`, `nama_jam`, `waktu_mulai`, `waktu_selesai`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'Jam ke 1-2', '07:15:00', '08:35:00', NULL, NULL, '2025-09-12 06:08:43'),
(2, 'Jam ke 3-4', '08:35:00', '09:55:00', NULL, NULL, '2025-09-12 06:09:18'),
(3, 'Jam ke 5-6', '10:25:00', '11:45:00', NULL, NULL, '2025-09-12 06:10:06'),
(4, 'Jam ke 7-8', '12:45:00', '14:05:00', NULL, NULL, '2025-09-12 06:10:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `labs`
--

CREATE TABLE `labs` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_lab` varchar(100) NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `penanggung_jawab` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `color` varchar(7) DEFAULT '#3788d8',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data untuk tabel `labs`
--

INSERT INTO `labs` (`id`, `nama_lab`, `kapasitas`, `penanggung_jawab`, `deskripsi`, `color`, `created_at`, `updated_at`) VALUES
(1, 'Laboratorium Komputer 1', 32, 'M. Ihsan Kurniawan, S.Kom.', 'Gedung Merah', '#085f02', '2025-09-10 14:10:43', '2025-09-12 19:40:45'),
(2, 'Laboratorium Komputer 2', 32, 'Amir Hamzah, S.Pd.', 'Gedung Merah', '#00d3d6', '2025-09-10 14:15:11', '2025-12-02 01:46:42'),
(4, 'Laboratorium Komputer 3', 36, 'Dedy Aprilian, S.Kom.', 'Gedung Putih', '#0fff4b', '2025-09-10 16:15:20', '2025-09-12 19:41:40'),
(5, 'Laboratorium Komputer 4', 36, 'Dedy Aprilian, S.Kom.', 'Lokasi Gedung Putih', '#fea306', '2025-09-12 01:56:22', '2025-12-02 01:46:28'),
(6, 'Laboratorium Bahasa', 32, 'Ubaidillah, S.Kom. dan Tatagraha Rahmanda, S.Pd., M.T.', 'Lokasi Gedung Merah', '#ff4242', '2025-09-12 01:56:46', '2025-09-17 05:26:04'),
(7, 'Laboratorium IPA', 30, 'Prayogie Shanditya, S.Pd.', 'Lab IPA (Ilmu Pengetahuan Alam) adalah fasilitas atau ruangan khusus di sekolah atau lembaga pendidikan lainnya yang dilengkapi dengan alat dan bahan untuk melakukan kegiatan praktikum, percobaan, dan penelitian di bidang sains seperti fisika, kimia, dan biologi.', '#08b3fd', '2025-09-21 23:31:16', '2025-11-08 03:36:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `services`
--

CREATE TABLE `services` (
  `id` int(10) UNSIGNED NOT NULL,
  `icon` varchar(50) NOT NULL COMMENT 'Contoh: fas fa-calendar-alt',
  `title` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `order_no` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `services`
--

INSERT INTO `services` (`id`, `icon`, `title`, `description`, `order_no`, `created_at`, `updated_at`) VALUES
(1, 'fas fa-calendar-alt', 'Peminjaman Lab', 'Ajukan peminjaman laboratorium untuk kegiatan belajar mengajar atau acara khusus dengan mudah.', 1, NULL, '2025-10-19 20:07:41'),
(2, 'fas fa-clock', 'Jadwal Terpusat', 'Lihat jadwal penggunaan semua laboratorium secara real-time untuk menghindari bentrok jadwal.', 2, NULL, '2025-10-19 20:07:59'),
(3, 'fas fa-boxes', 'Manajemen Aset', 'Sistem pencatatan dan monitoring semua aset yang ada di setiap laboratorium secara detail.', 3, NULL, '2025-10-19 20:07:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sliders`
--

CREATE TABLE `sliders` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `order_no` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data untuk tabel `sliders`
--

INSERT INTO `sliders` (`id`, `title`, `subtitle`, `image`, `order_no`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Sistem Manajemen Laboratorium MIHA', 'Sistem terpusat untuk memudahkan peminjaman dan pengelolaan jadwal penggunaan Laboratorium, mendukung kebutuhan pembelajaran dan aktivitas lain melalui pengajuan akun pengguna.', '1760904393_21d489a8a0e9010b94b9.jpg', 0, 'active', '2025-09-11 18:52:45', '2025-10-19 20:07:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `teams`
--

CREATE TABLE `teams` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `photo` varchar(255) NOT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `whatsapp_url` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `order_no` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data untuk tabel `teams`
--

INSERT INTO `teams` (`id`, `name`, `position`, `photo`, `facebook_url`, `whatsapp_url`, `instagram_url`, `linkedin_url`, `order_no`, `created_at`, `updated_at`) VALUES
(1, 'Satria Yudha Pratama, S.Kom.', 'Kepala Laboratorium', '1760904755_42add7c34e55e71253d9.png', 'https://www.facebook.com/', 'https://wa.me/628973266517', 'https://www.instagram.com/', 'https://www.linkedin.com/', 0, '2025-09-10 19:57:51', '2025-10-19 20:12:35'),
(3, 'M. Ihsan Kurniawan, S.Kom.', 'Koordinator Lab 1', '1757706424_01fe06b93ea02d98a962.png', '#', 'https://wa.me/6281235110171', '#', '#', 0, '2025-09-11 02:54:22', '2025-09-14 01:26:25'),
(5, 'Dedy Aprilian, S.Kom.', 'Koordinator Lab 3 dan 4', '1757706438_0383b621fe49f85b8d26.png', '#', 'https://wa.me/6281515126273', '#', '#', 0, '2025-09-11 20:18:24', '2025-11-29 00:13:43'),
(6, 'Amir Hamzah, S.Pd.', 'Koordinator Lab 2', '1757706447_5f61536c344c18f75487.png', '#', 'https://wa.me/6282247325165', '#', '#', 0, '2025-09-11 20:18:53', '2025-11-29 00:13:29'),
(7, 'Tatagraha Rahmanda, S.Pd., M.T.', 'Koordinator Lab Bahasa', '1758086241_55cece0d6781ee6b0f92.png', '#', 'https://wa.me/6285812400911', '#', '#', 0, '2025-09-11 20:19:44', '2025-10-30 04:05:20'),
(8, 'Ubaidillah, S.Kom.', 'Koordinator Lab Bahasa', '1757706464_f81b31ad596b4e3c7219.png', 'https://www.facebook.com/', 'https://wa.me/6285156868243', 'https://www.instagram.com/', 'https://www.linkedin.com/', 0, '2025-09-11 20:20:22', '2025-09-14 01:29:08'),
(9, 'Prayogie Shanditya, S.Pd.', 'Koordinator Lab IPA', '1758537044_cd847f2223fdbb3a7b19.png', '#', 'https://wa.me/6282140344678', '#', '#', 0, '2025-09-22 10:29:01', '2025-09-22 10:36:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nomor_hp` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `photo` varchar(255) DEFAULT NULL,
  `wajib_ganti_password` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_uca1400_ai_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `email`, `nomor_hp`, `password`, `role`, `photo`, `wajib_ganti_password`, `created_at`, `updated_at`) VALUES
(10, 'Satria Yudha Pratama', 'satria_437055@webmail.umm.ac.id', 'satria_437055@webmail.umm.ac.id', '08973266517', '$2y$10$8SZNGv0S1K/M2hysuZiyKO.WUNkIEd8/bPKiGR4Uqf408Bej4z4ju', 'admin', '1760906981_fec5385361597005cd39.jpg', 0, '2025-09-12 20:06:45', '2025-10-19 20:49:41'),
(12, 'Dedy Aprilian, S.Kom.', 'adminlabmts', 'apriliandedy23@gmail.com', '081515126273', '$2y$10$sPTZW5hhapk3NsMDWGygxuRAjiu3OZ0AIDuvFvQxED4WeFWPe6IRu', 'admin', '1757743706_1985732a62993c117235.png', 0, '2025-09-13 05:19:42', '2025-09-13 06:08:26'),
(13, 'Muhamad Ihsan Kurniawan, S.Kom.', 'adminlabma', 'mrihsan2101@gmail.com', '081235110171', '$2y$10$QfelPk7p4v6LWg0lgVjhIODE1adkeD7jQrKDIp7xn/GvSneQSm5gi', 'admin', '1757763426_e32c62fa3b0078f5f7eb.png', 0, '2025-09-13 11:36:35', '2025-09-13 11:37:06'),
(20, 'Amir Hamzah, S.Pd.', 'adminlabsmp', 'adminlabsmp@mail.com', '082247325165', '$2y$10$7IhoAvjcP1ovoRQQv63ROuuQR1y6nqCAjFSr7YhSJ21iviQwkc4sq', 'admin', '1757814499_c3c8d75b9d05411ee5c7.png', 0, '2025-09-14 01:44:42', '2025-09-14 01:48:19'),
(21, 'Tatagraha Rahmanda, S.Pd., M.T.', 'adminlabsmk', 'adminlabsmk@mail.com', '085812400911', '$2y$10$JeOkjLaDBzPR7VXPJbFC...nU1q1cM2UP42DtMxRu9EP7su4vU9eu', 'admin', '1758086299_9e71f59c9db9cfe294af.png', 0, '2025-09-14 01:45:47', '2025-09-17 05:18:19'),
(22, 'Ubaidillah, S.Kom.', 'adminlabuic', 'adminlabuic@mail.com', '085156868243', '$2y$10$9cdg5ALejkFbJNQ4M9Hlne.8T6W7wMRU/BydLWQe3ELKcPVSnSsjO', 'admin', '1757814522_dab84069862efa047ebb.png', 0, '2025-09-14 01:46:50', '2025-09-14 01:48:42'),
(25, 'Guru SMP Plus Cordova', 'sayaguru', 'sayaguru@silabor.my.id', '08973266517', '$2y$10$bDx6o4PMDvJ1PHETvjMgLensex6umZ8x3Sr2KDYC0L.xE.6Rb1Z/e', 'user', '1757834604_a5dca367a996c4631b36.png', 0, '2025-09-14 07:23:02', '2025-09-14 07:23:24'),
(28, 'Guru MA Mabadi\'ul Ihsan', 'guruma', 'guruma@mail.com', '081235110171', '$2y$10$fg32633kfeDN1Ls9d1NHmeFbpKAXlF5ITzpMvBh93rwyoOkTlNduO', 'user', '1760906895_62c119b42d1b8ec9d1ca.png', 0, '2025-09-15 11:31:52', '2025-10-19 20:48:15'),
(29, 'Dosen UIC', 'dosenuic', 'nafissa@uicordoba.ac.id', '081556423557', '$2y$10$OVBk4MNymsNngEALQwfwPeqL7nTCvhIPcUwtAFD0OTC.zFcOTE4KS', 'user', '1757937960_425f7275dc9d1a4b2d24.png', 0, '2025-09-15 12:05:25', '2025-09-15 12:06:00'),
(30, 'Guru MTs Miha', 'gurumts', 'mihamts983@gmail.com', '081515126273', '$2y$10$9Y3uz3vG885HpilfV6DMTeghJHMyisNZRMyz5SVnhuDKVfSVOJfNq', 'user', '1760906903_d5fde868e982c652b135.png', 0, '2025-09-15 19:02:45', '2025-10-19 20:48:23'),
(33, 'Guru SMK Cordova', 'gurusmkcordova', 'cordovasmk@gmail.com', '082337629801', '$2y$10$Zz9viN.bdjCm/2jZxSDTr.VchpC22/B05SkBeHOaCenSuzJahqfoG', 'user', '1760670211_976a021f6080870fbde0.jpg', 0, '2025-09-19 01:10:58', '2025-10-17 03:03:31'),
(36, 'Prayogie Shanditya, S.Pd.', 'adminlabipa', 'adminlabipa@gmail.com', '082140344678', '$2y$10$pPGstEHIEOc2i.SUaj7Qfu4dxoUsvc2IX.MNsGiNuyAUw2bthS4aq', 'admin', '1758537450_3f265099f6cd5134162d.png', 0, '2025-09-22 10:37:19', '2025-09-22 10:37:30'),
(37, 'Guru SMA Plus Cordova', 'gurusma', 'smacordova@gmail.com', '082216727835', '$2y$10$GHXgqnaUF1aN6bCg2k0SUu1aJJp6zbNhnd2jLrvMVXprWxsvd.g1G', 'user', '1758635122_4ebf4ee5dfb337c674e1.png', 0, '2025-09-23 13:44:47', '2025-09-23 13:45:22'),
(42, 'Arista', 'Arista', 'aristaalfianasari@gmail.com', '081654917186', '$2y$10$JAQLmy8N8sthCMJdqTofku.QAd9oo940IF0ui1TgjSETkpm0jHTjy', 'user', '1765017903_94f51ed4e9da74f8ca4c.jpg', 0, '2025-10-02 03:45:41', '2025-12-06 10:45:03'),
(45, 'PRAYOGIE SHANDITYA', 'pakshandi', 'p.shanditya@gmail.com', '082140344678', '$2y$10$JFT8mPGlgzma4au1c4jV1uEaYfDG2aJZXYjfSB.Lu0h0A6TpX.gtS', 'user', '1762571906_8fc9da5e9285923012db.jpg', 0, '2025-11-08 03:17:40', '2025-11-08 03:18:26'),
(46, 'Ning Navisa', 'ningnavisa', 'nnavisa@gmail.com', '081945130202', '$2y$10$G7OPGLmZJjxttIbWRdz7rOwfZRlMP6BK/Bvf6XtdRLGgyIv5f5LHO', 'user', '1765017916_0a926e1856fe9274c995.jpg', 0, '2025-11-18 00:30:27', '2025-12-06 10:45:16'),
(47, 'Admin Pemeliharaan', 'adminpemeliharaan', 'adminpemeliharaan@mail.com', '085812400911', '$2y$10$pR52cpuwNszUuebQUPCFGOL2ZCpZ0T6DowY8HOOtKiYvxTP989X7O', 'user', '1765017933_6304e50a2bde5a02e877.png', 0, '2025-12-02 05:49:42', '2025-12-06 10:45:33');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_articles_users` (`user_id`);

--
-- Indeks untuk tabel `assets`
--
ALTER TABLE `assets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assets_lab_id_foreign` (`lab_id`);

--
-- Indeks untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `idx_event_group` (`event_group_id`);

--
-- Indeks untuk tabel `booking_labs`
--
ALTER TABLE `booking_labs`
  ADD PRIMARY KEY (`booking_id`,`lab_id`),
  ADD KEY `booking_labs_booking_id_foreign` (`booking_id`),
  ADD KEY `booking_labs_lab_id_foreign` (`lab_id`);

--
-- Indeks untuk tabel `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `frontend_settings`
--
ALTER TABLE `frontend_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indeks untuk tabel `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jam_pelajaran`
--
ALTER TABLE `jam_pelajaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `labs`
--
ALTER TABLE `labs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `assets`
--
ALTER TABLE `assets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=269;

--
-- AUTO_INCREMENT untuk tabel `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=438;

--
-- AUTO_INCREMENT untuk tabel `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `jam_pelajaran`
--
ALTER TABLE `jam_pelajaran`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `labs`
--
ALTER TABLE `labs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `services`
--
ALTER TABLE `services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `teams`
--
ALTER TABLE `teams`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `fk_articles_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `assets`
--
ALTER TABLE `assets`
  ADD CONSTRAINT `assets_lab_id_foreign` FOREIGN KEY (`lab_id`) REFERENCES `labs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `booking_labs`
--
ALTER TABLE `booking_labs`
  ADD CONSTRAINT `booking_labs_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `booking_labs_lab_id_foreign` FOREIGN KEY (`lab_id`) REFERENCES `labs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
