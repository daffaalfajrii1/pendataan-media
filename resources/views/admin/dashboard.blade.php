@extends('layouts.admin')

@section('content')
<div class="container-fluid">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 text-gray-800">Dashboard Data Media Rejang Lebong</h1>
  </div>

  {{-- Cards ringkas --}}
  <div class="row">
    <div class="col-xl-4 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Media</div>
            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalMedia }}</div>
          </div>
          <div class="text-primary"><i class="fas fa-newspaper fa-2x"></i></div>
        </div>
      </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Terverifikasi</div>
            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $verifiedMedia }}</div>
          </div>
          <div class="text-success"><i class="fas fa-check-circle fa-2x"></i></div>
        </div>
      </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
      <div class="card border-left-danger shadow h-100 py-2">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Belum Terverifikasi</div>
            <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $unverifiedMedia }}</div>
          </div>
          <div class="text-danger"><i class="fas fa-times-circle fa-2x"></i></div>
        </div>
      </div>
    </div>
  </div>

  {{-- Charts row --}}
  <div class="row">
    {{-- Komposisi verifikasi --}}
    <div class="col-xl-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Komposisi Verifikasi</h6>
        </div>
        <div class="card-body">
          <div style="height:260px">
            <canvas id="mediaDonut"></canvas>
          </div>
        </div>
      </div>
    </div>

    {{-- Status MOU --}}
    <div class="col-xl-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Status MOU</h6>
        </div>
        <div class="card-body">
          <div style="height:260px">
            <canvas id="mouDonut"></canvas>
          </div>
          <div class="small text-muted mt-2">
            <span class="badge badge-success">&nbsp;</span> Aktif (&gt; 30 hari)
            <span class="badge badge-warning ml-2">&nbsp;</span> &le; 30 hari
            <span class="badge badge-danger ml-2">&nbsp;</span> Kedaluwarsa
          </div>
        </div>
      </div>
    </div>

    {{-- Ringkasan jumlah --}}
    <div class="col-xl-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">Ringkasan Jumlah</h6>
        </div>
        <div class="card-body">
          <div style="height:260px">
            <canvas id="mediaBar"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Daftar media per status MOU --}}
  @php($today = \Carbon\Carbon::today())
  <div class="row">
    {{-- Aktif --}}
    <div class="col-lg-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-success">
            <i class="fas fa-check-circle mr-1"></i> MOU Aktif (&gt; 30 hari)
          </h6>
        </div>
        <div class="card-body p-0">
          <ul class="list-group list-group-flush">
            @forelse($mouActive as $m)
              <a href="{{ route('media.show', $m) }}"
                 class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div>
                  <div class="font-weight-bold">{{ $m->nama }}</div>
                  <div class="small text-muted">s/d {{ optional($m->mou_end)->format('d M Y') }}</div>
                </div>
                <span class="badge badge-success">Aktif</span>
              </a>
            @empty
              <li class="list-group-item text-muted">Tidak ada data</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>

    {{-- 30 hari terakhir --}}
    <div class="col-lg-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-warning">
            <i class="fas fa-hourglass-half mr-1"></i> MOU 30 Hari Terakhir
          </h6>
        </div>
        <div class="card-body p-0">
          <ul class="list-group list-group-flush">
            @forelse($mouWarning as $m)
              @php($daysLeft = optional($m->mou_end)->copy()?->startOfDay()?->diffInDays($today, false))
              @php($daysSisa = \Carbon\Carbon::now()->startOfDay()->diffInDays($m->mou_end, false))
              <a href="{{ route('media.show', $m) }}"
                 class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div>
                  <div class="font-weight-bold">{{ $m->nama }}</div>
                  <div class="small text-muted">
                    s/d {{ optional($m->mou_end)->format('d M Y') }}
                    @if($daysSisa >= 0) · {{ $daysSisa }} hari lagi @endif
                  </div>
                </div>
                <span class="badge badge-warning">Perlu Perpanjangan</span>
              </a>
            @empty
              <li class="list-group-item text-muted">Tidak ada data</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>

    {{-- Kedaluwarsa --}}
    <div class="col-lg-4 mb-4">
      <div class="card shadow h-100">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-danger">
            <i class="fas fa-exclamation-triangle mr-1"></i> MOU Kedaluwarsa
          </h6>
        </div>
        <div class="card-body p-0">
          <ul class="list-group list-group-flush">
            @forelse($mouExpired as $m)
              <a href="{{ route('media.show', $m) }}"
                 class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <div>
                  <div class="font-weight-bold">{{ $m->nama }}</div>
                  <div class="small text-muted">berakhir {{ optional($m->mou_end)->format('d M Y') }}</div>
                </div>
                <span class="badge badge-danger">Kedaluwarsa</span>
              </a>
            @empty
              <li class="list-group-item text-muted">Tidak ada data</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    (function () {
      window.__mediaCharts = window.__mediaCharts || {};

      const totalMedia      = @json($totalMedia);
      const verifiedMedia   = @json($verifiedMedia);
      const unverifiedMedia = @json($unverifiedMedia);

      const mouActiveCount  = @json($mouActiveCount);
      const mouWarningCount = @json($mouWarningCount);
      const mouExpiredCount = @json($mouExpiredCount);

      function mkChart(id, cfg) {
        const ctx = document.getElementById(id).getContext('2d');
        if (window.__mediaCharts[id]) window.__mediaCharts[id].destroy();
        window.__mediaCharts[id] = new Chart(ctx, cfg);
      }

      mkChart('mediaDonut', {
        type: 'doughnut',
        data: {
          labels: ['Terverifikasi', 'Belum Terverifikasi'],
          datasets: [{ data: [verifiedMedia, unverifiedMedia] }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
      });

      mkChart('mouDonut', {
        type: 'doughnut',
        data: {
          labels: ['Aktif', '<= 30 hari', 'Kedaluwarsa'],
          datasets: [{ data: [mouActiveCount, mouWarningCount, mouExpiredCount] }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
      });

      mkChart('mediaBar', {
        type: 'bar',
        data: {
          labels: ['Total', 'Terverifikasi', 'Belum'],
          datasets: [{ label: 'Jumlah', data: [totalMedia, verifiedMedia, unverifiedMedia] }]
        },
        options: {
          responsive: true, maintainAspectRatio: false,
          scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
          plugins: { legend: { display: false } }
        }
      });
    })();
  </script>
@endpush
