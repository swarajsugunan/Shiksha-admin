<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SlotMaster;
use App\Models\Status_Master;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class SlotController extends Controller
{
    public function index()
    {
        $slots = SlotMaster::with('statuses')->get();
        return view('slot.index', compact('slots'));
    }

    public function create()
    {
        return view('slot.slot', ['mode' => 'add']); 
    }

    public function store(Request $request)
    {
        // Validation rules
        $rules = [
            'slotnumber' => 'required|numeric|unique:slot_master,slotnumber|between:1,150', // Use `between` for numeric range
            'duration' => 'required|integer|min:1', // Ensure duration is a positive integer
        ];
    
        // Validate the input
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
    
        try {
            // Insert into database
            DB::table('shikshaonline.slot_master')->insert([
                'slotnumber' => $request->slotnumber, // Ensure this matches the database field
                'duration' => $request->duration,
            ]);
    
            return redirect()->route('slot.list')
                ->with('message', 'Slot created successfully!');
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Failed to create slot: ' . $e->getMessage());
    
            return redirect()->back()
                ->with('error', 'Failed to create slot: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    public function edit(string $id)
    {
        $slot = SlotMaster::findOrFail($id);
        $status = Status_Master::all();
        return view('slot.slot', [
            'slots' => $slot,
            'mode' => 'edit',
            'status' => $status
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'slotnumber' => 'required|numeric|between:1,150',
            'duration' => 'required|integer|min:1',
            'status' => 'required|integer'
        ]);
        $validated['status'] = (int) $validated['status']; 
        
        DB::table('slot_master')->where('id', $id)->update($validated);
        return redirect()->route('slot.list')->with('message', 'Slot updated successfully');
    }

    public function destroy(string $id)
    {
        DB::table('shikshaonline.slot_master')
            ->where('id', $id)
            ->update(['status' => 2]);

        return redirect()->route('slot.list')
            ->with('message', 'Slot successfully deleted with id ' . $id);
    }
}
