@extends('layout.app')
@section('header_title', 'Stock Opname & Adjustment')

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
    .badge-adj {
        background: linear-gradient(135deg, #DCE8F8 0%, #B8D0F2 100%);
        color: #091D38;
        font-weight: 700;
    }
</style>

@if(session('success'))
    <div class="alert alert-success rounded-4 border-0 shadow-sm mb-4">
        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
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
            <h6 class="fw-bold mb-1">Input Stock Opname</h6>
            <p class="text-muted small mb-3">Masukkan hasil hitung fisik; sistem otomatis menghitung selisih & update stok.</p>

            <form action="{{ route('inventory.opname.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Pilih Barang</label>
                    <select name="item_id" id="opnameItemSelect" class="form-select wms-input" required>
                        <option value="" data-stock="0" data-unit="">-- Pilih SKU --</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" data-stock="{{ $item->current_stock }}" data-unit="{{ $item->unit }}">
                                {{ $item->sku }} - {{ $item->name }} (Sistem: {{ $item->current_stock }} {{ $item->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="p-3 rounded-4 mb-3 small" style="background: rgba(255, 255, 255, 0.72);">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Stok Sistem Saat Ini:</span>
                        <strong id="systemStockLabel">0</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Perkiraan Selisih (Fisik - Sistem):</span>
                        <strong id="diffPreviewLabel">0</strong>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Stok Fisik Aktual</label>
                        <input type="number" name="physical_qty" id="physicalQtyInput" min="0" value="{{ old('physical_qty', 0) }}"
                               class="form-control wms-input" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Tanggal Opname</label>
                        <input type="date" name="movement_date" value="{{ old('movement_date', date('Y-m-d')) }}"
                               class="form-control wms-input" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">No. Dokumen Opname</label>
                    <input type="text" name="reference_no" value="{{ old('reference_no') }}"
                           class="form-control wms-input" placeholder="Cth: OPN-20261126-01">
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Catatan Selisih</label>
                    <input type="text" name="notes" value="{{ old('notes') }}"
                           class="form-control wms-input" placeholder="Alasan selisih / hasil cek fisik">
                </div>

                <button type="submit" class="btn-navy-bubble w-100">
                    Proses Adjustment Stok
                </button>
            </form>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="glass-bubble">
            <h5 class="fw-bold mb-3">Riwayat Stock Opname & Adjustment</h5>
            <div class="table-responsive">
                <table class="table table-bubble align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>No. Dokumen</th>
                            <th>Barang</th>
                            <th>Selisih</th>
                            <th>Stok Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($adjustments as $adj)
                        <tr>
                            <td class="small fw-semibold">{{ $adj->movement_date }}</td>
                            <td class="small fw-bold" style="color: #0D2B52;">{{ $adj->reference_no ?? '-' }}</td>
                            <td>
                                <div class="small fw-bold">{{ $adj->item->sku ?? '-' }} - {{ $adj->item->name ?? 'Item' }}</div>
                                <small class="text-muted">{{ $adj->notes }}</small>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2 badge-adj">
                                    {{ $adj->qty > 0 ? '+' . $adj->qty : $adj->qty }}
                                </span>
                            </td>
                            <td class="small fw-bold">{{ $adj->balance_after }} {{ $adj->item->unit ?? '' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada catatan stock opname.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const selectEl = document.getElementById('opnameItemSelect');
    const physicalInput = document.getElementById('physicalQtyInput');
    const systemLabel = document.getElementById('systemStockLabel');
    const diffLabel = document.getElementById('diffPreviewLabel');

    function updateOpnamePreview() {
        const opt = selectEl.options[selectEl.selectedIndex];
        const sysStock = parseInt(opt?.dataset?.stock || '0', 10);
        const unit = opt?.dataset?.unit || '';
        const physStock = parseInt(physicalInput.value || '0', 10);
        const diff = physStock - sysStock;

        systemLabel.textContent = `${sysStock} ${unit}`.trim();
        diffLabel.textContent = `${diff > 0 ? '+' + diff : diff} ${unit}`.trim();
    }

    selectEl.addEventListener('change', updateOpnamePreview);
    physicalInput.addEventListener('input', updateOpnamePreview);
    updateOpnamePreview();
</script>
@endsection