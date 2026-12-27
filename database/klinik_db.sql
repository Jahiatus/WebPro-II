-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 27, 2026 at 12:26 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.38

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `klinik_db`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`admin`@`localhost` PROCEDURE `sp_daftar_antrian` (IN `p_pasien` BIGINT UNSIGNED, IN `p_jadwal` BIGINT UNSIGNED, IN `p_ruangan` BIGINT UNSIGNED, IN `p_tanggal` DATE, IN `p_rsps` BIGINT UNSIGNED)   BEGIN
  DECLARE v_kuota, v_terisi, v_nomor INT DEFAULT 0;
  DECLARE v_hari, v_sts VARCHAR(10);
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;

  START TRANSACTION;
  SELECT kuota_psn, hr_prktk, sts_jdwl INTO v_kuota, v_hari, v_sts
    FROM jadwal_praktiks WHERE id_jadwal = p_jadwal FOR UPDATE;

  IF v_sts IS NULL OR v_sts <> 'buka' THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jadwal tidak tersedia';
  END IF;
  IF p_tanggal < CURDATE() OR
     v_hari <> ELT(WEEKDAY(p_tanggal)+1,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tanggal tidak sesuai jadwal';
  END IF;
  IF NOT EXISTS (SELECT 1 FROM ruangans WHERE id_rngn = p_ruangan AND status = 'tersedia') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ruangan tidak tersedia';
  END IF;
  IF EXISTS (SELECT 1 FROM registrasis WHERE id_pasien = p_pasien AND id_jadwal = p_jadwal
             AND tgl_knjgn = p_tanggal AND status <> 'batal') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Pasien sudah terdaftar pada jadwal ini';
  END IF;

  SELECT COALESCE(SUM(status <> 'batal'),0), COALESCE(MAX(no_antrian),0)+1 INTO v_terisi, v_nomor
    FROM registrasis WHERE id_jadwal = p_jadwal AND tgl_knjgn = p_tanggal;
  IF v_terisi >= v_kuota THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Kuota antrian penuh';
  END IF;

  INSERT INTO registrasis (id_pasien,id_rsps,id_jadwal,id_rngn,tgl_knjgn,no_antrian)
  VALUES (p_pasien,p_rsps,p_jadwal,p_ruangan,p_tanggal,v_nomor);
  COMMIT;
  SELECT LAST_INSERT_ID() AS id_knjgn, v_nomor AS no_antrian;
END$$

CREATE DEFINER=`admin`@`localhost` PROCEDURE `sp_panggil_antrian` (IN `p_jadwal` BIGINT UNSIGNED)   BEGIN
  DECLARE v_id BIGINT UNSIGNED;
  DECLARE v_kunci BIGINT UNSIGNED;
  DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;

  START TRANSACTION;
  SELECT id_jadwal INTO v_kunci FROM jadwal_praktiks WHERE id_jadwal = p_jadwal FOR UPDATE;
  SET v_id = (SELECT id_knjgn FROM registrasis
               WHERE id_jadwal = p_jadwal AND tgl_knjgn = CURDATE() AND status = 'menunggu'
               ORDER BY no_antrian LIMIT 1 FOR UPDATE);
  UPDATE registrasis SET status = 'dipanggil' WHERE id_knjgn = v_id;
  COMMIT;
  SELECT id_knjgn, no_antrian, status FROM registrasis WHERE id_knjgn = v_id;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id_adm` bigint UNSIGNED NOT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `nm_adm` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usn` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pw` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_tlpn` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id_adm`, `id_user`, `nm_adm`, `usn`, `pw`, `no_tlpn`, `status`, `created_at`) VALUES
(1, 1, 'Admin Klinik', NULL, NULL, NULL, 'aktif', '2026-12-25 14:39:25');

-- --------------------------------------------------------

--
-- Table structure for table `apotekers`
--

CREATE TABLE `apotekers` (
  `id_apt` bigint UNSIGNED NOT NULL,
  `id_adm` bigint UNSIGNED NOT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `nm_apt` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usn` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pw` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_tlpn` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `apotekers`
--

INSERT INTO `apotekers` (`id_apt`, `id_adm`, `id_user`, `nm_apt`, `usn`, `pw`, `no_tlpn`, `status`, `created_at`) VALUES
(1, 1, 4, 'Apt. Budi Santoso', NULL, NULL, NULL, 'aktif', '2026-12-25 14:39:25');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id_log` bigint UNSIGNED NOT NULL,
  `id_user` bigint UNSIGNED DEFAULT NULL,
  `aksi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `detail_aktivitas` text COLLATE utf8mb4_unicode_ci,
  `waktu_aktivitas` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_diagnosis`
--

CREATE TABLE `detail_diagnosis` (
  `id_dtl_dgns` bigint UNSIGNED NOT NULL,
  `id_rkm_mds` bigint UNSIGNED NOT NULL,
  `id_pnykt` bigint UNSIGNED NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_reseps`
--

CREATE TABLE `detail_reseps` (
  `id_dtl` bigint UNSIGNED NOT NULL,
  `id_rsp` bigint UNSIGNED NOT NULL,
  `kd_obt` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dosis` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `atrn_pkai` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `detail_tindakans`
--

CREATE TABLE `detail_tindakans` (
  `id_dtl_tdkn` bigint UNSIGNED NOT NULL,
  `id_knjgn` bigint UNSIGNED NOT NULL,
  `id_tndkn` bigint UNSIGNED NOT NULL,
  `jumlah` int UNSIGNED NOT NULL DEFAULT '1',
  `biaya_satuan` decimal(12,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Triggers `detail_tindakans`
--
DELIMITER $$
CREATE TRIGGER `trg_tindakan_harga` BEFORE INSERT ON `detail_tindakans` FOR EACH ROW BEGIN
  SET NEW.biaya_satuan = (SELECT biaya FROM tindakans WHERE id_tndkn = NEW.id_tndkn);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi_obats`
--

CREATE TABLE `detail_transaksi_obats` (
  `id_dtl_trk_obt` bigint UNSIGNED NOT NULL,
  `id_trk` bigint UNSIGNED NOT NULL,
  `kd_obt` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jmlh_obt` int UNSIGNED NOT NULL,
  `hrga_stuan` decimal(12,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Triggers `detail_transaksi_obats`
--
DELIMITER $$
CREATE TRIGGER `trg_obat_batal` AFTER DELETE ON `detail_transaksi_obats` FOR EACH ROW BEGIN
  UPDATE obats SET stk_obt = stk_obt + OLD.jmlh_obt WHERE kd_obt = OLD.kd_obt;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_obat_keluar` BEFORE INSERT ON `detail_transaksi_obats` FOR EACH ROW BEGIN
  UPDATE obats SET stk_obt = stk_obt - NEW.jmlh_obt
   WHERE kd_obt = NEW.kd_obt AND stk_obt >= NEW.jmlh_obt;
  IF ROW_COUNT() = 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok obat tidak cukup';
  END IF;
  SET NEW.hrga_stuan = (SELECT hrga_stuan FROM obats WHERE kd_obt = NEW.kd_obt);
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_obat_ubah` BEFORE UPDATE ON `detail_transaksi_obats` FOR EACH ROW BEGIN
  IF NEW.jmlh_obt <> OLD.jmlh_obt OR NEW.kd_obt <> OLD.kd_obt THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Hapus baris lalu input ulang';
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `dokters`
--

CREATE TABLE `dokters` (
  `id_dktr` bigint UNSIGNED NOT NULL,
  `id_spsls` bigint UNSIGNED NOT NULL,
  `id_adm` bigint UNSIGNED NOT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `no_str_dktr` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_sip_dktr` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nm_dktr` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip_dktr` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jns_klmn` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `trf_dktr` decimal(12,2) NOT NULL DEFAULT '0.00',
  `sts_prktk` enum('aktif','cuti','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `pw_dktr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dokters`
--

INSERT INTO `dokters` (`id_dktr`, `id_spsls`, `id_adm`, `id_user`, `no_str_dktr`, `no_sip_dktr`, `nm_dktr`, `nip_dktr`, `jns_klmn`, `trf_dktr`, `sts_prktk`, `pw_dktr`) VALUES
(1, 1, 1, 3, 'STR-DEMO-001', 'SIP-DEMO-001', 'dr. Andi Pratama', NULL, 'L', 75000.00, 'aktif', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gejala_penyakits`
--

CREATE TABLE `gejala_penyakits` (
  `id_gjl` bigint UNSIGNED NOT NULL,
  `id_pnykt` bigint UNSIGNED NOT NULL,
  `nm_gjl` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gejala_penyakits`
--

INSERT INTO `gejala_penyakits` (`id_gjl`, `id_pnykt`, `nm_gjl`) VALUES
(1, 1, 'Hidung tersumbat'),
(2, 2, 'Nyeri ulu hati'),
(3, 3, 'Sakit kepala');

-- --------------------------------------------------------

--
-- Table structure for table `golongan_obats`
--

CREATE TABLE `golongan_obats` (
  `kd_glgn` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nm_glgn` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `golongan_obats`
--

INSERT INTO `golongan_obats` (`kd_glgn`, `nm_glgn`) VALUES
('G01', 'Obat Bebas'),
('G02', 'Obat Keras');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_praktiks`
--

CREATE TABLE `jadwal_praktiks` (
  `id_jadwal` bigint UNSIGNED NOT NULL,
  `id_dktr` bigint UNSIGNED NOT NULL,
  `id_shift` bigint UNSIGNED NOT NULL,
  `hr_prktk` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') COLLATE utf8mb4_unicode_ci NOT NULL,
  `kuota_psn` int UNSIGNED NOT NULL DEFAULT '20',
  `sts_jdwl` enum('buka','tutup') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'buka'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal_praktiks`
--

INSERT INTO `jadwal_praktiks` (`id_jadwal`, `id_dktr`, `id_shift`, `hr_prktk`, `kuota_psn`, `sts_jdwl`) VALUES
(1, 1, 1, 'Senin', 20, 'buka'),
(2, 1, 1, 'Selasa', 20, 'buka'),
(3, 1, 1, 'Rabu', 20, 'buka'),
(4, 1, 1, 'Kamis', 20, 'buka'),
(5, 1, 1, 'Jumat', 20, 'buka'),
(6, 1, 1, 'Sabtu', 20, 'buka'),
(7, 1, 1, 'Minggu', 20, 'buka');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_obats`
--

CREATE TABLE `jenis_obats` (
  `kd_jns` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nm_jns` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jenis_obats`
--

INSERT INTO `jenis_obats` (`kd_jns`, `nm_jns`) VALUES
('J01', 'Tablet'),
('J02', 'Kapsul');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_obats`
--

CREATE TABLE `kategori_obats` (
  `kd_ktgr` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nm_ktgr` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_obats`
--

INSERT INTO `kategori_obats` (`kd_ktgr`, `nm_ktgr`) VALUES
('K01', 'Analgesik'),
('K02', 'Antibiotik'),
('K03', 'Antasida');

-- --------------------------------------------------------

--
-- Table structure for table `obats`
--

CREATE TABLE `obats` (
  `kd_obt` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kd_ktgr` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kd_jns` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kd_glgn` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nm_obt` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `generik` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stk_obt` int UNSIGNED NOT NULL DEFAULT '0',
  `hrga_stuan` decimal(12,2) NOT NULL,
  `jmlh_obt` int UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `obats`
--

INSERT INTO `obats` (`kd_obt`, `kd_ktgr`, `kd_jns`, `kd_glgn`, `nm_obt`, `generik`, `stk_obt`, `hrga_stuan`, `jmlh_obt`) VALUES
('OBT001', 'K01', 'J01', 'G01', 'Paracetamol 500 mg', 'Paracetamol', 200, 500.00, 10),
('OBT002', 'K02', 'J02', 'G02', 'Amoxicillin 500 mg', 'Amoxicillin', 100, 1200.00, 10),
('OBT003', 'K03', 'J01', 'G01', 'Antasida DOEN', 'Antasida', 150, 400.00, 10);

-- --------------------------------------------------------

--
-- Table structure for table `pasiens`
--

CREATE TABLE `pasiens` (
  `id_pasien` bigint UNSIGNED NOT NULL,
  `id_user` bigint UNSIGNED DEFAULT NULL,
  `nik_pasien` char(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pasien` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tmpt_lahir` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `jns_klmn` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_tlpn` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nm_kntk_drt` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pasiens`
--

INSERT INTO `pasiens` (`id_pasien`, `id_user`, `nik_pasien`, `nama_pasien`, `tmpt_lahir`, `tgl_lahir`, `jns_klmn`, `alamat`, `no_tlpn`, `nm_kntk_drt`, `created_at`) VALUES
(1, 5, '0000000000000001', 'Dewi Lestari', 'Bekasi', '1998-04-12', 'P', 'Cikarang', '080000000001', 'Rina', '2026-12-25 14:39:25'),
(2, NULL, '0000000000000002', 'Agus Setiawan', 'Bandung', '1990-01-20', 'L', 'Cikarang', '080000000002', 'Wati', '2026-12-25 14:39:25');

-- --------------------------------------------------------

--
-- Table structure for table `pembayarans`
--

CREATE TABLE `pembayarans` (
  `id_pmbyrn` bigint UNSIGNED NOT NULL,
  `id_knjgn` bigint UNSIGNED NOT NULL,
  `id_rsps` bigint UNSIGNED DEFAULT NULL,
  `tgl_pmbyrn` datetime DEFAULT NULL,
  `mtd_pmbyrn` enum('Digital','Cash') COLLATE utf8mb4_unicode_ci NOT NULL,
  `stts_pmbyrn` enum('pending','lunas','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penyakits`
--

CREATE TABLE `penyakits` (
  `id_pnykt` bigint UNSIGNED NOT NULL,
  `id_sistem` bigint UNSIGNED NOT NULL,
  `kd_icd_10` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nm_mds_icd` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nm_pnykt` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penyakits`
--

INSERT INTO `penyakits` (`id_pnykt`, `id_sistem`, `kd_icd_10`, `nm_mds_icd`, `nm_pnykt`) VALUES
(1, 1, 'J00', 'Acute nasopharyngitis [common cold]', 'Pilek'),
(2, 2, 'K30', 'Functional dyspepsia', 'Dispepsia'),
(3, 3, 'I10', 'Essential (primary) hypertension', 'Hipertensi');

-- --------------------------------------------------------

--
-- Table structure for table `registrasis`
--

CREATE TABLE `registrasis` (
  `id_knjgn` bigint UNSIGNED NOT NULL,
  `id_pasien` bigint UNSIGNED NOT NULL,
  `id_rsps` bigint UNSIGNED DEFAULT NULL,
  `id_jadwal` bigint UNSIGNED NOT NULL,
  `id_rngn` bigint UNSIGNED NOT NULL,
  `tgl_knjgn` date NOT NULL,
  `no_antrian` int UNSIGNED NOT NULL,
  `status` enum('menunggu','dipanggil','diperiksa','selesai','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrasis`
--

INSERT INTO `registrasis` (`id_knjgn`, `id_pasien`, `id_rsps`, `id_jadwal`, `id_rngn`, `tgl_knjgn`, `no_antrian`, `status`, `created_at`) VALUES
(1, 1, NULL, 5, 1, '2026-12-25', 1, 'menunggu', '2026-12-25 14:39:25'),
(2, 2, 1, 5, 1, '2026-12-25', 2, 'menunggu', '2026-12-25 14:39:25');

-- --------------------------------------------------------

--
-- Table structure for table `rekam_medis`
--

CREATE TABLE `rekam_medis` (
  `id_rkm_mds` bigint UNSIGNED NOT NULL,
  `id_knjgn` bigint UNSIGNED NOT NULL,
  `tgl_prks` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `keluhan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reseps`
--

CREATE TABLE `reseps` (
  `id_rsp` bigint UNSIGNED NOT NULL,
  `id_knjgn` bigint UNSIGNED NOT NULL,
  `tgl_rsp` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `catatan` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `resepsionis`
--

CREATE TABLE `resepsionis` (
  `id_rsps` bigint UNSIGNED NOT NULL,
  `id_adm` bigint UNSIGNED NOT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `nm_rsps` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usn` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pw` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_tlpn` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resepsionis`
--

INSERT INTO `resepsionis` (`id_rsps`, `id_adm`, `id_user`, `nm_rsps`, `usn`, `pw`, `no_tlpn`, `status`, `created_at`) VALUES
(1, 1, 2, 'Siti Rahma', NULL, NULL, NULL, 'aktif', '2026-12-25 14:39:25');

-- --------------------------------------------------------

--
-- Table structure for table `restock_obats`
--

CREATE TABLE `restock_obats` (
  `id_restock` bigint UNSIGNED NOT NULL,
  `id_apt` bigint UNSIGNED NOT NULL,
  `kd_obt` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_masuk` int UNSIGNED NOT NULL,
  `tanggal_restock` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Triggers `restock_obats`
--
DELIMITER $$
CREATE TRIGGER `trg_restock` AFTER INSERT ON `restock_obats` FOR EACH ROW BEGIN
  UPDATE obats SET stk_obt = stk_obt + NEW.jumlah_masuk WHERE kd_obt = NEW.kd_obt;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_penyakit_pasiens`
--

CREATE TABLE `riwayat_penyakit_pasiens` (
  `id_riwayat` bigint UNSIGNED NOT NULL,
  `id_pasien` bigint UNSIGNED NOT NULL,
  `ktrngn_pnykt` text COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat_penyakit_pasiens`
--

INSERT INTO `riwayat_penyakit_pasiens` (`id_riwayat`, `id_pasien`, `ktrngn_pnykt`) VALUES
(1, 1, 'Alergi penisilin');

-- --------------------------------------------------------

--
-- Table structure for table `ruangans`
--

CREATE TABLE `ruangans` (
  `id_rngn` bigint UNSIGNED NOT NULL,
  `nm_rngn` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('tersedia','tidak_tersedia') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ruangans`
--

INSERT INTO `ruangans` (`id_rngn`, `nm_rngn`, `status`) VALUES
(1, 'Poli Umum 1', 'tersedia'),
(2, 'Poli Umum 2', 'tersedia');

-- --------------------------------------------------------

--
-- Table structure for table `shift_praktiks`
--

CREATE TABLE `shift_praktiks` (
  `id_shift` bigint UNSIGNED NOT NULL,
  `nm_shift` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jm_mulai` time NOT NULL,
  `jm_selesai` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shift_praktiks`
--

INSERT INTO `shift_praktiks` (`id_shift`, `nm_shift`, `jm_mulai`, `jm_selesai`) VALUES
(1, 'Pagi', '08:00:00', '12:00:00'),
(2, 'Sore', '15:00:00', '19:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `sistem_tubuhs`
--

CREATE TABLE `sistem_tubuhs` (
  `id_sistem` bigint UNSIGNED NOT NULL,
  `nm_sistem` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sistem_tubuhs`
--

INSERT INTO `sistem_tubuhs` (`id_sistem`, `nm_sistem`) VALUES
(1, 'Pernapasan'),
(2, 'Pencernaan'),
(3, 'Peredaran Darah');

-- --------------------------------------------------------

--
-- Table structure for table `spesialisasis`
--

CREATE TABLE `spesialisasis` (
  `id_spsls` bigint UNSIGNED NOT NULL,
  `nm_spsls` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `spesialisasis`
--

INSERT INTO `spesialisasis` (`id_spsls`, `nm_spsls`) VALUES
(1, 'Umum'),
(2, 'Penyakit Dalam');

-- --------------------------------------------------------

--
-- Table structure for table `tindakans`
--

CREATE TABLE `tindakans` (
  `id_tndkn` bigint UNSIGNED NOT NULL,
  `nm_tdkn` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya` decimal(12,2) NOT NULL,
  `jumlah` int UNSIGNED NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tindakans`
--

INSERT INTO `tindakans` (`id_tndkn`, `nm_tdkn`, `biaya`, `jumlah`) VALUES
(1, 'Cek tekanan darah', 15000.00, 1),
(2, 'Nebulisasi', 50000.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_obats`
--

CREATE TABLE `transaksi_obats` (
  `id_trk` bigint UNSIGNED NOT NULL,
  `id_knjgn` bigint UNSIGNED NOT NULL,
  `id_apt` bigint UNSIGNED NOT NULL,
  `tgl_trk` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('diracik','selesai','diserahkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'diracik'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` bigint UNSIGNED NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','dokter','resepsionis','apoteker','pasien') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `role`, `status`) VALUES
(1, 'admin', '$2y$10$U7osXQL8pwRfij1zZ8Dl2.qoXTyCESs63878nnTEV6OS.PtqtwN1S', 'admin', 'aktif'),
(2, 'resepsionis', '$2y$10$U7osXQL8pwRfij1zZ8Dl2.qoXTyCESs63878nnTEV6OS.PtqtwN1S', 'resepsionis', 'aktif'),
(3, 'dokter', '$2y$10$U7osXQL8pwRfij1zZ8Dl2.qoXTyCESs63878nnTEV6OS.PtqtwN1S', 'dokter', 'aktif'),
(4, 'apoteker', '$2y$10$U7osXQL8pwRfij1zZ8Dl2.qoXTyCESs63878nnTEV6OS.PtqtwN1S', 'apoteker', 'aktif'),
(5, 'pasien', '$2y$10$U7osXQL8pwRfij1zZ8Dl2.qoXTyCESs63878nnTEV6OS.PtqtwN1S', 'pasien', 'aktif');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_antrian_hari_ini`
-- (See below for the actual view)
--
CREATE TABLE `v_antrian_hari_ini` (
`id_dktr` bigint unsigned
,`id_jadwal` bigint unsigned
,`id_knjgn` bigint unsigned
,`nama_pasien` varchar(100)
,`nm_dktr` varchar(100)
,`nm_rngn` varchar(50)
,`nm_shift` varchar(30)
,`no_antrian` int unsigned
,`status` enum('menunggu','dipanggil','diperiksa','selesai','batal')
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_jadwal_dokter`
-- (See below for the actual view)
--
CREATE TABLE `v_jadwal_dokter` (
`hr_prktk` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')
,`id_dktr` bigint unsigned
,`id_jadwal` bigint unsigned
,`jm_mulai` time
,`jm_selesai` time
,`kuota_psn` int unsigned
,`nm_dktr` varchar(100)
,`nm_shift` varchar(30)
,`nm_spsls` varchar(100)
,`sts_jdwl` enum('buka','tutup')
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_stok_obat`
-- (See below for the actual view)
--
CREATE TABLE `v_stok_obat` (
`generik` varchar(100)
,`hrga_stuan` decimal(12,2)
,`kd_obt` varchar(10)
,`nm_glgn` varchar(50)
,`nm_jns` varchar(50)
,`nm_ktgr` varchar(50)
,`nm_obt` varchar(100)
,`stk_obt` int unsigned
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_struk`
-- (See below for the actual view)
--
CREATE TABLE `v_struk` (
`harga` decimal(12,2)
,`id_knjgn` bigint unsigned
,`jenis` varchar(8)
,`qty` bigint
,`subtotal` decimal(22,2)
,`uraian` varchar(100)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id_adm`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `apotekers`
--
ALTER TABLE `apotekers`
  ADD PRIMARY KEY (`id_apt`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD KEY `id_adm` (`id_adm`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `detail_diagnosis`
--
ALTER TABLE `detail_diagnosis`
  ADD PRIMARY KEY (`id_dtl_dgns`),
  ADD KEY `id_rkm_mds` (`id_rkm_mds`),
  ADD KEY `id_pnykt` (`id_pnykt`);

--
-- Indexes for table `detail_reseps`
--
ALTER TABLE `detail_reseps`
  ADD PRIMARY KEY (`id_dtl`),
  ADD KEY `id_rsp` (`id_rsp`),
  ADD KEY `kd_obt` (`kd_obt`);

--
-- Indexes for table `detail_tindakans`
--
ALTER TABLE `detail_tindakans`
  ADD PRIMARY KEY (`id_dtl_tdkn`),
  ADD KEY `id_knjgn` (`id_knjgn`),
  ADD KEY `id_tndkn` (`id_tndkn`);

--
-- Indexes for table `detail_transaksi_obats`
--
ALTER TABLE `detail_transaksi_obats`
  ADD PRIMARY KEY (`id_dtl_trk_obt`),
  ADD KEY `id_trk` (`id_trk`),
  ADD KEY `kd_obt` (`kd_obt`);

--
-- Indexes for table `dokters`
--
ALTER TABLE `dokters`
  ADD PRIMARY KEY (`id_dktr`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD UNIQUE KEY `no_str_dktr` (`no_str_dktr`),
  ADD UNIQUE KEY `no_sip_dktr` (`no_sip_dktr`),
  ADD KEY `id_spsls` (`id_spsls`),
  ADD KEY `id_adm` (`id_adm`);

--
-- Indexes for table `gejala_penyakits`
--
ALTER TABLE `gejala_penyakits`
  ADD PRIMARY KEY (`id_gjl`),
  ADD KEY `id_pnykt` (`id_pnykt`);

--
-- Indexes for table `golongan_obats`
--
ALTER TABLE `golongan_obats`
  ADD PRIMARY KEY (`kd_glgn`);

--
-- Indexes for table `jadwal_praktiks`
--
ALTER TABLE `jadwal_praktiks`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD UNIQUE KEY `id_dktr` (`id_dktr`,`id_shift`,`hr_prktk`),
  ADD KEY `id_shift` (`id_shift`);

--
-- Indexes for table `jenis_obats`
--
ALTER TABLE `jenis_obats`
  ADD PRIMARY KEY (`kd_jns`);

--
-- Indexes for table `kategori_obats`
--
ALTER TABLE `kategori_obats`
  ADD PRIMARY KEY (`kd_ktgr`);

--
-- Indexes for table `obats`
--
ALTER TABLE `obats`
  ADD PRIMARY KEY (`kd_obt`),
  ADD KEY `kd_ktgr` (`kd_ktgr`),
  ADD KEY `kd_jns` (`kd_jns`),
  ADD KEY `kd_glgn` (`kd_glgn`);

--
-- Indexes for table `pasiens`
--
ALTER TABLE `pasiens`
  ADD PRIMARY KEY (`id_pasien`),
  ADD UNIQUE KEY `nik_pasien` (`nik_pasien`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD PRIMARY KEY (`id_pmbyrn`),
  ADD UNIQUE KEY `id_knjgn` (`id_knjgn`),
  ADD KEY `id_rsps` (`id_rsps`);

--
-- Indexes for table `penyakits`
--
ALTER TABLE `penyakits`
  ADD PRIMARY KEY (`id_pnykt`),
  ADD UNIQUE KEY `kd_icd_10` (`kd_icd_10`),
  ADD KEY `id_sistem` (`id_sistem`);

--
-- Indexes for table `registrasis`
--
ALTER TABLE `registrasis`
  ADD PRIMARY KEY (`id_knjgn`),
  ADD UNIQUE KEY `id_jadwal` (`id_jadwal`,`tgl_knjgn`,`no_antrian`),
  ADD KEY `id_pasien` (`id_pasien`),
  ADD KEY `id_rsps` (`id_rsps`),
  ADD KEY `id_rngn` (`id_rngn`);

--
-- Indexes for table `rekam_medis`
--
ALTER TABLE `rekam_medis`
  ADD PRIMARY KEY (`id_rkm_mds`),
  ADD UNIQUE KEY `id_knjgn` (`id_knjgn`);

--
-- Indexes for table `reseps`
--
ALTER TABLE `reseps`
  ADD PRIMARY KEY (`id_rsp`),
  ADD KEY `id_knjgn` (`id_knjgn`);

--
-- Indexes for table `resepsionis`
--
ALTER TABLE `resepsionis`
  ADD PRIMARY KEY (`id_rsps`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD KEY `id_adm` (`id_adm`);

--
-- Indexes for table `restock_obats`
--
ALTER TABLE `restock_obats`
  ADD PRIMARY KEY (`id_restock`),
  ADD KEY `id_apt` (`id_apt`),
  ADD KEY `kd_obt` (`kd_obt`);

--
-- Indexes for table `riwayat_penyakit_pasiens`
--
ALTER TABLE `riwayat_penyakit_pasiens`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_pasien` (`id_pasien`);

--
-- Indexes for table `ruangans`
--
ALTER TABLE `ruangans`
  ADD PRIMARY KEY (`id_rngn`);

--
-- Indexes for table `shift_praktiks`
--
ALTER TABLE `shift_praktiks`
  ADD PRIMARY KEY (`id_shift`);

--
-- Indexes for table `sistem_tubuhs`
--
ALTER TABLE `sistem_tubuhs`
  ADD PRIMARY KEY (`id_sistem`);

--
-- Indexes for table `spesialisasis`
--
ALTER TABLE `spesialisasis`
  ADD PRIMARY KEY (`id_spsls`);

--
-- Indexes for table `tindakans`
--
ALTER TABLE `tindakans`
  ADD PRIMARY KEY (`id_tndkn`);

--
-- Indexes for table `transaksi_obats`
--
ALTER TABLE `transaksi_obats`
  ADD PRIMARY KEY (`id_trk`),
  ADD KEY `id_knjgn` (`id_knjgn`),
  ADD KEY `id_apt` (`id_apt`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id_adm` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `apotekers`
--
ALTER TABLE `apotekers`
  MODIFY `id_apt` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id_log` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_diagnosis`
--
ALTER TABLE `detail_diagnosis`
  MODIFY `id_dtl_dgns` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_reseps`
--
ALTER TABLE `detail_reseps`
  MODIFY `id_dtl` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_tindakans`
--
ALTER TABLE `detail_tindakans`
  MODIFY `id_dtl_tdkn` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `detail_transaksi_obats`
--
ALTER TABLE `detail_transaksi_obats`
  MODIFY `id_dtl_trk_obt` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dokters`
--
ALTER TABLE `dokters`
  MODIFY `id_dktr` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gejala_penyakits`
--
ALTER TABLE `gejala_penyakits`
  MODIFY `id_gjl` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jadwal_praktiks`
--
ALTER TABLE `jadwal_praktiks`
  MODIFY `id_jadwal` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pasiens`
--
ALTER TABLE `pasiens`
  MODIFY `id_pasien` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pembayarans`
--
ALTER TABLE `pembayarans`
  MODIFY `id_pmbyrn` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `penyakits`
--
ALTER TABLE `penyakits`
  MODIFY `id_pnykt` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `registrasis`
--
ALTER TABLE `registrasis`
  MODIFY `id_knjgn` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rekam_medis`
--
ALTER TABLE `rekam_medis`
  MODIFY `id_rkm_mds` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reseps`
--
ALTER TABLE `reseps`
  MODIFY `id_rsp` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resepsionis`
--
ALTER TABLE `resepsionis`
  MODIFY `id_rsps` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `restock_obats`
--
ALTER TABLE `restock_obats`
  MODIFY `id_restock` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `riwayat_penyakit_pasiens`
--
ALTER TABLE `riwayat_penyakit_pasiens`
  MODIFY `id_riwayat` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ruangans`
--
ALTER TABLE `ruangans`
  MODIFY `id_rngn` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `shift_praktiks`
--
ALTER TABLE `shift_praktiks`
  MODIFY `id_shift` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sistem_tubuhs`
--
ALTER TABLE `sistem_tubuhs`
  MODIFY `id_sistem` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `spesialisasis`
--
ALTER TABLE `spesialisasis`
  MODIFY `id_spsls` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tindakans`
--
ALTER TABLE `tindakans`
  MODIFY `id_tndkn` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaksi_obats`
--
ALTER TABLE `transaksi_obats`
  MODIFY `id_trk` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

-- --------------------------------------------------------

--
-- Structure for view `v_antrian_hari_ini`
--
DROP TABLE IF EXISTS `v_antrian_hari_ini`;

CREATE ALGORITHM=UNDEFINED DEFINER=`admin`@`localhost` SQL SECURITY DEFINER VIEW `v_antrian_hari_ini`  AS SELECT `r`.`id_knjgn` AS `id_knjgn`, `r`.`no_antrian` AS `no_antrian`, `r`.`status` AS `status`, `p`.`nama_pasien` AS `nama_pasien`, `d`.`id_dktr` AS `id_dktr`, `d`.`nm_dktr` AS `nm_dktr`, `j`.`id_jadwal` AS `id_jadwal`, `s`.`nm_shift` AS `nm_shift`, `g`.`nm_rngn` AS `nm_rngn` FROM (((((`registrasis` `r` join `pasiens` `p` on((`p`.`id_pasien` = `r`.`id_pasien`))) join `jadwal_praktiks` `j` on((`j`.`id_jadwal` = `r`.`id_jadwal`))) join `dokters` `d` on((`d`.`id_dktr` = `j`.`id_dktr`))) join `shift_praktiks` `s` on((`s`.`id_shift` = `j`.`id_shift`))) join `ruangans` `g` on((`g`.`id_rngn` = `r`.`id_rngn`))) WHERE (`r`.`tgl_knjgn` = curdate()) ;

-- --------------------------------------------------------

--
-- Structure for view `v_jadwal_dokter`
--
DROP TABLE IF EXISTS `v_jadwal_dokter`;

CREATE ALGORITHM=UNDEFINED DEFINER=`admin`@`localhost` SQL SECURITY DEFINER VIEW `v_jadwal_dokter`  AS SELECT `j`.`id_jadwal` AS `id_jadwal`, `d`.`id_dktr` AS `id_dktr`, `d`.`nm_dktr` AS `nm_dktr`, `sp`.`nm_spsls` AS `nm_spsls`, `j`.`hr_prktk` AS `hr_prktk`, `s`.`nm_shift` AS `nm_shift`, `s`.`jm_mulai` AS `jm_mulai`, `s`.`jm_selesai` AS `jm_selesai`, `j`.`kuota_psn` AS `kuota_psn`, `j`.`sts_jdwl` AS `sts_jdwl` FROM (((`jadwal_praktiks` `j` join `dokters` `d` on((`d`.`id_dktr` = `j`.`id_dktr`))) join `spesialisasis` `sp` on((`sp`.`id_spsls` = `d`.`id_spsls`))) join `shift_praktiks` `s` on((`s`.`id_shift` = `j`.`id_shift`))) ;

-- --------------------------------------------------------

--
-- Structure for view `v_stok_obat`
--
DROP TABLE IF EXISTS `v_stok_obat`;

CREATE ALGORITHM=UNDEFINED DEFINER=`admin`@`localhost` SQL SECURITY DEFINER VIEW `v_stok_obat`  AS SELECT `o`.`kd_obt` AS `kd_obt`, `o`.`nm_obt` AS `nm_obt`, `o`.`generik` AS `generik`, `k`.`nm_ktgr` AS `nm_ktgr`, `j`.`nm_jns` AS `nm_jns`, `g`.`nm_glgn` AS `nm_glgn`, `o`.`stk_obt` AS `stk_obt`, `o`.`hrga_stuan` AS `hrga_stuan` FROM (((`obats` `o` join `kategori_obats` `k` on((`k`.`kd_ktgr` = `o`.`kd_ktgr`))) join `jenis_obats` `j` on((`j`.`kd_jns` = `o`.`kd_jns`))) join `golongan_obats` `g` on((`g`.`kd_glgn` = `o`.`kd_glgn`))) ;

-- --------------------------------------------------------

--
-- Structure for view `v_struk`
--
DROP TABLE IF EXISTS `v_struk`;

CREATE ALGORITHM=UNDEFINED DEFINER=`admin`@`localhost` SQL SECURITY DEFINER VIEW `v_struk`  AS SELECT `r`.`id_knjgn` AS `id_knjgn`, 'Dokter' AS `jenis`, `d`.`nm_dktr` AS `uraian`, 1 AS `qty`, `d`.`trf_dktr` AS `harga`, `d`.`trf_dktr` AS `subtotal` FROM ((`registrasis` `r` join `jadwal_praktiks` `j` on((`j`.`id_jadwal` = `r`.`id_jadwal`))) join `dokters` `d` on((`d`.`id_dktr` = `j`.`id_dktr`))) WHERE (`r`.`status` <> 'batal')union all select `x`.`id_knjgn` AS `id_knjgn`,'Tindakan' AS `Tindakan`,`t`.`nm_tdkn` AS `nm_tdkn`,`x`.`jumlah` AS `jumlah`,`x`.`biaya_satuan` AS `biaya_satuan`,(`x`.`jumlah` * `x`.`biaya_satuan`) AS `x.jumlah * x.biaya_satuan` from (`detail_tindakans` `x` join `tindakans` `t` on((`t`.`id_tndkn` = `x`.`id_tndkn`))) union all select `tr`.`id_knjgn` AS `id_knjgn`,'Obat' AS `Obat`,`o`.`nm_obt` AS `nm_obt`,`x`.`jmlh_obt` AS `jmlh_obt`,`x`.`hrga_stuan` AS `hrga_stuan`,(`x`.`jmlh_obt` * `x`.`hrga_stuan`) AS `x.jmlh_obt * x.hrga_stuan` from ((`detail_transaksi_obats` `x` join `transaksi_obats` `tr` on((`tr`.`id_trk` = `x`.`id_trk`))) join `obats` `o` on((`o`.`kd_obt` = `x`.`kd_obt`)))  ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `apotekers`
--
ALTER TABLE `apotekers`
  ADD CONSTRAINT `apotekers_ibfk_1` FOREIGN KEY (`id_adm`) REFERENCES `admins` (`id_adm`),
  ADD CONSTRAINT `apotekers_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;

--
-- Constraints for table `detail_diagnosis`
--
ALTER TABLE `detail_diagnosis`
  ADD CONSTRAINT `detail_diagnosis_ibfk_1` FOREIGN KEY (`id_rkm_mds`) REFERENCES `rekam_medis` (`id_rkm_mds`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_diagnosis_ibfk_2` FOREIGN KEY (`id_pnykt`) REFERENCES `penyakits` (`id_pnykt`);

--
-- Constraints for table `detail_reseps`
--
ALTER TABLE `detail_reseps`
  ADD CONSTRAINT `detail_reseps_ibfk_1` FOREIGN KEY (`id_rsp`) REFERENCES `reseps` (`id_rsp`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_reseps_ibfk_2` FOREIGN KEY (`kd_obt`) REFERENCES `obats` (`kd_obt`);

--
-- Constraints for table `detail_tindakans`
--
ALTER TABLE `detail_tindakans`
  ADD CONSTRAINT `detail_tindakans_ibfk_1` FOREIGN KEY (`id_knjgn`) REFERENCES `registrasis` (`id_knjgn`),
  ADD CONSTRAINT `detail_tindakans_ibfk_2` FOREIGN KEY (`id_tndkn`) REFERENCES `tindakans` (`id_tndkn`);

--
-- Constraints for table `detail_transaksi_obats`
--
ALTER TABLE `detail_transaksi_obats`
  ADD CONSTRAINT `detail_transaksi_obats_ibfk_1` FOREIGN KEY (`id_trk`) REFERENCES `transaksi_obats` (`id_trk`),
  ADD CONSTRAINT `detail_transaksi_obats_ibfk_2` FOREIGN KEY (`kd_obt`) REFERENCES `obats` (`kd_obt`);

--
-- Constraints for table `dokters`
--
ALTER TABLE `dokters`
  ADD CONSTRAINT `dokters_ibfk_1` FOREIGN KEY (`id_spsls`) REFERENCES `spesialisasis` (`id_spsls`),
  ADD CONSTRAINT `dokters_ibfk_2` FOREIGN KEY (`id_adm`) REFERENCES `admins` (`id_adm`),
  ADD CONSTRAINT `dokters_ibfk_3` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `gejala_penyakits`
--
ALTER TABLE `gejala_penyakits`
  ADD CONSTRAINT `gejala_penyakits_ibfk_1` FOREIGN KEY (`id_pnykt`) REFERENCES `penyakits` (`id_pnykt`) ON DELETE CASCADE;

--
-- Constraints for table `jadwal_praktiks`
--
ALTER TABLE `jadwal_praktiks`
  ADD CONSTRAINT `jadwal_praktiks_ibfk_1` FOREIGN KEY (`id_dktr`) REFERENCES `dokters` (`id_dktr`),
  ADD CONSTRAINT `jadwal_praktiks_ibfk_2` FOREIGN KEY (`id_shift`) REFERENCES `shift_praktiks` (`id_shift`);

--
-- Constraints for table `obats`
--
ALTER TABLE `obats`
  ADD CONSTRAINT `obats_ibfk_1` FOREIGN KEY (`kd_ktgr`) REFERENCES `kategori_obats` (`kd_ktgr`),
  ADD CONSTRAINT `obats_ibfk_2` FOREIGN KEY (`kd_jns`) REFERENCES `jenis_obats` (`kd_jns`),
  ADD CONSTRAINT `obats_ibfk_3` FOREIGN KEY (`kd_glgn`) REFERENCES `golongan_obats` (`kd_glgn`);

--
-- Constraints for table `pasiens`
--
ALTER TABLE `pasiens`
  ADD CONSTRAINT `pasiens_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD CONSTRAINT `pembayarans_ibfk_1` FOREIGN KEY (`id_knjgn`) REFERENCES `registrasis` (`id_knjgn`),
  ADD CONSTRAINT `pembayarans_ibfk_2` FOREIGN KEY (`id_rsps`) REFERENCES `resepsionis` (`id_rsps`);

--
-- Constraints for table `penyakits`
--
ALTER TABLE `penyakits`
  ADD CONSTRAINT `penyakits_ibfk_1` FOREIGN KEY (`id_sistem`) REFERENCES `sistem_tubuhs` (`id_sistem`);

--
-- Constraints for table `registrasis`
--
ALTER TABLE `registrasis`
  ADD CONSTRAINT `registrasis_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasiens` (`id_pasien`),
  ADD CONSTRAINT `registrasis_ibfk_2` FOREIGN KEY (`id_rsps`) REFERENCES `resepsionis` (`id_rsps`),
  ADD CONSTRAINT `registrasis_ibfk_3` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_praktiks` (`id_jadwal`),
  ADD CONSTRAINT `registrasis_ibfk_4` FOREIGN KEY (`id_rngn`) REFERENCES `ruangans` (`id_rngn`);

--
-- Constraints for table `rekam_medis`
--
ALTER TABLE `rekam_medis`
  ADD CONSTRAINT `rekam_medis_ibfk_1` FOREIGN KEY (`id_knjgn`) REFERENCES `registrasis` (`id_knjgn`);

--
-- Constraints for table `reseps`
--
ALTER TABLE `reseps`
  ADD CONSTRAINT `reseps_ibfk_1` FOREIGN KEY (`id_knjgn`) REFERENCES `registrasis` (`id_knjgn`);

--
-- Constraints for table `resepsionis`
--
ALTER TABLE `resepsionis`
  ADD CONSTRAINT `resepsionis_ibfk_1` FOREIGN KEY (`id_adm`) REFERENCES `admins` (`id_adm`),
  ADD CONSTRAINT `resepsionis_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `restock_obats`
--
ALTER TABLE `restock_obats`
  ADD CONSTRAINT `restock_obats_ibfk_1` FOREIGN KEY (`id_apt`) REFERENCES `apotekers` (`id_apt`),
  ADD CONSTRAINT `restock_obats_ibfk_2` FOREIGN KEY (`kd_obt`) REFERENCES `obats` (`kd_obt`);

--
-- Constraints for table `riwayat_penyakit_pasiens`
--
ALTER TABLE `riwayat_penyakit_pasiens`
  ADD CONSTRAINT `riwayat_penyakit_pasiens_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasiens` (`id_pasien`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi_obats`
--
ALTER TABLE `transaksi_obats`
  ADD CONSTRAINT `transaksi_obats_ibfk_1` FOREIGN KEY (`id_knjgn`) REFERENCES `registrasis` (`id_knjgn`),
  ADD CONSTRAINT `transaksi_obats_ibfk_2` FOREIGN KEY (`id_apt`) REFERENCES `apotekers` (`id_apt`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
