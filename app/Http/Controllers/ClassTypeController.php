<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Status_Master;
use App\Models\ClassType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class ClassTypeController extends Controller
{
    public function index()
    {
        $classtype = ClassType::with('statuses')->get();
        return view('classtype.index', compact('classtype'));
    }

    public function create()
    {
        return view('classtype.classtype', ['mode' => 'add']); 
    }

    public function store(Request $request)
    {
        $rules = [
            'classtype' => 'required|string|unique:master_classtype,class_type|max:150',
        ];        
    
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        try {
    
            $result = DB::select('CALL shikshaonline.create_classtype(?)', [
                $request->classtype,
            ]);
    
            return redirect()->route('classtype.list')
                ->with('message', 'Classtype created successfully');
        } catch (\Exception $e) {
            
            return redirect()->back()
                ->with('error', 'Failed to create classtype: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(string $id)
    {
        $classtype = ClassType::findOrFail($id);
        $status = Status_Master::all();
        return view('classtype.classtype', [
            'classtype' => $classtype,
            'mode' => 'edit',
            'status' => $status
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'class_type' => 'required|string|max:150', 
            'status' => 'required|integer'
        ]);
        $validated['status'] = (int) $validated['status'];        
        
        DB::table('master_classtype')->where('id', $id)->update($validated);
        return redirect()->route('classtype.list')->with('message', 'ClassType updated successfully');
    }

    public function destroy(string $id)
    {
        DB::table('shikshaonline.master_classtype')
            ->where('id', $id)
            ->update(['status' => 2]);

        return redirect()->route('classtype.list')
            ->with('message', 'ClassType successfully deleted with id ' . $id);
    }
}
