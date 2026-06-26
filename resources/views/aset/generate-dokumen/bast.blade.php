@php
    use Carbon\Carbon;

    $kegiatan = request('kegiatan', 'Nama Kegiatan');
    $nomor = request('nomor_dokumen', 'AUTO/BAST/001/GI/2026');
    $tanggalRaw = request('tanggal_dokumen', now()->format('Y-m-d'));
    $tanggalIndo = Carbon::parse($tanggalRaw)->translatedFormat('d F Y');
    $hari = request('hari', 'Senin');
    $tanggalTerbilang = request('tanggal_terbilang', $tanggalIndo);
    $ppk = request('ppk', 'TOMY SUSANTO, S.H.');
    $nipPpk = request('nip_ppk', '19850522 200502 1 002');
    $ppkJabatan = request('ppk_jabatan', 'Pejabat Pembuat Komitmen Bidang Gedung dan Instalasi');
    $vendor = request('vendor', 'NAMA DIREKTUR');
    $vendorJabatan = request('vendor_jabatan', 'Direktur');
    $vendorAlamat = request('vendor_alamat', '-');
    $lokasi = request('lokasi', 'Komplek Gedung DPR-RI');
    $instansi = request('instansi', 'Sekretariat Jenderal DPR-RI');
    $dipa = request('dipa', 'No. 002.01.1.001012/2025');
    $nomorSpk = request('nomor_spk', 'AUTO/SPK/001/GI/2026');
    $tanggalSpkRaw = request('tanggal_spk', $tanggalRaw);
    $tanggalSpk = Carbon::parse($tanggalSpkRaw)->translatedFormat('d F Y');
    $nomorBapp = request('nomor_bapp', 'AUTO/BAPP/001/GI/2026');
    $tanggalBappRaw = request('tanggal_bapp', $tanggalRaw);
    $tanggalBapp = Carbon::parse($tanggalBappRaw)->translatedFormat('d F Y');
    $harga = request('harga', 'Rp 0');
    $pemborong = request('pemborong', 'PT PENYEDIA BARANG/JASA');
    $laporan = request('laporan', 'Laporan Hasil Pemeriksaan Penyelesaian Pekerjaan');
@endphp

