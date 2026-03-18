@extends('layouts.prototype', ['title' => 'HypeFly India | All Products'])

@section('content')
    <div class="mx-auto max-w-[1440px] px-4 lg:px-8 py-8">
        <!-- Breadcrumb & Header -->
        <section class="mb-8">
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-neutral-500 mb-4">
                <a href="{{ route('home') }}" class="hover:text-black transition">Home</a>
                <span>/</span>
                <span class="text-black">Sneakers</span>
            </div>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <h1 class="text-3xl md:text-4xl font-black uppercase tracking-tight text-neutral-900">Sneakers</h1>
                <div class="flex items-center gap-4 text-xs font-bold uppercase tracking-widest text-neutral-500">
                    <span>2,358 products</span>
                    <button type="button" class="flex items-center gap-2 border-b border-black text-black pb-0.5 hover:text-neutral-500 hover:border-neutral-500 transition">
                        Sort: Featured <span class="text-[10px]">▾</span>
                    </button>
                </div>
            </div>
        </section>

        <section class="flex flex-col lg:flex-row gap-10">
            <!-- Sidebar Filters -->
            <aside class="w-full lg:w-64 flex-shrink-0 space-y-8">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest mb-4 border-b border-neutral-200 pb-2">Categories</h3>
                    <div class="space-y-3 text-sm text-neutral-600 font-medium">
                        <label class="flex items-center gap-3 cursor-pointer group"><input type="checkbox" class="accent-black w-4 h-4 cursor-pointer" checked> <span class="group-hover:text-black transition">All Sneakers</span></label>
                        <label class="flex items-center gap-3 cursor-pointer group"><input type="checkbox" class="accent-black w-4 h-4 cursor-pointer"> <span class="group-hover:text-black transition">Air Jordan</span></label>
                        <label class="flex items-center gap-3 cursor-pointer group"><input type="checkbox" class="accent-black w-4 h-4 cursor-pointer"> <span class="group-hover:text-black transition">Nike Dunks</span></label>
                        <label class="flex items-center gap-3 cursor-pointer group"><input type="checkbox" class="accent-black w-4 h-4 cursor-pointer"> <span class="group-hover:text-black transition">Yeezy</span></label>
                        <label class="flex items-center gap-3 cursor-pointer group"><input type="checkbox" class="accent-black w-4 h-4 cursor-pointer"> <span class="group-hover:text-black transition">New Balance</span></label>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest mb-4 border-b border-neutral-200 pb-2">Size</h3>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach (['UK 6', 'UK 7', 'UK 8', 'UK 9', 'UK 10', 'UK 11', 'UK 12'] as $size)
                            <button type="button" class="border border-neutral-300 py-2 text-xs font-semibold text-neutral-600 hover:border-black hover:text-black transition">{{ $size }}</button>
                        @endforeach
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-widest mb-4 border-b border-neutral-200 pb-2">Price</h3>
                    <input type="range" min="5000" max="75000" value="32000" class="w-full accent-black">
                    <div class="mt-3 flex justify-between text-xs font-bold text-neutral-600">
                        <span>₹5,000</span>
                        <span>₹75,000</span>
                    </div>
                </div>
            </aside>

            <!-- Product Grid -->
            <div class="flex-grow grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-4 gap-y-10">
                @foreach ([
                    ['Air Jordan 1 High OG "Lost & Found"', '₹24,999', '₹29,999', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=500&q=80', 'Sale'],
                    ['Yeezy Boost 350 V2 "Bone"', '₹22,499', '₹28,999', 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=500&q=80', 'Instant Ship'],
                    ['Nike Dunk Low Retro "Panda"', '₹15,999', '₹19,999', 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=500&q=80', 'Trending'],
                    ['New Balance 2002R "Protection Pack"', '₹14,999', '₹18,499', 'https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?auto=format&fit=crop&w=500&q=80', 'Sale'],
                    ['Air Jordan 4 Retro "Military Black"', '₹39,999', '₹45,999', 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=500&q=80', null],
                    ['Nike SB Dunk Low "Travis Scott"', '₹28,999', '₹34,999', 'https://images.unsplash.com/photo-1605034313761-73ea4a0cfbf3?auto=format&fit=crop&w=500&q=80', 'Sale'],
                    ['Adidas Samba OG "White Black"', '₹11,499', '₹14,999', 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=500&q=80', 'Instant Ship'],
                    ['New Balance 550 "White Grey"', '₹12,999', '₹16,999', 'https://images.unsplash.com/photo-1514996937319-344454492b37?auto=format&fit=crop&w=500&q=80', null],
                    ['Asics Gel-Kayano 14 "Cream Black"', '₹16,499', '₹20,999', 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=500&q=80', 'Sale'],
                    ['Air Jordan 1 Low "Travis Scott Reverse Mocha"', '₹93,999', '₹105,999', 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=500&q=80', 'Trending'],
                    ['Nike Zoom Fly 6 Black Smoke', '₹24,999', null, 'https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?auto=format&fit=crop&w=900&q=80', null],
                    ['On Running Cloudpulse', '₹27,999', null, 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=900&q=80', null],
                ] as $sneaker)
                    <a href="{{ route('product.detail') }}" class="group relative flex flex-col text-left">
                        <div class="relative mb-4 bg-[#f6f6f6] p-6 rounded-md aspect-square flex items-center justify-center overflow-hidden">
                            @if($sneaker[4])
                                <span class="absolute top-3 left-3 bg-white border border-neutral-200 text-black text-[10px] font-bold uppercase tracking-widest px-2 py-1 z-10">{{ $sneaker[4] }}</span>
                            @endif
                            <img src="{{ $sneaker[3] }}" alt="{{ $sneaker[0] }}" class="w-full h-full object-contain mix-blend-multiply transition-transform duration-700 group-hover:scale-110">
                        </div>
                        <h3 class="text-[13px] font-semibold text-neutral-800 leading-snug mb-1 group-hover:text-black transition line-clamp-2 h-[38px]">{{ $sneaker[0] }}</h3>
                        <div class="flex items-center gap-2 mt-auto pt-2">
                            <span class="text-sm font-bold text-black">{{ $sneaker[1] }}</span>
                            @if($sneaker[2])
                                <span class="text-xs text-neutral-400 line-through">{{ $sneaker[2] }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Pagination -->
        <div class="flex justify-center mt-16 mb-8">
            <nav class="flex items-center gap-2">
                <button class="w-10 h-10 border border-neutral-300 flex items-center justify-center hover:border-black transition opacity-50 cursor-not-allowed">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                </button>
                <button class="w-10 h-10 border border-black bg-black text-white flex items-center justify-center text-sm font-bold">1</button>
                <button class="w-10 h-10 border border-neutral-300 text-neutral-600 flex items-center justify-center text-sm font-bold hover:border-black hover:text-black transition">2</button>
                <button class="w-10 h-10 border border-neutral-300 text-neutral-600 flex items-center justify-center text-sm font-bold hover:border-black hover:text-black transition">3</button>
                <span class="px-2 text-neutral-400">...</span>
                <button class="w-10 h-10 border border-neutral-300 flex items-center justify-center hover:border-black transition">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
            </nav>
        </div>
    </div>
@endsection
