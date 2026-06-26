<!-- Modal Component -->
<div 
    x-show="detailOpen" 
    x-cloak 
    class="fixed inset-0 z-[100] overflow-y-auto" 
    aria-labelledby="modal-title" 
    role="dialog" 
    aria-modal="true"
>
    <!-- Background Backdrop -->
    <div 
        x-show="detailOpen"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity" 
        @click="detailOpen = false"
    ></div>

    <!-- Modal Panel -->
    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
        <div 
            x-show="detailOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-4xl sm:w-full border border-gray-200 dark:border-gray-700"
        >
            
            <!-- Header Modal -->
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50/50 dark:bg-gray-800/80">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 bg-gray-200 dark:bg-gray-700 text-gray-500 rounded flex justify-center items-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white" id="modal-title">Detail Perencanaan</h3>
                </div>
                <button type="button" @click="detailOpen = false" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>  
                </button>
            </div>

            <!-- Modal Content -->
            <div class="px-6 py-6 overflow-y-auto max-h-[80vh] space-y-6">
                
                <!-- Information Card -->
                <div class="border border-gray-300 dark:border-gray-600 rounded-lg p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gray-50 dark:bg-gray-700/30">
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 font-medium uppercase tracking-wider mb-1">ID Perencanaan</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-200">532111-SH2.LEMARI.93N1</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 font-medium uppercase tracking-wider mb-1">Nama Kegiatan</p>
                        <p class="text-sm font-bold text-gray-800 dark:text-gray-200">Pengadaan Sarpras Custom (Lemari & Meja) Anggota 15.16</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 font-medium uppercase tracking-wider mb-1">Total Nilai Anggaran</p>
                        <p class="text-base font-bold text-gray-800 dark:text-gray-100">Rp 528.062.110</p>
                    </div>
                </div>

                <!-- Status Text -->
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600 dark:text-gray-400">Status Pengadaan:</span>
                    <span class="bg-gray-200 text-gray-700 border border-gray-300 text-xs px-2 py-0.5 rounded dark:bg-gray-700 dark:border-gray-600 dark:text-gray-300 font-medium">Selesai</span>
                </div>

                <!-- Table Daftar Barang -->
                <div>
                    <h4 class="text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2 mb-3">
                        <span class="w-2 h-4 bg-gray-500 rounded-sm"></span> Daftar Barang/Jasa
                        <span class="bg-gray-200 text-gray-600 border border-gray-300 text-[10px] px-2 py-0.5 rounded-full dark:bg-gray-700 dark:text-gray-300">2 item</span>
                    </h4>
                    
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead class="bg-gray-100 dark:bg-gray-700/80 text-gray-500 dark:text-gray-400 font-medium border-b border-gray-200 dark:border-gray-700 uppercase tracking-wide text-[10px]">
                                <tr>
                                    <th class="px-4 py-3">No</th>
                                    <th class="px-4 py-3">Nama Barang</th>
                                    <th class="px-4 py-3">Spesifikasi</th>
                                    <th class="px-4 py-3 text-center">Jumlah</th>
                                    <th class="px-4 py-3 text-right">Harga Satuan</th>
                                    <th class="px-4 py-3 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800">
                                <tr>
                                    <td class="px-4 py-3">1</td>
                                    <td class="px-4 py-3 font-medium">Lemari Custom Ruang Kerja</td>
                                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400">Kayu Solid Jati, Pintu Kaca Custom</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                    <td class="px-4 py-3 text-right">Rp 120.000.000</td>
                                    <td class="px-4 py-3 text-right font-semibold">Rp 240.000.000</td>
                                </tr>
                                <tr class="border-b-4 border-gray-100 dark:border-gray-700">
                                    <td class="px-4 py-3">2</td>
                                    <td class="px-4 py-3 font-medium">Meja Kerja Custom</td>
                                    <td class="px-4 py-3 text-gray-500 dark:text-gray-400">Desain Khusus Eksekutif, Laci Berlapis</td>
                                    <td class="px-4 py-3 text-center">2</td>
                                    <td class="px-4 py-3 text-right">Rp 144.031.055</td>
                                    <td class="px-4 py-3 text-right font-semibold">Rp 288.062.110</td>
                                </tr>
                                <!-- Table Footer/Subtotal -->
                                <tr class="bg-gray-50 dark:bg-gray-700/50">
                                    <td colspan="5" class="px-4 py-3 text-right font-semibold text-gray-800 dark:text-gray-200">Subtotal:</td>
                                    <td class="px-4 py-3 text-right font-bold text-sm text-gray-900 dark:text-white">Rp 528.062.110</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Dokumen Pendukung Section -->
                <div>
                    <h4 class="text-sm font-semibold text-gray-800 dark:text-white flex items-center gap-2 mb-3">
                        <span class="w-2 h-4 bg-gray-500 rounded-sm"></span> Dokumen Pendukung
                    </h4>
                    
                    <div class="flex gap-2 border-b border-gray-200 dark:border-gray-700 pb-2 mb-4">
                        <button class="bg-gray-200 text-gray-800 dark:bg-gray-600 dark:text-white border border-gray-300 dark:border-gray-500 px-4 py-1.5 rounded text-sm font-medium flex items-center gap-2 shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            KAK <span class="w-2 h-2 rounded-full bg-gray-500 inline-block"></span>
                        </button>
                        <button class="bg-white text-gray-600 dark:bg-gray-800 dark:text-gray-300 border border-gray-200 dark:border-gray-700 hover:bg-gray-50 px-4 py-1.5 rounded text-sm font-medium flex items-center gap-2 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            RAB <span class="w-2 h-2 rounded-full bg-gray-400 inline-block"></span>
                        </button>
                    </div>

                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-800 p-2 flex flex-col justify-center items-center min-h-[300px]">
                        <div class="w-full flex justify-between items-center px-2 py-1 mb-2">
                             <p class="text-sm text-gray-600 dark:text-gray-400">1768907500_KAK_bf1a4f.pdf</p>
                             <button class="text-sm text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 hover:underline inline-flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                Buka di Tab Baru
                             </button>
                        </div>
                        <!-- Mock PDF Viewer Window -->
                        <div class="w-full h-[300px] bg-[#525659] rounded-md relative flex justify-center items-center overflow-hidden border border-gray-300 dark:border-black shadow-inner">
                             <!-- PDF Toolbar area -->
                             <div class="absolute top-0 w-full h-10 bg-[#323639] flex items-center px-4 justify-between">
                                  <div class="flex items-center gap-3 text-white text-xs">
                                       <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                                       <span>(anonymous)</span>
                                       <span class="bg-[#1e1f20] px-2 py-1 rounded">1 / 3</span>
                                       <span>— 66% +</span>
                                  </div>
                                  <div class="flex items-center gap-3 text-white">
                                       <svg class="w-4 h-4 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                       <svg class="w-4 h-4 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                  </div>
                             </div>
                             <!-- Document Area dummy -->
                             <div class="mt-12 bg-white w-[60%] h-full shadow-lg p-6 overflow-hidden text-center text-xs relative">
                                  <div class="font-bold border-b border-black w-full pb-2 mb-2">KERANGKA ACUAN KERJA (KAK)</div>
                                  <div class="text-[10px] text-justify leading-tight text-gray-800 space-y-2 opacity-50">
                                       <p>Pendahuluan dokumen laporan blablabla ini memuat latar belakang yang sesuai...</p>
                                       <p>Maksud dan tujuan dari KAK ini adalah dalam rangka memenuhi standar kualitas spesifikasi teknis barang.</p>
                                       <p>Kegiatan pengadaan yang dilakukan akan dilaporkan pada periode akhir kepada panitia pengadaan...</p>
                                  </div>
                             </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
