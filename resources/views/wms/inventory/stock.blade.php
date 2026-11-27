@extends('layout.app')
@section('header_title', 'Sisa Stok & Mutasi')

@section('content')
<style>
    .sku-pill {
        background: linear-gradient(135deg, #0D2B52 0%, #163E73 100%);
        color: #FFFFFF;
        font-weight: 700;
        font-size: 0.75rem;
    }
    .badge-low {
        background: linear-gradient(135deg, #FDE2A6 0%, #F9C766 100%);
        color: #5E3B00;
        font-weight: 700;
    }
    .badge-ok {
        background: linear-gradient(135deg, #AFECD9 0%, #7ED9BE 100%);
        color: #0B4A37;
        font-weight: 700;
    }
    .badge-in {
        background: linear-gradient(135deg, #AFECD9 0%, #7ED9BE 100%);
        color: #0B4A37;
        font-weight: 700;
    }
    .badge-out {
        background: linear-gradient(135deg, #FAD2D8 0%, #F4A3B0 100%);
        color: #6E1423;
        font-weight: 700;
    }
    .badge-adj {
        background: linear-gradient(135deg, #DCE8F8 0%, #B8D0F2 100%);
        color: #091D38;
        font-weight: 700;
    }
</style>

<div class="glass-bubble mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="fw-bold mb-0">Posisi Sisa Stok Gudang</h5>
            <small class="text-muted">Pantau stok tersedia saat ini dan peringatan batas minimum</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('inventory.stock.index', ['filter' => 'all']) }}"
               class="btn btn-sm rounded-pill px-3 fw-semibold {{ $filter !== 'low' ? 'btn-navy-bubble py-2' : '' }}"
               style="{{ $filter === 'low' ? 'background: rgba(13, 43, 82, 0.12); color: #091D38;' : '' }}">
                Semua Stok
            </a>
            <a href="{{ route('inventory.stock.index', ['filter' => 'low']) }}"
               class="btn btn-sm rounded-pill px-3 fw-semibold {{ $filter === 'low' ? 'btn-navy-bubble py-2' : '' }}"
               style="{{ $filter !== 'low' ? 'background: rgba(253, 226, 166, 0.65); color: #5E3B00;' : '' }}">
                Low Stock
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bubble align-middle">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Min. Stok</th>
                    <th>Sisa Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td><span class="badge rounded-pill px-3 py-2 sku-pill">{{ $item->sku }}</span></td>
                    <td class="fw-bold small">{{ $item->name }}</td>
                    <td class="small">{{ $item->category ?? '-' }}</td>
                    <td class="small fw-semibold">{{ $item->min_stock }} {{ $item->unit }}</td>
                    <td class="fw-bold" style="color: #0D2B52;">{{ $item->current_stock }} {{ $item->unit }}</td>
                    <td>
                        @if($item->current_stock <= $item->min_stock)
                            <span class="badge rounded-pill px-3 py-2 badge-low">Perlu Restock</span>
                        @else
                            <span class="badge rounded-pill px-3 py-2 badge-ok">Aman</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Tidak ada data stok sesuai filter.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="glass-bubble">
    <h6 class="fw-bold mb-3">Kartu Mutasi Stok (Stock Card Log)</h6>
    <div class="table-responsive">
        <table class="table table-bubble align-middle">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Referensi</th>
                    <th>Barang</th>
                    <th>Tipe</th>
                    <th>Qty</th>
                    <th>Saldo Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $mv)
                <tr>
                    <td class="small fw-semibold">{{ $mv->movement_date }}</td>
                    <td class="small fw-bold" style="color: #0D2B52;">{{ $mv->reference_no ?? '-' }}</td>
                    <td>
                        <div class="small fw-bold">{{ $mv->item->sku ?? '-' }} - {{ $mv->item->name ?? 'Item' }}</div>
                        <small class="text-muted">{{ $mv->notes }}</small>
                    </td>
                    <td>
                        @if($mv->type === 'in')
                            <span class="badge rounded-pill px-3 py-1 badge-in">IN</span>
                        @elseif($mv->type === 'out')
                            <span class="badge rounded-pill px-3 py-1 badge-out">OUT</span>
                        @else
                            <span class="badge rounded-pill px-3 py-1 badge-adj">ADJ</span>
                        @endif
                    </td>
                    <td class="small fw-bold">
                        @if($mv->type === 'in')
                            +{{ $mv->qty }}
                        @elseif($mv->type === 'out')
                            -{{ $mv->qty }}
                        @else
                            {{ $mv->qty > 0 ? '+' . $mv->qty : $mv->qty }}
                        @endif
                    </td>
                    <td class="small fw-bold">{{ $mv->balance_after }} {{ $mv->item->unit ?? '' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Belum ada mutasi stok.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection