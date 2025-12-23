<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Phone;;
use App\Models\PhoneModel;
use Illuminate\Http\Request;

class PhoneController extends Controller
{
    public function index()
    {
        $brands = Phone::simplePaginate(3);
        return response()->json([
            'success' => true,
            'code' => 200,
            'brands' => $brands,
            'message' => 'Phone brands retrieved successfully.'
        ]);
        // return view('phones.add-phone-name', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd('okk');
        $selectedModels = $request->input('model');
        $validation = $request->validate([
            'brand' => 'required|string|max:255',
            // 'model' => 'required|exists:phone_models,id',
        ]);


        $save = Phone::create([
            'brand' => $request->brand,
            // 'model_id' => $request->model,
        ]);



        // return redirect()->route('add-phone-name.index')->with('success', 'Phone added successfully.');
        return response()->json([
            'success' => true,
            'code' => 201,
            'brand' => $save,
            'message' => 'Phone brand created successfully.'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $show = Phone::findOrFail($id);
        $model = PhoneModel::findOrFail($id);
        // return view('phones.show-phone', compact('show', 'model'));
        return response()->json([
            'success' => true,
            'code' => 200,
            'brand' => $show,
            'model' => $model,
            'message' => 'Phone brand retrieved successfully.'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        // $edit = Phone::findOrFail($id);
        // return view('phones.phone-edit', compact('edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $validation = $request->validate([
            'brand' => 'required|string|max:255',
        ]);

        $update = Phone::findOrFail($id);
        // dd('okk');
        $update->update($validation);

        // return redirect('phones')->with('success', 'Updated successful');
        return response()->json([
            'success' => true,
            'code' => 200,
            'brand' => $update,
            'message' => 'Phone brand updated successfully.'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $delete = Phone::findOrFail($id);
        $delete->delete();
        // return redirect()->back()->with('success', 'Phone deleted successfully.');
        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Phone brand deleted successfully.'
        ]);
    }
}
