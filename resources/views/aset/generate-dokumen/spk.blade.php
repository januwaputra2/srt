@php
    use Carbon\Carbon;

    $kegiatan = request('kegiatan', 'Nama Kegiatan');
    $nomorSpk = request('nomor_dokumen', request('nomor_spk', 'AUTO/SPK/001/GI/2026'));
    $tanggalSpkRaw = request('tanggal_dokumen', request('tanggal_spk', now()->format('Y-m-d')));
    $tanggalSpk = Carbon::parse($tanggalSpkRaw)->translatedFormat('d F Y');
    $nomorBuka = request('nomor_buka', 'AUTO/BUKA/001/GI/2026');
    $tanggalBukaRaw = request('tanggal_buka', now()->format('Y-m-d'));
    $tanggalBuka = Carbon::parse($tanggalBukaRaw)->translatedFormat('d F Y');
    $nomorNego = request('nomor_nego', 'AUTO/NEGO/001/GI/2026');
    $tanggalNegoRaw = request('tanggal_nego', now()->format('Y-m-d'));
    $tanggalNego = Carbon::parse($tanggalNegoRaw)->translatedFormat('d F Y');
    $sumberDana = request('sumber_dana', 'DIPA Nomor 002.01.1.001012/2025');
    $jangkaWaktu = request('jangka_waktu', '30 hari kalender');
    $nilaiPekerjaan = request('nilai', 'Rp 0');
    $ketentuanSanksi = request('sanksi', 'Untuk setiap kelalaian, PIHAK KEDUA wajib membayar denda sesuai ketentuan kontrak.');
    $namaPpk = request('nama_ppk', 'TOMY SUSANTO, S.H');
    $nipPpk = request('nip_ppk', '19850522 200502 1 002');
    $jabatanPpk = request('jabatan_ppk', 'PEJABAT PEMBUAT KOMITMEN BIDANG GEDUNG DAN INSTALASI');
    $perusahaan = request('perusahaan', 'PT PENYEDIA BARANG/JASA');
    $direktur = request('direktur', 'NAMA DIREKTUR');
    $paragrafSanksi = preg_split('/\r\n|\r|\n/', $ketentuanSanksi);
    $paragrafSanksi = array_values(array_filter(array_map('trim', $paragrafSanksi)));

    if (count($paragrafSanksi) === 1) {
        $paragrafSanksi = [
            'Instruksi kepada penyedia : Terhadap setiap hari keterlambatan pelaksanaan/penyelesaian pekerjaan Penyedia akan dikenakan Denda Keterlambatan sebesar :',
            $paragrafSanksi[0],
        ];
    }
@endphp

<x-generate-document-shell title="Surat Perintah Kerja (SPK)" :doc-number="$nomorSpk">
    <div class="print-page page-break mx-auto max-w-4xl bg-white px-10 py-8 text-[15px] leading-6">
        @include('aset.generate-dokumen.partials.header')

        <table class="mt-10 w-full border border-slate-700" cellpadding="0" cellspacing="0" style="margin-top: 40px; width: 100%; border: 1px solid #334155;">
            <tr>
                <td style="width: 270px; border-right: 1px solid #334155;" valign="top">
                    <div class="border-b border-slate-700 px-4 py-8 text-center font-semibold" style="border-bottom: 1px solid #334155; padding: 32px 16px; text-align: center; font-weight: 600;">
                        Surat perintah kerja (SPK)
                    </div>
                    <div class="px-4 py-4 text-[13px] font-semibold uppercase leading-6" style="padding: 16px; font-size: 13px; font-weight: 600; text-transform: uppercase;">
                        {{ $kegiatan }}
                    </div>
                </td>
                <td valign="top">
                    <div class="border-b border-slate-700 px-4 py-3" style="border-bottom: 1px solid #334155; padding: 12px 16px;">
                        <p class="font-semibold uppercase" style="font-weight: 600; margin: 0;">Biro Pengelolaan Bangunan dan Wisma</p>
                        <p class="uppercase" style="margin: 0;">Sekretariat Jenderal DPR-RI</p>
                    </div>
                    <div class="space-y-1 px-4 py-3 text-[13px] leading-5" style="padding: 12px 16px; font-size: 13px;">
                        <table style="width: 100%;" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="width: 75px; padding-bottom: 4px;">NOMOR</td>
                                <td style="width: 16px; padding-bottom: 4px;">:</td>
                                <td style="padding-bottom: 4px;">{{ $nomorSpk }}</td>
                            </tr>
                            <tr>
                                <td style="width: 75px; padding-bottom: 12px;">TANGGAL</td>
                                <td style="width: 16px; padding-bottom: 12px;">:</td>
                                <td style="padding-bottom: 12px;">{{ $tanggalSpk }}</td>
                            </tr>
                            <tr>
                                <td style="width: 75px; padding-bottom: 4px;">NOMOR</td>
                                <td style="width: 16px; padding-bottom: 4px;">:</td>
                                <td style="padding-bottom: 4px;">{{ $nomorBuka }}</td>
                            </tr>
                            <tr>
                                <td style="width: 75px; padding-bottom: 12px;">TANGGAL</td>
                                <td style="width: 16px; padding-bottom: 12px;">:</td>
                                <td style="padding-bottom: 12px;">{{ $tanggalBuka }}</td>
                            </tr>
                            <tr>
                                <td style="width: 75px; padding-bottom: 4px;">NOMOR</td>
                                <td style="width: 16px; padding-bottom: 4px;">:</td>
                                <td style="padding-bottom: 4px;">{{ $nomorNego }}</td>
                            </tr>
                            <tr>
                                <td style="width: 75px; padding-bottom: 4px;">TANGGAL</td>
                                <td style="width: 16px; padding-bottom: 4px;">:</td>
                                <td style="padding-bottom: 4px;">{{ $tanggalNego }}</td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        <div class="mt-12 space-y-5 text-[15px] leading-7">
            <p><span class="font-semibold">Sumber Dana</span> dibebankan pada {{ $sumberDana }}.</p>
            <p><span class="font-semibold">Waktu Pelaksanaan Pekerjaan</span> {{ $jangkaWaktu }}</p>
            <p><span class="font-semibold">Nilai Pekerjaan</span> {{ $nilaiPekerjaan }}</p>
        </div>

        <div class="mt-24 text-right text-sm text-slate-700">
            Instruksi......................../2
        </div>
    </div>

    <div class="print-page mx-auto max-w-4xl bg-white px-10 py-8 text-[15px] leading-7">
        <p class="text-center">2</p>

        <div class="mt-10 space-y-8">
            @foreach ($paragrafSanksi as $paragraf)
                <p>{{ $paragraf }}</p>
            @endforeach
        </div>

        <table class="mt-24 w-full text-[15px]" cellpadding="0" cellspacing="0" style="margin-top: 96px; width: 100%;">
            <tr>
                <td style="width: 50%; padding-right: 40px;" valign="top">
                    <p class="uppercase">{{ $jabatanPpk }}</p>
                    <div style="height: 96px;"></div>
                    <p class="font-semibold uppercase">{{ $namaPpk }}</p>
                    <p>NIP. {{ $nipPpk }}</p>
                </td>
                <td style="width: 50%; padding-left: 40px; text-align: center;" align="center" valign="top">
                    <p class="font-semibold uppercase">{{ $perusahaan }}</p>
                    <div style="height: 96px;"></div>
                    <p class="font-semibold uppercase">{{ $direktur }}</p>
                    <p class="uppercase">Direktur</p>
                </td>
            </tr>
        </table>
    </div>
</x-generate-document-shell>
