<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'HypeFly India | Premium Sneakers & Streetwear' }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .hide-scrollbar::-webkit-scrollbar {
                display: none;
            }
            .hide-scrollbar {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }
        </style>
    </head>
    <body class="page-shell min-h-screen bg-white text-neutral-900 antialiased font-sans flex flex-col">
        <div id="toast" class="pointer-events-none fixed right-4 top-4 z-50 translate-y-2 rounded-full border border-neutral-300 bg-white px-4 py-2 text-sm text-neutral-900 opacity-0 shadow-lg transition duration-300"></div>
        
        <!-- Top Banner -->
        <div class="bg-black text-white text-center py-2 text-[10px] sm:text-xs font-semibold uppercase tracking-wider">
            FREE SHIPPING ON ALL ORDERS ACROSS INDIA
        </div>

        <!-- Header -->
        <header class="sticky top-0 z-40 bg-white border-b border-neutral-100 shadow-sm">
            <nav class="mx-auto flex w-full max-w-[1440px] items-center justify-between px-4 py-4 lg:px-8">
                
                <!-- Mobile Menu Icon (Left) -->
                <div class="flex items-center lg:hidden w-1/4">
                    <button class="text-black p-2 -ml-2">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
                    </button>
                </div>

                <!-- Logo (Desktop Left / Mobile Center) -->
                <div class="flex justify-center lg:justify-start w-2/4 lg:w-auto">
                    <a href="{{ route('home') }}" class="font-['Space_Grotesk'] text-2xl font-black tracking-tight text-black italic">
                        HYPE<span class="text-neutral-500">FLY</span>
                    </a>
                </div>

                <!-- Navigation Links (Desktop Center) -->
                <div class="hidden lg:flex items-center justify-center gap-8 text-[13px] font-bold uppercase tracking-[0.1em] text-black flex-grow">
                    <a href="{{ route('products') }}" class="hover:text-neutral-500 transition">Sneakers</a>
                    <a href="{{ route('products') }}" class="hover:text-neutral-500 transition">Streetwear</a>
                    <a href="{{ route('products') }}" class="hover:text-neutral-500 transition">Accessories</a>
                    <a href="{{ route('products') }}" class="hover:text-neutral-500 transition text-red-600">Sale</a>
                </div>

                <!-- Icons (Right) -->
                <div class="flex items-center justify-end gap-5 w-1/4 lg:w-auto text-black">
                    <button class="hover:text-neutral-500 transition">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </button>
                    <a href="{{ route('auth') }}" class="hover:text-neutral-500 transition hidden sm:block">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </a>
                    <a href="{{ route('cart') }}" class="hover:text-neutral-500 transition relative">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                        <span class="absolute -top-2 -right-2 flex h-4 w-4 items-center justify-center rounded-full bg-black text-[10px] font-bold text-white">0</span>
                    </a>
                </div>
            </nav>
        </header>

        <main class="page-enter flex-grow">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-black text-white pt-16 pb-8 border-t border-neutral-900">
            <div class="mx-auto max-w-[1440px] px-4 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                    <!-- Column 1: About -->
                    <div>
                        <a href="{{ route('home') }}" class="inline-block font-['Space_Grotesk'] text-2xl font-black tracking-tight text-white italic mb-6">
                            HYPE<span class="text-neutral-400">FLY</span>
                        </a>
                        <p class="text-sm text-neutral-400 leading-relaxed mb-6">
                            HypeFly India is your premium destination for exclusive sneakers and streetwear. Authenticity guaranteed.
                        </p>
                        <div class="flex gap-4">
                            <a href="#" class="w-8 h-8 rounded-full bg-neutral-800 flex items-center justify-center text-white hover:bg-white hover:text-black transition">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                            </a>
                            <a href="#" class="w-8 h-8 rounded-full bg-neutral-800 flex items-center justify-center text-white hover:bg-white hover:text-black transition">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                            </a>
                            <a href="#" class="w-8 h-8 rounded-full bg-neutral-800 flex items-center justify-center text-white hover:bg-white hover:text-black transition">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Column 2: Quick Links -->
                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-widest mb-6">Quick Links</h4>
                        <ul class="space-y-3 text-sm text-neutral-400">
                            <li><a href="#" class="hover:text-white transition">About Us</a></li>
                            <li><a href="#" class="hover:text-white transition">Contact Us</a></li>
                            <li><a href="#" class="hover:text-white transition">Terms & Conditions</a></li>
                            <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                            <li><a href="#" class="hover:text-white transition">Shipping Policy</a></li>
                            <li><a href="#" class="hover:text-white transition">Return & Exchange</a></li>
                        </ul>
                    </div>

                    <!-- Column 3: Categories -->
                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-widest mb-6">Categories</h4>
                        <ul class="space-y-3 text-sm text-neutral-400">
                            <li><a href="{{ route('products') }}" class="hover:text-white transition">Sneakers</a></li>
                            <li><a href="{{ route('products') }}" class="hover:text-white transition">Streetwear</a></li>
                            <li><a href="{{ route('products') }}" class="hover:text-white transition">Accessories</a></li>
                            <li><a href="{{ route('products') }}" class="hover:text-white transition">New Arrivals</a></li>
                            <li><a href="{{ route('products') }}" class="hover:text-white transition">Sale</a></li>
                        </ul>
                    </div>

                    <!-- Column 4: Newsletter -->
                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-widest mb-6">Newsletter</h4>
                        <p class="text-sm text-neutral-400 mb-4">Subscribe to receive updates, access to exclusive deals, and more.</p>
                        <form class="flex flex-col gap-3">
                            <input type="email" placeholder="Enter your email address" class="bg-neutral-900 border border-neutral-800 text-white px-4 py-3 text-sm focus:outline-none focus:border-white transition">
                            <button type="button" class="bg-white text-black font-bold uppercase tracking-widest text-xs px-4 py-3 hover:bg-neutral-200 transition">Subscribe</button>
                        </form>
                    </div>
                </div>

                <div class="border-t border-neutral-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-xs text-neutral-500">© 2024 HypeFly India. All Rights Reserved.</p>
                    <div class="flex items-center gap-2">
                        <!-- Payment Icons Placeholders -->
                        <div class="w-10 h-6 bg-neutral-900 rounded border border-neutral-800"></div>
                        <div class="w-10 h-6 bg-neutral-900 rounded border border-neutral-800"></div>
                        <div class="w-10 h-6 bg-neutral-900 rounded border border-neutral-800"></div>
                        <div class="w-10 h-6 bg-neutral-900 rounded border border-neutral-800"></div>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
