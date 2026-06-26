@php
    use Carbon\Carbon;

    $kegiatan = request('kegiatan', 'Nama Kegiatan');
    $nomor = request('nomor_dokumen', 'AUTO/SPMK/001/GI/2026');
    $tanggalRaw = request('tanggal_dokumen', now()->format('Y-m-d'));
    $tanggal = Carbon::parse($tanggalRaw)->translatedFormat('d F Y');
    $namaPpk = request('nama_ppk', 'TOMY SUSANTO, S.H');
    $jabatanPpk = request('jabatan_ppk', 'Pejabat Pembuat Komitmen Bidang Gedung dan Instalasi');
    $alamatPpk = request('alamat_ppk', 'Jl. Jenderal Gatot Subroto - Jakarta Pusat');
    $nomorSpk = request('nomor_spk', 'AUTO/SPK/001/GI/2026');
    $tanggalSpkRaw = request('tanggal_spk', $tanggalRaw);
    $tanggalSpk = Carbon::parse($tanggalSpkRaw)->translatedFormat('d F Y');
    $perusahaan = request('perusahaan', 'PT PENYEDIA BARANG/JASA');
    $alamatPerusahaan = request('alamat_perusahaan', '-');
    $direktur = request('direktur', 'NAMA DIREKTUR');
    $harga = request('harga', 'Rp 0');
    $durasi = request('durasi', '30 hari kalender');
    $denda = request('denda', 'Denda sesuai ketentuan kontrak.');
@endphp

<x-generate-document-shell title="Surat Perintah Mulai Kerja (SPMK)" :doc-number="$nomor">
    <div class="print-page mx-auto max-w-4xl bg-white px-10 py-8 text-[15px] leading-6">
        @include('aset.generate-dokumen.partials.header')

        <div class="mt-8 text-center">
            <p class="text-[16px] font-semibold uppercase">Surat Perintah Mulai Kerja (SPMK)</p>
            <p class="mt-1 text-[14px]">Nomor : <span class="font-semibold">{{ $nomor }}</span></p>
        </div>

        <div class="mt-10 space-y-6 text-[15px] leading-7">
            <div>
                <p>Yang bertanda tangan dibawah ini:</p>
                <table class="mt-3 w-full" cellpadding="0" cellspacing="0" style="margin-top: 12px; width: 100%;">
                    <tr>
                        <td style="width: 95px; padding-bottom: 4px;">Nama</td>
                        <td style="width: 16px; padding-bottom: 4px;">:</td>
                        <td style="padding-bottom: 4px;">{{ $namaPpk }}</td>
                    </tr>
                    <tr>
                        <td style="width: 95px; padding-bottom: 4px;">Jabatan</td>
                        <td style="width: 16px; padding-bottom: 4px;">:</td>
                        <td style="padding-bottom: 4px;">{{ $jabatanPpk }}</td>
                    </tr>
                    <tr>
                        <td style="width: 95px; padding-bottom: 4px;">Alamat</td>
                        <td style="width: 16px; padding-bottom: 4px;">:</td>
                        <td style="padding-bottom: 4px;">{{ $alamatPpk }}</td>
                    </tr>
                </table>
            </div>

            <p>Selanjutnya disebut sebagai {{ $jabatanPpk }}.</p>

            <div>
                <p>Berdasarkan :</p>
                <p>Surat Perintah Kerja No. {{ $nomorSpk }}, Tanggal {{ $tanggalSpk }}</p>
            </div>

            <div>
                <p>Bersama ini memerintahkan :</p>
                <table class="mt-3 w-full" cellpadding="0" cellspacing="0" style="margin-top: 12px; width: 100%;">
                    <tr>
                        <td style="width: 220px; padding-bottom: 4px;" valign="top">Nama Perusahaan</td>
                        <td style="width: 16px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $perusahaan }}</td>
                    </tr>
                    <tr>
                        <td style="width: 220px; padding-bottom: 4px;" valign="top">Alamat Perusahaan</td>
                        <td style="width: 16px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $alamatPerusahaan }}</td>
                    </tr>
                    <tr>
                        <td style="width: 220px; padding-bottom: 4px;" valign="top">Yang Dalam Ini Diwakili Oleh</td>
                        <td style="width: 16px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $direktur }}</td>
                    </tr>
                </table>
            </div>

            <p>selanjutnya disebut sebagai Penyedia Barang/Jasa;</p>

            <div>
                <p>untuk segera memulai pelaksanaan pekerjaan dengan memperhatikan ketentuan-ketentuan sebagai berikut :</p>
                <table class="mt-3 w-full" cellpadding="0" cellspacing="0" style="margin-top: 12px; width: 100%;">
                    <tr>
                        <td style="width: 22px; padding-bottom: 4px;" valign="top">1.</td>
                        <td style="width: 180px; padding-bottom: 4px;" valign="top">Pekerjaan</td>
                        <td style="width: 16px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $kegiatan }}</td>
                    </tr>
                    <tr>
                        <td style="width: 22px; padding-bottom: 4px;" valign="top">2.</td>
                        <td style="width: 180px; padding-bottom: 4px;" valign="top">Harga Borongan</td>
                        <td style="width: 16px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $harga }}</td>
                    </tr>
                    <tr>
                        <td style="width: 22px; padding-bottom: 4px;" valign="top">3.</td>
                        <td style="width: 180px; padding-bottom: 4px;" valign="top">Tanggal mulai kerja</td>
                        <td style="width: 16px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $tanggal }}</td>
                    </tr>
                    <tr>
                        <td style="width: 22px; padding-bottom: 4px;" valign="top">4.</td>
                        <td style="width: 180px; padding-bottom: 4px;" valign="top">Syarat-syarat pekerjaan</td>
                        <td style="width: 16px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">Sesuai dengan persyaratan dan ketentuan kontrak</td>
                    </tr>
                    <tr>
                        <td style="width: 22px; padding-bottom: 4px;" valign="top">5.</td>
                        <td style="width: 180px; padding-bottom: 4px;" valign="top">Waktu penyelesaian</td>
                        <td style="width: 16px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $durasi }}</td>
                    </tr>
                    <tr>
                        <td style="width: 22px; padding-bottom: 4px;" valign="top">6.</td>
                        <td style="width: 180px; padding-bottom: 4px;" valign="top">Denda</td>
                        <td style="width: 16px; padding-bottom: 4px;" valign="top">:</td>
                        <td style="padding-bottom: 4px;" valign="top">{{ $denda }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <table class="mt-24 w-full text-[15px]" cellpadding="0" cellspacing="0" style="margin-top: 96px; width: 100%;">
            <tr>
                <td style="width: 50%; padding-right: 40px;" valign="top">
                    <p class="uppercase">Menerima dan Menyetujui:</p>
                    <p class="mt-2 font-semibold uppercase" style="margin-top: 8px;">{{ $perusahaan }}</p>
                    <div style="height: 96px;"></div>
                    <p class="font-semibold uppercase">{{ $direktur }}</p>
                    <p class="uppercase">Direktur</p>
                </td>
                <td style="width: 50%; padding-left: 40px;" valign="top">
                    <p>Jakarta, {{ $tanggal }}</p>
                    <p class="mt-2 uppercase" style="margin-top: 8px;">{{ $jabatanPpk }}</p>
                    <div style="height: 96px;"></div>
                    <p class="font-semibold uppercase">{{ $namaPpk }}</p>
                    <p>NIP. 19850522 200502 1 002</p>
                </td>
            </tr>
        </table>
    </div>
</x-generate-document-shell>
