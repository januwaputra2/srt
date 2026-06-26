@extends('layouts.app')

@section('title', 'Master Data Pejabat')

@section('content')
<div class="space-y-6" x-data="pejabatManager()">

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @php
        $jabatanStats = [
            ['label' => 'Total Pejabat', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'color' => 'text-blue-600 dark:text-blue-400', 'bg' => 'bg-blue-50 dark:bg-blue-900/20', 'value' => '12'],
            ['label' => 'PA / KPA', 'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'color' => 'text-violet-600 dark:text-violet-400', 'bg' => 'bg-violet-50 dark:bg-violet-900/20', 'value' => '2'],
            ['label' => 'PPK', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'color' => 'text-indigo-600 dark:text-indigo-400', 'bg' => 'bg-indigo-50 dark:bg-indigo-900/20', 'value' => '3'],
            ['label' => 'Pejabat Pengadaan', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'color' => 'text-sky-600 dark:text-sky-400', 'bg' => 'bg-sky-50 dark:bg-sky-900/20', 'value' => '2'],
            ['label' => 'Pokja Pemilihan', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'color' => 'text-emerald-600 dark:text-emerald-400', 'bg' => 'bg-emerald-50 dark:bg-emerald-900/20', 'value' => '3'],
            ['label' => 'Pejabat Penerima', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'text-amber-600 dark:text-amber-400', 'bg' => 'bg-amber-50 dark:bg-amber-900/20', 'value' => '2'],
        ];
        @endphp
        @foreach($jabatanStats as $stat)
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-3.5 shadow-sm flex flex-col gap-2">
            <div class="w-8 h-8 {{ $stat['bg'] }} {{ $stat['color'] }} rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/></svg>
            </div>
            <div>
                <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $stat['value'] }}</p>
                <p class="text-[10px] text-gray-500 dark:text-gray-400 uppercase tracking-wide leading-tight mt-0.5">{{ $stat['label'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Table Card --}}
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden">

        {{-- Table Header Controls --}}
        <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div class="flex items-center gap-2 flex-wrap">
                <h3 class="font-bold text-gray-800 dark:text-white text-sm">Daftar Pejabat</h3>
                <select x-model="filterJabatan" class="text-xs border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Jabatan</option>
                    <option value="PA">PA (Pengguna Anggaran)</option>
                    <option value="KPA">KPA (Kuasa PA)</option>
                    <option value="PPK">PPK (Pejabat Pembuat Komitmen)</option>
                    <option value="PP">Pejabat Pengadaan</option>
                    <option value="Pokja">Pokja Pemilihan</option>
                    <option value="Penerima">Pejabat Penerima Hasil</option>
                </select>
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <div class="relative flex-1 sm:flex-none">
                    <svg class="absolute left-2.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input x-model="searchQuery" type="text" placeholder="Cari nama / NIP..." class="pl-8 pr-3 py-1.5 text-xs border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full sm:w-52">
                </div>
                <button @click="openCreate()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition whitespace-nowrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah
                </button>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs uppercase tracking-wide text-gray-500 dark:text-gray-300 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-4 py-3 w-10">No</th>
                        <th class="px-4 py-3">Nama Lengkap</th>
                        <th class="px-4 py-3">NIP</th>
                        <th class="px-4 py-3">Jabatan</th>
                        <th class="px-4 py-3">Pangkat / Golongan</th>
                        <th class="px-4 py-3">Unit Kerja</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-300">
                    <template x-for="(p, idx) in paginatedPejabat" :key="p.id">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40 transition">
                            <td class="px-4 py-3 text-gray-500 dark:text-gray-400 text-xs" x-text="(currentPage - 1) * itemsPerPage + idx + 1"></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shrink-0">
                                        <span class="text-[10px] font-bold text-white" x-text="p.nama.split(' ').map(w => w[0]).slice(0,2).join('')"></span>
                                    </div>
                                    <span class="font-semibold text-gray-800 dark:text-white text-sm" x-text="p.nama"></span>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-600 dark:text-gray-400" x-text="p.nip"></td>
                            <td class="px-4 py-3">
                                <span class="inline-block text-xs px-2 py-1 rounded-full font-semibold whitespace-nowrap"
                                    :class="{
                                        'bg-violet-100 text-violet-700 dark:bg-violet-900/40 dark:text-violet-300': p.jabatan === 'PA',
                                        'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-300': p.jabatan === 'KPA',
                                        'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300': p.jabatan === 'PPK',
                                        'bg-sky-100 text-sky-700 dark:bg-sky-900/40 dark:text-sky-300': p.jabatan === 'PP',
                                        'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300': p.jabatan === 'Pokja',
                                        'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300': p.jabatan === 'Penerima',
                                    }"
                                    x-text="jabatanLabel(p.jabatan)">
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400" x-text="p.pangkat"></td>
                            <td class="px-4 py-3 text-xs text-gray-600 dark:text-gray-400" x-text="p.unit"></td>
                            <td class="px-4 py-3">
                                <div class="flex justify-center gap-1.5">
                                    <button @click="openEdit(p)" class="p-1.5 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-500 hover:text-blue-600 hover:border-blue-300 dark:hover:border-blue-500 transition" title="Edit">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button @click="deletePejabat(p.id)" class="p-1.5 rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-500 hover:text-red-600 hover:border-red-300 dark:hover:border-red-500 transition" title="Hapus">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredPejabatData.length === 0">
                        <td colspan="7" class="px-4 py-10 text-center text-sm text-gray-400 dark:text-gray-500">
                            <svg class="w-10 h-10 mx-auto mb-2 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Tidak ada data pejabat yang ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Table Footer --}}
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 flex flex-col sm:flex-row justify-between items-center gap-3">
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Menampilkan <span class="font-semibold text-gray-700 dark:text-gray-200" x-text="filteredPejabatData.length > 0 ? (currentPage - 1) * itemsPerPage + 1 : 0"></span> - 
                <span class="font-semibold text-gray-700 dark:text-gray-200" x-text="Math.min(currentPage * itemsPerPage, filteredPejabatData.length)"></span> dari 
                <span class="font-semibold text-gray-700 dark:text-gray-200" x-text="filteredPejabatData.length"></span> pejabat
            </p>
            <div class="flex items-center gap-1">
                <button @click="currentPage = 1" :disabled="currentPage === 1" class="px-2.5 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-600 transition">&laquo;</button>
                <button @click="currentPage--" :disabled="currentPage === 1" class="px-2.5 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-600 transition">&lsaquo;</button>
                
                <template x-for="page in totalPages" :key="page">
                    <button @click="currentPage = page" 
                        class="px-2.5 py-1 text-xs border rounded transition"
                        :class="currentPage === page ? 'border-blue-600 bg-blue-600 text-white font-medium' : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600'"
                        x-text="page">
                    </button>
                </template>

                <button @click="currentPage++" :disabled="currentPage === totalPages" class="px-2.5 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-600 transition">&rsaquo;</button>
                <button @click="currentPage = totalPages" :disabled="currentPage === totalPages" class="px-2.5 py-1 border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-500 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-600 transition">&raquo;</button>
            </div>
        </div>
    </div>

    {{-- ========= MODAL TAMBAH / EDIT ========= --}}
    <template x-teleport="body">
        <div x-show="showModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             x-cloak
             style="z-index: 9999;"
             class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
             @keydown.escape.window="showModal = false">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showModal = false"></div>

        {{-- Modal panel --}}
        <div class="relative z-10 w-full max-w-lg bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95">

            {{-- Modal Header --}}
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 dark:text-white text-sm" x-text="isEdit ? 'Edit Data Pejabat' : 'Tambah Pejabat Baru'"></h3>
                </div>
                <button @click="showModal = false" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="px-5 py-5 space-y-4">

                {{-- Nama --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input x-model="form.nama" type="text" placeholder="cth. Dr. H. Ahmad Wahyudi, S.H., M.H." class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>

                {{-- NIP --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1.5">NIP</label>
                    <input x-model="form.nip" type="text" placeholder="cth. 196805121990031002" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200 font-mono focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>

                {{-- Jabatan & Pangkat --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1.5">Jabatan <span class="text-red-500">*</span></label>
                        <select x-model="form.jabatan" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <option value="">-- Pilih Jabatan --</option>
                            <option value="PA">PA (Pengguna Anggaran)</option>
                            <option value="KPA">KPA (Kuasa PA)</option>
                            <option value="PPK">PPK (Pejabat Pembuat Komitmen)</option>
                            <option value="PP">Pejabat Pengadaan</option>
                            <option value="Pokja">Pokja Pemilihan</option>
                            <option value="Penerima">Pejabat Penerima Hasil</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1.5">Pangkat / Golongan</label>
                        <input x-model="form.pangkat" type="text" placeholder="cth. Pembina / IV-a" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    </div>
                </div>

                {{-- Unit Kerja --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 dark:text-gray-300 mb-1.5">Unit Kerja / Satuan Kerja</label>
                    <input x-model="form.unit" type="text" placeholder="cth. Biro Pengadaan Barang dan Jasa Setjen DPR RI" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                </div>

                {{-- Info Box --}}
                <div class="flex gap-2.5 p-3 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800">
                    <svg class="w-4 h-4 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-xs text-blue-700 dark:text-blue-300">Data pejabat ini akan digunakan secara otomatis sebagai penanda tangan pada dokumen pengadaan yang di-generate.</p>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="px-5 py-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-2">
                <button @click="showModal = false" class="px-4 py-2 rounded-lg text-xs font-semibold text-gray-600 dark:text-gray-300 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                    Batal
                </button>
                <button @click="savePejabat()" class="px-5 py-2 rounded-lg text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white transition"
                    :disabled="!form.nama || !form.jabatan"
                    :class="(!form.nama || !form.jabatan) ? 'opacity-50 cursor-not-allowed' : ''">
                    <span x-text="isEdit ? 'Simpan Perubahan' : 'Tambah Pejabat'"></span>
                </button>
            </div>
        </div>
    </div>
    </template>

    {{-- Notifikasi Toast --}}
    <div x-show="toast.show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak
         class="fixed bottom-6 right-6 z-[300] flex items-center gap-3 px-4 py-3 rounded-xl shadow-xl text-sm font-medium text-white"
         :class="toast.type === 'success' ? 'bg-emerald-600' : 'bg-red-600'">
        <svg x-show="toast.type === 'success'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <svg x-show="toast.type === 'error'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        <span x-text="toast.message"></span>
    </div>

</div>

<script>
function pejabatManager() {
    return {
        showModal: false,
        isEdit: false,
        searchQuery: '',
        filterJabatan: '',
        toast: { show: false, message: '', type: 'success' },
        form: { id: null, nama: '', nip: '', jabatan: '', pangkat: '', unit: '' },
        pejabat: [
            { id: 1, nama: 'Dr. H. Indra Iskandar, S.IP., M.Si.', nip: '197208151997031006', jabatan: 'PA', pangkat: 'Pembina Utama / IV-e', unit: 'Sekretariat Jenderal DPR RI' },
            { id: 2, nama: 'Drs. Supriatno Adi, M.M.', nip: '196503281990031003', jabatan: 'KPA', pangkat: 'Pembina Utama Muda / IV-c', unit: 'Biro Pengadaan Barang dan Jasa' },
            { id: 3, nama: 'Ir. Budi Hartono Susilo, S.T., M.T.', nip: '197104221999031002', jabatan: 'PPK', pangkat: 'Pembina / IV-a', unit: 'Biro Umum Setjen DPR RI' },
            { id: 4, nama: 'Dra. Sri Wahyuni Rahayu, M.Si.', nip: '196906151997032001', jabatan: 'PPK', pangkat: 'Pembina / IV-a', unit: 'Biro SDM Setjen DPR RI' },
            { id: 5, nama: 'Hendra Kusuma Wijaya, S.H.', nip: '198002102005011003', jabatan: 'PPK', pangkat: 'Penata Tingkat I / III-d', unit: 'Biro Pengadaan Barang dan Jasa' },
            { id: 6, nama: 'Dewi Anggraeni Putri, S.E., M.Ak.', nip: '198507182010012015', jabatan: 'PP', pangkat: 'Penata / III-c', unit: 'Biro Keuangan Setjen DPR RI' },
            { id: 7, nama: 'Reza Firmansyah, S.T.', nip: '199001252015031006', jabatan: 'PP', pangkat: 'Penata Muda Tingkat I / III-b', unit: 'Biro Pengadaan Barang dan Jasa' },
            { id: 8, nama: 'Agus Setiawan, S.H., M.H.', nip: '198211142008011005', jabatan: 'Pokja', pangkat: 'Penata / III-c', unit: 'Biro Pengadaan Barang dan Jasa' },
            { id: 9, nama: 'Nita Kurniasih, S.E.', nip: '199203102016032002', jabatan: 'Pokja', pangkat: 'Penata Muda / III-a', unit: 'Biro Pengadaan Barang dan Jasa' },
            { id: 10, nama: 'Yusuf Abdurrahman, S.T.', nip: '198804122013031007', jabatan: 'Pokja', pangkat: 'Penata Muda Tingkat I / III-b', unit: 'Biro Umum Setjen DPR RI' },
            { id: 11, nama: 'Fitri Handayani, S.Sos.', nip: '199106052017042001', jabatan: 'Penerima', pangkat: 'Penata Muda / III-a', unit: 'Biro Pengadaan Barang dan Jasa' },
            { id: 12, nama: 'Dian Permana Putra, S.T.', nip: '199305222018031003', jabatan: 'Penerima', pangkat: 'Penata Muda / III-a', unit: 'Biro Umum Setjen DPR RI' },
        ],
        nextId: 13,

        currentPage: 1,
        itemsPerPage: 5,
        
        init() {
            this.$watch('searchQuery', () => this.currentPage = 1);
            this.$watch('filterJabatan', () => this.currentPage = 1);
        },

        get filteredPejabatData() {
            return this.pejabat.filter(p => {
                const matchSearch = this.searchQuery === '' ||
                    p.nama.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    p.nip.includes(this.searchQuery);
                const matchJabatan = this.filterJabatan === '' || p.jabatan === this.filterJabatan;
                return matchSearch && matchJabatan;
            });
        },

        get totalPages() {
            return Math.ceil(this.filteredPejabatData.length / this.itemsPerPage) || 1;
        },

        get paginatedPejabat() {
            const start = (this.currentPage - 1) * this.itemsPerPage;
            const end = start + this.itemsPerPage;
            return this.filteredPejabatData.slice(start, end);
        },

        jabatanLabel(kode) {
            const map = {
                'PA': 'PA',
                'KPA': 'KPA',
                'PPK': 'PPK',
                'PP': 'Pej. Pengadaan',
                'Pokja': 'Pokja Pemilihan',
                'Penerima': 'Pej. Penerima',
            };
            return map[kode] || kode;
        },

        openCreate() {
            this.isEdit = false;
            this.form = { id: null, nama: '', nip: '', jabatan: '', pangkat: '', unit: '' };
            this.showModal = true;
        },

        openEdit(p) {
            this.isEdit = true;
            this.form = { ...p };
            this.showModal = true;
        },

        savePejabat() {
            if (!this.form.nama || !this.form.jabatan) return;

            if (this.isEdit) {
                const idx = this.pejabat.findIndex(p => p.id === this.form.id);
                if (idx !== -1) this.pejabat[idx] = { ...this.form };
                this.showToast('Data pejabat berhasil diperbarui.', 'success');
            } else {
                this.pejabat.push({ ...this.form, id: this.nextId++ });
                this.showToast('Pejabat baru berhasil ditambahkan.', 'success');
            }

            this.showModal = false;
        },

        deletePejabat(id) {
            if (!confirm('Hapus data pejabat ini?')) return;
            this.pejabat = this.pejabat.filter(p => p.id !== id);
            this.showToast('Data pejabat berhasil dihapus.', 'success');
        },

        showToast(message, type = 'success') {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 3000);
        }
    }
}
</script>
@endsection
