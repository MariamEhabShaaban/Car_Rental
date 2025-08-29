<nav class="bg-gray-200 shadow w-full">
    <div class="w-full px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <span class="text-2xl font-bold text-gray-800">CarRent</span>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ auth()->check()
                    ? (auth()->user()->role == 'user'
                        ? route('theme.home')
                        : route('admin.panel'))
                    : route('theme.index') }}"
                    class="block py-2 text-gray-600 hover:text-blue-600">
                    Home
                </a>
                <span class="text-gray-700">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" id="logout-desktop">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-red-600">Logout</button>
                </form>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="menuToggle" class="text-gray-600 focus:outline-none" aria-label="Toggle Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div id="mobileMenu" class="md:hidden hidden px-4 pb-4 space-y-2">
        <<a href="{{ auth()->check()
            ? (auth()->user()->role == 'user'
                ? route('theme.home')
                : route('admin.panel'))
            : route('theme.index') }}"
            class="block py-2 text-gray-600 hover:text-blue-600">
            Home
            </a>

            <span class="block text-gray-700">{{ Auth::user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" id="logout-mobile">
                @csrf
                <button type="submit" class="block py-2 text-left text-gray-600 hover:text-red-600">Logout</button>
            </form>
    </div>

    <script>
        // Toggle mobile menu visibility
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        });
    </script>
</nav>
