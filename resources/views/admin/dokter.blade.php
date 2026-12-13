@extends('layouts.admin')

@section('title', 'Data Dokter')
@section('header_title', 'DATA DOKTER & JADWAL PRAKTIK')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-100 space-y-5">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.dokter.index') }}" class="w-full sm:w-80">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Cari nama dokter atau poli..."
                    class="w-full px-4 py-2 border border-amber-400 rounded-xl text-sm focus:outline-none">
            </form>

            <button type="button" onclick="openModalTambahDokter()"
                class="px-4 py-2 border border-[#C58B0F] bg-white text-slate-900 font-semibold text-sm rounded-lg hover:bg-[#C58B0F] hover:text-white transition">
                + Tambah Dokter
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[680px]">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-800 text-sm font-bold">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama Dokter</th>
                        <th class="py-3 px-4">Spesialisasi / Poli</th>
                        <th class="py-3 px-4">Jadwal Praktik</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($doctors as $index => $doc)
                    <tr class="hover:bg-slate-50">
                        <td class="py-4 px-4">{{ $doctors->firstItem() + $index }}</td>
                        <td class="py-4 px-4 font-semibold text-slate-900">{{ $doc->nama_dokter }}</td>
                        <td class="py-4 px-4 text-slate-700">{{ $doc->spesialisasi_poli }}</td>
                        <td class="py-4 px-4 text-slate-600">{{ $doc->jadwal_praktik }}</td>
                        <td class="py-4 px-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $doc->status_aktif === 'Aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-300' : 'bg-amber-100 text-amber-800 border border-amber-300' }}">
                                {{ $doc->status_aktif }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                    onclick="openModalEditDokter(this)"
                                    data-id="{{ $doc->id }}"
                                    data-nama="{{ $doc->nama_dokter }}"
                                    data-poli="{{ $doc->spesialisasi_poli }}"
                                    data-jadwal="{{ $doc->jadwal_praktik }}"
                                    data-status="{{ $doc->status_aktif }}"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-400 hover:bg-amber-500 hover:text-white transition">
                                    Edit
                                </button>

                                <form action="{{ route('admin.dokter.destroy', $doc->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data {{ $doc->nama_dokter }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-400 hover:bg-rose-600 hover:text-white transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">Belum ada data dokter tersimpan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $doctors->links() }}
        </div>
    </div>
</div>

<!-- Modal Tambah Dokter -->
<div id="modalTambahDokter" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden">
        <!-- Header Emas -->
        <div class="bg-[#C58B0F] px-6 py-4 flex justify-between items-center">
            <h3 class="font-bold text-base text-white">Tambah Data Dokter Baru</h3>
            <button type="button" onclick="closeModalTambahDokter()" class="text-white/80 hover:text-white text-2xl leading-none">&times;</button>
        </div>

        <form action="{{ route('admin.dokter.store') }}" method="POST" class="p-6 space-y-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">NAMA DOKTER & GELAR *</label>
                <input type="text" name="nama_dokter" placeholder="Contoh: dr. Iwan Irawan, Sp.OG" required
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">SPESIALISASI / POLI *</label>
                <input type="text" name="spesialisasi_poli" placeholder="Contoh: Poli Kandungan & Kebidanan (Sp.OG)" required
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">JADWAL PRAKTIK *</label>
                <input type="text" name="jadwal_praktik" placeholder="Contoh: Senin - Sabtu (08:00 - 21:00 WIB)" required
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">STATUS</label>
                <select name="status_aktif" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
                    <option value="Aktif">Aktif</option>
                    <option value="Cuti">Cuti</option>
                </select>
            </div>
            <div class="flex justify-end items-center gap-3 pt-2">
                <button type="button" onclick="closeModalTambahDokter()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#C58B0F] hover:bg-[#a8750c] text-white font-semibold shadow-sm transition">Simpan Dokter</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Dokter -->
<div id="modalEditDokter" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden">
        <!-- Header Emas -->
        <div class="bg-[#C58B0F] px-6 py-4 flex justify-between items-center">
            <h3 class="font-bold text-base text-white">Edit Data Dokter</h3>
            <button type="button" onclick="closeModalEditDokter()" class="text-white/80 hover:text-white text-2xl leading-none">&times;</button>
        </div>

        <form id="formEditDokter" method="POST" class="p-6 space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">NAMA DOKTER & GELAR *</label>
                <input type="text" name="nama_dokter" id="edit_nama_dokter" required
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">SPESIALISASI / POLI *</label>
                <input type="text" name="spesialisasi_poli" id="edit_spesialisasi_poli" required
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">JADWAL PRAKTIK *</label>
                <input type="text" name="jadwal_praktik" id="edit_jadwal_praktik" required
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">STATUS</label>
                <select name="status_aktif" id="edit_status_aktif" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
                    <option value="Aktif">Aktif</option>
                    <option value="Cuti">Cuti</option>
                </select>
            </div>
            <div class="flex justify-end items-center gap-3 pt-2">
                <button type="button" onclick="closeModalEditDokter()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#C58B0F] hover:bg-[#a8750c] text-white font-semibold shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModalTambahDokter() {
        const m = document.getElementById('modalTambahDokter');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeModalTambahDokter() {
        const m = document.getElementById('modalTambahDokter');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
    function openModalEditDokter(btn) {
        const id = btn.getAttribute('data-id');
        document.getElementById('formEditDokter').action = `/dokter/${id}`;
        document.getElementById('edit_nama_dokter').value = btn.getAttribute('data-nama');
        document.getElementById('edit_spesialisasi_poli').value = btn.getAttribute('data-poli');
        document.getElementById('edit_jadwal_praktik').value = btn.getAttribute('data-jadwal');
        document.getElementById('edit_status_aktif').value = btn.getAttribute('data-status');

        const m = document.getElementById('modalEditDokter');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeModalEditDokter() {
        const m = document.getElementById('modalEditDokter');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection