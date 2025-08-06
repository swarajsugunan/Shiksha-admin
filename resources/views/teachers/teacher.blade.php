@extends('layouts.main')

@section('title', 
    $mode == 'edit' ? 'Edit Teacher' : ($mode == 'view' ? 'View Teacher' : 'Add New Teacher')
)

@section('content')
<div class="d-flex align-items-center justify-content-between w-100 row">
    <div class="col-md-6">    
        <h1 class="mb-0 mr-3">
            @if ($mode == 'edit')
                Edit Teacher
            @elseif ($mode == 'view')
                View Teacher
            @else
                Add Teacher
            @endif
        </h1>
    </div>
</div>

<div class="sb2-2-2">
    <ul>
        <li><a href="/dashboard"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
        <li class="active-bre"><a href="/list-teacher"> Users(Teachers)</a></li>
        <li class="active-bre">
            <a href="#">
                @if ($mode == 'edit')
                    Edit Teacher
                @elseif ($mode == 'view')
                    View Teacher
                @else
                    Add Teacher
                @endif
            </a>
        </li>
        <li class="page-back"><a href="/list-teacher"><i class="fa fa-backward" aria-hidden="true"></i> Back</a></li>
    </ul>
</div>

<!--== Add/Edit Teacher Form ==-->
<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp">

            <form action="{{ $mode == 'edit' ? route('teachers.update', $teacher->id) : route('teachers.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if($mode == 'edit')
                            @method('PUT') 
                        @endif
                        
                <div class="row align-items-center inn-title">
                        <div class="col-md-6 d-flex align-items-center">
                            <h4 class="mb-0">
                                @if ($mode == 'edit')
                                    Edit Teacher Details
                                @elseif ($mode == 'view')
                                    View Teacher Details
                                @else
                                    New Teacher Details
                                @endif
                            </h4>
                        </div>
                        <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                            @if ($mode != 'view')
                                <button type="submit" class="btn btn-success btn-sm" style="float: right;">{{ $mode == 'edit' ? 'Update Teacher' : 'Save Teacher' }}</button>
                            @endif
                        </div>
                </div>

                @if(session('message'))
                    <div id="message" class="alert alert-success">
                        {{ session('message') }}
                    </div>

                    <script>
                        setTimeout(function() {
                            document.getElementById('message').style.display = 'none';
                        }, 10000);  // 10000 ms = 10 seconds
                    </script>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="tab-inn">


                        <div class="row" style="margin-bottom:10% !important;">
                            <div class="small-12 medium-2 large-2 columns">
                                <div class="d-flex align-items-center">
                                    <div class="circle">
                                    @if ($mode != 'add')
                                        @if ($imageData)
                                            <img class="profile-pic" src="data:image/jpeg;base64,{{ $imageData }}" alt="Profile Picture">
                                        @else
                                            <img class="profile-pic" src="https://t3.ftcdn.net/jpg/03/46/83/96/360_F_346839683_6nAPzbhpSkIpb8pmAwufkC7c5eD7wYws.jpg" alt="Profile Picture">
                                        @endif
                                    @else
                                            <img class="profile-pic" src="https://t3.ftcdn.net/jpg/03/46/83/96/360_F_346839683_6nAPzbhpSkIpb8pmAwufkC7c5eD7wYws.jpg" alt="Profile Picture">
                                    @endif

                                    @if ($mode != 'view')
                                        <input class="file-upload" type="file" accept="image/*" title="Upload Profile Picture" style="display: none;" name="profile_picture">
                                        <div class="camera-icon">
                                            <i class="fa fa-camera"></i>
                                        </div>
                                    @endif
                                    </div>
                                    @if ($mode != 'add')
                                    <div class="profile-details ms-4">
                                        <ul>
                                            <li id="Newsize"><strong>{{$teacher->firstname}} {{$teacher->lastname}}</strong> | {{$teacher->email}} | {{$teacher->mobileno}}</li>
                                            <li id="Newsize">{{$teacher->highest_qualification}}</li>
                                        </ul>
                                        <div class="d-flex align-items-center" id="Newsize">
                                            <span id="rating-value" class="rating-value me-2"></span>
                                            <div class="star-rating" id="star-rating"></div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row">
                        @if($mode != 'view')
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="firstname">First Name</label>
                                    <input type="text" name="firstname" id="firstname" class="form-control" value="{{ old('firstname', $teacher->firstname ?? '') }}" {{ (isset($teacher) && request()->routeIs('teachers.show')) ? 'disabled' : '' }} required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lastname">Last Name</label>
                                    <input type="text" name="lastname" id="lastname" class="form-control" value="{{ old('lastname', $teacher->lastname ?? '') }}" {{ (isset($teacher) && request()->routeIs('teachers.show')) ? 'disabled' : '' }} required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $teacher->email ?? '') }}" {{ (isset($teacher) && (request()->routeIs('teachers.show') || request()->routeIs('teachers.edit'))) ? 'disabled' : '' }} required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mobileno">Mobile Number</label>
                                    <input type="text" name="mobileno" id="mobileno" class="form-control" value="{{ old('mobileno', $teacher->mobileno ?? '') }}" {{ (isset($teacher) && (request()->routeIs('teachers.show') || request()->routeIs('teachers.edit'))) ? 'disabled' : '' }} required>
                                </div>
                            </div>
                        @endif

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="highest_qualification">Highest Qualification</label>
                                    <select name="highest_qualification" id="highest_qualification" class="form-control" {{ (isset($teacher) && request()->routeIs('teachers.show')) ? 'disabled' : '' }} required>
                                        <option value="0">--Select Highest Qualification--</option>
                                        @foreach($qualification as $quali)
                                            <option value="{{$quali->id}}" 
                                                {{ old('highest_qualification', $teacher->highest_qualification ?? '') == $quali->id ? 'selected' : '' }}>
                                                {{$quali->qualification}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="experience">Experience (Years)</label>
                                    <input type="number" name="experience" id="experience" class="form-control" value="{{ old('experience', $teacher->experience ?? '') }}" {{ (isset($teacher) && request()->routeIs('teachers.show')) ? 'disabled' : '' }} required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="gender">Gender</label>
                                    <select name="gender" id="gender" class="form-control" {{ (isset($teacher) && request()->routeIs('teachers.show')) ? 'disabled' : '' }} required>
                                        <option value="">Select Gender</option>
                                        <option value="M" {{ old('gender', $teacher->gender ?? '') == 'M' ? 'selected' : '' }}>Male</option>
                                        <option value="F" {{ old('gender', $teacher->gender ?? '') == 'F' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="highspeed_internet">High-Speed Internet Available</label>
                                    <select name="highspeed_internet" id="highspeed_internet" class="form-control" {{ (isset($teacher) && request()->routeIs('teachers.show')) ? 'disabled' : '' }} required>
                                        <option value="1" {{ old('highspeed_internet', $teacher->highspeed_internet ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                        <option value="0" {{ old('highspeed_internet', $teacher->highspeed_internet ?? '') == '0' ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                            </div>
                            @if ($mode != 'add')
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control" {{ (isset($teacher) && request()->routeIs('teachers.show')) ? 'disabled' : '' }} required>
                                        @foreach($status as $stat)
                                                <option value="{{$stat->id}}" 
                                                    {{ old('status', $teacher->status ?? '') == $stat->id ? 'selected' : '' }}>
                                                    {{$stat->status}}
                                                </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @endif
                        </div>
                    </form>
                </div>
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
                            <h4 class="mb-0">Boards</h4>
                        </div>
                        <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                            @if($mode != 'view')
                            <button class="btn btn-success btn-sm" id="saveBoards" style="float: right;">Save Boards</button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="tab-inn">
                    <div class="row">
                        @php
                            $teacherBoardID = array_column($teacher_board, 'boardid');
                        @endphp

                        @foreach($all_boards as $index => $board)
                            @php
                                $isChecked = in_array($board->id, $teacherBoardID);
                            @endphp
                            <div class="col-md-2 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input board-checkbox" type="checkbox" id="board_{{ $board->id }}" value="{{ $board->id }}" {{ $isChecked ? 'checked' : '' }}>
                                    <label class="form-check-label" for="board_{{ $board->id }}" id="Newsize"> {{ $board->boardname }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp">
                <div class="inn-title" style="padding: 15px;border-bottom: 1px solid #dee2e6;">
                    <div class="row align-items-center">
                        <div class="col-md-6 d-flex align-items-center">
                            <h4 class="mb-0">Subjects</h4>
                        </div>
                        <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                            @if($mode != 'view')
                            <button class="btn btn-success btn-sm" id="add-row" style="float: right;">Add Row</button>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="tab-inn">
                    <div class="table-responsive table-desi">
                        <table id="Table" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Subject Name</th>
                                    <th>Category</th>
                                    <th>Class</th>
                                    <th>Hourly Rate (One-One)</th>
                                    <th>Hourly Rate (Group)</th>
                                    <th>Status</th>
                                    @if($mode != 'view')
                                    <th>Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($teacher_subject))
                                    @foreach($teacher_subject as $subject)
                                        <tr data-id="{{ $subject->id }}">
                                            <td>{{ $subject->subjectname }}</td>
                                            <td>{{ $subject->categoryname }}</td>
                                            <td>{{ $subject->class }}</td>
                                            <td>{{ '$' . number_format($subject->hourlyrate_onetoone, 2) }}</td>
                                            <td>{{ '$' . number_format($subject->hourlyrate_group, 2) }}</td>
                                            <td> @if($subject->status != 2)
                                                    <span style="color: green;">{{ $subject->statusname }}</span>
                                                @else
                                                    <span style="color: red;">Inactive</span>
                                                @endif
                                            </td>
                                            @if($mode != 'view')
                                            <td>
                                                <span class="d-inline-block edit-row" title="Edit" style="cursor: pointer;"><i class="fa fa-edit"></i></span>
                                                <span class="d-inline-block delete-row" title="Delete" style="cursor: pointer;"><i class="fa fa-trash"></i></span>
                                            </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center text-danger">No subject found for this teacher.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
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
                            <h4 class="mb-0">Slots</h4>
                        </div>
                        <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                            @if($mode != 'view')
                            <button class="btn btn-success btn-sm" id="saveSlots" style="float: right;">Save Slots</button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="tab-inn">
                    <div class="row">
                        @php
                            $teacherSlotIDs = [];
                            foreach ($teacher_slot as $slot) {
                                $teacherSlotIDs[] = $slot->slotid . '_' . $slot->dayid;
                            }
                        @endphp
                        @foreach($all_days as $day)
                            <div class="col-12">
                                <h5 class="mt-3">{{ $day->day_name }}</h5> 
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    @foreach($all_slots as $index => $slot)
                                        @php
                                            $isChecked = in_array($slot->id . '_' . $day->id, $teacherSlotIDs);
                                        @endphp
                                        <div class="col-md-1 mb-2">
                                            <label class="toggle-label" for="slot_{{ $slot->id }}_{{ $day->id }}">
                                                <input 
                                                    type="checkbox" 
                                                    id="slot_{{ $slot->id }}_{{ $day->id }}" 
                                                    class="toggle-input slot-checkbox" 
                                                    value="{{ $slot->id }}_{{ $day->id }}" 
                                                    {{ $isChecked ? 'checked' : '' }}>
                                                <span class="toggle-button">{{ $slot->slotnumber }}</span>
                                            </label>
                                        </div>
                                    @endforeach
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
<script>
    const subjects = @json($subjects);
    const categories = @json($categories);
    const statuses = @json($status);
    const mod = @json($mode);

    @if($mode != 'add')
        const teacherRating = @json($teacher_rating);
    @endif
</script>
<script src="{{ asset('js/scripts/teacher_script.js')}}"></script>
@endpush



