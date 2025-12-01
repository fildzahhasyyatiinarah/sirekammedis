-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 10, 2025 at 11:55 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rumahsakit`
--

-- --------------------------------------------------------

--
-- Table structure for table `diagnosis`
--

CREATE TABLE `diagnosis` (
  `id_diagnosis` int(11) NOT NULL,
  `nama_diagnosis` varchar(100) NOT NULL,
  `deskripsi_diagnosis` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diagnosis`
--

INSERT INTO `diagnosis` (`id_diagnosis`, `nama_diagnosis`, `deskripsi_diagnosis`) VALUES
(1, 'Hipertensi', 'Kondisi medis di mana tekanan darah dalam arteri terus meningkat di atas normal (140/90 mmHg)'),
(2, 'Diabetes Mellitus Tipe 2', 'Gangguan metabolik kronis yang ditandai dengan kadar gula darah tinggi akibat resistensi insulin'),
(3, 'Pneumonia', 'Infeksi yang menyebabkan peradangan pada kantung udara di paru-paru yang dapat terisi cairan'),
(4, 'Gastritis', 'Peradangan pada lapisan lambung yang umumnya disebabkan oleh infeksi atau iritasi'),
(5, 'Tuberkulosis Paru', 'Penyakit infeksi yang disebabkan oleh bakteri Mycobacterium tuberculosis yang menyerang paru-paru'),
(6, 'Migren', 'Sakit kepala parah yang berdenyut, sering disertai mual dan sensitivitas terhadap cahaya dan suara'),
(7, 'Osteoarthritis', 'Kondisi degeneratif sendi yang ditandai dengan kerusakan tulang rawan dan perubahan pada tulang di bawahnya'),
(8, 'Asma Bronkial', 'Penyakit paru-paru kronis yang mempengaruhi saluran udara, menyebabkan kesulitan bernapas dan mengi'),
(9, 'Hipotiroidisme', 'Kondisi di mana kelenjar tiroid tidak menghasilkan cukup hormon tiroid untuk kebutuhan tubuh'),
(10, 'Gastroenteritis', 'Peradangan pada saluran pencernaan yang melibatkan lambung dan usus kecil, menyebabkan diare dan muntah'),
(11, 'Dermatitis Atopik', 'Kondisi kulit kronis yang ditandai dengan ruam gatal, kemerahan, dan kulit kering'),
(12, 'Anemia Defisiensi Besi', 'Kondisi di mana darah kekurangan sel darah merah yang sehat karena kekurangan zat besi'),
(13, 'Sinusitis', 'Peradangan pada sinus paranasal yang biasanya disebabkan oleh infeksi virus, bakteri, atau jamur'),
(14, 'Dislipidemia', 'Gangguan kadar lipid dalam darah, termasuk kolesterol dan trigliserida yang abnormal'),
(15, 'Infeksi Saluran Kemih', 'Infeksi yang melibatkan bagian dari sistem kemih seperti kandung kemih, uretra, atau ginjal'),
(16, 'Bronkitis Akut', 'Peradangan pada saluran udara utama ke paru-paru (bronkus) yang biasanya disebabkan oleh infeksi'),
(17, 'Artritis Reumatoid', 'Penyakit autoimun yang menyebabkan peradangan kronis terutama mempengaruhi persendian'),
(18, 'Konjungtivitis', 'Peradangan pada selaput transparan (konjungtiva) yang melapisi kelopak mata dan bagian depan mata'),
(19, 'Vertigo', 'Sensasi berputar atau bergerak saat seseorang sebenarnya diam, sering disertai mual dan ketidakseimbangan'),
(20, 'Gerd (Gastroesophageal Reflux Disease)', 'Kondisi dimana asam lambung naik kembali ke kerongkongan, menyebabkan iritasi pada lapisan kerongkongan'),
(21, 'Hepatitis B', 'Infeksi virus yang menyerang hati dan dapat menyebabkan peradangan akut atau kronis'),
(22, 'Epilepsi', 'Gangguan neurologis yang ditandai dengan aktivitas otak abnormal, menyebabkan kejang atau perilaku tidak biasa'),
(23, 'Glaukoma', 'Kelompok penyakit mata yang merusak saraf optik, sering dikaitkan dengan peningkatan tekanan dalam mata'),
(24, 'Katarak', 'Kondisi di mana lensa mata menjadi keruh, menyebabkan penglihatan kabur atau berkurang'),
(25, 'Alzheimer', 'Penyakit neurodegeneratif progresif yang menyebabkan atrofi otak dan penurunan kognitif'),
(26, 'Parkinson', 'Gangguan sistem saraf pusat yang mempengaruhi gerakan, sering menyebabkan tremor dan kekakuan'),
(27, 'Malaria', 'Penyakit menular yang disebabkan oleh parasit Plasmodium yang ditularkan melalui gigitan nyamuk Anopheles'),
(28, 'Dengue', 'Penyakit virus yang ditularkan oleh nyamuk Aedes aegypti, ditandai dengan demam, sakit kepala, dan nyeri sendi'),
(29, 'Otitis Media', 'Infeksi atau peradangan pada telinga tengah, sering terjadi setelah infeksi saluran pernapasan atas'),
(30, 'Rinitis Alergi', 'Reaksi alergi yang mempengaruhi hidung setelah terpapar alergen seperti debu atau serbuk sari');

-- --------------------------------------------------------

--
-- Table structure for table `tb_anamnesis`
--

CREATE TABLE `tb_anamnesis` (
  `id_anamnesis` int(11) NOT NULL,
  `id_pasien` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `keluhan_utama` text NOT NULL,
  `riwayat_penyakit_sekarang` text NOT NULL,
  `alergi` text NOT NULL,
  `riwayat_penyakit_dahulu` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_anamnesis`
--

INSERT INTO `tb_anamnesis` (`id_anamnesis`, `id_pasien`, `keluhan_utama`, `riwayat_penyakit_sekarang`, `alergi`, `riwayat_penyakit_dahulu`) VALUES
(18, 'P001', 'Qui similique velit ', 'Voluptas ut eiusmod ', 'Totam consequatur i', 'Dolore nobis vitae e');

-- --------------------------------------------------------

--
-- Table structure for table `tb_dokter`
--

CREATE TABLE `tb_dokter` (
  `id_dokter` varchar(50) NOT NULL,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialis` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_dokter`
--

INSERT INTO `tb_dokter` (`id_dokter`, `nama_dokter`, `spesialis`, `alamat`, `no_telp`) VALUES
('D001', 'dr. Andi Wijaya', 'Umum', 'Jl. Menteng No. 35, Jakarta Pusat', '081122334455'),
('D002', 'dr. Ratna Sari, Sp.PD', 'Penyakit Dalam', 'Jl. Sudirman No. 72, Jakarta Selatan', '082233445566'),
('D003', 'dr. Bambang Supriyadi, Sp.A', 'Anak', 'Jl. Tebet No. 19, Jakarta Selatan', '083344556677'),
('D004', 'dr. Lina Mulyani, Sp.OG', 'Kandungan', 'Jl. Gatot Subroto No. 55, Jakarta Selatan', '084455667788'),
('D005', 'dr. Dimas Prasetyo, Sp.B', 'Bedah', 'Jl. Thamrin No. 63, Jakarta Pusat', '085566778899'),
('D006', 'dr. Nina Kumalasari, Sp.M', 'Mata', 'Jl. Imam Bonjol No. 45, Jakarta Pusat', '081122334466'),
('D007', 'dr. Tono Wibowo, Sp.THT', 'THT', 'Jl. Diponegoro No. 17, Jakarta Pusat', '081122334477'),
('D008', 'dr. Siska Maharani, Sp.KJ', 'Jiwa', 'Jl. Veteran No. 23, Jakarta Selatan', '081122334488'),
('D009', 'dr. Irwan Setiawan, Sp.S', 'Saraf', 'Jl. Hayam Wuruk No. 36, Jakarta Barat', '081122334499'),
('D010', 'dr. Rahma Putri, Sp.DV', 'Kulit & Kelamin', 'Jl. Antasari No. 58, Jakarta Selatan', '081122335500'),
('D011', 'dr. Fahmi Idris, Sp.JP', 'Jantung & Pembuluh Darah', 'Jl. Pemuda No. 72, Jakarta Timur', '081122335511'),
('D012', 'dr. Kartika Sari, Sp.P', 'Paru', 'Jl. Rasuna Said No. 40, Jakarta Selatan', '081122335522'),
('D013', 'dr. Hadi Santoso, Sp.U', 'Urologi', 'Jl. Budi Kemuliaan No. 15, Jakarta Pusat', '081122335533'),
('D014', 'dr. Dina Mardiana, Sp.GK', 'Gizi Klinik', 'Jl. Cikini No. 29, Jakarta Pusat', '081122335544'),
('D015', 'dr. Bayu Prabowo, Sp.OT', 'Ortopedi', 'Jl. Prapanca No. 61, Jakarta Selatan', '081122335555');

-- --------------------------------------------------------

--
-- Table structure for table `tb_hak_akses`
--

CREATE TABLE `tb_hak_akses` (
  `id` int(11) NOT NULL,
  `nama_hak_akses` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_hak_akses`
--

INSERT INTO `tb_hak_akses` (`id`, `nama_hak_akses`) VALUES
(1, 'admin'),
(2, 'dokter'),
(3, 'staf_medis'),
(4, 'pasien');

-- --------------------------------------------------------

--
-- Table structure for table `tb_jenis_terapi`
--

CREATE TABLE `tb_jenis_terapi` (
  `id_jenis_terapi` int(11) NOT NULL,
  `jenis_terapi` varchar(100) DEFAULT NULL,
  `deskripsi_terapi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_jenis_terapi`
--

INSERT INTO `tb_jenis_terapi` (`id_jenis_terapi`, `jenis_terapi`, `deskripsi_terapi`) VALUES
(4, 'Terapi Fisik', 'Terapi untuk memulihkan fungsi fisik dan mobilitas tubuh.'),
(5, 'Terapi Okupasi', 'Membantu pasien menjalani aktivitas harian secara mandiri.'),
(6, 'Terapi Bicara', 'Melatih kemampuan komunikasi dan menelan.'),
(7, 'Terapi Kognitif', 'Menstimulasi fungsi otak seperti memori dan fokus.'),
(8, 'Terapi Psikologis', 'Terapi untuk kesehatan mental dan emosional.'),
(9, 'Terapi Musik', 'Menggunakan musik sebagai media penyembuhan.'),
(10, 'Terapi Remedial', 'Pendekatan untuk anak dengan kebutuhan khusus.'),
(11, 'Terapi Elektro', 'Stimulasi listrik untuk mengurangi nyeri dan memperbaiki fungsi otot.'),
(12, 'Terapi Akupunktur', 'Stimulasi titik tubuh menggunakan jarum untuk pengobatan.'),
(13, 'Terapi Pijat Medis', 'Pemijatan khusus untuk rehabilitasi fisik.'),
(14, 'Terapi Air (Hydrotherapy)', 'Latihan fisik di dalam air.'),
(15, 'Terapi Wicara', 'Melatih artikulasi dan penggunaan bahasa lisan.'),
(16, 'Terapi Perilaku', 'Mengubah pola perilaku negatif menjadi positif.'),
(17, 'Terapi Nutrisi', 'Perbaikan kondisi melalui pengaturan pola makan.'),
(18, 'Terapi Cahaya (Light Therapy)', 'Menggunakan cahaya untuk terapi depresi atau gangguan tidur.');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kunjungan`
--

CREATE TABLE `tb_kunjungan` (
  `id` int(11) NOT NULL,
  `id_pasien` varchar(50) NOT NULL,
  `tgl_kunjungan` date NOT NULL,
  `diagnosa` text DEFAULT NULL,
  `tindakan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_kunjungan`
--

INSERT INTO `tb_kunjungan` (`id`, `id_pasien`, `tgl_kunjungan`, `diagnosa`, `tindakan`, `created_at`) VALUES
(17, 'P001', '2025-05-09', 'Demam', 'Tidak tahu', '2025-05-09 12:30:07'),
(18, 'P001', '2025-05-02', 'sad', 'sad', '2025-05-09 13:12:22'),
(19, 'P001', '2025-05-10', 'Sakit', 'Sakit', '2025-05-10 02:51:23');

-- --------------------------------------------------------

--
-- Table structure for table `tb_obat`
--

CREATE TABLE `tb_obat` (
  `id_obat` varchar(50) NOT NULL,
  `nama_obat` varchar(100) NOT NULL,
  `ket_obat` text NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_obat`
--

INSERT INTO `tb_obat` (`id_obat`, `nama_obat`, `ket_obat`, `stok`) VALUES
('OB001', 'Paracetamol 500mg', 'Obat penurun demam dan pereda nyeri, 3x1 tablet', 144),
('OB002', 'Amoxicillin 500mg', 'Antibiotik, 3x1 tablet setelah makan', 56),
('OB003', 'Antasida', 'Obat maag, 3x1 sendok makan', 76),
('OB004', 'Cetirizine 10mg', 'Obat alergi, 1x1 tablet malam hari', 94),
('OB005', 'Vitamin C 500mg', 'Suplemen, 1x1 tablet pagi hari', 99),
('OB006', 'Omeprazole 20mg', 'Obat maag, 1x1 kapsul sebelum makan pagi', 93),
('OB007', 'Metformin 500mg', 'Obat diabetes, 2x1 tablet setelah makan', 96),
('OB008', 'Amlodipine 10mg', 'Obat hipertensi, 1x1 tablet pagi hari', 184),
('OB009', 'Salbutamol Inhaler', 'Obat asma, 2 semprotan saat sesak', 95),
('OB010', 'Simvastatin 20mg', 'Obat kolesterol, 1x1 tablet malam hari', 96),
('OB011', 'Diclofenac Sodium 50mg', 'Obat anti inflamasi, 2x1 tablet setelah makan', 95),
('OB012', 'Loratadine 10mg', 'Obat alergi, 1x1 tablet pagi hari', 0),
('OB013', 'Cefixime 100mg', 'Antibiotik, 2x1 kapsul setelah makan', 0),
('OB014', 'Lansoprazole 30mg', 'Obat asam lambung, 1x1 kapsul sebelum makan pagi', 0),
('OB015', 'Captopril 25mg', 'Obat hipertensi, 3x1 tablet setelah makan', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tb_pasien`
--

CREATE TABLE `tb_pasien` (
  `id_pasien` varchar(50) NOT NULL,
  `nomor_identitas` varchar(100) NOT NULL,
  `nama_pasien` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `alamat` text NOT NULL,
  `no_telp` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_pasien`
--

INSERT INTO `tb_pasien` (`id_pasien`, `nomor_identitas`, `nama_pasien`, `jenis_kelamin`, `alamat`, `no_telp`) VALUES
('P001', '3201234567890001', 'Budi Santoso', 'L', 'Jl. Merdeka No. 15, Jakarta Selatan', '081234567890'),
('P002', '3201234567890002', 'Siti Nurhaliza', 'P', 'Jl. Pahlawan No. 27, Jakarta Timur', '085678901234'),
('P003', '3201234567890003', 'Ahmad Rivaldi', 'L', 'Jl. Mawar No. 8, Jakarta Barat', '087890123456'),
('P004', '3201234567890004', 'Dewi Lestari', 'P', 'Jl. Anggrek No. 42, Jakarta Utara', '089012345678'),
('P005', '3201234567890005', 'Joko Widodo', 'L', 'Jl. Kenanga No. 3, Jakarta Pusat', '082345678901'),
('P006', '3201234567890006', 'Rina Marlina', 'P', 'Jl. Melati No. 7, Depok', '081234567891'),
('P007', '3201234567890007', 'Hendra Gunawan', 'L', 'Jl. Dahlia No. 25, Bekasi', '081234567892'),
('P008', '3201234567890008', 'Yanti Kusuma', 'P', 'Jl. Cempaka No. 13, Tangerang', '081234567893'),
('P009', '3201234567890009', 'Dani Firmansyah', 'L', 'Jl. Teratai No. 9, Bogor', '081234567894'),
('P010', '3201234567890010', 'Lina Wati', 'P', 'Jl. Flamboyan No. 18, Jakarta Timur', '081234567895'),
('P011', '3201234567890011', 'Rudi Hermawan', 'L', 'Jl. Kamboja No. 21, Jakarta Barat', '081234567896'),
('P012', '3201234567890012', 'Nia Rahayu', 'P', 'Jl. Bougenville No. 5, Jakarta Selatan', '081234567897'),
('P013', '3201234567890013', 'Fajar Hidayat', 'L', 'Jl. Tulip No. 11, Jakarta Utara', '081234567898'),
('P014', '3201234567890014', 'Maya Anggraini', 'P', 'Jl. Sakura No. 33, Jakarta Pusat', '081234567899'),
('P015', '3201234567890015', 'Bima Satria', 'L', 'Jl. Seroja No. 27, Depok', '081234567800');

-- --------------------------------------------------------

--
-- Table structure for table `tb_poliklinik`
--

CREATE TABLE `tb_poliklinik` (
  `id_poli` varchar(50) NOT NULL,
  `nama_poli` varchar(100) NOT NULL,
  `lokasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_poliklinik`
--

INSERT INTO `tb_poliklinik` (`id_poli`, `nama_poli`, `lokasi`) VALUES
('POL001', 'Poliklinik Umum', 'Lantai 1, Gedung A'),
('POL002', 'Poliklinik Penyakit Dalam', 'Lantai 2, Gedung A'),
('POL003', 'Poliklinik Anak', 'Lantai 1, Gedung B'),
('POL004', 'Poliklinik Kandungan', 'Lantai 2, Gedung B'),
('POL005', 'Poliklinik Bedah', 'Lantai 3, Gedung A'),
('POL006', 'Poliklinik Mata', 'Lantai 3, Gedung B'),
('POL007', 'Poliklinik THT', 'Lantai 3, Gedung B'),
('POL008', 'Poliklinik Jiwa', 'Lantai 4, Gedung A'),
('POL009', 'Poliklinik Saraf', 'Lantai 4, Gedung A'),
('POL010', 'Poliklinik Kulit & Kelamin', 'Lantai 3, Gedung C'),
('POL011', 'Poliklinik Jantung', 'Lantai 2, Gedung C'),
('POL012', 'Poliklinik Paru', 'Lantai 2, Gedung C'),
('POL013', 'Poliklinik Urologi', 'Lantai 4, Gedung B'),
('POL014', 'Poliklinik Gizi', 'Lantai 1, Gedung C'),
('POL015', 'Poliklinik Ortopedi', 'Lantai 4, Gedung C');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rekammedis`
--

CREATE TABLE `tb_rekammedis` (
  `id_rm` varchar(50) NOT NULL,
  `tgl_periksa` date DEFAULT NULL,
  `id_poli` varchar(50) DEFAULT NULL,
  `id_pasien` varchar(50) DEFAULT NULL,
  `keluhan` text DEFAULT NULL,
  `id_dokter` varchar(50) DEFAULT NULL,
  `id_diagnosis` int(11) DEFAULT NULL,
  `id_terapi` int(11) DEFAULT NULL,
  `id_tindakan` int(11) DEFAULT NULL,
  `jadwal` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_rekammedis`
--

INSERT INTO `tb_rekammedis` (`id_rm`, `tgl_periksa`, `id_poli`, `id_pasien`, `keluhan`, `id_dokter`, `id_diagnosis`, `id_terapi`, `id_tindakan`, `jadwal`) VALUES
('2e14989d-0d1a-4a45-bc65-a73e55785363', '2002-12-12', 'POL002', 'P015', 'In aliquid sunt qui', 'D015', 29, 16, 17, '2023-07-09 11:11:00'),
('435dbe6e-14d2-450a-bce6-5efcc89e2d21', '1992-05-07', 'POL004', 'P003', 'Nostrum mollitia ut', 'D015', 30, 18, 34, '1978-05-20 09:16:00'),
('4a6c918c-9b41-41c5-a3fe-b303d27f85f5', '1979-06-18', 'POL005', 'P015', 'Ratione nulla odio a', 'D011', 12, 17, 31, '2012-02-09 11:55:00');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rm_obat`
--

CREATE TABLE `tb_rm_obat` (
  `id` int(10) NOT NULL,
  `id_rm` varchar(50) NOT NULL,
  `id_obat` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_rm_obat`
--

INSERT INTO `tb_rm_obat` (`id`, `id_rm`, `id_obat`) VALUES
(261, '435dbe6e-14d2-450a-bce6-5efcc89e2d21', 'OB001'),
(262, '2e14989d-0d1a-4a45-bc65-a73e55785363', 'OB006'),
(263, '2e14989d-0d1a-4a45-bc65-a73e55785363', 'OB001'),
(264, '4a6c918c-9b41-41c5-a3fe-b303d27f85f5', 'OB002'),
(265, '4a6c918c-9b41-41c5-a3fe-b303d27f85f5', 'OB004'),
(266, '4a6c918c-9b41-41c5-a3fe-b303d27f85f5', 'OB011'),
(267, '4a6c918c-9b41-41c5-a3fe-b303d27f85f5', 'OB009'),
(268, '4a6c918c-9b41-41c5-a3fe-b303d27f85f5', 'OB010');

-- --------------------------------------------------------

--
-- Table structure for table `tb_terapi`
--

CREATE TABLE `tb_terapi` (
  `id_terapi` int(11) NOT NULL,
  `id_rm` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `jadwal` datetime NOT NULL,
  `catatan` text DEFAULT NULL,
  `id_dokter` varchar(50) NOT NULL,
  `id_jenis_terapi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_tindakan`
--

CREATE TABLE `tb_tindakan` (
  `id_tindakan` int(11) NOT NULL,
  `nama_tindakan` varchar(100) DEFAULT NULL,
  `deskripsi_tindakan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_tindakan`
--

INSERT INTO `tb_tindakan` (`id_tindakan`, `nama_tindakan`, `deskripsi_tindakan`) VALUES
(16, 'Jahit Luka', 'Prosedur menjahit luka untuk menutup luka terbuka.'),
(17, 'Pemeriksaan Fisik', 'Pemeriksaan tubuh secara menyeluruh untuk mendeteksi tanda-tanda penyakit.'),
(18, 'Operasi Caesar', 'Prosedur bedah untuk kelahiran bayi melalui sayatan pada perut ibu.'),
(19, 'Pemeriksaan Rontgen', 'Prosedur pencitraan untuk mendeteksi masalah pada tulang dan organ tubuh lainnya.'),
(20, 'Cuci Darah', 'Prosedur untuk membersihkan darah pada pasien dengan gangguan ginjal.'),
(21, 'Pemasangan Infus', 'Pemasangan jarum infus untuk pemberian cairan atau obat.'),
(22, 'Laparoskopi', 'Prosedur bedah minimal invasif untuk memeriksa atau melakukan tindakan pada organ dalam.'),
(23, 'Pembedahan Appendikitis', 'Operasi untuk mengangkat usus buntu yang meradang.'),
(24, 'Vaksinasi', 'Pemberian vaksin untuk mencegah penyakit tertentu.'),
(25, 'Pengangkatan Kista', 'Prosedur untuk mengangkat kista dari tubuh pasien.'),
(26, 'Konsultasi Dokter Spesialis', 'Konsultasi dengan dokter spesialis untuk diagnosis dan rekomendasi perawatan.'),
(27, 'Tindakan Resusitasi Jantung', 'Prosedur untuk menyelamatkan nyawa pasien yang mengalami henti jantung.'),
(28, 'Pemulihan Pasca Operasi', 'Prosedur untuk pemulihan pasien setelah menjalani operasi.'),
(29, 'Fisioterapi', 'Terapi fisik untuk mengembalikan fungsi tubuh setelah cedera atau operasi.'),
(30, 'Pengobatan Luka Bakar', 'Perawatan untuk menyembuhkan luka bakar pada kulit.'),
(31, 'Pemeriksaan Laboratorium', 'Tes laboratorium untuk mendiagnosis berbagai penyakit melalui sampel darah atau urin.'),
(32, 'CT Scan', 'Prosedur pencitraan tubuh menggunakan teknologi sinar-X untuk memeriksa organ dalam.'),
(33, 'Endoskopi', 'Prosedur untuk melihat bagian dalam tubuh dengan menggunakan alat endoskop.'),
(34, 'Pembedahan Hernia', 'Operasi untuk memperbaiki hernia yang menonjol pada tubuh.'),
(35, 'Tindakan Pemasangan Stent', 'Prosedur medis untuk memasang stent guna membuka pembuluh darah yang tersumbat.');

-- --------------------------------------------------------

--
-- Table structure for table `tb_tindakan_icd`
--

CREATE TABLE `tb_tindakan_icd` (
  `id` int(11) NOT NULL,
  `id_rm` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_tindakan` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama_user` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama_user`, `username`, `password`, `role_id`) VALUES
(18, 'admin', 'admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', 1),
(19, 'Andi', 'andi', 'dbd122ef7b6a09ffecf5db9c9296320f3c94e707', 2),
(20, 'rini', 'rini', '052b942c4f6eb65171ec8b2e7be25811a00aa60c', 3),
(21, 'abi', 'abi', '715a5d4d840064196cfa2f6763ef29067adb4d87', 4),
(22, 'pasien', 'pasien', '2d64647e07ad6d7fdc36818a3f93a0c8a054bd18', 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `diagnosis`
--
ALTER TABLE `diagnosis`
  ADD PRIMARY KEY (`id_diagnosis`);

--
-- Indexes for table `tb_anamnesis`
--
ALTER TABLE `tb_anamnesis`
  ADD PRIMARY KEY (`id_anamnesis`),
  ADD KEY `fk_anamnesis_pasien` (`id_pasien`);

--
-- Indexes for table `tb_dokter`
--
ALTER TABLE `tb_dokter`
  ADD PRIMARY KEY (`id_dokter`),
  ADD KEY `id_dokter` (`id_dokter`);

--
-- Indexes for table `tb_hak_akses`
--
ALTER TABLE `tb_hak_akses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_jenis_terapi`
--
ALTER TABLE `tb_jenis_terapi`
  ADD PRIMARY KEY (`id_jenis_terapi`);

--
-- Indexes for table `tb_kunjungan`
--
ALTER TABLE `tb_kunjungan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kunjungan_ibfk_1` (`id_pasien`);

--
-- Indexes for table `tb_obat`
--
ALTER TABLE `tb_obat`
  ADD PRIMARY KEY (`id_obat`);

--
-- Indexes for table `tb_pasien`
--
ALTER TABLE `tb_pasien`
  ADD PRIMARY KEY (`id_pasien`),
  ADD KEY `id_pasien` (`id_pasien`);

--
-- Indexes for table `tb_poliklinik`
--
ALTER TABLE `tb_poliklinik`
  ADD PRIMARY KEY (`id_poli`),
  ADD KEY `id_poli` (`id_poli`);

--
-- Indexes for table `tb_rekammedis`
--
ALTER TABLE `tb_rekammedis`
  ADD PRIMARY KEY (`id_rm`),
  ADD KEY `tb_rekammedis_ibfk_1` (`id_pasien`),
  ADD KEY `tb_rekammedis_ibfk_2` (`id_dokter`),
  ADD KEY `tb_rekammedis_ibfk_3` (`id_poli`),
  ADD KEY `fk_diagnosis` (`id_diagnosis`),
  ADD KEY `fk_tindakan_rekammedis` (`id_tindakan`),
  ADD KEY `fk_terapi_rekammedis` (`id_terapi`);

--
-- Indexes for table `tb_rm_obat`
--
ALTER TABLE `tb_rm_obat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_rm` (`id_rm`),
  ADD KEY `id_obat` (`id_obat`);

--
-- Indexes for table `tb_terapi`
--
ALTER TABLE `tb_terapi`
  ADD PRIMARY KEY (`id_terapi`),
  ADD KEY `fk_terapi_rm` (`id_rm`),
  ADD KEY `fk_terapi` (`id_jenis_terapi`);

--
-- Indexes for table `tb_tindakan`
--
ALTER TABLE `tb_tindakan`
  ADD PRIMARY KEY (`id_tindakan`);

--
-- Indexes for table `tb_tindakan_icd`
--
ALTER TABLE `tb_tindakan_icd`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_rm` (`id_rm`),
  ADD KEY `fk_tindakan` (`id_tindakan`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_role` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `diagnosis`
--
ALTER TABLE `diagnosis`
  MODIFY `id_diagnosis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `tb_anamnesis`
--
ALTER TABLE `tb_anamnesis`
  MODIFY `id_anamnesis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tb_hak_akses`
--
ALTER TABLE `tb_hak_akses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_jenis_terapi`
--
ALTER TABLE `tb_jenis_terapi`
  MODIFY `id_jenis_terapi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tb_kunjungan`
--
ALTER TABLE `tb_kunjungan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tb_rm_obat`
--
ALTER TABLE `tb_rm_obat`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=269;

--
-- AUTO_INCREMENT for table `tb_terapi`
--
ALTER TABLE `tb_terapi`
  MODIFY `id_terapi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tb_tindakan`
--
ALTER TABLE `tb_tindakan`
  MODIFY `id_tindakan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `tb_tindakan_icd`
--
ALTER TABLE `tb_tindakan_icd`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_anamnesis`
--
ALTER TABLE `tb_anamnesis`
  ADD CONSTRAINT `fk_anamnesis_pasien` FOREIGN KEY (`id_pasien`) REFERENCES `tb_pasien` (`id_pasien`);

--
-- Constraints for table `tb_kunjungan`
--
ALTER TABLE `tb_kunjungan`
  ADD CONSTRAINT `kunjungan_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `tb_pasien` (`id_pasien`);

--
-- Constraints for table `tb_rekammedis`
--
ALTER TABLE `tb_rekammedis`
  ADD CONSTRAINT `fk_diagnosis` FOREIGN KEY (`id_diagnosis`) REFERENCES `diagnosis` (`id_diagnosis`),
  ADD CONSTRAINT `fk_terapi_rekammedis` FOREIGN KEY (`id_terapi`) REFERENCES `tb_jenis_terapi` (`id_jenis_terapi`),
  ADD CONSTRAINT `fk_tindakan_rekammedis` FOREIGN KEY (`id_tindakan`) REFERENCES `tb_tindakan` (`id_tindakan`),
  ADD CONSTRAINT `tb_rekammedis_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `tb_pasien` (`id_pasien`),
  ADD CONSTRAINT `tb_rekammedis_ibfk_2` FOREIGN KEY (`id_dokter`) REFERENCES `tb_dokter` (`id_dokter`),
  ADD CONSTRAINT `tb_rekammedis_ibfk_3` FOREIGN KEY (`id_poli`) REFERENCES `tb_poliklinik` (`id_poli`);

--
-- Constraints for table `tb_rm_obat`
--
ALTER TABLE `tb_rm_obat`
  ADD CONSTRAINT `tb_rm_obat_ibfk_1` FOREIGN KEY (`id_rm`) REFERENCES `tb_rekammedis` (`id_rm`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_rm_obat_ibfk_2` FOREIGN KEY (`id_obat`) REFERENCES `tb_obat` (`id_obat`);

--
-- Constraints for table `tb_terapi`
--
ALTER TABLE `tb_terapi`
  ADD CONSTRAINT `fk_terapi` FOREIGN KEY (`id_jenis_terapi`) REFERENCES `tb_jenis_terapi` (`id_jenis_terapi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_terapi_rm` FOREIGN KEY (`id_rm`) REFERENCES `tb_rekammedis` (`id_rm`);

--
-- Constraints for table `tb_tindakan_icd`
--
ALTER TABLE `tb_tindakan_icd`
  ADD CONSTRAINT `fk_tindakan` FOREIGN KEY (`id_tindakan`) REFERENCES `tb_tindakan` (`id_tindakan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tb_tindakan_icd_ibfk_1` FOREIGN KEY (`id_rm`) REFERENCES `tb_rekammedis` (`id_rm`) ON DELETE CASCADE;

--
-- Constraints for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD CONSTRAINT `fk_role` FOREIGN KEY (`role_id`) REFERENCES `tb_hak_akses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
