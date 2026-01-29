<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Supplier extends Model
{
    protected $fillable = ['name', 'email', 'phone'];

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

}
