@extends('layout.app')
@section('header_title', 'Barang Keluar (Outbound)')

@section('content')
<style>
    .wms-input {
        background: rgba(255, 255, 255, 0.92);
        border: 1.5px solid rgba(13, 43, 82, 0.14);
        border-radius: 16px;
        color: #091D38;
        font-size: 0.88rem;
        padding: 9px 14px;
    }
    .wms-input:focus {
        background: #FFFFFF;
        border-color: #163E73;
        box-shadow: 0 0 0 3px rgba(22, 62, 115, 0.15);
        outline: none;
    }
    .badge-out {
        background: linear-gradient(135deg, #FAD2D8 0%, #F4A3B0 100%);
        color: #6E1423;
        font-weight: 700;
    }
</style>

@if(session('success'))
    <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-xl-4">
        <div class="glass-bubble">
            <h6 class="fw-bold mb-1">Input Barang Keluar</h6>
            <p class="text-muted small mb-3">Catat pengeluaran stok; sistem menolak jika melebihi sisa stok.</p>

            <form action="{{ route('inventory.outbound.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Pilih Barang</label>
                    <select name="item_id" class="form-select wms-input" required>
                        <option value="">-- Pilih SKU --</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->sku }} - {{ $item->name }} (Stok: {{ $item->current_stock }} {{ $item->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Qty Keluar</label>
                        <input type="number" name="qty" min="1" value="{{ old('qty', 1) }}"
                               class="form-control wms-input" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Tanggal</label>
                        <input type="date" name="movement_date" value="{{ old('movement_date', date('Y-m-d')) }}"
                               class="form-control wms-input" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">No. Referensi (Opsional)</label>
                    <input type="text" name="reference_no" value="{{ old('reference_no') }}"
                           class="form-control wms-input" placeholder="Cth: SJ-20261126-01">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Catatan / Tujuan</label>
                    <input type="text" name="notes" value="{{ old('notes') }}"
                           class="form-control wms-input" placeholder="Keperluan proyek / pengiriman">
                </div>

                <button type="submit" class="btn-navy-bubble w-100">
                    Simpan Barang Keluar
                </button>
            </form>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="glass-bubble">
            <h5 class="fw-bold mb-3">Riwayat Barang Keluar Terbaru</h5>
            <div class="table-responsive">
                <table class="table table-bubble align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Referensi</th>
                            <th>Barang</th>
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
                            <td><span class="badge rounded-pill px-3 py-2 badge-out">-{{ $mv->qty }}</span></td>
                            <td class="small fw-bold">{{ $mv->balance_after }} {{ $mv->item->unit ?? '' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat barang keluar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection