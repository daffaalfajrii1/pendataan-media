@extends('layouts.public')

@section('title','Pendataan Media Rejang Lebong – Home')

@section('content')
<div class="container mx-auto px-4 py-8">

  {{-- ===== CAROUSEL HERO (ambil dari SiteSetting) ===== --}}
  @php
    // Kumpulkan slide dari settings (storage) atau fallback unsplash
    $slides = [];
    if(isset($settings)){
      for($i=1;$i<=3;$i++){
        $col = 'hero'.$i;
        if(!empty($settings->$col)){
          $slides[] = asset('storage/'.$settings->$col);
        }
      }
    }
    if(empty($slides)){
      $slides = [
        'https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?q=80&w=1600&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1457694587812-e8bf29a43845?q=80&w=1600&auto=format&fit=crop',
        'https://images.unsplash.com/photo-1517816743773-6e0fd518b4a6?q=80&w=1600&auto=format&fit=crop',
      ];
    }
    $autoplay = (int)($settings->carousel_autoplay_ms ?? 5000);
  @endphp

  <div class="relative overflow-hidden rounded-xl shadow mb-8">
    <div id="heroContainer" class="relative h-56 md:h-72">
      @foreach($slides as $i => $src)
        <div class="hero-slide absolute inset-0 {{ $i===0 ? 'opacity-100' : 'opacity-0' }} transition-opacity duration-700 ease-in-out">
          <img src="{{ $src }}" class="w-full h-full object-cover" alt="slide {{ $i+1 }}">
        </div>
      @endforeach
    </div>
    <button id="prevHero"
      class="absolute left-2 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full p-2 shadow">
      <i class="fas fa-chevron-left"></i>
    </button>
    <button id="nextHero"
      class="absolute right-2 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white rounded-full p-2 shadow">
      <i class="fas fa-chevron-right"></i>
    </button>
  </div>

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

        $today = \Carbon\Carbon::today();
        $start = $m->mou_start;
        $end   = $m->mou_end ? $m->mou_end->copy()->startOfDay() : null;
        $mouStatus = 'none'; $daysLeft = null;
        if ($end) {
          $daysLeft = $today->diffInDays($end, false);
          if ($daysLeft < 0) $mouStatus = 'expired';
          elseif ($daysLeft <= 30) $mouStatus = 'warning';
        }
        $mouChip = null;
        if ($end) {
          if ($daysLeft < 0)      $mouChip = ['bg-red-100 text-red-800','Kedaluwarsa'];
          elseif ($daysLeft<=30)  $mouChip = ['bg-yellow-100 text-yellow-800','≤30 hari'];
          else                    $mouChip = ['bg-green-100 text-green-800','Aktif'];
        }
      @endphp

      <div class="media-card relative bg-white rounded-lg shadow overflow-visible transition hover:shadow-lg cursor-pointer"
           tabindex="0" role="button"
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
           data-mou-start="{{ $start ? $start->format('Y-m-d') : '' }}"
           data-mou-end="{{ $end ? $end->format('Y-m-d') : '' }}"
           data-mou-days="{{ $daysLeft ?? '' }}"
           data-mou-status="{{ $mouStatus }}"
      >
        <div class="absolute -top-2 -right-2 z-10 {{ $badgeBg }} text-white w-8 h-8 rounded-full flex items-center justify-center shadow">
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

          {{-- MOU range + chip --}}
          <div class="mt-3 flex items-center justify-between">
            <div class="text-xs text-gray-500">
              @if($start || $end)
                {{ $start ? $start->format('d M Y') : '—' }} – {{ $end ? $end->format('d M Y') : '—' }}
              @else
                <span class="italic">Belum ada MOU</span>
              @endif
            </div>
            @if($mouChip)
              <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $mouChip[0] }}">{{ $mouChip[1] }}</span>
            @endif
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

  {{-- Pagination --}}
  <div class="mt-8 flex justify-center">
    {{ $media->links() }}
  </div>
</div>

{{-- ===== MODAL DETAIL ===== --}}
<div id="mediaModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50">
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

{{-- Floating WhatsApp (ambil dari settings) --}}
@php $waNum = $settings->wa_number ?? '6281234567890'; @endphp
<a href="https://wa.me/{{ $waNum }}" target="_blank" rel="noopener"
   class="fixed bottom-5 right-5 bg-green-500 hover:bg-green-600 text-white rounded-full w-14 h-14
          flex items-center justify-center shadow-lg z-50">
  <i class="fab fa-whatsapp text-2xl"></i>
</a>
@endsection

