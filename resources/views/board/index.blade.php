@extends('layouts.main')

@section('title', 'Manage Board')

@section('content')
<div class="d-flex align-items-center justify-content-between w-100 row">
    <div class="col-md-6">    
        <h1 class="mb-0 mr-3">Board List</h1>
    </div>
</div>

<div class="sb2-2-2">
    <ul>
        <li><a href="/dashboard"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
        <li class="active-bre"><a href="/list-board"> Boards</a></li>
        <li class="page-back"><a href="/dashboard"><i class="fa fa-backward" aria-hidden="true"></i> Back</a></li>
    </ul>
</div>

<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp">
                <div class="row align-items-center inn-title">
                        <div class="col-md-6 d-flex align-items-center">
                            <h4 class="mb-0">List Boards</h4>
                        </div>
                        <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                            <a href="{{ route('board.create') }}" class="btn btn-success btn-sm" style="float: right;">Add Board</a>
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
                        <table id="boardTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Board Name</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th style="width: 150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($boards as $board)
                                <tr>
                                    <td><span class="list-board-id">{{ $board->id }}</span></td>
                                    <td><span class="list-board-name">{{ $board->boardname }}</span></td>
                                    <td><span class="list-board-category">{{ $board->categories->categoryname }}</span></td>
                                    <td> @if($board->status != 2)
                                            <span style="color: green;">@if($board->statuses) {{ $board->statuses->status }} @endif </span>
                                        @else
                                            <span style="color: red;">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="width: 150px;">
                                        @if($board->status == 1)
                                        <a href="{{ route('board.destroy', $board->id) }}" title="Delete" class="d-inline-block" onclick="event.preventDefault(); confirmDelete('{{ route('board.destroy', $board->id) }}')"><i class="fa fa-trash"></i></a>
                                        @endif
                                        <a href="{{ route('board.edit', $board->id) }}" title="Edit" class="d-inline-block"><i class="fa fa-edit"></i></a>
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
<script src="{{ asset('js/scripts/board_script.js')}}"></script>
@endpush