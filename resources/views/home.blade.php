@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="relative bg-primary overflow-hidden min-h-[90vh] flex items-center">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero.png') }}"
                onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'"
                alt="Freshly Baked artisan bread" class="w-full h-full object-cover opacity-60 mix-blend-overlay">
            <div class="absolute inset-0 bg-gradient-to-r from-primary-dark/95 via-primary-dark/80 to-transparent"></div>
        </div>
        <div
            class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32 flex flex-col items-start pt-32 lg:w-2/3">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white mb-8 animate-fade-in-up">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                <span class="text-sm font-medium tracking-wide">Dipanggang segar setiap pagi</span>
            </div>
            <h1 class="text-5xl md:text-7xl font-bold font-serif text-white mb-6 drop-shadow-lg tracking-tight leading-tight animate-fade-in-up"
                style="animation-delay: 0.1s;">
                Rasakan <span class="italic text-secondary">Kehangatan</span> di Setiap Gigitan
            </h1>
            <p class="mt-4 text-lg md:text-2xl text-secondary/90 max-w-2xl drop-shadow mb-10 font-light leading-relaxed animate-fade-in-up"
                style="animation-delay: 0.2s;">
                Menghadirkan kehangatan dari oven kami langsung ke meja Anda. Setiap gigitan adalah cerita rasa yang tak
                terlupakan, dibuat dengan resep otentik dan bahan premium.
            </p>
            <div class="mt-6 flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 animate-fade-in-up w-full sm:w-auto"
                style="animation-delay: 0.3s;">
                <a href="{{ route('menu') }}"
                    class="px-8 py-4 bg-secondary text-primary font-bold rounded-full hover:bg-white hover:-translate-y-1 transition-all shadow-xl shadow-secondary/10 text-lg text-center flex items-center justify-center gap-2 group">
                    Lihat Menu Kami
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3">
                        </path>
                    </svg>
                </a>
                <a href="{{ route('custom-cake') }}"
                    class="px-8 py-4 bg-white/10 backdrop-blur-md border border-white/30 text-white font-bold rounded-full hover:bg-white/20 hover:-translate-y-1 transition-all text-lg text-center shadow-lg">
                    Pesan Custom Cake
                </a>
            </div>
        </div>
    </div>

    <!-- Tentang Kami Singkat -->
    <section class="py-24 bg-surface relative overflow-hidden">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-primary/5 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-secondary blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="relative order-last lg:order-first">
                    <div
                        class="absolute inset-0 bg-gradient-to-tr from-primary/20 to-transparent rounded-3xl transform -rotate-3 scale-105">
                    </div>
                    <img src="{{ asset('images/about.png') }}"
                        onerror="this.src='https://images.unsplash.com/photo-1549931319-a545dcf3bc73?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'"
                        alt="Baker making bread" class="relative rounded-3xl shadow-2xl object-cover h-[500px] w-full">
                    <div
                        class="absolute -bottom-8 -right-8 bg-surface p-6 rounded-2xl shadow-xl animate-float border border-gray-100 hidden sm:block">
                        <div class="flex items-center gap-4 text-left">
                            <div class="w-14 h-14 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-2xl">4.9/5</p>
                                <p class="text-sm text-gray-500 font-medium">Rating Pelanggan</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-primary tracking-widest uppercase mb-3 flex items-center gap-4">
                        <span class="w-8 h-px bg-primary"></span> Kisah Roti & Rasa
                    </h2>
                    <h3 class="text-4xl md:text-5xl font-bold font-serif text-gray-900 mb-6 leading-tight">Tradisi Rasa
                        Dalam<br><span
                            class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-primary-light">Seni
                            Baking</span></h3>
                    <p class="text-lg text-gray-600 leading-relaxed font-light mb-8">
                        Dimulai dari dapur kecil di rumah, Roti & Rasa lahir dari kecintaan kami pada seni <i>baking</i>.
                        Kami percaya bahwa roti yang enak bermula dari bahan premium, ragi alami, dan proses pembuatan yang
                        sabar dan penuh cinta.
                    </p>
                    <ul class="space-y-4 mb-10">
                        <li class="flex items-center gap-4">
                            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">100% Bahan Alami & Premium</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Tanpa Pengawet Buatan</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <span class="text-gray-700 font-medium">Dipanggang Segar Setiap Hari</span>
                        </li>
                    </ul>
                    <a href="{{ route('about') }}"
                        class="inline-flex items-center px-8 py-4 bg-primary text-secondary font-medium rounded-full hover:bg-primary-dark hover:-translate-y-1 transition-all shadow-lg shadow-primary/30 group">
                        Pelajari Selengkapnya
                        <svg class="ml-2 w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Produk Unggulan -->
    <section class="py-24 bg-surface-muted relative border-y border-gray-100">
        <!-- Dekorasi background -->
        <div
            class="absolute inset-0 bg-[radial-gradient(#8b451315_1px,transparent_1px)] [background-size:20px_20px] opacity-50">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 md:mb-20">
                <h2 class="text-sm font-bold text-primary tracking-widest uppercase mb-3">Menu Kami</h2>
                <h3 class="text-4xl md:text-5xl font-bold font-serif text-gray-900 mb-6">Favorit <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-primary-light">Pelanggan</span>
                </h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Product 1 -->
                <div
                    class="bg-surface rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-primary/10 transition-all duration-300 group hover:-translate-y-2 border border-gray-100 flex flex-col">
                    <div class="h-64 overflow-hidden relative">
                        <img src="{{ asset('images/roti-tawar.png') }}"
                            onerror="this.src='https://images.unsplash.com/photo-1598373182133-52452f7691ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'"
                            alt="Roti Tawar Artisan"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div
                            class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-bold text-primary uppercase tracking-wider shadow-sm">
                            Artisan Bread</div>
                    </div>
                    <div class="p-8 text-center bg-white relative flex-grow flex flex-col justify-between">
                        <div
                            class="absolute -top-6 right-8 w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white shadow-lg transform group-hover:rotate-12 transition-transform shadow-primary/40">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2 font-serif">Roti Tawar Sourdough</h3>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2">Roti tawar artisan dengan ragi alami, tekstur
                                kenyal dan aroma khas.</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-primary mb-6">Rp 35.000</p>
                            <a href="https://wa.me/6281234567890?text=Halo%20saya%20mau%20pesan%20Roti%20Tawar%20Sourdough"
                                target="_blank"
                                class="block w-full py-3.5 bg-primary/10 text-primary font-bold rounded-xl hover:bg-primary hover:text-white transition-colors">
                                Pesan
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div
                    class="bg-surface rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-primary/10 transition-all duration-300 group hover:-translate-y-2 border border-gray-100 flex flex-col">
                    <div class="h-64 overflow-hidden relative">
                        <img src="{{ asset('images/croissant.png') }}"
                            onerror="this.src='https://images.unsplash.com/photo-1555507036-ab1f40ce88cb?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'"
                            alt="Butter Croissant"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div
                            class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-bold text-primary uppercase tracking-wider shadow-sm">
                            Pastry</div>
                    </div>
                    <div class="p-8 text-center bg-white relative flex-grow flex flex-col justify-between">
                        <div
                            class="absolute -top-6 right-8 w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white shadow-lg transform group-hover:rotate-12 transition-transform shadow-primary/40">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2 font-serif">Classic Butter Croissant</h3>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2">Croissant berlapis renyah di luar, super
                                buttery dan lembut di dalam.</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-primary mb-6">Rp 22.000</p>
                            <a href="https://wa.me/6281234567890?text=Halo%20saya%20mau%20pesan%20Classic%20Butter%20Croissant"
                                target="_blank"
                                class="block w-full py-3.5 bg-primary/10 text-primary font-bold rounded-xl hover:bg-primary hover:text-white transition-colors">
                                Pesan
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div
                    class="bg-surface rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-primary/10 transition-all duration-300 group hover:-translate-y-2 border border-gray-100 flex flex-col">
                    <div class="h-64 overflow-hidden relative">
                        <img src="{{ asset('images/kue-kering.png') }}"
                            onerror="this.src='https://images.unsplash.com/photo-1499636136210-6f4ee915583e?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'"
                            alt="Premium Nastar"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div
                            class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-bold text-primary uppercase tracking-wider shadow-sm">
                            Kue Kering</div>
                    </div>
                    <div class="p-8 text-center bg-white relative flex-grow flex flex-col justify-between">
                        <div
                            class="absolute -top-6 right-8 w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white shadow-lg transform group-hover:rotate-12 transition-transform shadow-primary/40">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2 font-serif">Premium Nastar</h3>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2">Kue klasik selai nanas segar resep keluarga,
                                renyah dan lumer.</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-primary mb-6">Rp 120.000 <span
                                    class="text-sm font-normal text-gray-500">/toples</span></p>
                            <a href="https://wa.me/6281234567890?text=Halo%20saya%20mau%20pesan%20Premium%20Nastar"
                                target="_blank"
                                class="block w-full py-3.5 bg-primary/10 text-primary font-bold rounded-xl hover:bg-primary hover:text-white transition-colors">
                                Pesan
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div
                    class="bg-surface rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-primary/10 transition-all duration-300 group hover:-translate-y-2 border border-gray-100 flex flex-col">
                    <div class="h-64 overflow-hidden relative">
                        <img src="{{ asset('images/birthday-cake.png') }}"
                            onerror="this.src='https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'"
                            alt="Chocolate Berries Cake"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div
                            class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-bold text-primary uppercase tracking-wider shadow-sm">
                            Birthday Cake</div>
                    </div>
                    <div class="p-8 text-center bg-white relative flex-grow flex flex-col justify-between">
                        <div
                            class="absolute -top-6 right-8 w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white shadow-lg transform group-hover:rotate-12 transition-transform shadow-primary/40">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2 font-serif">Choco Berries Cake</h3>
                            <p class="text-gray-500 text-sm mb-4 line-clamp-2">Sponge cake cokelat super lembut dengan
                                ganache lumer dan taburan mix berries.</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-primary mb-6">Mulai Rp 250k</p>
                            <a href="https://wa.me/6281234567890?text=Halo%20saya%20mau%20pesan%20Choco%20Berries%20Cake"
                                target="_blank"
                                class="block w-full py-3.5 bg-primary/10 text-primary font-bold rounded-xl hover:bg-primary hover:text-white transition-colors">
                                Pesan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-16 text-center">
                <a href="{{ route('menu') }}"
                    class="inline-flex items-center px-8 py-4 bg-white border-2 border-primary text-primary font-bold rounded-full hover:bg-primary hover:text-white hover:-translate-y-1 shadow-lg shadow-primary/10 transition-all group">
                    Jelajahi Semua Menu
                    <svg class="ml-2 w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3">
                        </path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Testimoni -->
    <section class="py-24 bg-surface relative overflow-hidden">
        <div class="absolute inset-0 bg-primary/5 clip-path-slant object-cover"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16 md:mb-20">
                <h2 class="text-sm font-bold text-primary tracking-widest uppercase mb-3 flex items-center justify-center gap-4">
                    <span class="w-8 h-px bg-primary"></span> Testimoni <span class="w-8 h-px bg-primary"></span>
                </h2>
                <h3 class="text-4xl md:text-5xl font-bold font-serif text-gray-900 mb-6">Cerita Pelanggan <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-primary-light">Kami</span></h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-10 rounded-3xl relative border border-gray-100 shadow-xl shadow-gray-200/50 hover:-translate-y-2 transition-transform duration-300">
                    <div class="text-primary/20 text-6xl absolute top-6 right-8 font-serif">"</div>
                    <div class="flex gap-1 text-amber-400 mb-6">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    </div>
                    <p class="text-gray-600 mb-8 relative z-10 text-lg leading-relaxed">
                        "Croissant-nya juara! Luarnya sangat renyah, tapi dalamnya lembut dan buttery banget. Cocok sekali
                        untuk teman ngopi di pagi hari."
                    </p>
                    <div class="flex items-center">
                        <img src="https://ui-avatars.com/api/?name=Andini&background=8b4513&color=fff" alt="Andini" class="w-14 h-14 rounded-full shadow-md object-cover border-2 border-white">
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900 font-serif">Andini</h4>
                            <p class="text-sm text-gray-500">Pekerja Kantoran</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-10 rounded-3xl relative border border-gray-100 shadow-xl shadow-gray-200/50 hover:-translate-y-2 transition-transform duration-300">
                    <div class="text-primary/20 text-6xl absolute top-6 right-8 font-serif">"</div>
                    <div class="flex gap-1 text-amber-400 mb-6">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    </div>
                    <p class="text-gray-600 mb-8 relative z-10 text-lg leading-relaxed">
                        "Roti tawarnya padat dan mengenyangkan. Anak-anak saya suka banget buat bekal sekolah. Tahan lama
                        walau tanpa pengawet."
                    </p>
                    <div class="flex items-center">
                        <img src="https://ui-avatars.com/api/?name=Budi&background=8b4513&color=fff" alt="Budi" class="w-14 h-14 rounded-full shadow-md object-cover border-2 border-white">
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900 font-serif">Budi</h4>
                            <p class="text-sm text-gray-500">Ayah 2 Anak</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-10 rounded-3xl relative border border-gray-100 shadow-xl shadow-gray-200/50 hover:-translate-y-2 transition-transform duration-300">
                    <div class="text-primary/20 text-6xl absolute top-6 right-8 font-serif">"</div>
                    <div class="flex gap-1 text-amber-400 mb-6">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                    </div>
                    <p class="text-gray-600 mb-8 relative z-10 text-lg leading-relaxed">
                        "Pesen custom birthday cake di sini, hasilnya di luar ekspektasi. Desainnya elegan, kuenya moist dan
                        gak terlalu manis."
                    </p>
                    <div class="flex items-center">
                        <img src="https://ui-avatars.com/api/?name=Citra&background=8b4513&color=fff" alt="Citra" class="w-14 h-14 rounded-full shadow-md object-cover border-2 border-white">
                        <div class="ml-4">
                            <h4 class="font-bold text-gray-900 font-serif">Citra</h4>
                            <p class="text-sm text-gray-500">Ibu Rumah Tangga</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lokasi & Jam Operasional -->
    <section class="py-24 bg-surface-muted relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-2xl shadow-gray-200/50 flex flex-col md:flex-row border border-gray-100">
                <div class="md:w-1/2 p-12 md:p-16 flex flex-col justify-center relative bg-gradient-to-br from-white to-secondary/30">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-full blur-2xl -mr-16 -mt-16"></div>

                    <h2 class="text-sm font-bold text-primary tracking-widest uppercase mb-2">Lokasi Kami</h2>
                    <h3 class="text-4xl font-bold font-serif text-gray-900 mb-10">Kunjungi <span class="italic font-light text-primary">Dapur</span> Kami</h3>

                    <div class="space-y-8 relative z-10">
                        <div class="flex items-start group">
                            <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center shrink-0 group-hover:bg-primary transition-colors duration-300">
                                <svg class="w-6 h-6 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-5">
                                <h4 class="text-lg font-bold text-gray-900 mb-1 font-serif">Alamat</h4>
                                <p class="text-gray-600 leading-relaxed">Jl. Roti Hangat No. 123,<br>Kebayoran Baru, Jakarta Selatan 12345</p>
                            </div>
                        </div>

                        <div class="flex items-start group">
                            <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center shrink-0 group-hover:bg-primary transition-colors duration-300">
                                <svg class="w-6 h-6 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-5">
                                <h4 class="text-lg font-bold text-gray-900 mb-1 font-serif">Jam Operasional</h4>
                                <p class="text-gray-600 leading-relaxed">Senin - Sabtu: 07:00 - 20:00<br>Minggu: 07:00 - 15:00</p>
                            </div>
                        </div>

                        <div class="flex items-start group">
                            <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center shrink-0 group-hover:bg-primary transition-colors duration-300">
                                <svg class="w-6 h-6 text-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div class="ml-5">
                                <h4 class="text-lg font-bold text-gray-900 mb-1 font-serif">Kontak</h4>
                                <p class="text-gray-600 leading-relaxed">WhatsApp: +62 812-3456-7890<br>Email: halo@rotirasa.com</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="md:w-1/2 min-h-[400px] bg-gray-200 relative">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1m3!1d126920.24037597148!2d106.74959146522301!3d-6.229746404781486!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x100c5e82dd4b820!2sJakarta%20Selatan%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1683907034024!5m2!1sid!2sid"
                        class="absolute inset-0 w-full h-full border-0 grayscale hover:grayscale-0 transition-all duration-700" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

@endsection