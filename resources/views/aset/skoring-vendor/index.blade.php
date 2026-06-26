@extends('layouts.app')

@section('title', 'Skoring Penyedia')

@section('content')
<div
    x-data="{
        kategoriAktif: 'Furniture & Interior',
        urutan: 'terbagus',
        vendors: [
            { nama: 'PT Kayu Custom Nusantara', kategori: 'Furniture & Interior', nilai: 96, proyek: 18, ketepatan: '98%' },
            { nama: 'PT Sarpras Cipta Persada', kategori: 'Furniture & Interior', nilai: 89, proyek: 14, ketepatan: '92%' },
            { nama: 'PT Interior Gedung DPR', kategori: 'Furniture & Interior', nilai: 84, proyek: 10, ketepatan: '86%' },
            { nama: 'CV Mebel Kreatif Utama', kategori: 'Furniture & Interior', nilai: 65, proyek: 7, ketepatan: '75%' },
            { nama: 'PT Audio Visual Teknologi', kategori: 'IT & Telekomunikasi', nilai: 95, proyek: 21, ketepatan: '98%' },
            { nama: 'PT Jaringan Komunikasi DPR', kategori: 'IT & Telekomunikasi', nilai: 88, proyek: 16, ketepatan: '94%' },
            { nama: 'PT Digital Perangkat Negeri', kategori: 'IT & Telekomunikasi', nilai: 72, proyek: 9, ketepatan: '84%' },
            { nama: 'CV Elektronik Prima Jaya', kategori: 'IT & Telekomunikasi', nilai: 58, proyek: 6, ketepatan: '71%' },
        ],
        get hasil() {
            const dataKategori = this.vendors.filter(v => v.kategori === this.kategoriAktif);
            return [...dataKategori].sort((a, b) => this.urutan === 'terbagus' ? b.nilai - a.nilai : a.nilai - b.nilai);
        },
        get topVendor() {
            return this.hasil.length ? this.hasil[0] : null;
        },
        get bottomVendor() {
            return this.hasil.length ? this.hasil[this.hasil.length - 1] : null;
        },
        get rataRata() {
            if (!this.hasil.length) return 0;
            const total = this.hasil.reduce((acc, item) => acc + item.nilai, 0);
            return Math.round(total / this.hasil.length);
        }
    }"
    class="space-y-6"
>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Kategori Aktif</p>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mt-1" x-text="kategoriAktif"></h3>
            <p class="text-xs text-gray-400 mt-2">Total vendor: <span class="font-semibold" x-text="hasil.length"></span></p>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Nilai Rata-rata</p>
            <h3 class="text-xl font-bold text-indigo-600 dark:text-indigo-400 mt-1" x-text="rataRata"></h3>
            <p class="text-xs text-gray-400 mt-2">Skala 0 - 100</p>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Vendor Teratas</p>
            <h3 class="text-sm font-bold text-emerald-600 dark:text-emerald-400 mt-1 truncate" x-text="topVendor ? topVendor.nama : '-'"></h3>
            <p class="text-xs text-gray-400 mt-2">Skor: <span class="font-semibold" x-text="topVendor ? topVendor.nilai : '-'"></span></p>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Vendor Terendah</p>
            <h3 class="text-sm font-bold text-rose-600 dark:text-rose-400 mt-1 truncate" x-text="bottomVendor ? bottomVendor.nama : '-'"></h3>
            <p class="text-xs text-gray-400 mt-2">Skor: <span class="font-semibold" x-text="bottomVendor ? bottomVendor.nilai : '-'"></span></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-3">Kategori Vendor</label>
            <select x-model="kategoriAktif" class="w-full sm:max-w-xs border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200 px-4 py-2 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-primary/50 cursor-pointer transition">
                <option value="Furniture & Interior">Furniture & Interior</option>
                <option value="IT & Telekomunikasi">IT & Telekomunikasi</option>
            </select>
        </div>

        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">Mode Sorting</p>
            <div class="inline-flex bg-gray-100 dark:bg-gray-700 p-1 rounded-xl gap-1">
                <button @click="urutan = 'terbagus'" :class="urutan === 'terbagus' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-500 dark:text-gray-300'" class="px-4 py-2 rounded-lg text-sm font-semibold transition">Vendor Terbagus</button>
                <button @click="urutan = 'terjelek'" :class="urutan === 'terjelek' ? 'bg-rose-600 text-white shadow-sm' : 'text-gray-500 dark:text-gray-300'" class="px-4 py-2 rounded-lg text-sm font-semibold transition">Vendor Blacklist</button>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <h3 class="text-sm font-bold text-gray-800 dark:text-white">Hasil Skoring - <span x-text="kategoriAktif"></span></h3>
            <span class="text-xs px-2 py-1 rounded-full" :class="urutan === 'terbagus' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300'" x-text="urutan === 'terbagus' ? 'Urutan Terbaik' : 'Urutan Terendah'"></span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 dark:bg-gray-700/40 text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wide border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-4 py-3">Rank</th>
                        <th class="px-4 py-3">Nama Vendor</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Jumlah Proyek</th>
                        <th class="px-4 py-3">Ketepatan Waktu</th>
                        <th class="px-4 py-3">Nilai Skor</th>
                        <th class="px-4 py-3">Bar Skor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-300">
                    <template x-for="(vendor, index) in hasil" :key="vendor.nama">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold"
                                      :class="index === 0 ? 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200'"
                                      x-text="index + 1"></span>
                            </td>
                            <td class="px-4 py-3 font-medium" x-text="vendor.nama"></td>
                            <td class="px-4 py-3" x-text="vendor.kategori"></td>
                            <td class="px-4 py-3" x-text="vendor.proyek + ' proyek'"></td>
                            <td class="px-4 py-3" x-text="vendor.ketepatan"></td>
                            <td class="px-4 py-3">
                                <span class="text-xs px-2 py-1 rounded font-semibold"
                                      :class="vendor.nilai >= 85 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300' : (vendor.nilai >= 70 ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-900/40 dark:text-rose-300')"
                                      x-text="vendor.nilai"></span>
                            </td>
                            <td class="px-4 py-3 min-w-[160px]">
                                <div class="w-full h-2.5 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-2.5 rounded-full"
                                         :class="vendor.nilai >= 85 ? 'bg-emerald-500' : (vendor.nilai >= 70 ? 'bg-blue-500' : 'bg-rose-500')"
                                         :style="`width: ${vendor.nilai}%`"></div>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
