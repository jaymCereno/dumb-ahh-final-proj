<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::getSalesHistory();

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::all();
        $customers = Customer::all();
        $users = User::all();

        return view('sales.create', compact(
            'products',
            'customers',
            'users'
        ));
    }

    public function store(Request $request)
    {
        $productId = $request->product_id;
        $customerId = $request->customer_id;
        $soldBy = $request->sold_by;
        $quantity = (int) $request->quantity;

        if ($quantity <= 0) {
            return back()
                ->withInput()
                ->with('error', 'Quantity must be greater than 0.');
        }

        $product = Product::find($productId);

        if (!$product) {
            return back()
                ->withInput()
                ->with('error', 'Selected product does not exist.');
        }

        $user = User::find($soldBy);

        if (!$user) {
            return back()
                ->withInput()
                ->with('error', 'Selected staff member does not exist.');
        }

        if ($customerId) {

            $customer = Customer::find($customerId);

            if (!$customer) {
                return back()
                    ->withInput()
                    ->with('error', 'Selected customer does not exist.');
            }
        }

        if ($quantity > $product->stock_quantity) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Not enough stock. Available stock: ' .
                    $product->stock_quantity
                );
        }

        $totalPrice = $product->price * $quantity;

        DB::transaction(function () use (
            $product,
            $customerId,
            $soldBy,
            $quantity,
            $totalPrice
        ) {

            $product->update([
                'stock_quantity' =>
                    $product->stock_quantity - $quantity
            ]);

            Sale::create([
                'product_id' => $product->id,
                'customer_id' => $customerId,
                'sold_by' => $soldBy,
                'quantity' => $quantity,
                'total_price' => $totalPrice,
                'created_at' => now()
            ]);
        });

        return redirect('/sales/create')
            ->with(
                'success',
                'Sale recorded successfully. Total: ₱' .
                number_format($totalPrice, 2)
            );
    }
}