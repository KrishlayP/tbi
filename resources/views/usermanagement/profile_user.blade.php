@extends('layouts.master')
@section('content')

<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <button onclick="window.print()">Print Entire Page</button>

            <div class="row">
                <div class="col-sm-12">
                    <h3 class="page-title">Profile</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Profile</li>
                    </ul>

                </div>
            </div>
        </div>
        {{-- message --}}
        {!! Toastr::message() !!}
        <link rel="stylesheet" href="{{ URL::to('assets/css/toastr.min.css') }}">
        <script src="{{ URL::to('assets/js/toastr_jquery.min.js') }}"></script>
        <script src="{{ URL::to('assets/js/toastr.min.js') }}"></script>
        <script>
    // To set default avatar on error (if not able to load the required image)
    function setDefaultAvatar() {
        var img = document.getElementById('userAvatar');
        var img2 = document.getElementById('userAvatar2');

        img.onerror = null; // Prevent infinite loop if the default image also fails to load
        img2.onerror = null;

        img.src = "{{ asset('assets/images/default-entity.png') }}";
        img2.src = "{{ asset('assets/images/default-entity.png') }}";
    }
</script>
        <!-- /Page Header -->
        <div class="card mb-0">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="profile-view">
                            <div class="profile-img-wrap">
                                <div class="profile-img">
                                    <a href="#">
                                    <img id="userAvatar" width="58" height="58" onerror="setDefaultAvatar()" src="{{ URL::to('/assets/images/'.Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}">
                                    </a>
                                </div>
                            </div>
                            <div class="profile-basic">
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="profile-info-left">
                                            <h3 class="user-name m-t-0 mb-0">
                                                {{ $login_user->name }}

                                            </h3>
                                            @if(!empty($emp->department))
                                            <div class="staff-id">User ID :{{ $emp->employee_id }}</div>
                                            <h6 class="text-muted">{{ $emp->department }}</h6>
                                            <small class="text-muted">{{ $emp->position }}</small>
                                            <div class="small doj text-muted">Date of Join : {{ Session::get('join_date') }}</div>
                                            <!-- <div class="staff-msg"><a class="btn btn-custom" href="chat.html">Send Message</a></div> -->
                                            @else
                                            <h6 class="text-muted">User ID :{{ $login_user->user_id }}</h6>
                                            <h6 class="text-muted">Department :N/A</h6>
                                            <small class="text-muted">Position :N/A</small>

                                            <div class="small doj text-muted">Account Created on : {{ Session::get('join_date') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <ul class="personal-info">
                                            <li>
                                                <div class="title">Phone:</div>
                                                <div class="text"><a href="">{{ $login_user->phone_number }}</a></div>
                                            </li>
                                            <li>
                                                <div class="title">Email:</div>
                                                <div class="text">
                                                    @if(!empty($login_user->email))
                                                    <a href="">{{ $login_user->email }}</a>
                                                    @else
                                                    <a href="">N/A</a>

                                                    @endif
                                                </div>
                                            </li>

                                            <li>
                                                <div class="title">Birthday:</div>
                                                @if (!empty($emp))
                                                <a href="#">
                                                    {{ $emp->birth_date }}
                                                </a>
                                                @else
                                                <!-- Display a message or handle the case when reporting manager not found -->
                                                N/A
                                                @endif
                                            </li>
                                            <li>
                                                <div class="title">Address:</div>
                                                @if (!empty($information))
                                                <a href="#">
                                                    {{ $information->address }}
                                                </a>
                                                @else
                                                <!-- Display a message or handle the case when reporting manager not found -->
                                                N/A
                                                @endif
                                            </li>

                                            <li>
                                                <div class="title">Gender:</div>
                                                @if (!empty($emp))
                                                <a href="#">
                                                    {{ $emp->gender }}
                                                </a>
                                                @else
                                                <!-- Display a message or handle the case when reporting manager not found -->
                                                N/A
                                                @endif
                                            </li>
                                            <li>
                                                <div class="title">Reports to:</div>
                                                <div class="text">
                                                    <div class="avatar-box">
                                                    </div>
                                                    @if (!empty($reportingManager))
                                                    <a href="#">
                                                        {{ $reportingManager->name }}
                                                    </a>
                                                    @else
                                                    <!-- Display a message or handle the case when reporting manager not found -->
                                                    Reporting Manager Not Found
                                                    @endif
                                                </div>

                                            </li>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                            @can('admin-access')
                            <div class="pro-edit"><a data-target="#profile_info" data-toggle="modal" class="edit-icon" href="#"><i class="fa fa-pencil"></i></a></div>
                            @endcan

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card tab-box">
            <div class="row user-tabs">
                <div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
                    <ul class="nav nav-tabs nav-tabs-bottom">
                        <li class="nav-item"><a href="#emp_profile" data-toggle="tab" class="nav-link active">Profile</a></li>
                        @can('admin-access')
                        <li class="nav-item"><a href="#emp_projects" data-toggle="tab" class="nav-link">Projects</a></li>
                        <li class="nav-item"><a href="#bank_statutory" data-toggle="tab" class="nav-link">Bank & Statutory <small class="text-danger">(Admin Only)</small></a></li>
                        @endcan
                    </ul>
                </div>
            </div>
        </div>

        <div class="tab-content">
            <!-- Profile Info Tab -->
            <div id="emp_profile" class="pro-overview tab-pane fade show active">
                <div class="row">
                    <div class="col-md-6 d-flex">
                        <div class="card profile-box flex-fill">
                            <div class="card-body">
                                <!-- Personal Informations -->
                                @can('admin-access')
                                <div class="pro-edit"><a data-target="#personal_info" data-toggle="modal" class="edit-icon" href="#"><i class="fa fa-pencil"></i></a></div>
                                @endcan

                                <h3 class="card-title">Personal Informations </h3>
                                <ul class="personal-info">
                                    <li>
                                        <div class="title">Passport No.</div>
                                        @if (!empty($userInformation->passport_no))
                                        <div class="text">{{ $userInformation->passport_no }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">Passport Exp Date.</div>
                                        @if (!empty($userInformation->passport_expiry_date))
                                        <div class="text">{{ $userInformation->passport_expiry_date }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">Tel</div>
                                        @if (!empty($userInformation->tel))
                                        <div class="text">{{ $userInformation->tel }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">Nationality</div>
                                        @if (!empty($userInformation->nationality))
                                        <div class="text">{{ $userInformation->nationality }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">Religion</div>
                                        @if (!empty($userInformation->religion))
                                        <div class="text">{{ $userInformation->religion }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">Marital status</div>
                                        @if (!empty($userInformation->marital_status))
                                        <div class="text">{{ $userInformation->marital_status }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">Employment of spouse</div>
                                        @if (!empty($userInformation->employment_of_spouse))
                                        <div class="text">{{ $userInformation->employment_of_spouse }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">No. of children</div>
                                        @if (!empty($userInformation->children))
                                        <div class="text">{{ $userInformation->children }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                </ul>
                                <!-- End Personal Informations -->
                            </div>
                        </div>
                    </div>
                    <!-- Emergency Contact -->
                    <div class="col-md-6 d-flex">
                        <div class="card profile-box flex-fill">
                            <div class="card-body">
                                @can('admin-access')
                                <div class="pro-edit"><a data-target="#emergency_contact" data-toggle="modal" class="edit-icon" href="#"><i class="fa fa-pencil"></i></a></div>

                                @endcan


                                <h3 class="card-title">Emergency Contact</h3>

                                <h5 class="section-title">Primary</h5>
                                <ul class="personal-info">
                                    <li>
                                        <div class="title">Name</div>
                                        @if (!empty($emergencyContact->name_primary))
                                        <div class="text">{{ $emergencyContact->name_primary }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">Relationship</div>
                                        @if (!empty($emergencyContact->relationship_primary))
                                        <div class="text">{{ $emergencyContact->relationship_primary }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">Phone </div>
                                        @if (!empty($emergencyContact->phone_primary) && !empty($emergencyContact->phone_2_primary))
                                        <div class="text">{{ $emergencyContact->phone_primary }},{{ $emergencyContact->phone_2_primary }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                </ul>
                                <hr>
                                <h5 class="section-title">Secondary</h5>
                                <ul class="personal-info">
                                    <li>
                                        <div class="title">Name</div>
                                        @if (!empty($emergencyContact->name_secondary))
                                        <div class="text">{{ $emergencyContact->name_secondary }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">Relationship</div>
                                        @if (!empty($emergencyContact->relationship_secondary))
                                        <div class="text">{{ $emergencyContact->relationship_secondary }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">Phone </div>
                                        @if (!empty($emergencyContact->phone_secondary) && !empty($emergencyContact->phone_2_secondary))
                                        <div class="text">{{ $emergencyContact->phone_secondary }},{{ $emergencyContact->phone_2_secondary }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- End Emergency Contact -->
                </div>

                <div class="row">
                    <div class="col-md-6 d-flex">
                        <div class="card profile-box flex-fill">
                            <div class="card-body">
                                <h3 class="card-title">Bank information</h3>
                                <ul class="personal-info">
                                    <li>
                                        <div class="title">Bank name</div>

                                        @if (!empty($userInformation->bank_name))
                                        <div class="text">{{ $userInformation->bank_name }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">Bank account No.</div>
                                        @if (!empty($userInformation->bank_account_no))
                                        <div class="text">{{ $userInformation->bank_account_no }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif
                                    </li>
                                    <li>
                                        <div class="title">IFSC Code</div>
                                        @if (!empty($userInformation->ifsc_code))
                                        <div class="text">{{ $userInformation->ifsc_code }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif

                                    </li>
                                    <li>
                                        <div class="title">PAN No</div>
                                        @if (!empty($userInformation->pan_no))
                                        <div class="text">{{ $userInformation->pan_no }}</div>
                                        @else
                                        <div class="text">N/A</div>
                                        @endif

                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex">
                        <div class="card profile-box flex-fill">
                            <div class="card-body">
                                @can('admin-access')

                                <h3 class="card-title">Education Informations <a href="#" class="edit-icon" data-toggle="modal" data-target="#education_info"><i class="fa fa-pencil"></i></a></h3>
                                @endcan
                                <div class="experience-box">
                                    <ul class="experience-list">
                                        <li>
                                            <div class="experience-user">
                                                <div class="before-circle"></div>
                                            </div>
                                            <div class="experience-content">
                                                <div class="timeline-content">
                                                    <a href="#/" class="name">HighSchool</a>
                                                    @if (!empty($userqualification->highschool_passout))
                                                    <div>{{$userqualification->highschool_passout}}</div>
                                                    @else
                                                    <div>N/A</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="experience-user">
                                                <div class="before-circle"></div>
                                            </div>
                                            <div class="experience-content">
                                                <div class="timeline-content">
                                                    <a href="#/" class="name">Intermediate</a>
                                                    @if (!empty($userqualification->intermediate_passout))
                                                    <div>{{$userqualification->intermediate_passout}}</div>
                                                    @else
                                                    <div>N/A</div>
                                                    @endif
                                                </div>
                                        </li>
                                        <li>
                                            <div class="experience-user">
                                                <div class="before-circle"></div>
                                            </div>
                                            <div class="experience-content">
                                                <div class="timeline-content">
                                                    <a href="#/" class="name">Graduation</a>
                                                    @if (!empty($userqualification->graduation_year))
                                                    <div>{{$userqualification->graduation_year}}</div>
                                                    @else
                                                    <div>N/A</div>
                                                    @endif
                                                </div>
                                        </li>
                                        <li>
                                            <div class="experience-user">
                                                <div class="before-circle"></div>
                                            </div>
                                            <div class="experience-content">
                                                <div class="timeline-content">
                                                    <a href="#/" class="name">Post Graduation</a>
                                                    @if (!empty($userqualification->post_graduation_year))
                                                    <div>{{$userqualification->post_graduation_year}}</div>
                                                    @else
                                                    <div>N/A</div>
                                                    @endif
                                                </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">

                    <div class="col-md-6 d-flex">
                        <div class="card profile-box flex-fill">
                            <div class="card-body">
                                @can('admin-access')
                                <h3 class="card-title">Experience <a href="#" class="edit-icon" data-toggle="modal" data-target="#experience_info"><i class="fa fa-pencil"></i></a></h3>
                                @endcan

                                <div class="experience-box">
                                    <ul class="experience-list">
                                        <li>
                                            <div class="experience-user">
                                                <div class="before-circle"></div>
                                            </div>
                                            <div class="experience-content">
                                                <div class="timeline-content">
                                                    @if (!empty($userqualification->expertise1))
                                                    <a href="#/" class="name">{{$userqualification->expertise1}}</a>
                                                    <div>{{$userqualification->short_note_expertise_1}}</div>
                                                    @else
                                                    <a href="#/" class="name">Expertise</a>

                                                    <div>N/A</div>
                                                    @endif
                                                </div>
                                        </li>
                                        <li>
                                            <div class="experience-user">
                                                <div class="before-circle"></div>
                                            </div>
                                            <div class="experience-content">
                                                <div class="timeline-content">
                                                    @if (!empty($userqualification->expertise2))
                                                    <a href="#/" class="name">{{$userqualification->expertise2}}</a>
                                                    <div>{{$userqualification->short_note_expertise_2}}</div>
                                                    @else
                                                    <a href="#/" class="name">Expertise</a>

                                                    <div>N/A</div>
                                                    @endif
                                                </div>
                                        </li>
                                        <li>
                                            <div class="experience-user">
                                                <div class="before-circle"></div>
                                            </div>
                                            <div class="experience-content">
                                                <div class="timeline-content">
                                                    @if (!empty($userqualification->expertise3))
                                                    <a href="#/" class="name">{{$userqualification->expertise3}}</a>
                                                    <div>{{$userqualification->short_note_expertise_3}}</div>
                                                    @else
                                                    <a href="#/" class="name">Expertise</a>

                                                    <div>N/A</div>
                                                    @endif
                                                </div>
                                        </li>


                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Profile Info Tab -->

            <!-- Projects Tab -->
            <div class="tab-pane fade" id="emp_projects">
                <div class="row">
                    <div class="col-lg-4 col-sm-6 col-md-4 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="dropdown profile-action">
                                    <a aria-expanded="false" data-toggle="dropdown" class="action-icon dropdown-toggle" href="#"><i class="material-icons">more_vert</i></a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a data-target="#edit_project" data-toggle="modal" href="#" class="dropdown-item"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                        <a data-target="#delete_project" data-toggle="modal" href="#" class="dropdown-item"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                    </div>
                                </div>
                                <h4 class="project-title"><a href="project-view.html">Office Management</a></h4>
                                <small class="block text-ellipsis m-b-15">
                                    <span class="text-xs">1</span> <span class="text-muted">open tasks, </span>
                                    <span class="text-xs">9</span> <span class="text-muted">tasks completed</span>
                                </small>
                                <p class="text-muted">dummy text of the printing and
                                    typesetting industry. When an unknown printer took a galley of type and
                                    scrambled it...
                                </p>
                                <div class="pro-deadline m-b-15">
                                    <div class="sub-title">
                                        Deadline:
                                    </div>
                                    <div class="text-muted">
                                        17 Apr 2019
                                    </div>
                                </div>
                                <div class="project-members m-b-15">
                                    <div>Project Leader :</div>
                                    <ul class="team-members">
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Jeffery Lalor"><img alt="" src="assets/img/profiles/avatar-16.jpg"></a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="project-members m-b-15">
                                    <div>Team :</div>
                                    <ul class="team-members">
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="John Doe"><img alt="" src="assets/img/profiles/avatar-02.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Richard Miles"><img alt="" src="assets/img/profiles/avatar-09.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="John Smith"><img alt="" src="assets/img/profiles/avatar-10.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Mike Litorus"><img alt="" src="assets/img/profiles/avatar-05.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" class="all-users">+15</a>
                                        </li>
                                    </ul>
                                </div>
                                <p class="m-b-5">Progress <span class="text-success float-right">40%</span></p>
                                <div class="progress progress-xs mb-0">
                                    <div style="width: 40%" title="" data-toggle="tooltip" role="progressbar" class="progress-bar bg-success" data-original-title="40%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-md-4 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="dropdown profile-action">
                                    <a aria-expanded="false" data-toggle="dropdown" class="action-icon dropdown-toggle" href="#"><i class="material-icons">more_vert</i></a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a data-target="#edit_project" data-toggle="modal" href="#" class="dropdown-item"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                        <a data-target="#delete_project" data-toggle="modal" href="#" class="dropdown-item"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                    </div>
                                </div>
                                <h4 class="project-title"><a href="project-view.html">Project Management</a></h4>
                                <small class="block text-ellipsis m-b-15">
                                    <span class="text-xs">2</span> <span class="text-muted">open tasks, </span>
                                    <span class="text-xs">5</span> <span class="text-muted">tasks completed</span>
                                </small>
                                <p class="text-muted">dummy text of the printing and
                                    typesetting industry. When an unknown printer took a galley of type and
                                    scrambled it...
                                </p>
                                <div class="pro-deadline m-b-15">
                                    <div class="sub-title">
                                        Deadline:
                                    </div>
                                    <div class="text-muted">
                                        17 Apr 2019
                                    </div>
                                </div>
                                <div class="project-members m-b-15">
                                    <div>Project Leader :</div>
                                    <ul class="team-members">
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Jeffery Lalor"><img alt="" src="assets/img/profiles/avatar-16.jpg"></a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="project-members m-b-15">
                                    <div>Team :</div>
                                    <ul class="team-members">
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="John Doe"><img alt="" src="assets/img/profiles/avatar-02.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Richard Miles"><img alt="" src="assets/img/profiles/avatar-09.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="John Smith"><img alt="" src="assets/img/profiles/avatar-10.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Mike Litorus"><img alt="" src="assets/img/profiles/avatar-05.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" class="all-users">+15</a>
                                        </li>
                                    </ul>
                                </div>
                                <p class="m-b-5">Progress <span class="text-success float-right">40%</span></p>
                                <div class="progress progress-xs mb-0">
                                    <div style="width: 40%" title="" data-toggle="tooltip" role="progressbar" class="progress-bar bg-success" data-original-title="40%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-md-4 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="dropdown profile-action">
                                    <a aria-expanded="false" data-toggle="dropdown" class="action-icon dropdown-toggle" href="#"><i class="material-icons">more_vert</i></a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a data-target="#edit_project" data-toggle="modal" href="#" class="dropdown-item"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                        <a data-target="#delete_project" data-toggle="modal" href="#" class="dropdown-item"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                    </div>
                                </div>
                                <h4 class="project-title"><a href="project-view.html">Video Calling App</a></h4>
                                <small class="block text-ellipsis m-b-15">
                                    <span class="text-xs">3</span> <span class="text-muted">open tasks, </span>
                                    <span class="text-xs">3</span> <span class="text-muted">tasks completed</span>
                                </small>
                                <p class="text-muted">dummy text of the printing and
                                    typesetting industry. When an unknown printer took a galley of type and
                                    scrambled it...
                                </p>
                                <div class="pro-deadline m-b-15">
                                    <div class="sub-title">
                                        Deadline:
                                    </div>
                                    <div class="text-muted">
                                        17 Apr 2019
                                    </div>
                                </div>
                                <div class="project-members m-b-15">
                                    <div>Project Leader :</div>
                                    <ul class="team-members">
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Jeffery Lalor"><img alt="" src="assets/img/profiles/avatar-16.jpg"></a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="project-members m-b-15">
                                    <div>Team :</div>
                                    <ul class="team-members">
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="John Doe"><img alt="" src="assets/img/profiles/avatar-02.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Richard Miles"><img alt="" src="assets/img/profiles/avatar-09.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="John Smith"><img alt="" src="assets/img/profiles/avatar-10.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Mike Litorus"><img alt="" src="assets/img/profiles/avatar-05.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" class="all-users">+15</a>
                                        </li>
                                    </ul>
                                </div>
                                <p class="m-b-5">Progress <span class="text-success float-right">40%</span></p>
                                <div class="progress progress-xs mb-0">
                                    <div style="width: 40%" title="" data-toggle="tooltip" role="progressbar" class="progress-bar bg-success" data-original-title="40%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-sm-6 col-md-4 col-xl-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="dropdown profile-action">
                                    <a aria-expanded="false" data-toggle="dropdown" class="action-icon dropdown-toggle" href="#"><i class="material-icons">more_vert</i></a>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a data-target="#edit_project" data-toggle="modal" href="#" class="dropdown-item"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                        <a data-target="#delete_project" data-toggle="modal" href="#" class="dropdown-item"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                    </div>
                                </div>
                                <h4 class="project-title"><a href="project-view.html">Hospital Administration</a></h4>
                                <small class="block text-ellipsis m-b-15">
                                    <span class="text-xs">12</span> <span class="text-muted">open tasks, </span>
                                    <span class="text-xs">4</span> <span class="text-muted">tasks completed</span>
                                </small>
                                <p class="text-muted">dummy text of the printing and
                                    typesetting industry. When an unknown printer took a galley of type and
                                    scrambled it...
                                </p>
                                <div class="pro-deadline m-b-15">
                                    <div class="sub-title">
                                        Deadline:
                                    </div>
                                    <div class="text-muted">
                                        17 Apr 2019
                                    </div>
                                </div>
                                <div class="project-members m-b-15">
                                    <div>Project Leader :</div>
                                    <ul class="team-members">
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Jeffery Lalor"><img alt="" src="assets/img/profiles/avatar-16.jpg"></a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="project-members m-b-15">
                                    <div>Team :</div>
                                    <ul class="team-members">
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="John Doe"><img alt="" src="assets/img/profiles/avatar-02.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Richard Miles"><img alt="" src="assets/img/profiles/avatar-09.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="John Smith"><img alt="" src="assets/img/profiles/avatar-10.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" data-toggle="tooltip" title="Mike Litorus"><img alt="" src="assets/img/profiles/avatar-05.jpg"></a>
                                        </li>
                                        <li>
                                            <a href="#" class="all-users">+15</a>
                                        </li>
                                    </ul>
                                </div>
                                <p class="m-b-5">Progress <span class="text-success float-right">40%</span></p>
                                <div class="progress progress-xs mb-0">
                                    <div style="width: 40%" title="" data-toggle="tooltip" role="progressbar" class="progress-bar bg-success" data-original-title="40%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Projects Tab -->

            <!-- Bank Statutory Tab -->
            <div class="tab-pane fade" id="bank_statutory">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title"> Basic Salary Information</h3>
                        <form>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Salary basis <span class="text-danger">*</span></label>
                                        <select class="select">
                                            <option>Select salary basis type</option>
                                            <option>Hourly</option>
                                            <option>Daily</option>
                                            <option>Weekly</option>
                                            <option>Monthly</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Salary amount <small class="text-muted">per month</small></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">$</span>
                                            </div>
                                            <input type="text" class="form-control" placeholder="Type your salary amount" value="0.00">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Payment type</label>
                                        <select class="select">
                                            <option>Select payment type</option>
                                            <option>Bank transfer</option>
                                            <option>Check</option>
                                            <option>Cash</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <h3 class="card-title"> PF Information</h3>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">PF contribution</label>
                                        <select class="select">
                                            <option>Select PF contribution</option>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">PF No. <span class="text-danger">*</span></label>
                                        <select class="select">
                                            <option>Select PF contribution</option>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Employee PF rate</label>
                                        <select class="select">
                                            <option>Select PF contribution</option>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Additional rate <span class="text-danger">*</span></label>
                                        <select class="select">
                                            <option>Select additional rate</option>
                                            <option>0%</option>
                                            <option>1%</option>
                                            <option>2%</option>
                                            <option>3%</option>
                                            <option>4%</option>
                                            <option>5%</option>
                                            <option>6%</option>
                                            <option>7%</option>
                                            <option>8%</option>
                                            <option>9%</option>
                                            <option>10%</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Total rate</label>
                                        <input type="text" class="form-control" placeholder="N/A" value="11%">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Employee PF rate</label>
                                        <select class="select">
                                            <option>Select PF contribution</option>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Additional rate <span class="text-danger">*</span></label>
                                        <select class="select">
                                            <option>Select additional rate</option>
                                            <option>0%</option>
                                            <option>1%</option>
                                            <option>2%</option>
                                            <option>3%</option>
                                            <option>4%</option>
                                            <option>5%</option>
                                            <option>6%</option>
                                            <option>7%</option>
                                            <option>8%</option>
                                            <option>9%</option>
                                            <option>10%</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Total rate</label>
                                        <input type="text" class="form-control" placeholder="N/A" value="11%">
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <h3 class="card-title"> ESI Information</h3>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">ESI contribution</label>
                                        <select class="select">
                                            <option>Select ESI contribution</option>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">ESI No. <span class="text-danger">*</span></label>
                                        <select class="select">
                                            <option>Select ESI contribution</option>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Employee ESI rate</label>
                                        <select class="select">
                                            <option>Select ESI contribution</option>
                                            <option>Yes</option>
                                            <option>No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Additional rate <span class="text-danger">*</span></label>
                                        <select class="select">
                                            <option>Select additional rate</option>
                                            <option>0%</option>
                                            <option>1%</option>
                                            <option>2%</option>
                                            <option>3%</option>
                                            <option>4%</option>
                                            <option>5%</option>
                                            <option>6%</option>
                                            <option>7%</option>
                                            <option>8%</option>
                                            <option>9%</option>
                                            <option>10%</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Total rate</label>
                                        <input type="text" class="form-control" placeholder="N/A" value="11%">
                                    </div>
                                </div>
                            </div>

                            <div class="submit-section">
                                <button class="btn btn-primary submit-btn" type="submit">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- /Bank Statutory Tab -->
        </div>
    </div>
    <!-- /Page Content -->
    <!-- Emergency contact ---start  -->
    <div id="emergency_contact" class="modal custom-modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Emergency Contact Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('profile/emergencycontact/save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $login_user->user_id }}">
                        <!-- Primary Section -->
                        <div class="section">
                            <h6 class="section-title">Primary Contact</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="primary_contact_person" name="name_primary" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Relationship <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="primary_relationship" name="relationship_primary" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control numeric-input" id="primary_contact_number" maxlength="10" pattern="\d*" name="phone_primary" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Alternate Phone Number</label> &nbsp;<span style="color: red ; font-size:80%;">(If any)</span>
                                        <input type="text" class="form-control numeric-input" pattern="\d*" id="primary_alternate_number" pattern="\d*" name="phone_2_primary">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Secondary Section -->
                        <div class="section">
                            <h6 class="section-title">Secondary Contact</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="secondary_contact_person" name="name_secondary" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Relationship <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="secondary_relationship" name="relationship_secondary" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control numeric-input" pattern="\d*" id="secondary_contact_number" name="phone_secondary" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Alternate Phone Number</label> &nbsp;<span style="color: red ; font-size:80%;">(If any)</span>
                                        <input type="text" class="form-control  numeric-input" pattern="\d*" id="secondary_alternate_number" name="phone_2_secondary">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="submit-section">
                            <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Emergency contact ---end  -->
    <!-- family contact ---start -->
    <div id="family_contact" class="modal custom-modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Family Contact Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="contact_person" name="contact_person" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Relationship <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="relationship" name="relationship" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label> Date of Birth <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="contact_number" name="contact_number" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="email" class="form-control" id="email_address" name="email_address">
                                </div>
                            </div>
                        </div>
                        <div class="submit-section">
                            <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- family contact ---End -->
    <!-- Education_info ---start -->
    <div id="education_info" class="modal custom-modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Education Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('user/qualifications/save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $login_user->user_id }}">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>HighSchool Passout <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control datetimepicker" name="highschool_passout" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Intermediate Passout <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control datetimepicker" name="intermediate_passout" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Graduation Passout <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control datetimepicker" name="graduation_year" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>PostGraduation Passout</label>
                                    <input type="text" class="form-control datetimepicker" name="post_graduation_year">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>PhD</label>
                                    <input type="text" class="form-control datetimepicker" name="phd">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="submit-section">
                                    <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Education_info ---End -->
    <!-- Experience_info ---start -->
    <div id="experience_info" class="modal custom-modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Experience Information</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('user/expertise/save') }}" method="POST">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $login_user->user_id }}">

                        <div class="row">
                            @for ($i = 1; $i <= 3; $i++) <div class="col-md-6">
                                <div class="form-group">
                                    <label>Expertise Topic {{ $i }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="expertise{{ $i }}" value="{{ !empty($userqualification->{"expertise{$i}"}) ? $userqualification->{"expertise{$i}"} : '' }}" required>
                                </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Short Note {{ $i }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="short_note_expertise{{ $i }}" value="{{ !empty($userqualification->{"short_note_expertise_{$i}"}) ? $userqualification->{"short_note_expertise_{$i}"} : '' }}" required>
                            </div>
                        </div>
                        @endfor
                </div>


                <div class="submit-section">
                    <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                </div>
                </form>

            </div>
        </div>
    </div>
</div>

<!-- Experience_info ---End -->
<!-- Profile Modal -->
<div id="profile_info" class="modal custom-modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Profile Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('profile/information/save') }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="profile-img-wrap edit-img">
                                <img class="inline-block" src="{{ URL::to('/assets/images/'. Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}">
                                <div class="fileupload btn">
                                    <span class="btn-text">edit</span>
                                    <input class="upload" type="file" id="image" name="images">
                                    <input type="hidden" name="hidden_image" id="e_image" value="{{ $login_user->avatar }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control" id="name" name="name" value="{{ $login_user->name }}">
                                        <input type="hidden" class="form-control" id="user_id" name="user_id" value="{{ $login_user->user_id }}">
                                        <input type="hidden" class="form-control" id="email" name="email" value="{{ $login_user->email }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Birth Date</label>
                                        <div class="cal-icon">
                                            @if(!empty($emp->birth_date))
                                            <input class="form-control datetimepicker" type="text" id="birthDate" name="birthDate" value="{{ date('d-m-Y', strtotime($emp->birth_date)) }}">
                                            @else
                                            <input class="form-control datetimepicker" type="text" id="birthDate" name="birthDate" value="">

                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Gender</label>
                                        <select class="select form-control" id="gender" name="gender">
                                            @if(!empty($emp->gender))
                                            <option value="{{ $emp->gender }}" {{ ($information && $emp->gender == $information->gender) ? 'selected' : '' }}>
                                                {{ $information ? $information->gender : '' }}
                                            </option>
                                            @else
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            @endif

                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Address</label>
                                <input type="text" class="form-control" id="address" name="address" value="{{ $information->address ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Permanent Address</label>
                                <input type="text" class="form-control" id="permanent_address" name="address_permanent" value="{{ $information->address_permanent ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>State</label>
                                <input type="text" class="form-control" id="state" name="state" value="{{ $information->state ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Country</label>
                                <input type="text" class="form-control" id="country" name="country" value="{{ $information->country ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Pin Code</label>
                                <input type="text" class="form-control numeric-input" pattern="\d*" id="pin_code" name="pin_code" value="{{ $information->pin_code ?? '' }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" class="form-control numeric-input" maxlength="10" pattern="\d*" id="phone_number" name="phone_number" value="{{ $information->phone_number ?? '' }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Department <span class="text-danger">*</span></label>

                                @if(!empty($emp))

                                <input type="text" class="form-control" id="department" name="department" value="{{ $emp->department }}" readonly>
                                @else
                                NA
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Designation <span class="text-danger">*</span></label>
                                @if(!empty($emp))

                                <input type="text" class="form-control" id="designation" name="designation" value="{{ $emp->position }}" readonly>
                                @else
                                NA
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Reports To <span class="text-danger">*</span></label>
                                @if(!empty($reportingManager))

                                <input type="text" class="form-control" id="reports_to" name="reports_to" value=" {{ $reportingManager->name }}" readonly>
                                @else
                                <input type="text" class="form-control" id="reports_to" name="reports_to" placeholder="N/A">
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="submit-section">
                        <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- /Profile Modal -->

<!-- Profile Modal -->
<div id="personal_info" class="modal custom-modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Profile Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('profile/personalinformation/save') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="profile-img-wrap edit-img">
                                <img class="inline-block" src="{{ URL::to('/assets/images/'. Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}">
                                <div class="fileupload btn">
                                    <span class="btn-text">edit</span>
                                    <input class="upload" type="file" id="upload" name="upload">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control" id="name" name="name" value="{{ $login_user->name }}" readonly>
                                        <input type="hidden" class="form-control" id="user_id" name="user_id" value="{{ $login_user->user_id }}">
                                        <input type="hidden" class="form-control" id="email" name="email" value="{{ $login_user->email }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Department <span class="text-danger">*</span></label>
                                        @if(!empty($emp->department))
                                        <input type="text" class="form-control" id="department" name="department" value="{{ $emp->department }}" readonly>
                                        @else
                                        N/A
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Designation <span class="text-danger">*</span></label>
                                        @if(!empty($emp->department))
                                        <input type="text" class="form-control" id="designation" name="designation" value="{{ $emp->position }}" readonly>
                                        @else
                                        N/A
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Reports To <span class="text-danger">*</span></label>
                                        @if(!empty($reportingManager))
                                        <input type="text" class="form-control" id="reports_to" name="reports_to" value="{{ $reportingManager->name }}" readonly>
                                        @else
                                        <input type="text" class="form-control" id="reports_to" name="reports_to" value="" placeholder="N/A" readonly>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="text" class="form-control numeric-input" maxlength="10" pattern="\d*" id="phoneNumber" name="phone_number" value="{{ $login_user->phone_number }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Aadhar Number</label>
                                        @if(!empty($userInformation))

                                        <input type="text" class="form-control numeric-input" pattern="\d*" id="adhar_no" name="adhar_no" value="{{ $userInformation->adhar_no }}">
                                        @else
                                        <input type="text" class="form-control numeric-input" pattern="\d*" id="adhar_no" name="adhar_no" value="">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Pan Number</label>
                                        @if(!empty($userInformation))

                                        <input type="text" class="form-control " id="pan_no" name="pan_no" value="{{ $userInformation->pan_no }}">
                                        @else
                                        <input type="text" class="form-control " id="pan_no" name="pan_no" value="">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Bank Name</label>
                                        @if(!empty($userInformation))

                                        <input type="text" class="form-control numeric-input" pattern="\d*" id="bank_name" name="bank_name" value="{{ $userInformation->bank_name }}">
                                        @else
                                        <input type="text" class="form-control numeric-input" pattern="\d*" id="bank_name" name="bank_name" value="">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Account No</label>
                                        @if(!empty($userInformation))

                                        <input type="text" class="form-control numeric-input" pattern="\d*" id="bank_account_no" name="bank_account_no" value="{{ $userInformation->bank_account_no }}" pattern="\d*" oninput="validateBankAccountNo(this)">
                                        @else
                                        <input type="text" class="form-control numeric-input" pattern="\d*" id="bank_account_no" name="bank_account_no" value="" pattern="\d*" oninput="validateBankAccountNo(this)">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>IFSC Code </label>
                                        @if(!empty($userInformation))

                                        <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" value="{{ $userInformation->ifsc_code }}">
                                        @else
                                        <input type="text" class="form-control" id="ifsc_code" name="ifsc_code" value="">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Passport Number</label>
                                        @if(!empty($userInformation))

                                        <input type="text" class="form-control" id="passport_no" name="passport_no" value="{{ $userInformation->passport_no }}">
                                        @else
                                        <input type="text" class="form-control" id="passport_no" name="passport_no" value="">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Passport Expiry Date </label>
                                        @if(!empty($userInformation))
                                        <input class="form-control datetimepicker" type="text" id="passport_expiry_date" name="passport_expiry_date" value="{{ $userInformation->passport_expiry_date }}" readonly>
                                        @else
                                        <input class="form-control datetimepicker" type="text" id="passport_expiry_date" name="passport_expiry_date" value="" readonly>
                                        @endif

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>email_personal <span class="text-danger">*</span></label>
                                        @if(!empty($userInformation))

                                        <input type="text" class="form-control" id="email_personal" name="email_personal" value="{{ $userInformation->email_personal }}">
                                        @else
                                        <input type="text" class="form-control" id="email_personal" name="email_personal" value="">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Nationality <span class="text-danger">*</span></label>
                                        @if(!empty($userInformation))

                                        <input type="text" class="form-control" id="nationality" name="nationality" value="{{ $userInformation->nationality }}">
                                        @else
                                        <input type="text" class="form-control" id="nationality" name="nationality" value="">
                                        @endif

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Religion <span class="text-danger">*</span></label>
                                        @if(!empty($userInformation))

                                        <input type="text" class="form-control" id="religion" name="religion" value="{{ $userInformation->religion }}">
                                        @else
                                        <input type="text" class="form-control" id="religion" name="religion" value="">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Marital Status <span class="text-danger">*</span></label>
                                        @if(!empty($userInformation))

                                        <input type="text" class="form-control" id="marital_status" name="marital_status" value="{{ $userInformation->marital_status }}">
                                        @else
                                        <input type="text" class="form-control" id="marital_status" name="marital_status" value="">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Employment of spouse <span class="text-danger">*</span></label>
                                        @if(!empty($userInformation))
                                        <input type="text" class="form-control" id="employment_of_spouse" name="employment_of_spouse" value="{{ $userInformation->employment_of_spouse }}">
                                        @else
                                        <input type="text" class="form-control" id="employment_of_spouse" name="employment_of_spouse" value="">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Children <span class="text-danger">*</span></label>
                                        @if(!empty($userInformation))

                                        <input type="text" class="form-control numeric-input" pattern="\d*" id="children" name="children" value="{{ $userInformation->children }}">
                                        @else
                                        <input type="text" class="form-control numeric-input" pattern="\d*" id="children" name="children" value="">
                                        @endif

                                    </div>
                                </div>

                            </div>
                            <div class="submit-section">
                                <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                            </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- /Profile Modal -->

<!-- /Profile Modal -->
<div id="personal_info_contact2" class="modal custom-modal " role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Emergency Contact</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('profile/personalinformation/save') }}" method="POST">
                    @csrf

                    <div class="submit-section">
                        <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- /Page Content -->
</div>
@section('script')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
<!-- Include Bootstrap CSS (if not already included) -->

<!-- Include Bootstrap DateTimePicker CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

<!-- Include jQuery (if not already included) -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

<!-- Include Bootstrap JS (if not already included) -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Include Bootstrap DateTimePicker JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<script>
    // Initialize the datetime picker
    $(document).ready(function() {
        $('.datetimepicker').datepicker({
            format: 'dd-mm-yyyy', // Adjust the format as needed
            autoclose: true,
            todayHighlight: true
        });
    });
</script>
<script>
    $('#validation').validate({
        rules: {
            name_primary: 'required',
            relationship_primary: 'required',
            phone_primary: 'required',
            phone_2_primary: 'required',
            name_secondary: 'required',
            relationship_secondary: 'required',
            phone_secondary: 'required',
            phone_2_secondary: 'required',
        },
        messages: {
            name_primary: 'Please input name primary',
            relationship_primary: 'Please input relationship primary',
            phone_primary: 'Please input phone primary',
            phone_2_primary: 'Please input phone 2 primary',
            name_secondary: 'Please input name secondary',
            relationship_secondary: 'Please input relationship secondary',
            phone_secondaryr: 'Please input phone secondary',
            phone_2_secondary: 'Please input phone 2 secondary',
        },
        submitHandler: function(form) {
            form.submit();
        }
    });
</script>
<!-- personal information form validation  -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('adhar_no').addEventListener('input', function() {
            validateAadharNumber('adhar_no');
        });

        document.getElementById('pan_no').addEventListener('input', function() {
            validateAlphanumericInput('pan_no');
        });

        document.getElementById('bank_account_no').addEventListener('input', function() {
            validateBankAccountNo('bank_account_no');
        });

        document.getElementById('ifsc_code').addEventListener('input', function() {
            validateAlphanumericInput('ifsc_code');
        });

        document.getElementById('passport_no').addEventListener('input', function() {
            validatePassportNo('passport_no');
        });

        document.getElementById('passport_expiry_date').addEventListener('input', function() {
            validateFutureDate('passport_expiry_date');
        });

        document.getElementById('email_personal').addEventListener('input', function() {
            validateEmail('email_personal');
        });

        document.getElementById('nationality').addEventListener('input', function() {
            validateCharacterInput('nationality', 50);
        });

        document.getElementById('religion').addEventListener('input', function() {
            validateCharacterInput('religion', 50);
        });

        document.getElementById('marital_status').addEventListener('input', function() {
            // You can add validation logic specific to marital status if needed
        });

        document.getElementById('employment_of_spouse').addEventListener('input', function() {
            // You can add validation logic specific to employment of spouse if needed
        });

        document.getElementById('children').addEventListener('input', function() {
            // You can add validation logic specific to children if needed
        });

        function validateNumericInput(id) {
            var input = document.getElementById(id);
            input.value = input.value.replace(/[^0-9]/g, '');
        }

        function validateAlphanumericInput(id) {
            var input = document.getElementById(id);
            input.value = input.value.replace(/[^a-zA-Z0-9]/g, '');
        }

        function validateAadharNumber(id) {
            var input = document.getElementById(id);
            input.value = input.value.replace(/[^0-9]/g, '');

            if (input.value.length !== 12) {
                // Aadhar number should be exactly 12 digits
                // You can customize the error handling (e.g., show a message to the user)
            }
        }

        function validateEmail(id) {
            var input = document.getElementById(id);
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!emailPattern.test(input.value)) {
                // Invalid email format
                // You can customize the error handling (e.g., show a message to the user)
            }
        }

        function validateCharacterInput(id, maxLength) {
            var input = document.getElementById(id);
            input.value = input.value.replace(/[^a-zA-Z]/g, '');

            if (input.value.length > maxLength) {
                // Limit exceeded, you can customize the error handling
            }
        }

        function validatePassportNo(id) {
            var input = document.getElementById(id);
            var passportPattern = /^[A-Z0-9]+$/;
            if (!passportPattern.test(input.value) || input.value.length !== 9) {
                // Invalid passport number
                // You can customize the error handling (e.g., show a message to the user)
            }
        }

        function validateBankAccountNo(inputElement) {
            // Remove non-digit characters
            var inputValue = inputElement.value.replace(/\D/g, '');

            // Limit the length to 10 characters
            inputValue = inputValue.slice(0, 10);

            // Update the input value
            inputElement.value = inputValue;
        }


        function validateFutureDate(id) {
            var input = document.getElementById(id);
            var currentDate = new Date();
            var selectedDate = new Date(input.value);

            if (selectedDate <= currentDate) {
                // Past dates are not allowed
                // You can customize the error handling (e.g., show a message to the user)
            }
        }
    });
</script>
<script>
    // Attach an event listener to all elements with the "numeric-input" class
    document.querySelectorAll('.numeric-input').forEach(function(inputElement) {
        inputElement.addEventListener('input', function() {
            // Remove non-numeric characters using a regular expression
            inputElement.value = inputElement.value.replace(/\D/g, '');
        });
    });
</script>

@endsection
@endsection
