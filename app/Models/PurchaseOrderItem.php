<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItem extends Model
{
    protected $fillable = [
        'purchase_order_id','product_name','quantity','rate','amount'
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function summary()
    {
        $latest = PurchaseOrder::with('supplier')->latest()->first();

        return response()->json([
            'total_purchase_orders' => PurchaseOrder::count(),
            'total_suppliers' => Supplier::count(),
            'total_amount' => PurchaseOrder::sum('total_amount'),
            'latest_po' => $latest ? [
                'po_number' => $latest->po_number,
                'supplier' => $latest->supplier->name,
                'total_amount' => $latest->total_amount
            ] : null
        ]);
    }

}

