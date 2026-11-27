@extends('layout.app')
@section('header_title', 'Master Data Barang')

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
    <!-- Form Tambah Barang -->
    <div class="col-xl-4">
        <div class="glass-bubble">
            <h6 class="fw-bold mb-1">Tambah SKU Barang</h6>
            <p class="text-muted small mb-3">Daftarkan SKU, satuan, dan batas minimum stok gudang.</p>

            <form action="{{ route('inventory.master.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Kode SKU</label>
                    <input type="text" name="sku" value="{{ old('sku') }}"
                           class="form-control wms-input" placeholder="Contoh: SKU-012" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Nama Barang</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-control wms-input" placeholder="Contoh: Switch Managed 24 Port" required>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Kategori</label>
                        <input type="text" name="category" value="{{ old('category') }}"
                               class="form-control wms-input" placeholder="Networking">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Satuan (Unit)</label>
                        <input type="text" name="unit" value="{{ old('unit', 'Pcs') }}"
                               class="form-control wms-input" placeholder="Pcs / Box / Roll" required>
                    </div>
                </div>

                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Min. Stok</label>
                        <input type="number" name="min_stock" min="0" value="{{ old('min_stock', 5) }}"
                               class="form-control wms-input" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Stok Awal</label>
                        <input type="number" name="current_stock" min="0" value="{{ old('current_stock', 0) }}"
                               class="form-control wms-input">
                    </div>
                </div>

                <button type="submit" class="btn-navy-bubble w-100">
                    Simpan Master Barang
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Master Barang -->
    <div class="col-xl-8">
        <div class="glass-bubble">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Katalog Master Data Barang</h5>
                    <small class="text-muted">Total {{ $items->count() }} SKU terdaftar</small>
                </div>
                <a href="{{ route('inventory.stock.index') }}" class="btn-navy-bubble text-decoration-none small">
                    Lihat Sisa Stok
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bubble align-middle">
                    <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Min Stok</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td><span class="badge rounded-pill px-3 py-2 sku-pill">{{ $item->sku }}</span></td>
                            <td>
                                <div class="fw-bold small">{{ $item->name }}</div>
                                <small class="text-muted">Satuan: {{ $item->unit }}</small>
                            </td>
                            <td class="small">{{ $item->category ?? '-' }}</td>
                            <td class="small fw-semibold">{{ $item->min_stock }} {{ $item->unit }}</td>
                            <td>
                                @if($item->current_stock <= $item->min_stock)
                                    <span class="badge rounded-pill px-3 py-2 badge-low">
                                        {{ $item->current_stock }} {{ $item->unit }} (Low)
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2 badge-ok">
                                        {{ $item->current_stock }} {{ $item->unit }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-sm rounded-pill px-3 fw-semibold"
                                            style="background: rgba(13, 43, 82, 0.12); color: #091D38;"
                                            data-bs-toggle="modal" data-bs-target="#editItemModal{{ $item->id }}">
                                        Edit
                                    </button>

                                    <form action="{{ route('inventory.master.destroy', $item->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus SKU {{ $item->sku }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm rounded-pill px-2"
                                                style="background: rgba(220, 53, 69, 0.12); color: #b02a37;">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit Barang -->
                        <div class="modal fade" id="editItemModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0 shadow-lg" style="background: #E8F0FA;">
                                    <form action="{{ route('inventory.master.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="modal-title fw-bold">Edit Barang — {{ $item->sku }}</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Kode SKU</label>
                                                <input type="text" name="sku" value="{{ $item->sku }}"
                                                       class="form-control wms-input" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Nama Barang</label>
                                                <input type="text" name="name" value="{{ $item->name }}"
                                                       class="form-control wms-input" required>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-4">
                                                    <label class="form-label small fw-bold">Kategori</label>
                                                    <input type="text" name="category" value="{{ $item->category }}"
                                                           class="form-control wms-input">
                                                </div>
                                                <div class="col-4">
                                                    <label class="form-label small fw-bold">Satuan</label>
                                                    <input type="text" name="unit" value="{{ $item->unit }}"
                                                           class="form-control wms-input" required>
                                                </div>
                                                <div class="col-4">
                                                    <label class="form-label small fw-bold">Min Stok</label>
                                                    <input type="number" name="min_stock" min="0" value="{{ $item->min_stock }}"
                                                           class="form-control wms-input" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn-navy-bubble">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data barang.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection