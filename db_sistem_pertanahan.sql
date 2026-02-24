-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Feb 2026 pada 19.02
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
-- Database: `db_sistem_pertanahan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen_pertanahan`
--

CREATE TABLE `dokumen_pertanahan` (
  `id_dokumen` int(11) NOT NULL,
  `nomor_surat` varchar(50) NOT NULL,
  `jenis_surat` enum('SKKT','SKTS') NOT NULL COMMENT 'SKKT: Kepemilikan, SKTS: Tidak Sengketa',
  `nama_pemilik` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `pekerjaan` varchar(50) NOT NULL,
  `alamat` text NOT NULL,
  `no_persil` varchar(20) NOT NULL,
  `no_kohir` varchar(20) NOT NULL,
  `luas_tanah` decimal(10,2) NOT NULL,
  `nop` varchar(30) NOT NULL,
  `nama_pembeli` varchar(100) NOT NULL,
  `batas_utara` varchar(100) NOT NULL,
  `batas_timur` varchar(100) NOT NULL,
  `batas_selatan` varchar(100) NOT NULL,
  `batas_barat` varchar(100) NOT NULL,
  `tanggal_surat` date NOT NULL,
  `dibuat_oleh` int(11) NOT NULL,
  `disahkan_oleh` int(11) DEFAULT NULL,
  `status` enum('pending','disahkan','ditolak') DEFAULT 'pending',
  `hash_dokumen` varchar(64) DEFAULT NULL COMMENT 'Nilai SHA-256 dari gabungan seluruh teks dokumen',
  `digital_signature` text DEFAULT NULL COMMENT 'Nilai hash yang sudah dienkripsi RSA oleh Kades',
  `qr_code_path` varchar(255) DEFAULT NULL COMMENT 'Lokasi file gambar QR Code di server',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `dokumen_pertanahan`
--

INSERT INTO `dokumen_pertanahan` (`id_dokumen`, `nomor_surat`, `jenis_surat`, `nama_pemilik`, `tempat_lahir`, `tgl_lahir`, `pekerjaan`, `alamat`, `no_persil`, `no_kohir`, `luas_tanah`, `nop`, `nama_pembeli`, `batas_utara`, `batas_timur`, `batas_selatan`, `batas_barat`, `tanggal_surat`, `dibuat_oleh`, `disahkan_oleh`, `status`, `hash_dokumen`, `digital_signature`, `qr_code_path`, `created_at`, `updated_at`) VALUES
(1, '123', '', 'grdg palsu', 'saf', '0000-00-00', 'dwa', 'sd', 'ad', 'ds', 0.04, 'sd', 'sd', 'sd', 'sd', 'sd', 'sd', '2026-02-23', 1, 2, 'disahkan', '3b984ecc113f70fc301f562b3b7fb937f962fbf97b879df528712578e9edca93', 'kbToFrBgWkqXnFjc1sovdXc4LeDaEqveBUdNs0Lolady2CF0JRMNO9Q9RdH/wCeNSfvbN9vPq+xqEAWHYGW9dSrkMbfVbn6Z/mLNDR4fHePXqprT/WJNYSrkmgBz+lBJgU+3wGwd7MEyKbhIUyecTtkXnR5Cgwi3vWf0dw8I5iuV43ZHWme3tzIB2DcJGy4FfeE6ARYIrzGWmyi82fTClatcjaepFgr6YmwAO2EPmAbzGBSbTh6T5L/oh63vhaWcOnF5Da3At2Uil+0OvBQ/oCoV3ARW4pK9BcQ3b0YZ9AQ6GGne7GiU4/u8b6bJguz1NSKa8ZDOASn/0GBQpmABQQ==', 'storage/qr_codes/qr_dokumen_1.png', '2026-02-23 15:05:13', '2026-02-24 15:57:40'),
(2, '123', '', 'ad', 'sd', '0000-00-00', 'sd', 'sd', 'sds', 'sd', 0.00, 'sd', 'ds', 'ds', 'sd', 's', 'sd', '2026-02-23', 1, 2, 'disahkan', 'd50aa25193c7aa0586d835460820dbecd3c79258c5a1a2a196d3f2a111a529b1', 'DjcBu1eYSSI0nR4KgUDhutJ+kAFPCpmiiZE6F3feS1UQx57J3PNAQWlEJIsMxAa/0A7Vvk77qj4/kHyCBhjFLVtfHX6cXdPFl3AxvaLoJKWUvOd/EdD65QjnbIf65+qL2Ke8Zh3hL8De6RRXxKkbzefFGmEUYGWLwTleEXKPI7AY10OmYQZlS/6WIwK4NF2hy7MBpFSNl+KLZuXodVWgear/maulY4T+SSPGo2kqfLFpYXF4X8f1nOfHaRV9ncc/xL+K6WIUpPpzDP1Z9FpQJwXMre9bAPN9zYu4CiFAFq04WRDjy9NEeAG+z4Bw3bsEtSoAfwgOfN9UsBYdZoe6PQ==', 'storage/qr_codes/qr_dokumen_2.png', '2026-02-23 15:25:54', '2026-02-23 15:26:10'),
(3, '3', '', 'sdf', 'sf', '0000-00-00', 'sdf', 'sdf', 'sdf', 'df', 0.00, 'df', 'fd', 'df', 'df', 'df', 'df', '2026-02-24', 1, 2, 'disahkan', 'f1c2c16d9d35bcd272c639016acb8318e812caee23cd349f8282706f0cc8c7e7', 'FV42NLXR70sGmPeKi04dy049+wNhZxs/dedU5s+l72pa4+bvw4cgP03l27A3CL6ixDES5gm3yKKoRgtZSq4uVO37iE+vcaeX9H9na+RFhl4R7ymjDBtajQ30DfEXJUASodmZBc6nVtQVEzlS0Q7DQjiJTz7bgUwoNjDjRuZ20zMJJoakqtFbU9tUPHk4glkqr02zRJgPRLzRizBF/gIywUZQ76k7sCLn6oLk1BjkzJl+sUk8S117cV6HdurX8A1cpAzdbcEwpygXqd8ADU2VGC1uFVSw1ssj0uJ+EfqU8dOIGieopvSizX/HOQ3hCGq7HtFo6vzU0rsWuFQZrCZ78A==', 'storage/qr_codes/qr_dokumen_3.png', '2026-02-24 15:42:30', '2026-02-24 15:42:47'),
(4, 'as/SKKT/DP/II/2026', '', 'sa', 'as', '0213-02-13', 'sd', 'sd', 'sd', 'sd', 0.00, 'sd', 'sd', 'sd', 'sd', 'sd', 'sd', '2026-02-24', 1, 2, 'disahkan', '3bcf89dd34baa638c07387b01589940b381398727d2a34f33f5aa0cb0a5e9e38', 'a2ZNrrRXuV89r7v/1kWwIVjrMbOMRroxMF4zC2MGcrttA7NWzXx0erNawLAzMxySwm9IhmX0wd7TbWt9Mld/yHoln3xlIRWZ6CURsD9WUTqE8CTmeV32NVrmYGAUR5lZzhe4nSSqJBjyUsNMI+Tpun8OhghQeCOreOQ30c5DlKG4iGB8M1SUrnx03NE5GVgBnfBHXm5avGK9ifiLxfo4yiYdbDNeqgwuZcZjs+1kTgcZv5WHyA0AoTo/QXvdemIi3UmC7YiByubXdyfXlgnJdeYrbhOWGJe95xX3bb2BUPr20SoxVXuCcxkXXkR54IYPKR+ITbiKjuTToUJGv41toA==', 'storage/qr_codes/qr_dokumen_4.png', '2026-02-24 17:30:48', '2026-02-24 17:31:06'),
(5, 'asd/SKKT/DP/II/2026', '', 'sdfgsdgsdgsd', 'sdf', '0023-12-31', 'sdf', 'sdf', '324', '234', 43.00, '234', 'sdf', 'df', 'sdf', 'sdf', 'sdf', '2026-02-24', 1, 2, 'disahkan', '3dc1505b7f717956fadbd5d988de36ae871bbfde73e322adcbb88a0ddf256306', 'J8OKAjFYwGYZeKiCI0JaiqCvto1uytyR2BkH16ZkESAGycRcDCg/bX1HbxdPWp6Ln3NPvE5OFeTpbqpX3nCWcm+43so3rMzR5v23A/gNhaIfv0UmYuXsXib3u34RtQmuAVmgHy3ZdLz3Ge7nRLpKLyf25Vs/ApJqE0HazQK9/72AKO1yYdbX5G0faYGzRwKkRvGcJnlTW/MkO0NBAKdBPeEWcn6i4VbYp23245eM/wrQKNG5fk6EoV+M0vYOn3wRxGAqlZ85uNzPvziCHEAUKOTSHCZVxjU+/XEXgy7LxKZCLlylMKBRO330qJLdXqctyREHw2GFIe1waRfuzwTVuA==', 'storage/qr_codes/qr_dokumen_5.png', '2026-02-24 17:31:54', '2026-02-24 17:32:21'),
(6, 'sa/SKKT/DP/II/2026', '', 'sa', 'sa', '0003-03-12', 'as', '123', '123', '123', 123.00, '123', '312', '123', '123', '32', '123', '2026-02-24', 1, 2, 'disahkan', '7066d7ec264489dd83c04e2317377c3c8dfb8319ce988c05aa42c62b92ac4194', 'fHWW8K+U8CuFOvU4jxc1sD7oUyPXxlNwN8Nnx5NES92QsxBkM7AL7DsmXCULL2J7Nvy2NFZAsoJoomRnridye/5DQ5rroLWy9tJq3VE0WU12/N85eIDX4o2Rd3xiy9/qKs2lCB1PdZmUsbgcWvlPmMbvUJ5BpQiT24O4Th5V2BUZBJ8/t+6zYJlquPa76nPWdyO8xWYkhRWoDfR9xA2ZRx1EylyrjsSIxaRzdpX4t4vXRoGF+xI0GyiI26BBNTXY74clK9MM0Fz5nB71G5ydat2Mu0QUaBR6Ln3T41Ox8Jwi5fsBfDybcinlFgE5A1eFUZcbA8Xqy78bJMEsn7rNMg==', 'storage/qr_codes/qr_dokumen_6.png', '2026-02-24 17:43:42', '2026-02-24 17:44:37'),
(7, 'sa/SKTS/DP/II/2026', '', 'as3123', 'da', '0003-01-31', '34', '234', '34', '34', 34.00, '34', '12', '34', '43', '34', '34', '2026-02-24', 1, NULL, 'pending', NULL, NULL, NULL, '2026-02-24 17:54:43', '2026-02-24 17:54:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('staff','kades') NOT NULL,
  `public_key` text DEFAULT NULL,
  `private_key` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `role`, `public_key`, `private_key`, `created_at`) VALUES
(1, 'Staff Admin Desa', 'staff', '123456', 'staff', NULL, NULL, '2026-02-17 16:30:00'),
(2, 'B A S I R, SE', 'kades', '123456', 'kades', '-----BEGIN PUBLIC KEY-----\nMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAkvrL1uDAaLiVywrGoNtW\nN/v0/e0mANFhGKKBI3OZGVFlLj1w7AvYT0Sj+f9oZiZN3Ix4oZbLmv/H/+FvwUY+\nOnYL+b832sH6czPkgxhaWDSHf55rMBkgJfeK3U5vDjXpwYpGQDPvspe/p+iLyaCR\njGKbPT1nFMOspu0lTeZxKbNEwzmL8Vy/D7XNqRewW6A3QXVZqEGVkgb9JQUjqk3K\nsKBxfDc2ZTJHAImy2PXX2zppXE6Qrr1EaUdpSQlDDXEFDxRTnXZOvWhB1ef/TmwQ\nXLnXM/CGP+turopc+hKK5h9XS+YhpJptU7AYd2TEhA+tfsNhaH4Bnob7EHeujZhs\nwQIDAQAB\n-----END PUBLIC KEY-----\n', '-----BEGIN PRIVATE KEY-----\nMIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCS+svW4MBouJXL\nCsag21Y3+/T97SYA0WEYooEjc5kZUWUuPXDsC9hPRKP5/2hmJk3cjHihlsua/8f/\n4W/BRj46dgv5vzfawfpzM+SDGFpYNId/nmswGSAl94rdTm8ONenBikZAM++yl7+n\n6IvJoJGMYps9PWcUw6ym7SVN5nEps0TDOYvxXL8Ptc2pF7BboDdBdVmoQZWSBv0l\nBSOqTcqwoHF8NzZlMkcAibLY9dfbOmlcTpCuvURpR2lJCUMNcQUPFFOddk69aEHV\n5/9ObBBcudcz8IY/626uilz6EormH1dL5iGkmm1TsBh3ZMSED61+w2FofgGehvsQ\nd66NmGzBAgMBAAECggEAEI3x5o5i7YiYyok4rQZ3VA/rXKxYwu/STVmETQ9ol4rs\n6APgk52T6/2xsGc9hX/b9jLWJXEcFqWni6EDGtREDwabu7H3YwrFIDOgkcls55Fn\nD48yyHSUA+K5P8rlREb7QKLH3dRbs5RW8F0HXZrZueOjU4b2dMbDS/va30bMySLt\npTNOnLe7d+cGgNfDuxRPA5aMwJQLgmy5mO9KVI4YA7PtcSmClyp8toDplXDVHU0+\ntuG/tWLdvswg6DYGkguPfLqtbl7LhpX2G8G+tFrnW7jkIJYHXd/Gq2BMJq3HZmNh\nhZUkWyIsDHw0J7LEwbdRPCwUq9iSNe1obETRAIgHSQKBgQDLgCWpc3+Riv0U8P+9\n5134ZGBtIWoGKKfwulrzTS0WXBsZ+vqRsoYmEUwzqQbQkjzNRuLjSNOXfwdWvlnK\nOsZbzWVCuViHKsJeJEXGg0gRWlZ6zjrIhU7J537FouEc8KM+jxPr3tDLhfqCEI8c\n39kC4yVV7Pzrk4pYhyzRL2Nf/QKBgQC45dJBwqRzOSJHAPMc7UKtA9X7oEDMLJ5t\nhM0RsYtvBtHGPTYP/uqg6KnsxJSlpxGNBxBXTA4n1lSLbdDKekJs5qymavd6Siof\nWwE//IXk32LUHjERyE5ZYAaPupeUn25DDM7QO8ouPXGXB4QEQiZMbmHKoYYc6Oz7\nQyQmp6TRFQKBgQDKd3EBKrydXZ93GmAX3P4NiDC34yrNfd25EHA06XAWcwUz0BVE\nqE33yfX64Ay7rwN3aTOL1oVOkUAH+dLz9Y4tACnjPOzrbot7hrM1UqB9Q1gPTugF\nYTyGfSAQGoHGfVSthUTYxBMQqvgWN8trevs6eCxJVUQ+TcizU6ovZeqFMQKBgB7g\n+uFSoWZA13GmPfPJyAXfCyCP3eJ7XSYLNLhMv22WZPhHhrzbJNIkqSRKnEyh/zNf\nR6JcqEyM5ee3OlRmYKuRRqowWQ5KToiYCThncvELQZUNScKfgj445D+iuOfwTFjU\nTcHHCnf4ePzxG2Iergi7sodFvIEdgV5hEyuFeegVAoGAenE3c0dP/9LGy8IjFtuJ\nIhoQ7KwLXYcl/xcunlIKFs9WO3mK7HtGXEeWgV6dnlONxe3S986ycwBLToWqZ7M+\nsxayoMQcJ4YMVUqPlB9XDGeg0tNf0Map+Q/PpowMsZ0sNt2I3luQNPdSZ1y4Bfb8\nWeHmgc7ITEJp/PV8Qs/1kdk=\n-----END PRIVATE KEY-----\n', '2026-02-17 16:30:00');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `dokumen_pertanahan`
--
ALTER TABLE `dokumen_pertanahan`
  ADD PRIMARY KEY (`id_dokumen`),
  ADD KEY `dibuat_oleh` (`dibuat_oleh`),
  ADD KEY `disahkan_oleh` (`disahkan_oleh`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `dokumen_pertanahan`
--
ALTER TABLE `dokumen_pertanahan`
  MODIFY `id_dokumen` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `dokumen_pertanahan`
--
ALTER TABLE `dokumen_pertanahan`
  ADD CONSTRAINT `dokumen_pertanahan_ibfk_1` FOREIGN KEY (`dibuat_oleh`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `dokumen_pertanahan_ibfk_2` FOREIGN KEY (`disahkan_oleh`) REFERENCES `users` (`id_user`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
