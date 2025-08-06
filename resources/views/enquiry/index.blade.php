@extends('layouts.main')

@section('title', 'Manage Enquiry')

@section('content')
<div class="d-flex align-items-center justify-content-between w-100 row">
    <div class="col-md-6">    
        <h1 class="mb-0 mr-3">Enquiry List</h1>
    </div>
    <div class="col-md-6">    
    </div>
</div>

<div class="sb2-2-2">
    <ul>
        <li><a href="/dashboard"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
        <li class="active-bre"><a href="#"> Enquiry</a></li>
        <li class="page-back"><a href="/dashboard"><i class="fa fa-backward" aria-hidden="true"></i> Back</a></li>
    </ul>
</div>

<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp">
                <div class="inn-title">
                    <h4>List Enquiry</h4>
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
                        <table id="enquiryTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Student Name</th>
                                    <th>Pincode</th>
                                    <th>ClassType</th>
                                    <th>BoardName</th>
                                    <th>Budget</th>
                                    <th>DayAvailability(hour)</th>
                                    <th>Created On</th>
                                    <th style="width: 150px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($enquiries as $enquiry)
                                <tr>
                                    <td><span class="list-enquiry-id">{{ $enquiry->id }}</span></td>
                                    <td><span class="list-enquiry-name">{{ $enquiry->firstname }} {{ $enquiry->lastname }}</span></td>
                                    <td><span class="list-enquiry-pin">{{ $enquiry->pincode }}</span></td>
                                    <td><span class="list-enquiry-class">{{ $enquiry->classtype }}</span></td>
                                    <td><span class="list-enquiry-class">{{ $enquiry->boardname }}</span></td>
                                    <td><span class="list-enquiry-budget">{{ $enquiry->budget }}</span></td>
                                    <td><span class="list-enquiry-availability">{{ $enquiry->day_availability }}</span></td>
                                    <td><span class="list-enquiry-availability">{{ $enquiry->created_on }}</span></td>
                                    <td>
                                        <a href="{{ route('enquiry.show', $enquiry->id) }}" title="View" class="d-inline-block"><i class="fa fa-eye"></i></a>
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
<script src="{{ asset('js/scripts/enquiry_script.js')}}"></script>
@endpush