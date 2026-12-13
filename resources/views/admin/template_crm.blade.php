@extends('layouts.admin')

@section('title', 'Template Pesan CRM')
@section('header_title', 'TEMPLATE PESAN WHATSAPP CRM')

@section('content')
<div class="space-y-6">
    <!-- Panduan Variabel Placeholder -->
    <div class="bg-amber-50 border border-amber-300 rounded-2xl p-4 text-xs sm:text-sm text-slate-700">
        <div class="font-bold text-amber-900 mb-1">💡 Panduan Variabel Otomatis (Placeholder):</div>
        <p class="mb-2">Gunakan kode berikut di dalam isi pesan agar otomatis terisi data pasien saat dikirim:</p>
        <div class="flex flex-wrap gap-2 font-mono text-xs">
            <span class="px-2.5 py-1 bg-white border border-amber-300 rounded-lg">{nama_pasien}</span>
            <span class="px-2.5 py-1 bg-white border border-amber-300 rounded-lg">{kategori_layanan}</span>
            <span class="px-2.5 py-1 bg-white border border-amber-300 rounded-lg">{dokter}</span>
            <span class="px-2.5 py-1 bg-white border border-amber-300 rounded-lg">{tanggal_kunjungan}</span>
            <span class="px-2.5 py-1 bg-white border border-amber-300 rounded-lg">{sesi_jam}</span>
        </div>
    </div>

    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-100 space-y-5">
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.template.index') }}" class="w-full sm:w-80">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Cari judul atau kategori template..."
                    class="w-full px-4 py-2 border border-amber-400 rounded-xl text-sm focus:outline-none">
            </form>

            <button type="button" onclick="openModalTambahTemplate()"
                class="px-4 py-2 border border-[#C58B0F] bg-white text-slate-900 font-semibold text-sm rounded-lg hover:bg-[#C58B0F] hover:text-white transition">
                + Tambah Template
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[750px]">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-800 text-sm font-bold">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Judul Template</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Isi Pesan WhatsApp</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($templates as $index => $tpl)
                    <tr class="hover:bg-slate-50 align-top">
                        <td class="py-4 px-4">{{ $templates->firstItem() + $index }}</td>
                        <td class="py-4 px-4 font-semibold text-slate-900">
                            <div>{{ $tpl->judul_template }}</div>
                            <div class="text-xs font-mono text-slate-400 mt-0.5">{{ $tpl->kode_template }}</div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-300">
                                {{ $tpl->kategori }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-slate-600 max-w-md">
                            <div class="whitespace-pre-line text-xs bg-slate-50 p-3 rounded-xl border border-slate-200">{{ $tpl->isi_pesan }}</div>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $tpl->status_aktif === 'Aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-300' : 'bg-slate-100 text-slate-600 border border-slate-300' }}">
                                {{ $tpl->status_aktif }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                    onclick="openModalEditTemplate(this)"
                                    data-id="{{ $tpl->id }}"
                                    data-judul="{{ $tpl->judul_template }}"
                                    data-kategori="{{ $tpl->kategori }}"
                                    data-pesan="{{ $tpl->isi_pesan }}"
                                    data-status="{{ $tpl->status_aktif }}"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-400 hover:bg-amber-500 hover:text-white transition">
                                    Edit
                                </button>

                                <form action="{{ route('admin.template.destroy', $tpl->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus template {{ $tpl->judul_template }}?')">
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
                        <td colspan="6" class="py-8 text-center text-slate-400">Belum ada template pesan CRM tersimpan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $templates->links() }}
        </div>
    </div>
</div>

