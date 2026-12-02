<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KasRumah — Dashboard Keuangan Dwiki & Lidya</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome 6 Free CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f9fafb;
        }
    </style>
</head>
<body class="text-slate-800 antialiased">

<!-- Backdrop Sidebar Mobile -->
<div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/40 z-30 hidden lg:hidden"></div>

<div class="min-h-screen flex">
    <!-- Sidebar (Desktop Collapsible & Mobile Drawer) -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-white border-r border-slate-200 transform -translate-x-full lg:translate-x-0 transition-all duration-200 ease-in-out flex flex-col justify-between shrink-0">
        <div>
            <!-- Brand Header -->
            <div class="h-16 flex items-center justify-between px-5 border-b border-slate-100">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-xs shrink-0">
                        <i class="fa-solid fa-wallet text-base"></i>
                    </div>
                    <span class="sidebar-label font-bold text-xl tracking-tight text-slate-900 whitespace-nowrap">KasRumah</span>
                </div>
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Menu Navigasi -->
            <div class="p-3.5">
                <p class="sidebar-label px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-3 whitespace-nowrap">Menu Utama</p>
                <nav class="space-y-1.5">
                    <a href="{{ route('dashboard') }}" title="Analytics & Kas" class="sidebar-item flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-indigo-50 text-indigo-600 font-medium text-sm">
                        <i class="fa-solid fa-chart-line w-5 text-center shrink-0"></i>
                        <span class="sidebar-label whitespace-nowrap">Analytics & Kas</span>
                    </a>
                    <button onclick="openModal('expense')" title="Catat Pengeluaran" class="sidebar-item w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-sm transition text-left">
                        <i class="fa-solid fa-arrow-trend-down w-5 text-center text-rose-500 shrink-0"></i>
                        <span class="sidebar-label whitespace-nowrap">Catat Pengeluaran</span>
                    </button>
                    <button onclick="openModal('income')" title="Catat Pemasukan" class="sidebar-item w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-sm transition text-left">
                        <i class="fa-solid fa-arrow-trend-up w-5 text-center text-emerald-500 shrink-0"></i>
                        <span class="sidebar-label whitespace-nowrap">Catat Pemasukan</span>
                    </button>
                    <a href="{{ route('debts.index') }}" title="Hutang ke Istri" class="sidebar-item flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-sm transition">
                        <i class="fa-solid fa-hand-holding-heart w-5 text-center text-indigo-500 shrink-0"></i>
                        <span class="sidebar-label whitespace-nowrap">Hutang ke Istri</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Profil Keluarga -->
        <div class="p-3.5 border-t border-slate-100">
            <div class="sidebar-profile flex items-center gap-3 px-2.5 py-2.5 rounded-xl bg-slate-50/70">
                <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-semibold text-sm shrink-0">
                    <i class="fa-solid fa-house-chimney-user"></i>
                </div>
                <div class="sidebar-label min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">Dwiki & Lidya</p>
                    <p class="text-xs text-slate-400 truncate">Family Finance</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header (Responsif dengan Toggle Desktop & Mobile) -->
        <header class="h-16 bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-20">
            <!-- Kiri: Tombol Toggle Sidebar (Aktif di Mobile & Desktop) + Judul Desktop -->
            <div class="flex items-center gap-3.5">
                <button onclick="toggleSidebar()" class="w-10 h-10 rounded-xl border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition" title="Toggle Menu">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
                <div class="hidden lg:block">
                    <h1 class="text-base font-semibold text-slate-900">Ringkasan Keuangan Bulanan</h1>
                </div>
            </div>

            <!-- Tengah (Khusus Mobile): Brand Logo -->
            <div class="flex lg:hidden items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center">
                    <i class="fa-solid fa-wallet text-sm"></i>
                </div>
                <span class="font-bold text-lg text-slate-900">KasRumah</span>
            </div>

            <!-- Kanan: Quick Action Mobile & Periode Desktop -->
            <div class="flex items-center gap-2.5">
                <button onclick="openModal('expense')" class="lg:hidden w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center hover:bg-indigo-700" title="Catat Transaksi">
                    <i class="fa-solid fa-plus"></i>
                </button>

                <div class="hidden sm:flex items-center gap-2 text-xs font-medium px-3 py-1.5 rounded-full bg-slate-100 text-slate-600">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Periode {{ \Carbon\Carbon::create($year, $month, 1)->translatedFormat('F Y') }}</span>
                </div>
            </div>
        </header>

        <!-- Area Konten Dashboard -->
        <main class="p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">

            <!-- Alert Notifikasi -->
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-2xl text-sm flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            <!-- Action & Filter Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <form method="GET" action="{{ route('dashboard') }}" class="grid grid-cols-2 sm:flex items-center gap-2 w-full sm:w-auto">
                    <div class="relative">
                        <select name="month" onchange="this.form.submit()" class="w-full appearance-none text-sm font-medium border border-slate-200 rounded-xl pl-3.5 pr-9 py-2.5 bg-white text-slate-700 focus:outline-none focus:border-indigo-500">
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                        <i class="fa-solid fa-chevron-down text-[11px] text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    <div class="relative">
                        <select name="year" onchange="this.form.submit()" class="w-full appearance-none text-sm font-medium border border-slate-200 rounded-xl pl-3.5 pr-9 py-2.5 bg-white text-slate-700 focus:outline-none focus:border-indigo-500">
                            @for ($y = 2025; $y <= 2028; $y++)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                        <i class="fa-solid fa-chevron-down text-[11px] text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </form>

                <div class="grid grid-cols-2 sm:flex items-center gap-2.5 w-full sm:w-auto">
                    <button onclick="openModal('expense')" class="flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2.5 px-4 rounded-xl transition shadow-xs">
                        <i class="fa-solid fa-minus text-xs"></i>
                        <span>Pengeluaran</span>
                    </button>
                    <button onclick="openModal('income')" class="flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-medium py-2.5 px-4 rounded-xl transition">
                        <i class="fa-solid fa-plus text-xs text-emerald-600"></i>
                        <span>Pemasukan</span>
                    </button>
                </div>
            </div>

            <!-- Baris 1: 4 Kartu KPI -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-5">
                <!-- Card 1: Sisa Saldo -->
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Sisa Saldo Bulan Ini</span>
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i class="fa-solid fa-scale-balanced text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-2xl font-bold tracking-tight {{ $netBalance >= 0 ? 'text-slate-900' : 'text-rose-600' }}">
                            Rp {{ number_format($netBalance, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $netBalance >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                            <i class="fa-solid {{ $netBalance >= 0 ? 'fa-check' : 'fa-triangle-exclamation' }} text-[10px]"></i>
                            {{ $netBalance >= 0 ? 'Surplus' : 'Defisit' }}
                        </span>
                        <span class="text-xs text-slate-400">Kas berjalan</span>
                    </div>
                </div>

                <!-- Card 2: Pemasukan Bulanan -->
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Pemasukan Bulanan</span>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i class="fa-solid fa-arrow-trend-up text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-2xl font-bold tracking-tight text-slate-900">
                            Rp {{ number_format($monthlyIncome, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-600">
                            <i class="fa-solid fa-plus text-[10px]"></i> Masuk
                        </span>
                        <span class="text-xs text-slate-400">Total dana diterima</span>
                    </div>
                </div>

                <!-- Card 3: Total Pengeluaran -->
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Total Pengeluaran</span>
                        <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                            <i class="fa-solid fa-arrow-trend-down text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-2xl font-bold tracking-tight text-slate-900">
                            Rp {{ number_format($monthlyExpense, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-rose-50 text-rose-600">
                            <i class="fa-solid fa-minus text-[10px]"></i> Keluar
                        </span>
                        <span class="text-xs text-slate-400">{{ $transactions->where('type', 'expense')->count() }} transaksi</span>
                    </div>
                </div>

                <!-- Card 4: Rasio Tabungan -->
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Rasio Tabungan</span>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <i class="fa-solid fa-piggy-bank text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-2xl font-bold tracking-tight text-slate-900">{{ $savingRate }}%</p>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $savingRate >= 30 ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                            {{ $savingRate >= 30 ? 'Ideal' : 'Target 30%' }}
                        </span>
                        <span class="text-xs text-slate-400">Dari pemasukan</span>
                    </div>
                </div>
            </div>

            <!-- Baris 2: Grafik Cashflow Full-Width -->
            <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Cashflow Analytics</h2>
                        <p class="text-xs text-slate-400">Tren pemasukan dan pengeluaran dalam 6 bulan terakhir</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs font-medium">
                        <span class="flex items-center gap-1.5 text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span> Pemasukan
                        </span>
                        <span class="flex items-center gap-1.5 text-slate-600">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Pengeluaran
                        </span>
                    </div>
                </div>

                <div class="h-64 sm:h-72 w-full">
                    <canvas id="cashflowChart"></canvas>
                </div>
            </div>

            <!-- Baris 3: Alokasi Budget Pos & Riwayat Transaksi Terbaru -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Kiri (5 Kolom): Alokasi Budget Pos -->
                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">Alokasi Budget Pos</h3>
                            <p class="text-xs text-slate-400">Batas pengeluaran per kategori bulan ini</p>
                        </div>
                        <div class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 flex items-center justify-center">
                            <i class="fa-solid fa-sliders text-xs"></i>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @foreach($budgetCategories as $cat)
                            <div>
                                <div class="flex justify-between items-center text-xs font-medium mb-1.5">
                                    <span class="text-slate-700">{{ $cat->name }}</span>
                                    <span class="text-slate-500">
                                        Rp {{ number_format($cat->spent, 0, ',', '.') }}
                                        <span class="text-slate-400">/ {{ number_format($cat->monthly_budget, 0, ',', '.') }}</span>
                                    </span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                    <div class="h-2 rounded-full transition-all duration-300 {{ $cat->percentage >= 85 ? 'bg-rose-500' : ($cat->percentage >= 60 ? 'bg-amber-500' : 'bg-indigo-600') }}"
                                         style="width: {{ $cat->percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Kanan (7 Kolom): Riwayat Transaksi Bulan Ini -->
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 overflow-hidden flex flex-col">
                    <div class="p-5 sm:px-6 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900">Riwayat Transaksi</h3>
                            <p class="text-xs text-slate-400">Catatan pemasukan & pengeluaran bulan terpilih</p>
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600">
                            {{ $transactions->count() }} Data
                        </span>
                    </div>

                    <div class="overflow-x-auto flex-1">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/70 text-[11px] font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                                    <th class="py-3 px-5">Keterangan</th>
                                    <th class="py-3 px-3">Kategori</th>
                                    <th class="py-3 px-3 text-right">Nominal</th>
                                    <th class="py-3 px-5 text-center">Hapus</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm">
                                @forelse($transactions as $trx)
                                    <tr class="hover:bg-slate-50/60 transition">
                                        <td class="py-3.5 px-5">
                                            <p class="font-medium text-slate-800">{{ $trx->description }}</p>
                                            <p class="text-xs text-slate-400 mt-0.5">
                                                {{ $trx->user_name }} &bull; {{ $trx->transaction_date->format('d M, H:i') }}
                                            </p>
                                        </td>
                                        <td class="py-3.5 px-3">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-600">
                                                {{ $trx->category->name ?? 'Umum' }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-3 text-right font-semibold whitespace-nowrap {{ $trx->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                            {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-5 text-center">
                                            <form action="{{ route('transactions.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-8 h-8 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition inline-flex items-center justify-center" title="Hapus">
                                                    <i class="fa-regular fa-trash-can text-xs"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-12 text-center text-slate-400 text-sm">
                                            <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                                                <i class="fa-regular fa-folder-open"></i>
                                            </div>
                                            Belum ada transaksi tercatat di bulan ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- Modal Tambah Transaksi -->
<div id="trxModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <span id="modalIconWrap" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                    <i id="modalIcon" class="fa-solid fa-arrow-trend-down text-sm"></i>
                </span>
                <h3 id="modalTitle" class="text-base font-semibold text-slate-900">Catat Transaksi</h3>
            </div>
            <button onclick="closeModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('transactions.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <input type="hidden" name="type" id="trxType" value="expense">

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Dicatat Oleh</label>
                    <select name="user_name" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none focus:border-indigo-500">
                        <option value="Dwiki">Dwiki</option>
                        <option value="Lidya">Lidya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Kategori</label>
                    <select name="category_id" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none focus:border-indigo-500">
                        @foreach($allCategories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1.5">Nominal (Rp)</label>
                <input type="number" name="amount" required min="1" placeholder="Contoh: 50000" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1.5">Keterangan</label>
                <input type="text" name="description" required placeholder="Contoh: Belanja sayur mingguan" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl transition">Batal</button>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    let isDesktopCollapsed = false;

    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');

        if (window.innerWidth >= 1024) {
            // Mode Desktop: Collapse / Expand Sidebar
            isDesktopCollapsed = !isDesktopCollapsed;
            sidebar.classList.toggle('w-64', !isDesktopCollapsed);
            sidebar.classList.toggle('w-20', isDesktopCollapsed);

            document.querySelectorAll('.sidebar-label').forEach(el => {
                el.classList.toggle('hidden', isDesktopCollapsed);
            });

            document.querySelectorAll('.sidebar-item').forEach(el => {
                el.classList.toggle('justify-center', isDesktopCollapsed);
                el.classList.toggle('px-0', isDesktopCollapsed);
                el.classList.toggle('px-3.5', !isDesktopCollapsed);
            });

            const profile = document.querySelector('.sidebar-profile');
            if (profile) {
                profile.classList.toggle('justify-center', isDesktopCollapsed);
                profile.classList.toggle('px-0', isDesktopCollapsed);
                profile.classList.toggle('px-2.5', !isDesktopCollapsed);
            }
        } else {
            // Mode Mobile: Slide Drawer
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    }

    function openModal(type) {
        const sidebar = document.getElementById('sidebar');
        if (!sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
            toggleSidebar();
        }

        document.getElementById('trxType').value = type;
        const title = document.getElementById('modalTitle');
        const iconWrap = document.getElementById('modalIconWrap');
        const icon = document.getElementById('modalIcon');

        if (type === 'income') {
            title.innerText = 'Catat Pemasukan Baru';
            iconWrap.className = 'w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center';
            icon.className = 'fa-solid fa-arrow-trend-up text-sm';
        } else {
            title.innerText = 'Catat Pengeluaran Baru';
            iconWrap.className = 'w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center';
            icon.className = 'fa-solid fa-arrow-trend-down text-sm';
        }

        const modal = document.getElementById('trxModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('trxModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Grafik Area Halus
    const ctx = document.getElementById('cashflowChart').getContext('2d');
    const incomeGradient = ctx.createLinearGradient(0, 0, 0, 280);
    incomeGradient.addColorStop(0, 'rgba(79, 70, 229, 0.22)');
    incomeGradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

    const expenseGradient = ctx.createLinearGradient(0, 0, 0, 280);
    expenseGradient.addColorStop(0, 'rgba(244, 63, 94, 0.16)');
    expenseGradient.addColorStop(1, 'rgba(244, 63, 94, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [
                {
                    label: 'Pemasukan',
                    data: @json($incomeSeries),
                    borderColor: '#4f46e5',
                    backgroundColor: incomeGradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#4f46e5'
                },
                {
                    label: 'Pengeluaran',
                    data: @json($expenseSeries),
                    borderColor: '#f43f5e',
                    backgroundColor: expenseGradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#f43f5e'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    border: { display: false },
                    ticks: {
                        color: '#94a3b8',
                        font: { size: 11 },
                        callback: function(value) {
                            if (value >= 1000000) return 'Rp ' + (value / 1000000) + 'jt';
                            if (value >= 1000) return 'Rp ' + (value / 1000) + 'rb';
                            return 'Rp ' + value;
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { color: '#94a3b8', font: { size: 11 } }
                }
            }
        }
    });
</script>
</body>
</html>