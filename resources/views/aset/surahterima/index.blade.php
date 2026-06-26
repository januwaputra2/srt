@extends('layouts.app')

@section('title', 'Monitoring')

@section('content')
<div class="space-y-6">

    <!-- Top Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-5 flex items-center gap-4 shadow-sm">
            <div class="w-10 h-10 bg-primary/10 dark:bg-primary/20 text-primary rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white leading-none mb-1">8</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 tracking-wide uppercase">Total Pekerjaan</p>
            </div>
        </div>
        
        <!-- Card 2 -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-5 flex items-center gap-4 shadow-sm">
            <div class="w-10 h-10 bg-primary/10 dark:bg-primary/20 text-primary rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white leading-none mb-1">4</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 tracking-wide uppercase">Pekerjaan Selesai</p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-5 flex items-center gap-4 shadow-sm">
            <div class="w-10 h-10 bg-primary/10 dark:bg-primary/20 text-primary rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white leading-none mb-1">4</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 tracking-wide uppercase">Belum Selesai</p>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-5 flex items-center gap-4 shadow-sm">
            <div class="w-10 h-10 bg-primary/10 dark:bg-primary/20 text-primary rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white leading-none mb-1">50%</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 tracking-wide uppercase">Progress Penyelesaian</p>
            </div>
        </div>
    </div>

    <!-- List Monitoring -->
    @php
        $pekerjaanSelesai = [
            ['no' => 1, 'kode' => '532111-SH2.LEMARI.93N1/BAST/01/GI/2026', 'pekerjaan' => 'Pengadaan Kursi Rapat Komisi I DPR', 'satker' => 'Sekretariat Komisi I', 'tanggal' => '05-04-2026'],
            ['no' => 2, 'kode' => '532111-SH2.LEMARI.93N1/BAST/02/GI/2026', 'pekerjaan' => 'Instalasi Sistem Audio Ruang Sidang DPR', 'satker' => 'Bagian Rumah Tangga DPR', 'tanggal' => '06-04-2026'],
            ['no' => 3, 'kode' => '532111-SH2.LEMARI.93N1/BAST/03/GI/2026', 'pekerjaan' => 'Renovasi Ringan Ruang Aspirasi DPR', 'satker' => 'Sekretariat Jenderal DPR', 'tanggal' => '07-04-2026'],
            ['no' => 4, 'kode' => '532111-SH2.LEMARI.93N1/BAST/04/GI/2026', 'pekerjaan' => 'Penguatan Jaringan Internet Gedung Nusantara', 'satker' => 'Pusat Data DPR', 'tanggal' => '08-04-2026'],
        ];

        $pekerjaanBelumSelesai = [
            ['no' => 1, 'kode' => '532111-SH2.LEMARI.93N1/BAST/05/GI/2026', 'pekerjaan' => 'Pengadaan Display LED Ruang Komisi II DPR', 'satker' => 'Sekretariat Komisi II', 'tanggal' => '11-04-2026'],
            ['no' => 2, 'kode' => '532111-SH2.LEMARI.93N1/BAST/06/GI/2026', 'pekerjaan' => 'Penataan Ulang Ruang Rapat Badan Anggaran', 'satker' => 'Sekretariat Banggar', 'tanggal' => '12-04-2026'],
            ['no' => 3, 'kode' => '532111-SH2.LEMARI.93N1/BAST/07/GI/2026', 'pekerjaan' => 'Pengadaan Meja Kerja Fraksi DPR', 'satker' => 'Bagian Umum DPR', 'tanggal' => '13-04-2026'],
            ['no' => 4, 'kode' => '532111-SH2.LEMARI.93N1/BAST/08/GI/2026', 'pekerjaan' => 'Peremajaan Perangkat Video Conference DPR', 'satker' => 'Pusat Data DPR', 'tanggal' => '14-04-2026'],
        ];
    @endphp

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 bg-emerald-50/60 dark:bg-emerald-900/20">
                <h3 class="text-sm font-bold text-emerald-700 dark:text-emerald-300">List Pekerjaan Selesai</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 dark:bg-gray-700/40 text-gray-600 dark:text-gray-300 text-xs font-semibold border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Pekerjaan</th>
                            <th class="px-4 py-3">Satker</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-300">
                        @foreach($pekerjaanSelesai as $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                <td class="px-4 py-3">{{ $item['no'] }}</td>
                                <td class="px-4 py-3 font-medium">{{ $item['kode'] }}</td>
                                <td class="px-4 py-3">{{ $item['pekerjaan'] }}</td>
                                <td class="px-4 py-3">{{ $item['satker'] }}</td>
                                <td class="px-4 py-3">{{ $item['tanggal'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="bg-emerald-100 text-emerald-700 text-xs px-2 py-1 rounded dark:bg-emerald-900/40 dark:text-emerald-300 font-medium">Selesai</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 bg-amber-50/70 dark:bg-amber-900/20">
                <h3 class="text-sm font-bold text-amber-700 dark:text-amber-300">List Pekerjaan Belum Selesai</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 dark:bg-gray-700/40 text-gray-600 dark:text-gray-300 text-xs font-semibold border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Pekerjaan</th>
                            <th class="px-4 py-3">Satker</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-300">
                        @foreach($pekerjaanBelumSelesai as $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                <td class="px-4 py-3">{{ $item['no'] }}</td>
                                <td class="px-4 py-3 font-medium">{{ $item['kode'] }}</td>
                                <td class="px-4 py-3">{{ $item['pekerjaan'] }}</td>
                                <td class="px-4 py-3">{{ $item['satker'] }}</td>
                                <td class="px-4 py-3">{{ $item['tanggal'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="bg-amber-100 text-amber-700 text-xs px-2 py-1 rounded dark:bg-amber-900/40 dark:text-amber-300 font-medium">Belum Selesai</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