<!-- Modal Tambah Template -->
<div id="modalTambahTemplate" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full shadow-xl overflow-hidden">
        <!-- Header Emas -->
        <div class="bg-[#C58B0F] px-6 py-4 flex justify-between items-center">
            <h3 class="font-bold text-base text-white">Tambah Template Pesan CRM</h3>
            <button type="button" onclick="closeModalTambahTemplate()" class="text-white/80 hover:text-white text-2xl leading-none">&times;</button>
        </div>

        <form action="{{ route('admin.template.store') }}" method="POST" class="p-6 space-y-4 text-sm">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">JUDUL TEMPLATE *</label>
                <input type="text" name="judul_template" placeholder="Contoh: Pengingat Kontrol Kehamilan" required
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">KATEGORI PESAN *</label>
                <select name="kategori" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 bg-white focus:border-[#C58B0F] focus:outline-none">
                    <option value="Konfirmasi">Konfirmasi</option>
                    <option value="Pengingat H-1">Pengingat H-1</option>
                    <option value="Follow-Up H+1">Follow-Up H+1</option>
                    <option value="Umum">Umum</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">ISI PESAN WHATSAPP *</label>
                <textarea name="isi_pesan" rows="5" required placeholder="Halo *{nama_pasien}*, jadwal kunjungan Anda..."
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">STATUS</label>
                <select name="status_aktif" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 bg-white focus:border-[#C58B0F] focus:outline-none">
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="flex justify-end items-center gap-3 pt-2">
                <button type="button" onclick="closeModalTambahTemplate()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#C58B0F] hover:bg-[#a8750c] text-white font-semibold shadow-sm transition">Simpan Template</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Template -->
<div id="modalEditTemplate" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full shadow-xl overflow-hidden">
        <!-- Header Emas -->
        <div class="bg-[#C58B0F] px-6 py-4 flex justify-between items-center">
            <h3 class="font-bold text-base text-white">Edit Template Pesan CRM</h3>
            <button type="button" onclick="closeModalEditTemplate()" class="text-white/80 hover:text-white text-2xl leading-none">&times;</button>
        </div>

        <form id="formEditTemplate" method="POST" class="p-6 space-y-4 text-sm">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">JUDUL TEMPLATE *</label>
                <input type="text" name="judul_template" id="edit_judul_template" required
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">KATEGORI PESAN *</label>
                <select name="kategori" id="edit_kategori_template" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 bg-white focus:border-[#C58B0F] focus:outline-none">
                    <option value="Konfirmasi">Konfirmasi</option>
                    <option value="Pengingat H-1">Pengingat H-1</option>
                    <option value="Follow-Up H+1">Follow-Up H+1</option>
                    <option value="Umum">Umum</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">ISI PESAN WHATSAPP *</label>
                <textarea name="isi_pesan" id="edit_isi_pesan" rows="5" required
                    class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 focus:border-[#C58B0F] focus:outline-none"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">STATUS</label>
                <select name="status_aktif" id="edit_status_template" class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 bg-white focus:border-[#C58B0F] focus:outline-none">
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="flex justify-end items-center gap-3 pt-2">
                <button type="button" onclick="closeModalEditTemplate()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#C58B0F] hover:bg-[#a8750c] text-white font-semibold shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModalTambahTemplate() {
        const m = document.getElementById('modalTambahTemplate');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeModalTambahTemplate() {
        const m = document.getElementById('modalTambahTemplate');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
    function openModalEditTemplate(btn) {
        const id = btn.getAttribute('data-id');
        document.getElementById('formEditTemplate').action = `/template-crm/${id}`;
        document.getElementById('edit_judul_template').value = btn.getAttribute('data-judul');
        document.getElementById('edit_kategori_template').value = btn.getAttribute('data-kategori');
        document.getElementById('edit_isi_pesan').value = btn.getAttribute('data-pesan');
        document.getElementById('edit_status_template').value = btn.getAttribute('data-status');

        const m = document.getElementById('modalEditTemplate');
        m.classList.remove('hidden'); m.classList.add('flex');
    }
    function closeModalEditTemplate() {
        const m = document.getElementById('modalEditTemplate');
        m.classList.add('hidden'); m.classList.remove('flex');
    }
</script>
@endsection