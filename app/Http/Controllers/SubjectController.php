<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\CategoryMaster;
use App\Models\Status_Master;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('statuses')->get();
        return view('subject.index', compact('subjects'));
    }

    public function create()
    {
        $category = CategoryMaster::where('status',1)->get();
        $status = Status_Master::all();
        return view('subject.subject', ['mode' => 'add','category' => $category,'status' => $status]); 
    }

    public function store(Request $request)
    {
        $rules = [
            'subjectname' => 'required|string|unique:subject_master,subjectname|max:150',
            'category' => 'required|integer|exists:category_master,id|max:100', 
            'class' => 'required|string|max:10',
        ];
    
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        try {
    
            $result = DB::select('CALL shikshaonline.create_subject(?, ?, ?)', [
                $request->subjectname,
                $request->category,
                $request->class,
            ]);
    
            return redirect()->route('subject.list')
                ->with('message', 'Subject created successfully');
        } catch (\Exception $e) {
            
            return redirect()->back()
                ->with('error', 'Failed to create subject: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(string $id)
    {
        $subjects = Subject::findOrFail($id);
        $category = CategoryMaster::all();
        $status = Status_Master::all();
        return view('subject.subject', [
            'subject' => $subjects,
            'mode' => 'edit',
            'category' => $category,
            'status' => $status
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'subjectname' => 'required|string|max:150',
            'category' => 'required|integer|max:100', 
            'class' => 'required|string|max:10',
            'status' => 'required|integer|min:0|max:1'
        ]);

        $validated['status'] = (int) $validated['status'];        

        DB::table('subject_master')->where('id', $id)->update($validated);

        return redirect()->route('subject.list')->with('message', 'Subject updated successfully');
    }

    public function destroy(string $id)
    {
        DB::table('shikshaonline.subject_master')
            ->where('id', $id)
            ->update(['status' => 2]);

        return redirect()->route('subject.list')
            ->with('message', 'Subject successfully deleted with id ' . $id);
    }
}
