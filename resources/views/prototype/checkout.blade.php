@extends('layouts.prototype', ['title' => 'HypeFly India | Checkout'])

@section('content')
    <div class="mx-auto max-w-[1440px] px-4 lg:px-8 py-8">
        <section class="mb-8">
            <h1 class="text-3xl md:text-4xl font-black uppercase tracking-tight text-neutral-900 mb-2">Checkout</h1>
            <p class="text-sm uppercase tracking-widest text-neutral-500">Secure Payment</p>
        </section>

        <section class="grid gap-12 lg:grid-cols-[1fr_380px]">
            <form class="space-y-6">
                <div>
                    <h2 class="text-sm font-bold uppercase tracking-widest text-neutral-900 mb-4 border-b border-neutral-200 pb-2">Contact Information</h2>
                    <input type="email" placeholder="Email Address" value="aarav@email.com" class="w-full border border-neutral-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition">
                </div>

                <div>
                    <h2 class="text-sm font-bold uppercase tracking-widest text-neutral-900 mb-4 border-b border-neutral-200 pb-2 mt-8">Shipping Address</h2>
                    <div class="grid gap-4">
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" placeholder="First Name" value="Aarav" class="w-full border border-neutral-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition">
                            <input type="text" placeholder="Last Name" value="Sharma" class="w-full border border-neutral-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition">
                        </div>
                        <input type="text" placeholder="Address" value="22, Linking Road, Bandra West" class="w-full border border-neutral-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition">
                        <input type="text" placeholder="Apartment, suite, etc. (optional)" class="w-full border border-neutral-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition">
                        <div class="grid grid-cols-3 gap-4">
                            <input type="text" placeholder="City" value="Mumbai" class="w-full border border-neutral-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition">
                            <input type="text" placeholder="State" value="Maharashtra" class="w-full border border-neutral-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition">
                            <input type="text" placeholder="PIN Code" value="400050" class="w-full border border-neutral-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition">
                        </div>
                        <input type="tel" placeholder="Phone Number" value="+91 98765 43210" class="w-full border border-neutral-300 px-4 py-3 text-sm focus:outline-none focus:border-black transition">
                    </div>
                </div>

                <div>
                    <h2 class="text-sm font-bold uppercase tracking-widest text-neutral-900 mb-4 border-b border-neutral-200 pb-2 mt-8">Payment Method</h2>
                    <div class="border border-neutral-300 rounded">
                        <label class="flex items-center gap-3 p-4 border-b border-neutral-200 cursor-pointer hover:bg-neutral-50 transition">
                            <input type="radio" checked name="payment" class="accent-black w-4 h-4"> 
                            <span class="text-sm font-semibold">Credit / Debit Card</span>
                        </label>
                        <label class="flex items-center gap-3 p-4 border-b border-neutral-200 cursor-pointer hover:bg-neutral-50 transition">
                            <input type="radio" name="payment" class="accent-black w-4 h-4"> 
                            <span class="text-sm font-semibold">UPI / Net Banking</span>
                        </label>
                        <label class="flex items-center gap-3 p-4 cursor-pointer hover:bg-neutral-50 transition">
                            <input type="radio" name="payment" class="accent-black w-4 h-4"> 
                            <span class="text-sm font-semibold">Cash on Delivery (COD)</span>
                        </label>
                    </div>
                </div>

                <button type="button" data-action="order" class="w-full bg-black text-white font-bold uppercase tracking-widest text-sm py-4 mt-8 hover:bg-neutral-800 transition">Complete Order</button>
            </form>

            <aside class="h-fit bg-[#f6f6f6] p-8 rounded-md">
                <h2 class="text-lg font-bold uppercase tracking-widest text-neutral-900 mb-6">Order Summary</h2>
                
                <div class="space-y-4 mb-6 border-b border-neutral-300 pb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-white border border-neutral-200 rounded flex items-center justify-center p-1 relative">
                            <span class="absolute -top-2 -right-2 bg-neutral-500 text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold">1</span>
                            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=200&q=80" alt="Item" class="w-full h-full object-contain mix-blend-multiply">
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-bold uppercase tracking-wide text-black">Nike SB Dunk Low April</p>
                            <p class="text-[10px] text-neutral-500 mt-1">Size: UK 9</p>
                        </div>
                        <p class="text-sm font-bold text-black">₹32,499</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-white border border-neutral-200 rounded flex items-center justify-center p-1 relative">
                            <span class="absolute -top-2 -right-2 bg-neutral-500 text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold">1</span>
                            <img src="https://images.unsplash.com/photo-1491553895911-0055eca6402d?auto=format&fit=crop&w=200&q=80" alt="Item" class="w-full h-full object-contain mix-blend-multiply">
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-bold uppercase tracking-wide text-black">New Balance 9060</p>
                            <p class="text-[10px] text-neutral-500 mt-1">Size: UK 8</p>
                        </div>
                        <p class="text-sm font-bold text-black">₹19,999</p>
                    </div>
                </div>

                <div class="space-y-3 text-sm text-neutral-600">
                    <div class="flex justify-between"><span>Subtotal</span><span class="font-bold text-black">₹52,498</span></div>
                    <div class="flex justify-between"><span>Shipping</span><span class="font-bold text-black">Free</span></div>
                    <div class="flex justify-between"><span>Taxes</span><span class="font-bold text-black">Included</span></div>
                    <div class="flex justify-between border-t border-neutral-300 pt-4 text-base font-black text-black"><span>Total</span><span>₹52,498</span></div>
                </div>
            </aside>
        </section>
    </div>
@endsection
