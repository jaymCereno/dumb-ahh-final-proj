<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|min:2|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'required|max:20'
        ]);

        Customer::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'created_at' => now()
        ]);

        return redirect('/customers');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required|min:2|max:100',
            'email' => 'required|email|max:100',
            'phone' => 'required|max:20'
        ]);

        $customer = Customer::findOrFail($id);

        $customer->update([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone
        ]);

        return redirect('/customers');
    }

    public function destroy($id)
    {
        Customer::destroy($id);

        return redirect('/customers');
    }
}