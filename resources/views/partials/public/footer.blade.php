<footer class="bg-gray-900 text-gray-300 mt-16">
  {{-- Top section --}}
  <div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

      {{-- Brand / About --}}
      <div>
        <div class="flex items-center mb-4">
          <img src="{{ asset('images/rejanglebong.png') }}" class="h-9 w-auto mr-3" alt="Rejang Lebong">
          <img src="{{ asset('images/diskominfo.png') }}" class="h-8 w-auto" alt="Diskominfo">
        </div>
        <p class="text-sm leading-relaxed">
          Portal <strong>Pendataan Media Kabupaten Rejang Lebong</strong> untuk memantau dan
          memverifikasi media. Transparan, akurat, dan mudah diakses publik.
        </p>
      </div>

      {{-- Quick Links --}}
      <div>
        <h4 class="text-white font-semibold mb-4">Navigasi</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
          <li><a href="{{ route('public.media.index') }}" class="hover:text-white transition">Data Media</a></li>
          
        </ul>
      </div>

      {{-- Contact --}}
      <div>
        <h4 class="text-white font-semibold mb-4">Kontak</h4>
        <ul class="space-y-2 text-sm">
          <li class="flex items-start">
            <i class="fas fa-location-dot mt-0.5 mr-2 text-gray-400"></i>
            <span>Diskominfo Kab. Rejang Lebong<br>Talang Rimbo Lama, Curup Tengah, Rejang Lebong Regency, Bengkulu</span>
          </li>
          <li class="flex items-center">
            <i class="fas fa-envelope mr-2 text-gray-400"></i>
            <a href="mailto:diskominfo@rejanglebongkab.go.id" class="hover:text-white">diskominfo@rejanglebongkab.go.id</a>
          </li>
          <li class="flex items-center">
            <i class="fas fa-phone mr-2 text-gray-400"></i>
            <a href="tel:+6273xxxxxxx" class="hover:text-white">+62 73x xxxx xxx</a>
          </li>
        </ul>
      </div>

      {{-- Socials --}}
      <div>
        <h4 class="text-white font-semibold mb-4">Ikuti Kami</h4>
        <div class="flex items-center space-x-3">
          <a href="#" class="w-9 h-9 rounded-full bg-gray-800 hover:bg-gray-700 flex items-center justify-center">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="#" class="w-9 h-9 rounded-full bg-gray-800 hover:bg-gray-700 flex items-center justify-center">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="#" class="w-9 h-9 rounded-full bg-gray-800 hover:bg-gray-700 flex items-center justify-center">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="#" class="w-9 h-9 rounded-full bg-gray-800 hover:bg-gray-700 flex items-center justify-center">
            <i class="fab fa-youtube"></i>
          </a>
        </div>

        {{-- Back to top --}}
        <button onclick="window.scrollTo({top:0,behavior:'smooth'})"
                class="mt-6 inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg">
          <i class="fas fa-arrow-up mr-2"></i> Ke atas
        </button>
      </div>
    </div>
  </div>

  {{-- Bottom bar --}}
  <div class="border-t border-gray-800">
    <div class="container mx-auto px-4 py-4 flex flex-col md:flex-row items-center justify-between text-sm">
      <p>© {{ now()->year }} Diskominfo Kabupaten Rejang Lebong. All rights reserved.</p>
      <p class="mt-2 md:mt-0 text-gray-400">
        Dibangun dengan <span class="text-red-400">♥</span> untuk transparansi informasi.
      </p>
    </div>
  </div>
</footer>
