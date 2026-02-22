@extends('layouts.app')

@section('content')

    <!-- Header Kontak -->
    <div class="bg-primary py-16 text-center text-secondary px-4">
        <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-md">Hubungi Kami</h1>
        <p class="text-lg md:text-xl font-light max-w-2xl mx-auto opacity-90">
            Kami selalu senang mendengar dari Anda. Pertanyaan, pesanan khusus, atau sekadar menyapa?
        </p>
    </div>

    <!-- Informasi & Form Konten -->
    <section class="py-20 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16">

                <!-- Info Kontak -->
                <div class="space-y-12">
                    <div>
                        <h2 class="text-3xl font-bold text-primary mb-2">Lokasi & Waktu Operasional</h2>
                        <div class="w-16 h-1 bg-primary mb-8 rounded"></div>

                        <div class="bg-secondary/20 p-8 rounded-2xl border border-secondary shadow-sm">
                            <div class="flex items-start mb-6">
                                <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-bold text-xl text-gray-800 mb-1">Kunjungi Toko Kami</h4>
                                    <p class="text-gray-600 font-light">Jl. Roti Hangat No. 123,<br>Kebayoran Baru, Jakarta
                                        Selatan 12345</p>
                                </div>
                            </div>

                            <div class="flex items-start mb-6">
                                <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-bold text-xl text-gray-800 mb-1">Jam Buka</h4>
                                    <p class="text-gray-600 font-light">
                                        <span class="block"><strong>Senin - Sabtu:</strong> 07:00 - 20:00 WIB</span>
                                        <span class="block"><strong>Minggu & Libur Nasional:</strong> 07:00 - 15:00
                                            WIB</span>
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="w-12 h-12 bg-primary/10 rounded-full flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-bold text-xl text-gray-800 mb-1">Kontak Langsung</h4>
                                    <p class="text-gray-600 font-light mb-2">Email: <a href="mailto:halo@rotirasa.com"
                                            class="text-primary hover:underline">halo@rotirasa.com</a></p>
                                    <a href="https://wa.me/6281234567890" target="_blank"
                                        class="inline-flex items-center text-green-600 hover:text-green-700 font-bold bg-green-50 px-4 py-2 rounded-lg transition-colors border border-green-200">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.878-.788-1.471-1.761-1.644-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                        </svg>
                                        Chat via WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Kontak -->
                <div>
                    <h2 class="text-3xl font-bold text-primary mb-2">Tinggalkan Pesan</h2>
                    <div class="w-16 h-1 bg-primary mb-8 rounded"></div>

                    <div class="bg-surface rounded-2xl shadow-xl border border-gray-100 p-8 md:p-10">
                        <form action="#" method="POST" class="space-y-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                                <input type="text" id="name" name="name"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary focus:border-primary transition-colors outline-none"
                                    placeholder="Masukkan nama Anda" required>
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
                                <input type="email" id="email" name="email"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary focus:border-primary transition-colors outline-none"
                                    placeholder="Masukkan email Anda" required>
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Pesan Anda</label>
                                <textarea id="message" name="message" rows="5"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary focus:border-primary transition-colors outline-none resize-none"
                                    placeholder="Bagaimana kami bisa membantu?" required></textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-primary text-secondary font-bold py-4 rounded-lg hover:bg-primary-light transition-colors text-lg shadow-md hover:-translate-y-1 transform">
                                Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Peta Google -->
    <section class="h-[500px] w-full mt-10">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1m3!1d126920.24037597148!2d106.74959146522301!3d-6.229746404781486!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x100c5e82dd4b820!2sJakarta%20Selatan%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1683907034024!5m2!1sid!2sid"
            class="w-full h-full border-0 grayscale hover:grayscale-0 transition duration-700" allowfullscreen=""
            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>

@endsection