<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $customers = User::where('role', 'customer')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('email', 'LIKE', "%{$search}%");
                });
            })
            ->withCount('orders')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact(
            'customers',
            'search'
        ));
    }

    public function show($id)
    {
        $customer = User::where('role', 'customer')
            ->with(['orders' => function ($query) {
                $query->latest();
            }])
            ->findOrFail($id);

        return view('admin.customers.show', compact('customer'));
    }
}