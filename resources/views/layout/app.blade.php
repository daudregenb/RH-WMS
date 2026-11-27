<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RH-WMS | Warehouse Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dongker-dark: #071930;
            --dongker-main: #0D2B52;
            --dongker-mid: #163E73;
            --dongker-accent: #1E56A0;
            --glass-bg: rgba(255, 255, 255, 0.80);
            --glass-border: rgba(255, 255, 255, 0.94);
            --text-main: #091D38;
            --text-muted: #4A6587;
            --bubble-shadow:
                0 16px 34px rgba(7, 25, 48, 0.11),
                0 4px 10px rgba(13, 43, 82, 0.06),
                inset 0 2px 5px rgba(255, 255, 255, 0.95);
        }

        /* SCROLLBAR TRANSPARAN & NUANSA BIRU DONGKER */
        html {
            scrollbar-width: thin;
            scrollbar-color: rgba(13, 43, 82, 0.35) transparent;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track,
        ::-webkit-scrollbar-corner,
        ::-webkit-scrollbar-button {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(13, 43, 82, 0.28);
            border-radius: 999px;
            border: 2px solid transparent;
            background-clip: content-box;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(13, 43, 82, 0.55);
            background-clip: content-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at 88% 12%, rgba(30, 86, 160, 0.18) 0%, transparent 42%),
                radial-gradient(circle at 18% 88%, rgba(13, 43, 82, 0.15) 0%, transparent 45%),
                linear-gradient(135deg, #DCE8F8 0%, #CADDF6 52%, #DCE8F8 100%);
            color: var(--text-main);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* SIDEBAR BIRU DONGKER GLASS BUBBLE */
        .sidebar-navy {
            width: 268px;
            min-width: 268px;
            height: calc(100vh - 32px);
            position: sticky;
            top: 16px;
            margin: 16px 0 16px 16px;
            background: linear-gradient(170deg, #061529 0%, #0C284C 55%, #143A6B 100%);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 32px;
            color: #FFFFFF;
            box-shadow:
                0 20px 42px rgba(6, 21, 41, 0.32),
                inset 0 2px 6px rgba(255, 255, 255, 0.20);
            transition: width 0.28s cubic-bezier(0.4, 0, 0.2, 1), min-width 0.28s cubic-bezier(0.4, 0, 0.2, 1), padding 0.28s ease;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-navy::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-navy::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.22);
        }

        .sidebar-navy.collapsed {
            width: 86px;
            min-width: 86px;
            padding-left: 12px !important;
            padding-right: 12px !important;
        }

        .brand-bubble {
            width: 44px;
            height: 44px;
            background: linear-gradient(145deg, rgba(147, 197, 253, 0.35), rgba(255, 255, 255, 0.12));
            border: 1.5px solid rgba(255, 255, 255, 0.45);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.24), inset 0 2px 5px rgba(255, 255, 255, 0.35);
            flex-shrink: 0;
        }

        .btn-toggle-mini {
            width: 30px;
            height: 30px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            background: rgba(255, 255, 255, 0.14);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .btn-toggle-mini:hover {
            background: #FFFFFF;
            color: var(--dongker-dark);
        }

        .sidebar-navy.collapsed .brand-header {
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-navy.collapsed .user-info-text,
        .sidebar-navy.collapsed .nav-label,
        .sidebar-navy.collapsed .submenu-bubble,
        .sidebar-navy.collapsed .chevron-icon {
            display: none !important;
        }

        .sidebar-navy.collapsed .user-card-sidebar {
            justify-content: center;
            padding: 10px;
        }

        .sidebar-navy.collapsed .nav-bubble {
            justify-content: center;
            padding: 12px;
        }

        .nav-bubble {
            color: rgba(255, 255, 255, 0.85);
            padding: 12px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
            text-decoration: none;
            transition: all 0.22s ease;
            white-space: nowrap;
        }

        .nav-bubble:hover {
            background: rgba(255, 255, 255, 0.16);
            color: #FFFFFF;
            transform: translateX(3px);
        }

        .nav-bubble.active {
            background: linear-gradient(135deg, #FFFFFF 0%, #E6F0FC 100%);
            color: var(--dongker-dark);
            font-weight: 700;
            box-shadow: 0 10px 22px rgba(4, 15, 31, 0.30);
        }

        .submenu-bubble a {
            display: block;
            color: rgba(255, 255, 255, 0.78);
            font-size: 0.83rem;
            padding: 8px 14px 8px 42px;
            border-radius: 14px;
            text-decoration: none;
            margin-bottom: 3px;
            transition: 0.2s;
            white-space: nowrap;
        }

        .submenu-bubble a:hover,
        .submenu-bubble a.active-sub {
            color: #FFFFFF;
            background: rgba(147, 197, 253, 0.24);
            font-weight: 600;
        }

        /* KARTU USER DI BAGIAN BAWAH SIDEBAR */
        .user-card-sidebar {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 20px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 16px;
            box-shadow: inset 0 1px 4px rgba(255, 255, 255, 0.15);
        }

        .user-avatar-bubble {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3B82F6 0%, #0D2B52 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.82rem;
            color: #FFFFFF;
            flex-shrink: 0;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 24px 32px 36px 24px;
        }

        .glass-bubble {
            background: var(--glass-bg);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1.5px solid var(--glass-border);
            border-radius: 28px;
            box-shadow: var(--bubble-shadow);
            padding: 24px;
        }

        /* KARTU KPI BUBBLE NUANSA BIRU DONGKER & PENDUKUNG TEGAS */
        .kpi-navy-deep {
            background: linear-gradient(135deg, #B5CEF2 0%, #8DB4EC 100%);
            border-color: rgba(255, 255, 255, 0.95);
        }

        .kpi-navy-sky {
            background: linear-gradient(135deg, #B2DCF7 0%, #84C4F0 100%);
            border-color: rgba(255, 255, 255, 0.95);
        }

        .kpi-navy-amber {
            background: linear-gradient(135deg, #FDE2A6 0%, #F9C766 100%);
            border-color: rgba(255, 255, 255, 0.95);
        }

        .kpi-navy-mint {
            background: linear-gradient(135deg, #AFECD9 0%, #7ED9BE 100%);
            border-color: rgba(255, 255, 255, 0.95);
        }

        .btn-navy-bubble {
            background: linear-gradient(135deg, #163E73 0%, #071930 100%);
            color: #FFFFFF;
            border: 1px solid rgba(255, 255, 255, 0.32);
            border-radius: 50px;
            padding: 10px 22px;
            font-weight: 600;
            box-shadow: 0 10px 20px rgba(7, 25, 48, 0.28), inset 0 1px 2px rgba(255, 255, 255, 0.35);
            transition: all 0.2s ease;
        }

        .btn-navy-bubble:hover {
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(7, 25, 48, 0.38);
        }

        .search-glass {
            background: rgba(255, 255, 255, 0.90);
            backdrop-filter: blur(10px);
            border: 1.5px solid #FFFFFF;
            border-radius: 50px;
            padding: 10px 22px;
            box-shadow: 0 8px 20px rgba(7, 25, 48, 0.08);
            width: 300px;
            font-size: 0.88rem;
            color: var(--text-main);
        }

        .search-glass:focus {
            outline: 2px solid rgba(22, 62, 115, 0.35);
        }

        .table-bubble {
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .table-bubble thead th {
            border: none;
            color: var(--text-muted);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 0 14px;
            white-space: nowrap;
        }

        .table-bubble tbody tr {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 6px 14px rgba(7, 25, 48, 0.05);
        }

        .table-bubble tbody td {
            border: none;
            padding: 14px;
            vertical-align: middle;
        }

        .table-bubble tbody td:first-child {
            border-top-left-radius: 18px;
            border-bottom-left-radius: 18px;
        }

        .table-bubble tbody td:last-child {
            border-top-right-radius: 18px;
            border-bottom-right-radius: 18px;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR BIRU DONGKER -->
    <aside id="sidebarNavy" class="sidebar-navy p-3 d-flex flex-column">
        <!-- Logo + Tombol Buka-Tutup Samping -->
        <div class="brand-header d-flex align-items-center justify-content-between mb-3 px-1 pt-1">
            <div class="brand-bubble">WMS</div>

            <button type="button" id="btnToggleSidebar" class="btn-toggle-mini" title="Buka / Tutup Sidebar">
                <i id="toggleIcon" class="bi bi-chevron-left"></i>
            </button>
        </div>

        <!-- Menu Utama -->
        <nav class="flex-grow-1">
            <a href="{{ url('/') }}" class="nav-bubble {{ request()->is('/') ? 'active' : '' }}" title="Dashboard">
                <i class="bi bi-grid-1x2-fill fs-6"></i>
                <span class="nav-label">Dashboard</span>
            </a>

            <a href="#menuPurchase" data-bs-toggle="collapse" class="nav-bubble {{ request()->is('purchase*') ? 'active' : '' }}" title="Purchase">
                <i class="bi bi-bag-check-fill fs-6"></i>
                <span class="nav-label flex-grow-1">Purchase</span>
                <i class="bi bi-chevron-down chevron-icon small"></i>
            </a>
            <div class="collapse show submenu-bubble mb-2" id="menuPurchase">
                <a href="{{ url('/purchase/po') }}" class="{{ request()->is('purchase/po*') ? 'active-sub' : '' }}">Purchase Order (PO)</a>
                <a href="{{ url('/purchase/receipt') }}" class="{{ request()->is('purchase/receipt*') ? 'active-sub' : '' }}">Goods Receipt</a>
            </div>

            <a href="#menuInventory" data-bs-toggle="collapse" class="nav-bubble {{ request()->is('inventory*') ? 'active' : '' }}" title="Inventory">
                <i class="bi bi-box-seam-fill fs-6"></i>
                <span class="nav-label flex-grow-1">Inventory</span>
                <i class="bi bi-chevron-down chevron-icon small"></i>
            </a>
            <div class="collapse show submenu-bubble mb-2" id="menuInventory">
                <a href="{{ url('/inventory/inbound') }}" class="{{ request()->is('inventory/inbound*') ? 'active-sub' : '' }}">Barang Masuk</a>
                <a href="{{ url('/inventory/outbound') }}" class="{{ request()->is('inventory/outbound*') ? 'active-sub' : '' }}">Barang Keluar</a>
                <a href="{{ url('/inventory/stock') }}" class="{{ request()->is('inventory/stock*') ? 'active-sub' : '' }}">Sisa Stok</a>
                <a href="{{ url('/inventory/opname') }}" class="{{ request()->is('inventory/opname*') ? 'active-sub' : '' }}">Stock Opname & Adjustment</a>
                <a href="{{ url('/inventory/master') }}" class="{{ request()->is('inventory/master*') ? 'active-sub' : '' }}">Master Data Barang</a>
            </div>
        </nav>

        <!-- Profil User di Bawah -->
        <div class="user-card-sidebar" title="Daud Regen Bawole • Admin">
            <div class="user-avatar-bubble">DR</div>
            <div class="user-info-text overflow-hidden">
                <div class="fw-bold text-truncate" style="font-size: 0.82rem;">Daud Regen Bawole</div>
                <div class="d-flex align-items-center gap-1" style="font-size: 0.72rem; opacity: 0.85;">
                    <span class="rounded-circle bg-info d-inline-block" style="width: 7px; height: 7px;"></span>
                    <span>Admin</span>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <header class="d-flex justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">@yield('header_title', 'Dashboard Warehouse')</h3>
                <p class="text-muted small mb-0">Ringkasan Pengadaan & Pergerakan Stok Gudang</p>
            </div>

            <div class="d-flex align-items-center gap-3">
                <input type="text" class="search-glass" placeholder="Cari SKU, Nama Barang, atau No. PO...">
            </div>
        </header>

        <main>
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebarEl = document.getElementById('sidebarNavy');
    const toggleBtn = document.getElementById('btnToggleSidebar');
    const toggleIcon = document.getElementById('toggleIcon');

    function syncToggleIcon() {
        const isCollapsed = sidebarEl.classList.contains('collapsed');
        toggleIcon.className = isCollapsed ? 'bi bi-chevron-right' : 'bi bi-chevron-left';
    }

    if (sessionStorage.getItem('rh_wms_sidebar_collapsed') === 'true') {
        sidebarEl.classList.add('collapsed');
    }
    syncToggleIcon();

    toggleBtn.addEventListener('click', () => {
        sidebarEl.classList.toggle('collapsed');
        sessionStorage.setItem('rh_wms_sidebar_collapsed', sidebarEl.classList.contains('collapsed'));
        syncToggleIcon();
    });
</script>
</body>
</html>