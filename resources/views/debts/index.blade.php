<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hutang ke Istri — KasRumah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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

            <div class="p-3.5">
                <p class="sidebar-label px-3 text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-3 whitespace-nowrap">Menu Utama</p>
                <nav class="space-y-1.5">
                    <a href="{{ route('dashboard') }}" title="Analytics & Kas" class="sidebar-item flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-sm transition">
                        <i class="fa-solid fa-chart-line w-5 text-center shrink-0"></i>
                        <span class="sidebar-label whitespace-nowrap">Analytics & Kas</span>
                    </a>
                    <a href="{{ route('debts.index') }}" title="Hutang ke Istri" class="sidebar-item flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-indigo-50 text-indigo-600 font-medium text-sm">
                        <i class="fa-solid fa-hand-holding-heart w-5 text-center shrink-0"></i>
                        <span class="sidebar-label whitespace-nowrap">Hutang ke Istri</span>
                    </a>
                </nav>
            </div>
        </div>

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
        <!-- Top Header -->
        <header class="h-16 bg-white border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3.5">
                <button onclick="toggleSidebar()" class="w-10 h-10 rounded-xl border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition" title="Toggle Menu">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
                <div class="hidden lg:block">
                    <h1 class="text-base font-semibold text-slate-900">Catatan Hutang & Talangan ke Istri</h1>
                </div>
            </div>

            <div class="flex lg:hidden items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center">
                    <i class="fa-solid fa-hand-holding-heart text-sm"></i>
                </div>
                <span class="font-bold text-lg text-slate-900">Hutang Istri</span>
            </div>

            <button onclick="openDebtModal()" class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-3.5 rounded-xl transition shadow-xs">
                <i class="fa-solid fa-plus text-xs"></i>
                <span class="hidden sm:inline">Tambah Catatan</span>
            </button>
        </header>

        <!-- Area Konten -->
        <main class="p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">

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

            <!-- 3 Kartu Ringkasan -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 lg:gap-5">
                <!-- Total Belum Lunas -->
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Total Belum Dibayar</span>
                        <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                            <i class="fa-solid fa-clock-rotate-left text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-2xl font-bold tracking-tight text-rose-600">
                            Rp {{ number_format($totalUnpaid, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-rose-50 text-rose-600">
                            {{ $unpaidCount }} Item
                        </span>
                        <span class="text-xs text-slate-400">Tanggungan ke Mba Lidya</span>
                    </div>
                </div>

                <!-- Total Sudah Lunas -->
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Total Sudah Dilunasi</span>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <i class="fa-solid fa-circle-check text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-2xl font-bold tracking-tight text-slate-900">
                            Rp {{ number_format($totalPaid, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-600">
                            Selesai
                        </span>
                        <span class="text-xs text-slate-400">Riwayat pembayaran lunas</span>
                    </div>
                </div>

                <!-- Status Kewajiban -->
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-500">Status Tanggungan</span>
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <i class="fa-solid fa-heart text-sm"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <p class="text-xl font-bold tracking-tight text-slate-900">
                            {{ $totalUnpaid == 0 ? 'Aman / Lunas Semua' : 'Ada Tanggungan' }}
                        </p>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $totalUnpaid == 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                            <i class="fa-solid {{ $totalUnpaid == 0 ? 'fa-face-smile' : 'fa-bell' }} text-[10px]"></i>
                            {{ $totalUnpaid == 0 ? 'Clear' : 'Perlu Dilunasi' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Filter Tab + Live Search + Tabel List Hutang -->
<div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden">
    <div class="p-5 sm:px-6 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-semibold text-slate-900">Daftar Hutang / Talangan ke Istri</h2>
            <p class="text-xs text-slate-400">Filter status atau cari keterangan secara langsung tanpa reload</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <!-- Live Search Input -->
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass text-xs text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" id="debtSearchInput" onkeyup="filterDebts()" placeholder="Cari catatan..."
                    class="w-full sm:w-52 pl-9 pr-3.5 py-1.5 text-xs border border-slate-200 rounded-xl bg-slate-50/50 focus:bg-white focus:outline-none focus:border-indigo-500 transition">
            </div>

            <!-- Tab Filter Real-Time -->
            <div class="inline-flex p-1 rounded-xl bg-slate-100 text-xs font-medium self-start sm:self-auto" id="filterTabs">
                <button type="button" onclick="setStatusFilter('all', this)"
                    class="filter-btn px-3 py-1.5 rounded-lg transition bg-white text-slate-900 shadow-2xs">
                    Semua (<span id="countAll">{{ $debts->count() }}</span>)
                </button>
                <button type="button" onclick="setStatusFilter('unpaid', this)"
                    class="filter-btn px-3 py-1.5 rounded-lg transition text-slate-500 hover:text-slate-700">
                    Belum Lunas (<span id="countUnpaid">{{ $debts->where('status', 'unpaid')->count() }}</span>)
                </button>
                <button type="button" onclick="setStatusFilter('paid', this)"
                    class="filter-btn px-3 py-1.5 rounded-lg transition text-slate-500 hover:text-slate-700">
                    Lunas (<span id="countPaid">{{ $debts->where('status', 'paid')->count() }}</span>)
                </button>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/70 text-[11px] font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                    <th class="py-3.5 px-6">Keterangan</th>
                    <th class="py-3.5 px-4">Tanggal</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Nominal</th>
                    <th class="py-3.5 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="debtTableBody" class="divide-y divide-slate-100 text-sm">
                @foreach($debts as $debt)
                    <tr class="debt-row hover:bg-slate-50/60 transition {{ $debt->status === 'paid' ? 'bg-slate-50/30' : '' }}"
                        data-status="{{ $debt->status }}"
                        data-search="{{ strtolower($debt->title . ' ' . ($debt->notes ?? '')) }}">
                        <td class="py-4 px-6">
                            <p class="font-medium {{ $debt->status === 'paid' ? 'line-through text-slate-400' : 'text-slate-800' }}">
                                {{ $debt->title }}
                            </p>
                            @if($debt->notes)
                                <p class="text-xs text-slate-400 mt-0.5">{{ $debt->notes }}</p>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-500 whitespace-nowrap">
                            {{ $debt->debt_date->format('d M Y') }}
                            @if($debt->paid_at)
                                <span class="block text-[11px] text-emerald-600">Lunas: {{ $debt->paid_at->format('d M Y') }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            @if($debt->status === 'unpaid')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-600">
                                    <i class="fa-solid fa-clock text-[10px]"></i> Belum Lunas
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-600">
                                    <i class="fa-solid fa-check text-[10px]"></i> Lunas
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-right font-semibold whitespace-nowrap {{ $debt->status === 'unpaid' ? 'text-rose-600' : 'text-slate-400' }}">
                            Rp {{ number_format($debt->amount, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-6 text-center whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <form action="{{ route('debts.toggle', $debt->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-medium transition inline-flex items-center gap-1 {{ $debt->status === 'unpaid' ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}"
                                        title="{{ $debt->status === 'unpaid' ? 'Tandai Lunas' : 'Batalkan Lunas' }}">
                                        <i class="fa-solid {{ $debt->status === 'unpaid' ? 'fa-check' : 'fa-rotate-left' }}"></i>
                                        <span class="hidden sm:inline">{{ $debt->status === 'unpaid' ? 'Lunasi' : 'Batal' }}</span>
                                    </button>
                                </form>

                                <form action="{{ route('debts.destroy', $debt->id) }}" method="POST" onsubmit="return confirm('Hapus catatan hutang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition inline-flex items-center justify-center" title="Hapus">
                                        <i class="fa-regular fa-trash-can text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach

                <!-- Baris Kosong Dinamis (Muncul otomatis jika hasil filter = 0) -->
                <tr id="emptyDebtRow" class="{{ $debts->count() > 0 ? 'hidden' : '' }}">
                    <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2.5">
                            <i class="fa-solid fa-hand-holding-heart"></i>
                        </div>
                        <span id="emptyDebtText">Belum ada catatan hutang ke istri.</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

        </main>
    </div>
</div>

<!-- Modal Tambah Catatan Hutang -->
<div id="debtModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs hidden items-center justify-center p-4 z-50">
    <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i class="fa-solid fa-hand-holding-heart text-sm"></i>
                </span>
                <h3 class="text-base font-semibold text-slate-900">Catat Hutang ke Istri</h3>
            </div>
            <button onclick="closeDebtModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('debts.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1.5">Keperluan / Keterangan</label>
                <input type="text" name="title" required placeholder="Contoh: Talangan belanja Shopee / bayar token" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Nominal (Rp)</label>
                    <input type="number" name="amount" required min="1" placeholder="150000" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1.5">Tanggal</label>
                    <input type="date" name="debt_date" required value="{{ date('Y-m-d') }}" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-indigo-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1.5">Catatan Tambahan (Opsional)</label>
                <input type="text" name="notes" placeholder="Contoh: Transfer ke rekening BCA Lidya" class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-indigo-500">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeDebtModal()" class="px-4 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl transition">Batal</button>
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
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    }

    function openDebtModal() {
        const modal = document.getElementById('debtModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDebtModal() {
        const modal = document.getElementById('debtModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    let currentStatusFilter = 'all';

function setStatusFilter(status, btnElement) {
    currentStatusFilter = status;

    // Reset tampilan semua tombol tab
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.className = 'filter-btn px-3 py-1.5 rounded-lg transition text-slate-500 hover:text-slate-700';
    });

    // Aktifkan tombol tab yang dipilih
    if (status === 'unpaid') {
        btnElement.className = 'filter-btn px-3 py-1.5 rounded-lg transition bg-white text-rose-600 shadow-2xs';
    } else if (status === 'paid') {
        btnElement.className = 'filter-btn px-3 py-1.5 rounded-lg transition bg-white text-emerald-600 shadow-2xs';
    } else {
        btnElement.className = 'filter-btn px-3 py-1.5 rounded-lg transition bg-white text-slate-900 shadow-2xs';
    }

    filterDebts();
}

function filterDebts() {
    const keyword = document.getElementById('debtSearchInput').value.toLowerCase().trim();
    const rows = document.querySelectorAll('.debt-row');
    let visibleCount = 0;

    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        const rowText = row.getAttribute('data-search');

        const matchStatus = (currentStatusFilter === 'all') || (rowStatus === currentStatusFilter);
        const matchSearch = (keyword === '') || rowText.includes(keyword);

        if (matchStatus && matchSearch) {
            row.classList.remove('hidden');
            visibleCount++;
        } else {
            row.classList.add('hidden');
        }
    });

    const emptyRow = document.getElementById('emptyDebtRow');
    const emptyText = document.getElementById('emptyDebtText');

    if (visibleCount === 0) {
        emptyRow.classList.remove('hidden');
        if (keyword !== '') {
            emptyText.innerText = 'Tidak ditemukan catatan yang cocok dengan pencarian "' + keyword + '".';
        } else if (currentStatusFilter === 'unpaid') {
            emptyText.innerText = 'Semua tanggungan ke istri sudah lunas!';
        } else if (currentStatusFilter === 'paid') {
            emptyText.innerText = 'Belum ada riwayat catatan yang dilunasi.';
        } else {
            emptyText.innerText = 'Belum ada catatan hutang ke istri.';
        }
    } else {
        emptyRow.classList.add('hidden');
    }
}
</script>
</body>
</html>