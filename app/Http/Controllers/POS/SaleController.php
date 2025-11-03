<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\InventoryLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SaleController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $categories = \App\Models\Category::with(['products' => function($query) use ($user) {
            $query->where('is_active', true)
                  ->where('stock_quantity', '>', 0);
            // TODO: Filter by branch when we implement branch-specific inventory
        }])->get();

        return Inertia::render('POS/Index', [
            'categories' => $categories,
            'user' => $user->load('roles'),
            'branch' => $user->branch
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:cash,card,digital_wallet',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        $user = auth()->user();
        $totalAmount = 0;

        // Calculate total amount
        foreach ($request->items as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        // Validate payment amount
        if ($request->amount_paid < $totalAmount) {
            return response()->json([
                'error' => 'Insufficient payment amount'
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Create sale record
            $sale = Sale::create([
                'user_id' => $user->id,
                'branch_id' => $user->branch_id,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'amount_paid' => $request->amount_paid,
                'change_amount' => $request->amount_paid - $totalAmount,
                'sale_date' => now(),
                'receipt_number' => $this->generateReceiptNumber(),
            ]);

            // Create sale items and update inventory
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                // Check stock availability
                if ($product->stock_quantity < $item['quantity']) {
                    throw new \Exception("Insufficient stock for product: {$product->name}");
                }

                // Create sale item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'total_price' => $item['price'] * $item['quantity'],
                ]);

                // Update product stock
                $product->decrement('stock_quantity', $item['quantity']);

                // Create inventory log
                InventoryLog::create([
                    'product_id' => $product->id,
                    'branch_id' => $user->branch_id,
                    'user_id' => $user->id,
                    'type' => 'sale',
                    'quantity_changed' => -$item['quantity'],
                    'quantity_after' => $product->stock_quantity,
                    'notes' => "Sale - Receipt #{$sale->receipt_number}",
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'sale' => $sale->load('saleItems.product'),
                'message' => 'Sale completed successfully!'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => $e->getMessage()
            ], 400);
        }
    }

    private function generateReceiptNumber()
    {
        $date = now()->format('Ymd');
        $lastSale = Sale::whereDate('created_at', now())->latest()->first();
        $sequence = $lastSale ? intval(substr($lastSale->receipt_number, -4)) + 1 : 1;
        
        return $date . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function receipt($id)
    {
        $sale = Sale::with(['saleItems.product', 'user', 'branch'])
                   ->findOrFail($id);

        return Inertia::render('POS/Receipt', [
            'sale' => $sale
        ]);
    }
}
