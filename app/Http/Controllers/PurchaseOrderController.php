<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\{PurchaseOrder, Supplier, PurchaseOrderItem};



class PurchaseOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $purchaseOrders = PurchaseOrder::with('supplier')
        ->when($request->supplier_id, function ($q) use ($request) {
            $q->where('supplier_id', $request->supplier_id);
        })
        ->when($request->status, function ($q) use ($request) {
            $q->where('status', $request->status);
        })
        ->when($request->from_date, function ($q) use ($request) {
            $q->whereDate('po_date', '>=', $request->from_date);
        })
        ->when($request->to_date, function ($q) use ($request) {
            $q->whereDate('po_date', '<=', $request->to_date);
        })
        ->latest()
        ->get();

        $suppliers = Supplier::all();

        return view('purchase_orders.index', compact('purchaseOrders','suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        return view('purchase_orders.create', compact('suppliers'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'po_number'   => 'required|string|max:50',
            'po_date'     => 'required|date',   
            'status'      => 'required|in:pending,approved,cancelled',
            'items'       => 'required|array|min:1',
            'items.*.product_name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.rate' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {

            $po = PurchaseOrder::create([
                'supplier_id' => $request->supplier_id,
                'po_number'   => $request->po_number,
                'po_date'     => $request->po_date,
                'status'      => $request->status,
                'total_amount'=> 0
            ]);

            $total = 0;

            foreach ($request->items as $item) {
                $amount = $item['quantity'] * $item['rate'];

                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'rate' => $item['rate'],
                    'amount' => $amount,
                ]);

                $total += $amount;
            }

            $po->update(['total_amount' => $total]);
        });

        return redirect()->route('purchase-orders.index')
            ->with('success','Purchase Order created successfully');
    }


    public function edit(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('items');
        $suppliers = Supplier::all();
        return view('purchase_orders.edit', compact('purchaseOrder','suppliers'));
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'po_number' => 'required|string|max:50',
            'po_date' => 'required|date',
            'status' => 'required|in:pending,approved,cancelled',
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.rate' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $purchaseOrder) {

            $purchaseOrder->update([
                'supplier_id' => $request->supplier_id,
                'po_date'     => $request->po_date,
                'status'      => $request->status,
            ]);

            $purchaseOrder->items()->delete();

            $total = 0;

            foreach ($request->items as $item) {
                $amount = $item['quantity'] * $item['rate'];

                $purchaseOrder->items()->create([
                    'product_name' => $item['product_name'],
                    'quantity'     => $item['quantity'],
                    'rate'         => $item['rate'],
                    'amount'       => $amount,
                ]);

                $total += $amount;
            }

            $purchaseOrder->update([
                'total_amount' => $total
            ]);
        });

        return redirect()->route('purchase-orders.index')
        ->with('success','Purchase Order updated successfully');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();
        return back()->with('success','PO deleted');
    }

    public function summary()
    {
        $latestPo = PurchaseOrder::with('supplier')
            ->latest()
            ->first();

        return response()->json([
            'total_purchase_orders' => PurchaseOrder::count(),
            'total_suppliers' => Supplier::count(),
            'total_amount' => PurchaseOrder::sum('total_amount'),
            'latest_po' => $latestPo ? [
                'po_number' => $latestPo->po_number,
                'supplier' => $latestPo->supplier->name,
                'total_amount' => $latestPo->total_amount,
            ] : null
        ]);
    }

}
