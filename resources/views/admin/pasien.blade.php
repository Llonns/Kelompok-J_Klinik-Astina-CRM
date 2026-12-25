@extends('layouts.admin')

@section('title', 'Data Pasien')
@section('header_title', 'DATA PASIEN')

@section('content')
<div class="space-y-6">
    <!-- 3 Kartu Atas -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
        <div class="bg-white p-5 rounded-2xl border border-slate-300">
            <span class="text-xs font-semibold text-slate-600">Pesan Masuk Hari Ini</span>
            <div class="text-3xl font-extrabold text-slate-900 my-1">{{ $pesanHariIni }}</div>
            <span class="text-xs text-slate-500">Pasien</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-300">
            <span class="text-xs font-semibold text-slate-600">Pengingat Kontrol (H-1)</span>
            <div class="text-3xl font-extrabold text-slate-900 my-1">{{ $pengingatH1 }}</div>
            <span class="text-xs text-slate-500">Jadwal Menunggu</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-300">
            <span class="text-xs font-semibold text-slate-600">Pemantauan Pasca (H+1)</span>
            <div class="text-3xl font-extrabold text-slate-900 my-1">{{ $pemantauanH1 }}</div>
            <span class="text-xs text-slate-500">Pesan Siap Kirim</span>
        </div>
    </div>

    <!-- Tabel Data Pasien + Pencarian -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-100 space-y-5">
        <form method="GET" action="{{ route('admin.pasien') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <div class="relative w-full sm:w-80">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="🔍 Cari Pasien..."
                    class="w-full px-4 py-2 border border-amber-400 rounded-xl text-sm focus:outline-none">
            </div>

            <div class="flex items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="w-full sm:w-auto px-4 py-2 bg-slate-100 rounded-xl text-sm font-medium text-slate-700">
                    <option value="">Filter Status (Semua)</option>
                    <option value="Menunggu Konfirmasi" {{ request('status') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                    <option value="Siap Kirim Pesan" {{ request('status') == 'Siap Kirim Pesan' ? 'selected' : '' }}>Siap Kirim Pesan</option>
                    <option value="Sudah Dihubungi" {{ request('status') == 'Sudah Dihubungi' ? 'selected' : '' }}>Sudah Dihubungi</option>
                    <option value="Dikonfirmasi Hadir" {{ request('status') == 'Dikonfirmasi Hadir' ? 'selected' : '' }}>Dikonfirmasi Hadir</option>
                </select>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[780px]">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-800 text-sm font-bold">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama Pasien</th>
                        <th class="py-3 px-4">Jenis Layanan</th>
                        <th class="py-3 px-4">Tanggal & Sesi</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($dataPasien as $index => $pasien)
                    <tr class="hover:bg-slate-50">
                        <td class="py-4 px-4">{{ $dataPasien->firstItem() + $index }}</td>
                        <td class="py-4 px-4">
                            <div class="font-semibold text-slate-900">{{ $pasien->nama_pasien }}</div>
                            <div class="text-xs text-slate-400">{{ $pasien->no_wa }}</div>
                        </td>
                        <td class="py-4 px-4">{{ $pasien->kategori_layanan }}</td>
                        <td class="py-4 px-4">
                            <div>{{ \Carbon\Carbon::parse($pasien->tanggal_kunjungan)->format('d/m/Y') }}</div>
                            <div class="text-xs text-slate-400">{{ $pasien->sesi_jam }}</div>
                        </td>
                        <td class="py-4 px-4">
                            <span id="status-badge-{{ $pasien->id }}" class="px-2.5 py-1 rounded-full text-xs font-medium whitespace-nowrap {{ in_array($pasien->status_crm, ['Sudah Dihubungi', 'Dikonfirmasi Hadir']) ? 'bg-emerald-50 text-emerald-700 border border-emerald-400' : 'text-slate-700' }}">
                                {{ $pasien->status_crm }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button type="button"
                                    onclick="openModalWa(this)"
                                    data-id="{{ $pasien->id }}"
                                    data-nama="{{ $pasien->nama_pasien }}"
                                    data-wa="{{ $pasien->no_wa }}"
                                    data-layanan="{{ $pasien->kategori_layanan }}"
                                    data-dokter="{{ $pasien->dokter }}"
                                    data-tanggal="{{ \Carbon\Carbon::parse($pasien->tanggal_kunjungan)->format('d/m/Y') }}"
                                    data-sesi="{{ $pasien->sesi_jam }}"
                                    data-jenis="Pesan CRM"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-400 hover:bg-emerald-600 hover:text-white transition whitespace-nowrap">
                                    Kirim WA
                                </button>

                                <button type="button"
                                    onclick="openModalEditPasien(this)"
                                    data-id="{{ $pasien->id }}"
                                    data-nama="{{ $pasien->nama_pasien }}"
                                    data-wa="{{ $pasien->no_wa }}"
                                    data-layanan="{{ $pasien->kategori_layanan }}"
                                    data-tanggal="{{ \Carbon\Carbon::parse($pasien->tanggal_kunjungan)->format('Y-m-d') }}"
                                    data-sesi="{{ $pasien->sesi_jam }}"
                                    data-keluhan="{{ $pasien->keluhan }}"
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-400 hover:bg-amber-500 hover:text-white transition whitespace-nowrap">
                                    Edit
                                </button>

                                <form action="{{ route('admin.pasien.delete', $pasien->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data pasien {{ $pasien->nama_pasien }}? Data ini juga akan terhapus dari Jadwal Kontrol (H-1) dan Follow-up (H+1).')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-400 hover:bg-rose-600 hover:text-white transition whitespace-nowrap">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">Belum ada data pasien tersimpan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-2">
            {{ $dataPasien->links() }}
        </div>
    </div>
</div>

<!-- Modal Edit Pasien -->
<div id="modalEditPasien" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full shadow-xl overflow-hidden">
        <div class="bg-[#C58B0F] px-6 py-4 flex justify-between items-center">
            <h3 class="font-bold text-base text-white">Edit Jadwal & Data Pasien</h3>
            <button type="button" onclick="closeModalEditPasien()" class="text-white/80 hover:text-white text-2xl leading-none">&times;</button>
        </div>

        <form id="formEditPasien" method="POST" class="p-6 space-y-3.5 text-sm">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama Pasien</label>
                <input type="text" name="nama_pasien" id="edit_nama_pasien" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2 focus:outline-none focus:border-[#C58B0F]">
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">No. WhatsApp</label>
                <input type="text" name="no_wa" id="edit_no_wa" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2 focus:outline-none focus:border-[#C58B0F]">
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Jenis Layanan</label>
                <select name="kategori_layanan" id="edit_kategori_layanan" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2 focus:outline-none focus:border-[#C58B0F]">
                    <option value="Pemeriksaan Kehamilan (ANC)">Pemeriksaan Kehamilan (ANC)</option>
                    <option value="USG 2 Dimensi">USG 2 Dimensi</option>
                    <option value="USG 4 Dimensi HD Live">USG 4 Dimensi HD Live</option>
                    <option value="Program Hamil">Program Hamil</option>
                    <option value="Melahirkan (Persalinan)">Melahirkan (Persalinan)</option>
                    <option value="Pelayanan Vaksin Influenza Ibu Hamil">Pelayanan Vaksin Influenza Ibu Hamil</option>
                    <option value="KB / Kontrasepsi">KB / Kontrasepsi</option>
                    <option value="Kesehatan Anak">Kesehatan Anak</option>
                    <option value="Imunisasi Dasar & Lanjutan">Imunisasi Dasar & Lanjutan</option>
                    <option value="Perinatologi (Bayi Baru Lahir)">Perinatologi (Bayi Baru Lahir)</option>
                    <option value="Konsultasi Gizi Anak">Konsultasi Gizi Anak</option>
                    <option value="Poli Umum">Poli Umum</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tanggal Kunjungan</label>
                    <input type="date" name="tanggal_kunjungan" id="edit_tanggal_kunjungan" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2 focus:outline-none focus:border-[#C58B0F]">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Sesi Jam</label>
                    <select name="sesi_jam" id="edit_sesi_jam" required class="w-full border border-slate-300 rounded-xl px-3.5 py-2 focus:outline-none focus:border-[#C58B0F]">
                        <option value="Pagi (08:00 - 11:00 WIB)">Pagi (08:00 - 11:00 WIB)</option>
                        <option value="Siang (14:00 - 16:00 WIB)">Siang (14:00 - 16:00 WIB)</option>
                        <option value="Malam (19:00 - 21:00 WIB)">Malam (19:00 - 21:00 WIB)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Keluhan / Catatan (Opsional)</label>
                <textarea name="keluhan" id="edit_keluhan" rows="2" class="w-full border border-slate-300 rounded-xl px-3.5 py-2 focus:outline-none focus:border-[#C58B0F]"></textarea>
            </div>

            <div class="flex justify-end items-center gap-3 pt-2">
                <button type="button" onclick="closeModalEditPasien()" class="px-4 py-2 text-sm font-medium text-slate-600 hover:text-slate-800">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#C58B0F] hover:bg-[#a8750c] text-white font-semibold shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModalEditPasien(btn) {
        const id = btn.getAttribute('data-id');
        document.getElementById('formEditPasien').action = `/admin/pasien/${id}`;
        document.getElementById('edit_nama_pasien').value = btn.getAttribute('data-nama');
        document.getElementById('edit_no_wa').value = btn.getAttribute('data-wa');
        document.getElementById('edit_tanggal_kunjungan').value = btn.getAttribute('data-tanggal');
        document.getElementById('edit_keluhan').value = btn.getAttribute('data-keluhan') || '';

        // Set pilihan dropdown layanan (jika ada layanan lama yang belum di list, tetap terpilih)
        const selectLayanan = document.getElementById('edit_kategori_layanan');
        const layananVal = btn.getAttribute('data-layanan');
        let foundLayanan = Array.from(selectLayanan.options).some(opt => opt.value === layananVal);
        if (!foundLayanan && layananVal) {
            selectLayanan.add(new Option(layananVal, layananVal));
        }
        selectLayanan.value = layananVal;

        // Set pilihan dropdown sesi jam
        const selectSesi = document.getElementById('edit_sesi_jam');
        const sesiVal = btn.getAttribute('data-sesi');
        let foundSesi = Array.from(selectSesi.options).some(opt => opt.value === sesiVal);
        if (!foundSesi && sesiVal) {
            selectSesi.add(new Option(sesiVal, sesiVal));
        }
        selectSesi.value = sesiVal;

        const modal = document.getElementById('modalEditPasien');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModalEditPasien() {
        const modal = document.getElementById('modalEditPasien');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection