-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Agu 2025 pada 10.26
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bioskop`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `film`
--

CREATE TABLE `film` (
  `ID_Film` varchar(10) NOT NULL,
  `Judul` varchar(50) NOT NULL,
  `Genre` set('Aksi','Petualangan','Komedi','Drama','Romantis','Horor','Fantasi','Animasi','Thriller','Fiksi Ilmiah') NOT NULL,
  `Durasi` int(4) NOT NULL,
  `Sinopsis` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 COLLATE=armscii8_general_ci;

--
-- Dumping data untuk tabel `film`
--

INSERT INTO `film` (`ID_Film`, `Judul`, `Genre`, `Durasi`, `Sinopsis`) VALUES
('FLM001', 'Oppenheimer', 'Thriller', 180, 'Selama Perang Dunia II, Letnan Jenderal Leslie Groves Jr. menunjuk fisikawan J. Robert Oppenheimer untuk mengerjakan Proyek Manhattan yang sangat rahasia. Oppenheimer dan tim ilmuwan menghabiskan waktu bertahun-tahun mengembangkan dan merancang bom atom. Karya mereka membuahkan hasil pada 16 Juli 1945, saat mereka menyaksikan ledakan nuklir pertama di dunia, yang selamanya mengubah jalannya sejarah.'),
('FLM002', 'Barbie', 'Komedi,Fantasi', 114, 'Barbie dan Ken menikmati hidup mereka di dunia Barbie Land yang penuh warna dan tampak sempurna. Namun, ketika mereka mendapat kesempatan untuk pergi ke dunia nyata, mereka segera menemukan suka duka hidup di antara manusia'),
('FLM003', 'Scary Movie', 'Komedi,Horor', 88, 'Melawan anggapan tentang selera yang baik, Scary Movie mengungguli parodi budaya pop dengan serangan tanpa batas terhadap gambar-gambar terpopuler dan momen-momen yang dibicarakan dari film, televisi, dan iklan terkini. Film ini dengan berani melontarkan sindiran pedas terhadap adegan-adegan klasik dari Scream, The Sixth Sense, The Matrix, I Know What You Did Last Summer, dan The Blair Witch Project, lalu melanjutkan dengan mengejek segudang klise film remaja, apa pun genrenya'),
('FLM004', 'The Fantastic Four: First Steps', 'Aksi', 115, 'Film The Fantastic Four: First Steps membawa penonton ke semesta Marvel yang berbeda, tepatnya di Earth-828, di mana empat tokoh utama,Reed Richards, Sue Storm, Ben Grimm, dan Johnny Storm, telah dikenal sebagai tim superhero legendaris, Fantastic Four. Dengan latar visual bergaya retro-futuristik ala tahun 1960-an, film ini menampilkan kehidupan para pahlawan setelah mereka memperoleh kekuatan super akibat paparan sinar kosmik.\r\n\r\n\r\nNamun kedamaian terusik oleh ancaman kosmik yang membahayakan seluruh umat manusia. Ketika makhluk luar angkasa misterius datang membawa pesan kehancuran, tim Fantastic Four harus mengambil keputusan besar dan menghadapi tantangan yang menguji kekuatan, ikatan keluarga, serta tanggung jawab moral mereka sebagai pelindung Bumi.'),
('FLM005', 'Superman', 'Aksi,Fiksi Ilmiah', 130, 'Ketika Superman terlibat dalam konflik di dalam dan luar negeri, tindakannya dipertanyakan, memberi miliarder teknologi Lex Luthor kesempatan untuk menyingkirkan Manusia Baja untuk selamanya. Akankah reporter pemberani Lois Lane dan sahabat berkaki empat Superman, Krypto, dapat menolongnya sebelum terlambat?'),
('FLM006', 'Back To The Future', 'Komedi,Fiksi Ilmiah', 88, 'Dalam film fiksi ilmiah klasik tahun 1980-an ini, remaja California dari kota kecil, Marty McFly (Michael J. Fox), terlempar kembali ke tahun 1950-an ketika sebuah eksperimen yang dilakukan oleh teman ilmuwannya yang eksentrik, Doc Brown (Christopher Lloyd), menjadi kacau. Dalam perjalanan waktu dengan mobil DeLorean yang dimodifikasi, Marty bertemu dengan versi muda orang tuanya (Crispin Glover, Lea Thompson), dan harus memastikan mereka jatuh cinta atau ia akan lenyap. Yang lebih menakutkan lagi, Marty harus kembali ke zamannya sendiri dan menyelamatkan nyawa Doc Brown.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `ID_Jadwal` varchar(10) NOT NULL,
  `ID_Film` varchar(6) DEFAULT NULL,
  `ID_Studio` varchar(10) NOT NULL,
  `Tanggal_tayang` date NOT NULL,
  `Jam_tayang` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 COLLATE=armscii8_general_ci;

--
-- Dumping data untuk tabel `jadwal`
--

INSERT INTO `jadwal` (`ID_Jadwal`, `ID_Film`, `ID_Studio`, `Tanggal_tayang`, `Jam_tayang`) VALUES
('JWL111', 'FLM001', 'STD001', '2025-08-13', '13:05:00'),
('JWL112', 'FLM001', 'STD001', '2025-08-13', '16:05:00'),
('JWL113', 'FLM001', 'STD001', '2025-08-13', '21:05:00'),
('JWL121', 'FLM001', 'STD002', '2025-08-13', '15:05:00'),
('JWL211', 'FLM002', 'STD001', '2025-08-13', '14:05:00'),
('JWL212', 'FLM002', 'STD001', '2025-08-13', '17:05:00'),
('JWL213', 'FLM002', 'STD001', '2025-08-13', '20:05:00'),
('JWL221', 'FLM002', 'STD002', '2025-08-13', '14:05:00'),
('JWL311', 'FLM003', 'STD001', '2025-08-13', '09:05:00'),
('JWL312', 'FLM003', 'STD001', '2025-08-13', '11:05:00'),
('JWL313', 'FLM003', 'STD001', '2025-08-13', '19:05:00'),
('JWL321', 'FLM003', 'STD002', '2025-08-13', '13:05:00'),
('JWL411', 'FLM004', 'STD001', '2025-08-13', '10:05:00'),
('JWL412', 'FLM004', 'STD001', '2025-08-13', '12:05:00'),
('JWL413', 'FLM004', 'STD001', '2025-08-13', '18:05:00'),
('JWL421', 'FLM004', 'STD002', '2025-08-13', '17:05:00'),
('JWL511', 'FLM005', 'STD001', '2025-08-13', '13:05:00'),
('JWL512', 'FLM005', 'STD001', '2025-08-13', '16:05:00'),
('JWL513', 'FLM005', 'STD001', '2025-08-13', '21:05:00'),
('JWL521', 'FLM005', 'STD002', '2025-08-13', '15:05:00'),
('JWL611', 'FLM006', 'STD001', '2025-08-13', '08:05:00'),
('JWL612', 'FLM006', 'STD001', '2025-08-13', '18:05:00'),
('JWL613', 'FLM006', 'STD001', '2025-08-13', '22:05:00'),
('JWL621', 'FLM006', 'STD002', '2025-08-13', '09:05:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kursi`
--

