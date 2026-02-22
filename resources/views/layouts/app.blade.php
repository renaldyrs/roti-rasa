<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roti & Rasa - Freshly Baked with Love</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap"
        rel="stylesheet">


    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-secondary text-gray-800 font-sans antialiased flex flex-col min-h-screen selection:bg-primary/20 selection:text-primary-dark">

    <!-- Navigation -->
    <nav x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)"
        :class="{'bg-surface/80 backdrop-blur-md shadow-sm': scrolled, 'bg-transparent': !scrolled}"
        class="fixed w-full top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex">
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('home') }}"
                            class="text-3xl font-bold font-serif text-primary flex items-center gap-2 mt-1">
                            🍞 Roti & Rasa
                        </a>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex md:items-center md:space-x-8">
                    <a href="{{ route('home') }}"
                        class="text-gray-700 hover:text-primary px-3 py-2 text-sm font-medium transition-all hover:-translate-y-0.5 relative group">
                        Beranda
                        <span
                            class="absolute bottom-0 left-0 w-full h-0.5 bg-primary transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></span>
                    </a>
                    <a href="{{ route('menu') }}"
                        class="text-gray-700 hover:text-primary px-3 py-2 text-sm font-medium transition-all hover:-translate-y-0.5 relative group">
                        Menu
                        <span
                            class="absolute bottom-0 left-0 w-full h-0.5 bg-primary transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></span>
                    </a>
                    <a href="{{ route('about') }}"
                        class="text-gray-700 hover:text-primary px-3 py-2 text-sm font-medium transition-all hover:-translate-y-0.5 relative group">
                        Tentang Kami
                        <span
                            class="absolute bottom-0 left-0 w-full h-0.5 bg-primary transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></span>
                    </a>
                    <a href="{{ route('custom-cake') }}"
                        class="text-gray-700 hover:text-primary px-3 py-2 text-sm font-medium transition-all hover:-translate-y-0.5 relative group">
                        Custom Cake
                        <span
                            class="absolute bottom-0 left-0 w-full h-0.5 bg-primary transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></span>
                    </a>
                    <a href="{{ route('contact') }}"
                        class="ml-4 px-6 py-2.5 bg-primary text-secondary rounded-full font-medium hover:bg-primary-dark transition-colors shadow-sm hover:shadow-md cursor-pointer">
                        Hubungi Kami
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center md:hidden">
                    <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-primary hover:bg-primary/5 focus:outline-none transition duration-150 ease-in-out">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden"
                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-cloak x-show="open" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden bg-surface/95 backdrop-blur-lg border-b border-gray-100 shadow-xl absolute w-full left-0 mt-1">
            <div class="pt-2 pb-4 px-4 space-y-2">
                <a href="{{ route('home') }}"
                    class="block px-4 py-3 rounded-xl text-base font-medium text-gray-700 hover:text-primary hover:bg-primary/5 transition-colors">Beranda</a>
                <a href="{{ route('menu') }}"
                    class="block px-4 py-3 rounded-xl text-base font-medium text-gray-700 hover:text-primary hover:bg-primary/5 transition-colors">Menu</a>
                <a href="{{ route('about') }}"
                    class="block px-4 py-3 rounded-xl text-base font-medium text-gray-700 hover:text-primary hover:bg-primary/5 transition-colors">Tentang
                    Kami</a>
                <a href="{{ route('custom-cake') }}"
                    class="block px-4 py-3 rounded-xl text-base font-medium text-gray-700 hover:text-primary hover:bg-primary/5 transition-colors">Custom
                    Cake</a>
                <a href="{{ route('contact') }}"
                    class="block px-4 py-3 rounded-xl text-base font-medium text-gray-700 hover:text-primary hover:bg-primary/5 transition-colors">Kontak</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 border-t border-gray-800 text-gray-400 pt-20 pb-10 mt-20 relative overflow-hidden">
        <div class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80"
            aria-hidden="true">
            <div class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-[#8b4513] to-[#d27b40] opacity-20 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem]"
                style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)">
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 mb-16">
                <div class="col-span-1 md:col-span-5 pr-0 md:pr-12">
                    <h3 class="text-4xl font-bold font-serif text-secondary mb-6 flex items-center gap-3">🍞 Roti & Rasa
                    </h3>
                    <p class="text-gray-400 mb-8 max-w-sm leading-relaxed text-lg">
                        Menyajikan roti artisan, pastry, dan kue kering segar setiap hari dengan bahan berkualitas
                        premium dan penuh cinta dari dapur kami.
                    </p>
                    <div class="flex space-x-5">
                        <a href="#"
                            class="w-12 h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary hover:border-primary hover:text-white transition-all hover:-translate-y-1 shadow-lg group">
                            <span class="group-hover:scale-110 transition-transform">IG</span>
                        </a>
                        <a href="#"
                            class="w-12 h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary hover:border-primary hover:text-white transition-all hover:-translate-y-1 shadow-lg group">
                            <span class="group-hover:scale-110 transition-transform">FB</span>
                        </a>
                        <a href="#"
                            class="w-12 h-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary hover:border-primary hover:text-white transition-all hover:-translate-y-1 shadow-lg group">
                            <span class="group-hover:scale-110 transition-transform">WA</span>
                        </a>
                    </div>
                </div>

                <div class="col-span-1 md:col-span-3">
                    <h4 class="text-lg font-bold mb-6 text-white tracking-wider uppercase text-sm">Tautan Cepat</h4>
                    <ul class="space-y-4 text-gray-400">
                        <li><a href="{{ route('menu') }}"
                                class="hover:text-primary transition-colors inline-flex items-center gap-2 group"><span
                                    class="w-1.5 h-1.5 rounded-full bg-gray-500 group-hover:bg-primary transition-colors"></span>
                                Menu Lengkap</a></li>
                        <li><a href="{{ route('custom-cake') }}"
                                class="hover:text-primary transition-colors inline-flex items-center gap-2 group"><span
                                    class="w-1.5 h-1.5 rounded-full bg-gray-500 group-hover:bg-primary transition-colors"></span>
                                Custom Cake</a></li>
                        <li><a href="{{ route('about') }}"
                                class="hover:text-primary transition-colors inline-flex items-center gap-2 group"><span
                                    class="w-1.5 h-1.5 rounded-full bg-gray-500 group-hover:bg-primary transition-colors"></span>
                                Cerita Kami</a></li>
                        <li><a href="{{ route('contact') }}"
                                class="hover:text-primary transition-colors inline-flex items-center gap-2 group"><span
                                    class="w-1.5 h-1.5 rounded-full bg-gray-500 group-hover:bg-primary transition-colors"></span>
                                Hubungi Kami</a></li>
                    </ul>
                </div>

                <div class="col-span-1 md:col-span-4">
                    <h4 class="text-lg font-bold mb-6 text-white tracking-wider uppercase text-sm">Newsletter</h4>
                    <p class="text-gray-400 mb-6 leading-relaxed">Dapatkan info promo dan roti terbaru dari kami
                        langsung ke inbox Anda.</p>
                    <form class="flex flex-col sm:flex-row gap-3">
                        <input type="email" placeholder="Email Anda"
                            class="flex-grow bg-white/5 border border-white/10 text-white placeholder-gray-500 px-5 py-3.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/50 transition-all">
                        <button type="button"
                            class="bg-primary text-secondary font-medium px-6 py-3.5 rounded-xl hover:bg-primary-light transition-colors shadow-lg shadow-primary/20">Berlangganan</button>
                    </form>
                </div>
            </div>

            <div
                class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} Roti & Rasa Bakery. Dibuat dengan cinta.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>