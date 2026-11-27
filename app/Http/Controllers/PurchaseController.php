<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PurchaseController extends Controller
{
    public function poIndex(Request $request)
    {
        $search = $request->get('q');

        $orders = PurchaseOrder::with('items.item')
            ->when($search, function ($query) use ($search) {
                $query->where('po_number', 'like', "%{$search}%")
                    ->orWhere('supplier_name', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        $items = Item::orderBy('sku')->get();

        return view('wms.purchase.po', compact('orders', 'items', 'search'));
    }

    public function poStore(Request $request)
    {
        if ($request->has('unit_price') && is_array($request->unit_price)) {
            $cleanedPrices = array_map(function ($val) {
                if ($val === null || $val === '') {
                    return null;
                }
                return str_replace('.', '', trim((string) $val));
            }, $request->unit_price);

            $request->merge(['unit_price' => $cleanedPrices]);
        }

        $validated = $request->validate([
            'supplier_name' => 'required|string|max:150',
            'order_date'    => 'required|date',
            'notes'         => 'nullable|string|max:500',
            'item_id'       => 'required|array|min:1',
            'item_id.*'     => 'required|exists:items,id',
            'qty'           => 'required|array|min:1',
            'qty.*'         => 'required|integer|min:1',
            'unit_price'    => 'nullable|array',
            'unit_price.*'  => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $po = PurchaseOrder::create([
                'po_number'     => 'PO-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'supplier_name' => $validated['supplier_name'],
                'order_date'    => $validated['order_date'],
                'status'        => 'ordered',
                'notes'         => $validated['notes'] ?? null,
            ]);

            foreach ($validated['item_id'] as $idx => $itemId) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'item_id'           => $itemId,
                    'qty'               => $validated['qty'][$idx],
                    'unit_price'        => $validated['unit_price'][$idx] ?? 0,
                ]);
            }
        });

        return redirect()->route('purchase.po.index')
            ->with('success', 'Purchase Order baru berhasil dibuat dan siap diproses pada Goods Receipt.');
    }

    public function receiptIndex(Request $request)
    {
        $search = $request->get('q');

        $pendingOrders = PurchaseOrder::with('items.item')
            ->where('status', 'ordered')
            ->when($search, function ($query) use ($search) {
                $query->where('po_number', 'like', "%{$search}%")
                    ->orWhere('supplier_name', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        $completedOrders = PurchaseOrder::with('items.item')
            ->where('status', 'received')
            ->when($search, function ($query) use ($search) {
                $query->where('po_number', 'like', "%{$search}%")
                    ->orWhere('supplier_name', 'like', "%{$search}%");
            })
            ->latest()
            ->take(15)
            ->get();

        return view('wms.purchase.receipt', compact('pendingOrders', 'completedOrders', 'search'));
    }

    public function receiveStore(Request $request, $id)
    {
        $request->validate([
            'receipt_date' => 'nullable|date',
            'notes'        => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $id) {
            $po = PurchaseOrder::with('items')->lockForUpdate()->findOrFail($id);

            if ($po->status === 'received') {
                return;
            }

            $receiptDate = $request->input('receipt_date') ?: now()->toDateString();

            foreach ($po->items as $detail) {
                $item = Item::lockForUpdate()->findOrFail($detail->item_id);
                $item->current_stock += $detail->qty;
                $item->save();

                StockMovement::create([
                    'item_id'       => $item->id,
                    'type'          => 'in',
                    'qty'           => $detail->qty,
                    'balance_after' => $item->current_stock,
                    'reference_no'  => $po->po_number,
                    'notes'         => $request->input('notes') ?: ('Goods Receipt PO dari ' . $po->supplier_name),
                    'movement_date' => $receiptDate,
                ]);
            }

            $po->update(['status' => 'received']);
        });

        return redirect()->route('purchase.receipt.index')
            ->with('success', 'Goods Receipt berhasil dikonfirmasi. Stok barang otomatis bertambah.');
    }
}