@extends('layouts.public')

@section('title','Pendataan Media Rejang Lebong – Home')

@section('content')
<div class="container mx-auto px-4 py-8">

  {{-- Header --}}
  <header class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Pendataan Media Kabupaten Rejang Lebong</h1>
    <p class="text-gray-600">Monitor & telusuri media terverifikasi di Rejang Lebong</p>
  </header>

  {{-- Stats --}}
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
      <div class="flex items-center">
        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
          <i class="fas fa-newspaper text-xl"></i>
        </div>
        <div>
          <p class="text-gray-500">Total Media</p>
          <h3 class="text-2xl font-bold">{{ $totalMedia }}</h3>
        </div>
      </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
      <div class="flex items-center">
        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
          <i class="fas fa-check-circle text-xl"></i>
        </div>
        <div>
          <p class="text-gray-500">Terverifikasi</p>
          <h3 class="text-2xl font-bold">{{ $verifiedCount }}</h3>
        </div>
      </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
      <div class="flex items-center">
        <div class="p-3 rounded-full bg-red-100 text-red-600 mr-4">
          <i class="fas fa-times-circle text-xl"></i>
        </div>
        <div>
          <p class="text-gray-500">Belum Terverifikasi</p>
          <h3 class="text-2xl font-bold">{{ $unverified }}</h3>
        </div>
      </div>
    </div>
  </div>

  {{-- Search & Filter --}}
  <div id="data-media" class="bg-white rounded-lg shadow p-4 mb-6">
    <form method="GET" action="{{ route('home') }}" class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
      <div class="relative md:w-1/3">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari media..."
               class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
      </div>
      <div class="flex flex-col sm:flex-row gap-2">
        <select name="status" class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
          <option value="">Semua Status</option>
          <option value="verified"   {{ $status==='verified'?'selected':'' }}>Terverifikasi</option>
          <option value="unverified" {{ $status==='unverified'?'selected':'' }}>Belum Terverifikasi</option>
        </select>
        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
          <i class="fas fa-filter mr-2"></i> Filter
        </button>
      </div>
    </form>
  </div>

  {{-- Media List --}}
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($media as $m)
      @php
        $redaksi  = strtolower($m->terverifikasi_dewan_redaksi ?? '') === 'ya';
        $pimpinan = strtolower($m->pimpinan_media_tersertifikasi ?? '') === 'ya';
        $isVerified = $redaksi && $pimpinan;

        $domain     = $m->link_media ? parse_url($m->link_media, PHP_URL_HOST) : null;
        $statusText = $isVerified ? 'Verified' : 'Unverified';
        $badgeBg    = $isVerified ? 'bg-green-500' : 'bg-red-500';
        $badgeIcon  = $isVerified ? 'fa-check' : 'fa-times';
        $labelBg    = $isVerified ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';

        // --- status MOU (tetap seperti sebelumnya)
        $today = \Carbon\Carbon::today();
        $end   = $m->mou_end ? $m->mou_end->copy()->startOfDay() : null;
        $mouStatus = 'none'; // 'warning' | 'expired' | 'none'
        $daysLeft  = null;
        if ($end) {
          if ($today->gte($end)) {
            $mouStatus = 'expired';
          } else {
            $daysLeft = $today->diffInDays($end, false);
            if ($daysLeft <= 30) $mouStatus = 'warning';
          }
  }
      @endphp

      <div class="media-card bg-white rounded-lg shadow overflow-hidden relative transition cursor-pointer"
           onclick="openModal(this)"
           data-name="{{ $m->nama }}"
           data-status="{{ $statusText }}"
           data-pimpinan="{{ $m->nama_pimpinan_media ?? '-' }}"
           data-wartawan="{{ $m->nama_wartawan ?? '-' }}"
           data-alamat="{{ e($m->alamat_media ?? '-') }}"
           data-link="{{ $m->link_media ?? '' }}"
           data-domain="{{ $domain ?? '—' }}"
           data-logo="{{ $m->logo_media ? asset('storage/'.$m->logo_media) : '' }}"
           data-date="{{ optional($m->created_at)->format('Y-m-d') }}"
           data-view-url="{{ $m->sertifikat_pdf ? route('public.media.sertifikat.view', $m) : '' }}"
           data-download-url="{{ $m->sertifikat_pdf ? route('public.media.sertifikat.download', $m) : '' }}"
           data-naungan="{{ $m->naungan_pt ?? '-' }}"
           data-direktur="{{ $m->direktur ?? '-' }}"
           data-mou-start="{{ $m->mou_start ? $m->mou_start->format('Y-m-d') : '' }}"
           data-mou-end="{{ $end ? $end->format('Y-m-d') : '' }}"
           data-mou-days="{{ $daysLeft ?? '' }}"
           data-mou-status="{{ $mouStatus }}"
      >
        <div class="verification-badge {{ $badgeBg }} text-white">
          <i class="fas {{ $badgeIcon }} text-xs"></i>
        </div>
        <div class="p-6">
          <div class="flex items-center mb-4">
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 mr-4 overflow-hidden">
              @if($m->logo_media)
                <img src="{{ asset('storage/'.$m->logo_media) }}" class="w-12 h-12 object-cover" alt="Logo">
              @else
                <i class="fas fa-newspaper text-xl"></i>
              @endif
            </div>
            <div>
              <h3 class="font-bold text-lg">{{ $m->nama }}</h3>
              <p class="text-gray-500 text-sm">{{ $domain ?? '—' }}</p>
            </div>
          </div>

          <div class="flex justify-between text-sm mb-2">
            <span class="text-gray-500">Pimpinan:</span>
            <span class="font-medium text-right">{{ $m->nama_pimpinan_media ?? '-' }}</span>
          </div>
          <div class="flex justify-between text-sm mb-2">
            <span class="text-gray-500">Wartawan:</span>
            <span class="font-medium text-right">{{ $m->nama_wartawan ?? '-' }}</span>
          </div>

          <div class="mt-4">
            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $labelBg }}">{{ $statusText }}</span>
          </div>
        </div>
      </div>
    @empty
      <div class="col-span-3">
        <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
          Belum ada data media.
        </div>
      </div>
    @endforelse
  </div>

  {{-- Pagination (arrow prev/next dari simplePaginate) --}}
  <div class="mt-8 flex justify-center">
    {{ $media->links() }}
  </div>
