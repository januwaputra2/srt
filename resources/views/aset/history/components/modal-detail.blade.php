    <!-- Detail Modal -->
    <div x-show="detailOpen" x-cloak style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="detailOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity backdrop-blur-sm" @click="detailOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            <div x-show="detailOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white dark:bg-gray-800 rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-2xl sm:w-full border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50/50 dark:bg-gray-800/80">
                    <div>
                        <p class="text-xs text-gray-500 font-bold tracking-widest uppercase mb-1">Informasi Pengadaan</p>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="selectedItem ? selectedItem.nama : ''"></h3>
                    </div>
                    <button type="button" @click="detailOpen = false" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>  
                    </button>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-xl border border-gray-100 dark:border-gray-600">
                            <p class="text-xs text-gray-500 dark:text-gray-400 font-semibold mb-1">Kode Dokumen</p>
                            <p class="font-bold text-gray-800 dark:text-white text-sm" x-text="selectedItem ? selectedItem.kode : ''"></p>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-xl border border-gray-100 dark:border-gray-600">
                            <p class="text-xs text-gray-500 dark:text-gray-400 font-semibold mb-1">Total Nilai Kontrak</p>
                            <p class="font-bold text-emerald-600 dark:text-emerald-400 text-sm" x-text="selectedItem ? selectedItem.nilai : ''"></p>
                        </div>
                    </div>
                    
                    <h4 class="text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-wider mb-3">Timeline Penyelesaian</h4>
                    <div class="relative pl-4 border-l-2 border-emerald-500 space-y-4">
                        <div class="relative">
                            <div class="absolute -left-[21px] mt-1.5 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                            <p class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 mb-0.5">Selesai Evaluasi Dokumen</p>
                            <p class="text-[10px] text-gray-500 font-medium" x-text="selectedItem ? selectedItem.tanggal : ''"></p>
                        </div>
                        <div class="relative">
                            <div class="absolute -left-[21px] mt-1.5 w-3 h-3 bg-emerald-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                            <p class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 mb-0.5">Penandatanganan Berita Acara (BAST)</p>
                            <p class="text-[10px] text-gray-500 font-medium">Batas Waktu: +2 Hari setelah evaluasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dokumen View Modal -->
    <div x-show="dokumenOpen" x-cloak style="display: none;" class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div x-show="dokumenOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity backdrop-blur-sm" @click="dokumenOpen = false"></div>

        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            <div x-show="dokumenOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white dark:bg-gray-800 rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-3xl sm:w-full border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50/50 dark:bg-gray-800/80">
                    <div>
                        <p class="text-xs text-gray-500 font-bold tracking-widest uppercase mb-1">Berkas Terarsip</p>
                        <h3 class="text-lg font-bold text-indigo-700 dark:text-indigo-400" x-text="selectedItem ? selectedItem.nama : ''"></h3>
                    </div>
                    <button type="button" @click="dokumenOpen = false" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-700 dark:hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>  
                    </button>
                </div>
                <div class="p-6">
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300 mb-4">
                        Ditemukan <span class="font-bold text-indigo-600 dark:text-indigo-400" x-text="selectedItem ? selectedItem.dokumen : 0"></span> riwayat dokumen untuk kegiatan ini:
                    </p>
                    
                    <div class="space-y-3">
                        <template x-if="selectedItem">
                            <template x-for="i in selectedItem.dokumen" :key="i">
                                <div class="flex items-center justify-between p-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 hover:border-indigo-500 dark:hover:border-indigo-500 transition-colors group">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-800 dark:text-gray-200" x-text="'Dokumen_Lampiran_' + i + '_' + selectedItem.kode + '.pdf'"></p>
                                            <p class="text-[10px] text-gray-500">File PDF • Terunggah pada <span x-text="selectedItem.tanggal"></span></p>
                                        </div>
                                    </div>
                                    <button class="px-3 py-1.5 text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 rounded border border-indigo-200 dark:border-indigo-800/50 transition">
                                        Unduh
                                    </button>
                                </div>
                            </template>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
