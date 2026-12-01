<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#161816">
    <title>{{ $title ?? 'Dashboard' }} | Atara Glamping</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-text font-sans antialiased">
    <div id="dashboard-sidebar-backdrop" class="fixed inset-0 z-40 bg-ink-900/55 hidden sm:hidden" aria-hidden="true"></div>

    <div class="min-h-screen sm:flex">
        <!-- Sidebar Responsif: Slide-over Drawer (Mobile) · Icon Rail (Tablet) · Sidebar Penuh (Desktop) -->
        <aside id="dashboard-sidebar"
               class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] -translate-x-full invisible sm:visible transition-transform duration-200 ease-out sm:translate-x-0 sm:sticky sm:top-0 sm:w-16 lg:w-63 shrink-0 flex flex-col bg-ink-900 text-text-on-ink h-screen">
            <div class="flex items-center justify-between gap-2 px-4 sm:px-3 lg:px-6 h-16 sm:h-20 border-b border-white/10 shrink-0">
                <a href="{{ route('home') }}" class="flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-w-0" aria-label="Atara Glamping, kembali ke beranda">
                    <img src="{{ asset('images/logo/atara-logo-mark.svg') }}" alt="" class="h-9 w-9 object-contain bg-white rounded-sm p-1 shrink-0">
                    <span class="sm:hidden lg:block text-xl tracking-[0.2em] font-semibold">ATARA</span>
                </a>
                <button type="button"
                        id="dashboard-sidebar-close"
                        class="sm:hidden inline-flex items-center justify-center min-h-11 min-w-11 rounded-md text-text-on-ink/80 hover:bg-ink-800 hover:text-white focus-visible:outline-2 focus-visible:outline-white"
                        aria-label="Tutup menu navigasi">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 sm:px-2 lg:px-3 py-5 sm:py-6 space-y-1" aria-label="Navigasi dashboard">
                @if (auth()->user()?->role === 'staff')
                    {{-- Dashboard Operasional --}}
                    <a href="{{ route('staff.dashboard') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('staff.dashboard') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <rect x="3" y="3" width="8" height="8" rx="1"/>
                            <rect x="13" y="3" width="8" height="8" rx="1"/>
                            <rect x="3" y="13" width="8" height="8" rx="1"/>
                            <rect x="13" y="13" width="8" height="8" rx="1"/>
                        </svg>
                        <span class="sm:hidden lg:block">Dashboard Operasional</span>
                    </a>

                    {{-- Check-in dan Check-out --}}
                    <a href="{{ route('staff.checkin.index') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('staff.checkin.*', 'staff.checkout.*') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="M9 11l3 3L22 4"/>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                        </svg>
                        <span class="sm:hidden lg:block">Check-in / Check-out</span>
                    </a>

                    {{-- Pembatalan Booking --}}
                    <a href="{{ route('staff.cancellations.index') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('staff.cancellations.*') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M9 9l6 6M15 9l-6 6"/>
                        </svg>
                        <span class="sm:hidden lg:block">Pembatalan Booking</span>
                    </a>

                    {{-- Inventori Kamar --}}
                    <a href="{{ route('staff.rooms.index') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('staff.rooms.*') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="M3 21V8l9-5 9 5v13"/>
                            <path d="M9 21v-6h6v6M3 10h18"/>
                        </svg>
                        <span class="sm:hidden lg:block">Inventori Kamar</span>
                    </a>

                    {{-- Manajemen Artikel --}}
                    <a href="{{ route('staff.articles.index') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('staff.articles.*') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path d="M4 4h16v16H4z"/>
                            <path d="M8 8h8M8 12h8M8 16h5"/>
                        </svg>
                        <span class="sm:hidden lg:block">Manajemen Artikel</span>
                    </a>

                @elseif (auth()->user()?->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="8" rx="1"/><rect x="3" y="13" width="8" height="8" rx="1"/><rect x="13" y="13" width="8" height="8" rx="1"/></svg>
                        <span class="sm:hidden lg:block">Panel Admin</span>
                    </a>
                    <a href="{{ route('staff.dashboard') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('staff.*') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
                        <span class="sm:hidden lg:block">Operasional Staff</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('admin.users.*') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="9" cy="8" r="4"/><path d="M2 21c0-5 14-5 14 0M17 4a4 4 0 010 8M22 21c0-3-2-4.5-4-5"/></svg>
                        <span class="sm:hidden lg:block">Manajemen Akun</span>
                    </a>
                    <a href="{{ route('admin.logs') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('admin.logs') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M14 3H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2V9z"/><polyline points="14 3 14 9 20 9"/><path d="M8 13h8M8 17h6"/></svg>
                        <span class="sm:hidden lg:block">Log Aktivitas</span>
                    </a>
                @else
                    {{-- Navigasi Pengguna Tamu (User) --}}
                    <a href="{{ route('dashboard') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('dashboard') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="8" rx="1"/><rect x="3" y="13" width="8" height="8" rx="1"/><rect x="13" y="13" width="8" height="8" rx="1"/></svg>
                        <span class="sm:hidden lg:block">Ringkasan</span>
                    </a>
                    <a href="{{ route('dashboard.rooms') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('dashboard.rooms*') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        <span class="sm:hidden lg:block">Katalog Kamar</span>
                    </a>
                    <a href="{{ route('dashboard.bookings') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('dashboard.bookings*') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><rect x="4" y="5" width="16" height="14" rx="2"/><path d="M8 9h8M8 13h6"/></svg>
                        <span class="sm:hidden lg:block">Pesanan Saya</span>
                    </a>
                    <a href="{{ route('dashboard.cards') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('dashboard.cards') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 9h4v4H7zM14 9h3M14 13h3"/></svg>
                        <span class="sm:hidden lg:block">Kartu Digital</span>
                    </a>
                    <a href="{{ route('dashboard.payments') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('dashboard.payments') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        <span class="sm:hidden lg:block">Pembayaran</span>
                    </a>
                    <a href="{{ route('dashboard.profile') }}"
                       class="dashboard-nav-link flex items-center justify-start sm:justify-center lg:justify-start gap-3 min-h-11 px-3 rounded-md text-sm {{ request()->routeIs('dashboard.profile') ? 'bg-ink-800 border-l-2 border-ember-600 text-white font-semibold' : 'text-text-on-ink/80 hover:bg-ink-800' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-5 16-5 16 0"/></svg>
                        <span class="sm:hidden lg:block">Profil &amp; Keamanan</span>
                    </a>
                @endif
            </nav>

            <div class="mt-auto border-t border-white/10 px-4 sm:px-3 lg:px-5 py-5 shrink-0">
                <div class="sm:hidden lg:block mb-3">
                    <p class="font-semibold text-sm truncate">{{ auth()->user()?->name }}</p>
                    <p class="text-xs text-text-on-ink/60 truncate">{{ auth()->user()?->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full min-h-10 px-3 sm:px-2 lg:px-3 text-sm sm:text-xs lg:text-sm border border-white/20 rounded-md hover:bg-ink-800 focus-visible:outline-2 focus-visible:outline-white font-medium" aria-label="Keluar dari akun">Keluar</button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 min-w-0">
            <header class="sticky top-0 z-20 h-16 sm:h-20 bg-paper/95 backdrop-blur-sm border-b border-line flex items-center justify-between gap-3 px-4 sm:px-7 lg:px-9">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            id="dashboard-sidebar-open"
                            class="sm:hidden inline-flex items-center justify-center min-h-11 min-w-11 -ml-1.5 rounded-md border border-line bg-surface hover:bg-sunken text-text shrink-0 focus-visible:outline-2 focus-visible:outline-pine-700"
                            aria-controls="dashboard-sidebar"
                            aria-expanded="false"
                            aria-label="Buka menu navigasi">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="min-w-0">
                        <p class="text-xs text-text-muted truncate">{{ $subtitle ?? 'Area Tamu Atara' }}</p>
                        <p class="text-sm font-semibold truncate">Halo, {{ auth()->user()?->name }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if (auth()->user()?->role === 'user')
                        <a href="{{ route('dashboard.rooms') }}" class="inline-flex items-center justify-center rounded-md bg-pine-700 hover:bg-pine-600 text-white text-xs sm:text-sm font-semibold px-3 sm:px-4 min-h-10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pine-700">Katalog Kamar</a>
                    @endif
                </div>
            </header>

            <main class="max-w-280 mx-auto px-4 sm:px-7 lg:px-9 py-6 sm:py-8 pb-10">
                @if (auth()->user()?->role === 'admin' && request()->routeIs('staff.*'))
                    <nav class="mb-6 flex flex-wrap gap-2 border-b border-line pb-4" aria-label="Navigasi modul operasional staf">
                        @foreach ([
                            ['staff.dashboard', ['staff.dashboard'], 'Ringkasan Staf'],
                            ['staff.checkin.index', ['staff.checkin.*', 'staff.checkout.*'], 'Check-in / Check-out'],
                            ['staff.cancellations.index', ['staff.cancellations.*'], 'Pembatalan'],
                            ['staff.rooms.index', ['staff.rooms.*'], 'Inventori Kamar'],
                            ['staff.articles.index', ['staff.articles.*'], 'Manajemen Artikel'],
                        ] as [$to, $patterns, $label])
                            <a href="{{ route($to) }}"
                               class="inline-flex items-center min-h-10 px-3.5 rounded-md border text-xs font-semibold transition-colors {{ request()->routeIs(...$patterns) ? 'bg-pine-700 text-white border-pine-700' : 'bg-surface border-line text-text hover:border-line-strong' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </nav>
                @endif

                @if (session('status') || session('success'))
                    <div role="status" class="mb-5 rounded-[10px] border border-confirmed-fg/20 bg-confirmed-bg px-4 py-3 text-sm text-confirmed-fg font-medium">
                        {{ session('status') ?? session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-5 rounded-[10px] border border-cancelled-fg/25 bg-cancelled-bg px-4 py-3 text-sm text-cancelled-fg font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-5 rounded-[10px] border border-cancelled-fg/25 bg-cancelled-bg px-4 py-3 text-sm text-cancelled-fg font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <x-confirm-modal />

    <script>
        (function () {
            const sidebar = document.getElementById('dashboard-sidebar');
            const backdrop = document.getElementById('dashboard-sidebar-backdrop');
            const openBtn = document.getElementById('dashboard-sidebar-open');
            const closeBtn = document.getElementById('dashboard-sidebar-close');
            const navLinks = document.querySelectorAll('.dashboard-nav-link');

            function setSidebarOpen(isOpen, restoreFocus = false) {
                if (!sidebar || !backdrop || !openBtn) {
                    return;
                }

                sidebar.classList.toggle('-translate-x-full', !isOpen);
                sidebar.classList.toggle('translate-x-0', isOpen);
                sidebar.classList.toggle('invisible', !isOpen);
                backdrop.classList.toggle('hidden', !isOpen);
                document.body.classList.toggle('overflow-hidden', isOpen);
                openBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

                if (isOpen) {
                    closeBtn?.focus();
                } else if (restoreFocus) {
                    openBtn.focus();
                }
            }

            openBtn?.addEventListener('click', () => setSidebarOpen(true));
            closeBtn?.addEventListener('click', () => setSidebarOpen(false, true));
            backdrop?.addEventListener('click', () => setSidebarOpen(false, true));

            navLinks.forEach((link) => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 640) {
                        setSidebarOpen(false);
                    }
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && openBtn?.getAttribute('aria-expanded') === 'true') {
                    setSidebarOpen(false, true);
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 640 && openBtn?.getAttribute('aria-expanded') === 'true') {
                    setSidebarOpen(false);
                }
            });
        })();

        document.querySelectorAll('[data-copy-code]').forEach((button) => {
            button.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(button.dataset.copyCode);
                    button.textContent = 'Tersalin';
                } catch (error) {
                    button.textContent = 'Salin manual dari kartu';
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
