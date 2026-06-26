@extends('layouts.app')

@section('title', 'Generate Dokumen')

@section('content')
<div class="space-y-6">
    <div class="relative overflow-hidden rounded-2xl border border-indigo-100 dark:border-indigo-900/40 bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-600 p-6 text-white shadow-lg">
        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
        <div class="absolute -left-10 -bottom-10 h-40 w-40 rounded-full bg-white/10 blur-2xl"></div>
        <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <p class="text-[11px] uppercase tracking-[0.2em] text-white/80 font-semibold">Tahapan Pengadaan</p>
                <h2 class="text-2xl md:text-3xl font-extrabold mt-1">Generate Dokumen Otomatis</h2>
                <p class="text-sm text-indigo-100 mt-2 max-w-2xl">Data yang sudah diisi pada proses pengadaan dan detail tahapan akan dimasukkan otomatis ke template dokumen yang dipilih.</p>
            </div>
            <a href="/kegiatan/proses" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/30 text-sm font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Progress Tahapan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Total Tahapan</p>
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">25</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Dokumen Tergenerate</p>
            <h3 class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">17</h3>
        </div>
        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Belum Digenerate</p>
            <h3 class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-1">8</h3>
        </div>
    </div>

    @php
        $dokumenTahapan = [
            ['no' => 1, 'tahap' => 'Surat Perintah Kerja (SPK)', 'status' => 'Siap Generate', 'template' => 'spk.blade.php', 'url' => '/generate-dokumen/spk'],
            ['no' => 2, 'tahap' => 'Surat Perintah Mulai Kerja (SPMK)', 'status' => 'Siap Generate', 'template' => 'spmk.blade.php', 'url' => '/generate-dokumen/spmk'],
            ['no' => 3, 'tahap' => 'Berita Acara Serah Terima (BAST)', 'status' => 'Siap Generate', 'template' => 'bast.blade.php', 'url' => '/generate-dokumen/bast'],
        ];
    @endphp

    <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
            <h3 class="font-bold text-gray-800 dark:text-white">Daftar Template Dokumen Pengadaan</h3>
            <button class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Generate Semua Dokumen
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 dark:bg-gray-700/50 text-xs uppercase tracking-wide text-gray-500 dark:text-gray-300 border-b border-gray-200 dark:border-gray-700">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Dokumen</th>
                        <th class="px-4 py-3">Template</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm text-gray-700 dark:text-gray-300">
                    @foreach($dokumenTahapan as $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                            <td class="px-4 py-3">{{ $item['no'] }}</td>
                            <td class="px-4 py-3 font-medium">{{ $item['tahap'] }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs px-2 py-1 rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-600">{{ $item['template'] }}</span>
                            </td>
                            <td class="px-4 py-3">
                                @if($item['status'] === 'Siap Generate')
                                    <span class="text-xs px-2 py-1 rounded bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300 font-medium">Siap Generate</span>
                                @elseif($item['status'] === 'Proses')
                                    <span class="text-xs px-2 py-1 rounded bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 font-medium">Dalam Proses</span>
                                @else
                                    <span class="text-xs px-2 py-1 rounded bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300 font-medium">Belum Mulai</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ $item['url'] }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-300 dark:border-gray-600 text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">Preview</a>
                                    <a href="{{ $item['url'] }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white transition">Generate Dokumen</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
