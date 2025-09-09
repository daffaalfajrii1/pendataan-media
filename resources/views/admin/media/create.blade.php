<!-- resources/views/admin/media/create.blade.php -->

@extends('layouts.admin') <!-- sesuaikan dengan layout yang kamu pakai -->

@section('content')
<div class="container">
    <h1>Tambah Media</h1>
    <form action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label>Nama Media</label>
            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                   value="{{ old('nama') }}" required>
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Terverifikasi Dewan Redaksi</label>
            <select name="terverifikasi_dewan_redaksi" class="form-control @error('terverifikasi_dewan_redaksi') is-invalid @enderror">
                <option value="">-- Pilih --</option>
                <option value="Ya" {{ old('terverifikasi_dewan_redaksi') == 'Ya' ? 'selected' : '' }}>Ya</option>
                <option value="Tidak" {{ old('terverifikasi_dewan_redaksi') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
            </select>
            @error('terverifikasi_dewan_redaksi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Nama Pimpinan Media</label>
            <input type="text" name="nama_pimpinan_media" class="form-control @error('nama_pimpinan_media') is-invalid @enderror"
                   value="{{ old('nama_pimpinan_media') }}">
            @error('nama_pimpinan_media') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Pimpinan Media Tersertifikasi</label>
            <select name="pimpinan_media_tersertifikasi" class="form-control @error('pimpinan_media_tersertifikasi') is-invalid @enderror">
                <option value="">-- Pilih --</option>
                <option value="Ya" {{ old('pimpinan_media_tersertifikasi') == 'Ya' ? 'selected' : '' }}>Ya</option>
                <option value="Tidak" {{ old('pimpinan_media_tersertifikasi') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
            </select>
            @error('pimpinan_media_tersertifikasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Nama Wartawan</label>
            <input type="text" name="nama_wartawan" class="form-control @error('nama_wartawan') is-invalid @enderror"
                   value="{{ old('nama_wartawan') }}">
            @error('nama_wartawan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Sertifikat PDF</label>
            <input type="file" name="sertifikat_pdf" class="form-control @error('sertifikat_pdf') is-invalid @enderror" accept="application/pdf">
            @error('sertifikat_pdf') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Alamat Media</label>
            <textarea name="alamat_media" class="form-control @error('alamat_media') is-invalid @enderror">{{ old('alamat_media') }}</textarea>
            @error('alamat_media') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Link Media</label>
            <input type="url" name="link_media" class="form-control @error('link_media') is-invalid @enderror"
                   value="{{ old('link_media') }}">
            @error('link_media') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label>Logo Media</label>
            <input type="file" name="logo_media" class="form-control @error('logo_media') is-invalid @enderror" accept="image/*">
            @error('logo_media') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Perusahaan</h6>
        </div>
        <div class="card-body">
            {{-- Naungan PT --}}
            <div class="form-group">
            <label for="naungan_pt">Naungan PT</label>
            <input type="text" id="naungan_pt" name="naungan_pt"
                    class="form-control @error('naungan_pt') is-invalid @enderror"
                    value="{{ old('naungan_pt', $media->naungan_pt ?? '') }}">
            @error('naungan_pt') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Direktur --}}
            <div class="form-group">
            <label for="direktur">Direktur</label>
            <input type="text" id="direktur" name="direktur"
                    class="form-control @error('direktur') is-invalid @enderror"
                    value="{{ old('direktur', $media->direktur ?? '') }}">
            @error('direktur') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            {{-- Jangka Waktu MOU --}}
            <div class="form-row">
            <div class="form-group col-md-6">
                <label for="mou_start">MOU Mulai</label>
                <input type="date" id="mou_start" name="mou_start"
                    class="form-control @error('mou_start') is-invalid @enderror"
                    value="{{ old('mou_start', optional($media->mou_start ?? null)->format('Y-m-d')) }}">
                @error('mou_start') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="form-group col-md-6">
                <label for="mou_end">MOU Berakhir</label>
                <input type="date" id="mou_end" name="mou_end"
                    class="form-control @error('mou_end') is-invalid @enderror"
                    value="{{ old('mou_end', optional($media->mou_end ?? null)->format('Y-m-d')) }}">
                @error('mou_end') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            </div>
        </div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
