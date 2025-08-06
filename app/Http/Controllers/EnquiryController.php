<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class EnquiryController extends Controller
{
    
    public function index()
    {
        $enquiries = DB::table('shikshaonline.enquiry_master')
        ->leftjoin('shikshaonline.student_master', 'shikshaonline.enquiry_master.studentid', '=', 'shikshaonline.student_master.id')
        ->leftjoin('shikshaonline.board_master', 'shikshaonline.enquiry_master.boardid', '=', 'shikshaonline.board_master.id')
        ->leftjoin('shikshaonline.status_master', 'shikshaonline.enquiry_master.status', '=', 'shikshaonline.status_master.id')
        ->select(
            'enquiry_master.id', 
            'student_master.firstname',  // Removed extra space here
            'student_master.lastname',
            'enquiry_master.pincode',
            'enquiry_master.classtype',
            'board_master.boardname',
            'enquiry_master.budget',
            'enquiry_master.day_availability',
            'enquiry_master.created_on',
            'status_master.status as status_name',
            'enquiry_master.status'
        )
        ->get();
        return view('enquiry.index', compact('enquiries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student_details = DB::table('shikshaonline.enquiry_master')
            ->leftJoin('shikshaonline.student_master', 'shikshaonline.enquiry_master.studentid', '=', 'shikshaonline.student_master.id')
            ->leftJoin('shikshaonline.board_master', 'shikshaonline.enquiry_master.boardid', '=', 'shikshaonline.board_master.id')
            ->leftJoin('shikshaonline.category_master', 'shikshaonline.board_master.category', '=', 'shikshaonline.category_master.id')
            ->leftJoin('shikshaonline.status_master', 'shikshaonline.enquiry_master.status', '=', 'shikshaonline.status_master.id')
            ->select(
                'student_master.firstname',
                'student_master.lastname',
                'student_master.email',
                'student_master.mobileno',
                'enquiry_master.pincode',
                'enquiry_master.classtype',
                'enquiry_master.created_on',
                'board_master.boardname',
                'category_master.categoryname',
                'enquiry_master.budget',
                'enquiry_master.day_availability',
                'enquiry_master.created_on',
                'status_master.status as status_name'
            )
            ->where('enquiry_master.id', '=', $id)
            ->first(); 
           
        $subject_details = DB::table('shikshaonline.enquiry_subjects')
            ->leftJoin('shikshaonline.subject_master', 'shikshaonline.enquiry_subjects.subjectid', '=', 'shikshaonline.subject_master.id')
            ->select('shikshaonline.subject_master.subjectname')
            ->where('shikshaonline.enquiry_subjects.enquiryid', $id)
            ->get();
        
        return view('enquiry.enquiry', ['student_details' => $student_details,'subject_details' => $subject_details]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('shikshaonline.enquiry_master')
            ->where('id', $id)
            ->update(['status' => 2]);

        return redirect()->route('enquiry.list')
            ->with('message', 'Enquiry successfully deleted with id ' . $id);
    }
}
