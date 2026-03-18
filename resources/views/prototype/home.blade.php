@extends('layouts.prototype', ['title' => 'HypeFly India | Premium Sneakers & Streetwear'])

@section('content')
    <!-- Hero Banner -->
    <section class="relative w-full h-[60vh] md:h-[80vh] bg-neutral-900 overflow-hidden cursor-pointer group">
        <img src="https://images.unsplash.com/photo-1603808033192-082d6919d3e1?auto=format&fit=crop&w=2000&q=80" alt="Mystery Box Hero Banner" class="absolute inset-0 h-full w-full object-cover opacity-80 transition-transform duration-[2s] group-hover:scale-105">
        <div class="absolute inset-0 bg-black/30"></div>
        <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
            <h1 class="text-5xl md:text-8xl font-black uppercase tracking-tighter text-white drop-shadow-lg mb-4 italic font-['Space_Grotesk']">MYSTERY BOX</h1>
            <p class="text-sm md:text-lg font-bold uppercase tracking-[0.2em] text-white drop-shadow-md mb-8">Unbox The Hype</p>
            <a href="{{ route('products') }}" class="inline-flex items-center justify-center bg-white text-black px-10 py-4 text-[13px] font-bold uppercase tracking-[0.15em] transition hover:bg-neutral-200">
                Shop Now
            </a>
        </div>
    </section>

    <!-- Brands Banner (Horizontal Scrolling / Logos) -->
    <div class="w-full bg-[#f8f8f8] border-b border-neutral-200 py-6 overflow-hidden">
        <div class="flex flex-nowrap items-center justify-center gap-12 md:gap-24 opacity-60">
            <span class="text-xl md:text-2xl font-black italic tracking-tighter">NIKE</span>
            <span class="text-xl md:text-2xl font-black italic tracking-tighter">JORDAN</span>
            <span class="text-xl md:text-2xl font-black italic tracking-tighter">YEEZY</span>
            <span class="text-xl md:text-2xl font-black italic tracking-tighter">NEW BALANCE</span>
            <span class="text-xl md:text-2xl font-black italic tracking-tighter">SUPREME</span>
        </div>
    </div>

    <div class="mx-auto max-w-[1440px] px-4 lg:px-8 mt-16">
        <section class="mb-16">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xl md:text-2xl font-bold uppercase tracking-[0.15em] text-neutral-900">Sneakers</h2>
                <a href="{{ route('products') }}" class="text-xs font-bold uppercase tracking-widest text-neutral-500 hover:text-black transition border-b border-transparent hover:border-black">View All</a>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-x-4 gap-y-10">
                @foreach ([
                    ['Air Jordan 1 High OG', '₹24,999', '₹29,999', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=500&q=80', 'Sale'],
                    ['Yeezy Boost 350 V2', '₹22,499', '₹28,999', 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=500&q=80', 'Instant Ship'],
                    ['Nike Dunk Low Retro', '₹15,999', '₹19,999', 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=500&q=80', 'Trending'],
                    ['New Balance 2002R', '₹14,999', '₹18,499', 'https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?auto=format&fit=crop&w=500&q=80', 'Sale'],
                    ['Air Jordan 4 Retro', '₹39,999', '₹45,999', 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=500&q=80', null],
                    ['Nike SB Dunk Low', '₹28,999', '₹34,999', 'https://images.unsplash.com/photo-1605034313761-73ea4a0cfbf3?auto=format&fit=crop&w=500&q=80', 'Sale'],
                    ['Adidas Samba OG', '₹11,499', '₹14,999', 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=500&q=80', 'Instant Ship'],
                    ['New Balance 550', '₹12,999', '₹16,999', 'https://images.unsplash.com/photo-1514996937319-344454492b37?auto=format&fit=crop&w=500&q=80', null],
                    ['Asics Gel-Kayano 14', '₹16,499', '₹20,999', 'https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=500&q=80', 'Sale'],
                    ['Air Jordan 1 Low', '₹13,999', '₹17,999', 'https://images.unsplash.com/photo-1549298916-b41d501d3772?auto=format&fit=crop&w=500&q=80', 'Trending'],
                ] as $sneaker)
                    <a href="{{ route('product.detail') }}" class="group relative flex flex-col text-left">
                        <div class="relative mb-4 bg-[#f6f6f6] p-6 rounded-md aspect-square flex items-center justify-center overflow-hidden">
                            @if($sneaker[4])
                                <span class="absolute top-3 left-3 bg-white border border-neutral-200 text-black text-[10px] font-bold uppercase tracking-widest px-2 py-1 z-10">{{ $sneaker[4] }}</span>
                            @endif
                            <img src="{{ $sneaker[3] }}" alt="{{ $sneaker[0] }}" class="w-full h-full object-contain mix-blend-multiply transition-transform duration-700 group-hover:scale-110">
                        </div>
                        <h3 class="text-[13px] font-semibold text-neutral-800 leading-snug mb-1 group-hover:text-black transition">{{ $sneaker[0] }}</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-black">{{ $sneaker[1] }}</span>
                            <span class="text-xs text-neutral-400 line-through">{{ $sneaker[2] }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="mt-20 mb-16">
            <div class="mb-10 text-center">
                <h2 class="text-2xl md:text-3xl font-bold uppercase tracking-[0.15em] text-neutral-900">Shop By Category</h2>
            </div>
            <div class="flex flex-nowrap overflow-x-auto gap-6 text-center hide-scrollbar pb-4 lg:justify-center">
                @foreach([
                    ['Air Jordan 1', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=150&q=80'],
                    ['Yeezy', 'https://images.unsplash.com/photo-1605034313761-73ea4a0cfbf3?auto=format&fit=crop&w=150&q=80'],
                    ['Nike Dunks', 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=150&q=80'],
                    ['New Balance', 'https://images.unsplash.com/photo-1514996937319-344454492b37?auto=format&fit=crop&w=150&q=80'],
                    ['Streetwear', 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=150&q=80'],
                    ['Accessories', 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?auto=format&fit=crop&w=150&q=80']
                ] as $category)
                    <a href="{{ route('products') }}" class="group flex flex-col items-center gap-4 flex-none w-28 md:w-36">
                        <div class="w-24 h-24 md:w-32 md:h-32 rounded-full bg-[#f6f6f6] flex items-center justify-center overflow-hidden transition-all duration-300 group-hover:shadow-lg border border-transparent group-hover:border-neutral-200">
                            <img src="{{ $category[1] }}" alt="{{ $category[0] }}" class="w-2/3 h-2/3 object-contain mix-blend-multiply transition-transform duration-500 group-hover:scale-110">
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider text-neutral-800 group-hover:text-black">{{ $category[0] }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>

    <section class="w-full bg-[#7a90b4] py-16 text-center text-white relative overflow-hidden">
        <div class="relative z-10 max-w-4xl mx-auto px-4">
            <div class="mb-4 inline-block border border-white/30 px-6 py-2 text-sm font-bold tracking-[0.2em] uppercase bg-white/10 backdrop-blur-sm">HypeFly</div>
            <h2 class="text-xl md:text-3xl font-bold uppercase tracking-[0.2em] mb-12">The Largest Collection of Running Shoes</h2>
            
            <div class="flex justify-center items-end gap-0 md:gap-4 h-48 md:h-64 mb-8">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=400&q=80" alt="Shoe 1" class="w-1/4 object-contain drop-shadow-2xl mix-blend-multiply translate-y-4 -rotate-6">
                <img src="https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=400&q=80" alt="Shoe 2" class="w-1/4 object-contain drop-shadow-2xl mix-blend-multiply z-10 scale-110">
                <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=400&q=80" alt="Shoe 3" class="w-1/4 object-contain drop-shadow-2xl mix-blend-multiply z-20 scale-125 -translate-y-4">
                <img src="https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?auto=format&fit=crop&w=400&q=80" alt="Shoe 4" class="w-1/4 object-contain drop-shadow-2xl mix-blend-multiply z-10 rotate-6">
            </div>
            
            <a href="{{ route('products') }}" class="inline-block bg-white text-black px-10 py-3 text-xs font-bold uppercase tracking-[0.15em] transition hover:bg-neutral-200">Shop Now</a>
        </div>
    </section>

    <div class="mx-auto max-w-[1440px] px-4 lg:px-8 mt-16">
        <section class="grid md:grid-cols-2 gap-4 mb-16">
            <a href="{{ route('products') }}" class="group relative h-64 overflow-hidden bg-neutral-900 flex items-center justify-center">
                <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1000&q=80" alt="Lululemon" class="absolute inset-0 w-full h-full object-cover opacity-60 transition-transform duration-700 group-hover:scale-105 group-hover:opacity-80">
                <h3 class="relative z-10 text-4xl font-bold uppercase tracking-[0.15em] text-white">Lululemon</h3>
            </a>
            <a href="{{ route('products') }}" class="group relative h-64 overflow-hidden bg-neutral-900 flex items-center justify-center">
                <img src="https://images.unsplash.com/photo-1523170335258-f5ed11844a49?auto=format&fit=crop&w=1000&q=80" alt="Omega x Swatch" class="absolute inset-0 w-full h-full object-cover opacity-60 transition-transform duration-700 group-hover:scale-105 group-hover:opacity-80">
                <h3 class="relative z-10 text-4xl font-bold uppercase tracking-[0.15em] text-white text-center">Omega x<br>Swatch</h3>
            </a>
        </section>

        <section class="mb-16">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xl md:text-2xl font-bold uppercase tracking-[0.15em] text-neutral-900">Running</h2>
                <a href="{{ route('products') }}" class="text-xs font-bold uppercase tracking-widest text-neutral-500 hover:text-black transition border-b border-transparent hover:border-black">View All</a>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-x-4 gap-y-10">
                @foreach ([
                    ['On Running Cloud 5', '₹14,999', '₹17,999', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=500&q=80'],
                    ['Nike Vaporfly 3', '₹22,499', '₹26,999', 'https://images.unsplash.com/photo-1514989940723-e8e51635b782?auto=format&fit=crop&w=500&q=80'],
                    ['Asics Novablast 3', '₹13,999', '₹16,999', 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=500&q=80'],
                    ['Hoka Clifton 9', '₹15,499', '₹18,999', 'https://images.unsplash.com/photo-1600185365926-3a2ce3cdb9eb?auto=format&fit=crop&w=500&q=80'],
                ] as $shoe)
                    <a href="{{ route('product.detail') }}" class="group relative flex flex-col text-left">
                        <div class="relative mb-4 bg-[#f6f6f6] p-6 rounded-md aspect-square flex items-center justify-center overflow-hidden">
                            <span class="absolute top-3 left-3 bg-red-600 text-white text-[10px] font-bold uppercase tracking-widest px-2 py-1 z-10">Sale</span>
                            <img src="{{ $shoe[3] }}" alt="{{ $shoe[0] }}" class="w-full h-full object-contain mix-blend-multiply transition-transform duration-700 group-hover:scale-110">
                        </div>
                        <h3 class="text-[13px] font-semibold text-neutral-800 leading-snug mb-1 group-hover:text-black transition">{{ $shoe[0] }}</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-black">{{ $shoe[1] }}</span>
                            <span class="text-xs text-neutral-400 line-through">{{ $shoe[2] }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>

    <section class="w-full relative h-[400px] flex items-center justify-center bg-neutral-100 overflow-hidden mb-16">
        <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1800&q=80" alt="Gymshark" class="absolute inset-0 w-full h-full object-cover opacity-80 object-top">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="relative z-10 text-center w-full">
            <h2 class="text-6xl md:text-9xl font-black text-white/90 tracking-tighter mix-blend-overlay">GYMSHARK</h2>
            <a href="{{ route('products') }}" class="mt-8 inline-block bg-white text-black px-10 py-3 text-xs font-bold uppercase tracking-[0.15em] transition hover:bg-neutral-200">Shop Now</a>
        </div>
    </section>

    <div class="mx-auto max-w-[1440px] px-4 lg:px-8">
        <section class="mb-16">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xl md:text-2xl font-bold uppercase tracking-[0.15em] text-neutral-900">Streetwear</h2>
                <a href="{{ route('products') }}" class="text-xs font-bold uppercase tracking-widest text-neutral-500 hover:text-black transition border-b border-transparent hover:border-black">View All</a>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-x-4 gap-y-10">
                @foreach ([
                    ['Essentials Hoodie', '₹11,999', '₹14,999', 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=500&q=80'],
                    ['Drew House Tee', '₹7,499', '₹9,999', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=500&q=80'],
                    ['Sp5der Hoodie', '₹16,999', '₹20,999', 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=500&q=80'],
                    ['Corteiz Hoodie', '₹18,499', '₹22,999', 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=500&q=80'],
                    ['Supreme Box Logo', '₹24,999', '₹29,999', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=500&q=80'],
                    ['Gallery Dept Tee', '₹14,999', '₹18,999', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=500&q=80'],
                    ['Stussy Zip Up', '₹13,499', '₹16,999', 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=500&q=80'],
                    ['Bape Graphic Tee', '₹9,999', '₹12,999', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=500&q=80'],
                    ['Kith Classic Logo', '₹10,499', '₹13,499', 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=500&q=80'],
                    ['Off-White Caravaggio', '₹28,999', '₹35,999', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=500&q=80'],
                ] as $item)
                    <a href="{{ route('product.detail') }}" class="group relative flex flex-col text-left">
                        <div class="relative mb-4 bg-[#f6f6f6] p-6 rounded-md aspect-square flex items-center justify-center overflow-hidden">
                            <span class="absolute top-3 left-3 bg-white border border-neutral-200 text-black text-[10px] font-bold uppercase tracking-widest px-2 py-1 z-10">Sale</span>
                            <img src="{{ $item[3] }}" alt="{{ $item[0] }}" class="w-full h-full object-contain mix-blend-multiply transition-transform duration-700 group-hover:scale-110">
                        </div>
                        <h3 class="text-[13px] font-semibold text-neutral-800 leading-snug mb-1 group-hover:text-black transition">{{ $item[0] }}</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-black">{{ $item[1] }}</span>
                            <span class="text-xs text-neutral-400 line-through">{{ $item[2] }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="mb-20">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-xl md:text-2xl font-bold uppercase tracking-[0.15em] text-neutral-900">Accessories</h2>
                <a href="{{ route('products') }}" class="text-xs font-bold uppercase tracking-widest text-neutral-500 hover:text-black transition border-b border-transparent hover:border-black">View All</a>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-x-4 gap-y-10">
                @foreach ([
                    ['Casio G-Shock', '₹9,999', '₹12,999', 'https://images.unsplash.com/photo-1523170335258-f5ed11844a49?auto=format&fit=crop&w=500&q=80'],
                    ['Stanley Quencher', '₹5,499', '₹7,999', 'https://images.unsplash.com/photo-1544365558-35aa4afcf11f?auto=format&fit=crop&w=500&q=80'],
                    ['Crep Protect Kit', '₹2,499', '₹3,499', 'https://images.unsplash.com/photo-1585386959984-a4155224a1ad?auto=format&fit=crop&w=500&q=80'],
                    ['Supreme Backpack', '₹18,999', '₹22,999', 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=500&q=80'],
                    ['Yeezy Gap Socks', '₹3,499', '₹4,999', 'https://images.unsplash.com/photo-1586350977771-b3b0abd50c82?auto=format&fit=crop&w=500&q=80'],
                ] as $item)
                    <a href="{{ route('product.detail') }}" class="group relative flex flex-col text-left">
                        <div class="relative mb-4 bg-[#f6f6f6] p-6 rounded-md aspect-square flex items-center justify-center overflow-hidden">
                            <span class="absolute top-3 left-3 bg-white border border-neutral-200 text-black text-[10px] font-bold uppercase tracking-widest px-2 py-1 z-10">New</span>
                            <img src="{{ $item[3] }}" alt="{{ $item[0] }}" class="w-full h-full object-contain mix-blend-multiply transition-transform duration-700 group-hover:scale-110">
                        </div>
                        <h3 class="text-[13px] font-semibold text-neutral-800 leading-snug mb-1 group-hover:text-black transition">{{ $item[0] }}</h3>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold text-black">{{ $item[1] }}</span>
                            <span class="text-xs text-neutral-400 line-through">{{ $item[2] }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="grid md:grid-cols-3 gap-6 mb-20">
            <div class="bg-[#f6f6f6] text-black p-8 flex flex-col items-center text-center group transition hover:bg-neutral-100">
                <div class="w-12 h-12 rounded-full border border-black flex items-center justify-center font-serif italic text-2xl mb-4 group-hover:bg-black group-hover:text-white transition">T</div>
                <h3 class="text-sm font-bold uppercase tracking-widest mb-3">Trust</h3>
                <p class="text-xs text-neutral-600 leading-relaxed mb-4">Explore the community of more than 40,000 individuals, showcasing our dedication to superior service and customer contentment.</p>
                <a href="#" class="text-[10px] font-bold uppercase tracking-widest border-b border-black pb-0.5 hover:text-neutral-500 hover:border-neutral-500 transition">Know More</a>
            </div>
            <div class="bg-[#f6f6f6] text-black p-8 flex flex-col items-center text-center group transition hover:bg-neutral-100">
                <div class="w-12 h-12 rounded-full border border-black flex items-center justify-center text-xl font-bold mb-4 group-hover:bg-black group-hover:text-white transition">₹</div>
                <h3 class="text-sm font-bold uppercase tracking-widest mb-3">Secure Payments & EMI</h3>
                <p class="text-xs text-neutral-600 leading-relaxed mb-4">We offer a secure payment gateway & zero interest EMI to ensure the safety of your transactions.</p>
            </div>
            <div class="bg-[#f6f6f6] text-black p-8 flex flex-col items-center text-center group transition hover:bg-neutral-100">
                <div class="w-12 h-12 rounded-full border border-black flex items-center justify-center text-xl mb-4 group-hover:bg-black group-hover:text-white transition">✓</div>
                <h3 class="text-sm font-bold uppercase tracking-widest mb-3">Legitimacy</h3>
                <p class="text-xs text-neutral-600 leading-relaxed mb-4">Shop on HypeFly with assurance, as each purchase undergoes a 7 step verification process.</p>
                <a href="#" class="text-[10px] font-bold uppercase tracking-widest border-b border-black pb-0.5 hover:text-neutral-500 hover:border-neutral-500 transition">Know More</a>
            </div>
        </section>

        <section class="max-w-3xl mx-auto mb-20 px-4">
            <h2 class="text-2xl font-bold uppercase tracking-[0.15em] text-neutral-900 text-center mb-10">FAQ</h2>
            <div class="divide-y border-t border-b border-neutral-200">
                @foreach ([
                    'Do I need to size up or down for Yeezys?',
                    'Do I need to size up or down for Air Jordan\'s, Dunks or New Balance?',
                    'How many days does Hype Fly India take to deliver shoes?',
                    'How do we check if our sneakers are legit or not?',
                    'Does Hype Fly have a store?',
                    'What payment options does Hype Fly offer on its website?',
                    'Does Hype Fly accept EMI payments?',
                    'Can I return shoes back if they don\'t fit?',
                    'Do we need to pay Custom Duties when we order from Hypefly?',
                    'Does Hype Fly offer free shipping?',
                    'Does Hype Fly have sneaker cleaning products?',
                ] as $faq)
                    <details class="group py-5">
                        <summary class="flex cursor-pointer items-center justify-between font-semibold text-sm text-neutral-900 list-none">
                            {{ $faq }}
                            <span class="transition group-open:rotate-180 text-neutral-400">
                                <svg fill="none" height="20" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="20"><path d="M6 9l6 6 6-6"></path></svg>
                            </span>
                        </summary>
                        <p class="mt-4 text-sm text-neutral-500 leading-relaxed">We provide complete product-specific assistance through our support team for this question. Contact us for more details.</p>
                    </details>
                @endforeach
            </div>
        </section>
    </div>
@endsection
