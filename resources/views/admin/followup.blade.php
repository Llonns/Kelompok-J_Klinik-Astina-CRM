@extends('layouts.admin')

@section('title', 'Follow-up (H+1)')
@section('header_title', 'Follow UP (H+1) Pasca Pelayanan')

@section('content')
<div class="space-y-6">
    <!-- Banner Terang dengan Aksen Garis Kiri Emas -->
    <div class="bg-[#F0F4F8] border border-slate-200 border-l-4 border-l-[#C58B0F] p-5 sm:p-6 rounded-xl shadow-sm space-y-2">
        <span class="inline-block px-3 py-1 rounded-full bg-slate-200/80 text-[#1A2E3B] text-xs font-semibold">
            Layanan Pasca Tindakan
        </span>
        <h2 class="text-lg sm:text-xl font-bold text-[#1A2E3B]">Pemantauan Kondisi Pasien (H+1 Pasca Pelayanan)</h2>
        <p class="text-xs sm:text-sm text-slate-600">Kirim pesan otomatis untuk menanyakan kondisi kesehatan Ibu dan Bayi sehari setelah pemeriksaan/tindakan.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h3 class="font-bold text-base text-slate-900">Daftar Pasien H+1 Membutuhkan Follow-up</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[680px]">
                <thead>
                    <tr class="bg-slate-200/80 text-slate-800 text-xs font-bold uppercase">
                        <th class="py-3.5 px-5">Pasien</th>
                        <th class="py-3.5 px-5">Tindakan Kemarin</th>
                        <th class="py-3.5 px-5">Dokter Penanggung Jawab</th>
                        <th class="py-3.5 px-5 text-center">Status Pemantauan</th>
                        <th class="py-3.5 px-5 text-center">Aksi Follow-Up</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse($pasienKemarin as $pasien)
                    <tr class="hover:bg-slate-50">
                        <td class="py-4 px-5">
                            <div class="font-bold text-slate-900">{{ $pasien->nama_pasien }}</div>
                            <div class="text-xs text-slate-500">{{ $pasien->no_wa }}</div>
                        </td>
                        <td class="py-4 px-5 text-slate-800">{{ $pasien->kategori_layanan }}</td>
                        <td class="py-4 px-5 text-slate-800">{{ $pasien->dokter }}</td>
                        <td class="py-4 px-5 text-center">
                            <span id="status-badge-{{ $pasien->id }}" class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $pasien->status_crm === 'Sudah Dihubungi' ? 'bg-emerald-50 text-emerald-700 border border-emerald-300' : 'bg-amber-200/80 text-slate-800 border border-amber-400' }}">
                                {{ $pasien->status_crm === 'Sudah Dihubungi' ? 'Sudah Dihubungi' : 'Belum Dihubungi' }}
                            </span>
                        </td>
                        <td class="py-4 px-5 text-center">
                            <button type="button"
                                onclick="openModalWa(this)"
                                data-id="{{ $pasien->id }}"
                                data-nama="{{ $pasien->nama_pasien }}"
                                data-wa="{{ $pasien->no_wa }}"
                                data-layanan="{{ $pasien->kategori_layanan }}"
                                data-dokter="{{ $pasien->dokter }}"
                                data-tanggal="{{ \Carbon\Carbon::parse($pasien->tanggal_kunjungan)->format('d/m/Y') }}"
                                data-sesi="{{ $pasien->sesi_jam }}"
                                data-jenis="Follow-up (H+1)"
                                class="px-4 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-400 hover:bg-emerald-600 hover:text-white transition whitespace-nowrap">
                                Kirim WA
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400 text-sm">Tidak ada pasien pasca pelayanan (H+1) untuk hari ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $pasienKemarin->links() }}
        </div>
    </div>
</div>
@endsection