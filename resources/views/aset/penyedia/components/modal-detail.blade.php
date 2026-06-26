<!-- Modal Detail Vendor -->
<div x-show="modalOpen" x-cloak class="relative z-[100]" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    
    <!-- Background backdrop -->
    <div x-show="modalOpen" 
         x-transition:enter="ease-out duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="ease-in duration-200" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0" 
         class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity"></div>

    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <!-- Modal panel -->
            <div x-show="modalOpen" 
                 @click.away="modalOpen = false"
                 x-transition:enter="ease-out duration-300" 
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave="ease-in duration-200" 
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-gray-800 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-gray-100 dark:border-gray-700">
                
                <!-- Modal Header -->
                <div class="bg-blue-50/50 dark:bg-gray-800/50 px-6 py-5 flex justify-between items-start border-b border-gray-100 dark:border-gray-700">
                    <div>
                        <h3 class="text-[22px] font-bold text-blue-600 dark:text-blue-400 mb-0.5" x-text="selectedVendor?.nama"></h3>
                        <p class="text-sm font-medium text-gray-500" x-text="selectedVendor?.kode"></p>
                    </div>
                    <button @click="modalOpen = false" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 transition-colors p-1 bg-transparent hover:bg-gray-100 dark:hover:bg-gray-700 rounded-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 md:p-8 space-y-6">
                    
                    <!-- Info Latar Belakang -->
                    <div class="bg-gray-50/60 dark:bg-gray-900/50 rounded-xl p-5 border border-gray-100 dark:border-gray-700/50">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-y-6 gap-x-4">
                            <div>
                                <p class="text-xs text-gray-500 font-medium mb-1">Alamat</p>
                                <p class="text-[15px] text-gray-800 dark:text-gray-200">Depok</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium mb-1">Kontak (No HP)</p>
                                <p class="text-[15px] text-gray-800 dark:text-gray-200" x-text="selectedVendor?.kontak || '-'"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium mb-1">Email</p>
                                <p class="text-[15px] text-gray-800 dark:text-gray-200" x-text="(selectedVendor?.nama ? selectedVendor.nama.toLowerCase().replace(/ /g, '') + '@vendor.co.id' : '-')"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium mb-1">Nama Direktur</p>
                                <p class="text-[15px] text-gray-800 dark:text-gray-200" x-text="selectedVendor?.direktur || '-'"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium mb-1">Terakhir Mengerjakan</p>
                                <p class="text-[15px] text-gray-800 dark:text-gray-200 font-medium" x-text="selectedVendor?.kegiatan || '-'"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium mb-1">Status Ketepatan Waktu</p>
                                <span class="inline-block text-xs font-semibold px-2.5 py-1 rounded-md mt-0.5" 
                                      :class="{
                                          'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400': ['Tepat Waktu', 'Lebih Cepat'].includes(selectedVendor?.status_waktu),
                                          'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400': selectedVendor?.status_waktu && !['Tepat Waktu', 'Lebih Cepat'].includes(selectedVendor?.status_waktu)
                                      }" 
                                      x-text="selectedVendor?.status_waktu || '-'">
                                </span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium mb-1">NPWP</p>
                                <p class="text-[15px] text-gray-800 dark:text-gray-200" x-text="selectedVendor?.npwp || '-'"></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 font-medium mb-1">Akta Pendirian</p>
                                <p class="text-[15px] text-gray-800 dark:text-gray-200" x-text="selectedVendor?.akta || '-'"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Asset Section (Purple Outline) -->
                    <div class="border border-[#e9d5ff] dark:border-primary/30 rounded-xl overflow-hidden bg-[#faf5ff] dark:bg-primary/5 p-4">
                        <!-- header -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-[#a855f7] dark:text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <h4 class="text-[17px] font-bold text-gray-900 dark:text-white">Daftar Aset dari Vendor</h4>
                            </div>
                            <span class="bg-[#f3e8ff] dark:bg-primary/20 text-[#a855f7] dark:text-primary text-[13px] font-medium px-3 py-1 rounded-md" x-text="(selectedVendor?.aset?.length || 0) + ' Aset'"></span>
                        </div>

                        <!-- Asset list box -->
                        <div class="space-y-3">
                            <!-- Table inside the box -->
                            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl overflow-hidden">
                                <table class="w-full text-left border-collapse">
                                    <thead class="bg-slate-50 dark:bg-gray-700/50">
                                        <tr class="text-xs font-bold text-gray-600 dark:text-gray-300">
                                            <th class="py-3 px-5">Nama Aset</th>
                                            <th class="py-3 px-5 text-center">Kondisi</th>
                                            <th class="py-3 px-5 text-center">Tahun</th>
                                            <th class="py-3 px-5 text-center">Umur</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-if="!selectedVendor?.aset || selectedVendor.aset.length === 0">
                                            <tr>
                                                <td colspan="4" class="py-8 text-center text-[15px] font-medium text-gray-400 dark:text-gray-500">
                                                    Tidak ada aset
                                                </td>
                                            </tr>
                                        </template>
                                        <template x-for="asetItem in selectedVendor?.aset" :key="asetItem.nama">
                                            <tr class="border-t border-gray-100 dark:border-gray-700/50 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                                <td class="py-3 px-5 text-sm font-semibold text-gray-800 dark:text-gray-200" x-text="asetItem.nama"></td>
                                                <td class="py-3 px-5 text-center text-sm font-medium">
                                                    <span :class="{
                                                        'text-emerald-600 bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 rounded-md': asetItem.kondisi === 'Baik',
                                                        'text-amber-600 bg-amber-50 dark:bg-amber-900/30 px-2 py-1 rounded-md': asetItem.kondisi === 'Rusak Ringan',
                                                        'text-red-600 bg-red-50 dark:bg-red-900/30 px-2 py-1 rounded-md': asetItem.kondisi === 'Rusak Berat'
                                                    }" x-text="asetItem.kondisi"></span>
                                                </td>
                                                <td class="py-3 px-5 text-center text-sm text-gray-600 dark:text-gray-400" x-text="asetItem.tahun"></td>
                                                <td class="py-3 px-5 text-center text-sm text-gray-600 dark:text-gray-400" x-text="asetItem.umur"></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Formulas Box -->
                            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-5">
                                <h5 class="text-sm font-bold text-gray-900 dark:text-white mb-2">Rumus Penilaian:</h5>
                                <div class="space-y-1 text-sm">
                                    <p class="font-medium"><span class="text-emerald-500">Baik = 3 poin</span> <span class="text-gray-500 font-normal">(nilai penuh)</span></p>
                                    <p class="font-medium"><span class="text-amber-500">Rusak Ringan = 1 poin</span> <span class="text-gray-500 font-normal">+ kompensasi umur</span></p>
                                    <p class="font-medium"><span class="text-red-500">Rusak Berat = 0 poin</span> <span class="text-gray-500 font-normal">+ kompensasi umur</span></p>
                                    <p class="text-gray-500 dark:text-gray-400 font-medium">Kompensasi Umur (hanya untuk rusak): <span class="font-normal">&ge;8 tahun = +2 | &ge;5 tahun = +1 (max 3)</span></p>
                                </div>
                                <hr class="border-gray-100 dark:border-gray-700 my-4">
                                <div class="text-[13px] text-gray-500 italic">
                                    <div class="flex items-center gap-1 mb-1"><span class="not-italic opacity-50">&bull;</span> Rating = (Total Poin &divide; Jumlah Aset &divide; 3) &times; 10</div>
                                    <div class="flex items-center gap-1"><span class="not-italic opacity-50">&bull;</span> Pembagian 3 karena max poin per aset = 3</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
