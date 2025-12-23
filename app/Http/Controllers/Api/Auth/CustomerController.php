<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerValRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::with('repairs')->simplePaginate(2);
        // return view('customers.index', compact('customers'));
        return response()->json([
            'success' => true,
            'code' => 200,
            'redirect_url' => route('customers.index'),
            'customers' => $customers,
            // 'data' => '',
            'message' => 'Customers retrieved successfully.'
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return view('customers.create');
        // return response()->json([
        //     'success' => true,
        //     'code' => 200,
        //     'view_url' => route('customers.create'),
        //     'message' => 'Create customer form data retrieved successfully.'
        // ], 200);


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CustomerValRequest $request)
    {
        if ($request->user()->role === 'USER') {
            // return redirect()->route('customers.index')->with('error', 'You are not authorized to create customers.');
            return response()->json([
                'success' => false,
                'code' => 403,
                'message' => 'You are not authorized to create customers.'
            ], 403);
        }

        Customer::create($request->validated());

        // return redirect()->route('customers.index')
            // ->with('success', 'Customer created successfully.');
        return response()->json([
            'success' => true,
            'code' => 200,
            'redirect_url' => route('customers.index'),
            'message' => 'Customer created successfully.'
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        $customer->load('repairs');
        // return view('customers.show', compact('customer'));
        return response()->json([
            'success' => true,
            'code' => 200,
            'customer' => $customer,
            'message' => 'Customer details retrieved successfully.'
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(Request $request, Customer $customer)
    // {
    //     if ($request->user()->role === 'USER') {
    //         // return redirect()->route('customers.index')->with('error', 'You are not authorized to edit customer.');
    //         return response()->json([
    //             'success' => false,
    //             'code' => 403,
    //             'message' => 'You are not authorized to edit customer.'
    //         ], 403);
    //     }
    //     $customer->load('repairs');
    //     // return view('customers.edit', compact('customer'));
    //     return response()->json([
    //         'success' => true,
    //         'code' => 200,
    //         'customer' => $customer,
    //         'message' => 'Edit customer form data retrieved successfully.'
    //     ], 200);
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(CustomerValRequest $request, Customer $customer)
    {
        if ($request->user()->role === 'USER') {
            return response()->json([
                'success' => false,
                'code' => 403,
                'message' => 'You are not authorized to update customer.'
            ], 403);
        }
        $customer->update($request->validated());
        return response()->json([
            'success' => true,
            'code' => 200,
            'redirect_url' => route('customers.index'),
            'message' => 'Customer updated successfully.'
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Customer $customer)
    {

        $customer->delete();

        return response()->json([
            'success' => true,
            'code' => 200,
            'redirect_url' => route('customers.index'),
            'message' => 'Customer deleted successfully.'
        ], 200);
    }
}
