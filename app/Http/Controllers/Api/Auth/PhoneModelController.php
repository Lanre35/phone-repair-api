<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Phone;
use App\Models\PhoneModel;
use Illuminate\Http\Request;

class PhoneModelController extends Controller
{
    public function index()
    {
        $brands = Phone::all();
        $models = PhoneModel::simplePaginate(2);
        // return view('addModel.phone-model', compact('models', 'brands'));
        return response()->json([
            'success' => true,
            'code' => 200,
            'brands' => $brands,
            'models' => $models,
            'message' => 'Phone models retrieved successfully'
        ]);
    }

    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'model' => 'required',
            'model_number' => 'required|alpha_dash',
            'brand' => 'required'
        ]);

        PhoneModel::create([
            'model' => $request->model,
            'model_number' => $request->model_number,
            'brand_id' => $request->brand
        ]);
        // return redirect()->route('add-phone-model.index')->with('success', 'Data Save Successful');
        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Phone model created successfully'
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {
        $model = PhoneModel::find($id);
        if (!$model) {
            return response()->json([
                'success' => false,
                'code' => 404,
                'message' => 'Phone model not found'
            ], 404);
        }
        return response()->json([
            'success' => true,
            'code' => 200,
            'model' => $model,
            'message' => 'Phone model retrieved successfully'
        ]);
    }

    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $credentials = $request->validate([
            'model' => 'required',
            'model_number' => 'required|alpha_dash',
            'brand' => 'required'
        ]);

        $phoneModel = PhoneModel::find($id)->first();
        $phoneModel->model = $request->model;
        $phoneModel->model_number = $request->model_number;
        $phoneModel->brand_id = $request->brand;
        $phoneModel->save();

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Phone model updated successfully'
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delet_phone_model = PhoneModel::find($id)->delete();

        if(!$delet_phone_model){
            return response()->json([
                'success' => false,
                'code' => 500,
                'message' => 'Failed to delete phone model'
            ], 500);
        }
        
        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Phone model deleted successfully'
        ], 200);
    }
}
