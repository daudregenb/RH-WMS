@extends('layout.app')
@section('header_title', 'Dashboard Warehouse')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="glass-bubble kpi-navy-deep d-flex align-items-center gap-3">
            <div class="bg-white p-3 rounded-4 shadow-sm fs-4" style="color: #0F294A;">
                <i class="bi bi-boxes"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">{{ number_format($totalSku) }}</h4>
                <small class="text-muted fw-semibold">Total Master SKU</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-bubble kpi-navy-sky d-flex align-items-center gap-3">
            <div class="bg-white p-3 rounded-4 shadow-sm fs-4" style="color: #1B5E9E;">
                <i class="bi bi-archive-fill"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">{{ number_format($totalStock) }}</h4>
                <small class="text-muted fw-semibold">Total Sisa Stok</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-bubble kpi-navy-amber d-flex align-items-center gap-3">
            <div class="bg-white p-3 rounded-4 shadow-sm fs-4 text-warning">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">{{ number_format($pendingPo) }} PO</h4>
                <small class="text-muted fw-semibold">Menunggu Receipt</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="glass-bubble kpi-navy-mint d-flex align-items-center gap-3">
            <div class="bg-white p-3 rounded-4 shadow-sm fs-4 text-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0">{{ $lowStockItems->count() }} SKU</h4>
                <small class="text-muted fw-semibold">Stok Menipis</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="glass-bubble h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Aktivitas Mutasi Gudang Terbaru</h5>
                    <small class="text-muted">Pergerakan barang masuk, keluar, dan stock opname / adjustment</small>
                </div>
                <a href="{{ url('/inventory/stock') }}" class="btn-navy-bubble text-decoration-none small">
                    Lihat Kartu Stok
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bubble">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Tipe</th>
                            <th>Qty / Selisih</th>
                            <th>Sisa</th>
                            <th>Referensi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMovements as $move)
                        <tr>
                            <td class="small fw-semibold">{{ $move->movement_date }}</td>
                            <td>
                                <span class="badge rounded-pill px-2 me-1" style="background: #DCE7F7; color: #0F294A;">
                                    {{ $move->item->sku }}
                                </span>
                                <span class="fw-bold">{{ $move->item->name }}</span>
                            </td>
                            <td>
                                @if($move->type === 'in')
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3">Masuk</span>
                                @elseif($move->type === 'out')
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Keluar</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">Opname / Adj</span>
                                @endif
                            </td>
                            <td class="fw-bold {{ ($move->type === 'in' || ($move->type === 'adjustment' && $move->qty >= 0)) ? 'text-success' : 'text-danger' }}">
                                @if($move->type === 'in')
                                    +{{ $move->qty }}
                                @elseif($move->type === 'out')
                                    -{{ $move->qty }}
                                @else
                                    {{ $move->qty >= 0 ? '+' : '' }}{{ $move->qty }}
                                @endif
                            </td>
                            <td class="fw-bold">{{ $move->balance_after }}</td>
                            <td class="small text-muted">{{ $move->reference_no }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada transaksi mutasi barang.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4 d-flex flex-column gap-4">
        <div class="glass-bubble">
            <h6 class="fw-bold mb-3">
                <i class="bi bi-bell-fill text-danger me-1"></i> Peringatan Stok Minimum
            </h6>

            @forelse($lowStockItems as $item)
                <div class="d-flex justify-content-between align-items-center p-3 mb-2 rounded-4" style="background: rgba(255, 255, 255, 0.85);">
                    <div>
                        <div class="fw-bold small">{{ $item->name }}</div>
                        <small class="text-muted">{{ $item->sku }} • Min: {{ $item->min_stock }} {{ $item->unit }}</small>
                    </div>
                    <span class="badge bg-danger rounded-pill px-3">Sisa: {{ $item->current_stock }}</span>
                </div>
            @empty
                <div class="p-3 rounded-4 text-center small text-muted" style="background: rgba(255,255,255,0.75);">
                    Semua stok barang dalam batas aman.
                </div>
            @endforelse
        </div>

        <div class="glass-bubble">
            <h6 class="fw-bold mb-3">Aksi Cepat Gudang</h6>
            <div class="d-grid gap-2">
                <a href="{{ url('/purchase/po') }}" class="btn-navy-bubble text-center text-decoration-none">
                    + Buat Purchase Order (PO)
                </a>
                <a href="{{ url('/inventory/outbound') }}" class="btn bg-white rounded-pill fw-semibold py-2 shadow-sm" style="color: #0F294A;">
                    - Catat Barang Keluar
                </a>
                <a href="{{ url('/inventory/opname') }}" class="btn bg-white rounded-pill fw-semibold py-2 shadow-sm" style="color: #1B3B6F;">
                    ~ Stock Opname & Adjustment
                </a>
            </div>
        </div>
    </div>
</div>
@endsection