<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QualificationMaster;
use App\Models\Status_Master;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class QualificationController extends Controller
{
    public function index()
    {
        $qualifications = QualificationMaster::with('statuses')->get();
        return view('qualification.index', compact('qualifications'));
    }

    public function create()
    {
        return view('qualification.qualification', ['mode' => 'add']); 
    }

    public function store(Request $request)
    {
        $rules = [
            'qualification' => 'required|string|unique:qualification_master,qualification|max:150',
        ];        
    
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        try {
    
            $result = DB::select('CALL shikshaonline.create_qualification(?)', [
                $request->qualification,
            ]);
    
            return redirect()->route('qualification.list')
                ->with('message', 'Qualification created successfully');
        } catch (\Exception $e) {
            
            return redirect()->back()
                ->with('error', 'Failed to create qualification: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(string $id)
    {
        $qualifications = QualificationMaster::findOrFail($id);
        $status = Status_Master::all();
        return view('qualification.qualification', [
            'qualification' => $qualifications,
            'mode' => 'edit',
            'status' => $status
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'qualification' => 'required|string|max:150', 
            'status' => 'required|integer'
        ]);
        $validated['status'] = (int) $validated['status'];        
        
        DB::table('qualification_master')->where('id', $id)->update($validated);
        return redirect()->route('qualification.list')->with('message', 'Qualification updated successfully');
    }

    public function destroy(string $id)
    {
        DB::table('shikshaonline.qualification_master')
            ->where('id', $id)
            ->update(['status' => 2]);

        return redirect()->route('qualification.list')
            ->with('message', 'Qualification successfully deleted with id ' . $id);
    }
}
