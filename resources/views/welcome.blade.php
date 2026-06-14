<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hokee.id - Platform Akun Premium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .hero-pattern {
            background-color: #f59e0b;
            background-image: radial-gradient(#ea580c 1.5px, transparent 1.5px);
            background-size: 30px 30px;
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(234, 88, 12, 0.2), 0 8px 10px -6px rgba(234, 88, 12, 0.2);
            border-color: #ea580c;
        }
        .button-shadow {
            box-shadow: 4px 4px 0px 0px #9a3412;
        }
        .button-shadow:active {
            box-shadow: 0px 0px 0px 0px #9a3412;
            transform: translateY(4px) translateX(4px);
        }
    </style>
</head>
<body class="antialiased bg-yellow-50 text-gray-900 selection:bg-orange-500 selection:text-white">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-yellow-400 border-b-4 border-orange-600 top-0 shadow-lg shadow-orange-500/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-orange-600 flex items-center justify-center font-black text-white text-2xl border-2 border-white shadow-sm">
                        H
                    </div>
                    <span class="font-black text-2xl tracking-tight text-orange-900">Hokee<span class="text-white drop-shadow-sm">.id</span></span>
                </div>
                <div>
                    <a href="https://wa.me/6281234567890" target="_blank" class="px-6 py-2.5 rounded-xl bg-white text-orange-600 hover:bg-orange-50 border-2 border-orange-600 font-bold flex items-center gap-2 transition-colors button-shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
                            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
                        </svg>
                        Hubungi Admin
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 lg:pb-32 overflow-hidden bg-gradient-to-b from-yellow-400 via-amber-400 to-orange-500 border-b-8 border-orange-700">
        <!-- Abstract decorative shapes -->
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-white opacity-20 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-orange-600 opacity-40 blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="inline-block px-6 py-2 rounded-full bg-white/20 backdrop-blur-sm border border-white/40 text-orange-900 font-bold mb-8 shadow-sm">
                🎉 Pusat Akun Premium Terlengkap & Termurah
            </div>
            <h1 class="text-5xl md:text-7xl font-black tracking-tight mb-6 text-white drop-shadow-[0_4px_4px_rgba(234,88,12,0.5)]">
                Hiburan Tanpa Batas,<br>
                <span class="text-orange-900 drop-shadow-none">Harga Tetap Pas.</span>
            </h1>
            <p class="text-lg md:text-2xl text-orange-50 max-w-2xl mx-auto mb-12 font-medium drop-shadow-sm">
                Akses layanan streaming, alat desain, dan hiburan favorit Anda dengan diskon besar-besaran. 100% Aman & Bergaransi.
            </p>
            <div class="flex justify-center gap-4">
                <a href="#katalog" class="px-10 py-5 rounded-2xl bg-orange-900 text-white font-black text-xl transition-all border-2 border-orange-950 button-shadow">
                    LIHAT SEMUA KATALOG
                </a>
            </div>
        </div>
    </div>

    <!-- Features Strip -->
    <div class="bg-orange-100 border-b border-orange-200 py-6 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-8 md:gap-16 items-center text-orange-800 font-bold">
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    Proses Instan
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    100% Aman & Terpercaya
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Garansi Penuh
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Layanan 24/7
                </div>
            </div>
        </div>
    </div>

    <!-- Catalog Section -->
    <div id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
        @if($categories->isEmpty())
            <div class="text-center py-20 bg-white rounded-3xl border-4 border-orange-200 shadow-xl">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-yellow-100 mb-6 text-orange-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                </div>
                <h3 class="text-3xl font-black text-orange-900 mb-3">Wah, Katalognya Kosong!</h3>
                <p class="text-orange-700 font-medium text-lg">Admin belum menambahkan produk apapun ke dalam toko.</p>
            </div>
        @else
            @foreach($categories as $category)
                @if($category->products->count() > 0)
                    <div class="mb-24 relative">
                        <div class="flex items-center gap-6 mb-12">
                            <h2 class="text-4xl font-black text-orange-900 bg-yellow-200 px-6 py-2 rounded-2xl border-2 border-orange-400 inline-block">{{ $category->name }}</h2>
                            <div class="h-1 bg-orange-200 flex-grow rounded-full ml-4"></div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            @foreach($category->products as $product)
                                <div class="bg-white/90 border-2 border-white rounded-3xl p-6 card-hover flex flex-col h-full relative shadow-[0_8px_30px_rgb(234,88,12,0.12)]">
                                    
                                    @php
                                        $autoImage = null;
                                        if (!$product->image_path) {
                                            $firstWord = explode(' ', strtolower($product->name))[0];
                                            $firstWord = preg_replace('/[^a-z0-9]/', '', $firstWord);
                                            
                                            // AI/Smart Domain Mapping for popular services
                                            $domainMap = [
                                                'chatgpt' => 'openai.com',
                                                'gpt' => 'openai.com',
                                                'youtube' => 'youtube.com',
                                                'yt' => 'youtube.com',
                                                'prime' => 'primevideo.com',
                                                'disney' => 'disneyplus.com',
                                                'canva' => 'canva.com',
                                                'spotify' => 'spotify.com',
                                                'netflix' => 'netflix.com',
                                                'vidio' => 'vidio.com',
                                                'viu' => 'viu.com',
                                                'iqiyi' => 'iqiyi.com',
                                                'adobe' => 'adobe.com',
                                                'microsoft' => 'microsoft.com',
                                                'office' => 'microsoft.com'
                                            ];
                                            
                                            $domain = $domainMap[$firstWord] ?? ($firstWord . '.com');
                                            $autoImage = "https://www.google.com/s2/favicons?domain={$domain}&sz=128";
                                        }
                                    @endphp
                                    
                                    @if($product->image_path)
                                        <div class="h-52 rounded-2xl mb-6 overflow-hidden bg-white border-2 border-white shadow-sm flex items-center justify-center p-4">
                                            <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                                        </div>
                                    @else
                                        <div class="h-52 rounded-2xl mb-6 bg-yellow-100 border-2 border-orange-200 shadow-sm flex items-center justify-center overflow-hidden relative group">
                                            <!-- Fallback Text Background -->
                                            <div class="absolute inset-0 flex items-center justify-center text-orange-400 font-black text-2xl text-center px-4" style="z-index: 1;">
                                                <span class="opacity-30 uppercase tracking-widest break-words">{{ $product->name }}</span>
                                            </div>
                                            <!-- Auto Logo -->
                                            <img src="{{ $autoImage }}" alt="{{ $product->name }}" onerror="this.style.display='none'" class="w-24 h-24 object-contain relative transition-transform duration-500 group-hover:scale-110 drop-shadow-lg" style="z-index: 2;">
                                        </div>
                                    @endif
                                    
                                    <h3 class="text-2xl font-black text-gray-900 mb-3 drop-shadow-sm">{{ $product->name }}</h3>
                                    <p class="text-gray-600 font-medium mb-6 leading-relaxed line-clamp-2">{{ $product->description }}</p>
                                    
                                    @if($product->features && is_array($product->features))
                                        <div class="mb-8 bg-orange-50 p-4 rounded-2xl border border-orange-100">
                                            <p class="text-sm font-black text-orange-800 uppercase tracking-widest mb-3">Benefit Anda:</p>
                                            <ul class="space-y-3">
                                                @foreach($product->features as $feature)
                                                    <li class="flex items-start gap-3 text-sm font-semibold text-gray-800">
                                                        <div class="mt-0.5 rounded-full bg-orange-500 p-1 flex-shrink-0">
                                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 13l4 4L19 7"></path></svg>
                                                        </div>
                                                        {{ $feature }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    
                                    <div class="mt-auto pt-6 border-t-2 border-orange-100">
                                        <p class="text-sm font-black text-orange-800 uppercase tracking-widest mb-4">Pilih Paket:</p>
                                        <div class="flex flex-col gap-3">
                                            @forelse($product->variants as $variant)
                                                @php
                                                    $waMessage = "Halo Admin Hokee.id! 👋%0A%0ASaya tertarik untuk membeli produk berikut:%0A*Produk:* {$product->name}%0A*Paket:* {$variant->name}%0A*Kategori:* {$category->name}%0A*Harga:* Rp " . number_format($variant->price, 0, ',', '.') . "%0A%0AApakah stoknya masih tersedia?";
                                                @endphp
                                                <div class="flex flex-col gap-2 p-3 rounded-2xl border-2 border-white bg-white/60 hover:bg-white/90 transition-all duration-300 relative shadow-sm backdrop-blur-md">
                                                    <div class="flex items-center justify-between">
                                                        <div class="flex-grow pr-4">
                                                            <p class="font-bold text-gray-900">{{ $variant->name }}</p>
                                                            <p class="text-orange-600 font-black mb-1">Rp {{ number_format($variant->price, 0, ',', '.') }}</p>
                                                        </div>
                                                        <div class="flex items-center gap-2">
                                                            @if($variant->description)
                                                            <button onclick="showVariantInfo(this)" data-name="{{ $variant->name }}" data-desc="{{ $variant->description }}" class="w-10 h-10 rounded-lg bg-orange-200 hover:bg-orange-300 text-orange-800 flex items-center justify-center transition-colors shadow-sm" title="Informasi Paket">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-info-circle-fill" viewBox="0 0 16 16">
                                                                  <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                                                                </svg>
                                                            </button>
                                                            @endif
                                                            <a href="https://wa.me/6281234567890?text={{ $waMessage }}" target="_blank" class="px-4 py-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white font-bold transition-colors shadow-sm whitespace-nowrap">
                                                                Beli
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty
                                                <p class="text-gray-500 text-sm font-medium text-center italic py-2">Belum ada paket tersedia.</p>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        @endif
    </div>

    <!-- Footer -->
    <footer class="bg-orange-900 pt-16 pb-8 border-t-8 border-orange-500">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="inline-flex items-center gap-3 mb-8">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center font-black text-orange-900 text-xl border-2 border-orange-400">
                    H
                </div>
                <span class="font-black text-3xl tracking-tight text-white">Hokee<span class="text-orange-400">Store</span></span>
            </div>
            <p class="text-orange-200 text-lg font-medium mb-10 max-w-xl mx-auto">Toko akun langganan digital termurah, terlengkap, dan 100% bergaransi. Transaksi cepat dan aman.</p>
            <div class="border-t border-orange-800/50 pt-8 text-sm text-orange-400 font-bold tracking-wider">
                &copy; {{ date('Y') }} HOKEE.ID. ALL RIGHTS RESERVED.
            </div>
        </div>
    </footer>

    <!-- SweetAlert Script -->
    <script>
        function showVariantInfo(el) {
            var name = el.getAttribute('data-name');
            var description = el.getAttribute('data-desc');
            Swal.fire({
                title: 'Info: ' + name,
                html: '<div style="text-align: left; white-space: pre-line; line-height: 1.6; color: #4b5563;">' + description + '</div>',
                icon: 'info',
                iconColor: '#ea580c',
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#ea580c',
                customClass: {
                    popup: 'rounded-3xl border-4 border-orange-200 shadow-2xl',
                    title: 'font-black text-gray-900'
                }
            });
        }
    </script>
</body>
</html>
