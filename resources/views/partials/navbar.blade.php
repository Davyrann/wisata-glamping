<header class="sticky top-0 z-40 bg-canvas/95 backdrop-blur-sm border-b border-border-subtle">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20">

            <!-- Brand Logo / Wordmark -->
            <a href="{{ route('home') }}" class="group flex items-center gap-3 focus:outline-none focus:ring-2 focus:ring-primary p-1">
                <img src="{{ asset('images/logo/atara-logo-mark.svg') }}" alt="Logo Atara Glamping" class="h-8 sm:h-9 w-auto object-contain transition-transform group-hover:scale-105 shrink-0" />
                <div class="flex flex-col">
                    <span class="font-sans font-extrabold text-base sm:text-lg tracking-[0.2em] text-primary leading-none uppercase">
                        Atara
                    </span>
                    <span class="hidden sm:block font-mono text-[9px] sm:text-[10px] tracking-[0.3em] text-muted-stone uppercase leading-tight mt-0.5">
                        Glamping &amp; Alpine Retreat
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden lg:flex items-center gap-6 xl:gap-8 text-xs font-mono uppercase tracking-wider text-neutral-dark" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}#kamar" class="hover:text-primary transition-colors py-2 border-b border-transparent hover:border-primary">
                    Kamar Glamping
                </a>
                <a href="{{ route('home') }}#fasilitas" class="hover:text-primary transition-colors py-2 border-b border-transparent hover:border-primary">
                    Fasilitas
                </a>
                <a href="{{ route('home') }}#panduan" class="hover:text-primary transition-colors py-2 border-b border-transparent hover:border-primary">
                    Alur Reservasi
                </a>
                <a href="{{ route('booking.check') }}" class="hover:text-primary transition-colors py-2 border-b border-transparent hover:border-primary">
                    Cek Booking
                </a>
                <a href="{{ route('home') }}#artikel" class="hover:text-primary transition-colors py-2 border-b border-transparent hover:border-primary">
                    Edukasi
                </a>
                <a href="{{ route('home') }}#kontak" class="hover:text-primary transition-colors py-2 border-b border-transparent hover:border-primary">
                    Kontak
                </a>
            </nav>

            <!-- Actions (Login/Dashboard & Mobile Hamburger) -->
            <div class="flex items-center gap-2 sm:gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center justify-center min-h-10 px-4 sm:px-5 py-2 sm:py-2.5 bg-primary text-white text-xs font-semibold tracking-wider uppercase hover:bg-black transition-colors rounded-[5px] focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center min-h-10 px-4 sm:px-5 py-2 sm:py-2.5 bg-primary text-white text-xs font-semibold tracking-wider uppercase hover:bg-black transition-colors rounded-[5px] focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
                        Masuk Akun
                    </a>
                @endauth

                <!-- Mobile Hamburger Button -->
                <button type="button"
                        id="mobile-menu-btn"
                        class="lg:hidden inline-flex items-center justify-center min-h-11 min-w-11 text-primary hover:bg-border-subtle/50 rounded-[5px] focus:outline-none focus:ring-2 focus:ring-primary"
                        aria-controls="mobile-nav"
                        aria-expanded="false"
                        aria-label="Buka menu navigasi">
                    <svg class="w-6 h-6" id="menu-icon-open" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg class="w-6 h-6 hidden" id="menu-icon-close" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Mobile Sidebar Backdrop & Drawer (diletakkan di luar header agar backdrop-blur tidak membatasi fixed positioning) -->
<div id="mobile-nav-backdrop" class="fixed inset-0 z-40 bg-primary/45 hidden lg:hidden" aria-hidden="true"></div>

