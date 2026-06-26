@extends('layouts.app')

@section('title', 'Daftar Kegiatan')

@section('content')
@php
    $kegiatan = [
        ['no' => 1, 'kode' => '532111-SH2.LEMARI.93H1/HPS/01/GI/2026', 'nama' => 'Pengadaan Laptop Pimpinan Komisi', 'pic' => 'Ahmad Subardjo', 'tanggal' => '11 April 2026', 'nilai' => 'Rp 50.000.000', 'status' => 'Selesai', 'progress' => 100],
        ['no' => 2, 'kode' => '532111-SH2.LEMARI.93H1/SKP/02/GI/2026', 'nama' => 'Perbaikan Sound System Ruangan', 'pic' => 'Budi Santoso', 'tanggal' => '12 April 2026', 'nilai' => 'Rp 75.000.000', 'status' => 'Pengisian Tahapan', 'progress' => 40],
        ['no' => 3, 'kode' => '532111-SH2.LEMARI.93N1/DP/01/GI/2026', 'nama' => 'Konsumsi Rapat Kerja Baleg', 'pic' => 'Siti Aminah', 'tanggal' => '13 April 2026', 'nilai' => 'Rp 15.000.000', 'status' => 'Selesai', 'progress' => 100],
        ['no' => 4, 'kode' => '532111-SH2.MEJA.93N1/UND/01/GI/2026', 'nama' => 'Pengadaan Meja Rapat Komisi', 'pic' => 'Diana Putri', 'tanggal' => '14 April 2026', 'nilai' => 'Rp 35.000.000', 'status' => 'Pengisian Tahapan', 'progress' => 60],
        ['no' => 5, 'kode' => '532111-SH2.KURSI.93N1/LAS/01/GI/2026', 'nama' => 'Pengadaan Kursi Tunggu', 'pic' => 'Andi Wijaya', 'tanggal' => '15 April 2026', 'nilai' => 'Rp 20.000.000', 'status' => 'Pengisian Tahapan', 'progress' => 80],
    ];
@endphp
<div x-data="daftarKegiatanTable(@js($kegiatan))" class="space-y-6">

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex flex-col justify-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary/10 dark:bg-primary/20 text-primary rounded-lg flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white truncate">Rp 528.062.110</h3>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400 tracking-wide uppercase truncate">Total Nilai Kontrak</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex flex-col justify-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary/10 dark:bg-primary/20 text-primary rounded-lg flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white truncate">Rp 0</h3>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400 tracking-wide uppercase truncate">Total Realisasi</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex flex-col justify-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary/10 dark:bg-primary/20 text-primary rounded-lg flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white truncate">7</h3>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400 tracking-wide uppercase truncate">Total Kegiatan</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex flex-col justify-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-lg flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white truncate">Rp 0</h3>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400 tracking-wide uppercase truncate">Belanja Modal Tanah</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex flex-col justify-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-lg flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white truncate">Rp 187.500.000</h3>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400 tracking-wide uppercase truncate">Belanja Modal Peralatan/ Mesin</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex flex-col justify-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-lg flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white truncate">Rp 335.562.110</h3>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400 tracking-wide uppercase truncate">Belanja Modal Gedung Bangunan</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex flex-col justify-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-lg flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white truncate">Rp 5.000.000</h3>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400 tracking-wide uppercase truncate">Belanja Modal Jalan & Irigasi</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4 flex flex-col justify-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 rounded-lg flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-base font-bold text-gray-900 dark:text-white truncate">Rp 0</h3>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400 tracking-wide uppercase truncate">Belanja Modal Lainnya</p>
                </div>
            </div>
        </div>

    </div>

    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm">
        
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2">
                <select class="border border-gray-300 dark:border-gray-600 text-sm rounded bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-3 py-1.5 focus:outline-none">
                    <option>2026</option>
                </select>
                <select class="border border-gray-300 dark:border-gray-600 text-sm rounded bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-3 py-1.5 focus:outline-none">
                    <option>10</option>
                    <option>25</option>
                    <option>50</option>
                </select>
                <span class="text-sm text-gray-500 dark:text-gray-400">entries per page</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <label class="text-sm text-gray-500 dark:text-gray-400">Search:</label>
                <input type="text" class="border border-gray-300 dark:border-gray-600 rounded bg-gray-50 dark:bg-gray-700 px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-gray-300">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 text-sm font-semibold border-b border-gray-200 dark:border-gray-700">
                        <th class="px-4 py-3 whitespace-nowrap">
                            <button type="button" @click="toggleSort('no')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>No</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('no')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 whitespace-nowrap">
                            <button type="button" @click="toggleSort('kode')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Kode Kegiatan</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('kode')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 whitespace-nowrap">
                            <button type="button" @click="toggleSort('nama')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Nama Kegiatan</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('nama')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 whitespace-nowrap">
                            <button type="button" @click="toggleSort('pic')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Nama P.I.C</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('pic')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 whitespace-nowrap">
                            <button type="button" @click="toggleSort('tanggal')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Tanggal Pengadaan</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('tanggal')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 whitespace-nowrap">
                            <button type="button" @click="toggleSort('nilai')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Nilai Anggaran</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('nilai')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 whitespace-nowrap">
                            <button type="button" @click="toggleSort('status')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Status</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('status')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 whitespace-nowrap">
                            <button type="button" @click="toggleSort('progress')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Progress</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('progress')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 dark:text-gray-300 divide-y divide-gray-100 dark:divide-gray-700">
                    <template x-for="item in sortedKegiatan" :key="`${item.no}-${item.kode}`">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                            <td class="px-4 py-3" x-text="item.no"></td>
                            <td class="px-4 py-3 font-medium text-gray-700 dark:text-gray-300" x-text="item.kode"></td>
                            <td class="px-4 py-3" x-text="item.nama"></td>
                            <td class="px-4 py-3 text-gray-800 dark:text-gray-200" x-text="item.pic"></td>
                            <td class="px-4 py-3" x-text="item.tanggal"></td>
                            <td class="px-4 py-3 whitespace-nowrap" x-text="item.nilai"></td>
                            <td class="px-4 py-3">
                                <span class="text-xs px-2 py-1 rounded font-medium whitespace-nowrap"
                                      :class="item.status === 'Pengisian Tahapan' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300'"
                                      x-text="item.status"></span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 w-24">
                                    <div class="w-full bg-gray-200 rounded-full h-1.5 dark:bg-gray-700">
                                        <div class="h-1.5 rounded-full"
                                             :class="item.progress < 100 ? 'bg-blue-500 dark:bg-blue-400' : 'bg-emerald-500 dark:bg-emerald-400'"
                                             :style="`width: ${item.progress}%`"></div>
                                    </div>
                                    <span class="text-xs text-gray-500 whitespace-nowrap" x-text="`${item.progress}%`"></span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a :href="`/rencana-kegiatan/detail?kegiatan=${encodeURIComponent(item.nama)}&progress=${item.progress}`" class="p-1 rounded bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 text-gray-500 hover:text-gray-700 shadow-sm inline-block leading-none" title="Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    <template x-if="item.progress < 100">
                                        <a href="/kegiatan/proses" class="p-1 rounded bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 text-gray-500 hover:text-gray-700 shadow-sm inline-block leading-none" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>
                                    </template>
                                    <template x-if="item.progress >= 100">
                                        <a href="/kegiatan/proses" class="p-1 rounded bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 text-emerald-500 hover:text-emerald-700 shadow-sm inline-block leading-none" title="Lihat Riwayat">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </a>
                                    </template>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gray-50/50 dark:bg-gray-800/50 rounded-b-lg">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Showing 1 to 7 of 7 entries
            </div>
            <div class="flex items-center gap-1">
                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50" disabled>&laquo;</button>
                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50" disabled>&lsaquo;</button>
                <button class="px-3 py-1 border border-gray-300 rounded bg-gray-200 text-gray-800 dark:bg-gray-600 dark:border-gray-500 dark:text-white font-medium">1</button>
                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50" disabled>&rsaquo;</button>
                <button class="px-3 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50" disabled>&raquo;</button>
            </div>
        </div>

    </div>

