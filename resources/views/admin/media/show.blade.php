@extends('layouts.admin')

@section('content')
<div class="container-fluid">

  {{-- Breadcrumb + Actions --}}
  <div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('media.index') }}">Data Media</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $media->nama }}</li>
      </ol>
    </nav>
    <div class="d-flex align-items-center">
      <a href="{{ route('media.edit', $media) }}" class="btn btn-warning btn-sm mr-2">Edit</a>
      <form action="{{ route('media.destroy', $media) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');" class="mb-0">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger btn-sm">Hapus</button>
      </form>
    </div>
  </div>

  <div class="card shadow mb-4 overflow-hidden">
    {{-- Hero --}}
    <div class="position-relative" style="height: 140px; background: linear-gradient(90deg,#4169E1,#5A7BEF);">
      <div class="position-absolute" style="left: 24px; bottom: -48px;">
        @if($media->logo_media)
          <img src="{{ asset('storage/'.$media->logo_media) }}"
               class="rounded-circle border border-white"
               style="width:96px;height:96px;object-fit:cover;" alt="Logo Media">
        @else
          <div class="rounded-circle bg-white d-flex align-items-center justify-content-center border"
               style="width:96px;height:96px;">
            <span class="text-muted small">No Logo</span>
          </div>
        @endif
      </div>

      {{-- Status verifikasi redaksi --}}
      <div class="position-absolute" style="right: 16px; bottom: 16px;">
        @php
          $verified = (strtolower($media->terverifikasi_dewan_redaksi) === 'ya') &&
                      (strtolower($media->pimpinan_media_tersertifikasi) === 'ya');
        @endphp
        <span class="badge {{ $verified ? 'badge-success' : 'badge-danger' }} p-2">
          {{ $verified ? 'Terverifikasi' : 'Belum Terverifikasi' }}
        </span>
      </div>
    </div>

    {{-- === STATUS MOU === --}}
    @php
      use Carbon\Carbon;

      $daysLeft  = null; // sisa hari ke tanggal berakhir, hanya dipakai untuk status kuning
      $mouBadge  = null; // ['class' => 'badge-*', 'text' => '...']
      $today     = Carbon::today();
      $endDate   = $media->mou_end ? $media->mou_end->copy()->startOfDay() : null;

      if ($endDate) {
          // Kadaluwarsa jika endDate <= today (HABIS HARI INI pun merah)
          if ($today->gte($endDate)) {
              $mouBadge = ['class' => 'badge-danger', 'text' => 'Kedaluwarsa'];
          } else {
              // masih berlaku, hitung sisa hari
              $daysLeft = $today->diffInDays($endDate, false); // positif
              if ($daysLeft <= 30) {
                  $mouBadge = ['class' => 'badge-warning', 'text' => 'Akan habis '.$daysLeft.' hari lagi'];
              } else {
                  $mouBadge = ['class' => 'badge-success', 'text' => 'Aktif'];
              }
          }
      }
    @endphp>

    <div class="card-body pt-5">

      {{-- Banner peringatan sesuai status --}}
      @if($endDate)
        @if($today->gte($endDate))
          <div class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <div>
              <strong>MOU Kedaluwarsa.</strong>
              Berakhir pada {{ $endDate->format('d M Y') }}. Silakan mengajukan perpanjangan MOU.
            </div>
          </div>
        @elseif($daysLeft !== null && $daysLeft <= 30)
          <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="fas fa-hourglass-half mr-2"></i>
            <div>
              <strong>MOU segera berakhir.</strong>
              Tersisa {{ $daysLeft }} hari (s/d {{ $endDate->format('d M Y') }}). Silakan mengajukan perpanjangan MOU.
            </div>
          </div>
        @endif
      @endif

      <div class="d-flex flex-wrap align-items-center mb-2">
        <h3 class="mb-1 mr-3">{{ $media->nama }}</h3>
        @if($media->pimpinan_media_tersertifikasi)
          <span class="badge badge-{{ strtolower($media->pimpinan_media_tersertifikasi) === 'ya' ? 'info' : 'secondary' }}">
            Pimpinan {{ strtolower($media->pimpinan_media_tersertifikasi) === 'ya' ? 'Tersertifikasi' : 'Belum Sertifikasi' }}
          </span>
        @endif
      </div>

      <hr>

      <div class="row">
        {{-- Detail kiri --}}
        <div class="col-lg-7">
          <dl class="row mb-0">
            <dt class="col-sm-5">Terverifikasi Dewan Redaksi</dt>
            <dd class="col-sm-7">{{ $media->terverifikasi_dewan_redaksi ?? '-' }}</dd>

            <dt class="col-sm-5">Nama Pimpinan Media</dt>
            <dd class="col-sm-7">{{ $media->nama_pimpinan_media ?? '-' }}</dd>

            <dt class="col-sm-5">Pimpinan Media Tersertifikasi</dt>
            <dd class="col-sm-7">{{ $media->pimpinan_media_tersertifikasi ?? '-' }}</dd>

            <dt class="col-sm-5">Nama Wartawan</dt>
            <dd class="col-sm-7">{{ $media->nama_wartawan ?? '-' }}</dd>

            <dt class="col-sm-5">Naungan PT</dt>
            <dd class="col-sm-7">{{ $media->naungan_pt ?? '-' }}</dd>

            <dt class="col-sm-5">Direktur</dt>
            <dd class="col-sm-7">{{ $media->direktur ?? '-' }}</dd>

            <dt class="col-sm-5">Alamat Media</dt>
            <dd class="col-sm-7">{{ $media->alamat_media ?? '-' }}</dd>

            <dt class="col-sm-5">Link Media</dt>
            <dd class="col-sm-7">
              @if($media->link_media)
                <a href="{{ $media->link_media }}" target="_blank" rel="noopener">{{ $media->link_media }}</a>
              @else
                -
              @endif
            </dd>

            <dt class="col-sm-5">Sertifikat PDF</dt>
            <dd class="col-sm-7">
              @if($media->sertifikat_pdf)
                <div class="btn-group btn-group-sm" role="group">
                  <a href="{{ route('media.sertifikat.view', $media) }}" target="_blank" rel="noopener" class="btn btn-outline-primary">
                    Lihat PDF
                  </a>
                  <a href="{{ route('media.sertifikat.download', $media) }}" class="btn btn-outline-secondary">
                    Download
                  </a>
                </div>
              @else
                <span class="text-muted">Belum ada</span>
              @endif
            </dd>

            <dt class="col-sm-5">Jangka Waktu MOU</dt>
            <dd class="col-sm-7">
              @if($media->mou_start || $media->mou_end)
                {{ optional($media->mou_start)->format('d M Y') ?? '—' }} &ndash;
                {{ optional($media->mou_end)->format('d M Y') ?? '—' }}
                @if($mouBadge)
                  <span class="badge {{ $mouBadge['class'] }} ml-2">{{ $mouBadge['text'] }}</span>
                @endif
              @else
                -
              @endif
            </dd>

          </dl>
        </div>

        {{-- Kolom kanan --}}
        <div class="col-lg-5">
          <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white">
              <strong>Logo Media</strong>
            </div>
            <div class="card-body text-center">
              @if($media->logo_media)
                <img src="{{ asset('storage/'.$media->logo_media) }}" class="img-fluid rounded"
                     style="max-height:220px;object-fit:contain;" alt="Logo">
              @else
                <div class="text-muted">Belum ada logo</div>
              @endif
            </div>
          </div>

          <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
              <strong>Ringkasan</strong>
            </div>
            <div class="card-body">
              <ul class="list-unstyled mb-0">
                <li class="mb-2">
                  <i class="fas fa-check-circle text-success mr-1"></i>
                  Status Verifikasi: <strong>{{ $verified ? 'Terverifikasi' : 'Belum Terverifikasi' }}</strong>
                </li>
                <li class="mb-2">
                  @php
                    $iconClass = 'text-success';
                    if ($mouBadge && $mouBadge['class'] === 'badge-warning') $iconClass = 'text-warning';
                    if ($mouBadge && $mouBadge['class'] === 'badge-danger')  $iconClass = 'text-danger';
                  @endphp
                  <i class="fas fa-file-signature mr-1 {{ $iconClass }}"></i>
                  Status MOU:
                  <strong>@if($mouBadge) {{ $mouBadge['text'] }} @else — @endif</strong>
                </li>
                <li class="mb-2">
                  <i class="fas fa-user-tie mr-1"></i>
                  Pimpinan: <strong>{{ $media->nama_pimpinan_media ?? '-' }}</strong>
                </li>
                <li class="mb-2">
                  <i class="fas fa-id-badge mr-1"></i>
                  Sertifikasi Pimpinan: <strong>{{ $media->pimpinan_media_tersertifikasi ?? '-' }}</strong>
                </li>
                <li class="mb-2">
                  <i class="fas fa-user-edit mr-1"></i>
                  Wartawan: <strong>{{ $media->nama_wartawan ?? '-' }}</strong>
                </li>
                <li class="mb-2">
                  <i class="fas fa-building mr-1"></i>
                  Naungan PT: <strong>{{ $media->naungan_pt ?? '-' }}</strong>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>{{-- /row --}}
    </div>

    <div class="card-footer text-right">
      <a href="{{ route('media.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
  </div>
</div>
@endsection
