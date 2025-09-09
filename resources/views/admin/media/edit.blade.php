@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">Edit Media</h1>

  <div class="row">
    <div class="col-lg-10">
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Form Edit Media</h6>
          <a href="{{ route('media.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
        </div>

        <div class="card-body">
          <form action="{{ route('media.update', $media) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
              <label for="nama">Nama Media</label>
              <input type="text" id="nama" name="nama"
                class="form-control @error('nama') is-invalid @enderror"
                value="{{ old('nama', $media->nama) }}" required>
              @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mb-3">
              <label for="terverifikasi_dewan_redaksi">Terverifikasi Dewan Redaksi</label>
              @php $opt = old('terverifikasi_dewan_redaksi', $media->terverifikasi_dewan_redaksi) @endphp
              <select id="terverifikasi_dewan_redaksi" name="terverifikasi_dewan_redaksi"
                class="form-control @error('terverifikasi_dewan_redaksi') is-invalid @enderror">
                <option value="">-- Pilih --</option>
                <option value="Ya" {{ $opt === 'Ya' ? 'selected' : '' }}>Ya</option>
                <option value="Tidak" {{ $opt === 'Tidak' ? 'selected' : '' }}>Tidak</option>
              </select>
              @error('terverifikasi_dewan_redaksi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mb-3">
              <label for="nama_pimpinan_media">Nama Pimpinan Media</label>
              <input type="text" id="nama_pimpinan_media" name="nama_pimpinan_media"
                class="form-control @error('nama_pimpinan_media') is-invalid @enderror"
                value="{{ old('nama_pimpinan_media', $media->nama_pimpinan_media) }}">
              @error('nama_pimpinan_media') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mb-3">
              <label for="pimpinan_media_tersertifikasi">Pimpinan Media Tersertifikasi</label>
              @php $opt2 = old('pimpinan_media_tersertifikasi', $media->pimpinan_media_tersertifikasi) @endphp
              <select id="pimpinan_media_tersertifikasi" name="pimpinan_media_tersertifikasi"
                class="form-control @error('pimpinan_media_tersertifikasi') is-invalid @enderror">
                <option value="">-- Pilih --</option>
                <option value="Ya" {{ $opt2 === 'Ya' ? 'selected' : '' }}>Ya</option>
                <option value="Tidak" {{ $opt2 === 'Tidak' ? 'selected' : '' }}>Tidak</option>
              </select>
              @error('pimpinan_media_tersertifikasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mb-3">
              <label for="alamat_media">Alamat Media</label>
              <textarea id="alamat_media" name="alamat_media" rows="3"
                class="form-control @error('alamat_media') is-invalid @enderror">{{ old('alamat_media', $media->alamat_media) }}</textarea>
              @error('alamat_media') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mb-3">
              <label for="link_media">Link Media</label>
              <input type="url" id="link_media" name="link_media"
                class="form-control @error('link_media') is-invalid @enderror"
                value="{{ old('link_media', $media->link_media) }}" placeholder="https://...">
              @error('link_media') <div class="invalid-feedback">{{ $message }}</div> @enderror
              @if ($media->link_media)
                <small class="form-text text-muted">Saat ini:
                  <a href="{{ $media->link_media }}" target="_blank">{{ $media->link_media }}</a>
                </small>
              @endif
            </div>

            <div class="form-group mb-3">
              <label for="sertifikat_pdf">Sertifikat (PDF)</label>
              <input type="file" id="sertifikat_pdf" name="sertifikat_pdf"
                class="form-control-file @error('sertifikat_pdf') is-invalid @enderror" accept="application/pdf">
              @error('sertifikat_pdf') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
              @if ($media->sertifikat_pdf)
                <div class="mt-2">
                  <a class="btn btn-outline-primary btn-sm" target="_blank"
                     href="{{ asset('storage/'.$media->sertifikat_pdf) }}">Lihat Sertifikat</a>
                </div>
              @endif
              <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti.</small>
            </div>

            <div class="form-group mb-3">
              <label for="logo_media">Logo Media (JPG/PNG)</label>
              <input type="file" id="logo_media" name="logo_media"
                class="form-control-file @error('logo_media') is-invalid @enderror" accept="image/png,image/jpeg">
              @error('logo_media') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
              @if ($media->logo_media)
                <div class="mt-2">
                  <img src="{{ asset('storage/'.$media->logo_media) }}" alt="Logo Media"
                       class="img-thumbnail" style="max-height:120px;">
                </div>
              @endif
              <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengganti.</small>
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

            <div class="text-end">
              <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
