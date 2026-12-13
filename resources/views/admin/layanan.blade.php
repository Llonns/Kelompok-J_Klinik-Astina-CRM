@extends('layouts.admin')

@section('title', 'Data Layanan')
@section('header_title', 'DATA LAYANAN KLINIK')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-100 space-y-5">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.layanan.index') }}" class="w-full sm:w-80">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Cari layanan atau nama dokter..."
                    class="w-full px-4 py-2 border border-amber-400 rounded-xl text-sm focus:outline-none">
            </form>

           <button type="button" onclick="openModalTambahLayanan()"
                class="px-4 py-2 border border-[#C58B0F] bg-white text-slate-900 font-semibold text-sm rounded-lg hover:bg-[#C58B0F] hover:text-white transition">
                + Tambah Layanan
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[650px]">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-800 text-sm font-bold">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama Layanan</th>
                        <th class="py-3 px-4">Dokter Penanggung Jawab</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($services as $index => $srv)
                    <tr class="hover:bg-slate-50">
                        <td class="py-4 px-4">{{ $services->firstItem() + $index }}</td>
                        <td class="py-4 px-4 font-semibold text-slate-900">{{ $srv->nama_layanan }}</td>
                        <td class="py-4 px-4 text-slate-700">
                            <div class="font-medium">{{ $srv->doctor->nama_dokter ?? '-' }}</div>
                            <div class="text-xs text-slate-400">{{ $srv->doctor->spesialisasi_poli ?? '' }}</div>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $srv->status_layanan === 'Tersedia' ? 'bg-emerald-50 text-emerald-700 border border-emerald-300' : 'bg-slate-100 text-slate-600 border border-slate-300' }}">
                                {{ $srv->status_layanan }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                    onclick="openModalEditLayanan(this)"
                                    data-id="{{ $srv->id }}"
                                    data-doctor="{{ $srv->doctor_id }}"
                                    data-nama="{{ $srv->nama_layanan }}"
                                    data-status="{{ $srv->status_layanan }}"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-400 hover:bg-amber-500 hover:text-white transition">
                                    Edit
                                </button>

                                <form action="{{ route('admin.layanan.destroy', $srv->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus layanan {{ $srv->nama_layanan }}?')">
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
                        <td colspan="5" class="py-8 text-center text-slate-400">Belum ada data layanan tersimpan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $services->links() }}
        </div>
    </div>
</div>

<!-- Modal Tambah Layanan -->
<div id="modalTambahLayanan" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden">
        <!-- Header Emas -->
        <div class="bg-[#C58B0F] px-6 py-4 flex justify-between items-center">
            <h3 class="font-bold text-base text-white">Tambah Data Layanan Baru</h3>
            <button type="button" onclick="closeModalTambahLayanan()" class="text-white/80 hover:text-white text-2xl leading-none">&times;</button>
        </div>

        <form action="{{ route('admin.layanan.store') }}" method="POST" class="p-6 space-y-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">PILIH DOKTER PENANGGUNG JAWAB *</label>
                <select name="doctor_id" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 bg-white focus:border-[#C58B0F] focus:outline-none">
                    <option value="" disabled selected>-- Pilih Dokter --</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}">{{ $doc->nama_dokter }} ({{ $doc->spesialisasi_poli }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">NAMA LAYANAN *</label>
                <input type="text" name="nama_layanan" placeholder="Contoh: USG 4 Dimensi HD Live" required
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">STATUS LAYANAN</label>
                <select name="status_layanan" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 bg-white focus:border-[#C58B0F] focus:outline-none">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="flex justify-end items-center gap-3 pt-2">
                <button type="button" onclick="closeModalTambahLayanan()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#C58B0F] hover:bg-[#a8750c] text-white font-semibold shadow-sm transition">Simpan Layanan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Layanan -->
<div id="modalEditLayanan" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-xl overflow-hidden">
        <!-- Header Emas -->
        <div class="bg-[#C58B0F] px-6 py-4 flex justify-between items-center">
            <h3 class="font-bold text-base text-white">Edit Data Layanan</h3>
            <button type="button" onclick="closeModalEditLayanan()" class="text-white/80 hover:text-white text-2xl leading-none">&times;</button>
        </div>

        <form id="formEditLayanan" method="POST" class="p-6 space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">PILIH DOKTER PENANGGUNG JAWAB *</label>
                <select name="doctor_id" id="edit_doctor_id" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 bg-white focus:border-[#C58B0F] focus:outline-none">
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}">{{ $doc->nama_dokter }} ({{ $doc->spesialisasi_poli }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">NAMA LAYANAN *</label>
                <input type="text" name="nama_layanan" id="edit_nama_layanan" required
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">STATUS LAYANAN</label>
                <select name="status_layanan" id="edit_status_layanan" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 bg-white focus:border-[#C58B0F] focus:outline-none">
                    <option value="Tersedia">Tersedia</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="flex justify-end items-center gap-3 pt-2">
                <button type="button" onclick="closeModalEditLayanan()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#C58B0F] hover:bg-[#a8750c] text-white font-semibold shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModalTambahLayanan() {
        const m = document.getElementById('modalTambahLayanan');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeModalTambahLayanan() {
        const m = document.getElementById('modalTambahLayanan');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
    function openModalEditLayanan(btn) {
        const id = btn.getAttribute('data-id');
        document.getElementById('formEditLayanan').action = `/layanan/${id}`;
        document.getElementById('edit_doctor_id').value = btn.getAttribute('data-doctor');
        document.getElementById('edit_nama_layanan').value = btn.getAttribute('data-nama');
        document.getElementById('edit_status_layanan').value = btn.getAttribute('data-status');

        const m = document.getElementById('modalEditLayanan');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeModalEditLayanan() {
        const m = document.getElementById('modalEditLayanan');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection