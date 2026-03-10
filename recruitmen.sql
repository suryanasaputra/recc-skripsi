/*
SQLyog Ultimate v10.42 
MySQL - 5.5.5-10.4.6-MariaDB : Database - recc
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`recc` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `recc`;

/*Table structure for table `datadetail` */

DROP TABLE IF EXISTS `datadetail`;

CREATE TABLE `datadetail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `namaLengkap` varchar(100) NOT NULL,
  `tempatLahir` varchar(50) DEFAULT NULL,
  `tanggalLahir` date DEFAULT NULL,
  `pendidikanPekerjaan` varchar(100) DEFAULT NULL,
  `statusdata` enum('datasaudara','dataanak') DEFAULT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx` (`id_user`),
  CONSTRAINT `datadetail_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user_pelamar` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `datadetail` */

LOCK TABLES `datadetail` WRITE;

UNLOCK TABLES;

/*Table structure for table `datadiri` */

DROP TABLE IF EXISTS `datadiri`;

CREATE TABLE `datadiri` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `namaLengkap` varchar(100) DEFAULT NULL,
  `tempatLahir` varchar(50) DEFAULT NULL,
  `tanggalLahir` date DEFAULT NULL,
  `jenisKelamin` enum('L','P') DEFAULT NULL,
  `statusPernikahan` enum('Menikah','Belum Menikah','Bercerai') DEFAULT NULL,
  `pasFoto` varchar(2000) DEFAULT NULL,
  `noktp` varchar(10) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `namaAyah` varchar(20) DEFAULT NULL,
  `namaIbu` varchar(20) DEFAULT NULL,
  `alamatAyah` text DEFAULT NULL,
  `alamatIbu` text DEFAULT NULL,
  `pasangan` varchar(100) DEFAULT NULL,
  `pekerjaanPasangan` varchar(100) DEFAULT NULL,
  `pendidikanPasangan` enum('SD','SMP','SMA','AKADEMI','UNIVERSITAS') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `pekerjaanAyah` varchar(20) DEFAULT NULL,
  `pekerjaanIbu` varchar(20) DEFAULT NULL,
  `id_user` int(10) DEFAULT NULL,
  `resume` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx` (`id_user`),
  CONSTRAINT `datadiri_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user_pelamar` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*Data for the table `datadiri` */

LOCK TABLES `datadiri` WRITE;

insert  into `datadiri`(`id`,`namaLengkap`,`tempatLahir`,`tanggalLahir`,`jenisKelamin`,`statusPernikahan`,`pasFoto`,`noktp`,`alamat`,`telepon`,`email`,`namaAyah`,`namaIbu`,`alamatAyah`,`alamatIbu`,`pasangan`,`pekerjaanPasangan`,`pendidikanPasangan`,`created_at`,`pekerjaanAyah`,`pekerjaanIbu`,`id_user`,`resume`) values (1,'Shindi','Tangerang','2002-02-06','L','Menikah','pasfoto_1770371230.jpeg','1211311131','Jl surya kencana','123121212121212','suryanasaputra185@gmail.com','suryana saputra','siti','jl surya kencana','jl surya kencana','ismi','ibu rumah tangga','','2026-02-06 16:47:10','Wiraswasta','ibu rumah tangga',2055,'resume_1770371230.pdf');

UNLOCK TABLES;

/*Table structure for table `discconfig` */

DROP TABLE IF EXISTS `discconfig`;

CREATE TABLE `discconfig` (
  `intId` int(11) NOT NULL AUTO_INCREMENT,
  `strCode` varchar(20) NOT NULL,
  `strName` varchar(50) NOT NULL,
  `strDescription` text DEFAULT NULL,
  `strStrengths` text DEFAULT NULL,
  `strJobsrecc` text DEFAULT NULL,
  PRIMARY KEY (`intId`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8;

/*Data for the table `discconfig` */

LOCK TABLES `discconfig` WRITE;

UNLOCK TABLES;

/*Table structure for table `hasil_interview` */

DROP TABLE IF EXISTS `hasil_interview`;

CREATE TABLE `hasil_interview` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `no_ktp` varchar(100) DEFAULT NULL,
  `nama_lengkap` tinytext DEFAULT NULL,
  `posisi` varchar(200) DEFAULT NULL,
  `tanggal` varchar(200) DEFAULT NULL,
  `nilai_pertama` int(10) DEFAULT NULL,
  `nilai_kedua` int(10) DEFAULT NULL,
  `kelebihan` varchar(200) DEFAULT NULL,
  `kekurangan` varchar(200) DEFAULT NULL,
  `catatan_khusus` varchar(200) DEFAULT NULL,
  `kesimpulan` varchar(200) DEFAULT NULL,
  `pewawancara_satu` text DEFAULT NULL,
  `id_user` int(50) DEFAULT NULL,
  `umur` int(50) DEFAULT NULL,
  `waktu` date DEFAULT NULL,
  `status_send_email` int(10) DEFAULT NULL,
  `status` int(10) DEFAULT NULL COMMENT 'Jika 1 hasil teknikal assesment , jika 2 offering letter',
  `id_lamaran` int(10) DEFAULT NULL,
  `id_jadwal` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_lamaran` (`id_lamaran`),
  CONSTRAINT `hasil_interview_ibfk_1` FOREIGN KEY (`id_lamaran`) REFERENCES `lamaran` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;

/*Data for the table `hasil_interview` */

LOCK TABLES `hasil_interview` WRITE;

insert  into `hasil_interview`(`id`,`no_ktp`,`nama_lengkap`,`posisi`,`tanggal`,`nilai_pertama`,`nilai_kedua`,`kelebihan`,`kekurangan`,`catatan_khusus`,`kesimpulan`,`pewawancara_satu`,`id_user`,`umur`,`waktu`,`status_send_email`,`status`,`id_lamaran`,`id_jadwal`) values (4,'','Suryana Saputra','',NULL,1,1,'ok','ok','ok2','1','Rizky Faturahman',1,NULL,'2026-02-06',NULL,1,624,NULL),(5,'','Suryana Saputra','','2026-02-06',4,1,'--','-','-','3','Rizky Faturahman',1,NULL,'2026-02-06',NULL,1,624,NULL),(6,'','Suryana Saputra','','2026-02-06',1,1,'12','ok321','123','1','Rizky Faturahman',1,NULL,'2026-02-06',NULL,1,624,NULL),(7,'','Suryana Saputra','','2026-02-06',1,1,'-','-','-','1','Rizky Faturahman',1,NULL,'2026-02-06',NULL,1,626,1),(8,'','Asep Sukandar','','2026-02-07',3,1,'Sangat Peka','Sangat Tidak Konsisten','ok',NULL,'Rizky Faturahman',8,NULL,'2026-02-07',NULL,1,624,8);

UNLOCK TABLES;

/*Table structure for table `jabatan` */

DROP TABLE IF EXISTS `jabatan`;

