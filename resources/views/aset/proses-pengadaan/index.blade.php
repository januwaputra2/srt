@extends('layouts.app')

@section('title', 'Proses Pengadaan')

@section('content')
@php
    $kegiatanData = [
        ['no' => 1, 'jenis' => 'Pengadaan Laptop Pimpinan Komisi', 'pic' => 'Ahmad Subardjo', 'nomor' => '532111-SH2.LEMARI.93H1/HPS/01/GI/2026', 'estimasi_tanggal' => '2026-04-11', 'realisasi_tanggal' => '2026-04-15'],
        ['no' => 2, 'jenis' => 'Perbaikan Sound System Ruang Sidang Paripurna', 'pic' => 'Budi Santoso', 'nomor' => '532111-SH2.LEMARI.93H1/SKP/02/GI/2026', 'estimasi_tanggal' => '2026-04-12', 'realisasi_tanggal' => '2026-04-16'],
        ['no' => 3, 'jenis' => 'Konsumsi Rapat Kerja Baleg', 'pic' => 'Siti Aminah', 'nomor' => '532111-SH2.LEMARI.93N1/DP/01/GI/2026', 'estimasi_tanggal' => '2026-04-13', 'realisasi_tanggal' => '2026-04-13'],
    ];
@endphp
<!-- Alpine Data for Modal State -->
<div x-data="rencanaKegiatanData(@js($kegiatanData))" class="space-y-6">

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-5 shadow-sm hover:shadow-md transition">
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mb-1">Total Rencana</p>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">3</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-5 shadow-sm hover:shadow-md transition">
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mb-1">Rencana Bulan Ini</p>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">3</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-5 shadow-sm hover:shadow-md transition">
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mb-1">Dokumen Lengkap</p>
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">5</h3>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm">
        
        <!-- Toolbar Table -->
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gray-50/30 dark:bg-gray-800/20 rounded-t-lg">
            <div class="flex items-center gap-3">
                <button @click="createOpen = true" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg flex items-center gap-1.5 transition shadow-sm focus:ring-4 focus:ring-blue-300 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Pengadaan Baru
                </button>
                <div class="hidden sm:flex items-center gap-2 pl-3 border-l border-gray-200 dark:border-gray-700">
                    <select class="border border-gray-300 dark:border-gray-600 text-xs rounded bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 px-2 py-1 focus:outline-none">
                        <option>10</option>
                        <option>25</option>
                        <option>50</option>
                    </select>
                    <span class="text-xs text-gray-500 dark:text-gray-400">entries</span>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                <label class="text-sm text-gray-500 dark:text-gray-400 font-medium">Search:</label>
                <input type="text" placeholder="Cari..." class="w-full sm:w-auto border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 px-3 py-1.5 text-sm focus:outline-none focus:ring-1 focus:ring-blue-500/50">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 text-sm font-semibold border-b border-gray-200 dark:border-gray-700">
                        <th class="px-4 py-3 min-w-[50px]">
                            <button type="button" @click="toggleSort('no')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>No</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('no')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 min-w-[200px]">
                            <button type="button" @click="toggleSort('jenis')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Nama Kegiatan</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('jenis')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 min-w-[150px]">
                            <button type="button" @click="toggleSort('pic')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Nama P.I.C</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('pic')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 min-w-[300px]">
                            <button type="button" @click="toggleSort('nomor')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Nomor</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('nomor')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 min-w-[150px]">
                            <button type="button" @click="toggleSort('estimasi_tanggal')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Estimasi Tanggal</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('estimasi_tanggal')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 min-w-[150px]">
                            <button type="button" @click="toggleSort('realisasi_tanggal')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Realisasi Tanggal</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('realisasi_tanggal')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 min-w-[100px] text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 dark:text-gray-300 divide-y divide-gray-100 dark:divide-gray-700">
                    <template x-for="item in sortedKegiatanData" :key="`${item.no}-${item.nomor}`">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                            <td class="px-4 py-3" x-text="item.no"></td>
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-white" x-text="item.jenis"></td>
                            <td class="px-4 py-3 text-gray-800 dark:text-gray-200" x-text="item.pic"></td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-600 dark:text-gray-400" x-text="item.nomor"></td>
                            <td class="px-4 py-3" x-text="formatTanggal(item.estimasi_tanggal)"></td>
                            <td class="px-4 py-3">
                                <template x-if="item.realisasi_tanggal">
                                    <span x-text="formatTanggal(item.realisasi_tanggal)"></span>
                                </template>
                                <template x-if="!item.realisasi_tanggal">
                                    <span class="text-gray-400 italic">Belum terealisasi</span>
                                </template>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a :href="`/rencana-kegiatan/detail?kegiatan=${encodeURIComponent(item.jenis)}`" class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:hover:bg-blue-900/50 dark:text-blue-400 rounded-lg text-xs font-semibold transition border border-blue-200 dark:border-blue-800">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gray-50/50 dark:bg-gray-800/50 rounded-b-lg">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Showing 1 to 3 of 3 entries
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

    <!-- CREATE MODAL -->
    <div x-show="createOpen" x-cloak class="fixed inset-0 z-[200] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="createOpen" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0" 
                 class="fixed inset-0 transition-opacity bg-black/40 dark:bg-black/60 backdrop-blur-sm" 
                 aria-hidden="true" 
                 @click="createOpen = false"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="createOpen" 
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="inline-block px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-5xl sm:w-full sm:p-6" 
                 x-data="rencanaForm()">
                <div class="flex justify-between items-center mb-4 pb-3 border-b border-gray-100 dark:border-gray-700">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white" id="modal-title">Data Utama Pengadaan</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Lengkapi data utama pengadaan.</p>
                    </div>
                    <button @click="createOpen = false" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-2 ml-auto inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </button>
                </div>
                <form action="#" method="POST" enctype="multipart/form-data" class="space-y-4" @submit.prevent="submitForm">
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        <div class="md:col-span-2 xl:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Kegiatan</label>
                            <input type="text" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Pengadaan Laptop, Perbaikan Ruangan Rapat..." required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nomor PSP</label>
                            <input type="text" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan nomor PSP..." required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal PSP</label>
                            <input type="date" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        </div>
                        <div class="md:col-span-2 xl:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sumber Dana</label>
                            <input type="text" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: DIPA Nomor 002.01.1.001012/2025" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nomor (Auto-generate)</label>
                            <input type="text" x-model="nomor" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" title="Nomor digenerate otomatis namun bisa diedit">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama P.I.C</label>
                            <input type="text" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan nama P.I.C..." required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nilai Surat Pesanan/Produk</label>
                            <input type="text" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Rp 143.802.540" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cara Pembayaran</label>
                            <input type="text" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Termin" required>
                        </div>
                        <div class="md:col-span-2 xl:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Rincian Pembayaran</label>
                            <textarea rows="2" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Tahap I 95% x Rp 143.802.540 = Rp 136.612.413, Tahap II 5% x Rp 143.802.540 = Rp 7.190.127" required></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jangka Waktu Pelaksanaan (Hari)</label>
                            <div class="relative">
                                <input type="number" min="1" x-model="jangkaWaktu" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-1.5 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan jumlah hari..." required>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <span class="text-gray-500 dark:text-gray-400 text-sm">Hari</span>
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-2 xl:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Uraian dan Volume Pekerjaan</label>
                            <textarea rows="2" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan uraian dan volume pekerjaan..." required></textarea>
                        </div>
                        <div class="md:col-span-2 xl:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ketentuan Sanksi</label>
                            <textarea rows="2" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan ketentuan sanksi..." required></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 mt-4 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <button type="button" @click="createOpen = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700 transition focus:outline-none">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition flex items-center gap-2">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
function rencanaKegiatanData(kegiatanData) {
    return {
        createOpen: false,
        kegiatanData: kegiatanData,
        sortField: 'no',
        sortDirection: 'asc',
        get sortedKegiatanData() {
            return [...this.kegiatanData].sort((a, b) => {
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
            if (this.sortField === 'no') {
                return Number(a) - Number(b);
            }

            if (['estimasi_tanggal', 'realisasi_tanggal'].includes(this.sortField)) {
                const first = a ? new Date(a).getTime() : 0;
                const second = b ? new Date(b).getTime() : 0;
                return first - second;
            }

            return String(a).localeCompare(String(b), 'id', { sensitivity: 'base' });
        },
        formatTanggal(tanggal) {
            if (!tanggal) return '';
            return new Date(tanggal).toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        }
    }
}
function rencanaForm() {
    return {
        nomor: '',
        jangkaWaktu: '',
        realisasiTanggal: '',
        today: '',
        init() {
            const dateStr = new Date().toISOString().slice(0,10).replace(/-/g, '');
            const randomCode = Math.floor(100 + Math.random() * 900);
            this.nomor = `532111-SH2.LEMARI.93N1/GI/${dateStr}/${randomCode}`; 
            
            const todayDate = new Date().toISOString().slice(0, 10);
            this.jangkaWaktu = '';
            this.realisasiTanggal = todayDate;
            this.today = todayDate; 
        },
        submitForm() {
            alert('Data Proses Pengadaan berhasil disimpan.');
            this.$parent.createOpen = false;
        }
    }
}
</script>
@endsection