</div>

{{-- MODAL --}}
<div id="mediaModal" class="modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
  <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
    <div class="p-6">
      <div class="flex justify-between items-start mb-4">
        <div class="flex items-start">
          <img id="modalLogo" src="" alt="" class="hidden w-12 h-12 rounded-full object-cover mr-3">
          <div>
            <h2 id="modalTitle" class="text-2xl font-bold"></h2>
            <p class="text-gray-500">
              <a id="modalLink" href="#" target="_blank" rel="noopener" class="underline"></a>
              <span id="modalDomain" class="ml-1 text-sm text-gray-400"></span>
            </p>
          </div>
        </div>
        <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>

      {{-- ALERT MOU --}}
      <div id="modalMouAlert" class="hidden mb-4 p-3 rounded-lg border"></div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
          <h3 class="font-medium text-gray-700 mb-2">Status</h3>
          <div id="modalStatus" class="inline-block px-4 py-2 rounded-full"></div>
        </div>
        <div>
          <h3 class="font-medium text-gray-700 mb-2">Tanggal Input</h3>
          <p id="modalDate" class="text-gray-800"></p>
        </div>
        <div>
          <h3 class="font-medium text-gray-700 mb-2">Nama Pimpinan</h3>
          <p id="modalPimpinan" class="text-gray-800"></p>
        </div>
        <div>
          <h3 class="font-medium text-gray-700 mb-2">Nama Wartawan</h3>
          <p id="modalWartawan" class="text-gray-800"></p>
        </div>
        <div>
          <h3 class="font-medium text-gray-700 mb-2">Naungan PT</h3>
          <p id="modalNaungan" class="text-gray-800"></p>
        </div>
        <div>
          <h3 class="font-medium text-gray-700 mb-2">Direktur</h3>
          <p id="modalDirektur" class="text-gray-800"></p>
        </div>
        <div class="md:col-span-2">
          <h3 class="font-medium text-gray-700 mb-2">Jangka Waktu MOU</h3>
          <p id="modalMouRange" class="text-gray-800"></p>
        </div>
      </div>

      <div class="mb-6">
        <h3 class="font-medium text-gray-700 mb-2">Alamat / Keterangan</h3>
        <p id="modalAlamat" class="text-gray-800 whitespace-pre-line"></p>
      </div>

      <div class="mb-4">
        <h3 class="font-medium text-gray-700 mb-2">Sertifikat</h3>
        <div class="flex flex-wrap gap-3">
          <a id="modalViewBtn" href="#" target="_blank" class="hidden px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Lihat PDF</a>
          <a id="modalDownloadBtn" href="#" class="hidden px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800">Download</a>
        </div>
      </div>

      <div class="flex justify-end">
        <button onclick="closeModal()" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
          Tutup
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function fmtDateISOToID(iso) {
    try { return new Date(iso).toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'}); }
    catch(e){ return iso || '-'; }
  }

  function openModal(cardEl) {
    const d = cardEl.dataset;

    // Title, link, domain
    document.getElementById('modalTitle').textContent = d.name || '-';
    const linkEl = document.getElementById('modalLink');
    const domainEl = document.getElementById('modalDomain');
    if (d.link) { linkEl.href=d.link; linkEl.textContent=d.link; linkEl.classList.remove('hidden'); domainEl.textContent='('+(d.domain||'-')+')'; }
    else { linkEl.href='#'; linkEl.textContent=''; linkEl.classList.add('hidden'); domainEl.textContent=d.domain||''; }

    // Logo
    const logoEl = document.getElementById('modalLogo');
    if (d.logo) { logoEl.src=d.logo; logoEl.classList.remove('hidden'); } else { logoEl.classList.add('hidden'); logoEl.removeAttribute('src'); }

    // Status verifikasi
    const statusEl = document.getElementById('modalStatus');
    statusEl.textContent = d.status || '-';
    statusEl.className = 'inline-block px-4 py-2 rounded-full';
    ((d.status||'').toLowerCase()==='verified')
      ? statusEl.classList.add('bg-green-100','text-green-800')
      : statusEl.classList.add('bg-red-100','text-red-800');

    // Field dasar
    document.getElementById('modalDate').textContent     = d.date || '-';
    document.getElementById('modalPimpinan').textContent = d.pimpinan || '-';
    document.getElementById('modalWartawan').textContent = d.wartawan || '-';
    document.getElementById('modalAlamat').textContent   = d.alamat || '-';

    // Field tambahan
    document.getElementById('modalNaungan').textContent  = d.naungan || '-';
    document.getElementById('modalDirektur').textContent = d.direktur || '-';
    let mouRange = '-';
    if (d.mouStart || d.mouEnd) {
      mouRange = `${d.mouStart ? fmtDateISOToID(d.mouStart) : '—'} – ${d.mouEnd ? fmtDateISOToID(d.mouEnd) : '—'}`;
    }
    document.getElementById('modalMouRange').textContent = mouRange;

    // Sertifikat
    const viewBtn = document.getElementById('modalViewBtn');
    const downloadBtn = document.getElementById('modalDownloadBtn');
    if (d.viewUrl) { viewBtn.href=d.viewUrl; viewBtn.classList.remove('hidden'); } else { viewBtn.classList.add('hidden'); viewBtn.removeAttribute('href'); }
    if (d.downloadUrl) { downloadBtn.href=d.downloadUrl; downloadBtn.classList.remove('hidden'); } else { downloadBtn.classList.add('hidden'); downloadBtn.removeAttribute('href'); }

    // ALERT MOU
    const alertEl = document.getElementById('modalMouAlert');
    alertEl.className = 'hidden mb-4 p-3 rounded-lg border';
    alertEl.innerHTML = '';
    const mouStatus = d.mouStatus || 'none';
    if (mouStatus === 'expired') {
      alertEl.classList.remove('hidden'); alertEl.classList.add('bg-red-50','text-red-800','border-red-200');
      alertEl.innerHTML = `<div class="flex items-start"><i class="fas fa-exclamation-triangle mt-1 mr-2"></i><div><strong>MOU Kedaluwarsa.</strong> Berakhir pada ${fmtDateISOToID(d.mouEnd)}. Silakan mengajukan perpanjangan MOU.</div></div>`;
    } else if (mouStatus === 'warning') {
      const days = d.mouDays || '-';
      alertEl.classList.remove('hidden'); alertEl.classList.add('bg-yellow-50','text-yellow-800','border-yellow-200');
      alertEl.innerHTML = `<div class="flex items-start"><i class="fas fa-hourglass-half mt-1 mr-2"></i><div><strong>MOU segera berakhir.</strong> Tersisa ${days} hari (s/d ${fmtDateISOToID(d.mouEnd)}). Silakan mengajukan perpanjangan MOU.</div></div>`;
    }

    document.getElementById('mediaModal').classList.add('active');
  }
  function closeModal(){ document.getElementById('mediaModal').classList.remove('active'); }
  document.getElementById('mediaModal').addEventListener('click',e=>{ if(e.target===e.currentTarget) closeModal(); });
</script>
@endpush
