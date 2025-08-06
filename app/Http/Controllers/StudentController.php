<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Board;
use App\Models\Status_Master;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('boards','statuses')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $boards = Board::where('status', '1')->get();
        return view('students.student', ['mode' => 'add','board' => $boards]); 
    }

    public function store(Request $request)
    {
        //dd($request);
        $rules = [
            'firstname' => 'required|string|max:100',
            'lastname' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:student_master,email',
            'mobileno' => 'required|string|size:10|unique:student_master,mobileno',
            'gradeid' => 'required|integer|max:999999',
            'pincode' => 'required|string|max:100',
            'board' => 'required|integer|max:999999',
        ];
    
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        try {
            $mobileno = (string) $request->mobileno; 

            DB::select('CALL shikshaonline.create_student(?, ?, ?, ?, ?, ?, ?)', [
                    $request->firstname,
                    $request->lastname,
                    $request->email,
                    $mobileno, 
                    $request->gradeid,
                    $request->pincode,
                    $request->board,
                ]);
            $studentId = DB::table('student_master')->where('email', $request->email)->orWhere('mobileno', $mobileno)->value('id'); 

            // return redirect()->route('student.list')->with('message', 'Student created successfully');
            return redirect()->route('student.edit', ['id' => $studentId])->with('message', 'Student created successfully');
            
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create teacher: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        $boards = Board::all();
        $status = Status_Master::all();
        $student_subjects = DB::select('CALL shikshaonline.get_studentsubjects(?)', [$id]);
        $all_subjects = DB::table('subject_master')->get();
        return view('students.student', [
            'students' => $student,
            'mode' => 'edit',
            'board' => $boards,
            'status' => $status,
            'student_subject' => $student_subjects,
            'all_subjects' => $all_subjects
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:100',
            'lastname' => 'required|string|max:100',
            'gradeid' => 'required|integer|max:999999',
            'pincode' => 'required|string|max:100',
            'board' => 'required|integer|max:999999',
            'status' => 'required|int',
        ]);
        $student = Student::find($id);
        if (!$student) {
            return redirect()->route('student.list')->with('error', 'Student not found');
        }

        $student->firstname = $validated['firstname'];
        $student->lastname = $validated['lastname'];
        $student->gradeid = $validated['gradeid'];
        $student->pincode = $validated['pincode'];
        $student->board = $validated['board'];
        $student->status = $validated['status']; // Convert boolean to 0 or 1
        $student->save();
        return redirect()->route('student.list')->with('message', 'Student updated successfully');
    }


    public function destroy(string $id)
    {
        DB::table('shikshaonline.student_master')
            ->where('id', $id)
            ->update(['status' => 2]);

        return redirect()->route('student.list')
            ->with('message', 'Student successfully deleted with id ' . $id);
    }

    public function updateStudentSubject(Request $request, string $id)
    {
        try {
            $selectedSubjectIds = $request->input('subjects', []);
            $studentSubjects = DB::table('student_subject')
                ->where('studentid', $id)
                ->pluck('subjectid')
                ->toArray();

            $subjectToRemove = array_diff($studentSubjects, $selectedSubjectIds);
            $subjectToAdd = array_diff($selectedSubjectIds, $studentSubjects);

            if (!empty($subjectToRemove)) {
                DB::table('student_subject')
                    ->where('studentid', $id)
                    ->whereIn('subjectid', $subjectToRemove)
                    ->delete();
            }
            foreach ($subjectToAdd as $subjectId) {
                DB::select('CALL shikshaonline.create_studentsubject(?, ?)', [
                    $id,
                    $subjectId,
                ]);
            }
            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Student subjects updated successfully']);
            }
            return redirect()->back()->with('message', 'Student subjects updated successfully');
            
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to update student subject: ' . $e->getMessage()]);
            }

            return redirect()->back()
                ->with('error', 'Failed to update student subject: ' . $e->getMessage())
                ->withInput();
        }
    }

}
