<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Repair;
use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $statuses = Status::simplePaginate(2);
        return response()->json([
            'success' => true,
            'code' => 200,
            'statuses'=>$statuses,
            'message' => 'Status List'
        ], 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'status' => 'required|string|max:255',
        ]);

        Status::create([
            'name' => $request->input('status'),
        ]);

        return response()->json([
            'success' => true,
            'code' => 201,
            'message' => 'Status Created Successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $status = Status::find($id);
        if ($status) {
            return response()->json([
                'success' => true,
                'code' => 200,
                'status' => $status,
                'message' => 'Status Details'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'code' => 404,
                'message' => 'Status Not Found'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {

        $request->validate([
            'status' => 'required|string|max:255',
        ]);

        $status = Status::find($id);
        if ($status) {
            $status->name = $request->input('status');
            $status->save();

            return response()->json([
                'success' => true,
                'code' => 200,
                'message' => 'Status Updated Successfully'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'code' => 404,
                'message' => 'Status Not Found'
            ], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        status::find($id)->delete();
        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Status Deleted Successfully'
        ], 200);
    }
}
