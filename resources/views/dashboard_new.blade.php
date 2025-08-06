@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
                <!--== breadcrumbs ==-->
                <div class="sb2-2-2">
                    <ul>
                        <li><a href="/dashboard"><i class="fa fa-home" aria-hidden="true"></i> Home</a>
                        </li>
                        <li class="active-bre"><a href="/dashboard"> Dashboard</a>
                        </li>
                        <li class="page-back"><a href="/dashboard"><i class="fa fa-backward" aria-hidden="true"></i> Back</a>
                        </li>
                    </ul>
                </div>
                <!--== DASHBOARD INFO ==-->
                <div class="sb2-2-1">
                    <h2>Admin Dashboard</h2>
                    <div class="db-2">
                        <ul>
                            <li>
                                <div class="dash-book dash-b-1" style="background: url('{{ asset('images/bg/1.jpg') }}') no-repeat center; background-size: cover;">
                                    <h5>Subjects</h5>
                                    <h4>{{ $subjectCount}}</h4>
                                    <a href="/list-subject">View more</a>
                                </div>
                            </li>
                            <li>
                                <div class="dash-book dash-b-2" style="background: url('{{ asset('images/bg/2.jpg') }}') no-repeat center; background-size: cover;">
                                    <h5>Teachers</h5>
                                    <h4>{{ $teacherCount }}</h4>
                                    <a href="/list-teacher">View more</a>
                                </div>
                            </li>
                            <li>
                                <div class="dash-book dash-b-3" style="background: url('{{ asset('images/bg/3.jpg') }}') no-repeat center; background-size: cover;">
                                    <h5>Students</h5>
                                    <h4>{{ $studentCount }}</h4>
                                    <a href="/list-student">View more</a>
                                </div>
                            </li>
                            <li>
                                <div class="dash-book dash-b-4" style="background: url('{{ asset('images/bg/4.jpg') }}') no-repeat center; background-size: cover;">
                                    <h5>Enquiry</h5>
                                    <h4>{{ $enquiryCount }}</h4>
                                    <a href="/list-enquiry">View more</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
				
                <div class="sb2-2-3">
                    <div class="row">

                    </div>
                </div>
@endsection
