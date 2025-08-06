 <!--== BODY CONTNAINER ==-->
 <div class="container-fluid sb2">
        <div class="row">
            <div class="sb2-1">
                <!--== USER INFO ==-->
                <div class="sb2-12">
                    <ul>
                        <li><img src="{{ asset('images/placeholder.jpg') }}" alt="">
                        </li>
                        <li>
                            <h5>Super Admin </h5>
                        </li>
                        <li></li>
                    </ul>
                </div>
                <!--== LEFT MENU ==-->
                <div class="sb2-13">
                    <ul class="collapsible" data-collapsible="accordion">
                        <li><a href="/dashboard"><i class="fa fa-bar-chart" aria-hidden="true"></i> Dashboard</a></li>
                        <li><a href="/list-enquiry"><i class="fa fa-question-circle" aria-hidden="true"></i> Enquiry</a></li>
                        <li><a href="/list-teacher"><i class="fa fa-user" aria-hidden="true"></i>Teacher Management</a></li>
                        <li><a href="/list-student"><i class="fa fa-users" aria-hidden="true"></i>Student Management</a></li>
                        <li>
                            <a href="javascript:void(0)" class="collapsible-header">
                                <i class="fa fa-book" aria-hidden="true"></i>Master Data Management
                            </a>
                            <div class="collapsible-body left-sub-menu">
                                <ul>
                                    <li><a href="/list-board">Board</a></li>
                                    <li><a href="/list-category">Category</a></li>
                                    <li><a href="/list-classtype">ClassTypes</a></li>
                                    <li><a href="/list-grade">Grades</a></li>
                                    <li><a href="/list-qualification">Qualification</a></li>
                                    <li><a href="/list-slot">Slots</a></li>
                                    <li><a href="/list-subject">Subjects</a></li>
                                </ul>
                            </div>
                        </li>
                        <li>
                            <a href="javascript:void(0)" class="collapsible-header">
                                <i class="fa fa-desktop" aria-hidden="true"></i>Content Management
                            </a>
                            <div class="collapsible-body left-sub-menu">
                                <ul>
                                    <li><a href="/list-slider">Slider</a></li>
                                    <li><a href="/list-slider-quick-link">Slider quick link</a></li>
                                    <li><a href="/list-events">Events</a></li>
                                    <li><a href="/list-exams">Exams</a></li>
                                    <li><a href="/list-career">Career</a></li>
                                </ul>
                            </div>
                        </li>
                        <li><a href="/site-setting"><i class="fa fa-cogs" aria-hidden="true"></i> Site Setting</a></li>
                        <li><a href="/logout"><i class="fa fa-sign-in" aria-hidden="true"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
            <div class="sb2-2">

