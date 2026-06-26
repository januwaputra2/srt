@extends('layouts.app')

@section('title', 'Penyedia')

@section('content')
@php
$vendors = [
    ['kode' => 'PYD-001', 'nama' => 'PT Cool Tech Indonesia',   'kontak' => '0812-1234-5878', 'nilai' => '7.0', 'bidang' => 'AC & Pendingin', 'status' => 'Aktif', 'kegiatan_count' => 4],
    ['kode' => 'PYD-002', 'nama' => 'PT Elevator Service',      'kontak' => '0896-2345-6789', 'nilai' => '-',   'bidang' => 'Lift & Elevator', 'status' => 'Aktif', 'kegiatan_count' => 3],
    ['kode' => 'PYD-003', 'nama' => 'PT Genset Power',          'kontak' => '0813-3456-7890', 'nilai' => '-',   'bidang' => 'Generator', 'status' => 'Aktif', 'kegiatan_count' => 3],
    ['kode' => 'PYD-004', 'nama' => 'CV Mitra Bersama',         'kontak' => '0821-4567-8901', 'nilai' => '6.5', 'bidang' => 'Kebersihan', 'status' => 'Aktif', 'kegiatan_count' => 3],
    ['kode' => 'PYD-005', 'nama' => 'CV Listrik Jaya',          'kontak' => '0856-5678-9012', 'nilai' => '8.5', 'bidang' => 'Instalasi Listrik', 'status' => 'Aktif', 'kegiatan_count' => 5],
    ['kode' => 'PYD-006', 'nama' => 'CV Bangun Prima',          'kontak' => '0812-3456-7890', 'nilai' => '-',   'bidang' => 'Konstruksi', 'status' => 'Aktif', 'kegiatan_count' => 4],
    ['kode' => 'PYD-007', 'nama' => 'PT Satria Security',       'kontak' => '0877-6789-0123', 'nilai' => '7.8', 'bidang' => 'Keamanan', 'status' => 'Aktif', 'kegiatan_count' => 4],
    ['kode' => 'PYD-008', 'nama' => 'CV Karya Teknik Mandiri',  'kontak' => '0851-7890-1234', 'nilai' => '6.2', 'bidang' => 'Perbaikan Mesin', 'status' => 'Aktif', 'kegiatan_count' => 3],
    ['kode' => 'PYD-009', 'nama' => 'CV Las Karya',             'kontak' => '0813-9012-3456', 'nilai' => '-',   'bidang' => 'Pengelasan', 'status' => 'Aktif', 'kegiatan_count' => 3],
    ['kode' => 'PYD-010', 'nama' => 'CV Pipa Jaya',             'kontak' => '0811-0123-4567', 'nilai' => '-',   'bidang' => 'Plumbing', 'status' => 'Aktif', 'kegiatan_count' => 3],
    ['kode' => 'PYD-011', 'nama' => 'PT Jaringan Nusantara',    'kontak' => '0819-1234-5670', 'nilai' => '8.0', 'bidang' => 'IT & Jaringan', 'status' => 'Aktif', 'kegiatan_count' => 4],
    ['kode' => 'PYD-012', 'nama' => 'CV Sumber Rejeki',         'kontak' => '0815-5534-0139', 'nilai' => '-',   'bidang' => 'Material Bangunan', 'status' => 'Aktif', 'kegiatan_count' => 3],
    ['kode' => 'PYD-013', 'nama' => 'PT Mitra Logistik',        'kontak' => '0878-2345-6780', 'nilai' => '7.5', 'bidang' => 'Logistik', 'status' => 'Aktif', 'kegiatan_count' => 3],
    ['kode' => 'PYD-015', 'nama' => 'CV Digital Print Pro',     'kontak' => '0852-3456-7891', 'nilai' => '6.8', 'bidang' => 'Percetakan', 'status' => 'Aktif', 'kegiatan_count' => 3],
    ['kode' => 'PYD-014', 'nama' => 'PT Maju Mundur',           'kontak' => '0888-4567-8912', 'nilai' => '2.1', 'bidang' => 'Audio Visual', 'status' => 'Blacklist', 'kegiatan_count' => 2],
    ['kode' => 'PYD-018', 'nama' => 'CV Solusi Fiktif',         'kontak' => '0899-5678-9013', 'nilai' => '-',   'bidang' => 'IT Pengadaan', 'status' => 'Blacklist', 'kegiatan_count' => 1],
];

