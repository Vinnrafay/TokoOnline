<nav 
    x-data="{ open: false }"
    class="bg-gradient-to-r from-gray-950 via-gray-900 to-black text-white shadow-lg sticky top-0 z-50"
>
    <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
        <!-- Logo -->
        <a href="{{ route('seller.index') }}" class="flex items-center gap-2 group">
            <x-application-logo class="h-8 w-auto text-white group-hover:scale-110 transition-transform duration-300" />
            <span class="font-semibold text-lg tracking-wide group-hover:text-purple-400 transition-colors">
                Seller<span class="text-purple-500">Panel</span>
            </span>
        </a>

        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('seller.index') }}" 
               class="hover:text-purple-400 font-medium {{ request()->routeIs('seller.index') ? 'text-purple-400' : '' }}">
        <i class="fa-solid fa-box"></i> Dashboard
            </a>

            <a href="{{ route('seller.riwayat') }}" 
               class="hover:text-purple-400 font-medium {{ request()->routeIs('seller.riwayat') ? 'text-purple-400' : '' }}">
               <i class="fa-solid fa-truck"></i> Pesanan
            </a>
        </div>

        <!-- Profile + Logout -->
        <div class="hidden md:flex items-center gap-4">
            <div class="flex items-center gap-2 bg-gray-800 px-3 py-1.5 rounded-full hover:bg-gray-700 transition">
                <i class="fa-solid fa-user text-purple-400"></i>
                <span class="text-sm">{{ Auth::user()->name }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button 
                    type="submit" 
                    class="bg-purple-600 hover:bg-purple-500 px-3 py-1.5 rounded-md text-sm font-semibold transition">
                    <i class="fa-solid fa-right-from-bracket mr-1"></i> Logout
                </button>
            </form>
        </div>

        <!-- Mobile Button -->
        <button @click="open = ! open" class="md:hidden focus:outline-none">
            <i class="fa-solid" :class="open ? 'fa-xmark' : 'fa-bars'"></i>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div 
        x-show="open" 
        x-transition
        class="md:hidden bg-gray-900 border-t border-gray-800"
    >
        <a href="{{ route('seller.index') }}" 
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('seller.index') ? 'text-purple-400' : '' }}">
            <i class="fa-solid fa-box"></i> Dashboard
        </a>

        <a href="{{ route('seller.riwayat') }}" 
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('seller.riwayat') ? 'text-purple-400' : '' }}">
           <i class="fa-solid fa-truck"></i> Pesanan
        </a>

        <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-800">
            @csrf
            <button type="submit" class="w-full text-left px-6 py-3 hover:bg-gray-800">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
        </form>
    </div>
</nav>
