@extends('layouts.app')

@section('title', 'Detail Pekerjaan')

@section('content')
<div x-data="detailPekerjaan()" class="space-y-6">
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-5 shadow-sm">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-2" x-text="kegiatanName"></h2>
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm text-gray-500 dark:text-gray-400">Progress Pengerjaan:</span>
            <span class="text-sm font-bold text-blue-600 dark:text-blue-400" x-text="progress + '%'"></span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
            <div class="bg-blue-600 h-2.5 rounded-full transition-all duration-500" :style="'width: ' + progress + '%'"></div>
        </div>
    </div>

    <!-- Timeline / Table Pekerjaan -->
    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 flex items-center justify-between gap-3">
            <h3 class="font-semibold text-gray-800 dark:text-gray-200">Tahapan & Dokumen</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 text-sm font-semibold border-b border-gray-200 dark:border-gray-700">
                        <th class="px-4 py-3 w-36 text-center">Aksi</th>
                        <th class="px-4 py-3 w-12 text-center">No.</th>
                        <th class="px-4 py-3 min-w-[250px]">Jenis Pekerjaan</th>
                        <th class="px-4 py-3 min-w-[250px]">Nomor Dokumen</th>
                        <th class="px-4 py-3 min-w-[150px]">Tanggal</th>
                        <th class="px-4 py-3 min-w-[100px]">Hari</th>
                        <th class="px-4 py-3 min-w-[100px]">Jam</th>
                        <th class="px-4 py-3 min-w-[200px]">Dokumen</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 dark:text-gray-300 divide-y divide-gray-100 dark:divide-gray-700">
                    <template x-for="(pek, index) in pekerjaanList" :key="index">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                            <td class="px-4 py-3 text-center">
                                <div class="flex flex-col items-center gap-2">
                                <button @click="pek.selesai ? bukaModalEdit(index) : simpanBaris(index)" class="px-3 py-1.5 text-xs font-medium rounded shadow-sm transition flex items-center justify-center gap-1 w-28"
                                    :class="pek.selesai ? 'bg-emerald-500 hover:bg-emerald-600 text-white' : 'bg-blue-600 hover:bg-blue-700 text-white'">
                                    <template x-if="pek.selesai">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </template>
                                    <span x-text="pek.selesai ? 'Edit' : 'Simpan'"></span>
                                </button>
                                <template x-if="isTahapGenerate(pek.nama)">
                                    <button @click="bukaModalGenerate(pek)"
                                        type="button"
                                        class="px-3 py-1.5 text-xs font-medium rounded border transition flex items-center justify-center gap-1 w-28"
                                        :class="'border-indigo-200 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 dark:border-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300'">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v10m0 0l-3-3m3 3l3-3"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 20h16"></path></svg>
                                        <span x-text="getGenerateLabel(pek.nama)"></span>
                                    </button>
                                </template>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center font-medium text-gray-500 dark:text-gray-400" x-text="index + 1"></td>
                            <td class="px-4 py-3 font-medium" :class="pek.selesai ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400'" x-text="pek.nama"></td>
                            
                            <td class="px-4 py-3 font-mono text-xs">
                                <template x-if="pek.selesai">
                                    <span class="text-gray-800 dark:text-gray-200" x-text="pek.nomor_dokumen"></span>
                                </template>
                                <template x-if="!pek.selesai">
                                    <input type="text" x-model="pek.nomor_dokumen" class="w-full text-xs font-mono border border-gray-300 rounded px-2 py-1.5 bg-gray-50 focus:bg-white dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors" placeholder="Masukkan Nomor">
                                </template>
                            </td>

                            <td class="px-4 py-3">
                                <template x-if="pek.selesai">
                                    <span class="text-gray-800 dark:text-gray-200 whitespace-nowrap" x-text="formatTanggal(pek.tanggal)"></span>
                                </template>
                                <template x-if="!pek.selesai">
                                    <input type="date" x-model="pek.tanggal" 
                                           @change="if($event.target.value) { let d = new Date($event.target.value); pek.hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][d.getDay()]; } else { pek.hari = ''; }" 
                                           class="w-full text-xs font-mono border border-gray-300 rounded px-2 py-1.5 bg-gray-50 focus:bg-white dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors">
                                </template>
                            </td>
                            
                            <td class="px-4 py-3">
                                <template x-if="pek.selesai">
                                    <span class="text-gray-800 dark:text-gray-200" x-text="pek.hari"></span>
                                </template>
                                <template x-if="!pek.selesai">
                                    <span class="text-gray-800 dark:text-gray-200" x-show="pek.hari" x-text="pek.hari"></span>
                                    <span class="text-gray-400 italic" x-show="!pek.hari">-</span>
                                </template>
                            </td>

                            <td class="px-4 py-3">
                                <template x-if="pek.selesai">
                                    <span class="text-gray-800 dark:text-gray-200 whitespace-nowrap" x-text="pek.jam + ' WIB'"></span>
                                </template>
                                <template x-if="!pek.selesai">
                                    <input type="time" x-model="pek.jam" class="w-full text-xs font-mono border border-gray-300 rounded px-2 py-1.5 bg-gray-50 focus:bg-white dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors">
                                </template>
                            </td>

                            <td class="px-4 py-3">
                                <template x-if="pek.dokumen">
                                    <div class="flex items-center gap-2 bg-blue-50 dark:bg-blue-900/20 px-2 py-1.5 rounded-lg border border-blue-100 dark:border-blue-800">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <span class="text-xs text-blue-700 dark:text-blue-400 font-medium truncate w-32" x-text="pek.dokumen"></span>
                                        <button class="ml-auto text-red-500 hover:text-red-700" title="Hapus">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </div>
                                </template>
                                <template x-if="!pek.dokumen">
                                    <input type="file" class="block w-full text-xs text-gray-500 dark:text-gray-400 file:mr-3 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200 dark:file:bg-gray-700 dark:file:text-gray-300">
                                </template>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Modal -->
    <template x-teleport="body">
    <div x-show="showEditModal" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-900/60" @keydown.escape.window="tutupModalEdit()">
        <div @click.away="tutupModalEdit()" class="relative z-[121] mt-0 flex max-h-[calc(100vh-6rem)] w-full max-w-2xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-gray-800">
            <div class="flex items-start justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Edit Tahapan: <span x-text="editForm.nama" class="text-blue-600 dark:text-blue-400"></span></h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ubah data dokumen, tanggal, waktu, atau unggah ulang file dokumen.</p>
                </div>
                <button @click="tutupModalEdit()" class="text-gray-400 transition hover:text-gray-600 dark:hover:text-gray-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="overflow-y-auto px-6 py-5">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Dokumen</label>
                        <input type="text" x-model="editForm.nomor_dokumen" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal</label>
                        <input type="date" x-model="editForm.tanggal_input" @change="updateHariEdit()" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Hari</label>
                        <input type="text" x-model="editForm.hari" class="w-full bg-gray-100 rounded-lg border border-gray-300 px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400" readonly>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Jam</label>
                        <input type="time" x-model="editForm.jam_input" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Dokumen</label>
                        <input type="file" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900/30 dark:file:text-blue-400">
                        <p class="mt-1 text-xs text-gray-500" x-show="editForm.dokumen" x-text="'Saat ini: ' + editForm.dokumen"></p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                <button @click="tutupModalEdit()" type="button" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">Batal</button>
                <button @click="simpanEdit()" type="button" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">Simpan Perubahan</button>
            </div>
        </div>
    </div>
    </template>

    <template x-teleport="body">
    <div x-show="showGenerateModal" x-cloak class="fixed inset-0 z-[9999] flex items-center justify-center bg-slate-900/60" @keydown.escape.window="tutupModalGenerate()">
        <div @click.away="tutupModalGenerate()" class="relative z-[121] mt-0 flex max-h-[calc(100vh-6rem)] w-full max-w-3xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-gray-800">
            <div class="flex items-start justify-between border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white" x-text="generateModalTitle"></h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Lengkapi field yang belum ada sebelum dokumen digenerate.</p>
                </div>
                <button @click="tutupModalGenerate()" class="text-gray-400 transition hover:text-gray-600 dark:hover:text-gray-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="overflow-y-auto px-6 py-5">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Kegiatan</label>
                        <input type="text" x-model="generateForm.kegiatan" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Dokumen</label>
                        <input type="text" x-model="generateForm.nomor_dokumen" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Dokumen</label>
                        <input type="date" x-model="generateForm.tanggal_dokumen" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                    </div>

                    <template x-if="generateDocType === 'spk'">
                        <div class="contents">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Pembukaan</label>
                                <input type="text" x-model="generateForm.nomor_buka" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Pembukaan</label>
                                <input type="date" x-model="generateForm.tanggal_buka" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Negosiasi</label>
                                <input type="text" x-model="generateForm.nomor_nego" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Negosiasi</label>
                                <input type="date" x-model="generateForm.tanggal_nego" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Sumber Dana</label>
                                <input type="text" x-model="generateForm.sumber_dana" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama PPK</label>
                                <input type="text" x-model="generateForm.nama_ppk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">NIP PPK</label>
                                <input type="text" x-model="generateForm.nip_ppk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Jabatan PPK</label>
                                <input type="text" x-model="generateForm.jabatan_ppk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Perusahaan</label>
                                <input type="text" x-model="generateForm.perusahaan" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Direktur</label>
                                <input type="text" x-model="generateForm.direktur" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Jangka Waktu</label>
                                <input type="text" x-model="generateForm.jangka_waktu" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nilai Pekerjaan</label>
                                <input type="text" x-model="generateForm.nilai" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Ketentuan Sanksi</label>
                                <textarea x-model="generateForm.sanksi" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"></textarea>
                            </div>
                        </div>
                    </template>

                    <template x-if="generateDocType === 'spmk'">
                        <div class="contents">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor SPK</label>
                                <input type="text" x-model="generateForm.nomor_spk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal SPK</label>
                                <input type="date" x-model="generateForm.tanggal_spk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama PPK</label>
                                <input type="text" x-model="generateForm.nama_ppk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Jabatan PPK</label>
                                <input type="text" x-model="generateForm.jabatan_ppk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat PPK</label>
                                <input type="text" x-model="generateForm.alamat_ppk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Perusahaan</label>
                                <input type="text" x-model="generateForm.perusahaan" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Direktur</label>
                                <input type="text" x-model="generateForm.direktur" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat Perusahaan</label>
                                <textarea x-model="generateForm.alamat_perusahaan" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"></textarea>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Harga Borongan</label>
                                <input type="text" x-model="generateForm.harga" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Durasi</label>
                                <input type="text" x-model="generateForm.durasi" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Denda</label>
                                <textarea x-model="generateForm.denda" rows="3" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"></textarea>
                            </div>
                        </div>
                    </template>

                    <template x-if="generateDocType === 'bast'">
                        <div class="contents">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Hari</label>
                                <input type="text" x-model="generateForm.hari" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Lokasi</label>
                                <input type="text" x-model="generateForm.lokasi" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama PPK</label>
                                <input type="text" x-model="generateForm.ppk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">NIP PPK</label>
                                <input type="text" x-model="generateForm.nip_ppk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Jabatan PPK</label>
                                <input type="text" x-model="generateForm.ppk_jabatan" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Vendor / Direktur</label>
                                <input type="text" x-model="generateForm.vendor" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Jabatan Vendor</label>
                                <input type="text" x-model="generateForm.vendor_jabatan" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Alamat Vendor</label>
                                <textarea x-model="generateForm.vendor_alamat" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200"></textarea>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Pemborong</label>
                                <input type="text" x-model="generateForm.pemborong" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Instansi</label>
                                <input type="text" x-model="generateForm.instansi" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">DIPA</label>
                                <input type="text" x-model="generateForm.dipa" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor SPK</label>
                                <input type="text" x-model="generateForm.nomor_spk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal SPK</label>
                                <input type="date" x-model="generateForm.tanggal_spk" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor BAPP</label>
                                <input type="text" x-model="generateForm.nomor_bapp" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal BAPP</label>
                                <input type="date" x-model="generateForm.tanggal_bapp" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Harga Borongan</label>
                                <input type="text" x-model="generateForm.harga" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal Terbilang</label>
                                <input type="text" x-model="generateForm.tanggal_terbilang" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">Laporan Hasil Pemeriksaan</label>
                                <input type="text" x-model="generateForm.laporan" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200">
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-200 px-6 py-4 dark:border-gray-700">
                <button @click="tutupModalGenerate()" type="button" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">Batal</button>
                <button @click="submitGenerate()" type="button" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">Lanjut Generate</button>
            </div>
        </div>
    </div>
    </template>
