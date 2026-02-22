@extends('layouts.app')

@section('content')

    <!-- Header Tentang Kami -->
    <div class="bg-primary py-16 text-center text-secondary px-4">
        <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-md">Cerita Kami</h1>
        <p class="text-lg md:text-xl font-light max-w-2xl mx-auto opacity-90">
            Menghidupkan kembali seni <i>baking</i> artisan dari dapur kami ke meja Anda.
        </p>
    </div>

    <!-- Cerita Perjalanan -->
    <section class="py-20 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center gap-12">
                <div class="md:w-1/2">
                    <img src="{{ asset('images/hero.png') }}" alt="Perjalanan Roti & Rasa"
                        class="rounded-3xl shadow-xl border border-gray-100 object-cover w-full h-[500px]">
                </div>
                <div class="md:w-1/2">
                    <h2 class="text-3xl font-bold text-primary mb-6">Dari Dapur Keluarga, Untuk Keluarga Anda.</h2>
                    <div class="w-16 h-1 bg-primary mb-6 rounded"></div>
                    <p class="text-gray-700 leading-relaxed font-light mb-4">
                        Roti & Rasa didirikan pada tahun 2020 saat pandemi mengajarkan kami untuk kembali menghargai hal-hal
                        kecil, termasuk aroma roti segar di pagi hari.
                        Berawal dari resep turun-temurun nenek, kami mulai membagikan hasil panggangan kami kepada tetangga
                        dan kerabat terdekat.
                    </p>
                    <p class="text-gray-700 leading-relaxed font-light mb-4">
                        Respons hangat dari mereka menginspirasi kami untuk mendirikan bakery kecil ini.
                        Visi kami sederhana: menyajikan roti artisan sehat tanpa pengawet, dibuat setiap hari sebelum fajar,
                        yang akan membawa senyum bagi setiap keluarga sebelum memulai aktivitas mereka.
                    </p>
                    <p class="text-gray-700 leading-relaxed font-light">
                        Kini, setelah melayani ribuan pelanggan selama bertahun-tahun, komitmen kami tetap sama.
                        <i>Handmade with care, baked with love</i>.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Nilai Brand -->
    <section class="py-20 bg-secondary/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-primary mb-4">Nilai-Nilai Kami</h2>
                <div class="w-16 h-1 bg-primary mx-auto rounded"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div
                    class="text-center p-8 bg-surface rounded-2xl shadow-sm border border-secondary/50 hover:-translate-y-2 transition-transform">
                    <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Bahan Berkualitas</h3>
                    <p class="text-gray-600 font-light">Hanya gandum pilihan, mentega asli, dan telur organik yang masuk ke
                        adonan kami.</p>
                </div>

                <div
                    class="text-center p-8 bg-surface rounded-2xl shadow-sm border border-secondary/50 hover:-translate-y-2 transition-transform">
                    <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Fresh Setiap Hari</h3>
                    <p class="text-gray-600 font-light">Kami memanggang setiap dini hari. Anda hanya akan menerima roti
                        segar hari ini, bukan kemarin.</p>
                </div>

                <div
                    class="text-center p-8 bg-surface rounded-2xl shadow-sm border border-secondary/50 hover:-translate-y-2 transition-transform">
                    <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Dibuat dengan Cinta</h3>
                    <p class="text-gray-600 font-light">Tanpa bahan kimia dan pengawet. Kami tidak membuat kue yang tidak
                        akan kami hidangkan untuk keluarga kami sendiri.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tim / Sertifikasi -->
    <section class="py-20 bg-surface border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">

                <div>
                    <h2 class="text-3xl font-bold text-primary mb-6">Sertifikasi & Penghargaan</h2>
                    <div class="w-16 h-1 bg-primary mb-8 rounded"></div>
                    <div class="space-y-6">
                        <div class="flex items-center gap-4 bg-secondary/20 p-4 rounded-xl border border-secondary">
                            <div
                                class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow font-bold text-green-600 text-lg border-2 border-green-500">
                                HALAL</div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-lg">Sertifikat Halal MUI</h4>
                                <p class="text-sm text-gray-600">Semua produk kami 100% Halal terjamin.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 bg-secondary/20 p-4 rounded-xl border border-secondary">
                            <div
                                class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow font-bold text-yellow-500 text-2xl border-2 border-yellow-400">
                                ★</div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-lg">Local Choice Award 2024</h4>
                                <p class="text-sm text-gray-600">Terpilih sebagai Bakery Keluarga Favorit.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-primary p-12 rounded-3xl text-secondary text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-bl-full"></div>
                    <div class="absolute bottom-0 left-0 w-32 h-32 bg-white/10 rounded-tr-full"></div>

                    <h2 class="text-3xl font-bold mb-4 relative z-10">Kenali Kepala Baker Kami</h2>
                    <div
                        class="w-24 h-24 bg-surface rounded-full mx-auto mb-6 flex items-center justify-center text-4xl shadow-inner relative z-10 border-4 border-primary">
                        👩‍🍳
                    </div>
                    <h3 class="text-2xl font-bold mb-2 relative z-10">Chef Risa R.</h3>
                    <p class="font-light italic opacity-90 relative z-10 leading-relaxed">
                        Lebih dari 15 tahun pengalaman di patisserie Prancis, dan kini kembali ke tanah air untuk membawa
                        sentuhan artisan yang dipadukan dengan cita rasa lokal.
                    </p>
                </div>

            </div>
        </div>
    </section>

@endsection