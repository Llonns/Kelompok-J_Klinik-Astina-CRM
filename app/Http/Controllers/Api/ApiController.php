<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CrmTemplate;
use App\Models\Doctor;
use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function getDokter()
    {
        $dokter = Doctor::where('status_aktif', 'Aktif')->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar dokter aktif Klinik Utama Astina',
            'data' => $dokter
        ], 200);
    }

    public function getLayanan()
    {
        $layanan = Service::where('status_layanan', 'Tersedia')->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar layanan tersedia',
            'data' => $layanan
        ], 200);
    }

    public function getTemplates()
    {
        $templates = CrmTemplate::where('status_aktif', 'Aktif')->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar template WhatsApp CRM',
            'data' => $templates
        ], 200);
    }

    public function getReservasi()
    {
        $reservasi = Reservation::orderBy('created_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar seluruh reservasi pasien',
            'data' => $reservasi
        ], 200);
    }

    public function storeReservasi(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'no_wa' => 'required|string|max:20',
            'kategori_layanan' => 'required|string|max:255',
            'tanggal_kunjungan' => 'required|date',
            'sesi_jam' => 'required|string|max:255',
            'keluhan' => 'nullable|string',
        ]);

        $reservasi = Reservation::create([
            'nama_pasien' => $validated['nama_pasien'],
            'no_wa' => $validated['no_wa'],
            'kategori_layanan' => $validated['kategori_layanan'],
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            'sesi_jam' => $validated['sesi_jam'],
            'keluhan' => $validated['keluhan'] ?? '-',
            'status_verifikasi' => 'Belum Dikonfirmasi',
            'status_kunjungan' => 'Menunggu',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reservasi pasien berhasil dibuat',
            'data' => $reservasi
        ], 201);
    }

    public function updateReservasi(Request $request, $id)
    {
        $reservasi = Reservation::find($id);
        if (!$reservasi) {
            return response()->json(['success' => false, 'message' => 'Data reservasi tidak ditemukan'], 404);
        }

        $reservasi->update($request->only([
            'nama_pasien',
            'no_wa',
            'kategori_layanan',
            'tanggal_kunjungan',
            'sesi_jam',
            'keluhan',
            'status_verifikasi',
            'status_kunjungan',
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Data reservasi berhasil diperbarui',
            'data' => $reservasi
        ], 200);
    }

    public function destroyReservasi($id)
    {
        $reservasi = Reservation::find($id);
        if (!$reservasi) {
            return response()->json(['success' => false, 'message' => 'Data reservasi tidak ditemukan'], 404);
        }

        $reservasi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data reservasi berhasil dihapus'
        ], 200);
    }
}