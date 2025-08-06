@extends('layouts.main')

@section('title', 'Manage Teachers')

@section('content')
<div class="d-flex align-items-center justify-content-between w-100 row">
    <div class="col-md-6">    
        <h1 class="mb-0 mr-3">Teachers List</h1>
    </div>
</div>

<div class="sb2-2-2">
    <ul>
        <li><a href="/dashboard"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
        <li class="active-bre"><a href="#"> Users(Teachers)</a></li>
        <li class="page-back"><a href="/dashboard"><i class="fa fa-backward" aria-hidden="true"></i> Back</a></li>
    </ul>
</div>

<!--== User Details ==-->
<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp">
                <div class="row align-items-center inn-title">
                        <div class="col-md-6 d-flex align-items-center">
                            <h4 class="mb-0">List Teachers</h4>
                        </div>
                        <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                            <a href="{{ route('teachers.create') }}" class="btn btn-success btn-sm" style="float: right;">Add Teacher</a>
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
                <div class="tab-inn">
                    <div class="table-responsive table-desi">
                        <table id="teacherTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile No</th>
                                    <th>Gender</th>
                                    <th>Status</th>
                                    <th style="width: 150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($teachers as $teacher)
                                <tr>
                                    <td><span class="list-teacher-id">{{ $teacher->id }}</span></td>
                                    <td><span class="list-teacher-name">{{ $teacher->firstname }} {{ $teacher->lastname }}</span></td>
                                    <td><span class="list-teacher-email">{{ $teacher->email }}</span></td>
                                    <td><span class="list-teacher-mobileno">{{ $teacher->mobileno }}</span></td>
                                    <td><span class="list-teacher-gender">{{ ucfirst($teacher->gender) }}</span></td>
                                    <td>
                                        @if($teacher->status == 1)
                                            <span style="color: green;">@if($teacher->statuses) {{ $teacher->statuses->status }} @endif</span>
                                        @else
                                            <span style="color: red;">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="width: 150px;">
                                        @if($teacher->status == 1)
                                        <a href="{{ route('teachers.destroy', $teacher->id) }}" title="Delete" class="d-inline-block" onclick="event.preventDefault(); confirmDelete('{{ route('teachers.destroy', $teacher->id) }}')"><i class="fa fa-trash"></i></a>
                                        @endif
                                        <a href="{{ route('teachers.edit', $teacher->id) }}" title="Edit" class="d-inline-block"><i class="fa fa-edit"></i></a>
                                        <a href="{{ route('teachers.show', $teacher->id) }}" title="View" class="d-inline-block"><i class="fa fa-eye"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>    const mod = 'add';</script>
<script src="{{ asset('js/scripts/teacher_script.js')}}"></script>
@endpush