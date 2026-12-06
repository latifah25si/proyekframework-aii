@extends('layouts.admin.app')

@section('content')
<div class="py-4">
    <div class="d-flex justify-content-between w-100 flex-wrap">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4">Edit Reservasi ({{ $reservasi->kode_booking }})</h1>
            <p class="mb-0">Perbarui jadwal, layanan, atau status penanganan reservasi.</p>
        </div>
        <div>
            <a href="{{ route('reservasi.index') }}" class="btn btn-outline-secondary">
                &larr; Kembali
            </a>
        </div>
    </div>
</div>

<div class="card border-0 shadow mb-4">
    <div class="card-body">
        <form action="{{ route('reservasi.update', $reservasi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_pemilik" class="form-label">Nama Pemilik Hewan <span class="text-danger">*</span></label>
                    <input type="text" name="nama_pemilik" id="nama_pemilik"
                           class="form-control @error('nama_pemilik') is-invalid @enderror"
                           value="{{ old('nama_pemilik', $reservasi->nama_pemilik) }}">
                    @error('nama_pemilik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="no_hp" class="form-label">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" name="no_hp" id="no_hp"
                           class="form-control @error('no_hp') is-invalid @enderror"
                           value="{{ old('no_hp', $reservasi->no_hp) }}">
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_hewan" class="form-label">Nama Hewan Peliharaan <span class="text-danger">*</span></label>
                    <input type="text" name="nama_hewan" id="nama_hewan"
                           class="form-control @error('nama_hewan') is-invalid @enderror"
                           value="{{ old('nama_hewan', $reservasi->nama_hewan) }}">
                    @error('nama_hewan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="jenis_hewan" class="form-label">Jenis Hewan <span class="text-danger">*</span></label>
                    <select name="jenis_hewan" id="jenis_hewan" class="form-select @error('jenis_hewan') is-invalid @enderror">
                        @foreach (['Kucing', 'Anjing', 'Kelinci', 'Burung', 'Lainnya'] as $jenis)
                            <option value="{{ $jenis }}" {{ old('jenis_hewan', $reservasi->jenis_hewan) == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_hewan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="jenis_layanan" class="form-label">Jenis Layanan <span class="text-danger">*</span></label>
                    <select name="jenis_layanan" id="jenis_layanan" class="form-select @error('jenis_layanan') is-invalid @enderror">
                        <option value="Kunjungan Klinik" {{ old('jenis_layanan', $reservasi->jenis_layanan) == 'Kunjungan Klinik' ? 'selected' : '' }}>
                            Kunjungan Klinik
                        </option>
                        <option value="House Call" {{ old('jenis_layanan', $reservasi->jenis_layanan) == 'House Call' ? 'selected' : '' }}>
                            House Call (Dokter ke Rumah)
                        </option>
                    </select>
                    @error('jenis_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="tanggal_booking" class="form-label">Tanggal Reservasi <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_booking" id="tanggal_booking"
                           class="form-control @error('tanggal_booking') is-invalid @enderror"
                           value="{{ old('tanggal_booking', $reservasi->tanggal_booking->format('Y-m-d')) }}">
                    @error('tanggal_booking')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="jam_booking" class="form-label">Jam Reservasi <span class="text-danger">*</span></label>
                    <input type="time" name="jam_booking" id="jam_booking"
                           class="form-control @error('jam_booking') is-invalid @enderror"
                           value="{{ old('jam_booking', date('H:i', strtotime($reservasi->jam_booking))) }}">
                    @error('jam_booking')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="keluhan" class="form-label">Keluhan / Layanan yang Dibutuhkan <span class="text-danger">*</span></label>
                <textarea name="keluhan" id="keluhan" rows="2"
                          class="form-control @error('keluhan') is-invalid @enderror">{{ old('keluhan', $reservasi->keluhan) }}</textarea>
                @error('keluhan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alamat_house_call" class="form-label">
                    Alamat Kunjungan <span class="text-muted">(Wajib diisi jika memilih layanan House Call)</span>
                </label>
                <textarea name="alamat_house_call" id="alamat_house_call" rows="2"
                          class="form-control @error('alamat_house_call') is-invalid @enderror">{{ old('alamat_house_call', $reservasi->alamat_house_call) }}</textarea>
                @error('alamat_house_call')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="status" class="form-label">Status Reservasi <span class="text-danger">*</span></label>
                <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                    @foreach (['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $st)
                        <option value="{{ $st }}" {{ old('status', $reservasi->status) == $st ? 'selected' : '' }}>
                            {{ $st }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-warning">Perbarui Reservasi</button>
        </form>
    </div>
</div>
@endsection