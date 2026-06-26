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
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
            <h3 class="font-semibold text-gray-800 dark:text-gray-200">Tahapan & Dokumen</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 dark:bg-gray-700/50 text-gray-600 dark:text-gray-300 text-sm font-semibold border-b border-gray-200 dark:border-gray-700">
                        <!-- Aksi removed for history -->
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
                            <td class="px-4 py-3 text-center font-medium text-gray-500 dark:text-gray-400" x-text="index + 1"></td>
                            <td class="px-4 py-3 font-medium" :class="pek.selesai ? 'text-gray-900 dark:text-white' : 'text-gray-500 dark:text-gray-400'" x-text="pek.nama"></td>
                            
                            <td class="px-4 py-3 font-mono text-xs">
                                <span class="text-gray-800 dark:text-gray-200" x-text="pek.nomor_dokumen"></span>
                            </td>

                            <td class="px-4 py-3">
                                <template x-if="pek.selesai">
                                    <span class="text-gray-800 dark:text-gray-200 whitespace-nowrap" x-text="pek.tanggal"></span>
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
                                        <!-- No Delete Button in History -->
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
</div>

<script>
function detailPekerjaan() {
    return {
        kegiatanName: 'Detail Kegiatan',
        progress: 0,
        pekerjaanList: [],
        
        simpanBaris(index) {
            const pek = this.pekerjaanList[index];
            pek.selesai = true;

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
