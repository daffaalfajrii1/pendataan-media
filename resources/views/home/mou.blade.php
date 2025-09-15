@extends('layouts.public')

@section('title','Syarat Perpanjangan MOU – Pendataan Media RL')

@section('content')
<div class="container mx-auto px-4 py-10">

  {{-- Hero --}}
  <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl text-white p-8 mb-8 shadow">
    <div class="flex items-center">
      <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center mr-4">
        <i class="fas fa-file-pdf text-2xl"></i>
      </div>
      <div>
        <h1 class="text-2xl md:text-3xl font-bold">Syarat Perpanjangan MOU</h1>
        <p class="text-white/90">Unduh dan pelajari dokumen persyaratan perpanjangan MOU</p>
      </div>
    </div>
  </div>

  {{-- List dokumen --}}
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($items as $doc)
      <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden flex flex-col">
        <div class="p-5 flex-1">
          <div class="flex items-start">
            <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center mr-3">
              <i class="fas fa-file-alt"></i>
            </div>
            <div>
              <h3 class="font-semibold text-lg leading-snug">{{ $doc->title }}</h3>
              <p class="text-gray-500 text-sm mt-1">
                Diperbarui {{ $doc->updated_at->format('d M Y') }}
              </p>
            </div>
          </div>

          @if($doc->description)
            <p class="text-gray-700 mt-4">{{ Str::limit($doc->description, 160) }}</p>
          @endif
        </div>

        <div class="px-5 pb-5 pt-0">
          <div class="flex items-center gap-2">
            <button
              class="inline-flex items-center px-3 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm"
              data-open-view
              data-title="{{ $doc->title }}"
              data-view-url="{{ route('public.mou.view', $doc) }}">
              <i class="fas fa-eye mr-2"></i> Lihat
            </button>

            <a href="{{ route('public.mou.download', $doc) }}"
               class="inline-flex items-center px-3 py-2 rounded-lg bg-gray-800 hover:bg-gray-900 text-white text-sm">
              <i class="fas fa-download mr-2"></i> Download
            </a>
          </div>
        </div>
      </div>
    @empty
      <div class="col-span-3">
        <div class="bg-white rounded-xl p-10 text-center text-gray-500 shadow">
          Belum ada dokumen persyaratan MOU.
        </div>
      </div>
    @endforelse
  </div>

  {{-- Pagination --}}
  @if($items->hasPages())
    <div class="mt-8 flex justify-center">
      {{ $items->links() }}
    </div>
  @endif
</div>

{{-- Modal viewer --}}
<div id="pdfModal" class="fixed inset-0 bg-black/60 hidden items-center justify-center p-4 z-50">
  <div class="bg-white rounded-xl shadow-xl w-full max-w-5xl max-h-[90vh] overflow-hidden"
       onclick="event.stopPropagation()">
    <div class="flex items-center justify-between px-5 py-3 border-b">
      <h3 id="pdfTitle" class="font-semibold text-lg">Lihat Dokumen</h3>
      <button id="pdfClose" class="text-gray-500 hover:text-gray-700">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>
    <div class="h-[78vh]">
      <iframe id="pdfFrame" src="" class="w-full h-full" title="PDF Viewer"></iframe>
    </div>
    <div class="px-5 py-3 border-t bg-gray-50 text-right">
      <button id="pdfClose2" class="px-4 py-2 rounded-lg border text-gray-700 hover:bg-gray-100">Tutup</button>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  // buka modal viewer
  document.querySelectorAll('[data-open-view]').forEach(btn => {
    btn.addEventListener('click', () => {
      const modal = document.getElementById('pdfModal');
      const frame = document.getElementById('pdfFrame');
      const title = document.getElementById('pdfTitle');

      frame.src = btn.dataset.viewUrl;       // stream PDF
      title.textContent = btn.dataset.title; // title dokumen

      modal.classList.remove('hidden');
      modal.classList.add('flex');
    });
  });

  // tutup modal
  const closeModal = () => {
    const modal = document.getElementById('pdfModal');
    const frame = document.getElementById('pdfFrame');
    frame.src = ''; // berhentikan load
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  };
  document.getElementById('pdfClose').addEventListener('click', closeModal);
  document.getElementById('pdfClose2').addEventListener('click', closeModal);
  document.getElementById('pdfModal').addEventListener('click', (e) => {
    if (e.target === e.currentTarget) closeModal();
  });
</script>
@endpush
