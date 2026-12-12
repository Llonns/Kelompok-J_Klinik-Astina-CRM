<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') - Klinik Utama Astina</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#EEF4E8] min-h-screen flex font-sans text-slate-800">

    <div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden"></div>

    <aside id="adminSidebar" class="w-64 bg-[#162632] text-white flex flex-col justify-between min-h-screen fixed left-0 top-0 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div>
            <div class="p-6 flex items-center justify-between border-b border-slate-700/60">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center shadow p-1 overflow-hidden shrink-0">
                        <img src="{{ asset('images/logo-astina.png') }}" alt="Logo Klinik Astina" class="w-full h-full object-contain" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <span style="display:none;" class="font-bold text-[#162632] text-sm">KA</span>
                    </div>
                    <span class="font-bold text-lg tracking-wide">Klinik Astina</span>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white text-2xl leading-none">&times;</button>
            </div>

            <nav class="p-4 space-y-2 mt-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#7A6228] text-[#FACC15] border border-[#C58B0F]' : 'text-slate-200 hover:text-[#FACC15]' }}">
                    <span>🏠</span> Dashboard
                </a>
                <a href="{{ route('admin.followup') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.followup') ? 'bg-[#7A6228] text-[#FACC15] border border-[#C58B0F]' : 'text-slate-200 hover:text-[#FACC15]' }}">
                    <span>📋</span> Follow-up (H+1)
                </a>
                <a href="{{ route('admin.kontrol') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.kontrol') ? 'bg-[#7A6228] text-[#FACC15] border border-[#C58B0F]' : 'text-slate-200 hover:text-[#FACC15]' }}">
                    <span>📅</span> Jadwal Kontrol (H-1)
                </a>
                <a href="{{ route('admin.verifikasi') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.verifikasi') ? 'bg-[#7A6228] text-[#FACC15] border border-[#C58B0F]' : 'text-slate-200 hover:text-[#FACC15]' }}">
                    <span>👤</span> Verifikasi Pasien
                </a>
                <a href="{{ route('admin.pasien') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.pasien') ? 'bg-[#7A6228] text-[#FACC15] border border-[#C58B0F]' : 'text-slate-200 hover:text-[#FACC15]' }}">
                    <span>🗄️</span> Data Pasien
                </a>
                <a href="{{ route('admin.dokter.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dokter.*') ? 'bg-[#7A6228] text-[#FACC15] border border-[#C58B0F]' : 'text-slate-200 hover:text-[#FACC15]' }}">
                    <span>🩺</span> Data Dokter
                </a>
                <a href="{{ route('admin.layanan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.layanan.*') ? 'bg-[#7A6228] text-[#FACC15] border border-[#C58B0F]' : 'text-slate-200 hover:text-[#FACC15]' }}">
                    <span>💉</span> Data Layanan
                </a>
                <a href="{{ route('admin.template.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.template.*') ? 'bg-[#7A6228] text-[#FACC15] border border-[#C58B0F]' : 'text-slate-200 hover:text-[#FACC15]' }}">
                    <span>💬</span> Template Whatsapp
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-700/60">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2.5 text-xs text-slate-300 hover:text-[#FACC15] rounded-lg transition">
                    🚪 Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 w-full lg:ml-64 flex flex-col min-h-screen">
        <header class="bg-white px-4 sm:px-8 py-4 sm:py-5 flex items-center justify-between gap-3 border-b border-slate-200/70 sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-lg sm:text-2xl font-bold text-slate-900 truncate">@yield('header_title')</h1>
            </div>

            <div class="flex items-center gap-2 sm:gap-4 shrink-0">
                <!-- Ikon Lonceng Notifikasi Pendaftaran Baru (Dinamis) -->
                @php
                    $notifPasienBaru = \App\Models\Reservation::where('status_verifikasi', 'Belum Dikonfirmasi')
                        ->orderBy('created_at', 'desc')
                        ->get();
                    $jumlahNotif = $notifPasienBaru->count();
                @endphp

                <div class="relative">
                    <button type="button" onclick="toggleDropdownNotif()" class="relative p-2 text-slate-600 hover:text-slate-900 focus:outline-none">
                        <span class="text-xl">🔔</span>
                        @if($jumlahNotif > 0)
                            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 bg-red-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center shadow">
                                {{ $jumlahNotif }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Daftar Notifikasi -->
                    <div id="dropdownNotif" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-2xl border border-slate-200 z-50 overflow-hidden">
                        <div class="bg-[#162632] text-white px-4 py-3 flex items-center justify-between">
                            <span class="font-bold text-xs uppercase tracking-wide">Pendaftaran Masuk</span>
                            <span class="text-[11px] bg-amber-500/20 text-amber-300 px-2 py-0.5 rounded-full font-semibold">
                                {{ $jumlahNotif }} Menunggu
                            </span>
                        </div>

                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            @forelse($notifPasienBaru as $item)
                                <a href="{{ route('admin.verifikasi') }}" class="block px-4 py-3 hover:bg-amber-50/60 transition">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-bold text-xs text-slate-900">{{ $item->nama_pasien }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $item->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 mt-0.5 truncate">{{ $item->kategori_layanan }}</p>
                                    <p class="text-[11px] text-emerald-700 font-medium mt-0.5">
                                        Jadwal: {{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d/m/Y') }}
                                    </p>
                                </a>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">
                                    Belum ada pendaftaran pasien baru yang menunggu verifikasi.
                                </div>
                            @endforelse
                        </div>

                        <a href="{{ route('admin.verifikasi') }}" class="block text-center py-2.5 bg-slate-50 hover:bg-slate-100 text-xs font-bold text-[#162632] border-t border-slate-200">
                            Lihat Semua di Verifikasi Pasien &rarr;
                        </a>
                    </div>
                </div>

                <button type="button" onclick="openModalTambahPasien()" class="px-3 sm:px-4 py-2 border border-[#C58B0F] text-slate-900 font-semibold text-xs sm:text-sm rounded-lg hover:bg-[#C58B0F] hover:text-white transition flex items-center gap-1.5">
                    <span>+</span> <span class="hidden sm:inline">Tambah Pasien</span><span class="sm:hidden">Pasien</span>
                </button>
            </div>
        </header>

        <main class="p-4 sm:p-8 flex-1">
            @yield('content')
        </main>
    </div>

    <!-- MODAL 1: KIRIM WHATSAPP CRM -->
    <div id="modalWaCrm" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4 overflow-y-auto">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden my-auto">
            <div class="bg-[#162632] px-5 sm:px-6 py-4 flex items-center justify-between text-white">
                <div class="flex items-center gap-2.5">
                    <span class="text-emerald-400 text-lg">💬</span>
                    <div>
                        <h3 class="font-bold text-sm sm:text-base">Kirim Pesan WhatsApp CRM</h3>
                        <p class="text-[11px] sm:text-xs text-slate-300">Otomatis terhubung ke template database & WhatsApp Web</p>
                    </div>
                </div>
                <button type="button" onclick="closeModalWa()" class="text-slate-400 hover:text-white text-2xl leading-none">&times;</button>
            </div>

            <form id="formKirimWa" class="p-5 sm:p-6 space-y-4">
                <input type="hidden" id="wa_reservation_id">
                <input type="hidden" id="wa_jenis_pesan">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50 p-3.5 rounded-xl border border-slate-200/80">
                    <div>
                        <span class="block text-[11px] font-bold text-slate-400 uppercase">Nama Pasien</span>
                        <span id="wa_nama_pasien" class="text-sm font-bold text-slate-800">-</span>
                    </div>
                    <div>
                        <span class="block text-[11px] font-bold text-slate-400 uppercase">Nomor WhatsApp</span>
                        <input type="text" id="wa_nomor_hp" required class="w-full bg-transparent text-sm font-semibold text-emerald-700 focus:outline-none">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-bold text-slate-700 uppercase">Pilih Template Pesan</label>
                        <span id="wa_badge_jenis" class="text-[11px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-semibold">Konfirmasi</span>
                    </div>
                    <select id="wa_pilih_template" onchange="terapkanTemplateWa()" class="w-full px-3.5 py-2 border border-amber-400 bg-amber-50/40 rounded-xl text-sm font-medium text-slate-800 focus:outline-none">
                        @php
                            $daftarTemplateCrm = \App\Models\CrmTemplate::where('status_aktif', 'Aktif')->get();
                        @endphp
                        @forelse($daftarTemplateCrm as $tpl)
                            <option value="{{ $tpl->id }}" data-kategori="{{ $tpl->kategori }}" data-isi="{{ base64_encode($tpl->isi_pesan) }}">
                                [{{ $tpl->kategori }}] {{ $tpl->judul_template }}
                            </option>
                        @empty
                            <option value="" data-kategori="Umum" data-isi="{{ base64_encode('Halo Ibu/Bapak *{nama_pasien}*, informasi dari *Klinik Utama Astina Purwokerto* terkait jadwal {kategori_layanan} bersama {dokter} pada {tanggal_kunjungan} ({sesi_jam}).') }}">
                                [Default] Pesan Standar Klinik Astina
                            </option>
                        @endforelse
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Isi Pesan WhatsApp (Dapat Diedit)</label>
                    <textarea id="wa_isi_pesan" rows="6" required class="w-full p-3.5 border border-slate-300 rounded-xl text-sm leading-relaxed focus:outline-none focus:border-[#C58B0F]"></textarea>
                </div>

                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 sm:gap-3 pt-2">
                    <button type="button" onclick="closeModalWa()" class="w-full sm:w-auto px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-lg">Batal</button>
                    <button type="submit" id="btnSubmitWa" class="w-full sm:w-auto px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-lg shadow transition flex items-center justify-center gap-2">
                        <span>🚀 Kirim Pesan Sekarang</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: TAMBAH PASIEN MANUAL OLEH ADMIN -->
    <div id="modalTambahPasien" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4 overflow-y-auto">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden my-auto">
            <div class="bg-[#C58B0F] px-6 py-4 flex items-center justify-between text-white">
                <h3 class="font-bold text-base">Tambah Data Pasien Baru</h3>
                <button type="button" onclick="closeModalTambahPasien()" class="text-white/80 hover:text-white text-2xl leading-none">&times;</button>
            </div>

            <form action="{{ route('admin.pasien.store') }}" method="POST" class="p-5 sm:p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Lengkap Pasien *</label>
                    <input type="text" name="nama_pasien" required placeholder="Nama Ibu / Anak" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor WhatsApp *</label>
                        <input type="text" name="no_wa" required placeholder="08xxxxxxxxxx" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Tanggal Kunjungan *</label>
                        <input type="date" name="tanggal_kunjungan" required value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kategori Layanan *</label>
                    <select name="kategori_layanan" required class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm bg-white">
                        <option value="" disabled selected>-- Pilih Kategori Layanan --</option>
                        @foreach(\App\Models\Service::where('status_layanan', 'Tersedia')->get() as $srv)
                            <option value="{{ $srv->nama_layanan }}">{{ $srv->nama_layanan }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Sesi Jam *</label>
                    <select name="sesi_jam" required class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm bg-white">
                        <option value="Pagi (09:00 - 12:00 WIB) - Sp.OG">Pagi (09:00 - 12:00 WIB) - Sp.OG</option>
                        <option value="Siang (14:00 - 16:00 WIB) - Sp.OG">Siang (14:00 - 16:00 WIB) - Sp.OG</option>
                        <option value="Malam (19:00 - 21:00 WIB) - Sp.OG">Malam (19:00 - 21:00 WIB) - Sp.OG</option>
                        <option value="Pagi Appointment H-1 (07:00 - 08:00 WIB) - Sp.A">Pagi Appointment H-1 (07:00 - 08:00 WIB) - Sp.A</option>
                        <option value="Sore (15:00 - 18:00 WIB) - Sp.A">Sore (15:00 - 18:00 WIB) - Sp.A</option>
                        <option value="Sore/Malam (16:00 - 20:00 WIB) - Poli Umum">Sore/Malam (16:00 - 20:00 WIB) - Poli Umum</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Catatan / Keluhan</label>
                    <textarea name="keluhan" rows="2" class="w-full px-3.5 py-2 border border-slate-300 rounded-lg text-sm"></textarea>
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModalTambahPasien()" class="w-full sm:w-auto px-4 py-2 text-sm text-slate-600">Batal</button>
                    <button type="submit" class="w-full sm:w-auto px-6 py-2 bg-[#C58B0F] text-white font-bold text-sm rounded-lg">Simpan Pasien</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TOAST NOTIFIKASI -->
    <div id="toastNotif" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 bg-[#162632] text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-2.5 text-sm font-medium transition-all duration-300 {{ session('toast_success') ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6 pointer-events-none' }} z-50">
        <span class="text-emerald-400 font-bold">✓</span>
        <span id="toastText">{{ session('toast_success') ?? 'Pesan Terkirim' }}</span>
    </div>

    <script>
        let activeWaPasien = {};

        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar) sidebar.classList.toggle('-translate-x-full');
            if (backdrop) backdrop.classList.toggle('hidden');
        }

        function toggleDropdownNotif() {
            const dropdown = document.getElementById('dropdownNotif');
            if (dropdown) {
                dropdown.classList.toggle('hidden');
            }
        }

        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('dropdownNotif');
            if (dropdown && !dropdown.contains(e.target) && !e.target.closest('button[onclick="toggleDropdownNotif()"]')) {
                dropdown.classList.add('hidden');
            }
        });

        function openModalTambahPasien() {
            const modal = document.getElementById('modalTambahPasien');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeModalTambahPasien() {
            const modal = document.getElementById('modalTambahPasien');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function showToast(message) {
            const toast = document.getElementById('toastNotif');
            const text = document.getElementById('toastText');
            if (toast && text) {
                text.innerText = message;
                toast.classList.remove('opacity-0', 'translate-y-6', 'pointer-events-none');
                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-6', 'pointer-events-none');
                }, 3500);
            }
        }

        setTimeout(() => {
            const toast = document.getElementById('toastNotif');
            if (toast) toast.classList.add('opacity-0', 'translate-y-6', 'pointer-events-none');
        }, 3500);

        function openModalWa(btn) {
            activeWaPasien = {
                id: btn.dataset.id,
                nama: btn.dataset.nama || '',
                no_wa: btn.dataset.wa || '',
                layanan: btn.dataset.layanan || '',
                dokter: btn.dataset.dokter || '',
                tanggal: btn.dataset.tanggal || '',
                sesi: btn.dataset.sesi || '',
                jenis: btn.dataset.jenis || 'Umum'
            };

            document.getElementById('wa_reservation_id').value = activeWaPasien.id;
            document.getElementById('wa_nama_pasien').innerText = activeWaPasien.nama;
            document.getElementById('wa_nomor_hp').value = activeWaPasien.no_wa;
            document.getElementById('wa_jenis_pesan').value = activeWaPasien.jenis;
            document.getElementById('wa_badge_jenis').innerText = activeWaPasien.jenis;

            const selectTpl = document.getElementById('wa_pilih_template');
            let targetKategori = 'Umum';
            if (activeWaPasien.jenis.includes('Konfirmasi')) targetKategori = 'Konfirmasi';
            else if (activeWaPasien.jenis.includes('H-1')) targetKategori = 'Pengingat H-1';
            else if (activeWaPasien.jenis.includes('H+1')) targetKategori = 'Follow-Up H+1';

            for (let i = 0; i < selectTpl.options.length; i++) {
                if (selectTpl.options[i].getAttribute('data-kategori') === targetKategori) {
                    selectTpl.selectedIndex = i;
                    break;
                }
            }

            terapkanTemplateWa();

            const modal = document.getElementById('modalWaCrm');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function terapkanTemplateWa() {
            const selectTpl = document.getElementById('wa_pilih_template');
            const selectedOption = selectTpl.options[selectTpl.selectedIndex];
            const encoded = selectedOption ? selectedOption.getAttribute('data-isi') : '';
            let template = '';
            if (encoded) {
                try {
                    template = decodeURIComponent(escape(atob(encoded)));
                } catch (e) {
                    template = atob(encoded);
                }
            }

            template = template
                .replace(/\{nama_pasien\}/g, activeWaPasien.nama)
                .replace(/\{kategori_layanan\}/g, activeWaPasien.layanan)
                .replace(/\{dokter\}/g, activeWaPasien.dokter)
                .replace(/\{tanggal_kunjungan\}/g, activeWaPasien.tanggal)
                .replace(/\{sesi_jam\}/g, activeWaPasien.sesi);

            document.getElementById('wa_isi_pesan').value = template;
        }

        function closeModalWa() {
            const modal = document.getElementById('modalWaCrm');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        const formWa = document.getElementById('formKirimWa');
        if (formWa) {
            formWa.addEventListener('submit', async function(e) {
                e.preventDefault();
                const btn = document.getElementById('btnSubmitWa');
                const originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span>⏳ Mengirim...</span>';

                const payload = {
                    reservation_id: document.getElementById('wa_reservation_id').value,
                    no_wa: document.getElementById('wa_nomor_hp').value,
                    jenis_pesan: document.getElementById('wa_jenis_pesan').value,
                    pesan: document.getElementById('wa_isi_pesan').value,
                };

                try {
                    const res = await fetch("{{ route('admin.crm.send') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    const result = await res.json();
                    if (result.success) {
                        const badgeEl = document.getElementById('status-badge-' + payload.reservation_id);
                        if (badgeEl) {
                            badgeEl.innerText = result.status_baru;
                            badgeEl.className = 'px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-300';
                        }

                        closeModalWa();
                        showToast(result.message);

                        if (result.wa_url) {
                            window.open(result.wa_url, '_blank');
                        }
                    } else {
                        alert(result.message || 'Terjadi kesalahan saat mengirim pesan.');
                    }
                } catch (err) {
                    alert('Koneksi gagal. Periksa server lokal Anda.');
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }
            });
        }
    </script>
</body>
</html>