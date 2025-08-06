@extends('layouts.main')

@section('title', 'Manage ClassType')

@section('content')
<div class="d-flex align-items-center justify-content-between w-100 row">
    <div class="col-md-6">    
        <h1 class="mb-0 mr-3">ClassType List</h1>
    </div>
</div>

<div class="sb2-2-2">
    <ul>
        <li><a href="/dashboard"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
        <li class="active-bre"><a href="#"> ClassType</a></li>
        <li class="page-back"><a href="/dashboard"><i class="fa fa-backward" aria-hidden="true"></i> Back</a></li>
    </ul>
</div>

<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp">
                <div class="row align-items-center inn-title">
                        <div class="col-md-6 d-flex align-items-center">
                            <h4 class="mb-0">List ClassType</h4>
                        </div>
                        <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                            <a href="{{ route('classtype.create') }}" class="btn btn-success btn-sm" style="float: right;">Add ClassType</a>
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
                        <table id="classtypeTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>ClassType</th>
                                    <th>Status</th>
                                    <th style="width: 150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($classtype as $classtypes)
                                <tr>
                                    <td><span class="list-classtypes-id">{{ $classtypes->id }}</span></td>
                                    <td><span class="list-classtypes-name">{{ $classtypes->class_type }}</span></td>
                                    <td> @if($classtypes->status != 2)
                                            <span style="color: green;">@if($classtypes->statuses) {{ $classtypes->statuses->status }} @endif </span>
                                        @else
                                            <span style="color: red;">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="width: 150px;">
                                        @if($classtypes->status == 1)
                                        <a href="{{ route('classtype.destroy', $classtypes->id) }}" title="Delete" class="d-inline-block" onclick="event.preventDefault(); confirmDelete('{{ route('classtype.destroy', $classtypes->id) }}')"><i class="fa fa-trash"></i></a>
                                        @endif
                                        <a href="{{ route('classtype.edit', $classtypes->id) }}" title="Edit" class="d-inline-block"><i class="fa fa-edit"></i></a>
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
<script src="{{ asset('js/scripts/classtypes_script.js')}}"></script>
@endpush