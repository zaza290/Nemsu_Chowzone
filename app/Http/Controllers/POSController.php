<?php

namespace App\Http\Controllers;

use App\Models\FoodItem;
use App\Models\Order; // Siguraduhing may Order model ka
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        return Inertia::render('POS/Index', [
            // Kinukuha ang inventory data para sa real-time monitoring [cite: 9, 39]
            'items' => FoodItem::all(),
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'cart' => 'required|array',
            'cart.*.id' => 'required|exists:food_items,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // 1. I-save ang main transaction para sa Sales Tracking [cite: 14]
                $order = Order::create([
                    'total_amount' => $request->total_price,
                    'transaction_date' => now(),
                ]);

                foreach ($request->cart as $cartItem) {
                    $item = FoodItem::lockForUpdate()->find($cartItem['id']);

                    // 2. Check stock availability bago kumpirmahin [cite: 66, 67]
                    if ($item->stock >= $cartItem['quantity']) {
                        // 3. Automatic stock deduction [cite: 32, 70]
                        $item->decrement('stock', $cartItem['quantity']);

                        // Opsyonal: I-log ang bawat item sa order_items table
                    } else {
                        throw new \Exception("Insufficient stock for: " . $item->name);
                    }
                }
            });

            return back()->with('message', 'Order processed and stock updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
