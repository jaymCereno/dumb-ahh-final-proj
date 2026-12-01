<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2|max:100',
            'price' => 'required|numeric|gt:0',
            'stock_quantity' => 'required|integer|min:0'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $imageName = time() . '_' .
                $image->getClientOriginalName();

            $image->move(
                public_path('uploads/products'),
                $imageName
            );
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'image' => $imageName,
            'created_at' => now()
        ]);

        return redirect('/products');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:2|max:100',
            'price' => 'required|numeric|gt:0',
            'stock_quantity' => 'required|integer|min:0'
        ]);

        $product = Product::findOrFail($id);

        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity
        ];

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $imageName = time() . '_' .
                $image->getClientOriginalName();

            $image->move(
                public_path('uploads/products'),
                $imageName
            );

            $data['image'] = $imageName;
        }

        $product->update($data);

        return redirect('/products');
    }

    public function destroy($id)
    {
        Product::destroy($id);

        return redirect('/products');
    }
}