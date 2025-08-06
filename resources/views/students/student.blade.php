@extends('layouts.main')

@section('title', 
    $mode == 'edit' ? 'Edit Student' :  'Add New Student'
)

@section('content')
<div class="d-flex align-items-center justify-content-between w-100 row">
    <div class="col-md-6">    
        <h1 class="mb-0 mr-3">
            @if ($mode == 'edit')
                Edit Student
            @else
                Add Student
            @endif
        </h1>
    </div>
</div>

<div class="sb2-2-2">
    <ul>
        <li><a href="/dashboard"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
        <li class="active-bre"><a href="/list-student"> Users(Students)</a></li>
        <li class="active-bre">
            <a href="#">
                @if ($mode == 'edit')
                    Edit Student
                @else
                    Add Student
                @endif
            </a>
        </li>
        <li class="page-back"><a href="/list-student"><i class="fa fa-backward" aria-hidden="true"></i> Back</a></li>
    </ul>
</div>

<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp">

                <form action="{{ $mode == 'edit' ? route('student.update', $students->id) : route('student.store') }}" method="POST" enctype="multipart/form-data">
                 @csrf
                 @if($mode == 'edit')
                            @method('PUT') 
                @endif

                <div class="row inn-title d-flex justify-content-between align-items-center">
                    <div class="col-md-6 d-flex align-items-center">
                        <h4 class="mb-0">
                            @if ($mode == 'edit')
                                Edit Student Details
                            @else
                                New Student Details
                            @endif
                        </h4>
                    </div>
                    <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                        <button type="submit" class="btn btn-success btn-sm" style="float:right;">{{ $mode == 'edit' ? 'Update Student' : 'Save Student' }}</button>
                    </div>
                </div>

                @if(session('message'))
                    <div id="message" class="alert alert-success">
                        {{ session('message') }}
                    </div>

                    <script>
                        setTimeout(function() {
                            document.getElementById('message').style.display = 'none';
                        }, 10000);  
                    </script>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="tab-inn">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="firstname">First Name</label>
                                    <input type="text" name="firstname" id="firstname" class="form-control" value="{{ old('firstname', $students->firstname ?? '') }}" {{ (isset($students) && request()->routeIs('students.show')) ? 'disabled' : '' }} required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lastname">Last Name</label>
                                    <input type="text" name="lastname" id="lastname" class="form-control" value="{{ old('lastname', $students->lastname ?? '') }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $students->email ?? '') }}" {{ (isset($students) && (request()->routeIs('student.edit'))) ? 'disabled' : '' }} required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mobileno">Mobile Number</label>
                                    <input type="text" name="mobileno" id="mobileno" class="form-control" value="{{ old('mobileno', $students->mobileno ?? '') }}" {{ (isset($students) && (request()->routeIs('student.edit'))) ? 'disabled' : '' }} required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="gradeid">Grade ID</label>
                                    <input type="number" name="gradeid" id="gradeid" class="form-control" value="{{ old('gradeid', $students->gradeid ?? '') }}"  required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pincode">Pincode</label>
                                    <input type="text" name="pincode" id="pincode" class="form-control" value="{{ old('pincode', $students->pincode ?? '') }}"  required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="board">Board</label>
                                    <select name="board" id="board" class="form-control" required>
                                        <option value="0">--Select Board--</option>
                                        @foreach($board as $brd)
                                            <option value="{{$brd->id}}" 
                                                {{ old('board', $students->board ?? '') == $brd->id ? 'selected' : '' }}>
                                                {{$brd->boardname}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            @if ($mode != 'add')
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control" required>
                                        @foreach($status as $stat)
                                            <option value="{{$stat->id}}" 
                                                {{ old('status', $students->status ?? '') == $stat->id ? 'selected' : '' }}>
                                                {{$stat->status}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @endif
                        </div>

                </div>
                </form>
            </div>
        </div>
    </div>
</div>


@if ($mode != 'add')
<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp shadow-sm p-4 bg-white rounded">
                <div class="inn-title" style="padding: 15px;border-bottom: 1px solid #dee2e6;">
                    <div class="row align-items-center">
                        <div class="col-md-6 d-flex align-items-center">
                            <h4 class="mb-0">Student Subjects</h4>
                        </div>
                        <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                            @if($mode != 'add')
                            <button class="btn btn-success btn-sm" id="saveSubjects" style="float: right;">Save Subjects</button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="tab-inn">
                    <div class="row">
                        @php
                            $studentSubjectID = array_column($student_subject, 'subjectid');
                        @endphp

                        @foreach($all_subjects as $index => $subject)
                            @php
                                $isChecked = in_array($subject->id, $studentSubjectID);
                            @endphp
                            <div class="col-md-2 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input subject-checkbox" type="checkbox" id="subject_{{ $subject->id }}" value="{{ $subject->id }}" {{ $isChecked ? 'checked' : '' }}>
                                    <label class="form-check-label" for="subject_{{ $subject->id }}"> {{ $subject->subjectname }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif


@endsection
@push('scripts')
<script src="{{ asset('js/scripts/student_script.js')}}"></script>
@endpush
