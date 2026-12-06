@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <div class="d-flex justify-content-between w-100 flex-wrap">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">Manajemen Reservasi & House Call</h1>
            <p class="mb-0">Kelola jadwal kunjungan klinik dan layanan dokter ke rumah (House Call).</p>
        </div>
        <div>
            <a href="{{ route('reservasi.create') }}" class="btn btn-primary">
                + Tambah Reservasi
            </a>
        </div>
    </div>
</div>

{{-- Notifikasi Sukses --}}
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

{{-- Card Pencarian dan Filter --}}
<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <form action="{{ route('reservasi.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari kode booking, pemilik, atau hewan..."
                    value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="layanan" class="form-select">
                    <option value="">-- Semua Jenis Layanan --</option>
                    <option value="Kunjungan Klinik" {{ request('layanan') == 'Kunjungan Klinik' ? 'selected' : '' }}>
                        Kunjungan Klinik
                    </option>
                    <option value="House Call" {{ request('layanan') == 'House Call' ? 'selected' : '' }}>
                        House Call (Ke Rumah)
                    </option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Dikonfirmasi" {{ request('status') == 'Dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Dibatalkan" {{ request('status') == 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100">Filter</button>
                <a href="{{ route('reservasi.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Card Tabel Data Reservasi --}}
<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-centered table-nowrap mb-0 rounded">
                <thead class="thead-light">
                    <tr>
                        <th class="border-0 rounded-start">Kode Booking</th>
                        <th class="border-0">Pemilik & Kontak</th>
                        <th class="border-0">Pasien Hewan</th>
                        <th class="border-0">Jenis Layanan</th>
                        <th class="border-0">Jadwal</th>
                        <th class="border-0">Status</th>
                        <th class="border-0 rounded-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dataReservasi as $item)
                    <tr>
                        <td class="fw-bold text-primary">{{ $item->kode_booking }}</td>
                        <td>
                            <div class="fw-bold">{{ $item->nama_pemilik }}</div>
                            <small class="text-muted">{{ $item->no_hp }}</small>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $item->nama_hewan }}</div>
                            <small class="text-muted">{{ $item->jenis_hewan }} - {{ Str::limit($item->keluhan, 25) }}</small>
                        </td>
                        <td>
                            @if ($item->jenis_layanan == 'House Call')
                            <span class="badge bg-info text-dark">House Call</span>
                            <div class="small text-muted mt-1" style="max-width: 180px; white-space: normal;">
                                {{ Str::limit($item->alamat_house_call, 40) }}
                            </div>
                            @else
                            <span class="badge bg-secondary">Kunjungan Klinik</span>
                            @endif
                        </td>
                        <td>
                            <div>{{ $item->tanggal_booking->format('d M Y') }}</div>
                            <small class="text-muted">Pukul {{ date('H:i', strtotime($item->jam_booking)) }} WIB</small>
                        </td>
                        <td>
                            @php
                            $badgeClass = match($item->status) {
                            'Menunggu' => 'bg-warning text-dark',
                            'Dikonfirmasi' => 'bg-primary',
                            'Selesai' => 'bg-success',
                            'Dibatalkan' => 'bg-danger',
                            default => 'bg-secondary',
                            };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $item->status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('reservasi.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('reservasi.destroy', $item->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus data reservasi {{ $item->kode_booking }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Belum ada data reservasi ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tombol Navigasi Halaman (Pagination) --}}
        <div class="mt-3">
            {{ $dataReservasi->links() }}
        </div>
    </div>
</div>
@endsection