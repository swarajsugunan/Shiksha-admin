<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\CategoryMaster;
use App\Models\Subject;
use App\Models\QualificationMaster;
use App\Models\Status_Master;
use App\Models\SlotMaster;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('statuses')->get();
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        $qualification = QualificationMaster::where('status',1)->get();
        $subjects = Subject::where('status',1)->get();
        $categories = CategoryMaster::all();
        $status = Status_Master::all();
        return view('teachers.teacher', ['mode' => 'add', 'qualification' => $qualification,'subjects' => $subjects,'categories' => $categories,'status' => $status]); 
    }

    public function store(Request $request)
    {
        $rules = [
            'firstname' => 'required|string|max:100',
            'lastname' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:teacher_master,email',
            'mobileno' => 'required|string|size:10|unique:teacher_master,mobileno',
            'highest_qualification' => 'required|integer|max:999999',
            'gender' => 'required|string|in:M,F',
            'experience' => 'required|integer|max:999999',
            'highspeed_internet' => 'required|in:0,1',
            'profile_picture' => 'nullable|image|max:512', 
        ];
    
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
    
        try {
            $mobileno = (string) $request->mobileno; 
            $highspeedInternet = ($request->highspeed_internet == '1') ? 1 : 0;
    
            DB::select('CALL shikshaonline.create_teacher(?, ?, ?, ?, ?, ?, ?, ?)', [
                $request->firstname,
                $request->lastname,
                $request->email,
                $mobileno, 
                $request->highest_qualification,
                $request->gender,
                $request->experience,
                $highspeedInternet,
            ]);
            $teacherId = DB::table('teacher_master')->where('email', $request->email)->orWhere('mobileno', $mobileno)->value('id'); 
            $teacher = Teacher::find($teacherId);
            if ($request->hasFile('profile_picture')) {
                $file = $request->file('profile_picture');
                $imageContent = file_get_contents($file); 
                $teacher->photo = $imageContent;
                $teacher->save();
            }

            $randomPassword = rand(100000, 999999);
            $hashedPassword = Hash::make($randomPassword);
            DB::select('CALL create_user(?, ?, ?)', [$request->email,$hashedPassword,2]);
            
            return redirect()->route('teachers.edit', ['id' => $teacherId])->with('message', 'Teacher created successfully');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create teacher: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(string $id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher_board = DB::select('CALL shikshaonline.get_teacherboards(?)', [$id]);
        $all_boards = DB::table('board_master')->get();
        $teacher_subject = DB::select('CALL shikshaonline.get_teachersubject(?)', [$id]);
        $teacher_slot = DB::select('CALL shikshaonline.get_teacherslot(?)', [$id]);
        $all_slots = SlotMaster::all();
        $teacher_rating = DB::table('teacher_rating')->where('teacherid', $id)->first();
        $qualification = QualificationMaster::all();
        $results1 = DB::select('CALL shikshaonline.get_teachersubject(?)', [$id]);
        $results2 = DB::select('CALL shikshaonline.get_teachersubrate(?)', [$id]);
        $day_master = DB::table('day_master')->get();
        $joined_results = [];
        foreach ($results1 as $row1) {
            $foundMatch = false; 
            foreach ($results2 as $row2) {
                if ($row1->subjectname == $row2->subjectname && 
                    $row1->categoryname == $row2->categoryname && 
                    $row1->class == $row2->class) {
                    $joined_results[] = (object) array_merge((array)$row1, (array)$row2);
                    $foundMatch = true; 
                    break;
                }
            }
            if (!$foundMatch) {
                $row1->hourlyrate_onetoone = 0; 
                $row1->hourlyrate_group = 0;
                $joined_results[] = $row1;
            }
        }

        $imageData = null;
        if ($teacher->photo) {
            $imageData = base64_encode($teacher->photo);
        }
        $status = Status_Master::all();
        $subjects = Subject::all();
        $categories = CategoryMaster::all();
        return view('teachers.teacher', [
            'teacher' => $teacher,
            'teacher_board' => $teacher_board,
            'teacher_subject' => $joined_results,
            'teacher_slot' => $teacher_slot,
            'teacher_rating' => $teacher_rating,
            'mode' => 'view',
            'imageData' => $imageData,
            'qualification' => $qualification,
            'status' => $status,
            'subjects' => $subjects,
            'categories' => $categories, 
            'all_boards' => $all_boards,
            'all_slots' => $all_slots,
            'all_days' => $day_master,
        ]);
    }

    public function edit(string $id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher_board = DB::select('CALL shikshaonline.get_teacherboards(?)', [$id]);
        $all_boards = DB::table('board_master')->get();
        $teacher_subject = DB::select('CALL shikshaonline.get_teachersubject(?)', [$id]);
        $teacher_slot = DB::select('CALL shikshaonline.get_teacherslot(?)', [$id]);
        $all_slots = SlotMaster::all();
        $teacher_rating = DB::table('teacher_rating')->where('teacherid', $id)->get();
        $qualification = QualificationMaster::all();
        $results1 = DB::select('CALL shikshaonline.get_teachersubject(?)', [$id]);
        $results2 = DB::select('CALL shikshaonline.get_teachersubrate(?)', [$id]);
        $joined_results = [];
        foreach ($results1 as $row1) {
            $foundMatch = false; 
            foreach ($results2 as $row2) {
                if ($row1->subjectname == $row2->subjectname && 
                    $row1->categoryname == $row2->categoryname && 
                    $row1->class == $row2->class) {
                        $mergedRow = (object) array_merge((array) $row1, (array) $row2);
                        $mergedRow->id = $row1->id; 
                        $joined_results[] = $mergedRow;             
                        $foundMatch = true; 
                        break;
                }
            }
            if (!$foundMatch) {
                $row1->hourlyrate_onetoone = 0; 
                $row1->hourlyrate_group = 0;
                $joined_results[] = $row1;
            }
        }
        $imageData = null;
        if ($teacher->photo) {
            $imageData = base64_encode($teacher->photo);
        }
        $subjects = Subject::all();
        $categories = CategoryMaster::all();
        $status = Status_Master::all();
        $day_master = DB::table('day_master')->get();
        return view('teachers.teacher', [
            'teacher' => $teacher,
            'teacher_board' => $teacher_board,
            'teacher_subject' => $joined_results,
            'teacher_slot' => $teacher_slot,
            'teacher_rating' => $teacher_rating,
            'mode' => 'edit',
            'imageData' => $imageData,
            'qualification' => $qualification,
            'subjects' => $subjects,
            'categories' => $categories, 
            'status' => $status,
            'all_boards' => $all_boards,
            'all_slots' => $all_slots,
            'all_days' => $day_master,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'highest_qualification' => 'required|string|max:255',
            'experience' => 'required|integer',
            'gender' => 'required|string|in:M,F',
            'highspeed_internet' => 'required|boolean',
            'status' => 'required|integer',
            'profile_picture' => 'nullable|image|max:512', 
        ]);

        $teacher = Teacher::find($id);

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $imageContent = file_get_contents($file); 
            $teacher->photo = $imageContent;
        }

        $teacher->firstname = $validated['firstname'];
        $teacher->lastname = $validated['lastname'];
        $teacher->highest_qualification = $validated['highest_qualification'];
        $teacher->experience = $validated['experience'];
        $teacher->gender = $validated['gender'];
        $teacher->highspeed_internet = $validated['highspeed_internet'];
        $teacher->status = $validated['status'];
        $teacher->save();

        return redirect()->route('teachers.list')->with('message', 'Teacher updated successfully');
    }

    

    public function destroy(string $id)
    {
        DB::table('shikshaonline.teacher_master')
            ->where('id', $id)
            ->update(['status' => 2]);

        return redirect()->route('teachers.list')
            ->with('message', 'Teacher successfully deleted with id ' . $id);
    }

    public function addTeacherSubject(Request $request)
    {
        try {
            $teacherId = DB::table('teacher_subjects')
                ->where('teacherid', $request->teacher_id)
                ->where('subjectid', $request->subject_id)
                ->first();

            if (!$teacherId) {
                DB::select('CALL shikshaonline.create_teachersubject(?, ?)', [
                    $request->teacher_id,
                    $request->subject_id,
                ]);

                DB::table('subject_rate')
                    ->insert([
                        'teacherid' => $request->teacher_id,
                        'subjectid' => $request->subject_id,
                        'hourlyrate_onetoone' => $request->hourly_rate_onetoone,
                        'hourlyrate_group' => $request->hourly_rate_group,
                    ]);
            }else{

                $teacher_rate = DB::table('subject_rate')
                    ->where('teacherid', $request->teacher_id)
                    ->where('subjectid', $request->subject_id)
                    ->first();
                if ($teacher_rate) {
                    DB::table('subject_rate')
                        ->where('teacherid', $request->teacher_id)
                        ->where('subjectid', $request->subject_id)
                        ->update([
                            'hourlyrate_onetoone' => $request->hourly_rate_onetoone,
                            'hourlyrate_group' => $request->hourly_rate_group,
                        ]);
                } else {
                    DB::table('subject_rate')->insert([
                        'teacherid' => $request->teacher_id,
                        'subjectid' => $request->subject_id,
                        'hourlyrate_onetoone' => $request->hourly_rate_onetoone,
                        'hourlyrate_group' => $request->hourly_rate_group,
                    ]);
                }

            }
            return redirect()->back()->with('message', 'Teacher Rate updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to create teacher: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function updateTeacherSubject(Request $request, string $id)
    {
                try {
                    
                    $teacher = DB::table('teacher_subjects')
                            ->where('teacherid', $request->teacher_id)
                            ->where('subjectid', $request->subject_id)
                            ->update(['status' => $request->status]);
                

                    $teacher_rate = DB::table('subject_rate')
                            ->where('teacherid', $request->teacher_id)
                            ->where('subjectid', $request->subject_id)
                            ->first();

                    if ($teacher_rate) {
                            DB::table('subject_rate')
                                ->where('teacherid', $request->teacher_id)
                                ->where('subjectid', $request->subject_id)
                                ->update([
                                    'hourlyrate_onetoone' => $request->hourly_rate_onetoone,
                                    'hourlyrate_group' => $request->hourly_rate_group,
                                ]);
                    } else {
                            DB::table('subject_rate')->insert([
                                'teacherid' => $request->teacher_id,
                                'subjectid' => $request->subject_id,
                                'hourlyrate_onetoone' => $request->hourly_rate_onetoone,
                                'hourlyrate_group' => $request->hourly_rate_group,
                            ]);
                    }
                    return redirect()->back()->with('message', 'Subject Rate updated successfully');
        } catch (\Exception $e) {
                    return redirect()->back()
                        ->with('error', 'Failed to update subject rate: ' . $e->getMessage())
                        ->withInput();
        }
    }

    public function deleteTeacherSubject(string $id)
    {
        try {
            $updatedRows = DB::table('teacher_subjects')
                ->where('id', $id)
                ->update(['status' => 2]);
    
            if ($updatedRows === 0) {
                Log::warning("No teacher_subjects record found with ID: $id");
                return response()->json([
                    'success' => false,
                    'message' => 'No record found to update'
                ], 404);
            }
    
            return response()->json([
                'success' => true,
                'message' => 'Subject status updated successfully'
            ], 200); 
        } catch (\Exception $e) {
            Log::error('Failed to update teacher_subjects status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the subject'
            ], 500); 
        }
    } 
    
    public function updateTeacherBoard(Request $request, string $id)
    {
        try {
            $selectedBoardIds = $request->input('boards', []);
            $teacherBoards = DB::table('teacher_boards')
                ->where('teacherid', $id)
                ->pluck('boardid')
                ->toArray();

            $boardsToRemove = array_diff($teacherBoards, $selectedBoardIds);
            $boardsToAdd = array_diff($selectedBoardIds, $teacherBoards);

            if (!empty($boardsToRemove)) {
                DB::table('teacher_boards')
                    ->where('teacherid', $id)
                    ->whereIn('boardid', $boardsToRemove)
                    ->delete();
            }
            foreach ($boardsToAdd as $boardId) {
                DB::table('teacher_boards')->insert([
                    'teacherid' => $id,
                    'boardid' => $boardId,
                ]);
            }
            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Teacher boards updated successfully']);
            }
            return redirect()->back()->with('message', 'Teacher boards updated successfully');
            
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to update teacher boards: ' . $e->getMessage()]);
            }

            return redirect()->back()
                ->with('error', 'Failed to update teacher boards: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function updateTeacherSlot(Request $request, string $id)
    {
        try {
            // Get the selected slot-day combinations
            $selectedSlots = $request->input('slots', []);

            // Split the selected slots into separate arrays for slotid and dayid
            $selectedSlotIds = [];
            $selectedDayIds = [];
            foreach ($selectedSlots as $slot) {
                list($slotId, $day) = explode('_', $slot); // Split slotid and dayid
                $selectedSlotIds[] = $slotId;
                $selectedDayIds[] = $day;
            }

            // Get the current slots for the teacher (both slotid and dayid)
            $teacherSlots = DB::table('teacher_slot')
                ->where('teacherid', $id)
                ->get(['slotid', 'day']); // Get only slotid and dayid

            // Prepare current slots as arrays of slotid and dayid
            $teacherSlotCombinations = $teacherSlots->map(function($teacherSlot) {
                return $teacherSlot->slotid . '_' . $teacherSlot->day; // Combination of slotid and dayid
            })->toArray();

            // Calculate the slots to remove and add
            $slotToRemove = array_diff($teacherSlotCombinations, $selectedSlots);
            $slotToAdd = array_diff($selectedSlots, $teacherSlotCombinations);


            if (!empty($slotToRemove)) {
                foreach ($slotToRemove as $combination) {
                    list($slotId, $day) = explode('_', $combination);
                        DB::table('teacher_slot')
                        ->where('teacherid', $id)
                        ->where('slotid', $slotId)
                        ->where('day', $day)  
                        ->delete();
                }
            }
            
            foreach ($slotToAdd as $combination) {
                list($slotId, $day) = explode('_', $combination);
                DB::statement('CALL create_teacherslot(?, ?, ?)', [$id,$slotId,$day]);
            }

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Teacher slots updated successfully']);
            }

            return redirect()->back()->with('message', 'Teacher slots updated successfully');
            
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to update teacher slots: ' . $e->getMessage()]);
            }

            return redirect()->back()
                ->with('error', 'Failed to update teacher slots: ' . $e->getMessage())
                ->withInput();
        }
    }

}
