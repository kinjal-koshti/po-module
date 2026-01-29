<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PurchaseOrderController;

Route::get('po-summary', [PurchaseOrderController::class, 'summary']);