<aside id="mobile-nav"
       class="fixed inset-y-0 right-0 z-50 w-72 max-w-[85vw] bg-canvas border-l border-border-subtle shadow-xl flex flex-col translate-x-full invisible transition-transform duration-200 ease-out lg:hidden"
       aria-label="Menu navigasi seluler"
       aria-hidden="true">
    <div class="flex items-center justify-between gap-3 px-5 h-16 border-b border-border-subtle shrink-0">
        <span class="font-sans font-extrabold text-sm tracking-[0.2em] text-primary uppercase">Menu Atara</span>
        <button type="button"
                id="mobile-menu-close"
                class="inline-flex items-center justify-center min-h-11 min-w-11 text-primary hover:bg-border-subtle/50 rounded-[5px] focus:outline-none focus:ring-2 focus:ring-primary"
                aria-label="Tutup menu navigasi">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5" aria-label="Tautan navigasi seluler">
        <a href="{{ route('home') }}#kamar" class="mobile-nav-link flex items-center min-h-11 px-3 rounded-[5px] text-sm font-mono uppercase tracking-wider text-primary hover:bg-border-subtle/40">
            Kamar Glamping
        </a>
        <a href="{{ route('home') }}#fasilitas" class="mobile-nav-link flex items-center min-h-11 px-3 rounded-[5px] text-sm font-mono uppercase tracking-wider text-primary hover:bg-border-subtle/40">
            Fasilitas Glamping
        </a>
        <a href="{{ route('home') }}#panduan" class="mobile-nav-link flex items-center min-h-11 px-3 rounded-[5px] text-sm font-mono uppercase tracking-wider text-primary hover:bg-border-subtle/40">
            Alur Reservasi
        </a>
        <a href="{{ route('booking.check') }}" class="mobile-nav-link flex items-center min-h-11 px-3 rounded-[5px] text-sm font-mono uppercase tracking-wider text-primary hover:bg-border-subtle/40">
            Cek Status Booking
        </a>
        <a href="{{ route('home') }}#artikel" class="mobile-nav-link flex items-center min-h-11 px-3 rounded-[5px] text-sm font-mono uppercase tracking-wider text-primary hover:bg-border-subtle/40">
            Edukasi
        </a>
        <a href="{{ route('home') }}#kontak" class="mobile-nav-link flex items-center min-h-11 px-3 rounded-[5px] text-sm font-mono uppercase tracking-wider text-primary hover:bg-border-subtle/40">
            Lokasi &amp; Kontak
        </a>
    </nav>

    <div class="p-4 border-t border-border-subtle shrink-0">
        @auth
            <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-full min-h-11 px-4 bg-primary text-white text-xs font-semibold tracking-wider uppercase hover:bg-black rounded-[5px]">
                Buka Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="flex items-center justify-center w-full min-h-11 px-4 bg-primary text-white text-xs font-semibold tracking-wider uppercase hover:bg-black rounded-[5px]">
                Masuk Akun (Staff &amp; Tamu)
            </a>
        @endauth
    </div>
</aside>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('mobile-menu-btn');
        const closeBtn = document.getElementById('mobile-menu-close');
        const nav = document.getElementById('mobile-nav');
        const backdrop = document.getElementById('mobile-nav-backdrop');
        const openIcon = document.getElementById('menu-icon-open');
        const closeIcon = document.getElementById('menu-icon-close');
        const links = document.querySelectorAll('.mobile-nav-link');

        function setDrawerOpen(isOpen, restoreFocus = false) {
            if (!btn || !nav || !backdrop) {
                return;
            }

            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            nav.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
            nav.classList.toggle('translate-x-full', !isOpen);
            nav.classList.toggle('translate-x-0', isOpen);
            nav.classList.toggle('invisible', !isOpen);
            backdrop.classList.toggle('hidden', !isOpen);
            document.body.classList.toggle('overflow-hidden', isOpen);
            openIcon?.classList.toggle('hidden', isOpen);
            closeIcon?.classList.toggle('hidden', !isOpen);

            if (isOpen) {
                closeBtn?.focus();
            } else if (restoreFocus) {
                btn.focus();
            }
        }

        if (btn && nav) {
            btn.addEventListener('click', function () {
                const isExpanded = btn.getAttribute('aria-expanded') === 'true';
                setDrawerOpen(!isExpanded, isExpanded);
            });

            closeBtn?.addEventListener('click', () => setDrawerOpen(false, true));
            backdrop?.addEventListener('click', () => setDrawerOpen(false, true));

            links.forEach((link) => {
                link.addEventListener('click', () => setDrawerOpen(false));
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') {
                    setDrawerOpen(false, true);
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024 && btn.getAttribute('aria-expanded') === 'true') {
                    setDrawerOpen(false);
                }
            });
        }
    });
</script>
@endpush