@push('scripts')
<script>
  /* ====== Carousel (absolute slides + autoslide) ====== */
  (function(){
    const slides = Array.from(document.querySelectorAll('.hero-slide'));
    if (!slides.length) return;
    let i = 0;
    const show = idx => slides.forEach((s, k)=> s.classList.toggle('opacity-100', k===idx));
    const prev = ()=>{ i = (i-1+slides.length)%slides.length; show(i); };
    const next = ()=>{ i = (i+1)%slides.length; show(i); };
    document.getElementById('prevHero').addEventListener('click', prev);
    document.getElementById('nextHero').addEventListener('click', next);
    const interval = {{ $autoplay }};
    setInterval(next, interval > 0 ? interval : 5000);
  })();

  /* ====== Modal helpers ====== */
  function fmtDateISOToID(iso) {
    try { return new Date(iso).toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'}); }
    catch(e){ return iso || '-'; }
  }

  function openModal(el) {
    const d = el.dataset;

    document.getElementById('modalTitle').textContent = d.name || '-';
    const linkEl = document.getElementById('modalLink');
    const domainEl = document.getElementById('modalDomain');
    if (d.link) { linkEl.href=d.link; linkEl.textContent=d.link; linkEl.classList.remove('hidden'); domainEl.textContent='('+(d.domain||'-')+')'; }
    else { linkEl.href='#'; linkEl.textContent=''; linkEl.classList.add('hidden'); domainEl.textContent=d.domain||''; }

    const logoEl = document.getElementById('modalLogo');
    if (d.logo) { logoEl.src=d.logo; logoEl.classList.remove('hidden'); } else { logoEl.classList.add('hidden'); logoEl.removeAttribute('src'); }

    const statusEl = document.getElementById('modalStatus');
    statusEl.textContent = d.status || '-';
    statusEl.className = 'inline-block px-4 py-2 rounded-full';
    ((d.status||'').toLowerCase()==='verified')
      ? statusEl.classList.add('bg-green-100','text-green-800')
      : statusEl.classList.add('bg-red-100','text-red-800');

    document.getElementById('modalDate').textContent     = d.date || '-';
    document.getElementById('modalPimpinan').textContent = d.pimpinan || '-';
    document.getElementById('modalWartawan').textContent = d.wartawan || '-';
    document.getElementById('modalAlamat').textContent   = d.alamat || '-';
    document.getElementById('modalNaungan').textContent  = d.naungan || '-';
    document.getElementById('modalDirektur').textContent = d.direktur || '-';

    let range = '-';
    if (d.mouStart || d.mouEnd) { range = `${d.mouStart ? fmtDateISOToID(d.mouStart) : '—'} – ${d.mouEnd ? fmtDateISOToID(d.mouEnd) : '—'}`; }
    document.getElementById('modalMouRange').textContent = range;

    const alertEl = document.getElementById('modalMouAlert');
    alertEl.className = 'hidden mb-4 p-3 rounded-lg border';
    alertEl.innerHTML = '';
    const st = d.mouStatus || 'none';
    if (st === 'expired') {
      alertEl.classList.remove('hidden'); alertEl.classList.add('bg-red-50','text-red-800','border-red-200');
      alertEl.innerHTML = `<div class="flex items-start"><i class="fas fa-exclamation-triangle mt-1 mr-2"></i><div><strong>MOU Kedaluwarsa.</strong> Berakhir pada ${fmtDateISOToID(d.mouEnd)}. Silakan mengajukan perpanjangan MOU.</div></div>`;
    } else if (st === 'warning') {
      const days = d.mouDays || '-';
      alertEl.classList.remove('hidden'); alertEl.classList.add('bg-yellow-50','text-yellow-800','border-yellow-200');
      alertEl.innerHTML = `<div class="flex items-start"><i class="fas fa-hourglass-half mt-1 mr-2"></i><div><strong>MOU segera berakhir.</strong> Tersisa ${days} hari (s/d ${fmtDateISOToID(d.mouEnd)}). Silakan mengajukan perpanjangan MOU.</div></div>`;
    }

    const viewBtn = document.getElementById('modalViewBtn');
    const downloadBtn = document.getElementById('modalDownloadBtn');
    if (d.viewUrl) { viewBtn.href=d.viewUrl; viewBtn.classList.remove('hidden'); } else { viewBtn.classList.add('hidden'); viewBtn.removeAttribute('href'); }
    if (d.downloadUrl) { downloadBtn.href=d.downloadUrl; downloadBtn.classList.remove('hidden'); } else { downloadBtn.classList.add('hidden'); downloadBtn.removeAttribute('href'); }

    const modal = document.getElementById('mediaModal');
    modal.classList.remove('hidden'); modal.classList.add('flex');
  }

  function closeModal(){
    const modal = document.getElementById('mediaModal');
    modal.classList.add('hidden'); modal.classList.remove('flex');
  }
  document.getElementById('mediaModal').addEventListener('click',e=>{ if(e.target===e.currentTarget) closeModal(); });

  // Attach click/keyboard handler ke semua card
  document.querySelectorAll('.media-card').forEach(el=>{
    el.addEventListener('click', ()=>openModal(el));
    el.addEventListener('keydown', e=>{ if(e.key==='Enter' || e.key===' ') { e.preventDefault(); openModal(el); }});
  });
</script>
@endpush
