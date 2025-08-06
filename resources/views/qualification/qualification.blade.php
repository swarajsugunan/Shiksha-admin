@extends('layouts.main')

@section('title', 
    $mode == 'edit' ? 'Edit Board' : 'Add Board')

@section('content')
<div class="d-flex align-items-center justify-content-between w-100 row">
    <div class="col-md-6">    
        <h1 class="mb-0 mr-3">
            @if ($mode == 'edit')
                Edit Qualification
            @else
                Add Qualification
            @endif
        </h1>
    </div>
</div>

<div class="sb2-2-2">
    <ul>
        <li><a href="/dashboard"><i class="fa fa-home" aria-hidden="true"></i> Home</a></li>
        <li class="active-bre"><a href="/list-qualification"> Qualifications</a></li>
        <li class="active-bre">
            <a href="#">
                @if ($mode == 'edit')
                    Edit Qualification
                @else
                    Add Qualification
                @endif
            </a>
        </li>
        <li class="page-back"><a href="/list-qualification"><i class="fa fa-backward" aria-hidden="true"></i> Back</a></li>
    </ul>
</div>

<div class="sb2-2-3">
    <div class="row">
        <div class="col-md-12">
            <div class="box-inn-sp">

            <form action="{{ $mode == 'edit' ? route('qualification.update', $qualification->id) : route('qualification.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if($mode == 'edit')
                    @method('PUT') <!-- For editing -->
                @endif

                <div class="row inn-title d-flex justify-content-between align-items-center">
                    <div class="col-md-6 d-flex align-items-center">
                        <h4 class="mb-0">
                            @if ($mode == 'edit')
                                Edit Qualification Details
                            @else
                                New Qualification Details
                            @endif
                        </h4>
                    </div>
                    <div class="col-md-6 text-md-end text-start mt-md-0 mt-2">
                        <button type="submit" class="btn btn-success btn-sm" style="float:right;">{{ $mode == 'edit' ? 'Update Qualification' : 'Save Qualification' }}</button>
                    </div>
                </div>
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
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="qualification">Qualification Name</label>
                                <input type="text" name="qualification" id="qualification" class="form-control" value="{{ old('qualification', $qualification->qualification ?? '') }}" required>
                            </div>
                        </div>
                        @if ($mode != 'add')
                        <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control" required>
                                        @foreach($status as $stat)
                                            <option value="{{$stat->id}}" 
                                                {{ old('status', $qualification->status ?? '') == $stat->id ? 'selected' : '' }}>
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

@endsection
@push('scripts')
<script src="{{ asset('js/scripts/qualification_script.js')}}"></script>
@endpush