$daftarVendors    = array_filter($vendors, fn($v) => $v['status'] === 'Aktif');
$blacklistVendors = array_filter($vendors, fn($v) => $v['status'] === 'Blacklist');
$skorVendors      = array_filter($daftarVendors, fn($v) => $v['nilai'] !== '-');
usort($skorVendors, fn($a, $b) => floatval($b['nilai']) - floatval($a['nilai']));
$totalVendor   = count($daftarVendors);
$nilaiCount    = count($skorVendors);
$terbaikTop    = array_slice($skorVendors, 0, 3);
@endphp

<div class="space-y-6" x-data="vendorPage()">

    <!-- Top Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-5 flex items-center justify-between shadow-sm">
            <div>
                <p class="text-[13px] text-gray-500 dark:text-gray-400 font-medium mb-1">Total Vendor</p>
                <h3 class="text-3xl font-bold text-gray-900 dark:text-white leading-none">{{ $totalVendor }}</h3>
            </div>
            <div class="w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-5 flex items-center justify-between shadow-sm">
            <div>
                <p class="text-[13px] text-gray-500 dark:text-gray-400 font-medium mb-1">Nilai Bagus (≥ 8)</p>
                <h3 class="text-3xl font-bold text-emerald-500 leading-none">{{ count(array_filter($skorVendors, fn($v) => floatval($v['nilai']) >= 8)) }}</h3>
            </div>
            <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-5 flex items-center justify-between shadow-sm">
            <div>
                <p class="text-[13px] text-gray-500 dark:text-gray-400 font-medium mb-1">Atensi (5–7.9)</p>
                <h3 class="text-3xl font-bold text-amber-500 leading-none">{{ count(array_filter($skorVendors, fn($v) => floatval($v['nilai']) >= 5 && floatval($v['nilai']) < 8)) }}</h3>
            </div>
            <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 text-amber-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-5 flex items-center justify-between shadow-sm">
            <div>
                <p class="text-[13px] text-gray-500 dark:text-gray-400 font-medium mb-1">Blacklist</p>
                <h3 class="text-3xl font-bold text-red-500 leading-none">{{ count($blacklistVendors) }}</h3>
            </div>
            <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 text-red-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- TABS NAVIGATION -->
    <div class="border-b border-gray-200 dark:border-gray-700 font-medium">
        <ul class="flex flex-wrap -mb-px text-sm text-center">
            <li class="mr-2">
                <button @click="activeTab = 'daftar'" :class="activeTab === 'daftar' ? 'text-blue-600 border-blue-600 dark:text-blue-500 dark:border-blue-500' : 'border-transparent text-gray-500 hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300'" class="inline-block p-4 border-b-2 rounded-t-lg transition">
                    Daftar Vendor
                </button>
            </li>
            <li class="mr-2">
                <button @click="activeTab = 'terbaik'" :class="activeTab === 'terbaik' ? 'text-emerald-600 border-emerald-600 dark:text-emerald-500 dark:border-emerald-500' : 'border-transparent text-gray-500 hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300'" class="inline-block p-4 border-b-2 rounded-t-lg transition">
                    Vendor Terbaik
                </button>
            </li>
            <li class="mr-2">
                <button @click="activeTab = 'blacklist'" :class="activeTab === 'blacklist' ? 'text-red-600 border-red-600 dark:text-red-500 dark:border-red-500' : 'border-transparent text-gray-500 hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300'" class="inline-block p-4 border-b-2 rounded-t-lg transition">
                    Vendor Blacklist
                </button>
            </li>
        </ul>
    </div>

    <!-- TAB: DAFTAR VENDOR -->
    <div x-show="activeTab === 'daftar'" x-cloak>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden">
            <!-- Header Filters -->
            <div class="p-4 border-b border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div class="w-full sm:w-80 relative group">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Cari vendor..." class="border border-gray-200 bg-gray-50/50 dark:bg-gray-700 dark:border-gray-600 rounded-lg pl-9 pr-3 py-2 text-sm text-gray-700 dark:text-gray-200 w-full focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-colors">
                </div>
                <div class="flex w-full sm:w-auto items-center justify-end gap-3">
                    <div class="text-sm text-gray-600 dark:text-gray-400 flex items-center gap-2">
                        Show:
                        <select class="border border-gray-200 dark:border-gray-600 rounded-md px-2 py-1 text-sm bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none">
                            <option>10</option>
                            <option>25</option>
                            <option>50</option>
                        </select>
                    </div>
                    <button @click="bukaTambahPenyediaModal()" type="button" class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-primary/90">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Penyedia
                    </button>
                </div>
            </div>

            <!-- Table Data -->
            <div class="overflow-x-auto min-h-[400px] flex flex-col">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-300 text-xs font-bold border-b border-gray-100 dark:border-gray-700">
                        <tr>
                            <th class="px-6 py-4 whitespace-nowrap">Kode Vendor</th>
                            <th class="px-6 py-4 whitespace-nowrap">Nama Vendor</th>
                            <th class="px-6 py-4 whitespace-nowrap">Bidang</th>
                            <th class="px-6 py-4 whitespace-nowrap">Kontak</th>
                            <th class="px-6 py-4 whitespace-nowrap text-center">Jumlah Kegiatan</th>
                            <th class="px-6 py-4 whitespace-nowrap">Nilai</th>
                            <th class="px-6 py-4 whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 bg-white dark:bg-gray-800">
                        @foreach($daftarVendors as $vendor)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                            <td class="px-6 py-4 text-sm font-semibold text-gray-800 dark:text-gray-200">{{ $vendor['kode'] }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-200 font-medium">{{ $vendor['nama'] }}</td>
                            <td class="px-6 py-4">
                                <span class="text-[11px] bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 px-2.5 py-1 rounded-full font-semibold">{{ $vendor['bidang'] }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">{{ $vendor['kontak'] }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="text-sm font-bold text-gray-700 dark:text-gray-300">{{ $vendor['kegiatan_count'] }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-semibold px-2.5 py-1.5 rounded-lg">{{ $vendor['nilai'] }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <button
                                        type="button"
                                        @click="bukaEditPenyediaModal({
                                            kode: @js($vendor['kode']),
                                            direktur: 'Bambang Irawan',
                                            kontak: @js($vendor['kontak']),
                                            npwp: '06.789.012.3-456.000',
                                            alamat: 'Jl. Sudirman No. 45, Jakarta Selatan',
                                            bidang_usaha: @js($vendor['bidang'])
                                        })"
                                        class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center hover:bg-amber-200 transition-colors"
                                        title="Edit Vendor">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L12 15l-4 1 1-4 8.586-8.586z"></path></svg>
                                    </button>
                                    <a href="/penyedia/{{ $vendor['kode'] }}" class="w-8 h-8 rounded-lg bg-blue-100 text-blue-500 flex items-center justify-center hover:bg-blue-200 transition-colors" title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gray-50/50 dark:bg-gray-800/20 rounded-b-xl">
                <div class="text-[13px] text-gray-500 dark:text-gray-400 font-medium whitespace-nowrap">
                    Showing 1 to {{ count($daftarVendors) }} of {{ count($daftarVendors) }} entries
                </div>
                <div class="flex items-center gap-1.5">
                    <button class="px-3 py-1.5 border border-gray-200 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50 transition" disabled>&laquo;</button>
                    <button class="px-3 py-1.5 border border-primary rounded-lg bg-primary text-white font-medium shadow-sm transition">1</button>
                    <button class="px-3 py-1.5 border border-gray-200 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-500 hover:text-primary transition">&rsaquo;</button>
                    <button class="px-3 py-1.5 border border-gray-200 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-500 hover:text-primary transition">&raquo;</button>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB: VENDOR TERBAIK -->
    <div x-show="activeTab === 'terbaik'" x-cloak>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
            $rankColors = [
                1 => ['badge' => 'bg-amber-400', 'border' => 'border-amber-200 dark:border-amber-700/50', 'icon_bg' => 'bg-amber-100 dark:bg-amber-900/30', 'icon_text' => 'text-amber-600 dark:text-amber-400'],
                2 => ['badge' => 'bg-gray-400', 'border' => 'border-gray-200 dark:border-gray-700', 'icon_bg' => 'bg-gray-100 dark:bg-gray-700', 'icon_text' => 'text-gray-500'],
                3 => ['badge' => 'bg-orange-400', 'border' => 'border-orange-200 dark:border-orange-800/50', 'icon_bg' => 'bg-orange-100 dark:bg-orange-900/30', 'icon_text' => 'text-orange-600 dark:text-orange-400'],
            ];
            @endphp
            @foreach($skorVendors as $rank => $v)
            @php $r = $rank + 1; $rc = $rankColors[$r] ?? ['badge' => 'bg-gray-300', 'border' => 'border-gray-200 dark:border-gray-700', 'icon_bg' => 'bg-gray-100 dark:bg-gray-700', 'icon_text' => 'text-gray-500']; @endphp
            <div class="bg-white dark:bg-gray-800 border {{ $rc['border'] }} rounded-xl p-6 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 {{ $rc['badge'] }} text-white text-[10px] font-bold px-3 py-1 rounded-bl-lg">TOP #{{ $r }}</div>
                <div class="w-14 h-14 {{ $rc['icon_bg'] }} {{ $rc['icon_text'] }} rounded-full flex items-center justify-center mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h4 class="text-base font-bold text-gray-900 dark:text-white mb-1">{{ $v['nama'] }}</h4>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">{{ $v['bidang'] }}</p>
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg mb-3">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Skor Kinerja</p>
                        <p class="font-bold text-gray-800 dark:text-gray-200">{{ $v['nilai'] }} / 10</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Total Kegiatan</p>
                        <p class="font-bold text-gray-800 dark:text-gray-200">{{ $v['kegiatan_count'] }} kegiatan</p>
                    </div>
                </div>
                <a href="/penyedia/{{ $v['kode'] }}" class="block text-center text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">Lihat Detail →</a>
            </div>
            @endforeach
        </div>
    </div>

    <!-- TAB: VENDOR BLACKLIST -->
    <div x-show="activeTab === 'blacklist'" x-cloak>
        <div class="bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-800/50 rounded-lg p-4 mb-6 flex gap-4">
            <svg class="w-6 h-6 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
                <h3 class="font-semibold text-red-800 dark:text-red-400">Daftar Hitam Vendor (Blacklist)</h3>
                <p class="text-sm text-red-700 dark:text-red-300 mt-1">Vendor berikut tidak diperkenankan untuk mengikuti proses pengadaan baru maupun tender. Evaluasi ulang diperlukan untuk pemulihan status.</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto min-h-[300px] flex flex-col">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-800 dark:text-gray-300 text-xs font-bold border-b border-gray-100 dark:border-gray-700">
                        <tr>
                            <th class="px-6 py-4 whitespace-nowrap w-24">Kode</th>
                            <th class="px-6 py-4 whitespace-nowrap">Nama Vendor</th>
                            <th class="px-6 py-4 whitespace-nowrap">Bidang</th>
                            <th class="px-6 py-4 whitespace-nowrap">Tanggal Blacklist</th>
                            <th class="px-6 py-4">Alasan Sanksi</th>
                            <th class="px-6 py-4 whitespace-nowrap text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-300">
                        <tr class="hover:bg-red-50/50 dark:hover:bg-red-900/10 transition">
                            <td class="px-6 py-4 font-semibold">PYD-014</td>
                            <td class="px-6 py-4 font-medium dark:text-white">PT Maju Mundur</td>
                            <td class="px-6 py-4 text-gray-500">Audio Visual</td>
                            <td class="px-6 py-4">12 Oct 2025</td>
                            <td class="px-6 py-4 italic text-gray-500">Wanprestasi kontrak, proyek pengadaan sound system terlambat 3 bulan dan barang tidak lolos inspeksi BAST.</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-red-100 text-red-700 text-[10px] px-2 py-1 rounded font-bold">DIBLACKLIST</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-red-50/50 dark:hover:bg-red-900/10 transition">
                            <td class="px-6 py-4 font-semibold">PYD-018</td>
                            <td class="px-6 py-4 font-medium dark:text-white">CV Solusi Fiktif</td>
                            <td class="px-6 py-4 text-gray-500">IT Pengadaan</td>
                            <td class="px-6 py-4">01 Jan 2026</td>
                            <td class="px-6 py-4 italic text-gray-500">Memalsukan dokumen NPWP dan Akta Perusahaan pada tahap lelang pengadaan IT.</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-red-100 text-red-700 text-[10px] px-2 py-1 rounded font-bold">DIBLACKLIST</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <template x-teleport="body">
    <div x-show="showTambahPenyediaModal" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-900/60 px-4 py-8" @keydown.escape.window="tutupTambahPenyediaModal()">
        <div @click.away="tutupTambahPenyediaModal()" class="flex max-h-[calc(100vh-4rem)] w-full max-w-2xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-gray-800">
            <div class="flex items-start justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="modePenyedia === 'edit' ? 'Edit Penyedia' : 'Tambah Penyedia'"></h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Lengkapi data penyedia baru untuk dimasukkan ke daftar vendor.</p>
                </div>
                <button @click="tutupTambahPenyediaModal()" class="text-gray-400 transition hover:text-gray-600 dark:hover:text-gray-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="overflow-y-auto px-6 py-5">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Kode Vendor</label>
                        <input type="text" x-model="formPenyedia.kode" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Direktur</label>
                        <input type="text" x-model="formPenyedia.direktur" placeholder="Masukkan nama direktur" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Kontak</label>
                        <input type="text" x-model="formPenyedia.kontak" placeholder="Contoh: 0812-3456-7890" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">NPWP</label>
                        <input type="text" x-model="formPenyedia.npwp" placeholder="Contoh: 06.789.012.3-456.000" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat</label>
                        <textarea x-model="formPenyedia.alamat" rows="3" placeholder="Masukkan alamat penyedia" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Bidang Usaha</label>
                        <input type="text" x-model="formPenyedia.bidang_usaha" placeholder="Contoh: Pemeliharaan AC & Pendingin Ruangan" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                <button @click="tutupTambahPenyediaModal()" type="button" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">Batal</button>
                <button @click="simpanPenyedia()" type="button" class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-primary/90" x-text="modePenyedia === 'edit' ? 'Update Penyedia' : 'Simpan Penyedia'"></button>
            </div>
        </div>
    </div>
    </template>
</div>

<script>
function vendorPage() {
    return {
        activeTab: 'daftar',
        modePenyedia: 'tambah',
        showTambahPenyediaModal: false,
        formPenyedia: {},

        defaultFormPenyedia() {
            return {
                kode: 'PYD-019',
                direktur: '',
                kontak: '',
                npwp: '',
                alamat: '',
                bidang_usaha: ''
            };
        },

        bukaTambahPenyediaModal() {
            this.modePenyedia = 'tambah';
            this.formPenyedia = this.defaultFormPenyedia();
            this.showTambahPenyediaModal = true;
        },

        bukaEditPenyediaModal(vendor) {
            this.modePenyedia = 'edit';
            this.formPenyedia = {
                kode: vendor.kode || '',
                direktur: vendor.direktur || '',
                kontak: vendor.kontak || '',
                npwp: vendor.npwp || '',
                alamat: vendor.alamat || '',
                bidang_usaha: vendor.bidang_usaha || ''
            };
            this.showTambahPenyediaModal = true;
        },

        tutupTambahPenyediaModal() {
            this.showTambahPenyediaModal = false;
        },

        simpanPenyedia() {
            alert((this.modePenyedia === 'edit' ? 'Data penyedia "' : 'Data penyedia "') + (this.formPenyedia.direktur || 'baru') + (this.modePenyedia === 'edit' ? '" berhasil diperbarui.' : '" berhasil disimpan.'));
            this.tutupTambahPenyediaModal();
        },

        init() {
            this.formPenyedia = this.defaultFormPenyedia();
        }
    };
}
</script>
@endsection
