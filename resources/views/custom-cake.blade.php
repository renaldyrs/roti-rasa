@extends('layouts.app')

@section('content')

    <!-- Header Custom Cake -->
    <div class="bg-primary py-16 text-center text-secondary px-4 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-[url('{{ asset('images/birthday-cake.png') }}')] bg-cover bg-center">
        </div>
        <div class="relative z-10">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-md">Wujudkan Kue Impian Anda</h1>
            <p class="text-lg md:text-xl font-light max-w-2xl mx-auto opacity-90 drop-shadow">
                Desain custom cake untuk setiap momen spesial Anda. Dari ulang tahun hingga pernikahan.
            </p>
        </div>
    </div>

    <section class="py-20 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Panduan & Form -->
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-16">

                <!-- Panduan Order -->
                <div class="lg:col-span-2">
                    <h2 class="text-3xl font-bold text-primary mb-2">Cara Memesan</h2>
                    <div class="w-16 h-1 bg-primary mb-8 rounded"></div>

                    <div
                        class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-primary/30 before:to-transparent">

                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-primary bg-secondary text-primary font-bold shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                                1
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                                <h4 class="font-bold text-lg mb-1">Isi Detail Pesanan</h4>
                                <p class="text-gray-600 text-sm font-light">Lengkapi form di samping dengan spesifikasi kue
                                    dan tanggal acara Anda.</p>
                            </div>
                        </div>

                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-primary bg-secondary text-primary font-bold shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                                2
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                                <h4 class="font-bold text-lg mb-1">Konsultasi Desain</h4>
                                <p class="text-gray-600 text-sm font-light">Kami akan membalas via WhatsApp untuk membahas
                                    desain, rasa, dan harga.</p>
                            </div>
                        </div>

                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-primary bg-secondary text-primary font-bold shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                                3
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                                <h4 class="font-bold text-lg mb-1">Down Payment (DP)</h4>
                                <p class="text-gray-600 text-sm font-light">Lakukan pembayaran DP minimal 50% untuk mengunci
                                    jadwal produksi.</p>
                            </div>
                        </div>

                        <div
                            class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                            <div
                                class="flex items-center justify-center w-10 h-10 rounded-full border border-primary bg-secondary text-primary font-bold shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10">
                                4
                            </div>
                            <div
                                class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                                <h4 class="font-bold text-lg mb-1">Kue Siap!</h4>
                                <p class="text-gray-600 text-sm font-light">Kue dapat diambil di toko atau dikirim
                                    menggunakan kurir mobil instan.</p>
                            </div>
                        </div>

                    </div>

                    <div class="mt-12 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
                        <p class="text-sm text-yellow-800">
                            <strong>Perhatian:</strong> Pemesanan Custom Cake minimal <strong>H-7</strong> sebelum hari H
                            untuk memastikan ketersediaan jadwal dan kesempurnaan detail dekorasi.
                        </p>
                    </div>
                </div>

                <!-- Form Pemesanan (Alpine JS for WhatsApp integration) -->
                <div class="lg:col-span-3" x-data="{
                    nama: '',
                    jenis: 'Sponge Cake',
                    ukuran: 'Diameter 16cm (4-6 Porsi)',
                    tema: '',
                    tanggal: '',
                    pesan: '',
                    kirimWa() {
                        const text = `Halo Admin Roti & Rasa!%0ASaya ingin memesan Custom Cake dengan detail:%0A%0ANama: ${this.nama}%0AJenis Kue: ${this.jenis}%0AUkuran: ${this.ukuran}%0ATema/Warna: ${this.tema}%0ATanggal Diambil: ${this.tanggal}%0ACatatan: ${this.pesan}%0A%0AMohon info ketersediaan slot dan harganya ya. Terima kasih!`;
                        window.open(`https://wa.me/6281234567890?text=${text}`, '_blank');
                    }
                }">
                    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 md:p-10">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">Form Inquiry Custom Cake</h3>

                        <form @submit.prevent="kirimWa" class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pemesan</label>
                                    <input type="text" x-model="nama" required
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Dibutuhkan</label>
                                    <input type="date" x-model="tanggal" required
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary focus:border-primary outline-none text-gray-700">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Rasa / Jenis Kue</label>
                                    <select x-model="jenis"
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white text-gray-700 appearance-none">
                                        <option>Sponge Cake Vanilla</option>
                                        <option>Chocolate Fudge Cake</option>
                                        <option>Red Velvet</option>
                                        <option>Lapis Surabaya Premium</option>
                                        <option>Matcha Opera</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Ukuran</label>
                                    <select x-model="ukuran"
                                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-white text-gray-700 appearance-none">
                                        <option>Diameter 16cm (4-6 Porsi)</option>
                                        <option>Diameter 20cm (8-12 Porsi)</option>
                                        <option>Diameter 24cm (15-20 Porsi)</option>
                                        <option>Tingkat 2 (Size Custom)</option>
                                        <option>Kotak 20x20cm</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tema & Warna (contoh: Tema
                                    Spiderman, Warna Merah Biru)</label>
                                <input type="text" x-model="tema" required placeholder="Jelaskan secara singkat"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary focus:border-primary outline-none">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan Tambahan & Tulisan di
                                    Kue</label>
                                <textarea x-model="pesan" rows="3"
                                    placeholder="Contoh: 'Happy Birthday Budi'. Jangan terlalu manis ya."
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-primary focus:border-primary outline-none resize-none"></textarea>
                            </div>

                            <button type="submit"
                                class="w-full bg-[#25D366] text-white font-bold py-4 rounded-lg hover:bg-[#128C7E] transition-colors text-lg shadow-md hover:-translate-y-1 transform flex items-center justify-center gap-2">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.878-.788-1.471-1.761-1.644-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                </svg>
                                Kirim Detail ke WhatsApp
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Galeri -->
    <section class="py-20 bg-secondary/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-primary mb-4">Galeri Inspirasi</h2>
                <div class="w-16 h-1 bg-primary mx-auto rounded"></div>
                <p class="mt-4 text-gray-600 font-light max-w-2xl mx-auto">Beberapa karya custom cake favorit pilihan
                    pelanggan kami.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <div class="rounded-2xl overflow-hidden shadow-sm group relative aspect-square">
                    <img src="{{ asset('images/birthday-cake.png') }}"
                        class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent opacity-0 group-hover:opacity-100 transition duration-500 flex items-end p-6">
                        <h3 class="text-white font-bold text-lg">Rustic Choco Berries</h3>
                    </div>
                </div>
                <div class="rounded-2xl overflow-hidden shadow-sm group relative aspect-square">
                    <img src="{{ asset('images/hero.png') }}"
                        class="w-full h-full object-cover group-hover:scale-110 transition duration-700 hue-rotate-15">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent opacity-0 group-hover:opacity-100 transition duration-500 flex items-end p-6">
                        <h3 class="text-white font-bold text-lg">Vintage Floral Vanilla</h3>
                    </div>
                </div>
                <div class="rounded-2xl overflow-hidden shadow-sm group relative aspect-square md:hidden lg:block">
                    <img src="{{ asset('images/birthday-cake.png') }}" style="filter: sepia(0.3) hue-rotate(-20deg);"
                        class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent opacity-0 group-hover:opacity-100 transition duration-500 flex items-end p-6">
                        <h3 class="text-white font-bold text-lg">Minimalist Korean Style</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection