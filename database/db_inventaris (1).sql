-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Agu 2024 pada 16.57
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_inventaris`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_barang`
--

CREATE TABLE `tbl_barang` (
  `kode_barang` varchar(8) NOT NULL,
  `nama_barang` varchar(30) NOT NULL,
  `spesifikasi` varchar(35) NOT NULL,
  `lokasi_barang` varchar(40) NOT NULL,
  `kategori` varchar(25) NOT NULL,
  `jumlah_brg` int(11) NOT NULL,
  `kondisi` varchar(20) NOT NULL,
  `jenis_brg` varchar(20) NOT NULL,
  `sumber_dana` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_barang`
--

INSERT INTO `tbl_barang` (`kode_barang`, `nama_barang`, `spesifikasi`, `lokasi_barang`, `kategori`, `jumlah_brg`, `kondisi`, `jenis_brg`, `sumber_dana`) VALUES
('B002', 'Lenovo Fold', 'Warna Biru', '21', 'Elektronics', 15, 'Baru', 'Barang Ekonomi', 'Direksi'),
('B003', 'Lemari Drawer', '5 Rak ', 'Gudang Baru', 'Furniture', 4, 'Bekas', 'Barang Jadi', 'Kas'),
('B004', 'Meja Lipat', 'Mantap', 'Gudang B', 'Furniture', 0, 'Baru', 'Barang Jadi', 'kas'),
('B006', 'TV Jadul', 'Jadul', 'Gudang', 'Elektronics', 0, 'Bekas', 'Barang', 'Kas'),
('B007', 'Meja Panjang', 'Meja', 'Gudang', 'Furniture', 0, 'Baru', 'Barang', 'Kas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_jadwal_pemeliharaan`
--

CREATE TABLE `tbl_jadwal_pemeliharaan` (
  `kode_jadwal` varchar(20) NOT NULL,
  `tgl` date NOT NULL,
  `kode_inventaris` varchar(200) NOT NULL,
  `jenis_inventaris` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_jadwal_pemeliharaan`
--

INSERT INTO `tbl_jadwal_pemeliharaan` (`kode_jadwal`, `tgl`, `kode_inventaris`, `jenis_inventaris`, `status`, `keterangan`) VALUES
('JWL002', '2024-07-15', 'B002', 'Barang', 'Sudah Dilakukan', 'Diubah'),
('JWL003', '2024-07-14', 'B003', 'Barang', 'Terlewat', ''),
('JWL004', '2024-07-15', 'PM001', 'Peralatan & Mesin', 'Terlewat', ''),
('JWL005', '2024-07-16', 'B002', 'Barang', 'Terlewat', ''),
('JWL006', '2024-07-10', 'K001', 'Kendaraan', 'Terlewat', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_keluarbarang`
--

CREATE TABLE `tbl_keluarbarang` (
  `no_transaksi` varchar(100) NOT NULL,
  `kode_barang` varchar(100) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `tgl_keluar` date NOT NULL,
  `penerima` varchar(255) NOT NULL,
  `jumlah_keluar` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_keluarbarang`
--

INSERT INTO `tbl_keluarbarang` (`no_transaksi`, `kode_barang`, `nama_barang`, `tgl_keluar`, `penerima`, `jumlah_keluar`) VALUES
('BRK001', 'B003', 'Lemari Drawer', '2024-08-19', 'Budi', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kendaraan`
--

CREATE TABLE `tbl_kendaraan` (
  `kode` varchar(20) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `spesifikasi` varchar(35) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `kategori` varchar(25) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `kondisi` varchar(20) NOT NULL,
  `merek` varchar(200) DEFAULT NULL,
  `meter_perawatan` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_kendaraan`
--

INSERT INTO `tbl_kendaraan` (`kode`, `nama`, `spesifikasi`, `lokasi`, `kategori`, `jumlah`, `kondisi`, `merek`, `meter_perawatan`) VALUES
('K001', 'Supra X', 'Kecepatan diatas langit', 'lol2', 'Sepeda Motor', 11, 'Baru', 'Honda', 3000),
('K002', 'Vario 125', 'Kecepatan diatas langit', 'Gudang A', 'Motor', 0, 'Baru', 'Honda', 1500),
('K003', 'NMAX', 'Kecepatan diatas langit', '210', 'Motor', 15, 'Bekas', 'Honda', 2000),
('K004', '21', '21', '21', 'Mobil', 21, 'Baru', '21', 4000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kerusakan_inventaris`
--

CREATE TABLE `tbl_kerusakan_inventaris` (
  `kode_kerusakan` varchar(20) NOT NULL,
  `tgl_kerusakan` date NOT NULL,
  `kode_inventaris` varchar(200) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `jenis_inventaris` varchar(100) NOT NULL,
  `lokasi` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_kerusakan_inventaris`
--

INSERT INTO `tbl_kerusakan_inventaris` (`kode_kerusakan`, `tgl_kerusakan`, `kode_inventaris`, `jumlah`, `jenis_inventaris`, `lokasi`) VALUES
('KRS001', '2024-07-07', 'B002', 10, 'Barang', 'Gudang Bawah'),
('KRS002', '2024-07-14', 'B001', 7, 'Barang', 'Bt'),
('KRS003', '2024-07-14', 'PM001', 5, 'Peralatan & Mesin', 'f'),
('KRS004', '2024-07-15', 'B004', 6, 'Barang', 'Gudang Sementara'),
('KRS005', '2024-07-15', 'B005', 12, 'Barang', 'Gudang Aja'),
('KRS006', '2024-07-15', 'B006', 3, 'Barang', 'Gudang Aja'),
('KRS007', '2024-08-17', 'B003', 9, 'Barang', 'i'),
('KRS008', '2024-08-17', 'K002', 10, 'Kendaraan', 'l'),
('KRS009', '2024-08-17', 'B003', 5, 'Barang', 'f'),
('KRS010', '2024-08-17', 'B008', 1, 'Barang', 'd'),
('KRS011', '2024-08-17', 'PM004', 2, 'Peralatan & Mesin', '3'),
('KRS012', '2024-08-17', 'K004', 10, 'Kendaraan', '12'),
('KRS013', '2024-08-17', 'B008', 5, 'Barang', 'tes'),
('KRS014', '2024-08-17', 'PM004', 10, 'Peralatan & Mesin', 'tes 2');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_masukbarang`
--

CREATE TABLE `tbl_masukbarang` (
  `id_masukbarang` varchar(11) NOT NULL,
  `kode_barang` varchar(8) NOT NULL,
  `nama_barang` varchar(30) NOT NULL,
  `tgl_masuk` date NOT NULL,
  `jumlah_masuk` int(11) NOT NULL,
  `kode_supplier` varchar(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_masukbarang`
--

INSERT INTO `tbl_masukbarang` (`id_masukbarang`, `kode_barang`, `nama_barang`, `tgl_masuk`, `jumlah_masuk`, `kode_supplier`) VALUES
('BMSK003', 'B003', 'Lemari Drawer', '2023-02-07', 9, 'SP003'),
('BMSK005', 'B003', 'Lemari Drawer', '2024-07-14', 100, 'SP001'),
('BMSK008', 'B002', 'Lenovo Fold', '2023-02-07', 15, 'SP004'),
('BMSK009', 'B004', 'Meja Lipat', '2024-07-15', 15, 'SP003'),
('BMSK010', 'B006', 'TV Jadul', '2024-07-15', 12, 'SP002'),
('BMSK011', 'B008', 'test', '2024-08-17', 5, 'SP002');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_mutasi_inventaris`
--

CREATE TABLE `tbl_mutasi_inventaris` (
  `kode_mutasi` varchar(10) NOT NULL,
  `tgl_mutasi` date NOT NULL,
  `kode_inventaris` varchar(10) NOT NULL,
  `jenis_inventaris` varchar(200) NOT NULL,
  `lokasi_lama` varchar(200) NOT NULL,
  `lokasi_baru` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_mutasi_inventaris`
--

INSERT INTO `tbl_mutasi_inventaris` (`kode_mutasi`, `tgl_mutasi`, `kode_inventaris`, `jenis_inventaris`, `lokasi_lama`, `lokasi_baru`) VALUES
('MTS003', '2024-07-14', 'B003', 'Barang', 'Gudang Lama', 'Gudang Baru'),
('MTS006', '2024-07-14', 'PM001', 'Peralatan & Mesin', 'Gudang 3', 'Gudang 4'),
('MTS007', '2024-07-14', 'K002', 'Kendaraan', 'Gudang 2', 'Gudang A');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_peralatan_mesin`
--

CREATE TABLE `tbl_peralatan_mesin` (
  `kode` varchar(20) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `spesifikasi` varchar(35) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `kondisi` varchar(20) NOT NULL,
  `merek` varchar(200) DEFAULT NULL,
  `tgl_perawatan` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_peralatan_mesin`
--

INSERT INTO `tbl_peralatan_mesin` (`kode`, `nama`, `spesifikasi`, `lokasi`, `kategori`, `jumlah`, `kondisi`, `merek`, `tgl_perawatan`) VALUES
('PM001', 'Braille Printer', 'Kecepatan cetak tinggi', 'Gudang 4', 'Alat Bantu Visual', 4, 'Baru', 'BraillePro 5', '2024-08-17'),
('PM002', 'Braille Printer 2', 'Kecepatan cetak tinggi', 'Gudang 3', 'Alat Bantu Visual', 9, 'Baru', 'BraillePro 5', '2024-08-20'),
('PM003', 'Braille Printer 3', 'Kecepatan cetak tinggi', 'Gudang 3', 'Alat Bantu Visual', 9, 'Bekas', 'BraillePro 5', '2024-08-19'),
('PM004', 'test', 'test', 'test', 'Alat Bantu Mobilitas', 3, 'Baru', 'test', '2024-09-01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pinjam`
--

CREATE TABLE `tbl_pinjam` (
  `nomor_pinjam` varchar(8) NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `kode_barang` varchar(8) NOT NULL,
  `nama_barang` varchar(30) NOT NULL,
  `jumlah_pinjam` int(11) NOT NULL,
  `peminjam` varchar(35) NOT NULL,
  `tgl_kembali` date NOT NULL,
  `keterangan` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_pinjam`
--

INSERT INTO `tbl_pinjam` (`nomor_pinjam`, `tgl_pinjam`, `kode_barang`, `nama_barang`, `jumlah_pinjam`, `peminjam`, `tgl_kembali`, `keterangan`) VALUES
('PMJN001', '2024-08-19', 'B003', 'Lemari Drawer', 1, 'Budi', '2024-08-20', 'Sedang dipinjam');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_stok`
--

CREATE TABLE `tbl_stok` (
  `kode_barang` varchar(8) NOT NULL,
  `nama_barang` varchar(30) NOT NULL,
  `jml_barangmasuk` int(11) NOT NULL,
  `jml_barangkeluar` int(11) NOT NULL,
  `total_barang` int(10) UNSIGNED NOT NULL,
  `keterangan` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_stok`
--

INSERT INTO `tbl_stok` (`kode_barang`, `nama_barang`, `jml_barangmasuk`, `jml_barangkeluar`, `total_barang`, `keterangan`) VALUES
('B002', 'Lenovo Fold', 80, 5, 15, '-'),
('B003', 'Lemari Drawer', 109, 22, 4, '-'),
('B004', 'Meja Lipat', 15, 6, 9, 'okeh'),
('B006', 'TV Jadul', 2, 8, 2, 'oke'),
('B007', 'Meja Panjang', 1, 0, 1, 'Bagus');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_supplier`
--

CREATE TABLE `tbl_supplier` (
  `kode_supplier` varchar(5) NOT NULL,
  `nama_supplier` varchar(35) NOT NULL,
  `alamat_supplier` varchar(50) NOT NULL,
  `telp_supplier` varchar(25) NOT NULL,
  `kota_supplier` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci ROW_FORMAT=COMPACT;

--
-- Dumping data untuk tabel `tbl_supplier`
--

INSERT INTO `tbl_supplier` (`kode_supplier`, `nama_supplier`, `alamat_supplier`, `telp_supplier`, `kota_supplier`) VALUES
('SP002', 'Electronics Best', 'Jl. Gajah Mada No 55', '02518356341', 'Jakarta'),
('SP003', 'Furniture Indonesia', 'Jl. raya tamrin no.41', '02513534764', 'Jakarta'),
('SP004', 'Syihab', 'Jl. A Yani', '08999999999', 'Banjarbaru');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` varchar(8) NOT NULL,
  `username` varchar(35) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `username`, `password`) VALUES
('001', 'admin', '4QrcOUm6Wau+VuBX8g+IPg==');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD PRIMARY KEY (`kode_barang`);

--
-- Indeks untuk tabel `tbl_jadwal_pemeliharaan`
--
ALTER TABLE `tbl_jadwal_pemeliharaan`
  ADD PRIMARY KEY (`kode_jadwal`);

--
-- Indeks untuk tabel `tbl_kendaraan`
--
ALTER TABLE `tbl_kendaraan`
  ADD PRIMARY KEY (`kode`);

--
-- Indeks untuk tabel `tbl_kerusakan_inventaris`
--
ALTER TABLE `tbl_kerusakan_inventaris`
  ADD PRIMARY KEY (`kode_kerusakan`);

--
-- Indeks untuk tabel `tbl_masukbarang`
--
ALTER TABLE `tbl_masukbarang`
  ADD PRIMARY KEY (`id_masukbarang`);

--
-- Indeks untuk tabel `tbl_mutasi_inventaris`
--
ALTER TABLE `tbl_mutasi_inventaris`
  ADD PRIMARY KEY (`kode_mutasi`);

--
-- Indeks untuk tabel `tbl_peralatan_mesin`
--
ALTER TABLE `tbl_peralatan_mesin`
  ADD PRIMARY KEY (`kode`);

--
-- Indeks untuk tabel `tbl_pinjam`
--
ALTER TABLE `tbl_pinjam`
  ADD PRIMARY KEY (`nomor_pinjam`);

--
-- Indeks untuk tabel `tbl_stok`
--
ALTER TABLE `tbl_stok`
  ADD PRIMARY KEY (`kode_barang`);

--
-- Indeks untuk tabel `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  ADD PRIMARY KEY (`kode_supplier`);

--
-- Indeks untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
