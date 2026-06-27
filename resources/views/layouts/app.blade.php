<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Perpustakaan STMIK Mardira Indonesia</title>
    <link rel="icon" href="{{ asset('assets/stmik-mardira-logo.jpg') }}" type="image/jpeg">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: { 50:'#fff7ed',100:'#ffedd5',200:'#fed7aa',300:'#fdba74',400:'#f97316',500:'#b45309',600:'#9f1d24',700:'#7f151b',800:'#5f1015',900:'#3b0a0c' },
                        surface: '#f8f7fb'
                    },
                    boxShadow: { soft:'0 10px 40px -10px rgba(159,29,36,.10)', card:'0 4px 20px -2px rgba(159,29,36,.06)' }
                }
            }
        }
    </script>
    <style>
        body{background-color:#f8f7fb;color:#334155}.nav-item.active{color:#7f151b;background:#fff7ed;border-left-color:#9f1d24}.hero-gradient{background:linear-gradient(135deg,#9f1d24 0%,#b45309 100%)}.line-clamp-2{overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
        ::-webkit-scrollbar{width:6px;height:6px}::-webkit-scrollbar-track{background:transparent}::-webkit-scrollbar-thumb{background:#fed7aa;border-radius:10px}::-webkit-scrollbar-thumb:hover{background:#9f1d24}
        @media (min-width:1024px){body.admin-sidebar-collapsed #adminSidebar{width:0!important;min-width:0!important;transform:translateX(-110%)!important;opacity:0;pointer-events:none;margin-right:-1rem}}@media print{body *{visibility:hidden!important}.print-area,.print-area *{visibility:visible!important}.print-area{position:absolute;left:0;top:0;width:100%;background:white;box-shadow:none!important}.no-print{display:none!important}}
    </style>
    @stack('styles')
</head>
<body class="antialiased overflow-hidden">
    <div class="h-screen bg-surface p-3 sm:p-4 lg:flex lg:gap-4">
        <div id="sidebarBackdrop" class="fixed inset-0 z-30 hidden bg-slate-950/45 backdrop-blur-sm no-print lg:hidden"></div>

        <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-40 w-[285px] -translate-x-full bg-white shadow-2xl transition-transform duration-300 no-print lg:relative lg:inset-auto lg:z-auto lg:w-[270px] lg:translate-x-0 lg:rounded-[2rem] lg:shadow-card overflow-hidden flex flex-col">
            <div class="p-6 lg:p-8 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <img src="{{ asset('assets/stmik-mardira-logo.jpg') }}" alt="Perpustakaan STMIK Mardira Indonesia" class="h-12 w-12 rounded-2xl object-contain bg-white p-1 border border-brand-100 shrink-0">
                    <div class="min-w-0">
                        <p class="text-sm font-extrabold text-brand-700 leading-tight truncate">Perpustakaan</p>
                        <p class="text-[11px] font-bold text-slate-500 leading-tight truncate">STMIK Mardira Indonesia</p>
                    </div>
                </div>
                <button type="button" id="closeSidebar" class="lg:hidden h-9 w-9 rounded-xl bg-slate-50 text-slate-500 hover:bg-brand-50 hover:text-brand-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="flex-1 overflow-y-auto">
                <nav class="space-y-1 py-2">
                    @php
                        $menus = [
                            ['route'=>'dashboard','match'=>'dashboard','icon'=>'fa-home','label'=>'Dashboard'],
                            ['route'=>'buku.index','match'=>'buku*','icon'=>'fa-book-open','label'=>'Katalog Buku'],
                            ['route'=>'kategori.index','match'=>'kategori*','icon'=>'fa-tags','label'=>'Kategori Buku'],
                            ['route'=>'anggota.index','match'=>'anggota*','icon'=>'fa-user-graduate','label'=>'Data Mahasiswa'],
                            ['route'=>'absensi.index','match'=>'absensi-pengunjung*','icon'=>'fa-id-card','label'=>'Absensi Pengunjung'],
                            ['route'=>'loans.index','match'=>'loans*','icon'=>'fa-exchange-alt','label'=>'Peminjaman/Pengembalian'],
                            ['route'=>'laporan.pengunjung.bulanan','match'=>'laporan/pengunjung-bulanan*','icon'=>'fa-users-viewfinder','label'=>'Laporan Pengunjung'],
                            ['route'=>'laporan.index','match'=>'laporan','icon'=>'fa-chart-column','label'=>'Laporan Lainnya'],
                        ];
                    @endphp
                    @foreach($menus as $m)
                        @if(\Illuminate\Support\Facades\Route::has($m['route']))
                            <a href="{{ route($m['route']) }}" class="nav-item {{ request()->is($m['match']) ? 'active' : '' }} flex items-center px-6 lg:px-8 py-3.5 text-sm font-semibold text-slate-500 border-l-4 border-transparent hover:bg-brand-50 hover:text-brand-700 transition-all">
                                <i class="fas {{ $m['icon'] }} w-7 text-lg"></i> <span class="truncate">{{ $m['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </nav>
            </div>
            <div class="p-5 lg:p-6">
                <div class="bg-surface rounded-2xl p-5 shadow-inner border border-brand-100/60">
                    <p class="text-xs font-semibold text-slate-600 leading-relaxed">Denda keterlambatan otomatis Rp2.000/hari dengan batas maksimal Rp3.000 per transaksi.</p>
                    @if(\Illuminate\Support\Facades\Route::has('laporan.pengunjung.bulanan'))
                        <a href="{{ route('laporan.pengunjung.bulanan') }}" class="mt-3 w-full bg-brand-600 text-white text-xs font-bold py-2.5 rounded-xl hover:bg-brand-700 transition-all flex items-center justify-center">Laporan Bulanan <i class="fas fa-arrow-right ml-2 text-[10px]"></i></a>
                    @endif
                </div>
                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-2 py-2 text-sm font-semibold text-slate-400 hover:text-rose-500 transition-all"><i class="fas fa-sign-out-alt w-7"></i> Keluar</button>
                </form>
            </div>
        </aside>

        <main class="h-full flex-1 flex flex-col min-w-0 overflow-hidden rounded-[1.5rem] lg:rounded-[2rem] bg-transparent">
            <header class="min-h-[4.75rem] flex items-center justify-between gap-4 px-1 sm:px-2 no-print flex-shrink-0 z-10 mb-2">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" id="openSidebar" class="h-11 w-11 shrink-0 rounded-2xl bg-white text-brand-700 shadow-card border border-brand-100 hover:bg-brand-50">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight truncate">@yield('page_title', 'Sistem Perpustakaan')</h1>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium line-clamp-2">@yield('page_description', 'Manajemen perpustakaan mahasiswa berbasis KTM, absensi, peminjaman, pengembalian, dan laporan pengunjung.')</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3 sm:space-x-5 shrink-0">
                    <div class="hidden md:flex bg-brand-100 text-brand-700 px-3 py-1 rounded-full text-xs font-bold items-center shadow-sm"><span class="w-2 h-2 bg-brand-600 rounded-full mr-2 animate-pulse"></span> Aktif</div>
                    <div class="w-10 h-10 rounded-full bg-brand-200 border-2 border-white shadow-sm overflow-hidden"><img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name ?? 'Admin') }}&background=fed7aa&color=7f151b" class="w-full h-full object-cover" alt="Admin"></div>
                </div>
            </header>
            <section class="flex-1 overflow-y-auto overflow-x-hidden pb-4 pr-0 sm:pr-1">
                @if(session('success'))<div class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-100 px-5 py-4 text-sm font-semibold text-emerald-700 shadow-card"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</div>@endif
                @if(session('error'))<div class="mb-4 rounded-2xl bg-rose-50 border border-rose-100 px-5 py-4 text-sm font-semibold text-rose-700 shadow-card"><i class="fas fa-circle-exclamation mr-2"></i>{{ session('error') }}</div>@endif
                @yield('content')
            </section>
        </main>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const openBtn = document.getElementById('openSidebar');
            const closeBtn = document.getElementById('closeSidebar');
            const links = sidebar ? sidebar.querySelectorAll('a') : [];

            function openSidebar() {
                if (window.innerWidth >= 1024) {
                    document.body.classList.remove('admin-sidebar-collapsed');
                    sidebar?.classList.remove('-translate-x-full');
                    return;
                }
                sidebar?.classList.remove('-translate-x-full');
                backdrop?.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeSidebar() {
                if (window.innerWidth >= 1024) {
                    document.body.classList.add('admin-sidebar-collapsed');
                    return;
                }
                sidebar?.classList.add('-translate-x-full');
                backdrop?.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            openBtn?.addEventListener('click', function () {
                if (window.innerWidth >= 1024) {
                    document.body.classList.toggle('admin-sidebar-collapsed');
                } else {
                    openSidebar();
                }
            });
            closeBtn?.addEventListener('click', closeSidebar);
            backdrop?.addEventListener('click', closeSidebar);
            links.forEach(link => link.addEventListener('click', () => {
                if (window.innerWidth < 1024) closeSidebar();
            }));
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) {
                    backdrop?.classList.add('hidden');
                    sidebar?.classList.remove('-translate-x-full');
                    document.body.classList.remove('overflow-hidden');
                } else {
                    sidebar?.classList.add('-translate-x-full');
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
