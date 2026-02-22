@extends('layouts.app')

@section('content')

    <!-- Header Menu -->
    <div class="bg-primary py-16 text-center text-secondary px-4">
        <h1 class="text-4xl md:text-5xl font-bold mb-4 drop-shadow-md">Menu Kami</h1>
        <p class="text-lg md:text-xl font-light max-w-2xl mx-auto opacity-90">
            Jelajahi pilihan roti artisan, kue kering, pastry, dan kue ulang tahun yang dipanggang segar setiap hari.
        </p>
    </div>

    <!-- Menu Section -->
    <section class="py-16 bg-surface" x-data="menuData">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Category Filter -->
            <div class="flex flex-wrap justify-center gap-4 mb-12">
                <template x-for="category in categories" :key="category.id">
                    <button @click="activeCategory = category.id"
                        :class="activeCategory === category.id ? 'bg-primary text-secondary ring-2 ring-primary ring-offset-2' : 'bg-secondary/50 text-primary border border-primary/20 hover:bg-secondary'"
                        class="px-6 py-3 rounded-full font-semibold transition-all shadow-sm" x-text="category.name">
                    </button>
                </template>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div
                        class="bg-surface rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all group border border-gray-100 flex flex-col h-full transform hover:-translate-y-1">
                        <div class="h-56 overflow-hidden relative">
                            <img :src="product.image" :alt="product.name"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-bold text-primary shadow"
                                x-text="getCategoryName(product.categoryId)"></div>
                        </div>

                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-xl font-bold text-gray-800 mb-2" x-text="product.name"></h3>
                            <p class="text-gray-600 text-sm mb-4 flex-grow font-light" x-text="product.description"></p>
                            <p class="text-primary font-bold text-lg mb-6" x-text="formatPrice(product.price)"></p>

                            <a :href="`https://wa.me/6281234567890?text=Halo%20saya%20mau%20pesan%20${encodeURIComponent(product.name)}`"
                                target="_blank"
                                class="w-full py-3 bg-secondary text-primary font-bold rounded-lg hover:bg-primary hover:text-white transition-colors flex items-center justify-center space-x-2 border border-primary/10">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.878-.788-1.471-1.761-1.644-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                                </svg>
                                <span>Pesan via WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </template>
            </div>

            <!-- No Products Fallback -->
            <div x-show="filteredProducts.length === 0" class="text-center py-20" style="display: none;">
                <p class="text-xl text-gray-500 font-light">Tidak ada produk di kategori ini.</p>
            </div>

        </div>
    </section>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('menuData', () => ({
                activeCategory: 'all',
                categories: [
                    { id: 'all', name: 'Semua Produk' },
                    { id: 'roti', name: 'Roti Tawar' },
                    { id: 'pastry', name: 'Pastry' },
                    { id: 'kue_kering', name: 'Kue Kering' },
                    { id: 'cake', name: 'Birthday Cake' },
                ],
                products: [
                    { id: 1, categoryId: 'roti', name: 'Roti Tawar Sourdough', description: 'Roti tawar artisan sehat, proses fermentasi alami, tekstur kenyal dan rasa sedikit asam khas sourdough.', price: 35000, image: '{{ asset("images/roti-tawar.png") }}' },
                    { id: 2, categoryId: 'roti', name: 'Roti Gandum Utuh', description: 'Roti kaya serat dibuat dengan gandum utuh premium, cocok untuk diet dan gaya hidup sehat.', price: 30000, image: '{{ asset("images/roti-tawar.png") }}' },
                    { id: 3, categoryId: 'pastry', name: 'Classic Butter Croissant', description: 'Croissant flaky dengan rongga sempurna, dibuat dengan full butter dari Prancis.', price: 22000, image: '{{ asset("images/croissant.png") }}' },
                    { id: 4, categoryId: 'pastry', name: 'Pain au Chocolat', description: 'Pastry renyah dengan isian cokelat hitam premium Belgia yang meleleh.', price: 25000, image: '{{ asset("images/croissant.png") }}' },
                    { id: 5, categoryId: 'kue_kering', name: 'Premium Nastar', description: 'Nastar klasik lumer di mulut dan selai nanas asli buatan sendiri tanpa pengawet.', price: 120000, image: '{{ asset("images/kue-kering.png") }}' },
                    { id: 6, categoryId: 'kue_kering', name: 'Kastengel Keju Edam', description: 'Kue kering gurih dan renyah dengan keju Edam kualitas terbaik.', price: 130000, image: '{{ asset("images/kue-kering.png") }}' },
                    { id: 7, categoryId: 'cake', name: 'Choco Berries Cake', description: 'Cake cokelat moist dengan lapisan ganache dan topping buah berry segar.', price: 250000, image: '{{ asset("images/birthday-cake.png") }}' },
                    { id: 8, categoryId: 'cake', name: 'Red Velvet Vanilla', description: 'Kue merah klasik dengan frosting cream cheese yang lembut.', price: 280000, image: '{{ asset("images/birthday-cake.png") }}' }
                ],
                get filteredProducts() {
                    if (this.activeCategory === 'all') {
                        return this.products;
                    }
                    return this.products.filter(p => p.categoryId === this.activeCategory);
                },
                getCategoryName(id) {
                    const cat = this.categories.find(c => c.id === id);
                    return cat ? cat.name : '';
                },
                formatPrice(price) {
                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(price);
                }
            }))
        })
    </script>

@endsection