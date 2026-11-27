<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventoryController extends Controller
{
    // --- 1. MASTER DATA BARANG ---
    public function masterIndex(Request $request)
    {
        $search = $request->get('q');

        $items = Item::when($search, function ($query) use ($search) {
                $query->where('sku', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            })
            ->orderBy('sku')
            ->get();

        return view('wms.inventory.master', compact('items', 'search'));
    }

    public function masterStore(Request $request)
    {
        $validated = $request->validate([
            'sku'           => 'required|string|max:60|unique:items,sku',
            'name'          => 'required|string|max:150',
            'category'      => 'nullable|string|max:100',
            'unit'          => 'required|string|max:30',
            'min_stock'     => 'required|integer|min:0',
            'current_stock' => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $initialStock = $validated['current_stock'] ?? 0;

            $item = Item::create([
                'sku'           => strtoupper(trim($validated['sku'])),
                'name'          => trim($validated['name']),
                'category'      => $validated['category'] ?? 'General',
                'unit'          => trim($validated['unit']),
                'min_stock'     => $validated['min_stock'],
                'current_stock' => $initialStock,
            ]);

            if ($initialStock > 0) {
                StockMovement::create([
                    'item_id'       => $item->id,
                    'type'          => 'in',
                    'qty'           => $initialStock,
                    'balance_after' => $initialStock,
                    'reference_no'  => 'INIT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                    'notes'         => 'Saldo awal saat pembuatan Master Data Barang',
                    'movement_date' => now()->toDateString(),
                ]);
            }
        });

        return redirect()->route('inventory.master.index')
            ->with('success', 'Master Data Barang berhasil ditambahkan.');
    }

    public function masterUpdate(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $validated = $request->validate([
            'sku'       => 'required|string|max:60|unique:items,sku,' . $item->id,
            'name'      => 'required|string|max:150',
            'category'  => 'nullable|string|max:100',
            'unit'      => 'required|string|max:30',
            'min_stock' => 'required|integer|min:0',
        ]);

        $item->update([
            'sku'       => strtoupper(trim($validated['sku'])),
            'name'      => trim($validated['name']),
            'category'  => $validated['category'] ?? 'General',
            'unit'      => trim($validated['unit']),
            'min_stock' => $validated['min_stock'],
        ]);

        return redirect()->route('inventory.master.index')
            ->with('success', 'Data barang ' . $item->sku . ' berhasil diperbarui.');
    }

    public function masterDestroy($id)
    {
        $item = Item::findOrFail($id);

        if ($item->current_stock > 0) {
            return redirect()->route('inventory.master.index')
                ->with('error', 'Barang dengan stok aktif (> 0) tidak bisa dihapus. Sesuaikan stok terlebih dahulu.');
        }

        $item->delete();

        return redirect()->route('inventory.master.index')
            ->with('success', 'Barang berhasil dihapus dari Master Data.');
    }

    // --- 2. BARANG MASUK (INBOUND) ---
    public function inboundIndex()
    {
        $items = Item::orderBy('sku')->get();
        $movements = StockMovement::with('item')
            ->where('type', 'in')
            ->latest('movement_date')
            ->latest('id')
            ->take(20)
            ->get();

        return view('wms.inventory.inbound', compact('items', 'movements'));
    }

    public function inboundStore(Request $request)
    {
        $validated = $request->validate([
            'item_id'       => 'required|exists:items,id',
            'qty'           => 'required|integer|min:1',
            'movement_date' => 'required|date',
            'reference_no'  => 'nullable|string|max:80',
            'notes'         => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            $item = Item::lockForUpdate()->findOrFail($validated['item_id']);
            $item->current_stock += $validated['qty'];
            $item->save();

            StockMovement::create([
                'item_id'       => $item->id,
                'type'          => 'in',
                'qty'           => $validated['qty'],
                'balance_after' => $item->current_stock,
                'reference_no'  => $validated['reference_no'] ?: ('IN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4))),
                'notes'         => $validated['notes'] ?? 'Barang masuk gudang',
                'movement_date' => $validated['movement_date'],
            ]);
        });

        return redirect()->route('inventory.inbound.index')
            ->with('success', 'Barang masuk berhasil dicatat dan stok terupdate.');
    }

    // --- 3. BARANG KELUAR (OUTBOUND) ---
    public function outboundIndex()
    {
        $items = Item::orderBy('sku')->get();
        $movements = StockMovement::with('item')
            ->where('type', 'out')
            ->latest('movement_date')
            ->latest('id')
            ->take(20)
            ->get();

        return view('wms.inventory.outbound', compact('items', 'movements'));
    }

    public function outboundStore(Request $request)
    {
        $validated = $request->validate([
            'item_id'       => 'required|exists:items,id',
            'qty'           => 'required|integer|min:1',
            'movement_date' => 'required|date',
            'reference_no'  => 'nullable|string|max:80',
            'notes'         => 'nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $item = Item::lockForUpdate()->findOrFail($validated['item_id']);

                if ($item->current_stock < $validated['qty']) {
                    throw new \RuntimeException("Stok {$item->sku} tidak mencukupi (tersedia: {$item->current_stock} {$item->unit}).");
                }

                $item->current_stock -= $validated['qty'];
                $item->save();

                StockMovement::create([
                    'item_id'       => $item->id,
                    'type'          => 'out',
                    'qty'           => $validated['qty'],
                    'balance_after' => $item->current_stock,
                    'reference_no'  => $validated['reference_no'] ?: ('OUT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4))),
                    'notes'         => $validated['notes'] ?? 'Barang keluar gudang',
                    'movement_date' => $validated['movement_date'],
                ]);
            });
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('inventory.outbound.index')
            ->with('success', 'Barang keluar berhasil dicatat dan stok berkurang otomatis.');
    }

    // --- 4. SISA STOK & RIWAYAT MUTASI ---
    public function stockIndex(Request $request)
    {
        $search = $request->get('q');
        $filter = $request->get('filter', 'all');

        $items = Item::when($search, function ($query) use ($search) {
                $query->where('sku', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            })
            ->when($filter === 'low', function ($query) {
                $query->whereColumn('current_stock', '<=', 'min_stock');
            })
            ->orderBy('sku')
            ->get();

        $movements = StockMovement::with('item')
            ->when($search, function ($query) use ($search) {
                $query->where('reference_no', 'like', "%{$search}%")
                    ->orWhereHas('item', function ($q) use ($search) {
                        $q->where('sku', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%");
                    });
            })
            ->latest('movement_date')
            ->latest('id')
            ->take(25)
            ->get();

        return view('wms.inventory.stock', compact('items', 'movements', 'search', 'filter'));
    }

    // --- 5. STOCK OPNAME & ADJUSTMENT ---
    public function opnameIndex()
    {
        $items = Item::orderBy('sku')->get();
        $adjustments = StockMovement::with('item')
            ->where('type', 'adjustment')
            ->latest('movement_date')
            ->latest('id')
            ->take(20)
            ->get();

        return view('wms.inventory.opname', compact('items', 'adjustments'));
    }

    public function opnameStore(Request $request)
    {
        $validated = $request->validate([
            'item_id'       => 'required|exists:items,id',
            'physical_qty'  => 'required|integer|min:0',
            'movement_date' => 'required|date',
            'reference_no'  => 'nullable|string|max:80',
            'notes'         => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            $item = Item::lockForUpdate()->findOrFail($validated['item_id']);
            $systemQty = (int) $item->current_stock;
            $physicalQty = (int) $validated['physical_qty'];
            $diff = $physicalQty - $systemQty;

            $item->current_stock = $physicalQty;
            $item->save();

            StockMovement::create([
                'item_id'       => $item->id,
                'type'          => 'adjustment',
                'qty'           => $diff,
                'balance_after' => $physicalQty,
                'reference_no'  => $validated['reference_no'] ?: ('OPN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4))),
                'notes'         => $validated['notes'] ?: ("Stock opname: sistem {$systemQty}, fisik {$physicalQty}"),
                'movement_date' => $validated['movement_date'],
            ]);
        });

        return redirect()->route('inventory.opname.index')
            ->with('success', 'Stock Opname & Adjustment berhasil disimpan. Stok fisik kini sinkron dengan sistem.');
    }
}