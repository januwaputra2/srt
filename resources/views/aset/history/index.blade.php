@extends('layouts.app')

@section('title', 'History Kegiatan')

@section('content')
@php
    $historyKegiatan = [
        ['no' => 1, 'kode' => '532111-SH2.LEMARI.93H1', 'nama' => 'Pengadaan Sarpras Custom (Lemari & Meja) Anggota 15.16 DPR-RI', 'nilai' => 'Rp 528.062.110', 'tanggal' => '03-04-2026', 'dokumen' => 25],
        ['no' => 2, 'kode' => '532111-SH2.MEJA.94H2', 'nama' => 'Pengadaan Meja Kerja Pimpinan Komisi III DPR', 'nilai' => 'Rp 250.000.000', 'tanggal' => '04-04-2026', 'dokumen' => 25],
        ['no' => 3, 'kode' => '532111-SH2.RAK.95H3', 'nama' => 'Pengadaan Partisi dan Rak Dokumen Sekjen DPR', 'nilai' => 'Rp 335.311.110', 'tanggal' => '05-04-2026', 'dokumen' => 25],
        ['no' => 4, 'kode' => '532111-SH2.KURSI.96H4', 'nama' => 'Pengadaan Kursi Kerja Anggota DPR Nusantara II', 'nilai' => 'Rp 108.600.000', 'tanggal' => '06-04-2026', 'dokumen' => 25],
        ['no' => 5, 'kode' => '532111-SH2.SOFA.97H5', 'nama' => 'Pengadaan Sofa Ruang Tunggu VIP Paripurna', 'nilai' => 'Rp 78.900.000', 'tanggal' => '07-04-2026', 'dokumen' => 25],
        ['no' => 6, 'kode' => '532111-SH2.INTERIOR.98H6', 'nama' => 'Pemeliharaan Interior & Sarpras Ruang Rapat Baleg', 'nilai' => 'Rp 15.750.000', 'tanggal' => '08-04-2026', 'dokumen' => 25],
    ];
@endphp
<div class="space-y-6" x-data="historyTable(@js($historyKegiatan))">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Total Selesai</p>
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">6</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Selesai Bulan Ini</p>
            <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">3</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Dokumen Terarsip</p>
            <h3 class="text-2xl font-bold text-indigo-600 dark:text-indigo-400 mt-1">150</h3>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 flex flex-wrap items-center justify-between gap-3">
            <h3 class="text-sm font-bold text-gray-800 dark:text-white">List History Kegiatan Selesai</h3>
            <div class="flex flex-wrap items-center gap-2">
                <select x-model.number="perPage" @change="currentPage = 1" class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-1.5 text-sm bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none">
                    <option :value="10">10</option>
                    <option :value="25">25</option>
                    <option :value="50">50</option>
                </select>
                <span class="text-sm text-gray-500 dark:text-gray-400">entries</span>
                <input type="text" placeholder="Cari kegiatan..." class="border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-1.5 text-sm bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none w-48">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 dark:bg-gray-700/40 text-gray-600 dark:text-gray-300 text-xs uppercase tracking-wide border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-4 py-3">
                            <button type="button" @click="toggleSort('no')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>No</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('no')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3">
                            <button type="button" @click="toggleSort('kode')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Kode</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('kode')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3">
                            <button type="button" @click="toggleSort('nama')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Nama Kegiatan</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('nama')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3">
                            <button type="button" @click="toggleSort('nilai')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Nilai Kontrak</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('nilai')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3">
                            <button type="button" @click="toggleSort('tanggal')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Tanggal Selesai</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('tanggal')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3">
                            <button type="button" @click="toggleSort('dokumen')" class="flex items-center gap-1 hover:text-blue-600 transition">
                                <span>Dokumen</span>
                                <span class="inline-flex items-center text-gray-400" x-html="sortIcon('dokumen')"></span>
                            </button>
                        </th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-300">
                    <template x-for="item in paginatedHistoryKegiatan" :key="`${item.no}-${item.kode}`">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                            <td class="px-4 py-3" x-text="item.no"></td>
                            <td class="px-4 py-3 font-medium" x-text="item.kode"></td>
                            <td class="px-4 py-3" x-text="item.nama"></td>
                            <td class="px-4 py-3" x-text="item.nilai"></td>
                            <td class="px-4 py-3" x-text="item.tanggal"></td>
                            <td class="px-4 py-3">
                                <span class="text-xs px-2 py-1 rounded bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300 font-medium" x-text="`${item.dokumen} file`"></span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a :href="`/arsip-pekerjaan/detail?kegiatan=${encodeURIComponent(item.nama)}&progress=100`" class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">Detail</a>
                                    <button @click="selectedItem = item; dokumenOpen = true;" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition">Lihat Dokumen</button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row justify-between items-center gap-4 bg-gray-50/50 dark:bg-gray-800/50">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Showing <span x-text="startEntry"></span> to <span x-text="endEntry"></span> of <span x-text="historyKegiatan.length"></span> entries
            </div>
            <div class="flex items-center gap-1">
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
    @include('aset.history.components.modal-detail')
</div>

<script>
function historyTable(historyKegiatan) {
    return {
        detailOpen: false,
        dokumenOpen: false,
        selectedItem: null,
        historyKegiatan: historyKegiatan,
        sortField: 'no',
        sortDirection: 'asc',
        currentPage: 1,
        perPage: 10,
        get totalPages() {
            return Math.max(1, Math.ceil(this.historyKegiatan.length / this.perPage));
        },
        get sortedHistoryKegiatan() {
            return [...this.historyKegiatan].sort((a, b) => {
                const direction = this.sortDirection === 'asc' ? 1 : -1;
                return this.compareValues(a[this.sortField], b[this.sortField]) * direction;
            });
        },
        get paginatedHistoryKegiatan() {
            const start = (this.currentPage - 1) * this.perPage;
            return this.sortedHistoryKegiatan.slice(start, start + this.perPage);
        },
        get startEntry() {
            if (!this.historyKegiatan.length) return 0;
            return (this.currentPage - 1) * this.perPage + 1;
        },
        get endEntry() {
            return Math.min(this.currentPage * this.perPage, this.historyKegiatan.length);
        },
        goToPage(page) {
            if (page < 1 || page > this.totalPages) return;
            this.currentPage = page;
        },
        toggleSort(field) {
            if (this.sortField === field) {
                this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
                this.currentPage = 1;
                return;
            }

            this.sortField = field;
            this.sortDirection = 'asc';
            this.currentPage = 1;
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
            if (['no', 'dokumen'].includes(this.sortField)) {
                return Number(a) - Number(b);
            }

            if (this.sortField === 'tanggal') {
                return this.parseTanggal(a) - this.parseTanggal(b);
            }

            if (this.sortField === 'nilai') {
                return this.parseRupiah(a) - this.parseRupiah(b);
            }

            return String(a).localeCompare(String(b), 'id', { sensitivity: 'base' });
        },
        parseRupiah(value) {
            return Number(String(value).replace(/[^\d]/g, '')) || 0;
        },
        parseTanggal(value) {
            const match = String(value).match(/^(\d{2})-(\d{2})-(\d{4})$/);
            if (!match) return 0;

            const [, day, month, year] = match;
            return new Date(Number(year), Number(month) - 1, Number(day)).getTime();
        }
    }
}
</script>
@endsection
