{{-- resources/views/home/_modal_fallback.blade.php --}}

<div id="mediaModal" class="modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
  <div class="bg-white dark:bg-gray-900 rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
    <div class="p-6">
      <div class="flex justify-between items-start mb-4">
        <div class="flex items-start">
          <img id="modalLogo" src="" alt="" class="hidden w-12 h-12 rounded-full object-cover mr-3">
          <div>
            <h2 id="modalTitle" class="text-2xl font-bold text-gray-900 dark:text-gray-100"></h2>
            <p class="text-gray-500 dark:text-gray-300">
              <a id="modalLink" href="#" target="_blank" rel="noopener" class="underline"></a>
              <span id="modalDomain" class="ml-1 text-sm text-gray-400"></span>
            </p>
          </div>
        </div>
        <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
          <i class="fas fa-times text-xl"></i>
        </button>
      </div>

      {{-- ALERT MOU --}}
      <div id="modalMouAlert" class="hidden mb-4 p-3 rounded-lg border"></div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
          <h3 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Status</h3>
          <div id="modalStatus" class="inline-block px-4 py-2 rounded-full"></div>
        </div>
        <div>
          <h3 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Tanggal Input</h3>
          <p id="modalDate" class="text-gray-800 dark:text-gray-100"></p>
        </div>
        <div>
          <h3 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Nama Pimpinan</h3>
          <p id="modalPimpinan" class="text-gray-800 dark:text-gray-100"></p>
        </div>
        <div>
          <h3 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Nama Wartawan</h3>
          <p id="modalWartawan" class="text-gray-800 dark:text-gray-100"></p>
        </div>
        <div>
          <h3 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Naungan PT</h3>
          <p id="modalNaungan" class="text-gray-800 dark:text-gray-100"></p>
        </div>
        <div>
          <h3 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Direktur</h3>
          <p id="modalDirektur" class="text-gray-800 dark:text-gray-100"></p>
        </div>
        <div class="md:col-span-2">
          <h3 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Jangka Waktu MOU</h3>
          <p id="modalMouRange" class="text-gray-800 dark:text-gray-100"></p>
        </div>
      </div>

      <div class="mb-6">
        <h3 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Alamat / Keterangan</h3>
        <p id="modalAlamat" class="text-gray-800 dark:text-gray-100 whitespace-pre-line"></p>
      </div>

      <div class="mb-4">
        <h3 class="font-medium text-gray-700 dark:text-gray-200 mb-2">Sertifikat</h3>
        <div class="flex flex-wrap gap-3">
          <a id="modalViewBtn" href="#" target="_blank"
             class="hidden px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Lihat PDF</a>
          <a id="modalDownloadBtn" href="#"
             class="hidden px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800">Download</a>
        </div>
      </div>

      <div class="flex justify-end">
        <button onclick="closeModal()"
                class="px-4 py-2 border border-gray-300 dark:border-gray-600
                       rounded-lg text-gray-700 dark:text-gray-200
                       hover:bg-gray-50 dark:hover:bg-gray-700">
          Tutup
        </button>
      </div>
    </div>
  </div>
</div>
