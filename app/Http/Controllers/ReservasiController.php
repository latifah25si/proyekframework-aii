<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    /**
     * 1. Menampilkan daftar reservasi dengan fitur Search, Filter, dan Pagination
     */
    public function index(Request $request)
    {
        $query = Reservasi::query();

        // Fitur Pencarian berdasarkan Kode Booking, Nama Pemilik, atau Nama Hewan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_booking', 'like', "%{$search}%")
                    ->orWhere('nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('nama_hewan', 'like', "%{$search}%");
            });
        }

        // Fitur Filter berdasarkan Status Reservasi
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Fitur Filter berdasarkan Jenis Layanan (Kunjungan Klinik / House Call)
        if ($request->filled('layanan')) {
            $query->where('jenis_layanan', $request->layanan);
        }

        // Urutkan dari yang terbaru dan tampilkan 10 data per halaman (Pagination)
        $dataReservasi = $query->latest()->paginate(10)->withQueryString();

        return view('reservasi.index', compact('dataReservasi'));
    }

    /**
     * 2. Menampilkan form tambah reservasi baru
     */
    public function create()
    {
        return view('reservasi.create');
    }

    /**
     * 3. Menyimpan data reservasi baru ke database
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_pemilik'      => 'required|string|max:100',
            'no_hp'             => 'required|string|max:15',
            'nama_hewan'        => 'required|string|max:100',
            'jenis_hewan'       => 'required|string|max:50',
            'jenis_layanan'     => 'required|in:Kunjungan Klinik,House Call',
            'keluhan'           => 'required|string',
            'tanggal_booking'   => 'required|date',
            'jam_booking'       => 'required',
            // Alamat wajib diisi HANYA JIKA jenis_layanan yang dipilih adalah 'House Call'
            'alamat_house_call' => 'required_if:jenis_layanan,House Call|nullable|string',
            'status'            => 'required|in:Menunggu,Dikonfirmasi,Selesai,Dibatalkan',
        ], [
            'nama_pemilik.required'         => 'Nama pemilik hewan wajib diisi.',
            'no_hp.required'                => 'Nomor HP/WhatsApp wajib diisi.',
            'nama_hewan.required'           => 'Nama hewan wajib diisi.',
            'jenis_hewan.required'          => 'Jenis hewan wajib dipilih.',
            'jenis_layanan.required'        => 'Jenis layanan wajib dipilih.',
            'keluhan.required'              => 'Keluhan atau jenis perawatan wajib diisi.',
            'tanggal_booking.required'      => 'Tanggal reservasi wajib diisi.',
            'jam_booking.required'          => 'Jam reservasi wajib diisi.',
            'alamat_house_call.required_if' => 'Alamat lengkap wajib diisi jika memilih layanan House Call.',
        ]);

        // Membuat kode booking unik otomatis, contoh: RSV-20261206-A8F2
        $validatedData['kode_booking'] = 'RSV-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        Reservasi::create($validatedData);

        return redirect()->route('reservasi.index')
            ->with('success', 'Data reservasi berhasil ditambahkan!');
    }

    /**
     * 4. Menampilkan halaman form edit reservasi
     */
    public function edit(Reservasi $reservasi)
    {
        return view('reservasi.edit', compact('reservasi'));
    }

    /**
     * 5. Memperbarui data reservasi ke database
     */
    public function update(Request $request, Reservasi $reservasi)
    {
        $validatedData = $request->validate([
            'nama_pemilik'      => 'required|string|max:100',
            'no_hp'             => 'required|string|max:15',
            'nama_hewan'        => 'required|string|max:100',
            'jenis_hewan'       => 'required|string|max:50',
            'jenis_layanan'     => 'required|in:Kunjungan Klinik,House Call',
            'keluhan'           => 'required|string',
            'tanggal_booking'   => 'required|date',
            'jam_booking'       => 'required',
            'alamat_house_call' => 'required_if:jenis_layanan,House Call|nullable|string',
            'status'            => 'required|in:Menunggu,Dikonfirmasi,Selesai,Dibatalkan',
        ], [
            'alamat_house_call.required_if' => 'Alamat lengkap wajib diisi jika memilih layanan House Call.',
        ]);

        $reservasi->update($validatedData);

        return redirect()->route('reservasi.index')
            ->with('success', 'Data reservasi berhasil diperbarui!');
    }

    /**
     * 6. Menghapus data reservasi
     */
    public function destroy(Reservasi $reservasi)
    {
        $reservasi->delete();

        return redirect()->route('reservasi.index')
            ->with('success', 'Data reservasi berhasil dihapus!');
    }
}
