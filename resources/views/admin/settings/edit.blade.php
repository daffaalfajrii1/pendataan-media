{{-- resources/views/admin/settings/edit.blade.php --}}
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h4 mb-0 text-gray-800">Pengaturan Website</h1>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="row">
    <div class="col-lg-8">
      <div class="card shadow mb-4">
        <div class="card-header">Carousel (Gambar Hero)</div>
        <div class="card-body">
          <p class="text-muted small mb-3">
            Rekomendasi ukuran: <strong>1920×720</strong> atau <strong>1600×600</strong> (rasio ±2.6:1), format <strong>JPG/WEBP</strong>, ukuran file &le; <strong>2 MB</strong>.
          </p>

          <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            @for($i=1;$i<=3;$i++)
              @php $col = 'hero'.$i; @endphp
              <div class="form-group">
                <label>Slide {{ $i }}</label>
                <div class="d-flex align-items-center">
                  <input type="file" name="hero{{ $i }}" accept="image/*" class="form-control-file">
                  @if($settings->$col)
                    <a href="{{ asset('storage/'.$settings->$col) }}" target="_blank" class="btn btn-sm btn-outline-secondary ml-3">Lihat</a>
                  @endif
                </div>
                @error('hero'.$i)<div class="text-danger small">{{ $message }}</div>@enderror
              </div>
            @endfor

            <hr>

            <div class="form-group">
              <label>Judul Hero (opsional)</label>
              <input type="text" name="hero_title" class="form-control"
                     value="{{ old('hero_title',$settings->hero_title) }}" maxlength="120">
            </div>

            <div class="form-group">
              <label>Nomor WhatsApp (format 628xxxx)</label>
              <input type="text" name="wa_number" class="form-control"
                     value="{{ old('wa_number',$settings->wa_number) }}" placeholder="628xxx">
              @error('wa_number')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
              <label>Kecepatan Auto-slide (ms)</label>
              <input type="number" name="carousel_autoplay_ms" min="2000" max="60000" step="500"
                     class="form-control" value="{{ old('carousel_autoplay_ms',$settings->carousel_autoplay_ms) }}">
            </div>

            <div class="text-right">
              <button class="btn btn-primary">Simpan Pengaturan</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    {{-- Preview kecil --}}
    <div class="col-lg-4">
      <div class="card shadow mb-4">
        <div class="card-header">Preview Kecil</div>
        <div class="card-body">
          @for($i=1;$i<=3;$i++)
            @php $col='hero'.$i; @endphp
            <div class="mb-3">
              <div class="text-muted small mb-1">Slide {{ $i }}</div>
              @if($settings->$col)
                <img src="{{ asset('storage/'.$settings->$col) }}" class="img-fluid rounded">
              @else
                <div class="border rounded d-flex align-items-center justify-content-center" style="height:120px;">
                  <span class="text-muted small">Belum ada</span>
                </div>
              @endif
            </div>
          @endfor
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
