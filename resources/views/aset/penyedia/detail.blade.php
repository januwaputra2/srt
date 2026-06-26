@extends('layouts.app')

@section('title', 'Detail Penyedia')

@section('content')
@php
$allVendors = [
    'PYD-001' => [
        'kode' => 'PYD-001', 'nama' => 'PT Cool Tech Indonesia', 'kontak' => '0812-1234-5878',
        'direktur' => 'Bambang Irawan', 'npwp' => '06.789.012.3-456.000', 'akta' => 'No. 01 Th 2005',
        'alamat' => 'Jl. Sudirman No. 45, Jakarta Selatan', 'bidang' => 'Pemeliharaan AC & Pendingin Ruangan',
        'nilai' => '7.0', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-AC001', 'nama' => 'Pemasangan AC Central Gedung A', 'tahun' => '2022', 'nilai' => 'Rp 145.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-AC002', 'nama' => 'Perawatan Berkala Unit AC Ruang Server', 'tahun' => '2023', 'nilai' => 'Rp 28.500.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-AC003', 'nama' => 'Penggantian Freon & Filter AC Lantai 3-5', 'tahun' => '2024', 'nilai' => 'Rp 52.000.000', 'status_waktu' => 'Terlambat 3 Hari', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-AC004', 'nama' => 'Instalasi AC Split 2PK Ruang Direksi', 'tahun' => '2025', 'nilai' => 'Rp 18.750.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'AC Split Daikin 2PK (Set 4 Unit)', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
            ['nama' => 'AC Cassette Panasonic 3PK', 'kondisi' => 'Rusak Ringan', 'tahun' => '2019', 'umur' => '5 Tahun'],
            ['nama' => 'Outdoor Unit AC Central', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun'],
            ['nama' => 'Refrigerant R32 & Alat Las', 'kondisi' => 'Baik', 'tahun' => '2024', 'umur' => 'Baru'],
        ],
    ],
    'PYD-002' => [
        'kode' => 'PYD-002', 'nama' => 'PT Elevator Service', 'kontak' => '0896-2345-6789',
        'direktur' => 'Diana Putri', 'npwp' => '07.890.123.4-567.000', 'akta' => 'No. 03 Th 2011',
        'alamat' => 'Jl. Gatot Subroto No. 12, Jakarta Pusat', 'bidang' => 'Pemeliharaan & Instalasi Lift',
        'nilai' => '-', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-LFT001', 'nama' => 'Pemeliharaan Lift Penumpang Gedung Utama', 'tahun' => '2023', 'nilai' => 'Rp 95.000.000', 'status_waktu' => 'Lebih Cepat', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-LFT002', 'nama' => 'Overhaul Mesin Lift Unit 2 & 3', 'tahun' => '2024', 'nilai' => 'Rp 210.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-LFT003', 'nama' => 'Inspeksi & Sertifikasi Lift 6 Unit', 'tahun' => '2025', 'nilai' => 'Rp 44.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'Lift Penumpang Mitsubishi (Unit 1)', 'kondisi' => 'Baik', 'tahun' => '2018', 'umur' => '6 Tahun'],
            ['nama' => 'Lift Penumpang Mitsubishi (Unit 2)', 'kondisi' => 'Rusak Ringan', 'tahun' => '2018', 'umur' => '6 Tahun'],
            ['nama' => 'Lift Penumpang Kone (Unit 3)', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
            ['nama' => 'Peralatan Uji & Sertifikasi Lift', 'kondisi' => 'Baik', 'tahun' => '2021', 'umur' => '3 Tahun'],
        ],
    ],
    'PYD-003' => [
        'kode' => 'PYD-003', 'nama' => 'PT Genset Power', 'kontak' => '0813-3456-7890',
        'direktur' => 'Rahmat Hidayat', 'npwp' => '08.901.234.5-678.000', 'akta' => 'No. 09 Th 2014',
        'alamat' => 'Jl. Industri Raya Blok C No.7, Tangerang', 'bidang' => 'Sewa & Perawatan Generator',
        'nilai' => '-', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-GNS001', 'nama' => 'Sewa Generator Cadangan 100kVA', 'tahun' => '2022', 'nilai' => 'Rp 75.000.000', 'status_waktu' => 'Terlambat Waktu Start', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-GNS002', 'nama' => 'Perawatan Rutin Genset 200kVA Gedung B', 'tahun' => '2023', 'nilai' => 'Rp 32.400.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-GNS003', 'nama' => 'Penggantian Aki & Filter Oli Genset', 'tahun' => '2024', 'nilai' => 'Rp 18.600.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'Genset Cummins 200kVA', 'kondisi' => 'Baik', 'tahun' => '2021', 'umur' => '3 Tahun'],
            ['nama' => 'Genset Perkins 100kVA (Cadangan)', 'kondisi' => 'Rusak Ringan', 'tahun' => '2017', 'umur' => '7 Tahun'],
            ['nama' => 'Panel ATS (Automatic Transfer Switch)', 'kondisi' => 'Baik', 'tahun' => '2021', 'umur' => '3 Tahun'],
            ['nama' => 'Tangki Solar 1000 Liter', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
        ],
    ],
    'PYD-004' => [
        'kode' => 'PYD-004', 'nama' => 'CV Mitra Bersama', 'kontak' => '0821-4567-8901',
        'direktur' => 'Eko Prasetyo', 'npwp' => '09.012.345.6-789.000', 'akta' => 'No. 11 Th 2016',
        'alamat' => 'Jl. Raya Bogor KM 28, Depok', 'bidang' => 'Jasa Kebersihan & Housekeeping',
        'nilai' => '6.5', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-KBR001', 'nama' => 'Layanan Kebersihan Gedung Kantor 2023', 'tahun' => '2023', 'nilai' => 'Rp 120.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-KBR002', 'nama' => 'Jasa Cleaning Service Gudang & Workshop', 'tahun' => '2024', 'nilai' => 'Rp 84.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-KBR003', 'nama' => 'Pengadaan Peralatan Kebersihan Tahunan', 'tahun' => '2025', 'nilai' => 'Rp 27.500.000', 'status_waktu' => 'Terlambat 7 Hari', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'Mesin Vacuum Cleaner Industri', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun'],
            ['nama' => 'Floor Polisher / Mesin Poles Lantai', 'kondisi' => 'Rusak Ringan', 'tahun' => '2020', 'umur' => '4 Tahun'],
            ['nama' => 'Tangga Aluminium 6 Meter', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
            ['nama' => 'Pressure Washer 200 Bar', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun'],
        ],
    ],
    'PYD-005' => [
        'kode' => 'PYD-005', 'nama' => 'CV Listrik Jaya', 'kontak' => '0856-5678-9012',
        'direktur' => 'Hendra Setiawan', 'npwp' => '31.456.789.0-123.000', 'akta' => 'No. 08 Th 2012',
        'alamat' => 'Jl. Pahlawan No. 88, Bandung', 'bidang' => 'Penyedia Instalasi Kelistrikan & Genset',
        'nilai' => '8.5', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-LST001', 'nama' => 'Instalasi Jaringan Listrik Baru Gedung C', 'tahun' => '2021', 'nilai' => 'Rp 380.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-LST002', 'nama' => 'Penggantian Panel Listrik Utama', 'tahun' => '2022', 'nilai' => 'Rp 145.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-LST003', 'nama' => 'Pengadaan & Pasang Kabel Power NYY 150m', 'tahun' => '2023', 'nilai' => 'Rp 67.500.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-LST004', 'nama' => 'Pemeliharaan Trafo 50kVA Tahunan', 'tahun' => '2024', 'nilai' => 'Rp 28.000.000', 'status_waktu' => 'Terlambat 2 Hari', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-LST005', 'nama' => 'Perbaikan Jaringan Listrik Darurat Gedung A', 'tahun' => '2025', 'nilai' => 'Rp 41.200.000', 'status_waktu' => 'Lebih Cepat', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'Panel Listrik Utama', 'kondisi' => 'Baik', 'tahun' => '2021', 'umur' => '3 Tahun'],
            ['nama' => 'Kabel Power NYY', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
            ['nama' => 'Trafo 50kVA', 'kondisi' => 'Rusak Berat', 'tahun' => '2016', 'umur' => '8 Tahun'],
        ],
    ],
    'PYD-006' => [
        'kode' => 'PYD-006', 'nama' => 'CV Bangun Prima', 'kontak' => '0812-3456-7890',
        'direktur' => 'Budi Santoso', 'npwp' => '01.234.567.8-901.000', 'akta' => 'No. 12 Th 2010',
        'alamat' => 'Jl. Kencana Permai No. 23, Surabaya', 'bidang' => 'Konstruksi & Renovasi Bangunan',
        'nilai' => '-', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-BNG001', 'nama' => 'Pembangunan Gedung B Lantai 4-6', 'tahun' => '2020', 'nilai' => 'Rp 2.400.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-BNG002', 'nama' => 'Renovasi Lobi & Ruang Tunggu Gedung Utama', 'tahun' => '2022', 'nilai' => 'Rp 425.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-BNG003', 'nama' => 'Perbaikan Atap Bocor Gudang Barat & Timur', 'tahun' => '2023', 'nilai' => 'Rp 88.000.000', 'status_waktu' => 'Terlambat 5 Hari', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-BNG004', 'nama' => 'Pembangunan Pagar Keliling Area Komplek', 'tahun' => '2024', 'nilai' => 'Rp 215.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'Genset Cummins 100kVA', 'kondisi' => 'Baik', 'tahun' => '2024', 'umur' => 'Baru'],
            ['nama' => 'AC Daikin 2 PK', 'kondisi' => 'Rusak Ringan', 'tahun' => '2020', 'umur' => '4 Tahun'],
        ],
    ],
    'PYD-007' => [
        'kode' => 'PYD-007', 'nama' => 'PT Satria Security', 'kontak' => '0877-6789-0123',
        'direktur' => 'Agus Wibowo', 'npwp' => '10.123.456.7-890.000', 'akta' => 'No. 07 Th 2009',
        'alamat' => 'Jl. Hayam Wuruk No. 56, Semarang', 'bidang' => 'Jasa Keamanan & Penjagaan',
        'nilai' => '7.8', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-SEC001', 'nama' => 'Layanan Satpam 24 Jam Gedung Kantor 2023', 'tahun' => '2023', 'nilai' => 'Rp 192.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-SEC002', 'nama' => 'Pengadaan Seragam & Perlengkapan Security', 'tahun' => '2023', 'nilai' => 'Rp 35.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-SEC003', 'nama' => 'Layanan Satpam 24 Jam Gedung Kantor 2024', 'tahun' => '2024', 'nilai' => 'Rp 204.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-SEC004', 'nama' => 'Instalasi CCTV 32 Titik Area Kantor', 'tahun' => '2025', 'nilai' => 'Rp 88.500.000', 'status_waktu' => 'Terlambat 4 Hari', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'CCTV IP Camera 32 Titik (Indoor)', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun'],
            ['nama' => 'CCTV Outdoor PTZ Dahua 4 Unit', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun'],
            ['nama' => 'NVR Recording 32 Channel', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun'],
            ['nama' => 'HT (Handy Talky) Motorola 10 Unit', 'kondisi' => 'Rusak Ringan', 'tahun' => '2019', 'umur' => '5 Tahun'],
            ['nama' => 'Metal Detector Gate 2 Unit', 'kondisi' => 'Baik', 'tahun' => '2021', 'umur' => '3 Tahun'],
        ],
    ],
    'PYD-008' => [
        'kode' => 'PYD-008', 'nama' => 'CV Karya Teknik Mandiri', 'kontak' => '0851-7890-1234',
        'direktur' => 'Fitri Handayani', 'npwp' => '11.234.567.8-901.000', 'akta' => 'No. 14 Th 2017',
        'alamat' => 'Jl. Raya Serpong No.3 Blok B, Tangerang Selatan', 'bidang' => 'Perbaikan & Pemeliharaan Mesin',
        'nilai' => '6.2', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-MES001', 'nama' => 'Servis Rutin Mesin Fotocopy & Printer', 'tahun' => '2023', 'nilai' => 'Rp 22.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-MES002', 'nama' => 'Perbaikan Pompa Hidran Gedung Selatan', 'tahun' => '2024', 'nilai' => 'Rp 48.750.000', 'status_waktu' => 'Terlambat 8 Hari', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-MES003', 'nama' => 'Pemeliharaan Kompresor Ruang Produksi', 'tahun' => '2025', 'nilai' => 'Rp 31.200.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'Mesin Las Listrik MIG ESAB 200A', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
            ['nama' => 'Mesin Las TIG Miller 150A', 'kondisi' => 'Rusak Ringan', 'tahun' => '2018', 'umur' => '6 Tahun'],
            ['nama' => 'Plasma Cutting Machine Hypertherm', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun'],
            ['nama' => 'Bending Machine Besi 3 Inch', 'kondisi' => 'Baik', 'tahun' => '2021', 'umur' => '3 Tahun'],
        ],
    ],
    'PYD-009' => [
        'kode' => 'PYD-009', 'nama' => 'CV Las Karya', 'kontak' => '0813-9012-3456',
        'direktur' => 'Andi Susanto', 'npwp' => '02.345.678.9-012.000', 'akta' => 'No. 05 Th 2015',
        'alamat' => 'Jl. Pemuda No. 17, Yogyakarta', 'bidang' => 'Pengelasan & Fabrikasi Logam',
        'nilai' => '-', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-LAS001', 'nama' => 'Pembuatan Pagar Besi Kompleks Kantor', 'tahun' => '2023', 'nilai' => 'Rp 168.000.000', 'status_waktu' => 'Terlambat 14 Hari', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-LAS002', 'nama' => 'Fabrikasi Rak Penyimpanan Gudang', 'tahun' => '2024', 'nilai' => 'Rp 54.500.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-LAS003', 'nama' => 'Perbaikan Pintu Besi Rolling Door Gudang', 'tahun' => '2025', 'nilai' => 'Rp 18.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Sedang Berjalan', 'bast' => 'Belum'],
        ],
        'aset' => [
            ['nama' => 'Mesin Las HDPE Pipa 110mm', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
            ['nama' => 'Pompa Uji Tekanan Hydrostatic', 'kondisi' => 'Baik', 'tahun' => '2021', 'umur' => '3 Tahun'],
            ['nama' => 'Pipa PPR 25mm Roll (Stok)', 'kondisi' => 'Baik', 'tahun' => '2024', 'umur' => 'Baru'],
        ],
    ],
    'PYD-010' => [
        'kode' => 'PYD-010', 'nama' => 'CV Pipa Jaya', 'kontak' => '0811-0123-4567',
        'direktur' => 'Siti Aminah', 'npwp' => '04.567.890.1-234.000', 'akta' => 'No. 20 Th 2018',
        'alamat' => 'Jl. Cendrawasih No. 9, Makassar', 'bidang' => 'Instalasi Air & Plumbing Mekanikal',
        'nilai' => '-', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-PIP001', 'nama' => 'Instalasi Saluran Air Bersih Gedung D', 'tahun' => '2023', 'nilai' => 'Rp 225.000.000', 'status_waktu' => 'Terlambat 5 Hari', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-PIP002', 'nama' => 'Perbaikan Saluran Drainase Halaman Belakang', 'tahun' => '2024', 'nilai' => 'Rp 42.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-PIP003', 'nama' => 'Pengadaan & Pasang Pompa Air Submersible', 'tahun' => '2024', 'nilai' => 'Rp 35.800.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'Pompa Air Submersible', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun'],
        ],
    ],
    'PYD-011' => [
        'kode' => 'PYD-011', 'nama' => 'PT Jaringan Nusantara', 'kontak' => '0819-1234-5670',
        'direktur' => 'Lina Kusuma', 'npwp' => '12.345.678.9-012.000', 'akta' => 'No. 06 Th 2013',
        'alamat' => 'Jl. Let. Jend. Suprapto No. 14, Jakarta Pusat', 'bidang' => 'Penyedia & Instalasi Jaringan IT',
        'nilai' => '8.0', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-NET001', 'nama' => 'Pengadaan & Instalasi Jaringan LAN Gedung Baru', 'tahun' => '2022', 'nilai' => 'Rp 320.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-NET002', 'nama' => 'Upgrade Bandwidth Internet 1 Gbps', 'tahun' => '2023', 'nilai' => 'Rp 96.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-NET003', 'nama' => 'Instalasi Access Point WiFi 50 Titik', 'tahun' => '2024', 'nilai' => 'Rp 145.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-NET004', 'nama' => 'Pemeliharaan & Monitoring Jaringan 2025', 'tahun' => '2025', 'nilai' => 'Rp 48.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Sedang Berjalan', 'bast' => 'Belum'],
        ],
        'aset' => [
            ['nama' => 'Switch Manageable Cisco 48 Port', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
            ['nama' => 'Access Point Ubiquiti UniFi (50 Unit)', 'kondisi' => 'Baik', 'tahun' => '2024', 'umur' => 'Baru'],
            ['nama' => 'Server Rack 42U Closed Rack', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
            ['nama' => 'Fiber Optic SFP Module 10G (Set)', 'kondisi' => 'Rusak Ringan', 'tahun' => '2020', 'umur' => '4 Tahun'],
            ['nama' => 'UPS Online 3000VA APC', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun'],
        ],
    ],
    'PYD-012' => [
        'kode' => 'PYD-012', 'nama' => 'CV Sumber Rejeki', 'kontak' => '0815-5534-0139',
        'direktur' => 'Reza Pahlevi', 'npwp' => '05.678.901.2-345.000', 'akta' => 'No. 15 Th 2019',
        'alamat' => 'Jl. Diponegoro No. 67, Medan', 'bidang' => 'Pengadaan Material Bangunan',
        'nilai' => '-', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-MAT001', 'nama' => 'Pengadaan Material Bahan Bangunan Q1 2023', 'tahun' => '2023', 'nilai' => 'Rp 512.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-MAT002', 'nama' => 'Suplai Semen, Pasir & Batu Split Proyek Gedung E', 'tahun' => '2024', 'nilai' => 'Rp 285.000.000', 'status_waktu' => 'Terlambat 2 Hari', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-MAT003', 'nama' => 'Pengadaan Cat & Finishing Material Renovasi', 'tahun' => '2025', 'nilai' => 'Rp 78.400.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'Forklift Diesel Toyota 3 Ton', 'kondisi' => 'Baik', 'tahun' => '2020', 'umur' => '4 Tahun'],
            ['nama' => 'Hand Pallet 2 Ton (5 Unit)', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
            ['nama' => 'Rak Gudang Heavy Duty (20 Set)', 'kondisi' => 'Rusak Ringan', 'tahun' => '2018', 'umur' => '6 Tahun'],
        ],
    ],
    'PYD-013' => [
        'kode' => 'PYD-013', 'nama' => 'PT Mitra Logistik', 'kontak' => '0878-2345-6780',
        'direktur' => 'Wahyu Pratama', 'npwp' => '13.456.789.0-123.000', 'akta' => 'No. 18 Th 2016',
        'alamat' => 'Kawasan Industri MM2100 Blok KK-7, Bekasi', 'bidang' => 'Jasa Logistik & Pengiriman',
        'nilai' => '7.5', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-LOG001', 'nama' => 'Jasa Pengangkutan Aset Relokasi Kantor', 'tahun' => '2022', 'nilai' => 'Rp 68.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-LOG002', 'nama' => 'Pengiriman Peralatan ke Kantor Cabang 5 Kota', 'tahun' => '2023', 'nilai' => 'Rp 94.500.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-LOG003', 'nama' => 'Layanan Pergudangan Dokumen Arsip', 'tahun' => '2024', 'nilai' => 'Rp 36.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'Truk Box 8 Ton Mitsubishi Colt Diesel', 'kondisi' => 'Baik', 'tahun' => '2021', 'umur' => '3 Tahun'],
            ['nama' => 'Truk Pickup L300 (2 Unit)', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
            ['nama' => 'GPS Tracker Kendaraan (Set)', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun'],
            ['nama' => 'Forklift Listrik 1.5 Ton', 'kondisi' => 'Rusak Berat', 'tahun' => '2015', 'umur' => '9 Tahun'],
        ],
    ],
    'PYD-015' => [
        'kode' => 'PYD-015', 'nama' => 'CV Digital Print Pro', 'kontak' => '0852-3456-7891',
        'direktur' => 'Nurul Hidayah', 'npwp' => '14.567.890.1-234.000', 'akta' => 'No. 22 Th 2018',
        'alamat' => 'Jl. Kebon Jeruk Raya No. 44, Jakarta Barat', 'bidang' => 'Percetakan & Merchandise',
        'nilai' => '6.8', 'status' => 'Aktif',
        'kegiatan' => [
            ['kode' => 'PRN-PRT001', 'nama' => 'Pengadaan ATK & Alat Tulis Kantor Tahunan', 'tahun' => '2023', 'nilai' => 'Rp 45.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-PRT002', 'nama' => 'Cetak Spanduk & Banner Kegiatan Perusahaan', 'tahun' => '2024', 'nilai' => 'Rp 12.800.000', 'status_waktu' => 'Lebih Cepat', 'status' => 'Selesai', 'bast' => 'Ya'],
            ['kode' => 'PRN-PRT003', 'nama' => 'Pengadaan Seragam Karyawan 2025', 'tahun' => '2025', 'nilai' => 'Rp 87.000.000', 'status_waktu' => 'Tepat Waktu', 'status' => 'Selesai', 'bast' => 'Ya'],
        ],
        'aset' => [
            ['nama' => 'Mesin Cetak Digital Epson L8050', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],
            ['nama' => 'Large Format Printer Canon TM-300', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun'],
            ['nama' => 'Mesin Cutting Sticker Roland', 'kondisi' => 'Rusak Ringan', 'tahun' => '2019', 'umur' => '5 Tahun'],
            ['nama' => 'Mesin Laminating A3', 'kondisi' => 'Baik', 'tahun' => '2021', 'umur' => '3 Tahun'],
        ],
    ],
];

$vendor = $allVendors[$kode] ?? null;

if ($vendor) {
    $vendor['akta_perubahan'] = $vendor['akta_perubahan'] ?? match($vendor['kode']) {
        'PYD-004' => 'No. 02 Th 2023',
        default => '-'
    };
}

// Hitung statistik
$totalKegiatan = $vendor ? count($vendor['kegiatan']) : 0;
$tepat = $vendor ? count(array_filter($vendor['kegiatan'], fn($k) => in_array($k['status_waktu'], ['Tepat Waktu', 'Lebih Cepat']))) : 0;
$totalNilai = $vendor ? array_reduce($vendor['kegiatan'], function($carry, $k) {
    $n = (int) preg_replace('/[^0-9]/', '', $k['nilai']);
    return $carry + $n;
}, 0) : 0;
$kegiatanRows = $vendor ? array_map(function ($item) {
    $sw = $item['status_waktu'];
    $item['status_class'] = in_array($sw, ['Tepat Waktu', 'Lebih Cepat'])
        ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/20 dark:text-emerald-400 dark:border-emerald-800/50'
        : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/20 dark:text-amber-400 dark:border-amber-800/50';
    return $item;
}, $vendor['kegiatan']) : [];
$asetRows = $vendor ? array_map(function ($aset) {
    $aset['kondisi_class'] = match($aset['kondisi']) {
        'Baik' => 'text-emerald-700 bg-emerald-50 border-emerald-200 dark:text-emerald-400 dark:bg-emerald-900/20 dark:border-emerald-800/50',
        'Rusak Ringan' => 'text-amber-700 bg-amber-50 border-amber-200 dark:text-amber-400 dark:bg-amber-900/20 dark:border-amber-800/50',
        'Rusak Berat' => 'text-red-700 bg-red-50 border-red-200 dark:text-red-400 dark:bg-red-900/20 dark:border-red-800/50',
        default => 'text-gray-600 bg-gray-50 border-gray-200'
    };
    return $aset;
}, $vendor['aset']) : [];
@endphp

@if(!$vendor)
<div class="flex flex-col items-center justify-center min-h-[400px]">
    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
    <p class="text-gray-500 font-medium">Vendor tidak ditemukan.</p>
    <a href="/penyedia" class="mt-4 text-blue-600 hover:underline text-sm">← Kembali ke Daftar Penyedia</a>
</div>
@else


<div x-data="vendorDetailTable(@js($kegiatanRows), @js($asetRows))" class="space-y-6">

    {{-- Hero Card --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 h-3"></div>
        <div class="p-6 flex flex-col sm:flex-row items-start sm:items-center gap-5">
            <div class="w-16 h-16 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 border border-blue-100 dark:border-blue-800/50">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">{{ $vendor['nama'] }}</h1>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $vendor['status'] === 'Aktif' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-red-100 text-red-700' }}">{{ $vendor['status'] }}</span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $vendor['bidang'] }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $vendor['alamat'] }}</p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <div class="text-center">
                    <div class="text-2xl font-bold {{ $vendor['nilai'] !== '-' ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400 dark:text-gray-500' }}">{{ $vendor['nilai'] !== '-' ? $vendor['nilai'] : '—' }}</div>
                    <div class="text-[11px] text-gray-500 dark:text-gray-400 font-medium">Skor Vendor</div>
                </div>
                <a href="/penyedia" class="text-sm text-gray-500 hover:text-blue-600 transition-colors flex items-center gap-1 border border-gray-200 dark:border-gray-700 px-3 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm text-center">
            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalKegiatan }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium">Total Kegiatan</p>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm text-center">
            <p class="text-2xl font-bold text-emerald-600">{{ $tepat }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium">Tepat / Lebih Cepat</p>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm text-center">
            <p class="text-2xl font-bold text-amber-600">{{ $totalKegiatan - $tepat }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium">Terlambat</p>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm text-center">
            <p class="text-xl font-bold text-blue-600">Rp {{ number_format($totalNilai, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 font-medium">Total Nilai Kontrak</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Profil Vendor --}}
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm p-5 space-y-4">
            <h2 class="text-sm font-bold text-gray-900 dark:text-white border-b pb-3 dark:border-gray-700">Informasi Perusahaan</h2>
            @foreach([
                ['Kode Vendor', $vendor['kode']],
                ['Nama Direktur', $vendor['direktur']],
                ['Nomor Kontak', $vendor['kontak']],
                ['NPWP', $vendor['npwp']],
                ['Akta Pendirian', $vendor['akta']],
                ['Akta Perubahan Terakhir', $vendor['akta_perubahan']],
                ['Alamat', $vendor['alamat']],
                ['Bidang Usaha', $vendor['bidang']],
            ] as [$label, $val])
            <div>
                <p class="text-[11px] text-gray-400 dark:text-gray-500 uppercase tracking-wider font-semibold mb-0.5">{{ $label }}</p>
                <p class="text-sm font-medium text-gray-800 dark:text-gray-200">{{ $val }}</p>
            </div>
            @endforeach
        </div>

        {{-- Riwayat Kegiatan --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                <h2 class="text-sm font-bold text-gray-900 dark:text-white">Riwayat Kegiatan</h2>
                <span class="text-xs bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 font-bold px-2.5 py-1 rounded-full">{{ $totalKegiatan }} kegiatan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs text-gray-500 dark:text-gray-400 font-bold border-b border-gray-100 dark:border-gray-700">
                        <tr>
                            <th class="px-5 py-3 whitespace-nowrap">Kode</th>
                            <th class="px-5 py-3">Nama Pekerjaan</th>
                            <th class="px-5 py-3 whitespace-nowrap text-center">Tahun</th>
                            <th class="px-5 py-3 whitespace-nowrap">Nilai Kontrak</th>
                            <th class="px-5 py-3 whitespace-nowrap text-center">Status Waktu</th>
                            <th class="px-5 py-3 whitespace-nowrap text-center">BAST</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        <template x-for="item in paginatedKegiatan" :key="item.kode">
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                                <td class="px-5 py-3 font-mono text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap" x-text="item.kode"></td>
                                <td class="px-5 py-3 text-gray-800 dark:text-gray-200 font-medium" x-text="item.nama"></td>
                                <td class="px-5 py-3 text-center text-gray-600 dark:text-gray-400" x-text="item.tahun"></td>
                                <td class="px-5 py-3 text-gray-700 dark:text-gray-300 whitespace-nowrap font-medium" x-text="item.nilai"></td>
                                <td class="px-5 py-3 text-center whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-1 text-[10px] font-bold rounded-md border" :class="item.status_class" x-text="item.status_waktu"></span>
                                </td>
                                <td class="px-5 py-3 text-center">
                                    <template x-if="item.bast === 'Ya'">
                                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 dark:bg-emerald-900/30">
                                            <svg class="w-3 h-3 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        </span>
                                    </template>
                                    <template x-if="item.bast !== 'Ya'">
                                        <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-gray-100 dark:bg-gray-700">
                                            <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14"></path></svg>
                                        </span>
                                    </template>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    Showing <span x-text="startEntry"></span> to <span x-text="endEntry"></span> of <span x-text="kegiatanRows.length"></span> kegiatan
                </div>
                <div x-show="totalPages > 1" class="flex items-center gap-1">
                    <button @click="goToPage(currentPage - 1)" :disabled="currentPage === 1" class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50 disabled:cursor-not-allowed">&lsaquo;</button>
                    <template x-for="page in totalPages" :key="page">
                        <button @click="goToPage(page)" class="px-3 py-1 border rounded transition"
                                :class="currentPage === page
                                    ? 'border-blue-500 bg-blue-500 text-white'
                                    : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-300'">
                            <span x-text="page"></span>
                        </button>
                    </template>
                    <button @click="goToPage(currentPage + 1)" :disabled="currentPage === totalPages" class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50 disabled:cursor-not-allowed">&rsaquo;</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Aset Terkait --}}
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <h2 class="text-sm font-bold text-gray-900 dark:text-white">Aset Terkait</h2>
            <span class="text-xs bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 font-bold px-2.5 py-1 rounded-full">{{ count($vendor['aset']) }} aset</span>
        </div>
        @if(count($vendor['aset']) === 0)
        <div class="text-center py-10 text-gray-400 dark:text-gray-500">
            <svg class="w-10 h-10 mx-auto mb-2 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            <p class="text-sm">Tidak ada aset terkait vendor ini.</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs text-gray-500 dark:text-gray-400 font-bold border-b border-gray-100 dark:border-gray-700">
                    <tr>
                        <th class="px-5 py-3">Nama Aset</th>
                        <th class="px-5 py-3 whitespace-nowrap">Kondisi</th>
                        <th class="px-5 py-3 whitespace-nowrap text-center">Tahun Perolehan</th>
                        <th class="px-5 py-3 whitespace-nowrap text-center">Umur Aset</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <template x-for="aset in paginatedAset" :key="aset.nama">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                            <td class="px-5 py-3 font-medium text-gray-800 dark:text-gray-200" x-text="aset.nama"></td>
                            <td class="px-5 py-3">
                                <span class="inline-block px-2.5 py-1 text-[10px] font-bold rounded-md border" :class="aset.kondisi_class" x-text="aset.kondisi"></span>
                            </td>
                            <td class="px-5 py-3 text-center text-gray-600 dark:text-gray-400" x-text="aset.tahun"></td>
                            <td class="px-5 py-3 text-center text-gray-600 dark:text-gray-400" x-text="aset.umur"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Showing <span x-text="startAsetEntry"></span> to <span x-text="endAsetEntry"></span> of <span x-text="asetRows.length"></span> aset
            </div>
            <div x-show="asetTotalPages > 1" class="flex items-center gap-1">
                <button @click="goToAsetPage(asetCurrentPage - 1)" :disabled="asetCurrentPage === 1" class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50 disabled:cursor-not-allowed">&lsaquo;</button>
                <template x-for="page in asetTotalPages" :key="`aset-${page}`">
                    <button @click="goToAsetPage(page)" class="px-3 py-1 border rounded transition"
                            :class="asetCurrentPage === page
                                ? 'border-purple-500 bg-purple-500 text-white'
                                : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-300'">
                        <span x-text="page"></span>
                    </button>
                </template>
                <button @click="goToAsetPage(asetCurrentPage + 1)" :disabled="asetCurrentPage === asetTotalPages" class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50 disabled:cursor-not-allowed">&rsaquo;</button>
            </div>
        </div>
        @endif
    </div>

</div>
@endif
<script>
function vendorDetailTable(kegiatanRows, asetRows) {
    return {
        kegiatanRows: kegiatanRows,
        asetRows: asetRows,
        currentPage: 1,
        perPage: 10,
        asetCurrentPage: 1,
        asetPerPage: 10,
        get totalPages() {
            return Math.max(1, Math.ceil(this.kegiatanRows.length / this.perPage));
        },
        get asetTotalPages() {
            return Math.max(1, Math.ceil(this.asetRows.length / this.asetPerPage));
        },
        get paginatedKegiatan() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.kegiatanRows.slice(start, start + this.perPage);
        },
        get paginatedAset() {
            const start = (this.asetCurrentPage - 1) * this.asetPerPage;
            return this.asetRows.slice(start, start + this.asetPerPage);
        },
        get startEntry() {
            if (!this.kegiatanRows.length) return 0;
            return (this.currentPage - 1) * this.perPage + 1;
        },
        get endEntry() {
            return Math.min(this.currentPage * this.perPage, this.kegiatanRows.length);
        },
        get startAsetEntry() {
            if (!this.asetRows.length) return 0;
            return (this.asetCurrentPage - 1) * this.asetPerPage + 1;
        },
        get endAsetEntry() {
            return Math.min(this.asetCurrentPage * this.asetPerPage, this.asetRows.length);
        },
        goToPage(page) {
            if (page < 1 || page > this.totalPages) return;
            this.currentPage = page;
        },
        goToAsetPage(page) {
            if (page < 1 || page > this.asetTotalPages) return;
            this.asetCurrentPage = page;
        }
    }
}
</script>
@endsection