</div>

<script>
function daftarKegiatanTable(kegiatan) {
    return {
        kegiatan: kegiatan,
        sortField: 'no',
        sortDirection: 'asc',
        get sortedKegiatan() {
            return [...this.kegiatan].sort((a, b) => {
                const direction = this.sortDirection === 'asc' ? 1 : -1;
                return this.compareValues(a[this.sortField], b[this.sortField]) * direction;
            });
        },
        toggleSort(field) {
            if (this.sortField === field) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
                return;
            }

            this.sortField = field;
            this.sortDirection = 'asc';
        },
        sortIcon(field) {
            if (this.sortField !== field) {
                return '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4 4 4M16 17l-4 4-4-4M12 3v18"></path></svg>';
            }

            if (this.sortDirection === 'asc') {
                return '<svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>';
            }

            return '<svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>';
        },
        compareValues(a, b) {
            if (['no', 'progress'].includes(this.sortField)) {
                return Number(a) - Number(b);
            }

            if (this.sortField === 'tanggal') {
                return this.parseTanggalIndonesia(a) - this.parseTanggalIndonesia(b);
            }

            if (this.sortField === 'nilai') {
                return this.parseRupiah(a) - this.parseRupiah(b);
            }

            return String(a).localeCompare(String(b), 'id', { sensitivity: 'base' });
        },
        parseRupiah(value) {
            return Number(String(value).replace(/[^\d]/g, '')) || 0;
        },
        parseTanggalIndonesia(value) {
            const bulan = {
                januari: 0,
                februari: 1,
                maret: 2,
                april: 3,
                mei: 4,
                juni: 5,
                juli: 6,
                agustus: 7,
                september: 8,
                oktober: 9,
                november: 10,
                desember: 11
            };

            const match = String(value).toLowerCase().match(/^(\d{1,2})\s+([a-z]+)\s+(\d{4})$/);
            if (!match) return 0;

            const [, day, monthName, year] = match;
            return new Date(Number(year), bulan[monthName], Number(day)).getTime();
        }
    }
}
</script>
@endsection
