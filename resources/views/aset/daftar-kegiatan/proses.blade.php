@extends('layouts.app')

@section('title', 'Proses Pengadaan')

@section('content')
<!-- Full Page Wizard for Proses Pengadaan -->
<div x-data="{ step: 1, uploadModalOpen: false, selectedTahap: null }" class="relative w-full max-w-6xl mx-auto flex flex-col bg-white dark:bg-gray-900 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-800">
    
    <!-- Header & Top Summary -->
    <div class="flex-shrink-0 p-4 sm:p-6 bg-white dark:bg-gray-900 rounded-t-2xl border-b border-gray-200 dark:border-gray-800 z-10">
        <!-- Nav Bar -->
        <div class="flex justify-between items-start mb-4">
            <div>
                <button @click="if(step > 1) { step-- } else { window.location.href = '/kegiatan' }" class="flex items-center text-sm text-gray-500 hover:text-gray-800 dark:hover:text-gray-300 transition-colors mb-2">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </button>
                <div class="flex items-center gap-3">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Proses Pengadaan</h2>
                    <span class="px-2 py-0.5 rounded text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">532111-SH2.LEMARI.93H1</span>
                </div>
            </div>
            <div class="bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800 px-3 py-1.5 rounded-lg flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <span class="text-emerald-700 dark:text-emerald-400 text-xs font-semibold">Selesai</span>
            </div>
        </div>

        <!-- Yellow Summary Card -->
        <div class="mt-4 border border-orange-200 dark:border-orange-900/50 bg-orange-50/50 dark:bg-orange-900/10 rounded-xl p-3 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-orange-500 dark:bg-orange-600 flex items-center justify-center shadow-lg shadow-orange-500/20">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div>
                    <p class="text-[10px] sm:text-xs text-gray-500 tracking-wider font-semibold uppercase mb-0.5">Nama Kegiatan</p>
                    <h3 class="font-bold text-gray-900 dark:text-white text-xs sm:text-sm">Pengadaan Sarpras Custom (Lemari & Meja) Anggota 15.16 DPR-RI</h3>
                </div>
            </div>
            <div class="text-right">
                <p class="text-[10px] sm:text-xs text-gray-500 tracking-wider font-semibold uppercase mb-0.5">Total Nilai</p>
                <h3 class="font-bold text-emerald-600 dark:text-emerald-400 text-sm sm:text-base">Rp 528.062.110</h3>
            </div>
        </div>
        
        <!-- Stepper -->
        <div class="mt-8 relative px-6 max-w-4xl mx-auto">
            <!-- Line background -->
            <div class="absolute top-1/2 left-6 right-6 h-[2px] bg-gray-200 dark:bg-gray-700 -translate-y-1/2"></div>
            <!-- Dynamic Line foreground -->
            <div class="absolute top-1/2 left-6 h-[2px] bg-emerald-500 transition-all duration-500 -translate-y-1/2" :style="'width: ' + ((step - 1) / 3) * 100 * 0.85 + '%'"></div>

            <div class="relative flex justify-between items-center z-10 w-full">
                <!-- Step 1 -->
                <button @click="step = 1" class="flex flex-col items-center gap-1.5 group outline-none">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center transition-colors duration-300"
                         :class="step >= 1 ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/30' : 'bg-gray-200 dark:bg-gray-700 text-gray-400'">
                        <svg x-show="step > 1" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span x-show="step == 1" class="text-xs font-bold">1</span>
                    </div>
                    <span class="text-[10px] font-semibold transition-colors" :class="step >= 1 ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-400'">Info</span>
                </button>
                <!-- Step 2 -->
                <button @click="step = 2" class="flex flex-col items-center gap-1.5 group outline-none">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center transition-colors duration-300"
                         :class="step >= 2 ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/30' : 'bg-gray-200 dark:bg-gray-700 text-gray-400'">
                        <svg x-show="step > 2" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span x-show="step <= 2" class="text-xs font-bold">2</span>
                    </div>
                    <span class="text-[10px] font-semibold transition-colors" :class="step >= 2 ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-400'">Metode & Klasifikasi</span>
                </button>
                <!-- Step 3 -->
                <button @click="step = 3" class="flex flex-col items-center gap-1.5 group outline-none">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center transition-colors duration-300"
                         :class="step >= 3 ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/30' : 'bg-gray-200 dark:bg-gray-700 text-gray-400'">
                        <svg x-show="step > 3" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span x-show="step <= 3" class="text-xs font-bold">3</span>
                    </div>
                    <span class="text-[10px] font-semibold transition-colors" :class="step >= 3 ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-400'">Tahapan</span>
                </button>
                <!-- Step 4 -->
                <button @click="step = 4" class="flex flex-col items-center gap-1.5 group outline-none">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center transition-colors duration-300"
                         :class="step >= 4 ? 'bg-emerald-500 text-white shadow-md shadow-emerald-500/30' : 'bg-gray-200 dark:bg-gray-700 text-gray-400'">
                        <svg x-show="step > 4" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span x-show="step < 4" class="text-xs font-bold">4</span>
                    </div>
                    <span class="text-[10px] font-semibold transition-colors" :class="step >= 4 ? 'text-emerald-600 dark:text-emerald-400' : 'text-gray-400'">Selesai</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Scrollable Body Content -->
    <div class="flex-1 p-4 md:p-6 space-y-6 bg-gray-50 dark:bg-gray-900 rounded-b-2xl">
        
        <!-- STEP 1: INFORMASI -->
        <div x-show="step === 1" x-transition.opacity.duration.300ms class="space-y-6">
            <h3 class="text-base font-bold text-gray-800 dark:text-white">Informasi Pengadaan</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 p-3 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-400 mb-1">Satuan Kerja</p>
                    <p class="font-bold text-gray-800 dark:text-gray-200">Sekretariat Jenderal DPR RI</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-3 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-400 mb-1">Jenis Belanja</p>
                    <p class="font-bold text-gray-800 dark:text-gray-200">Belanja Modal Peralatan dan Mesin</p>
                </div>
                <div class="bg-white dark:bg-gray-800 p-3 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <p class="text-xs text-gray-400 mb-1">Status</p>
                    <p class="font-bold text-emerald-600 dark:text-emerald-400">Selesai</p>
                </div>
            </div>

            <div class="mt-6">
                <div class="flex items-center gap-2 text-gray-700 dark:text-gray-300 font-semibold mb-4">
                    <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM6 20V4h5v6h6v10H6z"/></svg>
                    Dokumen Pendukung
                </div>
                <div class="flex gap-2 mb-6">
                    <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-md flex items-center gap-2 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        KAK
                    </button>
                    <button class="bg-white hover:bg-gray-50 border border-gray-200 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 px-4 py-2 rounded-lg text-sm font-semibold shadow-sm flex items-center gap-2 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        RAB
                    </button>
                </div>

                <!-- PDF Viewer Mockup -->
                <div class="w-full h-[500px] bg-[#2c2c2c] rounded-lg shadow-inner flex flex-col border border-gray-700 overflow-hidden">
                    <!-- PDF Toolbar -->
                    <div class="h-12 bg-[#333333] border-b border-[#444] px-4 flex items-center justify-between text-gray-300">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                            <span class="text-sm">KAK_File.pdf</span>
                        </div>
                        <div class="flex items-center gap-4 text-xs font-mono">
                            <span>1 / 4</span>
                            <div class="w-px h-4 bg-gray-500"></div>
                            <span>100% +</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        </div>
                    </div>
                    <!-- PDF Content -->
                    <div class="flex-1 bg-[#525659] p-8 overflow-auto flex justify-center pb-20">
                        <div class="w-full max-w-3xl bg-white shadow-2xl min-h-[900px]"></div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-5">
                <button @click="step = 2" class="bg-emerald-50 px-5 py-2 rounded-lg text-sm text-emerald-600 font-bold hover:bg-emerald-100 transition shadow-sm border border-emerald-200">
                    Selanjutnya →
                </button>
            </div>
        </div>

        <!-- STEP 2: METODE & KLASIFIKASI -->
        <div x-show="step === 2" x-transition.opacity.duration.300ms class="space-y-8" style="display: none;">
            
            <!-- Bagian Metode -->
            <div class="space-y-4">
                <h3 class="text-base font-bold text-gray-800 dark:text-white">Metode Pengadaan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4 rounded-xl hover:border-emerald-500 cursor-pointer transition shadow-sm">
                        <h4 class="font-bold text-gray-800 dark:text-gray-200 mb-1">E-Purchasing</h4>
                        <p class="text-xs text-gray-400">Pembelian melalui katalog elektronik</p>
                    </div>
                    <div class="border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4 rounded-xl hover:border-emerald-500 cursor-pointer transition shadow-sm">
                        <h4 class="font-bold text-gray-800 dark:text-gray-200 mb-1">Pengadaan Langsung</h4>
                        <p class="text-xs text-gray-400">Nilai &le; 200 juta</p>
                    </div>
                    <div class="border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4 rounded-xl hover:border-emerald-500 cursor-pointer transition shadow-sm">
                        <h4 class="font-bold text-gray-800 dark:text-gray-200 mb-1">Tender</h4>
                        <p class="text-xs text-gray-400">Pemilihan penyedia melalui proses tender</p>
                    </div>
                    <div class="border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4 rounded-xl hover:border-emerald-500 cursor-pointer transition shadow-sm">
                        <h4 class="font-bold text-gray-800 dark:text-gray-200 mb-1">LKPP</h4>
                        <p class="text-xs text-gray-400">Pengadaan mengacu kebijakan dan katalog LKPP</p>
                    </div>
                    <div class="border-2 border-emerald-500 bg-emerald-50 dark:bg-emerald-900/10 p-4 rounded-xl cursor-pointer relative shadow-md">
                        <div class="absolute top-4 right-4 text-emerald-500 bg-emerald-100/50 rounded-full p-0.5">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        </div>
                        <h4 class="font-bold text-gray-900 dark:text-white mb-1">Penunjukan Langsung</h4>
                        <p class="text-xs text-gray-500">Keadaan darurat/khusus</p>
                    </div>
                </div>
            </div>

            <!-- Pemisah -->
            <hr class="border-gray-200 dark:border-gray-800" />

            <!-- Bagian Klasifikasi -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">Pengklasifikasian Belanja</h3>
                    <p class="text-sm text-gray-500 mb-2">Pilih jenis belanja yang sesuai untuk pengadaan ini.</p>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    <div class="border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 p-4 rounded-xl text-center hover:border-emerald-500 hover:shadow-md cursor-pointer transition opacity-70">
                        <div class="w-12 h-12 mx-auto bg-gray-50 dark:bg-gray-700 rounded-full flex items-center justify-center mb-3"><svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                        <p class="text-[11px] font-semibold text-gray-500">Belanja Modal Tanah</p>
                    </div>
                    <div class="border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 p-4 rounded-xl text-center hover:border-emerald-500 hover:shadow-md cursor-pointer transition opacity-70">
                        <div class="w-12 h-12 mx-auto bg-gray-50 dark:bg-gray-700 rounded-full flex items-center justify-center mb-3"><svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div>
                        <p class="text-[11px] font-semibold text-gray-500">Belanja Modal Peralatan/ Mesin</p>
                    </div>
                    <div class="border-2 border-emerald-500 bg-emerald-50 dark:bg-emerald-900/10 p-4 rounded-xl text-center relative shadow-md cursor-pointer hover:bg-emerald-100 transition">
                        <div class="absolute top-2 right-2 text-emerald-500 bg-emerald-100 rounded-full p-0.5">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        </div>
                        <div class="w-12 h-12 mx-auto bg-emerald-200 text-emerald-700 rounded-full flex items-center justify-center mb-3"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg></div>
                        <p class="text-[11px] font-bold text-gray-900 dark:text-white">Belanja Modal Gedung Bangunan</p>
                    </div>
                    <div class="border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 p-4 rounded-xl text-center hover:border-emerald-500 hover:shadow-md cursor-pointer transition opacity-70">
                        <div class="w-12 h-12 mx-auto bg-gray-50 dark:bg-gray-700 rounded-full flex items-center justify-center mb-3"><svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg></div>
                        <p class="text-[11px] font-semibold text-gray-500">Belanja Modal Jalan & Irigasi</p>
                    </div>
                    <div class="border border-gray-200 dark:border-gray-700 shadow-sm bg-white dark:bg-gray-800 p-4 rounded-xl text-center hover:border-emerald-500 hover:shadow-md cursor-pointer transition opacity-70">
                        <div class="w-12 h-12 mx-auto bg-gray-50 dark:bg-gray-700 rounded-full flex items-center justify-center mb-3"><svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg></div>
                        <p class="text-[11px] font-semibold text-gray-500">Belanja Modal Lainnya</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center pt-6 border-t border-gray-200 dark:border-gray-800 mt-6">
                <button @click="step = 1" class="bg-white border border-gray-200 shadow-sm hover:bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 dark:border-gray-700 px-5 py-2 rounded-lg text-sm font-semibold transition flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Kembali
                </button>
                <button @click="step = 3" class="bg-emerald-100 hover:bg-emerald-200 text-emerald-700 border border-emerald-200 px-5 py-2 rounded-lg text-sm font-bold transition shadow-sm flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    Sudah Tersimpan / Lanjut
                </button>
            </div>
        </div>

        <!-- STEP 3: TAHAPAN -->
        <div x-show="step === 3" x-transition.opacity.duration.300ms class="space-y-6" style="display: none;">
            <div>
                <h3 class="text-base font-bold text-gray-800 dark:text-white mb-2">Tahapan Pengerjaan</h3>
                <p class="text-sm text-gray-500">Lengkapi dokumen sesuai tahapan untuk metode <span class="font-bold text-emerald-600">PENUNJUKAN LANGSUNG</span></p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-4 gap-y-3">
                @php
                    $tahapanList = [
                        'Undangan Pembahasan Dokumen Pemilihan',
                        'Pembukaan Penawaran',
                        'Pembahasan Dokumen Pemilihan',
                        'BA Pemberian Dokumen Penawaran',
                        'BA Pembahasan Dokumen Pemilihan',
                        'Evaluasi Dokumen Penawaran',
                        'Usulan Pengesahan Dokumen Pemilihan',
                        'Undangan Negosiasi',
                        'Pengesahan Dokumen Pemilihan',
                        'Negosiasi Teknis dan Harga',
                        'Lembar Pengesahan Dokumen Pemilihan',
                        'BA Penunjukan Langsung',
                        'Pakta Integritas',
                        'Surat Keputusan',
                        'Undangan Pemasukan Dokumen Kualifikasi',
                        'SPPBJ',
                        'Pemasukan Dokumen Kualifikasi',
                        'Surat Perjanjian',
                        'BA Penelitian Dokumen Kualifikasi',
                        'BAPP (Berita Acara Progres Pekerjaan)',
                        'Pembuktian Kualifikasi',
                        'Berita Acara Serah Terima',
                        'BA Pemberian Penjelasan',
                        'BAPP (Berita Acara Perintah Pembayaran)',
                        'Undangan Penawaran'
                    ];
                @endphp

                @foreach($tahapanList as $index => $tahap)
                <div class="flex items-center justify-between border border-emerald-200 dark:border-emerald-800 bg-emerald-50 dark:bg-emerald-900/20 p-3 rounded-lg shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="relative flex-shrink-0">
                            <!-- Number Badge -->
                            <div class="w-7 h-7 bg-emerald-500 text-white rounded-full flex items-center justify-center text-xs font-bold shadow-sm relative z-10">{{ $index + 1 }}</div>
                            <!-- Small Checkmark -->
                            <div class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-white dark:bg-gray-900 rounded-full flex items-center justify-center text-emerald-500 z-20">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            </div>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-800 dark:text-gray-200">{{ $tahap }}</p>
                            <p class="text-[9px] text-emerald-600 dark:text-emerald-400 mt-0.5 opacity-80">KAK_05010101_20260309_025438.docx.pdf</p>
                        </div>
                    </div>
                    <button @click="uploadModalOpen = true; selectedTahap = '{{ $tahap }}'" class="flex-shrink-0 text-[11px] bg-white dark:bg-gray-800 border-emerald-200 text-emerald-600 dark:text-emerald-400 px-2 py-1 rounded shadow-sm hover:bg-emerald-50 font-semibold border transition ml-2">
                        + Detail
                    </button>
                </div>
                @endforeach
            </div>

            <div class="flex justify-between items-center pt-6 border-t border-gray-200 dark:border-gray-800 mt-6">
                <button @click="step = 2" class="bg-white border border-gray-200 shadow-sm hover:bg-gray-50 text-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 dark:border-gray-700 px-5 py-2 rounded-lg text-sm font-semibold transition flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Kembali
                </button>
                <div class="flex gap-2">
                    <button @click="step = 4" class="bg-emerald-100 hover:bg-emerald-200 text-emerald-700 border border-emerald-200 px-5 py-2 rounded-lg text-sm font-bold transition shadow-sm flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        Sudah Tersimpan / Selesai
                    </button>
                </div>
            </div>
        </div>

        <!-- STEP 4: SELESAI -->
        <div x-show="step === 4" x-transition.opacity.duration.300ms class="space-y-6 text-center py-20" style="display: none;">
            <div class="w-20 h-20 mx-auto bg-emerald-100 text-emerald-500 rounded-full flex items-center justify-center mb-6 shadow-md border-4 border-white dark:border-gray-900 shadow-emerald-500/20">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Pengadaan Selesai!</h3>
            <p class="text-gray-500 mb-8 max-w-sm mx-auto">Semua tahapan proses pengadaan untuk Kegiatan Pengadaan Sarpras Custom (Lemari & Meja) telah selesai didokumentasikan.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-3">
                <a href="/kegiatan" class="inline-block bg-primary hover:bg-purple-600 text-white px-8 py-3 rounded-lg font-bold transition shadow-lg shadow-primary/30">
                    Kembali ke Daftar Kegiatan
                </a>
                <a href="/arsip-pekerjaan" class="inline-block bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-700 px-8 py-3 rounded-lg font-bold transition shadow-sm">
                    Buka History
                </a>
            </div>
        </div>

    </div>

    <!-- Upload Document Modal -->
    <div 
        x-show="uploadModalOpen" 
        x-cloak 
        style="display: none;"
        class="fixed inset-0 z-[100] overflow-y-auto" 
        aria-labelledby="modal-title" 
        role="dialog" 
        aria-modal="true"
    >
        <!-- Background Backdrop -->
        <div 
            x-show="uploadModalOpen"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity backdrop-blur-sm" 
            @click="uploadModalOpen = false"
        ></div>

        <!-- Modal Panel -->
        <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
            <div 
                x-show="uploadModalOpen"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="relative bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg sm:w-full border border-gray-200 dark:border-gray-700"
            >
                <!-- Modal Header -->
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center bg-gray-50/50 dark:bg-gray-800/80">
                    <div>
                        <p class="text-xs text-gray-500 font-bold tracking-widest uppercase mb-1">Upload Dokumen</p>
                        <h3 class="text-lg font-bold text-emerald-700 dark:text-emerald-400" id="modal-title" x-text="selectedTahap"></h3>
                    </div>
                    <button type="button" @click="uploadModalOpen = false" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>  
                    </button>
                </div>
                
                <!-- Modal Body -->
                <div class="p-6 space-y-5">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Nomor Dokumen <span class="text-red-500">*</span></label>
                        <input type="text" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition" placeholder="Contoh: 532111/DP/01/GI/2025" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Tanggal Dokumen <span class="text-red-500">*</span></label>
                        <input type="date" class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2.5 text-sm bg-white dark:bg-gray-700 text-gray-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1">Upload File (PDF) <span class="text-red-500">*</span></label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg bg-gray-50 dark:bg-gray-800/50 group hover:border-emerald-500 hover:bg-emerald-50/50 dark:hover:bg-emerald-900/10 transition-all cursor-pointer relative overflow-hidden">
                            <input type="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept=".pdf" />
                            <div class="space-y-2 text-center">
                                <div class="w-12 h-12 bg-white dark:bg-gray-700 rounded-full shadow-sm flex items-center justify-center mx-auto group-hover:scale-110 transition-transform duration-300">
                                    <svg class="h-6 w-6 text-gray-400 group-hover:text-emerald-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
                                </div>
                                <div class="flex text-sm text-gray-600 dark:text-gray-400 justify-center">
                                    <p class="font-medium text-emerald-600 group-hover:text-emerald-500 relative z-20">Click to upload</p>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-500">Hanya menerima format PDF (Max 10MB)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3 bg-gray-50/50 dark:bg-gray-800/80">
                    <button @click="uploadModalOpen = false" class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 rounded-lg text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-700 transition shadow-sm">Batal</button>
                    <button @click="uploadModalOpen = false" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold shadow-md transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Dokumen
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
