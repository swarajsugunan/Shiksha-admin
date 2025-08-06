<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Status_Master;
use App\Models\Grade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function index()
    {
        $grade = Grade::with('statuses')->get();
        return view('grade.index', compact('grade'));
    }

    public function create()
    {
        return view('grade.grade', ['mode' => 'add']); 
    }

    public function store(Request $request)
    {
        $rules = [
            'grade_name' => 'required|string|unique:grade_master,grade_name|max:150',
        ];        
    
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        try {
    
            $result = DB::select('CALL shikshaonline.create_grade(?)', [
                $request->grade_name,
            ]);
    
            return redirect()->route('grade.list')
                ->with('message', 'Grade created successfully');
        } catch (\Exception $e) {
            
            return redirect()->back()
                ->with('error', 'Failed to create grade: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(string $id)
    {
        $grade = Grade::findOrFail($id);
        $status = Status_Master::all();
        return view('grade.grade', [
            'grade' => $grade,
            'mode' => 'edit',
            'status' => $status
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'grade_name' => 'required|string|max:150', 
            'status' => 'required|integer'
        ]);
        $validated['status'] = (int) $validated['status'];        
        
        DB::table('grade_master')->where('id', $id)->update($validated);
        return redirect()->route('grade.list')->with('message', 'Grade updated successfully');
    }

    public function destroy(string $id)
    {
        DB::table('shikshaonline.grade_master')
            ->where('id', $id)
            ->update(['status' => 2]);

        return redirect()->route('grade.list')
            ->with('message', 'Grade successfully deleted with id ' . $id);
    }
}