CREATE TABLE `kursi` (
  `ID_Kursi` varchar(10) NOT NULL,
  `Nomor_kursi` int(2) NOT NULL,
  `Baris_kursi` varchar(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 COLLATE=armscii8_general_ci;

--
-- Dumping data untuk tabel `kursi`
--

INSERT INTO `kursi` (`ID_Kursi`, `Nomor_kursi`, `Baris_kursi`) VALUES
('KRS001', 1, 'A'),
('KRS002', 2, 'A'),
('KRS003', 3, 'A'),
('KRS004', 4, 'A'),
('KRS005', 5, 'A'),
('KRS101', 1, 'B'),
('KRS102', 2, 'B'),
('KRS103', 3, 'B'),
('KRS104', 4, 'B'),
('KRS105', 5, 'B'),
('KRS201', 1, 'C'),
('KRS202', 2, 'C'),
('KRS203', 3, 'C'),
('KRS204', 4, 'C'),
('KRS205', 5, 'C'),
('KRS301', 1, 'D'),
('KRS302', 2, 'D'),
('KRS303', 3, 'D'),
('KRS304', 4, 'D'),
('KRS305', 5, 'D'),
('KRS401', 1, 'E'),
('KRS402', 2, 'E'),
('KRS403', 3, 'E'),
('KRS404', 4, 'E'),
('KRS405', 5, 'E');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `ID_Pelanggan` varchar(10) NOT NULL,
  `Nama_pelanggan` varchar(30) NOT NULL,
  `Password` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`ID_Pelanggan`, `Nama_pelanggan`, `Password`) VALUES
('PLG001', 'Andhika Faqih', 'dika123');

-- --------------------------------------------------------

--
-- Struktur dari tabel `petugas`
--

CREATE TABLE `petugas` (
  `ID_Petugas` varchar(10) NOT NULL,
  `Nama_petugas` varchar(30) NOT NULL,
  `Tugas` enum('Manajer','Kasir','Tiket checker','Teknisi','Security') NOT NULL,
  `Jadwal_kerja` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 COLLATE=armscii8_general_ci;

--
-- Dumping data untuk tabel `petugas`
--

INSERT INTO `petugas` (`ID_Petugas`, `Nama_petugas`, `Tugas`, `Jadwal_kerja`) VALUES
('PTG001', 'Galih Ramadhan', 'Manajer', '2025-08-14'),
('PTG002', 'Intan Permatasari', 'Kasir', '2025-08-14'),
('PTG003', 'Fajar Nugroho', 'Teknisi', '2025-08-14'),
('PTG004', 'Melati Anggraini', 'Tiket checker', '2025-08-14'),
('PTG005', 'Rafi Kurniawan', 'Security', '2025-08-14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `studio`
--

CREATE TABLE `studio` (
  `ID_Studio` varchar(10) NOT NULL,
  `Nomor_studio` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=armscii8 COLLATE=armscii8_general_ci;

--
-- Dumping data untuk tabel `studio`
--

INSERT INTO `studio` (`ID_Studio`, `Nomor_studio`) VALUES
('STD001', 1),
('STD002', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tiket`
--

CREATE TABLE `tiket` (
  `ID_Tiket` varchar(25) NOT NULL,
  `ID_Pelanggan` varchar(10) NOT NULL,
  `ID_Film` varchar(10) NOT NULL,
  `ID_Jadwal` varchar(10) NOT NULL,
  `ID_Kursi` varchar(10) NOT NULL,
  `ID_Petugas` varchar(10) NOT NULL,
  `Kode_pesanan` varchar(15) NOT NULL,
  `Harga` int(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tiket`
--

INSERT INTO `tiket` (`ID_Tiket`, `ID_Pelanggan`, `ID_Film`, `ID_Jadwal`, `ID_Kursi`, `ID_Petugas`, `Kode_pesanan`, `Harga`) VALUES
('TIX68950C6ABDA8D', 'PLG001', 'FLM003', 'JWL216', 'KRS003', 'PTG002', 'ORD-2DB3A931', 30000),
('TIX68950C6ABE488', 'PLG001', 'FLM003', 'JWL216', 'KRS103', 'PTG002', 'ORD-2DB3A931', 30000),
('TIX68950C6ABE5C2', 'PLG001', 'FLM003', 'JWL216', 'KRS203', 'PTG002', 'ORD-2DB3A931', 30000),
('TIX68950C6ABE709', 'PLG001', 'FLM003', 'JWL216', 'KRS303', 'PTG002', 'ORD-2DB3A931', 30000),
('TIX68950C6ABE853', 'PLG001', 'FLM003', 'JWL216', 'KRS403', 'PTG002', 'ORD-2DB3A931', 30000),
('TIX68950FE6183B4', 'PLG001', 'FLM001', 'JWL015', 'KRS002', 'PTG002', 'ORD-9040DC2F', 30000),
('TIX68950FE618E4A', 'PLG001', 'FLM001', 'JWL015', 'KRS103', 'PTG002', 'ORD-9040DC2F', 30000),
('TIX68950FE618FD7', 'PLG001', 'FLM001', 'JWL015', 'KRS204', 'PTG002', 'ORD-9040DC2F', 30000),
('TIX689512939C4CC', 'PLG001', 'FLM002', 'JWL116', 'KRS202', 'PTG002', 'ORD-D00DC0C1', 30000),
('TIX6895708E68893', 'PLG001', 'FLM003', 'JWL213', 'KRS202', 'PTG002', 'ORD-1DC6EB9D', 30000),
('TIX6895708E68AFB', 'PLG001', 'FLM003', 'JWL213', 'KRS302', 'PTG002', 'ORD-1DC6EB9D', 30000),
('TIX689573A593B8A', 'PLG001', 'FLM006', 'JWL613', 'KRS102', 'PTG002', 'ORD-0301FBDE', 30000),
('TIX689573A59481A', 'PLG001', 'FLM006', 'JWL613', 'KRS105', 'PTG002', 'ORD-0301FBDE', 30000),
('TIX689573A594A0F', 'PLG001', 'FLM006', 'JWL613', 'KRS203', 'PTG002', 'ORD-0301FBDE', 30000),
('TIX6895743B567AA', 'PLG001', 'FLM002', 'JWL221', 'KRS001', 'PTG002', 'ORD-76629101', 30000),
('TIX6895743B56F25', 'PLG001', 'FLM002', 'JWL221', 'KRS101', 'PTG002', 'ORD-76629101', 30000);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `film`
--
ALTER TABLE `film`
  ADD PRIMARY KEY (`ID_Film`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`ID_Jadwal`),
  ADD KEY `fk_jadwal_studio` (`ID_Studio`),
  ADD KEY `ID_Film` (`ID_Film`);

--
-- Indeks untuk tabel `kursi`
--
ALTER TABLE `kursi`
  ADD PRIMARY KEY (`ID_Kursi`);

--
-- Indeks untuk tabel `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`ID_Petugas`);

--
-- Indeks untuk tabel `studio`
--
ALTER TABLE `studio`
  ADD PRIMARY KEY (`ID_Studio`);

--
-- Indeks untuk tabel `tiket`
--
ALTER TABLE `tiket`
  ADD PRIMARY KEY (`ID_Tiket`),
  ADD KEY `fk_tiket_pelanggan` (`ID_Pelanggan`),
  ADD KEY `fk_tiket_film` (`ID_Film`),
  ADD KEY `fk_tiket_jadwal` (`ID_Jadwal`),
  ADD KEY `fk_tiket_kursi` (`ID_Kursi`);

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `fk_jadwal_studio` FOREIGN KEY (`ID_Studio`) REFERENCES `studio` (`ID_Studio`),
  ADD CONSTRAINT `jadwal_ibfk_1` FOREIGN KEY (`ID_Film`) REFERENCES `film` (`ID_Film`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
