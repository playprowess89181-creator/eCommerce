@extends('layouts.prototype', ['title' => 'HypeFly India | Product Detail'])

@section('content')
    <div class="mx-auto max-w-[1440px] px-4 lg:px-8 py-8">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-neutral-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-black transition">Home</a>
            <span>/</span>
            <a href="{{ route('products') }}" class="hover:text-black transition">Sneakers</a>
            <span>/</span>
            <span class="text-black">Jordan 1 Retro Low OG Fragment x Travis Scott</span>
        </div>

        <section class="flex flex-col lg:flex-row gap-12 lg:gap-20">
            <!-- Product Images -->
            <div class="w-full lg:w-3/5 flex flex-col gap-4">
                <div class="w-full bg-[#f6f6f6] rounded-md aspect-square flex items-center justify-center p-8 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=1200&q=80" alt="Nike x Fragment hero" class="w-full h-full object-contain mix-blend-multiply">
                </div>
                <div class="grid grid-cols-4 gap-4">
                    <div class="bg-[#f6f6f6] rounded-md aspect-square flex items-center justify-center p-4 cursor-pointer border-2 border-black">
                        <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=400&q=80" alt="Nike angle 1" class="w-full h-full object-contain mix-blend-multiply">
                    </div>
                    <div class="bg-[#f6f6f6] rounded-md aspect-square flex items-center justify-center p-4 cursor-pointer border border-transparent hover:border-neutral-300 transition">
                        <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?auto=format&fit=crop&w=400&q=80" alt="Nike side angle" class="w-full h-full object-contain mix-blend-multiply">
                    </div>
                    <div class="bg-[#f6f6f6] rounded-md aspect-square flex items-center justify-center p-4 cursor-pointer border border-transparent hover:border-neutral-300 transition">
                        <img src="https://images.unsplash.com/photo-1514996937319-344454492b37?auto=format&fit=crop&w=400&q=80" alt="Nike detail angle" class="w-full h-full object-contain mix-blend-multiply">
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="w-full lg:w-2/5">
                <p class="text-xs font-bold uppercase tracking-widest text-neutral-500 mb-2">Jordan</p>
                <h1 class="text-2xl md:text-3xl font-black uppercase tracking-tight text-neutral-900 leading-snug mb-4">Jordan 1 Retro Low OG Fragment x Travis Scott</h1>
                <div class="flex items-end gap-3 mb-6">
                    <span class="text-2xl font-bold text-black">₹89,999</span>
                    <span class="text-sm text-neutral-400 line-through pb-1">₹1,05,000</span>
                </div>
                
                <div class="mb-8">
                    <div class="flex justify-between items-center mb-3">
                        <p class="text-sm font-bold uppercase tracking-widest text-neutral-900">Select Size</p>
                        <button type="button" class="text-xs font-bold text-neutral-500 underline hover:text-black">Size Guide</button>
                    </div>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach (['UK 6', 'UK 7', 'UK 8', 'UK 9', 'UK 10', 'UK 11'] as $size)
                            <button type="button" class="border border-neutral-300 py-3 text-xs font-semibold text-neutral-600 hover:border-black hover:text-black transition {{ $loop->first ? 'border-black text-black' : '' }}">{{ $size }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col gap-3 mb-10">
                    <button type="button" data-action="cart" class="w-full bg-black text-white font-bold uppercase tracking-widest text-sm py-4 hover:bg-neutral-800 transition">Add to Cart</button>
                    <button type="button" data-action="wishlist" class="w-full border border-black text-black font-bold uppercase tracking-widest text-sm py-4 hover:bg-neutral-50 transition flex items-center justify-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                        Add to Wishlist
                    </button>
                </div>

                <!-- Product Details Accordion -->
                <div class="divide-y border-t border-b border-neutral-200">
                    <details class="group py-5" open>
                        <summary class="flex cursor-pointer items-center justify-between font-bold text-sm uppercase tracking-widest text-neutral-900 list-none">
                            Product Description
                            <span class="transition group-open:rotate-180 text-neutral-400">
                                <svg fill="none" height="20" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="20"><path d="M6 9l6 6 6-6"></path></svg>
                            </span>
                        </summary>
                        <p class="mt-4 text-sm text-neutral-600 leading-relaxed">
                            The Air Jordan 1 Low Fragment Design x Travis Scott nods to the original 2016 Air Jordan 1 Fragment with its simple color blocking. It features a smooth white leather upper with black and royal blue leather overlays. From there, a signature reversed Swoosh and yellowed soles add a Cactus Jack flair to the classic silhouette.
                        </p>
                    </details>
                    <details class="group py-5">
                        <summary class="flex cursor-pointer items-center justify-between font-bold text-sm uppercase tracking-widest text-neutral-900 list-none">
                            Shipping & Returns
                            <span class="transition group-open:rotate-180 text-neutral-400">
                                <svg fill="none" height="20" shape-rendering="geometricPrecision" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="20"><path d="M6 9l6 6 6-6"></path></svg>
                            </span>
                        </summary>
                        <p class="mt-4 text-sm text-neutral-600 leading-relaxed">
                            All items are carefully inspected and verified authentic. Free shipping on all orders across India. Delivery usually takes 2-5 business days. 
                        </p>
                    </details>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-3 border border-neutral-200 p-4 rounded">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        <span class="text-xs font-bold uppercase tracking-wider">100% Authentic</span>
                    </div>
                    <div class="flex items-center gap-3 border border-neutral-200 p-4 rounded">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                        <span class="text-xs font-bold uppercase tracking-wider">Fast Shipping</span>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
