@props([
    'title',
    'docNumber',
])

@php
    $backUrl = '/generate-dokumen';

    if (request()->filled('kegiatan')) {
        $backParams = ['kegiatan' => request('kegiatan')];

        if (request()->filled('progress')) {
            $backParams['progress'] = request('progress');
        }

        $backUrl = '/rencana-kegiatan/detail?' . http_build_query($backParams);
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
            .print-page {
                box-shadow: none !important;
                margin: 0 !important;
                border: none !important;
            }
            .page-break {
                break-after: page;
                page-break-after: always;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900">
    <div class="no-print sticky top-0 z-20 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Template Dokumen</p>
                <h1 class="text-lg font-bold">{{ $title }}</h1>
                <p class="text-sm text-slate-500">{{ $docNumber }}</p>
            </div>
            <div class="flex items-center gap-2">

                <a href="{{ $backUrl }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
                <button onclick="window.print()" class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6z"></path></svg>
                    Print / Save PDF
                </button>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-4 py-6" id="document-content">
        {{ $slot }}
    </div>


</body>
</html>
