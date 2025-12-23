<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Priority;
use App\Models\Repair;
use Illuminate\Http\Request;

class PriorityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $priorities = Priority::simplePaginate(2);
        return response()->json([
            'success' => true,
            'code' => 200,
            'priorities'=>$priorities,
            'message' => 'Priority List'
        ], 200);
    }

    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation = $request->validate([
            'priority' => 'required|string'
        ]);

        $priority =  Priority::create($validation);
        return response()->json([
            'success' => true,
            'code' => 201,
            'priority'=>$priority,
            'message' => 'Priority Created Successfully'
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $priority = Priority::find($id);
        if ($priority) {
            return response()->json([
                'success' => true,
                'code' => 200,
                'priority'=>$priority,
                'message' => 'Priority Details'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'code' => 404,
                'message' => 'Priority Not Found'
            ], 404);
        }
    }

   
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $request->validate([
            'priority' => 'required|string'
        ]);

        $priority = Priority::findOrFail($id)->update([
            'priority' => $request->priority,
        ]);
        // $priority->priority = $request->input('priority');
        if ($priority) {
            return response()->json([
                'success' => true,
                'code' => 200,
                'priority'=>$priority,
                'message' => 'Priority Updated Successfully'
            ], 200);
        }
       else {
            return response()->json([
                'success' => false,
                'code' => 500,
                'message' => 'Failed to Update Repair Status'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $priority = Priority::find($id);
        if ($priority) {
            $priority->delete();
            // return redirect()->back()->with('success', 'Priority deleted successfully.');
            return response()->json([
                'success' => true,
                'code' => 200,
                'message' => 'Priority Deleted Successfully'
            ], 200);
        } else {
            // return redirect()->back()->with('error', 'Priority not found.');
            return response()->json([
                'success' => false,
                'code' => 404,
                'message' => 'Priority Not Found'
            ], 404);
        }
    }
}
