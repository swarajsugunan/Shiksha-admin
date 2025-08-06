@extends('layouts.main')

@section('title', 'View Enquiry')

@section('content')
<div class="d-flex align-items-center justify-content-between w-100 row">
    <div class="col-md-6">    
        <h1 class="mb-0 mr-3">View Enquiry</h1>
    </div>
</div>

<div class="sb2-2-2">
    <ul>
        <li><a href="/dashboard"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
        <li class="active-bre"><a href="/list-enquiry"> Enquiry</a></li>
        <li class="active-bre"><a href="#">View Enquiry</a></li>
        <li class="page-back"><a href="/list-enquiry"><i class="fa fa-backward" aria-hidden="true"></i> Back</a></li>
    </ul>
</div>

<div class="sb2-2-1">
                    <h2>Enquiry Dashboard</h2>
                    <div class="db-3">
                        <ul>
                            <li>
                                <div class="dash-book dash-b-4" style="background: url('{{ asset('images/bg/subjects.jpg') }}') no-repeat center; background-size: cover;">
                                    <h5>Subjects</h5>
                                    <h4>{{ count($subject_details) }}</h4>
                                </div>
                            </li>
                            <li>
                                <div class="dash-book dash-b-2" style="background: url('{{ asset('images/bg/teacher_enquired.jpg') }}') no-repeat center; background-size: cover;">
                                    <h5>Enquired Teachers</h5>
                                    <h4>12</h4>
                                </div>
                            </li>
                            <li>
                                <div class="dash-book dash-b-3" style="background: url('{{ asset('images/bg/tchrs.jpg') }}') no-repeat center; background-size: cover;">
                                    <h5>Responded Teachers</h5>
                                    <h4>3</h4>
                                </div>
                            </li>
                        </ul>
                    </div>
</div>

<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp">

            <form>
                <div class="row align-items-center inn-title">
                        <div class="col-md-6 d-flex align-items-center">
                            <h4 class="mb-0"> Enquiry Details </h4>
                        </div>
                </div>
                <div class="tab-inn">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="firstname">Student Name</label>
                                    <input type="text" name="studentname" id="studentname" class="form-control" value="{{ $student_details->firstname }} {{$student_details->lastname}}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="text" name="email" id="email" class="form-control" value="{{$student_details->email }}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mobile">Mobile Number</label>
                                    <input type="text" name="mobile" id="mobile" class="form-control" value="{{ $student_details->mobileno }}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pincode">Pincode</label>
                                    <input type="text" name="pincode" id="pincode" class="form-control" value="{{ $student_details->pincode}}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="classtype">ClassType</label>
                                    <input type="text" name="classtype" id="classtype" class="form-control" value="{{$student_details->classtype}}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="boardname">Board Name</label>
                                    <input type="text" name="boardname" id="boardname" class="form-control" value="{{$student_details->boardname}}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="categoryname">Category Name</label>
                                    <input type="text" name="categoryname" id="categoryname" class="form-control" value="{{$student_details->categoryname}}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="budget">Budget</label>
                                    <input type="text" name="budget" id="budget" class="form-control" value="{{$student_details->budget}}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="day_availability">Day Availability</label>
                                    <input type="text" name="day_availability" id="day_availability" class="form-control" value="{{$student_details->day_availability}}" disabled>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="created_date">Created Date</label>
                                    <input type="text" name="created_on" id="created_on" class="form-control" value="{{$student_details->created_on}}" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status_name">Status</label>
                                    <input type="text" name="status_name" id="status_name" class="form-control" value="{{$student_details->status_name}}" disabled>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp shadow-sm p-4 bg-white rounded">
                <div class="inn-title" style="padding: 15px;border-bottom: 1px solid #dee2e6;">
                    <div class="row align-items-center">
                        <div class="col-md-6 d-flex align-items-center">
                            <h4 class="mb-0">Enquired Subjects</h4>
                        </div>
                    </div>
                </div>
                <div class="tab-inn">
                    <div class="row">

                        @foreach($subject_details as $index => $subject_detail)
                            <div class="col-md-2 mb-2">
                                <div class="form-check">
                                            <label class="toggle-label">
                                                <span class="toggle-button">{{ $subject_detail->subjectname }}</span>
                                            </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/scripts/enquiry_script.js')}}"></script>
@endpush



