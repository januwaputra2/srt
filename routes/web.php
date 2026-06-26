<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect('/kegiatan');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    if ($request->email === 'srt@axiona.id' && $request->password === '@mino738') {
        session(['is_logged_in' => true]);
        return redirect('/kegiatan');
    }
    
    return back()->with('error', 'Email atau password salah.');
});

Route::get('/logout', function () {
    session()->forget('is_logged_in');
    return redirect('/login');
});

Route::get('/kegiatan', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.daftar-kegiatan.index');
});

Route::get('/rencana-kegiatan', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.proses-pengadaan.index');
});

Route::get('/rencana-kegiatan/detail', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.proses-pengadaan.detail');
});

Route::get('/kegiatan/proses', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.daftar-kegiatan.proses');
});

Route::get('/serahterima', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.surahterima.index');
});

Route::get('/generate-dokumen', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.generate-dokumen.index');
});

Route::get('/generate-dokumen/spk', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.generate-dokumen.spk');
});

Route::get('/generate-dokumen/spmk', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.generate-dokumen.spmk');
});

Route::get('/generate-dokumen/bast', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.generate-dokumen.bast');
});

Route::get('/history', function () {
    return redirect('/arsip-pekerjaan');
});

Route::get('/history/detail', function () {
    return redirect('/arsip-pekerjaan/detail');
});

Route::get('/arsip-pekerjaan', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.history.index');
});

Route::get('/arsip-pekerjaan/detail', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.history.detail');
});

Route::get('/skoring-vendor', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.skoring-vendor.index');
});

Route::get('/penyedia', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.penyedia.index');
});

Route::get('/penyedia/{kode}', function ($kode) {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.penyedia.detail', ['kode' => $kode]);
});

Route::get('/master-pejabat', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.master-pejabat.index');
});

Route::get('/chatbot', function () {
    if (!session('is_logged_in')) return redirect('/login');
    return view('aset.chatbot.index');
});

Route::post('/chatbot/send', function (Request $request) {
    if (!session('is_logged_in')) return response()->json(['error' => 'Unauthorized'], 401);

    try {
        $kegiatanData = [
            ['kode' => 'PRN-899348F1', 'tahun' => '2026', 'nama' => 'ameraf baru', 'jenis' => '1 item barang', 'nilai' => 'Rp 1.000', 'status' => 'Pengisian Tahapan', 'progress' => 60],
            ['kode' => 'PRN-4CF09418', 'tahun' => '2026', 'nama' => 'Kegiatan Pengadaan Biro SDM', 'jenis' => '1 item barang', 'nilai' => 'Rp 5.000.000', 'status' => 'Selesai', 'progress' => 100],
            ['kode' => 'PRN-2714A95A', 'tahun' => '2026', 'nama' => 'pengadaan kerson', 'jenis' => '2 item barang', 'nilai' => 'Rp 250.000', 'status' => 'Selesai', 'progress' => 100],
            ['kode' => 'PRN-624C9027', 'tahun' => '2026', 'nama' => 'Pengajuan Ameraf', 'jenis' => '6 item barang', 'nilai' => 'Rp 335.311.110', 'status' => 'Selesai', 'progress' => 100],
            ['kode' => 'PRN-5ECEAA84', 'tahun' => '2026', 'nama' => 'Pengadaan Rendalgiatops', 'jenis' => '4 item barang', 'nilai' => 'Rp 108.600.000', 'status' => 'Selesai', 'progress' => 100],
            ['kode' => 'PRN-2B2ED205', 'tahun' => '2026', 'nama' => 'Pengadaan Biro Logistik', 'jenis' => '2 item barang', 'nilai' => 'Rp 78.900.000', 'status' => 'Selesai', 'progress' => 100],
        ];

        $messages = $request->json('messages', []);
        $kegiatanContext = collect($kegiatanData)
            ->map(fn ($k) => "- {$k['nama']} | kode {$k['kode']} | status {$k['status']} | progress {$k['progress']}% | nilai {$k['nilai']}")
            ->implode("\n");

        $systemPrompt = "Anda adalah asisten AI untuk halaman kegiatan pengadaan (https://srt.axiona.id/kegiatan). "
            . "Gunakan data kegiatan di bawah sebagai sumber fakta saat user menanyakan progress/status/kode/nilai kegiatan. "
            . "Jawab natural seperti asisten chat, jangan pakai template kaku atau format baku yang sama terus-menerus. "
            . "Untuk pertanyaan progress/status, sebutkan informasi penting yang relevan (nama kegiatan, progress, status, kode, nilai) dengan gaya bahasa yang alami. "
            . "Jika user menyapa atau kalimat tidak jelas, balas singkat lalu minta nama kegiatan. "
            . "Jika kegiatan tidak ada di data, jelaskan secara natural bahwa data kegiatan tidak ditemukan. "
            . "Boleh gunakan konteks chat sebelumnya untuk menyimpulkan nama kegiatan yang sedang dibahas.\n\n"
            . "Data kegiatan:\n{$kegiatanContext}";

        $payloadMessages = array_merge([
            ['role' => 'system', 'content' => $systemPrompt],
        ], $messages);

        $response = Http::withToken('sk-m04aDqt5Nsja51eIjiZpyGOTUMvr2XTuUgMDbVX9O-U')
            ->timeout(60)
            ->post('http://127.0.0.1:18000/v1/chat/completions', [
                'model' => 'qwen3-4b-instruct',
                'messages' => $payloadMessages,
                'temperature' => 0.7,
                'top_p' => 0.9
            ]);

        if ($response->successful()) {
            return response()->json($response->json());
        }

        return response()->json(['error' => 'API Error', 'details' => $response->body()], $response->status());
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});
