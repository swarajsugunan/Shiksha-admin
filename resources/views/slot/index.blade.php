@extends('layouts.main')

@section('title', 'Manage Slot')

@section('content')
<div class="d-flex align-items-center justify-content-between w-100 row">
    <div class="col-md-6">    
        <h1 class="mb-0 mr-3">Slot List</h1>
    </div>
</div>

<div class="sb2-2-2">
    <ul>
        <li><a href="/dashboard"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
        <li class="active-bre"><a href="#"> Slots</a></li>
        <li class="page-back"><a href="/dashboard"><i class="fa fa-backward" aria-hidden="true"></i> Back</a></li>
    </ul>
</div>

<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp">
                <div class="row align-items-center inn-title">
                        <div class="col-md-6 d-flex align-items-center">
                            <h4 class="mb-0">List Slots</h4>
                        </div>
                        <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                            <a href="{{ route('slot.create') }}" class="btn btn-success btn-sm" style="float: right;">Add Slot</a>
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
                        <table id="slotTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Slot Number</th>
                                    <th>Duration(hour)</th>
                                    <th>Status</th>
                                    <th style="width: 150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($slots as $slot)
                                <tr>
                                    <td><span class="list-slot-id">{{ $slot->id }}</span></td>
                                    <td><span class="list-slot-name">{{ (int) $slot->slotnumber }}</span></td>
                                    <td><span class="list-slot-duration">{{ $slot->duration }}</span></td>
                                    <td> @if($slot->status != 2)
                                            <span style="color: green;">@if($slot->statuses) {{ $slot->statuses->status }} @endif </span>
                                        @else
                                            <span style="color: red;">Inactive</span>
                                        @endif
                                    </td>
                                    <td style="width: 150px;">
                                        @if($slot->status == 1)
                                        <a href="{{ route('slot.destroy', $slot->id) }}" title="Delete" class="d-inline-block" onclick="event.preventDefault(); confirmDelete('{{ route('slot.destroy', $slot->id) }}')"><i class="fa fa-trash"></i></a>
                                        @endif
                                        <a href="{{ route('slot.edit', $slot->id) }}" title="Edit" class="d-inline-block"><i class="fa fa-edit"></i></a>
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
<script src="{{ asset('js/scripts/slot_script.js')}}"></script>
@endpush