<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;

class OrderController extends Controller
{
    public function vendorOrders(Request $request)
    {
        $vendorId = $request->user()->id;

        $orders = Order::where('vendor_id', $vendorId)
            ->leftJoin('users as client', 'client.id', '=', 'orders.client_id')
            ->select(
                'orders.id',
                'orders.status',
                'orders.price',
                'orders.created_at',
                'client.name as client_name'
            )
            ->get();

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }
    public function clientOrders(Request $request)
{
    $orders = Order::where('client_id', $request->user()->id)->get();

    return response()->json([
        'success' => true,
        'orders' => $orders
    ]);
}

}