</div>

<script>
function detailPekerjaan() {
    return {
        kegiatanName: 'Detail Kegiatan',
        progress: 0,
        pekerjaanList: [],
        showGenerateModal: false,
        generateModalTitle: 'Generate Dokumen',
        showEditModal: false,
        editIndex: null,
        editForm: {},
        generateDocType: '',
        generateUrl: '',
        generateForm: {},

        parseTanggal(tanggal) {
            if (!tanggal) return null;

            if (/^\d{4}-\d{2}-\d{2}$/.test(tanggal)) {
                const [year, month, day] = tanggal.split('-').map(Number);
                return new Date(year, month - 1, day);
            }

            const bulanMap = {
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

            const match = tanggal.toLowerCase().match(/^(\d{1,2})\s+([a-z]+)\s+(\d{4})$/);
            if (!match) return null;

            const [, day, monthName, year] = match;
            const month = bulanMap[monthName];
            if (month === undefined) return null;

            return new Date(Number(year), month, Number(day));
        },

        formatTanggal(tanggal) {
            const parsedDate = this.parseTanggal(tanggal);
            if (!parsedDate) return tanggal;

            return parsedDate.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
        },

        cariTanggalTahapSebelumnya(index) {
            for (let i = index - 1; i >= 0; i--) {
                const tanggal = this.parseTanggal(this.pekerjaanList[i]?.tanggal);
                if (tanggal) {
                    return {
                        nama: this.pekerjaanList[i].nama,
                        tanggal
                    };
                }
            }

            return null;
        },

        cariTanggalTahapSesudahnya(index) {
            for (let i = index + 1; i < this.pekerjaanList.length; i++) {
                const tanggal = this.parseTanggal(this.pekerjaanList[i]?.tanggal);
                if (tanggal) {
                    return {
                        nama: this.pekerjaanList[i].nama,
                        tanggal
                    };
                }
            }

            return null;
        },

        isTahapGenerate(nama) {
            return ['Surat Perintah Kerja', 'SPMK', 'BA. Serah Terima 1'].includes(nama);
        },

        getGenerateLabel(nama) {
            if (nama === 'Surat Perintah Kerja') return 'Generate SPK';
            if (nama === 'SPMK') return 'Generate SPMK';
            if (nama === 'BA. Serah Terima 1') return 'Generate BAST';
            return 'Generate';
        },

        getGenerateUrl(nama) {
            let path = '/generate-dokumen';

            if (nama === 'Surat Perintah Kerja') {
                path = '/generate-dokumen/spk';
            } else if (nama === 'SPMK') {
                path = '/generate-dokumen/spmk';
            } else if (nama === 'BA. Serah Terima 1') {
                path = '/generate-dokumen/bast';
            }

            return `${path}?kegiatan=${encodeURIComponent(this.kegiatanName)}&progress=${this.progress}&tahap=${encodeURIComponent(nama)}`;
        },

        formatTanggalInput(tanggal) {
            const parsedDate = this.parseTanggal(tanggal);
            if (!parsedDate) return '';

            const year = parsedDate.getFullYear();
            const month = String(parsedDate.getMonth() + 1).padStart(2, '0');
            const day = String(parsedDate.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        },

        getGenerateType(nama) {
            if (nama === 'Surat Perintah Kerja') return 'spk';
            if (nama === 'SPMK') return 'spmk';
            if (nama === 'BA. Serah Terima 1') return 'bast';
            return '';
        },

        getDefaultGenerateForm(docType, pek) {
            const baseForm = {
                kegiatan: this.kegiatanName,
                nomor_dokumen: pek.nomor_dokumen || '',
                tanggal_dokumen: this.formatTanggalInput(pek.tanggal)
            };

            if (docType === 'spk') {
                return {
                    ...baseForm,
                    nomor_buka: '',
                    tanggal_buka: '',
                    nomor_nego: '',
                    tanggal_nego: '',
                    sumber_dana: 'DIPA Nomor 002.01.1.001012/2025',
                    nama_ppk: 'TOMY SUSANTO, S.H',
                    nip_ppk: '19850522 200502 1 002',
                    jabatan_ppk: 'PEJABAT PEMBUAT KOMITMEN BIDANG GEDUNG DAN INSTALASI',
                    perusahaan: 'PT PENYEDIA BARANG/JASA',
                    direktur: 'NAMA DIREKTUR',
                    jangka_waktu: '30 hari kalender',
                    nilai: 'Rp 0',
                    sanksi: 'Untuk setiap kelalaian, PIHAK KEDUA wajib membayar denda sesuai ketentuan kontrak.'
                };
            }

            if (docType === 'spmk') {
                return {
                    ...baseForm,
                    nomor_spk: 'AUTO/SPK/001/GI/2026',
                    tanggal_spk: this.formatTanggalInput(pek.tanggal),
                    nama_ppk: 'TOMY SUSANTO, S.H',
                    jabatan_ppk: 'Pejabat Pembuat Komitmen Bidang Gedung dan Instalasi',
                    alamat_ppk: 'Jl. Jenderal Gatot Subroto - Jakarta Pusat',
                    perusahaan: 'PT PENYEDIA BARANG/JASA',
                    direktur: 'NAMA DIREKTUR',
                    alamat_perusahaan: '',
                    harga: 'Rp 0',
                    durasi: '30 hari kalender',
                    denda: 'Denda sesuai ketentuan kontrak.'
                };
            }

            return {
                ...baseForm,
                hari: pek.hari || '',
                lokasi: 'Komplek Gedung DPR-RI',
                ppk: 'TOMY SUSANTO, S.H.',
                nip_ppk: '19850522 200502 1 002',
                ppk_jabatan: 'Pejabat Pembuat Komitmen Bidang Gedung dan Instalasi',
                vendor: 'NAMA DIREKTUR',
                vendor_jabatan: 'Direktur',
                vendor_alamat: '',
                pemborong: 'PT PENYEDIA BARANG/JASA',
                instansi: 'Sekretariat Jenderal DPR-RI',
                dipa: 'No. 002.01.1.001012/2025',
                nomor_spk: 'AUTO/SPK/001/GI/2026',
                tanggal_spk: this.formatTanggalInput(pek.tanggal),
                nomor_bapp: 'AUTO/BAPP/001/GI/2026',
                tanggal_bapp: this.formatTanggalInput(pek.tanggal),
                harga: 'Rp 0',
                tanggal_terbilang: '',
                laporan: 'Laporan Hasil Pemeriksaan Penyelesaian Pekerjaan'
            };
        },

        bukaModalGenerate(pek) {
            this.generateDocType = this.getGenerateType(pek.nama);
            this.generateUrl = this.getGenerateUrl(pek.nama).split('?')[0];
            this.generateModalTitle = this.getGenerateLabel(pek.nama);
            this.generateForm = this.getDefaultGenerateForm(this.generateDocType, pek);
            this.showGenerateModal = true;
        },

        tutupModalGenerate() {
            this.showGenerateModal = false;
            this.generateModalTitle = 'Generate Dokumen';
            this.generateDocType = '';
            this.generateUrl = '';
            this.generateForm = {};
        },

        submitGenerate() {
            const params = new URLSearchParams();

            Object.entries(this.generateForm).forEach(([key, value]) => {
                if (value !== null && value !== undefined && value !== '') {
                    params.set(key, value);
                }
            });

            window.location.href = `${this.generateUrl}?${params.toString()}`;
        },
        
        bukaModalEdit(index) {
            this.editIndex = index;
            const pek = this.pekerjaanList[index];
            
            // Format jam (misal 10.26 jadi 10:26 untuk input time)
            let jamInput = '';
            if (pek.jam) {
                jamInput = pek.jam.replace('.', ':');
            }

            this.editForm = {
                nama: pek.nama,
                nomor_dokumen: pek.nomor_dokumen,
                tanggal_input: this.formatTanggalInput(pek.tanggal),
                hari: pek.hari,
                jam_input: jamInput,
                dokumen: pek.dokumen
            };
            this.showEditModal = true;
        },

        tutupModalEdit() {
            this.showEditModal = false;
            this.editIndex = null;
            this.editForm = {};
        },

        updateHariEdit() {
            if (this.editForm.tanggal_input) {
                let d = new Date(this.editForm.tanggal_input);
                this.editForm.hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][d.getDay()];
            } else {
                this.editForm.hari = '';
            }
        },

        simpanEdit() {
            if (this.editIndex !== null) {
                const pek = this.pekerjaanList[this.editIndex];
                pek.nomor_dokumen = this.editForm.nomor_dokumen;
                
                // Format kembali input tanggal ke string lokal jika perlu
                if (this.editForm.tanggal_input) {
                    const parsedDate = new Date(this.editForm.tanggal_input);
                    pek.tanggal = parsedDate.toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'long',
                        year: 'numeric'
                    });
                } else {
                    pek.tanggal = '';
                }

                pek.hari = this.editForm.hari;
                
                if (this.editForm.jam_input) {
                    pek.jam = this.editForm.jam_input.replace(':', '.');
                } else {
                    pek.jam = '';
                }

                if (this.editForm.dokumen) {
                    pek.dokumen = this.editForm.dokumen;
                }

                alert(`Data Tahapan "${pek.nama}" berhasil diperbarui!`);
                this.tutupModalEdit();
            }
        },

        simpanBaris(index) {
            const pek = this.pekerjaanList[index];

            if (index > 0 && !this.pekerjaanList[index - 1].selesai) {
                alert(`Tahapan "${pek.nama}" tidak bisa disimpan sebelum tahapan "${this.pekerjaanList[index - 1].nama}" selesai.`);
                return;
            }

            // Auto-isi tanggal & jam saat ini kalau masih kosong
            if (!pek.tanggal || !pek.jam) {
                const today = new Date();
                
                if (!pek.tanggal) {
                    const y = today.getFullYear();
                    const m = String(today.getMonth() + 1).padStart(2, '0');
                    const d = String(today.getDate()).padStart(2, '0');
                    pek.tanggal = `${y}-${m}-${d}`;
                    pek.hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][today.getDay()];
                }
                if (!pek.jam) {
                    const hr = String(today.getHours()).padStart(2, '0');
                    const mn = String(today.getMinutes()).padStart(2, '0');
                    pek.jam = `${hr}.${mn}`; // Gunakan titik untuk jam supaya konsisten
                }
            }

            const tanggalSaatIni = this.parseTanggal(pek.tanggal);
            const tahapSebelumnya = this.cariTanggalTahapSebelumnya(index);
            const tahapSesudahnya = this.cariTanggalTahapSesudahnya(index);

            if (tanggalSaatIni && tahapSebelumnya && tanggalSaatIni < tahapSebelumnya.tanggal) {
                alert(`Tanggal "${pek.nama}" tidak boleh lebih awal dari tahapan "${tahapSebelumnya.nama}".`);
                return;
            }

            if (tanggalSaatIni && tahapSesudahnya && tanggalSaatIni > tahapSesudahnya.tanggal) {
                alert(`Tanggal "${pek.nama}" tidak boleh melewati tahapan "${tahapSesudahnya.nama}".`);
                return;
            }

            pek.selesai = true;

            // Hitung ulang progress
            const completedCount = this.pekerjaanList.filter(p => p.selesai).length;
            this.progress = Math.round((completedCount / this.pekerjaanList.length) * 100);

            alert(`Data Tahapan "${pek.nama}" berhasil disimpan!`);
        },

        init() {
            const urlParams = new URLSearchParams(window.location.search);
            this.kegiatanName = urlParams.get('kegiatan') || 'Nama Kegiatan Tidak Ditemukan';
            this.progress = parseInt(urlParams.get('progress')) || Math.floor(Math.random() * 60) + 20; // Default random if not provided
            
            const tahapanTemplate = [
                "HPS",
                "SK Pejabat Pengadaan",
                "SK Pengawas Pekerjaan",
                "Dokumen Pengadaan",
                "Undangan",
                "B.A. Penjelasan",
                "Pemasukan Penawaran Harga",
                "Pembukaan",
                "BA. Evaluasi",
                "Klarifikasi Dan Negosiasi Hrg Kesanggupan",
                "BAHPL",
                "Penetapan Pelaksanaan Pekerjaan",
                "Pengumuman",
                "Laporan Pelaksanaan Pekerjaan",
                "SKPPBJ",
                "Surat Perintah Kerja",
                "SPMK",
                "Laporan Kemajuan Pekerjaan-1",
                "BA. Hasil Pemeriksaan",
                "BA. Serah Terima 1",
                "BA. Setuju Pembayaran 1",
                "Laporan Kemajuan Pekerjaan",
                "BA. Pemeliharaan",
                "BA. Serah Terima Ke 2",
                "BA. Setuju Pembayaran 2"
            ];

            const hariList = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

            const completedSteps = Math.round((this.progress / 100) * tahapanTemplate.length);
            let currentDate = new Date('2026-03-01');

            this.pekerjaanList = tahapanTemplate.map((nama, index) => {
                const isSelesai = index < completedSteps;
                let tanggal = null;
                let hari = null;
                let jam = null;
                let dokumen = null;
                
                // Nomor Dokumen auto generate ke semua baris, user bebas mengeditnya
                let prefixJenis = nama.split(' ')[0].replace(/[^A-Za-z0-9]/g, '').toUpperCase();
                let urutanTahap = (index+1).toString().padStart(2, '0');
                let nomor_dokumen = `532111-SH2.LEMARI.93N1/${prefixJenis}/${urutanTahap}/GI/2026`;

                if (isSelesai) {
                    currentDate.setDate(currentDate.getDate() + Math.floor(Math.random() * 3));
                    tanggal = currentDate.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
                    hari = hariList[currentDate.getDay()];
                    
                    const hour = Math.floor(Math.random() * 9) + 8;
                    const min = Math.floor(Math.random() * 60);
                    jam = `${hour.toString().padStart(2, '0')}.${min.toString().padStart(2, '0')}`;
                    
                    dokumen = `Dokumen_${nama.replace(/\s+/g, '_')}.pdf`;
                }

                return {
                    nama: nama,
                    selesai: isSelesai,
                    tanggal: tanggal,
                    hari: hari,
                    jam: jam,
                    nomor_dokumen: nomor_dokumen,
                    dokumen: dokumen
                };
            });
        }
    }
}
</script>
@endsection
