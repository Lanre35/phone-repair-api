<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\Phone;
use App\Models\Repair;
use App\Models\Status;
use App\Models\Customer;
use App\Models\PhoneModel;
use App\Models\Priority;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class RepairController extends Controller
{
    use SoftDeletes;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::with('repairs')->get();
        $models = PhoneModel::with('phone')->get();
        $priorities = Priority::with('repairs')->get();
        $statuses = Status::with('repairs')->get();
        $repairs = Repair::with(['customer', 'model', 'status', 'priority'])->simplePaginate(5);



        // return view('Repairs.index', compact('customers', 'models', 'priorities', 'statuses', 'repairs'));
        return response()->json([
            'customers' => $customers,
            'models' => $models,
            'priorities' => $priorities,
            'statuses' => $statuses,
            'repairs' => $repairs,
        ], 200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $role = Auth::user()->role;
        if ($role !== "ADMIN") {
            return response()->json([
                'message' => 'You Are Not Authorize To Create New Repair'
            ], 403);
        }
        $request->validate([
            'name' => 'required|exists:customers,id',
            'phone_number' => 'required|string|max:15',
            'device_model' => 'required|exists:phone_models,id',
            'issue' => 'required|string|max:255',
            'priority' => 'required|exists:priorities,id',
            'status' => 'required|exists:statuses,id',
        ]);

        $save = Repair::create([
            'customer_id' => $request->input('name'),
            'phone_number' => $request->input('phone_number'),
            'device_model_id' => $request->input('device_model'),
            'priority_id' => $request->input('priority'),
            'status_id' => $request->input('status'),
            'issue_description' => $request->input('issue'),
            'user_id' => Auth::id(),
        ]);
        if ($save) {
            // return redirect()->back()->with('success', 'Repair created successfully.');
            return response()->json([
                'success' => true,
                'code' => 200,
                'data' => $save,
                'redirect_url' => route('repairs.index'),
                'message' => 'Repair created successfully.'
            ], 200);
        } else {
            // return redirect()->back()->with('error', 'Failed to create repair ticket.');
            return response()->json([
                'redirect_url' => route('repairs.index'),
                'message' => 'Failed to create repair ticket.'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        // Gate::authorize('show', Repair::class);

        $repair = Repair::with(['customer', 'model', 'priority', 'status'])->findOrFail($id);
        // return view('Repairs.show', compact('repair'));
        return response()->json([
            'success' => true,
            'code' => 200,
            'data' => $repair
        ], 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $validatedData = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:15',
            'issue_description' => 'required|string|max:255',
            'estimated_cost' => 'required|numeric',
            'final_cost' => 'required|numeric',
            'repair_date' => 'required|date',
            'completion_date' => 'required|date',
            'notes' => 'string',
            'pickup_date' => 'nullable|date',
        ]);

        $repair = Repair::findOrFail($id);
        $repair->update($validatedData);

        // return redirect()->route('repairs.index')->with('success', 'Repair updated successfully.');
        return response()->json([
            'success' => true,
            'code' => 200,
            'data' => $repair,
            'redirect_url' => route('repairs.index'),
            'message' => 'Repair updated successfully.'
        ], 200);
    }

    public function searchByTicket(Request $request)
    {
        $search = Repair::where('ticket_number', $request->ticket)->get();
        if ($search) {
            return response()->json(
                [
                    'success'=>true,
                    'code'=>200,
                    'data'=>$search,
                    'message'=>'Repair found.'
                ], 200);
        }
        return response()->json(
            [
                'success'=>false,
                'code'=>404,
                'message'=>'Repair not found.'
            ], 404);
    }


    public function searchByDate(Request $request)
    {
        $getDate = Repair::where('repair_date', $request->date)->get();
        
            
            if($getDate->isEmpty()) {
                return response()->json(
                    [
                        'success'=>false,
                        'code'=>404,
                        'message'=>'No repairs found for the given date.'
                    ], 404);
            }
        return response()->json($getDate, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {

        // Gate::authorize('delete', Repair::class);

        $repair = Repair::findOrFail($id);
        $repair->delete();

        // return redirect()->route('repairs.index')->with('success', 'Repair deleted successfully.');
        return response()->json([
            'redirect_url' => route('repairs.index'),
            'message' => 'Repair deleted successfully.'
        ], 200);
    }

    public function restore($id)
    {
        $repair = Repair::withTrashed()->findOrFail($id);
        if ($repair->trashed()) {
            $repair->restore();
            // return redirect()->route('repairs.index')->with('success', 'Repair restored successfully.');
            return response()->json([
                'redirect_url' => route('repairs.index'),
                'message' => 'Repair restored successfully.'
            ], 200);
        }
        // return redirect()->route('repairs.index')->with('info', 'Repair is not deleted.');
        return response()->json([
            'redirect_url' => route('repairs.index'),
            'message' => 'Repair is not deleted.'
        ], 200);
    }
}
