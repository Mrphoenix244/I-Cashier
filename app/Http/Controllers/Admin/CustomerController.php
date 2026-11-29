<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CustomerController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        return Inertia::render('Admin/Customer/Index', [
            'customers' => Customer::latest()->get()
        ]);
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        return Inertia::render('Admin/Customer/Create');
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        Customer::create($validated);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    // =========================
    // EDIT
    // =========================
    public function edit(Customer $customer)
    {
        return Inertia::render('Admin/Customer/Edit', [
            'customer' => $customer
        ]);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil diperbarui.');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