CREATE TABLE `jabatan` (
  `idJabatan` int(10) NOT NULL AUTO_INCREMENT,
  `NamaJabatan` varchar(20) DEFAULT NULL,
  `userCreated` varchar(20) DEFAULT NULL,
  `dtmCreated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`idJabatan`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `jabatan` */

LOCK TABLES `jabatan` WRITE;

insert  into `jabatan`(`idJabatan`,`NamaJabatan`,`userCreated`,`dtmCreated`) values (2,'Fullstack Developmen','admin','2026-02-06 14:54:49');

UNLOCK TABLES;

/*Table structure for table `jadwal_interview` */

DROP TABLE IF EXISTS `jadwal_interview`;

CREATE TABLE `jadwal_interview` (
  `id_interview` int(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `tanggal_interview` date DEFAULT NULL,
  `jam_interview` time DEFAULT NULL,
  `lokasi_interview` varchar(50) DEFAULT NULL,
  `tanggal_submit` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` int(50) DEFAULT NULL COMMENT 'jika 1 = technical Assesment , 2 = Offering Interview',
  `nama_pewawancara_1` varchar(20) DEFAULT NULL,
  `status_send` int(10) DEFAULT NULL,
  `id_lamaran` int(10) DEFAULT NULL,
  `status_interview` int(10) DEFAULT NULL,
  `posisi` varchar(20) DEFAULT NULL,
  `no_ktp` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_interview`),
  KEY `id_lamaran` (`id_lamaran`),
  CONSTRAINT `jadwal_interview_ibfk_1` FOREIGN KEY (`id_lamaran`) REFERENCES `lamaran` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4;

/*Data for the table `jadwal_interview` */

LOCK TABLES `jadwal_interview` WRITE;

insert  into `jadwal_interview`(`id_interview`,`nama_lengkap`,`tanggal_interview`,`jam_interview`,`lokasi_interview`,`tanggal_submit`,`status`,`nama_pewawancara_1`,`status_send`,`id_lamaran`,`status_interview`,`posisi`,`no_ktp`) values (1,'Suryana Saputra','2026-02-06','12:00:00','pusat','2026-02-06 10:42:32',1,'3',NULL,624,NULL,NULL,NULL),(2,'test','2026-02-06','11:11:00','pusat','2026-02-06 14:26:09',2,'4',NULL,624,NULL,NULL,NULL),(7,'sindi siti','2026-02-09','05:15:00','pusat','2026-02-07 05:15:56',1,'3',NULL,626,NULL,NULL,NULL),(8,'Asep Sukandar','2026-02-07','15:15:00','pusat','2026-02-07 05:36:56',1,'3',NULL,626,NULL,NULL,NULL),(9,'jaja rahardika','2026-02-07','15:15:00','pusat','2026-02-07 05:15:56',1,'3',NULL,626,NULL,NULL,NULL),(11,'sindi siti','2026-02-07','10:58:00','pusat','2026-02-07 05:58:56',2,'4',NULL,626,NULL,NULL,NULL),(14,'sindi siti','2026-02-09','06:07:00','pusat','2026-02-07 06:07:11',2,'4',NULL,626,NULL,NULL,NULL);

UNLOCK TABLES;

/*Table structure for table `jobsconfig` */

DROP TABLE IF EXISTS `jobsconfig`;

CREATE TABLE `jobsconfig` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `jabatan` varchar(50) DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL,
  `cp_tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `useradmin` varchar(20) DEFAULT NULL,
  `start_date` date DEFAULT '2000-01-01',
  `end_date` date DEFAULT '2000-01-01',
  `deskripsi` text DEFAULT NULL,
  `persyaratan` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4;

/*Data for the table `jobsconfig` */

LOCK TABLES `jobsconfig` WRITE;

insert  into `jobsconfig`(`id`,`jabatan`,`status`,`cp_tanggal`,`useradmin`,`start_date`,`end_date`,`deskripsi`,`persyaratan`) values (81,'2','Aktif','2026-02-07 04:57:04','web.admin1','2026-02-06','2026-02-28','Mampu Bertanggung jawab ','Bisa Menguasai Bahasa pemrograman PHP');

UNLOCK TABLES;

/*Table structure for table `lamaran` */

DROP TABLE IF EXISTS `lamaran`;

CREATE TABLE `lamaran` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `tanggal_pelamar` date DEFAULT NULL,
  `id_user` int(10) DEFAULT NULL,
  `posisi` int(200) DEFAULT NULL,
  `keterangan` varchar(200) DEFAULT NULL,
  `nilai_cv` varchar(200) DEFAULT NULL,
  `nilai_validasi` varchar(200) DEFAULT NULL,
  `status_lamaran` int(10) DEFAULT NULL,
  `submit_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `tokenPsikotest` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_id` (`id_user`),
  CONSTRAINT `idx` FOREIGN KEY (`id_user`) REFERENCES `user_pelamar` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=627 DEFAULT CHARSET=latin1;

/*Data for the table `lamaran` */

LOCK TABLES `lamaran` WRITE;

insert  into `lamaran`(`id`,`tanggal_pelamar`,`id_user`,`posisi`,`keterangan`,`nilai_cv`,`nilai_validasi`,`status_lamaran`,`submit_date`,`tokenPsikotest`) values (624,'2026-02-06',1,2,'-','60','60',1,'2026-02-06 14:17:05',NULL),(626,'2026-02-06',2055,2,NULL,'90','90',1,'2026-02-07 05:37:51','Lew7');

UNLOCK TABLES;

/*Table structure for table `offeringletter` */

DROP TABLE IF EXISTS `offeringletter`;

CREATE TABLE `offeringletter` (
  `id_offering` int(10) NOT NULL AUTO_INCREMENT,
  `id_jadwal` int(10) DEFAULT NULL,
  `offering` varchar(20) DEFAULT NULL,
  `ekspektasi` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_offering`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `offeringletter` */

LOCK TABLES `offeringletter` WRITE;

insert  into `offeringletter`(`id_offering`,`id_jadwal`,`offering`,`ekspektasi`) values (2,2,'1200000','130000');

UNLOCK TABLES;

/*Table structure for table `pendidikan_formal` */

DROP TABLE IF EXISTS `pendidikan_formal`;

CREATE TABLE `pendidikan_formal` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `tingkat` enum('SD','SLTP','SLTA','AKADEMI','UNIVERSITAS','NON FORMAL') NOT NULL,
  `nama_sekolah` varchar(100) DEFAULT NULL,
  `tempat_kota` varchar(50) DEFAULT NULL,
  `jurusan` varchar(100) DEFAULT NULL,
  `mulai` date DEFAULT NULL,
  `selesai` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx` (`id_user`),
  CONSTRAINT `pendidikan_formal_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user_pelamar` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

/*Data for the table `pendidikan_formal` */

LOCK TABLES `pendidikan_formal` WRITE;

insert  into `pendidikan_formal`(`id`,`id_user`,`tingkat`,`nama_sekolah`,`tempat_kota`,`jurusan`,`mulai`,`selesai`,`created_at`) values (3,2055,'','SMP 3 KLARI','KARAWANG','IPA','0000-00-00','0000-00-00','2026-02-06 16:49:02'),(4,2055,'','SMAN 3 KLARI','KARAWANG','IPA','0000-00-00','0000-00-00','2026-02-06 16:49:02');

UNLOCK TABLES;

/*Table structure for table `pg_soalkemampuanverbal` */

DROP TABLE IF EXISTS `pg_soalkemampuanverbal`;

CREATE TABLE `pg_soalkemampuanverbal` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `id_soal` int(10) DEFAULT NULL,
  `pilihan1` varchar(200) DEFAULT NULL,
  `pilihan2` varchar(200) DEFAULT NULL,
  `pilihan3` varchar(200) DEFAULT NULL,
  `pilihan4` varchar(200) DEFAULT NULL,
  `jawaban` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4;

/*Data for the table `pg_soalkemampuanverbal` */

LOCK TABLES `pg_soalkemampuanverbal` WRITE;

insert  into `pg_soalkemampuanverbal`(`id`,`id_soal`,`pilihan1`,`pilihan2`,`pilihan3`,`pilihan4`,`jawaban`) values (1,1,'56 Orang','52 Orang','49 Orang','46 Orang','56 Orang'),(2,2,'90 Rupiah','70 Rupiah','80 Rupiah','60 Rupiah','80 Rupiah'),(3,3,'3 Jam','3,5 Jam','4 Jam','5 Jam','5 Jam'),(4,4,'3 Meter','4 Meter','2 Meter','1 Meter','4 Meter'),(5,5,'15 Batang','13 Batang','12 Batang','11 Batang','12 Batang'),(6,6,'Rp.1.750','Rp.1.650','Rp.1.500','Rp.1.850','Rp.1.750'),(7,7,'Rp.15.000','Rp.13.500','Rp.14.500','Rp.16.000','Rp.13.500'),(8,8,'3.33 Meter','3.63 Meter','3.53 Meter','3.23 Meter','3.33 Meter'),(9,9,'5 Ekor','4 Ekor','7 Ekor','6 Ekor','5 Ekor'),(10,10,'175 Km','165 Km','195 Km','185 Km','185 Km'),(11,11,'Rp.665','Rp.775','Rp.835','Rp.825','Rp.825'),(12,12,'52 Orang','53 Orang','56 Orang','57 Orang','56 Orang'),(13,13,'Rp.300','Rp.350','Rp.400','Rp.450','Rp.300'),(14,14,'Rp.1.250','Rp.1.350','Rp.1.150','Rp.1.050','Rp.1.350'),(15,15,'3.33 Kilogram','3.63 Kilogram','3.53 Kilogram','3.23 Kilogram','3.33 Kilogram');

UNLOCK TABLES;

/*Table structure for table `pkwt` */

DROP TABLE IF EXISTS `pkwt`;

CREATE TABLE `pkwt` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` tinytext DEFAULT NULL,
  `no_ktp` varchar(200) DEFAULT NULL,
  `jam_pkwt` time DEFAULT NULL,
  `tanggal_pkwt` date DEFAULT NULL,
  `pembimbing` varchar(200) DEFAULT NULL,
  `status_send_email` int(10) DEFAULT NULL,
  `id_lamaran` int(10) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=97 DEFAULT CHARSET=latin1;

/*Data for the table `pkwt` */

LOCK TABLES `pkwt` WRITE;

UNLOCK TABLES;

/*Table structure for table `riwayatpengalaman` */

DROP TABLE IF EXISTS `riwayatpengalaman`;

CREATE TABLE `riwayatpengalaman` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `nama_lembaga` varchar(150) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `jenis_usaha` varchar(100) DEFAULT NULL,
  `jumlah_karyawan` int(11) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `mulai` date DEFAULT NULL,
  `berakhir` date DEFAULT NULL,
  `nama_atasan` varchar(100) DEFAULT NULL,
  `nama_direktur` varchar(100) DEFAULT NULL,
  `alasan_berhenti` varchar(150) DEFAULT NULL,
  `gaji` decimal(15,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx` (`id_user`),
  CONSTRAINT `riwayatpengalaman_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user_pelamar` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `riwayatpengalaman` */

LOCK TABLES `riwayatpengalaman` WRITE;

insert  into `riwayatpengalaman`(`id`,`id_user`,`nama_lembaga`,`alamat`,`telepon`,`jenis_usaha`,`jumlah_karyawan`,`jabatan`,`mulai`,`berakhir`,`nama_atasan`,`nama_direktur`,`alasan_berhenti`,`gaji`,`created_at`) values (1,1,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-01-16 21:12:13');

UNLOCK TABLES;

/*Table structure for table `score_disc` */

DROP TABLE IF EXISTS `score_disc`;

CREATE TABLE `score_disc` (
  `id` int(11) NOT NULL,
  `id_soal` int(10) DEFAULT NULL,
  `id_user` int(10) DEFAULT NULL,
  `tipe_disc` int(11) DEFAULT NULL,
  `jawaban_disc_m` varchar(5) CHARACTER SET latin1 DEFAULT NULL,
  `jawaban_disc_l` varchar(5) CHARACTER SET latin1 DEFAULT NULL,
  `tanggal_test` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  KEY `idx_id` (`id`),
  KEY `id_user` (`id_user`),
  KEY `id_soal` (`id_soal`),
  CONSTRAINT `score_disc_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user_pelamar` (`id`),
  CONSTRAINT `score_disc_ibfk_2` FOREIGN KEY (`id_soal`) REFERENCES `soal_disc` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*Data for the table `score_disc` */

LOCK TABLES `score_disc` WRITE;

insert  into `score_disc`(`id`,`id_soal`,`id_user`,`tipe_disc`,`jawaban_disc_m`,`jawaban_disc_l`,`tanggal_test`) values (2055,NULL,NULL,1,'I','S','2026-02-07 00:15:04'),(2055,NULL,NULL,2,'D','I','2026-02-07 00:15:04'),(2055,NULL,NULL,3,'0','I','2026-02-07 00:15:04'),(2055,NULL,NULL,4,'C','S','2026-02-07 00:15:04'),(2055,NULL,NULL,5,'I','D','2026-02-07 00:15:04'),(2055,NULL,NULL,6,'C','D','2026-02-07 00:15:04'),(2055,NULL,NULL,7,'S','I','2026-02-07 00:15:04'),(2055,NULL,NULL,8,'S','I','2026-02-07 00:15:04'),(2055,NULL,NULL,9,'0','D','2026-02-07 00:15:04'),(2055,NULL,NULL,10,'0','D','2026-02-07 00:15:04'),(2055,NULL,NULL,11,'0','0','2026-02-07 00:15:04'),(2055,NULL,NULL,12,'C','S','2026-02-07 00:15:04'),(2055,NULL,NULL,13,'I','S','2026-02-07 00:15:04'),(2055,NULL,NULL,14,'C','0','2026-02-07 00:15:04'),(2055,NULL,NULL,15,'I','0','2026-02-07 00:15:04'),(2055,NULL,NULL,16,'0','0','2026-02-07 00:15:04'),(2055,NULL,NULL,17,'D','S','2026-02-07 00:15:04'),(2055,NULL,NULL,18,'0','D','2026-02-07 00:15:04'),(2055,NULL,NULL,19,'0','D','2026-02-07 00:15:04'),(2055,NULL,NULL,20,'C','0','2026-02-07 00:15:04'),(2055,NULL,NULL,21,'S','D','2026-02-07 00:15:04'),(2055,NULL,NULL,22,'S','I','2026-02-07 00:15:04'),(2055,NULL,NULL,23,'0','0','2026-02-07 00:15:04'),(2055,NULL,NULL,24,'C','S','2026-02-07 00:15:04');

UNLOCK TABLES;

/*Table structure for table `score_kemampuanverbal` */

DROP TABLE IF EXISTS `score_kemampuanverbal`;

CREATE TABLE `score_kemampuanverbal` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `id_user` varchar(20) DEFAULT NULL,
  `jawaban` text DEFAULT NULL,
  `tgl_pengisian` datetime DEFAULT NULL,
  `id_soal` int(20) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1084 DEFAULT CHARSET=utf8mb4;

/*Data for the table `score_kemampuanverbal` */

LOCK TABLES `score_kemampuanverbal` WRITE;

insert  into `score_kemampuanverbal`(`id`,`id_user`,`jawaban`,`tgl_pengisian`,`id_soal`,`start_date`,`end_date`) values (859,'98','','2024-03-05 08:35:20',4,NULL,NULL),(860,'98','','2024-03-05 08:35:20',11,NULL,NULL),(861,'98','','2024-03-05 08:35:20',10,NULL,NULL),(862,'98','','2024-03-05 08:35:20',12,NULL,NULL),(863,'98','','2024-03-05 08:35:20',5,NULL,NULL),(864,'98','','2024-03-05 08:35:20',14,NULL,NULL),(865,'98','','2024-03-05 08:35:20',2,NULL,NULL),(866,'98','','2024-03-05 08:35:20',1,NULL,NULL),(867,'98','','2024-03-05 08:35:20',9,NULL,NULL),(868,'98','','2024-03-05 08:35:20',7,NULL,NULL),(869,'98','','2024-03-05 08:35:20',15,NULL,NULL),(870,'98','','2024-03-05 08:35:20',8,NULL,NULL),(871,'98','','2024-03-05 08:35:20',13,NULL,NULL),(872,'98','','2024-03-05 08:35:20',3,NULL,NULL),(873,'98','','2024-03-05 08:35:20',6,NULL,NULL),(889,'96','3.33 Meter','2024-03-05 09:31:17',8,NULL,NULL),(890,'96','56 Orang','2024-03-05 09:31:17',1,NULL,NULL),(891,'96','6 Ekor','2024-03-05 09:31:17',9,NULL,NULL),(892,'96','Rp.15.000','2024-03-05 09:31:17',7,NULL,NULL),(893,'96','5 Jam','2024-03-05 09:31:17',3,NULL,NULL),(894,'96','185 Km','2024-03-05 09:31:17',10,NULL,NULL),(895,'96','','2024-03-05 09:31:17',5,NULL,NULL),(896,'96','','2024-03-05 09:31:17',4,NULL,NULL),(897,'96','','2024-03-05 09:31:17',6,NULL,NULL),(898,'96','','2024-03-05 09:31:17',12,NULL,NULL),(899,'96','','2024-03-05 09:31:17',15,NULL,NULL),(900,'96','','2024-03-05 09:31:17',2,NULL,NULL),(901,'96','','2024-03-05 09:31:17',14,NULL,NULL),(902,'96','','2024-03-05 09:31:17',13,NULL,NULL),(903,'96','','2024-03-05 09:31:17',11,NULL,NULL),(904,'97','4 Meter','2024-03-06 08:50:31',4,NULL,NULL),(905,'97','13 Batang','2024-03-06 08:50:31',5,NULL,NULL),(906,'97','3.63 Kilogram','2024-03-06 08:50:31',15,NULL,NULL),(907,'97','80 Rupiah','2024-03-06 08:50:31',2,NULL,NULL),(908,'97','','2024-03-06 08:50:31',14,NULL,NULL),(909,'97','Rp.1.650','2024-03-06 08:50:31',6,NULL,NULL),(910,'97','Rp.825','2024-03-06 08:50:31',11,NULL,NULL),(911,'97','','2024-03-06 08:50:31',13,NULL,NULL),(912,'97','3.63 Meter','2024-03-06 08:50:31',8,NULL,NULL),(913,'97','4 Jam','2024-03-06 08:50:31',3,NULL,NULL),(914,'97','Rp.13.500','2024-03-06 08:50:31',7,NULL,NULL),(915,'97','53 Orang','2024-03-06 08:50:31',12,NULL,NULL),(916,'97','49 Orang','2024-03-06 08:50:31',1,NULL,NULL),(917,'97','165 Km','2024-03-06 08:50:31',10,NULL,NULL),(918,'97','','2024-03-06 08:50:31',9,NULL,NULL),(934,'010003250','3 Jam','2024-03-09 08:42:10',3,NULL,NULL),(935,'010003250','Rp.300','2024-03-09 08:42:10',13,NULL,NULL),(936,'010003250','Rp.665','2024-03-09 08:42:10',11,NULL,NULL),(937,'010003250','15 Batang','2024-03-09 08:42:10',5,NULL,NULL),(938,'010003250','','2024-03-09 08:42:10',8,NULL,NULL),(939,'010003250','','2024-03-09 08:42:10',10,NULL,NULL),(940,'010003250','','2024-03-09 08:42:10',4,NULL,NULL),(941,'010003250','','2024-03-09 08:42:10',7,NULL,NULL),(942,'010003250','','2024-03-09 08:42:10',14,NULL,NULL),(943,'010003250','','2024-03-09 08:42:10',6,NULL,NULL),(944,'010003250','','2024-03-09 08:42:10',9,NULL,NULL),(945,'010003250','','2024-03-09 08:42:10',15,NULL,NULL),(946,'010003250','','2024-03-09 08:42:10',2,NULL,NULL),(947,'010003250','','2024-03-09 08:42:10',12,NULL,NULL),(948,'010003250','','2024-03-09 08:42:10',1,NULL,NULL),(949,'99','3.63 Meter','2024-03-14 02:48:16',8,NULL,NULL),(950,'99','90 Rupiah','2024-03-14 02:48:16',2,NULL,NULL),(951,'99','3.33 Kilogram','2024-03-14 02:48:16',15,NULL,NULL),(952,'99','Rp.665','2024-03-14 02:48:16',11,NULL,NULL),(953,'99','3 Jam','2024-03-14 02:48:16',3,NULL,NULL),(954,'99','56 Orang','2024-03-14 02:48:16',1,NULL,NULL),(955,'99','52 Orang','2024-03-14 02:48:16',12,NULL,NULL),(956,'99','3 Meter','2024-03-14 02:48:16',4,NULL,NULL),(957,'99','Rp.300','2024-03-14 02:48:16',13,NULL,NULL),(958,'99','15 Batang','2024-03-14 02:48:16',5,NULL,NULL),(959,'99','Rp.1.750','2024-03-14 02:48:16',6,NULL,NULL),(960,'99','Rp.1.250','2024-03-14 02:48:16',14,NULL,NULL),(961,'99','5 Ekor','2024-03-14 02:48:16',9,NULL,NULL),(962,'99','Rp.15.000','2024-03-14 02:48:16',7,NULL,NULL),(963,'99','175 Km','2024-03-14 02:48:16',10,NULL,NULL),(964,'100','165 Km','2024-03-15 08:25:50',10,NULL,NULL),(965,'100','13 Batang','2024-03-15 08:25:50',5,NULL,NULL),(966,'100','60 Rupiah','2024-03-15 08:25:50',2,NULL,NULL),(967,'100','Rp.1.250','2024-03-15 08:25:50',14,NULL,NULL),(968,'100','Rp.1.650','2024-03-15 08:25:50',6,NULL,NULL),(969,'100','3.63 Kilogram','2024-03-15 08:25:50',15,NULL,NULL),(970,'100','Rp.835','2024-03-15 08:25:50',11,NULL,NULL),(971,'100','56 Orang','2024-03-15 08:25:50',12,NULL,NULL),(972,'100','1 Meter','2024-03-15 08:25:50',4,NULL,NULL),(973,'100','52 Orang','2024-03-15 08:25:50',1,NULL,NULL),(974,'100','Rp.450','2024-03-15 08:25:50',13,NULL,NULL),(975,'100','Rp.16.000','2024-03-15 08:25:50',7,NULL,NULL),(976,'100','3 Jam','2024-03-15 08:25:50',3,NULL,NULL),(977,'100','3.63 Meter','2024-03-15 08:25:50',8,NULL,NULL),(978,'100','4 Ekor','2024-03-15 08:25:50',9,NULL,NULL),(979,'srg.bm','','2024-03-18 09:32:05',12,NULL,NULL),(980,'srg.bm','','2024-03-18 09:32:05',13,NULL,NULL),(981,'srg.bm','','2024-03-18 09:32:05',1,NULL,NULL),(982,'srg.bm','6 Ekor','2024-03-18 09:32:05',9,NULL,NULL),(983,'srg.bm','','2024-03-18 09:32:05',15,NULL,NULL),(984,'srg.bm','','2024-03-18 09:32:05',8,NULL,NULL),(985,'srg.bm','','2024-03-18 09:32:05',14,NULL,NULL),(986,'srg.bm','','2024-03-18 09:32:05',3,NULL,NULL),(987,'srg.bm','','2024-03-18 09:32:05',2,NULL,NULL),(988,'srg.bm','','2024-03-18 09:32:05',6,NULL,NULL),(989,'srg.bm','','2024-03-18 09:32:05',11,NULL,NULL),(990,'srg.bm','','2024-03-18 09:32:05',10,NULL,NULL),(991,'srg.bm','','2024-03-18 09:32:05',5,NULL,NULL),(992,'srg.bm','','2024-03-18 09:32:05',7,NULL,NULL),(993,'srg.bm','','2024-03-18 09:32:05',4,NULL,NULL),(994,'kld.bm','','2024-03-20 05:21:43',2,NULL,NULL),(995,'kld.bm','','2024-03-20 05:21:43',14,NULL,NULL),(996,'kld.bm','','2024-03-20 05:21:43',15,NULL,NULL),(997,'kld.bm','','2024-03-20 05:21:43',13,NULL,NULL),(998,'kld.bm','','2024-03-20 05:21:43',10,NULL,NULL),(999,'kld.bm','','2024-03-20 05:21:43',9,NULL,NULL),(1000,'kld.bm','','2024-03-20 05:21:43',1,NULL,NULL),(1001,'kld.bm','','2024-03-20 05:21:43',3,NULL,NULL),(1002,'kld.bm','','2024-03-20 05:21:43',8,NULL,NULL),(1003,'kld.bm','','2024-03-20 05:21:43',12,NULL,NULL),(1004,'kld.bm','','2024-03-20 05:21:43',4,NULL,NULL),(1005,'kld.bm','Rp.15.000','2024-03-20 05:21:43',7,NULL,NULL),(1006,'kld.bm','15 Batang','2024-03-20 05:21:43',5,NULL,NULL),(1007,'kld.bm','Rp.825','2024-03-20 05:21:43',11,NULL,NULL),(1008,'kld.bm','','2024-03-20 05:21:43',6,NULL,NULL),(1009,'plt.bm','90 Rupiah','2024-03-21 03:43:29',2,NULL,NULL),(1010,'plt.bm','','2024-03-21 03:43:29',1,NULL,NULL),(1011,'plt.bm','Rp.775','2024-03-21 03:43:29',11,NULL,NULL),(1012,'plt.bm','3.33 Meter','2024-03-21 03:43:29',8,NULL,NULL),(1013,'plt.bm','3 Meter','2024-03-21 03:43:29',4,NULL,NULL),(1014,'plt.bm','52 Orang','2024-03-21 03:43:29',12,NULL,NULL),(1015,'plt.bm','5 Ekor','2024-03-21 03:43:29',9,NULL,NULL),(1016,'plt.bm','Rp.15.000','2024-03-21 03:43:29',7,NULL,NULL),(1017,'plt.bm','3.33 Kilogram','2024-03-21 03:43:29',15,NULL,NULL),(1018,'plt.bm','Rp.1.250','2024-03-21 03:43:29',14,NULL,NULL),(1019,'plt.bm','15 Batang','2024-03-21 03:43:29',5,NULL,NULL),(1020,'plt.bm','175 Km','2024-03-21 03:43:29',10,NULL,NULL),(1021,'plt.bm','Rp.300','2024-03-21 03:43:29',13,NULL,NULL),(1022,'plt.bm','Rp.1.750','2024-03-21 03:43:29',6,NULL,NULL),(1023,'plt.bm','3 Jam','2024-03-21 03:43:29',3,NULL,NULL),(1024,'srg.bm','175 Km','2024-04-13 05:19:14',10,NULL,NULL),(1025,'srg.bm','','2024-04-13 05:19:14',15,NULL,NULL),(1026,'srg.bm','','2024-04-13 05:19:14',5,NULL,NULL),(1027,'srg.bm','','2024-04-13 05:19:14',7,NULL,NULL),(1028,'srg.bm','','2024-04-13 05:19:14',9,NULL,NULL),(1029,'srg.bm','','2024-04-13 05:19:14',11,NULL,NULL),(1030,'srg.bm','','2024-04-13 05:19:14',8,NULL,NULL),(1031,'srg.bm','','2024-04-13 05:19:14',13,NULL,NULL),(1032,'srg.bm','','2024-04-13 05:19:14',6,NULL,NULL),(1033,'srg.bm','','2024-04-13 05:19:14',2,NULL,NULL),(1034,'srg.bm','','2024-04-13 05:19:14',12,NULL,NULL),(1035,'srg.bm','','2024-04-13 05:19:14',1,NULL,NULL),(1036,'srg.bm','','2024-04-13 05:19:14',4,NULL,NULL),(1037,'srg.bm','Rp.1.250','2024-04-13 05:19:14',14,NULL,NULL),(1038,'srg.bm','3 Jam','2024-04-13 05:19:14',3,NULL,NULL),(1039,'srg.bm','Rp.1.150','2024-04-15 04:59:43',14,NULL,NULL),(1040,'srg.bm','5 Jam','2024-04-15 04:59:43',3,NULL,NULL),(1041,'srg.bm','Rp.835','2024-04-15 04:59:43',11,NULL,NULL),(1042,'srg.bm','4 Meter','2024-04-15 04:59:43',4,NULL,NULL),(1043,'srg.bm','Rp.300','2024-04-15 04:59:43',13,NULL,NULL),(1044,'srg.bm','5 Ekor','2024-04-15 04:59:43',9,NULL,NULL),(1045,'srg.bm','12 Batang','2024-04-15 04:59:43',5,NULL,NULL),(1046,'srg.bm','56 Orang','2024-04-15 04:59:43',1,NULL,NULL),(1047,'srg.bm','185 Km','2024-04-15 04:59:43',10,NULL,NULL),(1048,'srg.bm','80 Rupiah','2024-04-15 04:59:43',2,NULL,NULL),(1049,'srg.bm','53 Orang','2024-04-15 04:59:43',12,NULL,NULL),(1050,'srg.bm','Rp.13.500','2024-04-15 04:59:43',7,NULL,NULL),(1051,'srg.bm','Rp.1.750','2024-04-15 04:59:43',6,NULL,NULL),(1052,'srg.bm','3.53 Meter','2024-04-15 04:59:43',8,NULL,NULL),(1053,'srg.bm','3.33 Kilogram','2024-04-15 04:59:43',15,NULL,NULL),(1054,'srg.bm','3.53 Meter','2024-04-16 10:14:58',8,NULL,NULL),(1055,'srg.bm','4 Ekor','2024-04-16 10:14:58',9,NULL,NULL),(1056,'srg.bm','4 Jam','2024-04-16 10:14:58',3,NULL,NULL),(1057,'srg.bm','Rp.665','2024-04-16 10:14:58',11,NULL,NULL),(1058,'srg.bm','3.53 Kilogram','2024-04-16 10:14:58',15,NULL,NULL),(1059,'srg.bm','4 Meter','2024-04-16 10:14:58',4,NULL,NULL),(1060,'srg.bm','175 Km','2024-04-16 10:14:58',10,NULL,NULL),(1061,'srg.bm','Rp.1.050','2024-04-16 10:14:58',14,NULL,NULL),(1062,'srg.bm','Rp.13.500','2024-04-16 10:14:58',7,NULL,NULL),(1063,'srg.bm','Rp.350','2024-04-16 10:14:58',13,NULL,NULL),(1064,'srg.bm','49 Orang','2024-04-16 10:14:58',1,NULL,NULL),(1065,'srg.bm','Rp.1.750','2024-04-16 10:14:58',6,NULL,NULL),(1066,'srg.bm','80 Rupiah','2024-04-16 10:14:58',2,NULL,NULL),(1067,'srg.bm','12 Batang','2024-04-16 10:14:58',5,NULL,NULL),(1068,'srg.bm','56 Orang','2024-04-16 10:14:58',12,NULL,NULL),(1069,'srg.bm','','2024-07-09 06:05:05',4,NULL,NULL),(1070,'srg.bm','','2024-07-09 06:05:05',3,NULL,NULL),(1071,'srg.bm','','2024-07-09 06:05:05',12,NULL,NULL),(1072,'srg.bm','','2024-07-09 06:05:05',9,NULL,NULL),(1073,'srg.bm','','2024-07-09 06:05:05',10,NULL,NULL),(1074,'srg.bm','','2024-07-09 06:05:05',2,NULL,NULL),(1075,'srg.bm','','2024-07-09 06:05:05',6,NULL,NULL),(1076,'srg.bm','','2024-07-09 06:05:05',15,NULL,NULL),(1077,'srg.bm','','2024-07-09 06:05:05',5,NULL,NULL),(1078,'srg.bm','','2024-07-09 06:05:05',8,NULL,NULL),(1079,'srg.bm','','2024-07-09 06:05:05',1,NULL,NULL),(1080,'srg.bm','','2024-07-09 06:05:05',7,NULL,NULL),(1081,'srg.bm','','2024-07-09 06:05:05',14,NULL,NULL),(1082,'srg.bm','','2024-07-09 06:05:05',11,NULL,NULL),(1083,'srg.bm','','2024-07-09 06:05:05',13,NULL,NULL);

UNLOCK TABLES;

/*Table structure for table `score_ketelitian_1` */

DROP TABLE IF EXISTS `score_ketelitian_1`;

CREATE TABLE `score_ketelitian_1` (
  `id` int(11) DEFAULT NULL,
  `id_soal` int(11) DEFAULT NULL,
  `id_user` int(10) DEFAULT NULL,
  `jawaban` varchar(5) CHARACTER SET latin1 DEFAULT NULL,
  `tanggal_test` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  KEY `id_user` (`id_user`),
  KEY `id_soal` (`id_soal`),
  CONSTRAINT `score_ketelitian_1_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user_pelamar` (`id`),
  CONSTRAINT `score_ketelitian_1_ibfk_2` FOREIGN KEY (`id_soal`) REFERENCES `soal_ketelitian_1` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*Data for the table `score_ketelitian_1` */

LOCK TABLES `score_ketelitian_1` WRITE;

insert  into `score_ketelitian_1`(`id`,`id_soal`,`id_user`,`jawaban`,`tanggal_test`) values (2055,54,NULL,'','2026-02-07 02:02:30'),(2055,143,NULL,'','2026-02-07 02:02:30'),(2055,149,NULL,'','2026-02-07 02:02:30'),(2055,113,NULL,'','2026-02-07 02:02:30'),(2055,7,NULL,'','2026-02-07 02:02:30'),(2055,13,NULL,'','2026-02-07 02:02:30'),(2055,86,NULL,'','2026-02-07 02:02:30'),(2055,94,NULL,'','2026-02-07 02:02:30'),(2055,79,NULL,'','2026-02-07 02:02:30'),(2055,92,NULL,'','2026-02-07 02:02:30'),(2055,110,NULL,'','2026-02-07 02:02:30'),(2055,70,NULL,'','2026-02-07 02:02:30'),(2055,80,NULL,'','2026-02-07 02:02:30'),(2055,51,NULL,'','2026-02-07 02:02:30'),(2055,106,NULL,'','2026-02-07 02:02:30'),(2055,22,NULL,'','2026-02-07 02:02:30'),(2055,112,NULL,'','2026-02-07 02:02:30'),(2055,117,NULL,'','2026-02-07 02:02:30'),(2055,6,NULL,'','2026-02-07 02:02:30'),(2055,64,NULL,'','2026-02-07 02:02:30'),(2055,72,NULL,'','2026-02-07 02:02:30'),(2055,100,NULL,'','2026-02-07 02:02:30'),(2055,109,NULL,'','2026-02-07 02:02:30'),(2055,74,NULL,'','2026-02-07 02:02:30'),(2055,21,NULL,'','2026-02-07 02:02:30'),(2055,26,NULL,'','2026-02-07 02:02:30'),(2055,60,NULL,'','2026-02-07 02:02:30'),(2055,59,NULL,'','2026-02-07 02:02:30'),(2055,141,NULL,'','2026-02-07 02:02:30'),(2055,47,NULL,'','2026-02-07 02:02:30'),(2055,53,NULL,'','2026-02-07 02:02:30'),(2055,34,NULL,'','2026-02-07 02:02:30'),(2055,4,NULL,'','2026-02-07 02:02:30'),(2055,37,NULL,'','2026-02-07 02:02:30'),(2055,108,NULL,'','2026-02-07 02:02:30'),(2055,10,NULL,'','2026-02-07 02:02:30'),(2055,50,NULL,'','2026-02-07 02:02:30'),(2055,118,NULL,'','2026-02-07 02:02:30'),(2055,130,NULL,'','2026-02-07 02:02:30'),(2055,20,NULL,'','2026-02-07 02:02:30'),(2055,58,NULL,'','2026-02-07 02:02:30'),(2055,66,NULL,'','2026-02-07 02:02:30'),(2055,148,NULL,'','2026-02-07 02:02:30'),(2055,129,NULL,'','2026-02-07 02:02:30'),(2055,150,NULL,'','2026-02-07 02:02:30'),(2055,62,NULL,'','2026-02-07 02:02:30'),(2055,144,NULL,'','2026-02-07 02:02:30'),(2055,81,NULL,'','2026-02-07 02:02:30'),(2055,124,NULL,'','2026-02-07 02:02:30'),(2055,61,NULL,'','2026-02-07 02:02:30'),(2055,128,NULL,'','2026-02-07 02:02:30'),(2055,55,NULL,'','2026-02-07 02:02:30'),(2055,82,NULL,'','2026-02-07 02:02:30'),(2055,78,NULL,'','2026-02-07 02:02:30'),(2055,85,NULL,'','2026-02-07 02:02:30'),(2055,57,NULL,'','2026-02-07 02:02:30'),(2055,63,NULL,'','2026-02-07 02:02:30'),(2055,49,NULL,'','2026-02-07 02:02:30'),(2055,101,NULL,'','2026-02-07 02:02:30'),(2055,41,NULL,'','2026-02-07 02:02:30'),(2055,17,NULL,'','2026-02-07 02:02:30'),(2055,97,NULL,'','2026-02-07 02:02:30'),(2055,35,NULL,'','2026-02-07 02:02:30'),(2055,31,NULL,'','2026-02-07 02:02:30'),(2055,44,NULL,'','2026-02-07 02:02:30'),(2055,32,NULL,'','2026-02-07 02:02:30'),(2055,25,NULL,'','2026-02-07 02:02:30'),(2055,126,NULL,'','2026-02-07 02:02:30'),(2055,90,NULL,'','2026-02-07 02:02:30'),(2055,116,NULL,'','2026-02-07 02:02:30'),(2055,9,NULL,'','2026-02-07 02:02:30'),(2055,2,NULL,'','2026-02-07 02:02:30'),(2055,91,NULL,'','2026-02-07 02:02:30'),(2055,135,NULL,'','2026-02-07 02:02:30'),(2055,15,NULL,'','2026-02-07 02:02:30'),(2055,36,NULL,'','2026-02-07 02:02:30'),(2055,40,NULL,'','2026-02-07 02:02:30'),(2055,122,NULL,'','2026-02-07 02:02:30'),(2055,96,NULL,'','2026-02-07 02:02:30'),(2055,3,NULL,'','2026-02-07 02:02:30'),(2055,28,NULL,'','2026-02-07 02:02:30'),(2055,131,NULL,'','2026-02-07 02:02:30'),(2055,127,NULL,'','2026-02-07 02:02:30'),(2055,65,NULL,'','2026-02-07 02:02:30'),(2055,5,NULL,'','2026-02-07 02:02:30'),(2055,145,NULL,'','2026-02-07 02:02:30'),(2055,30,NULL,'','2026-02-07 02:02:30'),(2055,102,NULL,'','2026-02-07 02:02:30'),(2055,105,NULL,'','2026-02-07 02:02:30'),(2055,69,NULL,'','2026-02-07 02:02:30'),(2055,48,NULL,'','2026-02-07 02:02:30'),(2055,134,NULL,'','2026-02-07 02:02:30'),(2055,27,NULL,'','2026-02-07 02:02:30'),(2055,98,NULL,'','2026-02-07 02:02:30'),(2055,45,NULL,'','2026-02-07 02:02:30'),(2055,42,NULL,'','2026-02-07 02:02:30'),(2055,1,NULL,'','2026-02-07 02:02:30'),(2055,77,NULL,'','2026-02-07 02:02:30'),(2055,84,NULL,'','2026-02-07 02:02:30'),(2055,38,NULL,'','2026-02-07 02:02:30'),(2055,71,NULL,'','2026-02-07 02:02:30'),(2055,75,NULL,'','2026-02-07 02:02:30'),(2055,24,NULL,'','2026-02-07 02:02:30'),(2055,136,NULL,'','2026-02-07 02:02:30'),(2055,52,NULL,'','2026-02-07 02:02:30'),(2055,140,NULL,'','2026-02-07 02:02:30'),(2055,107,NULL,'','2026-02-07 02:02:30'),(2055,8,NULL,'','2026-02-07 02:02:30'),(2055,39,NULL,'','2026-02-07 02:02:30'),(2055,73,NULL,'','2026-02-07 02:02:30'),(2055,138,NULL,'','2026-02-07 02:02:30'),(2055,95,NULL,'','2026-02-07 02:02:30'),(2055,19,NULL,'','2026-02-07 02:02:30'),(2055,12,NULL,'','2026-02-07 02:02:30'),(2055,103,NULL,'','2026-02-07 02:02:30'),(2055,115,NULL,'','2026-02-07 02:02:30'),(2055,67,NULL,'','2026-02-07 02:02:30'),(2055,114,NULL,'','2026-02-07 02:02:30'),(2055,88,NULL,'','2026-02-07 02:02:30'),(2055,139,NULL,'','2026-02-07 02:02:30'),(2055,16,NULL,'','2026-02-07 02:02:30'),(2055,147,NULL,'','2026-02-07 02:02:30'),(2055,99,NULL,'','2026-02-07 02:02:30'),(2055,18,NULL,'','2026-02-07 02:02:30'),(2055,46,NULL,'','2026-02-07 02:02:30'),(2055,29,NULL,'','2026-02-07 02:02:30'),(2055,93,NULL,'','2026-02-07 02:02:30'),(2055,133,NULL,'','2026-02-07 02:02:30'),(2055,43,NULL,'','2026-02-07 02:02:30'),(2055,121,NULL,'','2026-02-07 02:02:30'),(2055,111,NULL,'','2026-02-07 02:02:30'),(2055,132,NULL,'','2026-02-07 02:02:30'),(2055,146,NULL,'','2026-02-07 02:02:30'),(2055,11,NULL,'','2026-02-07 02:02:30'),(2055,56,NULL,'','2026-02-07 02:02:30'),(2055,125,NULL,'','2026-02-07 02:02:30'),(2055,33,NULL,'','2026-02-07 02:02:30'),(2055,14,NULL,'','2026-02-07 02:02:30'),(2055,142,NULL,'','2026-02-07 02:02:30'),(2055,76,NULL,'','2026-02-07 02:02:30'),(2055,120,NULL,'','2026-02-07 02:02:30'),(2055,119,NULL,'','2026-02-07 02:02:30'),(2055,89,NULL,'','2026-02-07 02:02:30'),(2055,137,NULL,'','2026-02-07 02:02:30'),(2055,83,NULL,'','2026-02-07 02:02:30'),(2055,104,NULL,'','2026-02-07 02:02:30'),(2055,87,NULL,'','2026-02-07 02:02:30'),(2055,68,NULL,'','2026-02-07 02:02:30'),(2055,123,NULL,'','2026-02-07 02:02:30'),(2055,54,NULL,'','2026-02-07 02:02:31'),(2055,143,NULL,'','2026-02-07 02:02:31'),(2055,113,NULL,'','2026-02-07 02:02:31'),(2055,7,NULL,'','2026-02-07 02:02:31'),(2055,13,NULL,'','2026-02-07 02:02:31'),(2055,86,NULL,'','2026-02-07 02:02:31'),(2055,94,NULL,'','2026-02-07 02:02:31'),(2055,79,NULL,'','2026-02-07 02:02:31'),(2055,92,NULL,'','2026-02-07 02:02:31'),(2055,110,NULL,'','2026-02-07 02:02:31'),(2055,70,NULL,'','2026-02-07 02:02:31'),(2055,80,NULL,'','2026-02-07 02:02:31'),(2055,51,NULL,'','2026-02-07 02:02:31'),(2055,106,NULL,'','2026-02-07 02:02:31'),(2055,22,NULL,'','2026-02-07 02:02:31'),(2055,112,NULL,'','2026-02-07 02:02:31'),(2055,117,NULL,'','2026-02-07 02:02:31'),(2055,6,NULL,'','2026-02-07 02:02:31'),(2055,64,NULL,'','2026-02-07 02:02:31'),(2055,72,NULL,'','2026-02-07 02:02:31'),(2055,100,NULL,'','2026-02-07 02:02:31'),(2055,109,NULL,'','2026-02-07 02:02:31'),(2055,74,NULL,'','2026-02-07 02:02:31'),(2055,21,NULL,'','2026-02-07 02:02:31'),(2055,26,NULL,'','2026-02-07 02:02:31'),(2055,60,NULL,'','2026-02-07 02:02:31'),(2055,59,NULL,'','2026-02-07 02:02:31'),(2055,141,NULL,'','2026-02-07 02:02:31'),(2055,47,NULL,'','2026-02-07 02:02:31'),(2055,53,NULL,'','2026-02-07 02:02:31'),(2055,34,NULL,'','2026-02-07 02:02:31'),(2055,4,NULL,'','2026-02-07 02:02:31'),(2055,37,NULL,'','2026-02-07 02:02:31'),(2055,108,NULL,'','2026-02-07 02:02:31'),(2055,10,NULL,'','2026-02-07 02:02:31'),(2055,50,NULL,'','2026-02-07 02:02:31'),(2055,118,NULL,'','2026-02-07 02:02:31'),(2055,130,NULL,'','2026-02-07 02:02:31'),(2055,20,NULL,'','2026-02-07 02:02:31'),(2055,58,NULL,'','2026-02-07 02:02:31'),(2055,66,NULL,'','2026-02-07 02:02:31'),(2055,148,NULL,'','2026-02-07 02:02:31'),(2055,129,NULL,'','2026-02-07 02:02:31'),(2055,150,NULL,'','2026-02-07 02:02:31'),(2055,62,NULL,'','2026-02-07 02:02:31'),(2055,144,NULL,'','2026-02-07 02:02:31'),(2055,81,NULL,'','2026-02-07 02:02:31'),(2055,124,NULL,'','2026-02-07 02:02:31'),(2055,61,NULL,'','2026-02-07 02:02:31'),(2055,128,NULL,'','2026-02-07 02:02:31'),(2055,55,NULL,'','2026-02-07 02:02:31'),(2055,82,NULL,'','2026-02-07 02:02:31'),(2055,78,NULL,'','2026-02-07 02:02:31'),(2055,85,NULL,'','2026-02-07 02:02:31'),(2055,57,NULL,'','2026-02-07 02:02:31'),(2055,63,NULL,'','2026-02-07 02:02:31'),(2055,49,NULL,'','2026-02-07 02:02:31'),(2055,101,NULL,'','2026-02-07 02:02:31'),(2055,41,NULL,'','2026-02-07 02:02:31'),(2055,17,NULL,'','2026-02-07 02:02:31'),(2055,97,NULL,'','2026-02-07 02:02:31'),(2055,35,NULL,'','2026-02-07 02:02:31'),(2055,31,NULL,'','2026-02-07 02:02:31'),(2055,44,NULL,'','2026-02-07 02:02:31'),(2055,32,NULL,'','2026-02-07 02:02:31'),(2055,25,NULL,'','2026-02-07 02:02:31'),(2055,126,NULL,'','2026-02-07 02:02:31'),(2055,90,NULL,'','2026-02-07 02:02:31'),(2055,116,NULL,'','2026-02-07 02:02:31'),(2055,9,NULL,'','2026-02-07 02:02:31'),(2055,2,NULL,'','2026-02-07 02:02:31'),(2055,91,NULL,'','2026-02-07 02:02:31'),(2055,135,NULL,'','2026-02-07 02:02:31'),(2055,15,NULL,'','2026-02-07 02:02:31'),(2055,36,NULL,'','2026-02-07 02:02:31'),(2055,40,NULL,'','2026-02-07 02:02:31'),(2055,122,NULL,'','2026-02-07 02:02:31'),(2055,96,NULL,'','2026-02-07 02:02:31'),(2055,3,NULL,'','2026-02-07 02:02:31'),(2055,28,NULL,'','2026-02-07 02:02:31'),(2055,131,NULL,'','2026-02-07 02:02:31'),(2055,127,NULL,'','2026-02-07 02:02:31'),(2055,65,NULL,'','2026-02-07 02:02:31'),(2055,5,NULL,'','2026-02-07 02:02:31'),(2055,145,NULL,'','2026-02-07 02:02:31'),(2055,30,NULL,'','2026-02-07 02:02:31'),(2055,102,NULL,'','2026-02-07 02:02:31'),(2055,105,NULL,'','2026-02-07 02:02:31'),(2055,69,NULL,'','2026-02-07 02:02:31'),(2055,48,NULL,'','2026-02-07 02:02:31'),(2055,134,NULL,'','2026-02-07 02:02:31'),(2055,27,NULL,'','2026-02-07 02:02:31'),(2055,98,NULL,'','2026-02-07 02:02:31'),(2055,45,NULL,'','2026-02-07 02:02:31'),(2055,42,NULL,'','2026-02-07 02:02:31'),(2055,1,NULL,'','2026-02-07 02:02:31'),(2055,77,NULL,'','2026-02-07 02:02:31'),(2055,84,NULL,'','2026-02-07 02:02:31'),(2055,38,NULL,'','2026-02-07 02:02:31'),(2055,71,NULL,'','2026-02-07 02:02:31'),(2055,75,NULL,'','2026-02-07 02:02:31'),(2055,24,NULL,'','2026-02-07 02:02:31'),(2055,136,NULL,'','2026-02-07 02:02:31'),(2055,52,NULL,'','2026-02-07 02:02:31'),(2055,140,NULL,'','2026-02-07 02:02:31'),(2055,107,NULL,'','2026-02-07 02:02:31'),(2055,8,NULL,'','2026-02-07 02:02:31'),(2055,39,NULL,'','2026-02-07 02:02:31'),(2055,73,NULL,'','2026-02-07 02:02:31'),(2055,138,NULL,'','2026-02-07 02:02:31'),(2055,95,NULL,'','2026-02-07 02:02:31'),(2055,19,NULL,'','2026-02-07 02:02:31'),(2055,12,NULL,'','2026-02-07 02:02:31'),(2055,103,NULL,'','2026-02-07 02:02:31'),(2055,115,NULL,'','2026-02-07 02:02:31'),(2055,67,NULL,'','2026-02-07 02:02:31'),(2055,114,NULL,'','2026-02-07 02:02:31'),(2055,88,NULL,'','2026-02-07 02:02:31'),(2055,139,NULL,'','2026-02-07 02:02:31'),(2055,16,NULL,'','2026-02-07 02:02:31'),(2055,147,NULL,'','2026-02-07 02:02:31'),(2055,99,NULL,'','2026-02-07 02:02:31'),(2055,18,NULL,'','2026-02-07 02:02:31'),(2055,46,NULL,'','2026-02-07 02:02:31'),(2055,29,NULL,'','2026-02-07 02:02:31'),(2055,93,NULL,'','2026-02-07 02:02:31'),(2055,133,NULL,'','2026-02-07 02:02:31'),(2055,43,NULL,'','2026-02-07 02:02:31'),(2055,121,NULL,'','2026-02-07 02:02:31'),(2055,111,NULL,'','2026-02-07 02:02:31'),(2055,132,NULL,'','2026-02-07 02:02:31'),(2055,146,NULL,'','2026-02-07 02:02:31'),(2055,11,NULL,'','2026-02-07 02:02:31'),(2055,56,NULL,'','2026-02-07 02:02:31'),(2055,125,NULL,'','2026-02-07 02:02:31'),(2055,33,NULL,'','2026-02-07 02:02:31'),(2055,14,NULL,'','2026-02-07 02:02:31'),(2055,142,NULL,'','2026-02-07 02:02:31'),(2055,76,NULL,'','2026-02-07 02:02:31'),(2055,120,NULL,'','2026-02-07 02:02:31'),(2055,119,NULL,'','2026-02-07 02:02:31'),(2055,89,NULL,'','2026-02-07 02:02:31'),(2055,137,NULL,'','2026-02-07 02:02:31'),(2055,83,NULL,'','2026-02-07 02:02:31'),(2055,104,NULL,'','2026-02-07 02:02:31'),(2055,87,NULL,'','2026-02-07 02:02:31'),(2055,68,NULL,'','2026-02-07 02:02:31'),(2055,123,NULL,'','2026-02-07 02:02:31'),(2055,54,NULL,'','2026-02-07 02:02:33'),(2055,143,NULL,'','2026-02-07 02:02:33'),(2055,113,NULL,'','2026-02-07 02:02:33'),(2055,7,NULL,'','2026-02-07 02:02:33'),(2055,86,NULL,'','2026-02-07 02:02:33'),(2055,94,NULL,'','2026-02-07 02:02:33'),(2055,79,NULL,'','2026-02-07 02:02:33'),(2055,92,NULL,'','2026-02-07 02:02:33'),(2055,110,NULL,'','2026-02-07 02:02:33'),(2055,70,NULL,'','2026-02-07 02:02:33'),(2055,80,NULL,'','2026-02-07 02:02:33'),(2055,51,NULL,'','2026-02-07 02:02:33'),(2055,106,NULL,'','2026-02-07 02:02:33'),(2055,22,NULL,'','2026-02-07 02:02:33'),(2055,112,NULL,'','2026-02-07 02:02:33'),(2055,117,NULL,'','2026-02-07 02:02:33'),(2055,6,NULL,'','2026-02-07 02:02:33'),(2055,64,NULL,'','2026-02-07 02:02:33'),(2055,72,NULL,'','2026-02-07 02:02:33'),(2055,100,NULL,'','2026-02-07 02:02:33'),(2055,109,NULL,'','2026-02-07 02:02:33'),(2055,74,NULL,'','2026-02-07 02:02:33'),(2055,21,NULL,'','2026-02-07 02:02:33'),(2055,26,NULL,'','2026-02-07 02:02:33'),(2055,60,NULL,'','2026-02-07 02:02:33'),(2055,59,NULL,'','2026-02-07 02:02:33'),(2055,141,NULL,'','2026-02-07 02:02:33'),(2055,47,NULL,'','2026-02-07 02:02:33'),(2055,53,NULL,'','2026-02-07 02:02:33'),(2055,34,NULL,'','2026-02-07 02:02:33'),(2055,4,NULL,'','2026-02-07 02:02:33'),(2055,37,NULL,'','2026-02-07 02:02:33'),(2055,108,NULL,'','2026-02-07 02:02:33'),(2055,10,NULL,'','2026-02-07 02:02:33'),(2055,50,NULL,'','2026-02-07 02:02:33'),(2055,118,NULL,'','2026-02-07 02:02:33'),(2055,130,NULL,'','2026-02-07 02:02:33'),(2055,20,NULL,'','2026-02-07 02:02:33'),(2055,58,NULL,'','2026-02-07 02:02:33'),(2055,66,NULL,'','2026-02-07 02:02:33'),(2055,148,NULL,'','2026-02-07 02:02:33'),(2055,129,NULL,'','2026-02-07 02:02:33'),(2055,150,NULL,'','2026-02-07 02:02:33'),(2055,62,NULL,'','2026-02-07 02:02:33'),(2055,144,NULL,'','2026-02-07 02:02:33'),(2055,81,NULL,'','2026-02-07 02:02:33'),(2055,124,NULL,'','2026-02-07 02:02:33'),(2055,61,NULL,'','2026-02-07 02:02:33'),(2055,128,NULL,'','2026-02-07 02:02:33'),(2055,55,NULL,'','2026-02-07 02:02:33'),(2055,82,NULL,'','2026-02-07 02:02:33'),(2055,78,NULL,'','2026-02-07 02:02:33'),(2055,85,NULL,'','2026-02-07 02:02:33'),(2055,57,NULL,'','2026-02-07 02:02:33'),(2055,63,NULL,'','2026-02-07 02:02:33'),(2055,49,NULL,'','2026-02-07 02:02:33'),(2055,101,NULL,'','2026-02-07 02:02:33'),(2055,41,NULL,'','2026-02-07 02:02:33'),(2055,17,NULL,'','2026-02-07 02:02:33'),(2055,97,NULL,'','2026-02-07 02:02:33'),(2055,35,NULL,'','2026-02-07 02:02:33'),(2055,31,NULL,'','2026-02-07 02:02:33'),(2055,44,NULL,'','2026-02-07 02:02:33'),(2055,32,NULL,'','2026-02-07 02:02:33'),(2055,25,NULL,'','2026-02-07 02:02:33'),(2055,126,NULL,'','2026-02-07 02:02:33'),(2055,90,NULL,'','2026-02-07 02:02:33'),(2055,116,NULL,'','2026-02-07 02:02:33'),(2055,9,NULL,'','2026-02-07 02:02:33'),(2055,2,NULL,'','2026-02-07 02:02:33'),(2055,91,NULL,'','2026-02-07 02:02:33'),(2055,135,NULL,'','2026-02-07 02:02:33'),(2055,15,NULL,'','2026-02-07 02:02:33'),(2055,36,NULL,'','2026-02-07 02:02:33'),(2055,40,NULL,'','2026-02-07 02:02:33'),(2055,122,NULL,'','2026-02-07 02:02:33'),(2055,96,NULL,'','2026-02-07 02:02:33'),(2055,3,NULL,'','2026-02-07 02:02:33'),(2055,28,NULL,'','2026-02-07 02:02:33'),(2055,131,NULL,'','2026-02-07 02:02:33'),(2055,127,NULL,'','2026-02-07 02:02:33'),(2055,65,NULL,'','2026-02-07 02:02:33'),(2055,5,NULL,'','2026-02-07 02:02:33'),(2055,145,NULL,'','2026-02-07 02:02:33'),(2055,30,NULL,'','2026-02-07 02:02:33'),(2055,102,NULL,'','2026-02-07 02:02:33'),(2055,105,NULL,'','2026-02-07 02:02:33'),(2055,69,NULL,'','2026-02-07 02:02:33'),(2055,48,NULL,'','2026-02-07 02:02:33'),(2055,134,NULL,'','2026-02-07 02:02:33'),(2055,27,NULL,'','2026-02-07 02:02:33'),(2055,98,NULL,'','2026-02-07 02:02:33'),(2055,45,NULL,'','2026-02-07 02:02:33'),(2055,42,NULL,'','2026-02-07 02:02:33'),(2055,1,NULL,'','2026-02-07 02:02:33'),(2055,77,NULL,'','2026-02-07 02:02:33'),(2055,84,NULL,'','2026-02-07 02:02:33'),(2055,38,NULL,'','2026-02-07 02:02:33'),(2055,71,NULL,'','2026-02-07 02:02:33'),(2055,75,NULL,'','2026-02-07 02:02:33'),(2055,24,NULL,'','2026-02-07 02:02:33'),(2055,136,NULL,'','2026-02-07 02:02:33'),(2055,52,NULL,'','2026-02-07 02:02:33'),(2055,140,NULL,'','2026-02-07 02:02:33'),(2055,107,NULL,'','2026-02-07 02:02:33'),(2055,8,NULL,'','2026-02-07 02:02:33'),(2055,39,NULL,'','2026-02-07 02:02:33'),(2055,73,NULL,'','2026-02-07 02:02:33'),(2055,138,NULL,'','2026-02-07 02:02:33'),(2055,95,NULL,'','2026-02-07 02:02:33'),(2055,19,NULL,'','2026-02-07 02:02:33'),(2055,12,NULL,'','2026-02-07 02:02:33'),(2055,103,NULL,'','2026-02-07 02:02:33'),(2055,115,NULL,'','2026-02-07 02:02:33'),(2055,67,NULL,'','2026-02-07 02:02:33'),(2055,114,NULL,'','2026-02-07 02:02:33'),(2055,88,NULL,'','2026-02-07 02:02:33'),(2055,139,NULL,'','2026-02-07 02:02:33'),(2055,16,NULL,'','2026-02-07 02:02:33'),(2055,147,NULL,'','2026-02-07 02:02:33'),(2055,99,NULL,'','2026-02-07 02:02:33'),(2055,18,NULL,'','2026-02-07 02:02:33'),(2055,46,NULL,'','2026-02-07 02:02:33'),(2055,29,NULL,'','2026-02-07 02:02:33'),(2055,93,NULL,'','2026-02-07 02:02:33'),(2055,133,NULL,'','2026-02-07 02:02:33'),(2055,43,NULL,'','2026-02-07 02:02:33'),(2055,121,NULL,'','2026-02-07 02:02:33'),(2055,111,NULL,'','2026-02-07 02:02:33'),(2055,132,NULL,'','2026-02-07 02:02:33'),(2055,146,NULL,'','2026-02-07 02:02:33'),(2055,11,NULL,'','2026-02-07 02:02:33'),(2055,56,NULL,'','2026-02-07 02:02:33'),(2055,125,NULL,'','2026-02-07 02:02:33'),(2055,33,NULL,'','2026-02-07 02:02:33'),(2055,14,NULL,'','2026-02-07 02:02:33'),(2055,142,NULL,'','2026-02-07 02:02:33'),(2055,76,NULL,'','2026-02-07 02:02:33'),(2055,120,NULL,'','2026-02-07 02:02:33'),(2055,119,NULL,'','2026-02-07 02:02:33'),(2055,89,NULL,'','2026-02-07 02:02:33'),(2055,137,NULL,'','2026-02-07 02:02:33'),(2055,83,NULL,'','2026-02-07 02:02:33'),(2055,104,NULL,'','2026-02-07 02:02:33'),(2055,87,NULL,'','2026-02-07 02:02:33'),(2055,68,NULL,'','2026-02-07 02:02:33'),(2055,123,NULL,'','2026-02-07 02:02:33');

UNLOCK TABLES;

/*Table structure for table `score_ketelitian_2` */

DROP TABLE IF EXISTS `score_ketelitian_2`;

CREATE TABLE `score_ketelitian_2` (
  `id` int(11) DEFAULT NULL,
  `id_soal` int(11) DEFAULT NULL,
  `id_user` int(10) DEFAULT NULL,
  `jawaban_1` varchar(10) CHARACTER SET latin1 DEFAULT NULL,
  `jawaban_2` varchar(10) CHARACTER SET latin1 DEFAULT NULL,
  `tanggal_test` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  KEY `id_user` (`id_user`),
  KEY `id_soal` (`id_soal`),
  CONSTRAINT `score_ketelitian_2_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user_pelamar` (`id`),
  CONSTRAINT `score_ketelitian_2_ibfk_2` FOREIGN KEY (`id_soal`) REFERENCES `soal_ketelitian_2` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/*Data for the table `score_ketelitian_2` */

LOCK TABLES `score_ketelitian_2` WRITE;

UNLOCK TABLES;

/*Table structure for table `soal_disc` */

DROP TABLE IF EXISTS `soal_disc`;

CREATE TABLE `soal_disc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `deskripsi_disc` text DEFAULT NULL,
  `tipe_disc` int(11) DEFAULT NULL,
  `jawaban_disc_m` enum('D','I','S','C','0') DEFAULT NULL,
  `jawaban_disc_l` enum('D','I','S','C','0') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=97 DEFAULT CHARSET=utf8mb4;

/*Data for the table `soal_disc` */

LOCK TABLES `soal_disc` WRITE;

insert  into `soal_disc`(`id`,`deskripsi_disc`,`tipe_disc`,`jawaban_disc_m`,`jawaban_disc_l`) values (1,'Mudah bergaul, menyenangkan',1,'S','S'),(2,'Mudah percaya kepada orang lain',1,'I','I'),(3,'Suka berpetualang, pengambil resiko',1,'0','D'),(4,'Penuh toleransi, menghormati orang lain',1,'C','C'),(5,'Berbicara lembut, pendiam / penyendiri',2,'C','0'),(6,'Optimis, berfikir positif, memiliki visi / misi',2,'D','D'),(7,'Pusat perhatian, mudah bersosialisasi',2,'0','I'),(8,'Pendamai, pembawa keharmonisan',2,'S','S'),(9,'Memberikan dorongan kepada orang lain',3,'I','I'),(10,'Berusaha untuk selalu sempurna',3,'0','C'),(11,'Menjadi bagian dari sebuah kelompok',3,'0','S'),(12,'Ingin tetapkan tujuan',3,'D','0'),(13,'Mudah menjadi frustasi',4,'C','C'),(14,'Menyimpan perasaan, tertutup',4,'S','S'),(15,'Cerita kepada orang lain, terbuka',4,'0','I'),(16,'Siap menjadi pihak oposisi',4,'D','0'),(17,'Penuh semangat, banyak bicara',5,'I','0'),(18,'Bertindak cepat, tegas',5,'D','D'),(19,'Mencoba untuk tetap seimbang',5,'S','S'),(20,'Mencoba untuk mengikutin aturan',5,'0','C'),(21,'Mengatur waktu dengan baik',6,'C','0'),(22,'Sering kali terburu-buru, merasa tertekan',6,'D','D'),(23,'Berhubungan dengan orang lain adalah penting',6,'I','I'),(24,'Senang menyelesaikan hal yang telah di mulai',6,'S','S'),(25,'Menolak perubahan yang mendadak',7,'S','S'),(26,'Cenderung tidak menepati janji',7,'I','I'),(27,'Menarik diri ketika di bawa tekanan',7,'0','D'),(28,'Tidak takut untuk konfirmasi langsung',7,'C','C'),(29,'Pendorong, pemberi semangat',8,'S','S'),(30,'Pendengar yang baik',8,'I','I'),(31,'Penganalisa / pengamat yang baik',8,'0','D'),(32,'Pendelegasi yang baik',8,'C','C'),(33,'Hasil adalah segalanya',9,'D','D'),(34,'Lakukan dengan benar, ketertiban adalah penting',9,'C','C'),(35,'Buatlah sesuati menjadi menyenangkan',9,'0','I'),(36,'Mari lakukan bersama-sama',9,'0','S'),(37,'Tidak tergantung orang lain',10,'0','C'),(38,'Akan membeli mengikuti dorongan hati',10,'D','D'),(39,'Akan menunggu dengan sabar',10,'S','S'),(40,'Akan mengeluarkan uang untuk hal yang diinginkan',10,'I','0'),(41,'Ramah, mudah berteman',11,'S','0'),(42,'Unik, mudah bosan terhadap rutinitas',11,'0','I'),(43,'Aktif mengubah sesuat',11,'D','D'),(44,'Ingin segala sesuatu tepat',11,'C','C'),(45,'Tidak melawan, mengalah',12,'0','S'),(46,'Menyukai hal rinci / detail',12,'C','0'),(47,'Berubah misi pada saat-saat terakhir',12,'I','I'),(48,'Penuntut, kasar',12,'D','D'),(49,'Ingin maju',13,'S','S'),(50,'Puas dengan apa yang ada, puas hati',13,'I','I'),(51,'Terbuka menggunakan perasaan',13,'0','D'),(52,'Rendah hati sederhana',13,'C','C'),(53,'Tenang, suka menyendiri / pendiam',14,'C','C'),(54,'Gembira, periang',14,'S','0'),(55,'Menyenangkan, ramah',14,'D','D'),(56,'Tegas, berani',14,'D','D'),(57,'Menghabiskan waktu bersama orang lain',15,'C','0'),(58,'Merencanakan masa depan, penuh persiapan',15,'I','I'),(59,'Mencari tangan baru',15,'D','D'),(60,'Menerima penghargaan untuk tujuan tercapai',15,'S','S'),(61,'Peraturan perlu diuji',16,'0','D'),(62,'Peraturan membuat adil',16,'C','0'),(63,'Peraturan membuat bosan',16,'I','I'),(64,'Peraturan membuat aman',16,'S','S'),(65,'Pendidikan, budaya',17,'0','C'),(66,'Prestasi, penghargaan',17,'D','D'),(67,'Keselamatan, keamanan',17,'S','S'),(68,'Bergaul, berkumpul dengan kelompok',17,'I','0'),(69,'Memimpin, bicara langsung',18,'D','D'),(70,'Terbuka, antusias, bersemangat',18,'0','I'),(71,'Mudah diduga, konsisten',18,'0','S'),(72,'Berhati-hati',18,'C','0'),(73,'Tidak mudah dikalahkan / ditundukan',19,'D','D'),(74,'Mengikutin keinginan / perintah pemimpin',19,'S','0'),(75,'Bersemangat, periang',19,'I','I'),(76,'Ingin teratur, rapi',19,'0','C'),(77,'Saya akan memimpin orang lain',20,'D','0'),(78,'Saya akan mengikuti terus',20,'S','S'),(79,'Saya akan mempengaruhi orang lain',20,'I','I'),(80,'Saya akan mendapatkan fakta',20,'C','0'),(81,'Mendahulukan kepentingan orang lain',21,'S','S'),(82,'Suka bersaing, suka tantangan',21,'D','D'),(83,'Optimis, berfikir positif',21,'I','I'),(84,'Berfikir logis, sistematis',21,'0','C'),(85,'Menyenangkan orang, mudah setuju',22,'S','S'),(86,'Tertawa dengan keras, hidup',22,'0','I'),(87,'Berani, tegas',22,'D','D'),(88,'Pendiam, suka menyindir',22,'C','C'),(89,'Menginginkan otoritas yang lebih',23,'0','D'),(90,'Meningkatkan kesempatan baru',23,'I','0'),(91,'Menghindari konflik',23,'S','S'),(92,'Menginginkan arahan yang jelas',23,'0','C'),(93,'Dapat dipercaya / diandalkan',24,'0','S'),(94,'Kreatif, unik',24,'I','I'),(95,'Berorientasi pada hasil',24,'D','0'),(96,'Memegang standar yang tinggi, teliti',24,'C','0');

UNLOCK TABLES;

/*Table structure for table `soal_kemampuanverbal` */

DROP TABLE IF EXISTS `soal_kemampuanverbal`;

CREATE TABLE `soal_kemampuanverbal` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `soal` varchar(2000) DEFAULT NULL,
  `jawaban` text DEFAULT NULL,
  `status` int(10) DEFAULT 0 COMMENT 'jika 0 = aktif jika 1 = tidak aktif',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4;

/*Data for the table `soal_kemampuanverbal` */

LOCK TABLES `soal_kemampuanverbal` WRITE;

insert  into `soal_kemampuanverbal`(`id`,`soal`,`jawaban`,`status`) values (1,'Berapakah jumlah 47 orang dan 9 orang ?','56 Orang',0),(2,'kalau 6 orang harus membagi 480 rupiah. Berapa rupiah yang diperoleh oleh masing-masing ?','80 Rupiah',0),(3,'Berapa jam yang ditempuh oleh sebuah kereta api dengan kecepatan 70 kilometer sejam dan panjang jalan itu 350 Km ?','5 Jam',0),(4,'Kalau saya berjalan kemuka 8 Meter dan mundur lagi 4 Meter, berapa jauh saya dari titik semula ? ','4 Meter',0),(5,'Berapa batang rokok dapat saudara beli dengan uang 160 rupiah, kalau dengan uang 40 rupiah anda dapat 3 batang ? ','12 Batang',0),(6,'Kalau saudara mendapat Uang Rp. 250,- dalam satu jam. Berapa upahnya dalam 7 jam ','Rp.1.750',0),(7,'Amat mempunyai Rp. 19.000,-. Ia menerima lagi Rp. 7.500,- dan mengeluarkan Rp. 13.000,- Berapakah uang amat sekarang ?','Rp.13.500',0),(8,'Sebuah bak persegi panjang, panjangnya 4 Meter dan Lebarnya 3 Meter , isi bak itu 40 Meter kubik. Berapakah dalamnya bak itu ?','3,33 Meter',0),(9,'Seorang petani membeli beberapa ekor anak kambing dengan harga Rp. 8.000,- ia jual dengan harga Rp. 7.500,- dan mendapat keuntungan 300 rupiah untuk tiap ekor anak kambing. Berapa ekor anak kambing yang ia beli ?','5 Ekor kambing',0),(10,'Seorang pengendara sepeda motor menempuh jarak 500 Km dalam waktu 5 Hari. Hari yang pertama ia menempuh jarak 90 Km. Hari yang ke 2 yaitu 75 Km. Hari ke 3 yaitu 120 Km dan hari ke empat yaitu 30 Km. Berapa Km yang di tempuh pada hari kelima ?','185 Km',0),(11,'Saya membeli tiga buah telur dengan harga Rp. 15,- sebutirnya dan 1 Kg gula harganya Rp. 120,- Berapakah uang kebaliannya, jika uang saya ada Rp. 1.000,- ?','Rp.825',0),(12,'Empat orang menggali selokan air selam 7 hari. Berapa orang yang diperlukan untuk menggali selokan itu dalam setengah hari ? ','56 Orang',0),(13,'Kalau tujuh setengah kg gula merah harganya Rp. 900,- Berapa harga dua setengah kg gula merah itu ?','Rp.300',0),(14,'Seorang membelanjakan sepersembilan dari uangnya untuk membeli kertas tulis dan lima kali dari padanya itu untuk membeli perangko. Sisanya Rp. 400,- Berapa uang semula ? ','Rp.1.350',0),(15,'Ibu membeli satu setengah Kilogram mentega seharga Rp. 1.350,- Berapa banyak ibu mendapat mentega dengan uang Rp. 3.000,- ? ','3,33 Kilogram',0),(16,'Saya memberikan sepertujuh dari uang saya pada si A dan tiga kali sebanyak itu pada si B. Sisa uang saya sekarang Rp. 900,- jadi uang saya semula adalah ? ','Rp. 2.100',0),(17,'Sebuah mobil berjalan dengan kecepatan 30 Km/Jam dalam cuaca berkabut. Dan dihari terang cuaca rata-rata 60 Km/Jam Berapa lama waktu yang dibutuhkan untuk jarak sepanjang 210 Km, kalau duapertujuh dari perjalanan itu di timpa kabut ?','4,5 Jam',0),(18,'Suatu pintu air disuatu tempat mempunyai 523 cabang saluran, dalam satu mionggu terpakai 8891 liter air. Berapa liter air rata-rata yang dipakai oleh tiap-tiap keluarga dalam waktu itu ?','17 Liter',0),(19,'Deorang tukang untuk membuat jalan harus memotong ubin yang panjangnya 6 dm dan Lebarnya 40 cm. Ia membutuhkan 600 buah ubin. Berapa persegikah luas jalan itu ?','144 meter persegi',0),(20,'pada suatu tempat ada 1365 pemuda yang memenuhi syarat untuk dinas tentara. 9 % yang tidak memenuhi syarat. Berapa orang yang datang waktu pemeriksaan itu ?',NULL,0);

UNLOCK TABLES;

/*Table structure for table `soal_ketelitian_1` */

DROP TABLE IF EXISTS `soal_ketelitian_1`;

CREATE TABLE `soal_ketelitian_1` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `deskripsi_ketelitian_a` varchar(50) DEFAULT NULL,
  `deskripsi_ketelitian_b` varchar(50) DEFAULT NULL,
  `jawaban` char(5) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=151 DEFAULT CHARSET=utf8mb4;

/*Data for the table `soal_ketelitian_1` */

LOCK TABLES `soal_ketelitian_1` WRITE;

insert  into `soal_ketelitian_1`(`id`,`deskripsi_ketelitian_a`,`deskripsi_ketelitian_b`,`jawaban`) values (1,'100','100','B'),(2,'31.67','31.67','B'),(3,'38','83','S'),(4,'#9156','#63291','S'),(5,'$63,291','$63,291','B'),(6,'.222227','.222227','B'),(7,'\'89000.0','\'8900.0','S'),(8,'569','596','S'),(9,'674%','$674','S'),(10,'754932','754932','B'),(11,'.590','.590','B'),(12,'000.001','00.00001','S'),(13,'1.793','1,793','S'),(14,'68 E44','68 E44','B'),(15,'634','634','B'),(16,'56.03','5603','S'),(17,'63.89','6389','S'),(18,'6703/4','6703/4','B'),(19,'5786 C','5786 ','S'),(20,'834.01','834.01','B'),(21,'467.73','4677.33','S'),(22,'6.49','6.48','S'),(23,'888666','8888666','S'),(24,'311.04','322.04','S'),(25,'697.53','697.53','B'),(26,'45AT6','45AT6','B'),(27,'56432','56.3432','S'),(28,'111117','11117','S'),(29,'5539','5538','S'),(30,'78/913','789/13','S'),(31,'875.566','87.566','S'),(32,'$5879.3','#5879.3','S'),(33,'400000','40000','S'),(34,'43 1/2','43 1/4','S'),(35,'4789P','4789Q','S'),(36,'11659','11678','S'),(37,'21%.0','21$.0','S'),(38,'.22341/2','.223311/2','S'),(39,'.5890','.5890','B'),(40,'58&21','5&821','S'),(41,'21345','21345','B'),(42,'121,21*','131,21*','S'),(43,'813.3','813.2','S'),(44,'42610','4.261','S'),(45,'56%','56?','S'),(46,'1321','1221','S'),(47,'31435','31435','B'),(48,'2/456','2/456','B'),(49,'U12345','U12345','B'),(50,'546,211','546211','S'),(51,'489.211','489211','S'),(52,'-9400','9400','S'),(53,'79.45','7945','S'),(54,'98X-500','98X-500','B'),(55,'45.131','45131','S'),(56,'021G','021G','B'),(57,'385.00','385.00','B'),(58,'6940361','6940361','S'),(59,'A6996W','A6996V','S'),(60,'90.002','90.002','B'),(61,'500000','500000','B'),(62,'479','476','S'),(63,'90.3','90.2','S'),(64,'45687','45687','B'),(65,'.00005','000005','S'),(66,'900001','900001','B'),(67,'689','698','S'),(68,'6934721','693421','S'),(69,'666.99','666.99','B'),(70,'83201/2','83201/2','B'),(71,'58W30','58W30','B'),(72,'322222','3222222','S'),(73,'640/373','640/372','S'),(74,'00.33','00.33','B'),(75,'2223444','2233444','S'),(76,'6903','6903','B'),(77,'79145','79145','B'),(78,'63899','68.99','S'),(79,'5566885','5566885','B'),(80,'8435','8435','B'),(81,'791L','791L','B'),(82,'3156(31','3156(31','B'),(83,'.5.6.70','.5,6.70','S'),(84,'589.76','589.76','B'),(85,'32567','325676','S'),(86,'21M.121','21M121','S'),(87,'690.111','69011','S'),(88,'112.321','112,321','S'),(89,'115111','115111','B'),(90,'115,211','115,211','B'),(91,'21,356','21.356','S'),(92,'3671','3671','B'),(93,'365BA','365BA','B'),(94,'21.41','21410','S'),(95,'612.13','613.12','S'),(96,'D23456','D23456','B'),(97,'21.241/4','21.241/4','B'),(98,'28,312','28,312','B'),(99,'31,21,31','31,21,31','B'),(100,'53998N','53998N','B'),(101,'28,710','28,710','B'),(102,'1/569','1/5.69','S'),(103,'89341/2','89341/4','S'),(104,'345679','345678','S'),(105,'58.4%','58.4%','B'),(106,'4938621','493821','S'),(107,'29 5/7','299 5/7','S'),(108,'304','304','B'),(109,'-533.22','533.22','S'),(110,'68.11','681.1','S'),(111,'943/571','94/3571','S'),(112,'.25','.25','B'),(113,'856,04','856,04','B'),(114,'77741','77741','B'),(115,'5.422','5.422','B'),(116,'54E566','54F566','S'),(117,'841/4','8451/4','S'),(118,'955.4','955.4','B'),(119,'.11112','.11113','S'),(120,'793.22','-793.2','S'),(121,'33.222','33,222','S'),(122,'9.4/68','94/96','S'),(123,'841','841','B'),(124,'111.1','11.11','S'),(125,'57','75','S'),(126,'-803.4','-803.5','S'),(127,'56G666','56G666','B'),(128,'90.02','90.02','B'),(129,'81.79','81.79','B'),(130,'579843','579873','S'),(131,'56B31','561B3','S'),(132,'65/312','55/312','S'),(133,'36578','36578','B'),(134,'6891/2','68993/4','S'),(135,'-21.31','-21.31','B'),(136,'P3789','P3689','S'),(137,'21456','21456','B'),(138,'35.69','35.69','B'),(139,'.28999','.8/2999','S'),(140,'359,60','35960','S'),(141,'84.38','84.38','B'),(142,'-90.24','90.24','S'),(143,'234567','234567','B'),(144,'116.75','116.75','B'),(145,'1921','1921','B'),(146,'Ve190','VE190','S'),(147,'291','291','B'),(148,'921Y','92.1Y','S'),(149,'4281','4218','S'),(150,'121.11','112.11','S');

UNLOCK TABLES;

/*Table structure for table `soal_ketelitian_2` */

DROP TABLE IF EXISTS `soal_ketelitian_2`;

CREATE TABLE `soal_ketelitian_2` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `deskripsi_ketelitian_a` varchar(25) DEFAULT NULL,
  `deskripsi_ketelitian_b` varchar(25) DEFAULT NULL,
  `deskripsi_ketelitian_c` varchar(25) DEFAULT NULL,
  `deskripsi_ketelitian_d` varchar(25) DEFAULT NULL,
  `deskripsi_ketelitian_e` varchar(25) DEFAULT NULL,
  `deskripsi_ketelitian_f` varchar(25) DEFAULT NULL,
  `jawaban_1` varchar(25) DEFAULT NULL,
  `jawaban_2` varchar(25) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4;

/*Data for the table `soal_ketelitian_2` */

LOCK TABLES `soal_ketelitian_2` WRITE;

insert  into `soal_ketelitian_2`(`id`,`deskripsi_ketelitian_a`,`deskripsi_ketelitian_b`,`deskripsi_ketelitian_c`,`deskripsi_ketelitian_d`,`deskripsi_ketelitian_e`,`deskripsi_ketelitian_f`,`jawaban_1`,`jawaban_2`) values (1,'4','8','12','16','20','24','28','32'),(2,'17','22','27','32','37','42','47','52'),(3,'1','2','4','8','16','32','64','128'),(4,'21','19','17','15','13','11','9','7'),(5,'12','1','9','1','6','1','3','1'),(6,'10','10','7','7','4','4','1','1'),(7,'16','8','4','2','1','1/2','1/4','1/8'),(8,'1/3','1','3','9','27','81','243','729'),(9,'10','12','11','13','12','14','23','16'),(10,'5','6','8','11','15','20','13','15'),(11,'5','6','8','11','15','20','26','33'),(12,'2','5','4','7','6','9','8','11'),(13,'31','30','28','25','21','16','10','3'),(14,'7','6','12','11','17','16','22','21'),(15,'14','16','11','13','8','10','5','7'),(16,'12','18','30','36','48','54','66','72'),(17,'19','15','18','14','17','13','16','12'),(18,'4','8','11','22','25','50','53','106'),(19,'45','15','18','6','9','3','6','2'),(20,'22','28','14','20','10','16','8','14'),(21,'4','8','6','12','10','20','18','36'),(22,'3','5','7','4','6','8','5','7'),(23,'1','2','6','24','120','720','5040','40320'),(24,'1','9','2','8','3','7','4','6'),(25,'37','44','27','34','17','24','7','14'),(26,'8','3','4','6','2','12','1','24'),(27,'276','272','68','64','16','12','3','-1'),(28,'96','7','24','14','6','28','6/4','56'),(29,'180','171','153','126','90','45','-9','-72'),(30,'24','16','12','48/5','8','48/7','6','48/9');

UNLOCK TABLES;

/*Table structure for table `user` */

DROP TABLE IF EXISTS `user`;

CREATE TABLE `user` (
  `id_user` int(10) NOT NULL AUTO_INCREMENT,
  `username` varchar(20) DEFAULT NULL,
  `password` varchar(200) DEFAULT NULL,
  `role` enum('1','2','3','4') DEFAULT NULL COMMENT '1 = admin , 2 = hrd rec, 3 = Pewawancara , 4 Hrd manager',
  `usercreated` varchar(20) DEFAULT NULL,
  `submit_date` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

/*Data for the table `user` */

LOCK TABLES `user` WRITE;

insert  into `user`(`id_user`,`username`,`password`,`role`,`usercreated`,`submit_date`) values (1,'suryana','$2y$10$VemiLarYnybbsTLZyvE4c.W3lkYak3ERjMYFXis3JouAJjqKa93US','1','2026-01-27 07:12:40','2026-01-27 07:12:40'),(2,'Mala','123','2','2026-01-27 07:12:40','2026-01-27 07:12:40'),(3,'Rizky Faturahman','202cb962ac59075b964b07152d234b70','2','2026-01-27 07:12:40','2026-01-27 07:12:40'),(4,'Shindi','123','3','2026-01-27 07:12:40','2026-01-27 07:12:40');

UNLOCK TABLES;

/*Table structure for table `user_pelamar` */

DROP TABLE IF EXISTS `user_pelamar`;

CREATE TABLE `user_pelamar` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `nama` text DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `active` int(10) DEFAULT NULL,
  `password` varchar(200) DEFAULT NULL,
  `token` varchar(20) DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2056 DEFAULT CHARSET=utf8mb4;

/*Data for the table `user_pelamar` */

LOCK TABLES `user_pelamar` WRITE;

insert  into `user_pelamar`(`id`,`nama`,`email`,`active`,`password`,`token`,`tanggal`) values (1,'suryana saputra','suryana.saputra2002@gmail.com',1,'202cb962ac59075b964b07152d234b70','lGRi','2026-02-03 09:19:52'),(2,'suryana saputra','',0,'202cb962ac59075b964b07152d234b70','WPvg','2026-01-20 05:31:03'),(3,'sur','',0,'202cb962ac59075b964b07152d234b70','FYWs','2026-01-20 05:31:07'),(4,'surrr','sur@gmail.co.id',1,'202cb962ac59075b964b07152d234b70','uqzm','2026-01-20 05:31:05'),(2048,'zahran','zahrankeze12@gmail.com',0,'202cb962ac59075b964b07152d234b70','C8gw','2026-01-20 18:46:31'),(2050,'melinda','kelabuhijau7@gmail.com',1,'202cb962ac59075b964b07152d234b70','sTbE','2026-01-24 11:55:13'),(2052,'sur is back','suryana.invest@gmail.com',1,'202cb962ac59075b964b07152d234b70','P3aO','2026-01-26 20:32:52'),(2055,'sindi siti','suryanasaputra185@gmail.com',1,'202cb962ac59075b964b07152d234b70','HcAq','2026-02-06 15:22:38');

UNLOCK TABLES;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
