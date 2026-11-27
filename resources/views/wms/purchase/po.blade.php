@extends('layout.app')
@section('header_title', 'Purchase Order (PO)')

@section('content')
<style>
    .wms-input {
        background: rgba(255, 255, 255, 0.92);
        border: 1.5px solid rgba(13, 43, 82, 0.14);
        border-radius: 16px;
        color: #091D38;
        font-size: 0.88rem;
        padding: 10px 14px;
        box-shadow: inset 0 1px 3px rgba(7, 25, 48, 0.04);
        transition: all 0.2s ease;
    }

    .wms-input:focus {
        background: #FFFFFF;
        border-color: #163E73;
        box-shadow: 0 0 0 3px rgba(22, 62, 115, 0.15);
        outline: none;
    }

    .wms-item-card {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.88), rgba(220, 232, 248, 0.65));
        border: 1px solid rgba(255, 255, 255, 0.95);
        border-radius: 20px;
        padding: 14px;
        box-shadow: 0 8px 18px rgba(7, 25, 48, 0.06);
    }

    .badge-ordered {
        background: linear-gradient(135deg, #FDE2A6 0%, #F9C766 100%);
        color: #5E3B00;
        font-weight: 700;
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    .badge-received {
        background: linear-gradient(135deg, #AFECD9 0%, #7ED9BE 100%);
        color: #0B4A37;
        font-weight: 700;
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    .sku-pill {
        background: linear-gradient(135deg, #0D2B52 0%, #163E73 100%);
        color: #FFFFFF;
        font-weight: 700;
        font-size: 0.72rem;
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
    <!-- Form Buat PO -->
    <div class="col-xl-4">
        <div class="glass-bubble">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Buat Purchase Order</h6>
                <span class="badge rounded-pill px-3 py-2 badge-ordered">
                    New PO
                </span>
            </div>
            <p class="text-muted small mb-3">Catat pesanan barang ke supplier sebelum barang tiba di gudang.</p>

            @if($items->isEmpty())
                <div class="p-3 rounded-4 small mb-3" style="background: rgba(253, 226, 166, 0.65); color: #091D38;">
                    Belum ada data barang di tabel <code>items</code>. Isi minimal 1 barang di database agar bisa dipilih pada PO.
                </div>
            @endif

            <form action="{{ route('purchase.po.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Supplier</label>
                    <input type="text" name="supplier_name" value="{{ old('supplier_name') }}"
                           class="form-control wms-input"
                           placeholder="Contoh: PT Sumber Jaya Teknik" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Tanggal PO</label>
                    <input type="date" name="order_date" value="{{ old('order_date', date('Y-m-d')) }}"
                           class="form-control wms-input" required>
                </div>

                <div class="mb-2 d-flex justify-content-between align-items-center">
                    <label class="form-label small fw-bold mb-0">Daftar Barang PO</label>
                    <button type="button" id="btnAddRow" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold"
                            style="background: rgba(13, 43, 82, 0.14); color: #091D38;">
                        + Tambah Item
                    </button>
                </div>

                <div id="poItemsContainer" class="d-flex flex-column gap-2 mb-3">
                    <div class="po-item-row wms-item-card">
                        <div class="d-flex gap-2 mb-2">
                            <select name="item_id[]" class="form-select form-select-sm wms-input py-2" required>
                                <option value="">-- Pilih Barang (SKU) --</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}">
                                        {{ $item->sku }} - {{ $item->name }} ({{ $item->unit }})
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-sm rounded-3 btn-remove-row px-2"
                                    title="Hapus Baris"
                                    style="background: rgba(220, 53, 69, 0.12); color: #b02a37;">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <div class="row g-2">
                            <div class="col-5">
                                <input type="number" name="qty[]" min="1" value="1"
                                       class="form-control form-control-sm wms-input py-2"
                                       placeholder="Qty" required>
                            </div>
                            <div class="col-7">
                                <input type="text" name="unit_price[]" inputmode="numeric"
                                       class="form-control form-control-sm wms-input py-2 price-format"
                                       placeholder="Harga (cth: 500.000)">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Catatan PO</label>
                    <input type="text" name="notes" value="{{ old('notes') }}"
                           class="form-control wms-input"
                           placeholder="Opsional: estimasi kirim / syarat pengiriman">
                </div>

                <button type="submit" class="btn-navy-bubble w-100">
                    Simpan Purchase Order
                </button>
            </form>
        </div>
    </div>

    <!-- Daftar PO -->
    <div class="col-xl-8">
        <div class="glass-bubble">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Daftar Purchase Order</h5>
                    <small class="text-muted">Pantau PO yang masih menunggu penerimaan atau sudah selesai</small>
                </div>
                <a href="{{ route('purchase.receipt.index') }}" class="btn-navy-bubble text-decoration-none small">
                    Buka Goods Receipt
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bubble">
                    <thead>
                        <tr>
                            <th>No. PO</th>
                            <th>Supplier</th>
                            <th>Tanggal</th>
                            <th>Item & Qty</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $po)
                        <tr>
                            <td class="fw-bold small" style="color: #0D2B52;">{{ $po->po_number }}</td>
                            <td>
                                <div class="fw-bold small">{{ $po->supplier_name }}</div>
                                @if($po->notes)
                                    <small class="text-muted">{{ $po->notes }}</small>
                                @endif
                            </td>
                            <td class="small fw-semibold">{{ $po->order_date }}</td>
                            <td>
                                @foreach($po->items as $detail)
                                    <div class="small mb-1">
                                        <span class="badge rounded-pill me-1 sku-pill">
                                            {{ $detail->item->sku ?? '-' }}
                                        </span>
                                        <span class="fw-semibold">{{ $detail->item->name ?? 'Item' }}</span>
                                        <span class="text-muted">({{ $detail->qty }} {{ $detail->item->unit ?? '' }})</span>
                                        @if($detail->unit_price > 0)
                                            <span class="text-muted">@ Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </td>
                            <td>
                                @if($po->status === 'received')
                                    <span class="badge rounded-pill px-3 py-2 badge-received">
                                        Received
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2 badge-ordered">
                                        Ordered
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada Purchase Order tercatat.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const btnAddRow = document.getElementById('btnAddRow');
    const container = document.getElementById('poItemsContainer');

    function formatRibuan(value) {
        const digitsOnly = String(value || '').replace(/\D/g, '');
        if (!digitsOnly) return '';
        return digitsOnly.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    container.addEventListener('input', (e) => {
        if (!e.target.classList.contains('price-format')) return;
        e.target.value = formatRibuan(e.target.value);
    });

    btnAddRow.addEventListener('click', () => {
        const firstRow = container.querySelector('.po-item-row');
        const clone = firstRow.cloneNode(true);

        clone.querySelectorAll('select').forEach(el => el.value = '');
        clone.querySelectorAll('input').forEach(el => {
            if (el.name.includes('qty')) {
                el.value = '1';
            } else {
                el.value = '';
            }
        });

        container.appendChild(clone);
    });

    container.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('.btn-remove-row');
        if (!removeBtn) return;

        const rows = container.querySelectorAll('.po-item-row');
        if (rows.length > 1) {
            removeBtn.closest('.po-item-row').remove();
        }
    });
</script>
@endsection