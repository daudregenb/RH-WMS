@extends('layout.app')
@section('header_title', 'Goods Receipt (Penerimaan Barang)')

@section('content')
<style>
    .wms-input-sm {
        background: rgba(255, 255, 255, 0.94);
        border: 1.5px solid rgba(13, 43, 82, 0.16);
        border-radius: 50px;
        color: #091D38;
        font-size: 0.82rem;
        padding: 6px 14px;
    }

    .wms-input-sm:focus {
        background: #FFFFFF;
        border-color: #163E73;
        box-shadow: 0 0 0 3px rgba(22, 62, 115, 0.14);
        outline: none;
    }

    .badge-received {
        background: linear-gradient(135deg, #AFECD9 0%, #7ED9BE 100%);
        color: #0B4A37;
        font-weight: 700;
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    .qty-bubble-badge {
        background: linear-gradient(135deg, #0D2B52 0%, #163E73 100%);
        color: #FFFFFF;
        font-weight: 700;
    }
</style>

@if(session('success'))
    <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
    </div>
@endif

<!-- PO Menunggu Penerimaan -->
<div class="glass-bubble mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-0">PO Menunggu Goods Receipt</h5>
            <small class="text-muted">Konfirmasi penerimaan barang fisik untuk menambah stok secara otomatis</small>
        </div>
        <span class="badge rounded-pill px-3 py-2 qty-bubble-badge">
            {{ $pendingOrders->count() }} PO Aktif
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-bubble">
            <thead>
                <tr>
                    <th>No. PO</th>
                    <th>Supplier</th>
                    <th>Tgl PO</th>
                    <th>Barang Dipesan</th>
                    <th>Konfirmasi Penerimaan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingOrders as $po)
                <tr>
                    <td class="fw-bold small" style="color: #0D2B52;">{{ $po->po_number }}</td>
                    <td class="fw-bold small">{{ $po->supplier_name }}</td>
                    <td class="small fw-semibold">{{ $po->order_date }}</td>
                    <td>
                        @foreach($po->items as $detail)
                            <div class="small mb-1">
                                <strong>{{ $detail->item->sku ?? '-' }}</strong> - {{ $detail->item->name ?? 'Item' }}
                                <span class="badge rounded-pill ms-1 qty-bubble-badge">
                                    +{{ $detail->qty }} {{ $detail->item->unit ?? '' }}
                                </span>
                            </div>
                        @endforeach
                    </td>
                    <td>
                        <form action="{{ route('purchase.receipt.store', $po->id) }}" method="POST"
                              class="d-flex flex-wrap align-items-center gap-2">
                            @csrf
                            <input type="date" name="receipt_date" value="{{ date('Y-m-d') }}"
                                   class="form-control form-control-sm wms-input-sm"
                                   style="width: 152px;" required>
                            <input type="text" name="notes"
                                   class="form-control form-control-sm wms-input-sm"
                                   style="width: 185px;" placeholder="Catatan SJ / Gudang">
                            <button type="submit" class="btn-navy-bubble btn-sm py-2 px-3">
                                Terima Barang
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Tidak ada PO yang menunggu penerimaan barang saat ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Riwayat Goods Receipt Selesai -->
<div class="glass-bubble">
    <h6 class="fw-bold mb-3">Riwayat Goods Receipt Selesai</h6>
    <div class="table-responsive">
        <table class="table table-bubble">
            <thead>
                <tr>
                    <th>No. PO</th>
                    <th>Supplier</th>
                    <th>Tgl PO</th>
                    <th>Barang Diterima</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($completedOrders as $po)
                <tr>
                    <td class="fw-bold small" style="color: #0D2B52;">{{ $po->po_number }}</td>
                    <td class="small fw-semibold">{{ $po->supplier_name }}</td>
                    <td class="small">{{ $po->order_date }}</td>
                    <td>
                        @foreach($po->items as $detail)
                            <div class="small">
                                {{ $detail->item->sku ?? '-' }} • {{ $detail->item->name ?? 'Item' }}
                                <strong>(+{{ $detail->qty }})</strong>
                            </div>
                        @endforeach
                    </td>
                    <td>
                        <span class="badge rounded-pill px-3 py-2 badge-received">
                            Received
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Belum ada Goods Receipt yang selesai diproses.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection