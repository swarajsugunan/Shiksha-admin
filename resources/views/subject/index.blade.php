@extends('layouts.main')

@section('title', 'Manage Subjects')

@section('content')
<div class="d-flex align-items-center justify-content-between w-100 row">
    <div class="col-md-6">    
        <h1 class="mb-0 mr-3">Subject List</h1>
    </div>
</div>

<div class="sb2-2-2">
    <ul>
        <li><a href="/dashboard"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
        <li class="active-bre"><a href="#"> Subjects</a></li>
        <li class="page-back"><a href="/dashboard"><i class="fa fa-backward" aria-hidden="true"></i> Back</a></li>
    </ul>
</div>

<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp">
                <div class="row align-items-center inn-title">
                        <div class="col-md-6 d-flex align-items-center">
                            <h4 class="mb-0">List Subjects</h4>
                        </div>
                        <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                            <a href="{{ route('subject.create') }}" class="btn btn-success btn-sm" style="float: right;">Add Subject</a>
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
                        <table id="subjectTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Subject Name</th>
                                    <th>Category</th>
                                    <th>Class</th>
                                    <th>Status</th>
                                    <th style="width: 150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($subjects as $subject)
                                <tr>
                                    <td><span class="list-subject-id">{{ $subject->id }}</span></td>
                                    <td><span class="list-subject-name">{{ $subject->subjectname }}</span></td>
                                    <td><span class="list-subject-category">{{ $subject->category }}</span></td>
                                    <td><span class="list-subject-class">{{ $subject->class }}</span></td>
                                    <td> @if($subject->status != 2)
                                        <span style="color: green;">@if($subject->statuses) {{ $subject->statuses->status }} @endif </span>
                                        @else
                                        <span style="color: red;">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="width: 150px;">
                                        @if($subject->status == 1)
                                        <a href="{{ route('subject.destroy', $subject->id) }}" title="Delete" class="d-inline-block" onclick="event.preventDefault(); confirmDelete('{{ route('subject.destroy', $subject->id) }}')"><i class="fa fa-trash"></i></a>
                                        @endif
                                        <a href="{{ route('subject.edit', $subject->id) }}" title="Edit" class="d-inline-block"><i class="fa fa-edit"></i></a>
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
<script src="{{ asset('js/scripts/subject_script.js')}}"></script>
@endpush