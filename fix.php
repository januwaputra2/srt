<?php
$content = file_get_contents('resources/views/aset/penyedia/index.blade.php');
$lines = explode("\n", $content);
$start = 109; // 0-indexed form of line 110
$end = 137; // 0-indexed form of line 138

$newLines = array_slice($lines, 0, $start);
$newLines[] = "                        \$vendors = [";
$newLines[] = "                        ['kode' => 'PYD-006', 'nama' => 'CV Bangun Prima', 'kontak' => '0812-3456-7890', 'direktur' => 'Budi Santoso', 'npwp' => '01.234.567.8-901.000', 'akta' => 'No. 12 Th 2010', 'nilai' => '-/-', 'kegiatan' => 'Pembangunan Gedung B', 'status_waktu' => 'Tepat Waktu', 'aset' => [";
$newLines[] = "                            ['nama' => 'Genset Cummins 100kVA', 'kondisi' => 'Baik', 'tahun' => '2024', 'umur' => 'Baru'],";
$newLines[] = "                            ['nama' => 'AC Daikin 2 PK', 'kondisi' => 'Rusak Ringan', 'tahun' => '2020', 'umur' => '4 Tahun']";
$newLines[] = "                        ]],";
$newLines[] = "                        ['kode' => 'PYD-009', 'nama' => 'CV Las Karya', 'kontak' => '0813-9012-3456', 'direktur' => 'Andi Susanto', 'npwp' => '02.345.678.9-012.000', 'akta' => 'No. 05 Th 2015', 'nilai' => '-/-', 'kegiatan' => 'Pembuatan Pagar Besi Kompleks', 'status_waktu' => 'Terlambat 14 Hari', 'aset' => []],";
$newLines[] = "                        ['kode' => 'PYD-005', 'nama' => 'CV Listrik Jaya', 'kontak' => '0856-5678-9012', 'direktur' => 'Hendra Setiawan', 'npwp' => '31.456.789.0-123.000', 'akta' => 'No. 08 Th 2012', 'nilai' => '8.5', 'kegiatan' => 'Instalasi Jaringan Listrik Baru', 'status_waktu' => 'Tepat Waktu', 'aset' => [";
$newLines[] = "                            ['nama' => 'Panel Listrik Utama', 'kondisi' => 'Baik', 'tahun' => '2021', 'umur' => '3 Tahun'],";
$newLines[] = "                            ['nama' => 'Kabel Power NYY', 'kondisi' => 'Baik', 'tahun' => '2022', 'umur' => '2 Tahun'],";
$newLines[] = "                            ['nama' => 'Trafo 50kVA', 'kondisi' => 'Rusak Berat', 'tahun' => '2016', 'umur' => '8 Tahun']";
$newLines[] = "                        ]],";
$newLines[] = "                        ['kode' => 'PYD-010', 'nama' => 'CV Pipa Jaya', 'kontak' => '0811-0123-4567', 'direktur' => 'Siti Aminah', 'npwp' => '04.567.890.1-234.000', 'akta' => 'No. 20 Th 2018', 'nilai' => '-/-', 'kegiatan' => 'Instalasi Saluran Air Bersih', 'status_waktu' => 'Terlambat 5 Hari', 'aset' => [";
$newLines[] = "                            ['nama' => 'Pompa Air Submersible', 'kondisi' => 'Baik', 'tahun' => '2023', 'umur' => '1 Tahun']";
$newLines[] = "                        ]],";
$newLines[] = "                        ['kode' => 'PYD-012', 'nama' => 'CV Sumber Rejeki', 'kontak' => '0815-5534-0139', 'direktur' => 'Reza Pahlevi', 'npwp' => '05.678.901.2-345.000', 'akta' => 'No. 15 Th 2019', 'nilai' => '-/-', 'kegiatan' => 'Pengadaan Material Bahan Bangunan', 'status_waktu' => 'Tepat Waktu', 'aset' => []],";
$newLines[] = "                        ['kode' => 'PYD-001', 'nama' => 'PT Cool Tech Indonesia', 'kontak' => '0812-1234-5878', 'direktur' => 'Bambang Irawan', 'npwp' => '06.789.012.3-456.000', 'akta' => 'No. 01 Th 2005', 'nilai' => '7.0', 'kegiatan' => 'Pemasangan AC Central', 'status_waktu' => 'Tepat Waktu', 'aset' => []],";
$newLines[] = "                        ['kode' => 'PYD-002', 'nama' => 'PT Elevator Service', 'kontak' => '0896-2345-6789', 'direktur' => 'Diana Putri', 'npwp' => '07.890.123.4-567.000', 'akta' => 'No. 03 Th 2011', 'nilai' => '-/-', 'kegiatan' => 'Pemeliharaan Lift Penumpang', 'status_waktu' => 'Lebih Cepat', 'aset' => []],";
$newLines[] = "                        ['kode' => 'PYD-003', 'nama' => 'PT Genset Power', 'kontak' => '0813-3456-7890', 'direktur' => 'Rahmat Hidayat', 'npwp' => '08.901.234.5-678.000', 'akta' => 'No. 09 Th 2014', 'nilai' => '-/-', 'kegiatan' => 'Sewa Generator Cadangan', 'status_waktu' => 'Terlambat Waktu Start', 'aset' => []]";
$newLines[] = "                        ];";
$newLines[] = "                        @endphp";
foreach(array_slice($lines, $end) as $line) {
    if(trim($line) == "") continue; // skip empty lines after endphp just in case, wait no let's just append
}
$newLines = array_merge($newLines, array_slice($lines, $end));
file_put_contents('resources/views/aset/penyedia/index.blade.php', implode("\n", $newLines));