<x-generate-document-shell title="Berita Acara Serah Terima Pekerjaan (BAST)" :doc-number="$nomor">
    <div class="print-page page-break mx-auto max-w-4xl bg-white px-10 py-8 text-[14px] leading-6">
        @include('aset.generate-dokumen.partials.header')

        <table class="mt-6 w-full border border-slate-700" cellpadding="0" cellspacing="0" style="margin-top: 24px; width: 100%; border: 1px solid #334155;">
            <tr>
                <td style="width: 50%; border-right: 1px solid #334155;" valign="top">
                    <div class="border-b border-slate-700 px-4 py-2 text-center font-semibold uppercase" style="border-bottom: 1px solid #334155; padding: 8px 16px; text-align: center; font-weight: 600;">
                        Sekretariat Jenderal DPR-RI<br>Jakarta
                    </div>
                    <div class="space-y-3 px-4 py-3 text-[13px] leading-5" style="padding: 12px 16px; font-size: 13px;">
                        <table style="width: 100%;" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="width: 58px; padding-bottom: 12px;" valign="top">Pekerjaan</td>
                                <td style="width: 14px; padding-bottom: 12px;" valign="top">:</td>
                                <td style="padding-bottom: 12px;" valign="top">{{ $kegiatan }}</td>
                            </tr>
                            <tr>
                                <td style="width: 58px; padding-bottom: 4px;" valign="top">Lokasi</td>
                                <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                                <td style="padding-bottom: 4px;" valign="top">{{ $lokasi }}</td>
                            </tr>
                        </table>
                    </div>
                </td>
                <td style="width: 50%;" valign="top">
                    <div class="border-b border-slate-700 px-4 py-2 text-center font-semibold uppercase" style="border-bottom: 1px solid #334155; padding: 8px 16px; text-align: center; font-weight: 600;">
                        Berita Acara Serah Terima Pekerjaan Pelaksanaan
                    </div>
                    <div class="space-y-3 px-4 py-3 text-[13px] leading-5" style="padding: 12px 16px; font-size: 13px;">
                        <table style="width: 100%;" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="width: 64px; padding-bottom: 12px;" valign="top">NOMOR</td>
                                <td style="width: 14px; padding-bottom: 12px;" valign="top">:</td>
                                <td style="padding-bottom: 12px;" valign="top">{{ $nomor }}</td>
                            </tr>
                            <tr>
                                <td style="width: 64px; padding-bottom: 12px;" valign="top">Tanggal</td>
                                <td style="width: 14px; padding-bottom: 12px;" valign="top">:</td>
                                <td style="padding-bottom: 12px;" valign="top">{{ $tanggalIndo }}</td>
                            </tr>
                            <tr>
                                <td style="width: 64px; padding-bottom: 4px;" valign="top">Lampiran</td>
                                <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                                <td style="padding-bottom: 4px;" valign="top">Berita Acara Hasil Pemeriksaan</td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        <div class="mt-6 space-y-5 text-[14px] leading-7">
            <p>Pada hari ini, {{ $hari }} tanggal {{ $tanggalTerbilang }}, kami yang bertanda tangan di bawah ini :</p>

            <table class="w-full" cellpadding="0" cellspacing="0" style="width: 100%;">
                <tr>
                    <td style="width: 20px; padding-bottom: 4px;" valign="top">1.</td>
                    <td style="width: 110px; padding-bottom: 4px;" valign="top">Nama</td>
                    <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                    <td style="padding-bottom: 4px;" valign="top">{{ $ppk }}</td>
                </tr>
                <tr>
                    <td style="width: 20px; padding-bottom: 4px;"></td>
                    <td style="width: 110px; padding-bottom: 4px;" valign="top">Jabatan</td>
                    <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                    <td style="padding-bottom: 4px;" valign="top">{{ $ppkJabatan }}</td>
                </tr>
            </table>
            <p>Yang selanjutnya disebut sebagai PIHAK PERTAMA.</p>

            <table class="w-full" cellpadding="0" cellspacing="0" style="width: 100%;">
                <tr>
                    <td style="width: 20px; padding-bottom: 4px;" valign="top">2.</td>
                    <td style="width: 110px; padding-bottom: 4px;" valign="top">Nama</td>
                    <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                    <td style="padding-bottom: 4px;" valign="top">{{ $vendor }}</td>
                </tr>
                <tr>
                    <td style="width: 20px; padding-bottom: 4px;"></td>
                    <td style="width: 110px; padding-bottom: 4px;" valign="top">Jabatan</td>
                    <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                    <td style="padding-bottom: 4px;" valign="top">{{ $vendorJabatan }}</td>
                </tr>
                <tr>
                    <td style="width: 20px; padding-bottom: 4px;"></td>
                    <td style="width: 110px; padding-bottom: 4px;" valign="top">Alamat Kantor</td>
                    <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                    <td style="padding-bottom: 4px;" valign="top">{{ $vendorAlamat }}</td>
                </tr>
            </table>
            <p>Yang selanjutnya disebut sebagai PIHAK KEDUA.</p>

            <div>
                <p>Kedua belah pihak berdasarkan:</p>
                <ol class="ml-5 list-decimal space-y-1">
                    <li>Surat Perintah Kerja No. {{ $nomorSpk }}, Tanggal {{ $tanggalSpk }}</li>
                    <li>BA. Hasil Pemeriksaan Penyelesaian Pek. No. {{ $nomorBapp }}, Tgl {{ $tanggalBapp }}</li>
                </ol>
            </div>

            <div>
                <p>dengan ini telah setuju dan bersepakat untuk melakukan Serah Terima Pekerjaan tersebut, dengan ketentuan sbb :</p>
                <p class="mt-4 text-center font-semibold">Pasal 1</p>
                <p class="mt-4">PIHAK KEDUA menyerahkan kepada PIHAK PERTAMA dan PIHAK PERTAMA menyatakan menerima dari PIHAK KEDUA seluruh hasil pekerjaan untuk:</p>

                <table class="mt-3 w-full" cellpadding="0" cellspacing="0" style="margin-top: 12px; width: 100%;">
                    <tr>
                        <td style="width: 18px; padding-bottom: 4px;" valign="top">a.</td>
                        <td style="width: 130px; padding-bottom: 4px;" valign="top">Pekerjaan</td>
                        <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $kegiatan }}</td>
                    </tr>
                    <tr>
                        <td style="width: 18px; padding-bottom: 4px;" valign="top">b.</td>
                        <td style="width: 130px; padding-bottom: 4px;" valign="top">Lokasi</td>
                        <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $lokasi }}</td>
                    </tr>
                    <tr>
                        <td style="width: 18px; padding-bottom: 4px;" valign="top">c.</td>
                        <td style="width: 130px; padding-bottom: 4px;" valign="top">Instansi</td>
                        <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $instansi }}</td>
                    </tr>
                    <tr>
                        <td style="width: 18px; padding-bottom: 4px;" valign="top">d.</td>
                        <td style="width: 130px; padding-bottom: 4px;" valign="top">DIPA, No./Tanggal</td>
                        <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $dipa }}</td>
                    </tr>
                    <tr>
                        <td style="width: 18px; padding-bottom: 4px;" valign="top">e.</td>
                        <td style="width: 130px; padding-bottom: 4px;" valign="top">S.P.K</td>
                        <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">No. {{ $nomorSpk }}, Tanggal {{ $tanggalSpk }}</td>
                    </tr>
                    <tr>
                        <td style="width: 18px; padding-bottom: 4px;" valign="top">f.</td>
                        <td style="width: 130px; padding-bottom: 4px;" valign="top">Harga Borongan</td>
                        <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $harga }}</td>
                    </tr>
                    <tr>
                        <td style="width: 18px; padding-bottom: 4px;" valign="top">g.</td>
                        <td style="width: 130px; padding-bottom: 4px;" valign="top">Pemborong</td>
                        <td style="width: 14px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $pemborong }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="mt-16 text-right text-sm text-slate-700">
            Demikian......................../2
        </div>
    </div>

    <div class="print-page mx-auto max-w-4xl bg-white px-10 py-8 text-[14px] leading-7">
        <p class="text-center">2</p>

        <div class="mt-12 space-y-10">
            <div>
                <p class="text-center font-semibold">Pasal 2</p>
                <p class="mt-4">Penyerahan sebagaimana dimaksud dalam Pasal 1 berupa seluruh {{ $kegiatan }}</p>
            </div>

            <div>
                <p class="text-center font-semibold">Pasal 3</p>
                <p class="mt-4">Sebagai kelengkapan Berita Acara Serah Terima Pekerjaan tersebut diatas, dilampirkan {{ $laporan }}</p>
                <p class="mt-4">Demikianlah Berita Acara Serah Terima ini ditandatangani di Jakarta pada tanggal tersebut diatas oleh kedua belah pihak dalam rangkap 10 (sepuluh) untuk dipergunakan seperlunya.</p>
            </div>
        </div>

        <table class="mt-28 w-full text-[14px]" cellpadding="0" cellspacing="0" style="margin-top: 112px; width: 100%;">
            <tr>
                <td style="width: 50%; padding-right: 48px;" valign="top">
                    <p class="uppercase">PIHAK KESATU,</p>
                    <div style="height: 96px;"></div>
                    <p class="font-semibold uppercase">{{ $ppk }}</p>
                    <p>NIP. {{ $nipPpk }}</p>
                </td>
                <td style="width: 50%; padding-left: 48px;" valign="top">
                    <p class="uppercase">PIHAK KEDUA,</p>
                    <div style="height: 96px;"></div>
                    <p class="font-semibold uppercase">{{ $vendor }}</p>
                    <p class="uppercase">{{ $vendorJabatan }}</p>
                </td>
            </tr>
        </table>
    </div>
</x-generate-document-shell>
