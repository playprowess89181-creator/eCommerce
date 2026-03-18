@extends('layouts.prototype', ['title' => 'HypeFly India | Cart'])

@section('content')
    <div class="mx-auto max-w-[1440px] px-4 lg:px-8 py-8">
        <section class="mb-8">
            <h1 class="text-3xl md:text-4xl font-black uppercase tracking-tight text-neutral-900 mb-2">Your Cart</h1>
            <p class="text-sm uppercase tracking-widest text-neutral-500">2 Items</p>
        </section>

        <section class="grid gap-12 lg:grid-cols-[1fr_380px]">
            <div class="space-y-6">
                @foreach ([
                    ['Nike SB Dunk Low April', 'UK 9', '₹32,499', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=500&q=80'],
                    ['New Balance 9060 Triple Black', 'UK 8', '₹19,999', 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=500&q=80'],
                ] as $item)
                    <article class="flex flex-wrap items-center gap-6 border-b border-neutral-200 pb-6 sm:flex-nowrap">
                        <div class="w-24 h-24 bg-[#f6f6f6] rounded-md flex-shrink-0 flex items-center justify-center p-2">
                            <img src="{{ $item[3] }}" alt="{{ $item[0] }}" class="w-full h-full object-contain mix-blend-multiply">
                        </div>
                        <div class="flex-1 min-w-[200px]">
                            <h2 class="font-bold text-sm text-neutral-900 uppercase tracking-wide">{{ $item[0] }}</h2>
                            <p class="mt-1 text-xs text-neutral-500 uppercase tracking-widest">Size: {{ $item[1] }}</p>
                            <button type="button" data-action="wishlist" class="mt-3 text-xs font-bold text-neutral-400 uppercase tracking-widest border-b border-transparent hover:border-black hover:text-black transition">Move to Wishlist</button>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center border border-neutral-300">
                                <button type="button" class="w-8 h-8 flex items-center justify-center text-neutral-500 hover:text-black transition">-</button>
                                <span class="w-8 text-center text-sm font-bold">1</span>
                                <button type="button" class="w-8 h-8 flex items-center justify-center text-neutral-500 hover:text-black transition">+</button>
                            </div>
                        </div>
                        <div class="text-right ml-auto">
                            <p class="text-base font-bold text-black">{{ $item[2] }}</p>
                            <button type="button" class="text-xs text-neutral-400 mt-2 hover:text-red-600 transition">Remove</button>
                        </div>
                    </article>
                @endforeach
            </div>

            <aside class="h-fit bg-[#f6f6f6] p-8 rounded-md">
                <h2 class="text-lg font-bold uppercase tracking-widest text-neutral-900 mb-6">Order Summary</h2>
                <div class="space-y-4 text-sm text-neutral-600">
                    <div class="flex justify-between"><span>Subtotal</span><span class="font-bold text-black">₹52,498</span></div>
                    <div class="flex justify-between"><span>Shipping</span><span class="font-bold text-black">Free</span></div>
                    <div class="flex justify-between border-t border-neutral-300 pt-4 text-base font-black text-black"><span>Total</span><span>₹52,498</span></div>
                </div>
                <a href="{{ route('checkout') }}" class="block w-full bg-black text-white text-center font-bold uppercase tracking-widest text-sm py-4 mt-8 hover:bg-neutral-800 transition">Checkout</a>
                
                <div class="mt-6 flex items-start gap-3 border border-neutral-200 p-4 bg-white rounded-md">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-black flex-shrink-0"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-black">Authenticity Guaranteed</p>
                        <p class="text-[10px] text-neutral-500 mt-1">Every item is verified authentic by our experts.</p>
                    </div>
                </div>
            </aside>
        </section>
    </div>
@endsection
