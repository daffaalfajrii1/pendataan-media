<nav class="bg-white shadow-sm sticky top-0 z-40">
  <div class="container mx-auto px-4">
    <div class="flex justify-between items-center h-16">
      <div class="flex items-center">
        <a href="{{ route('home') }}" class="flex items-center">
          <img class="h-8 w-auto mr-3" src="{{ asset('images/rejanglebong.png') }}" alt="Rejang Lebong">
          <img class="h-7 w-auto" src="{{ asset('images/diskominfo.png') }}" alt="Diskominfo">
        </a>
        <div class="hidden md:block ml-10">
          <div class="flex space-x-4">
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} px-3 py-2 rounded-md text-sm font-medium">
              Home
            </a>
            <a href="{{ route('public.media.index') }}"
            class="{{ request()->routeIs('public.media.index') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} px-3 py-2 rounded-md text-sm font-medium">
            Data Media
            </a>

             <a href="{{ route('public.mou.index') }}"
            class="{{ request()->routeIs('public.mou.index') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} px-3 py-2 rounded-md text-sm font-medium">
            Syarat Perpanjangan MOU
            </a>
            
          </div>
        </div>
      </div>

      

      <div class="-mr-2 flex md:hidden">
        <button type="button"
                class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none"
                onclick="toggleMobileNav()">
          <i class="fas fa-bars"></i>
        </button>
      </div>
    </div>
  </div>

  {{-- mobile menu --}}
  <div id="public-nav-menu" class="md:hidden hidden border-t bg-white">
    <div class="px-2 pt-2 pb-3 space-y-1">
      <a href="{{ route('home') }}"
         class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'text-blue-600' : 'text-gray-700 hover:bg-gray-50' }}">
        Home
      </a>
      <a href="{{ route('public.media.index') }}"
        class="{{ request()->routeIs('public.media.index') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} px-3 py-2 rounded-md text-sm font-medium">
        Data Media
      </a>

      <a href="{{ route('public.mou.index') }}"
            class="{{ request()->routeIs('public.mou.index') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }} px-3 py-2 rounded-md text-sm font-medium">
            Syarat Perpanjangan MOU
      </a>
      
    </div>
  </div>
</nav>
