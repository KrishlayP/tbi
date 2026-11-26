@extends('layouts.master')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/incubation-workspace.css') }}?v={{ filemtime(public_path('assets/css/incubation-workspace.css')) }}">
@endsection
@section('content')
@include('incubation.modal')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<!--  Right Show Modal For Startup Details -->


{{-- message --}}
{!! Toastr::message() !!}

<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid incubation-workspace">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Incubation
                        <!-- <p>Execution Time: {{ $executionTime }} milliseconds</p> -->
                        <span id="year"></span>
                    </h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Incubation</li>
                    </ul>
                </div>
                <div class="col-auto float-right ml-auto">
                </div>
            </div>
        </div>
        @if(!in_array('Incubatees', $userRoles))
        <section class="incubation-summary" aria-label="Incubation summary">
            <article class="incubation-stat stat-total">
                <span class="stat-icon"><i class="la la-file-text"></i></span>
                <span><small>Total Applications</small><strong>{{ number_format($count) }}</strong></span>
            </article>
            <article class="incubation-stat stat-portfolio">
                <span class="stat-icon"><i class="la la-folder-open"></i></span>
                <span><small>Portfolio Manager</small><strong>{{ number_format(count($pendingPortfolioManager)) }}</strong></span>
            </article>
            <article class="incubation-stat stat-incubation">
                <span class="stat-icon"><i class="la la-rocket"></i></span>
                <span><small>In Incubation</small><strong>{{ number_format(count($approved)) }}</strong></span>
            </article>
            <article class="incubation-stat stat-legal">
                <span class="stat-icon"><i class="la la-users"></i></span>
                <span><small>Under Legal Team</small><strong>{{ number_format(count($pendingLegalTeam)) }}</strong></span>
            </article>
        </section>
        @endif
        @php
        $i = 1;
        $role_name = Auth::user()->role_name;
        //$incubationFormItem = $incubation_details->first();
        @endphp

        <!-- Main Content -->
        <div class="row">
            <div class="col-md-3">
                @if(!in_array('Incubatees', $userRoles))
                <!--  <div class="stats-info">
                    <h6>Total Applications</h6>
                    <h4>{{ $count }}</h4>
                </div> -->
                @endif
                <div class="col-md-9 text-right">
                    <div class="col-md-6 text-md-right">
                        @if($isUser == 1 && $firstItem != null && $firstItem->l3_action == 1 && $firstItem->upload_document_status == 0 && $firstItem->application_status == 1 && $firstItem->document_satisfaction_status == 0)
                        <a id="downloadBtn" href="{{ url('storage/uploads/incubationApplication/AGREEMENT_FORMS.zip') }}" class="btn btn-primary" title="Please Fill and Upload PDF Documents">Download Agreement Forms</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Search input -->
        <div class="inc-search-wrap">
            <label>Search:</label>
            <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search ...">
        </div>

        @if(!in_array('Incubatees', $userRoles))

        <div class="step-container">
            <div id="buttonNewApplication" class="step-link" data-target="new_application">
                <a href="#"><div class="upper-triangle"></div><div class="lower-triangle"></div><div>New Application</div></a>
            </div>
            <div id="buttonPortfolioManager" class="step-link" data-target="portfolio_manager">
                <a href="#portfolio_manager"><div class="upper-triangle"></div><div class="lower-triangle"></div><div>Portfolio Manager</div></a>
            </div>
            <div id="buttonVerticalHead" class="step-link" data-target="vertical_head">
                <a href="#vertical_head"><div class="upper-triangle"></div><div class="lower-triangle"></div><div>Vertical Head</div></a>
            </div>
            <div id="buttonPIC" class="step-link" data-target="pic_table">
                <a href="#pic_table"><div class="upper-triangle"></div><div class="lower-triangle"></div><div>Incubation Manager</div></a>
            </div>
            <div id="buttonMOMUpload1" class="step-link" data-target="mom_upload1">
                <a href="#mom_upload1"><div class="upper-triangle"></div><div class="lower-triangle"></div><div>Legal Team</div></a>
            </div>
            <div id="buttonMOMUpload" class="step-link" data-target="mom_upload">
                <a href="#mom_upload"><div class="upper-triangle"></div><div class="lower-triangle"></div><div>MOM</div></a>
            </div>
            <div id="buttonMOUUpload" class="step-link" data-target="mou_upload">
                <a href="#mou_upload"><div class="upper-triangle"></div><div class="lower-triangle"></div><div>Agreement</div></a>
            </div>
            <div id="buttonFinalApproval" class="step-link" data-target="final_approval">
                <a href="#final_approval"><div class="upper-triangle"></div><div class="lower-triangle"></div><div>Startup Onboarding</div></a>
            </div>
        </div>

        @endif

        <input type="hidden" id="all_departments" value="{{ implode(',', $allDepartments) }}">
        <div class="row">
            <div class="col-md-12">
                <div id="new_application" class="table-container fade-in">
                    <table class="table table-striped custom-table mb-0 inc-wide" id="incubationDatatable1">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th class="text-center">Action</th>
                                <th>Reference #</th>
                                <th>Company/Individual</th>
                                <th>Applied Date</th>
                                <th>Pitch Deck</th>
                                <th>Status</th>
                                <th>Domain</th>
                                <th>Assigned To</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            @foreach ($newApplication as $index => $items)
                            
                            @php $document = $documentsByStartup->get($items->startup_id, collect()); $pitchDeck = $document->first(); @endphp
                            <tr class="table-row" data-index="{{ $index }}">
                                <td>{{ $index + 1 }}</td>
                                @if(in_array('Incubation Manager', $userRoles))
                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                            <i class="fa fa-dot-circle-o text-purple"></i> Actions
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            @if($items->department == '')
                                            <a class="dropdown-item assignVertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#assign_vertical_modal">
                                                <i class="fa fa-toggle-on"></i> Assign Vertical
                                            </a>
                                            <a class="dropdown-item action-button not_applicable" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#not_applicable">
                                                <i class="fa fa-toggle-on"></i> Reject Application
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                @else
                                <td>N/A</td>
                                @endif
                                 @php
                                    $document = $documentsByStartup->get($items->startup_id, collect());
                                    $pitchDeck = $document->first();

                                    // Generate a random key from the pitch deck file name
                                    $key = hash('sha256', basename($pitchDeck->pitch_deck)); // Generates a 64-character hash from the filename
                                    $iv = '1234567890abcdef'; // You can still use a static IV or generate it randomly

                                    // Encrypt the pitch deck file name
                                    $encryptedFileName = customEncrypt(basename($pitchDeck->pitch_deck), $key, $iv);
                                    @endphp
                                <td>
                                    <a href="{{ url('form/incubation/' . $items->startup_id) }}">
                                        {{ $items->incubation_ref_no }}
                                    </a>
                                </td>
                                <td>
                                    <a class="dropdown-item dal startup-name-link"
                                        data-toggle="modal"
                                        data-target="#launch-application-modal"
                                        data-ref-no="{{ $items->incubation_ref_no }}"
                                        data-application-id="{{ $items->startup_id }}"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}">
                                        <i class="fas fa-comment-dots mr-2"></i>
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a>
                                </td>

                                <td>{{ $items->apply_date }}</td>
                                <td>
                                    @if (!empty($pitchDeck->pitch_deck))

                                   
                                    <!-- Blade Button with Encrypted File Name -->
                                    <button type="button" class="btn btn-outline-info view-presentation-file" data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"><i class="la la-file-pdf-o"></i> View </button>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-active">Entered<sup class="badge bg-inverse-danger">new application</sup></span>
                                </td>
                                @if($items->department != '')
                                <td>{{ $items->domain }}</td>
                                <td>Switch domain</td>
                                @else
                                <td>N/A</td>
                                <td>Vertical Assign</td>
                                @endif
                            </tr>
                            <div class="modal fade" id="presentationFilePathModal" tabindex="-1" role="dialog"
                                aria-labelledby="presentationFilePathModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="presentationFilePathModalLabel">PDF Viewer</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <iframe id="pdfViewer" src="" class="pdf-modal-iframe"></iframe>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Pagination Controls -->
                </div>

                <div id="portfolio_manager" class="table-container fade-in">
                    <table class="table table-striped custom-table mb-0 inc-wide" id="portfolioManagerTable">
                        <thead>
                            <tr class="inc-thead-row">
                                <th>#</th>
                                <th class="text-center">Action</th>
                                <th>Reference #</th>
                                <th>Company/Individual</th>
                                <!--                 <th>Applicant Type</th>
 -->
                                <th>Applied Date</th>
                                <th>Pitch Deck</th>
                                <th>Status</th>
                                <th>Domain</th>
                                <th>Assigned For</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody2">
                            @forelse ($pendingPortfolioManager as $items)
                            @php
                            $document = $documentsByStartup->get($items->startup_id, collect());
                            $pitchDeck = $document->first();
                            $assignDepartment = $items->department;
                            if (strpos($assignDepartment, ',') !== false) {
                            $departmentValues = explode(',', $assignDepartment);
                            $lastDepartment = trim(end($departmentValues));
                            } else {
                            $lastDepartment = trim($assignDepartment);
                            }
                            $assignedVertical = $items->vertical_switch_status == '1' ? $lastDepartment : $items->department;
                            @endphp
                              @php
                                    $document = $documentsByStartup->get($items->startup_id, collect());
                                    $pitchDeck = $document->first();

                                    // Generate a random key from the pitch deck file name
                                    $key = hash('sha256', basename($pitchDeck->pitch_deck)); // Generates a 64-character hash from the filename
                                    $iv = '1234567890abcdef'; // You can still use a static IV or generate it randomly

                                    // Encrypt the pitch deck file name
                                    $encryptedFileName = customEncrypt(basename($pitchDeck->pitch_deck), $key, $iv);
                                    @endphp
                            <tr class="table-row">
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                            <i class="fa fa-dot-circle-o text-purple"></i> Actions
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            @include('incubation._move_to_program_action')
                                            @if($department == $assignedVertical )

                                            <a class="dropdown-item action-button rateApplication" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#rateApplication">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Rate Application
                                            </a>
                                            @else

                                            @if(in_array('Incubation Manager', $userRoles))
                                            @if(($assignedVertical == 'PLATFORM-BASED COMPANY' && in_array('Incubation Manager', $userRoles)))
                                                <a class="dropdown-item action-button rateApplication" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#rateApplication">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Rate Application
                                            </a>
                                            @endif
                                            <a class="dropdown-item action-button reject_after_eec" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#reject_after_eec">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Reject Application </a>
                                             <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                                 <i class="fa fa-toggle-on" style="color: black;"></i> Switch Vertical
                                             </a>
                                             @else
                                            <span>N/A</span>
                                            @endif
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="{{ url('form/incubation/' . $items->startup_id) }}">{{ $items->incubation_ref_no }}</a>
                                </td>
                                <td>
                                    <a class="dropdown-item launch-application-modal"
                                        data-toggle="modal"
                                        data-target="#launch-application-modal"
                                        data-ref-no="{{ $items->incubation_ref_no }}"
                                        data-application-id="{{ $items->startup_id }}"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"
                                        style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
                                        <i class="fas fa-comment-dots mr-2" style="color: #0d6efd;"></i>
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a>
                                </td>

                                <td>{{ $items->apply_date }}</td>
                                <td>
                                    <!-- Blade Button with Encrypted File Name -->
                                    <button type="button" class="btn btn-outline-info view-presentation-file" data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"><i class="la la-file-pdf-o"></i> View </button>
                                </td>
                                <td><span style="color: green;">Pending<sup class="badge bg-inverse-danger">Feedback</sup></span></td>
                                <td>{{ $assignedVertical }}</td>
                                <td>Switch Vertical / Rate Application</td>
                            </tr>
                            @empty

                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="assign_vertical_modal" class="modal custom-modal fade" role="dialog">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Assign Vertical</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('form/assignvertical') }}" id="assign_vertical_form" method="POST">
                                    @csrf
                                    <input type="hidden" class="modal_ref_no" name="ref_no">
                                    <input type="hidden" class="application_id" name="application_id">
                                    <input type="hidden" id="modal_all_departments" value="{{ implode(',', $allDepartments) }}">

                                    <!-- Other modal content -->
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label>Select Vertical <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-md-9">
                                            <select class="form-control" id="vertical_name" name="vertical_name" required>
                                                <option value="">--Select Vertical--</option>
                                                <!-- Options will be populated here by JavaScript -->
                                            </select>
                                        </div>
                                    </div>
                                    <div class="submit-section">
                                        <button style="width: 100%;" type="submit" id="assign_vertical_save" class="btn btn-primary">Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    // Ensure the modal is ready
                    $(document).ready(function() {
                        $('#assign_vertical_modal').on('show.bs.modal', function() {
                            // Get the verticals as a comma-separated string from the hidden input
                            var departmentsStr = $('#modal_all_departments').val();

                            // Split into an array and filter out duplicates
                            var uniqueDepartments = Array.from(new Set(departmentsStr.split(',')));

                            // Get the select element
                            var $selectVertical = $('#vertical_name');

                            // Clear existing options except the first one
                            $selectVertical.empty();
                            $selectVertical.append('<option value="">--Select Vertical--</option>');

                            // Populate the select dropdown with unique options
                            uniqueDepartments.forEach(function(department) {
                                if (department.trim()) { // Ignore empty strings
                                    var $option = $('<option></option>').val(department).text(department);
                                    $selectVertical.append($option);
                                }
                            });
                        });
                    });

                    $('#assign_vertical_form').on('submit', function() {
                        $('#assign_vertical_save').attr('disabled', 'true');
                    });
                </script>

                <div id="vertical_head" class="table-container" style="margin-top: 20px;">
                    <table class="table table-striped custom-table mb-0" id="verticalHeadTable" style="width:100%">
                        <thead>
                            <tr style="background-color: #f2f2f2;">
                            <tr>
                                <th>#</th>
                                <th class="text-center">Action</th>
                                <th>Reference #</th>
                                <th>Company/Individual</th>
                                <!--                                 <th>Applicant Type</th>
 -->
                                <th>Applied Date</th>
                                <th>Pitch Deck</th>
                                <th>Status</th>
                                <th>Domain</th>
                                <th>Assigned For</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody3">
                            @foreach ($pendingforfeedbackbyVH as $items)
                            @php
                            $document = $documentsByStartup->get($items->startup_id, collect());
                            $pitchDeck = $document->first();
                            // Extract the last department value once
                            $assignDepartment = $items->department;
                            if (strpos($assignDepartment, ',') !== false) {
                            $departmentValues = explode(',', $assignDepartment);
                            $lastDepartment = trim(end($departmentValues)); // Get the last department value and trim any spaces
                            } else {
                            $lastDepartment = trim($assignDepartment); // No commas, use the department as is and trim any spaces
                            }
                            $document = $documentsByStartup->get($items->startup_id, collect());
                            $pitchDeck = $document->first();
                            // Determine assigned vertical based on the vertical switch status
                            $assignedVertical = $items->vertical_switch_status == '1' ? $lastDepartment : $items->department;
                            @endphp
                            <tr class="table-row">
                                <td>{{ $loop->iteration }}</td>
                                @if(in_array('Vertical Head', $userRoles))
                                <td class="text-right">
                                    @if($department == $assignedVertical || ($assignedVertical == 'PLATFORM-BASED COMPANY' && $department == 'PORTFOLIO COMPLIANCE / GOVT BUSINESS DEVELOPMENT'))
                                    <div class="dropdown dropdown-action">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                            <i class="fa fa-dot-circle-o text-purple"></i> Actions

                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item action-button overridefeedback" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-application-feedback="" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#overridefeedback">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Review Feedback
                                            </a>
                                        </div>
                                    </div>
                                    @else
                                    <span>N/A</span>
                                    @endif
                                </td>
                                @else
                                @if(in_array('Incubation Manager', $userRoles))
                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                            <i class="fa fa-dot-circle-o text-purple"></i>Actions</a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item action-button reject_after_eec" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#reject_after_eec">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Reject Application </a>
                                            <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Switch Vertical
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                @else

                                <td><span>N/A</span></td>
                                @endif
                                @endif
                                <td>
                                    <a href="{{ url('form/incubation/' . $items->startup_id) }}">
                                        {{ $items->incubation_ref_no }}
                                    </a>
                                </td>
                                <td>
                                    <a class="dropdown-item launch-application-modal"
                                        data-toggle="modal"
                                        data-target="#launch-application-modal"
                                        data-ref-no="{{ $items->incubation_ref_no }}"
                                        data-application-id="{{ $items->startup_id }}"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"
                                        style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
                                        <i class="fas fa-comment-dots mr-2" style="color: #0d6efd;"></i>
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a>
                                </td>
                                <td>{{ $items->apply_date  }}</td>
                                <td>

                                    @php
                                    $document = $documentsByStartup->get($items->startup_id, collect());
                                    $pitchDeck = $document->first();

                                    // Generate a random key from the pitch deck file name
                                    $key = hash('sha256', basename($pitchDeck->pitch_deck)); // Generates a 64-character hash from the filename
                                    $iv = '1234567890abcdef'; // You can still use a static IV or generate it randomly

                                    // Encrypt the pitch deck file name
                                    $encryptedFileName = customEncrypt(basename($pitchDeck->pitch_deck), $key, $iv);
                                    @endphp
                                    <!-- Blade Button with Encrypted File Name -->
                                    <button type="button" class="btn btn-outline-info view-presentation-file" data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"><i class="la la-file-pdf-o"></i> View </button>

                                </td>
                                <!--------------------------------------------------------------------------- For Vertical Head -----------------------------------------------------------------------------------       -->
                                <td> <span style="color: green;">Pending<sup class="badge bg-inverse-danger">Review Feedback</sup></span></td>
                                <td>{{ $assignedVertical  }}</td>
                                <td>
                                    Feedback Review
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- override feedback ajx -->
                <!-- Modal -->
                <div id="overridefeedback" class="modal custom-modal fade" role="dialog">
                    <div class="modal-dialog modal-dialog-centered" style="max-width: 40vw;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">
                                    <label style="position:relative; top:5px;">Rate Incubation Application</label>
                                </h5>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <!-- Portfolio Manager Info -->
                                    <div class="alert alert-info mb-3 p-2">
                                        <strong>Previous Ratings by Portfolio Manager:</strong>
                                        <div><strong>Name:</strong> <span id="portfolioManagerName">N/A</span></div>
                                    </div>

                                    <form action="{{ route('form/overridefeedback') }}" id="override_form" method="POST">
                                        @csrf
                                        <input type="hidden" class="modal_ref_no" name="ref_no">
                                        <input type="hidden" class="application_id" name="application_id">

                                        @php
                                        $labels = [
                                        1 => ['Market Demographics', 'Is there market size and demographic analysis?'],
                                        2 => ['Concept Maturity', 'Can the concept be realized into a product?'],
                                        3 => ['Product Maturity', 'Is the product functionally feasible?'],
                                        4 => ['Novelty', 'Is the idea/concept new and unique?'],
                                        5 => ['Competition Validation', 'Is the product’s market competitiveness validated?'],
                                        6 => ['Patent Strategy', 'Is there a strategy to handle patents?'],
                                        7 => ['Competitor Response', 'Is there evaluation of competitors?'],
                                        8 => ['Technology Expertise', 'Is there a capable technical team?'],
                                        9 => ['Profitability', 'Is profitability demonstrated?'],
                                        10 => ['Scalability', 'Are there plans for future growth?'],
                                        ];
                                        @endphp

                                        @foreach ($labels as $index => $label)
                                        <div class="form-group row align-items-center">
                                            <div class="col-sm-8">
                                                <label class="col-form-label">{{ $label[0] }}:<small style="color: red;"> *</small></label>
                                                <br>
                                                <small>{{ $label[1] }}</small>
                                                <div class="text-muted mt-1">
                                                    <strong>Previous Rating:</strong>
                                                    <span id="previous_rating{{ $index }}">N/A</span>
                                                </div>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number" name="rating{{ $index }}" class="form-control" placeholder="Rate out of ten"
                                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                                    oninput="if(this.value > 10) this.value = '10';"
                                                    min="1" max="10" required>
                                            </div>
                                        </div>
                                        @endforeach

                                        <hr>

                                        <div class="form-group row">
                                            <label for="feedback" class="col-sm-4 col-form-label">Feedback:<small style="color: red;"> *</small></label>
                                            <div class="col-sm-8">
                                                <textarea id="feedbackCount" name="feedback" class="form-control" maxlength="200" required></textarea>
                                                <div id="feedbackCharCount">0 / 200 characters</div>
                                            </div>
                                        </div>

                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" data-dismiss="modal">Cancel</button>
                                <input type="submit" class="btn btn-success" id="override_submit" value="Submit">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- JS Script -->
                <script>
                    $(document).ready(function() {
                        const textarea = document.getElementById('feedbackCount');
                        const charCountDisplay = document.getElementById('feedbackCharCount');
                        const maxLength = textarea.getAttribute('maxlength');

                        function updateFCharCount() {
                            const currentLength = textarea.value.length;
                            charCountDisplay.textContent = `${currentLength} / ${maxLength} characters`;
                        }

                        textarea.addEventListener('input', updateFCharCount);
                        updateFCharCount();

                        // Click to open modal and fetch data
                        $('.overridefeedback').on('click', function(e) {
                            e.preventDefault();
                            const applicationId = $(this).data('application-id');
                            const refNo = $(this).data('ref-no');
                            const url = '/override-feedback/' + applicationId;

                            $.ajax({
                                url: url,
                                method: 'GET',
                                success: function(response) {
                                  //  alert('response'+response);
                                    if (response.error) {
                                        alert('Error: ' + response.error);
                                        return;
                                    }

                                    // Fill hidden fields
                                    $('.application_id').val(applicationId);
                                    $('.modal_ref_no').val(refNo);

                                    // Set manager name
                                    $('#portfolioManagerName').text(response.portfolio_manager_name || 'N/A');

                                    // Fill previous values and clear input for override
                                    for (let i = 1; i <= 10; i++) {
                                        $('#previous_rating' + i).text(response['feedback' + i] ?? 'N/A');
                                        $('input[name="rating' + i + '"]').val('');
                                    }

                                    $('textarea[name="feedback"]').val(response.comment || '');

                                    $('#overridefeedback').modal('show');
                                },
                                error: function(xhr, status, error) {
                                    alert('AJAX request error: ' + error);
                                }
                            });
                        });

                        // Prevent double submit
                        $('#override_form').on('submit', function() {
                            $('#override_submit').attr('disabled', true);
                        });
                    });
                </script>


                <div id="pic_table" class="table-container fade-in" style="margin-top: 20px; overflow-x: auto; max-width: 100%;">

                    @if(in_array('Incubation Manager', $userRoles))
                    <div class="iec-bulk-toolbar">
                        <div class="iec-bulk-fields">
                            <label for="bulkIecDate">IEC Date</label>
                            <input type="date" id="bulkIecDate" class="form-control form-control-sm">
                            <button type="button" id="assignIecDateButton" class="btn btn-sm iec-done-button" disabled>Done</button>
                            <span id="iecSelectedCount">0 selected</span>
                        </div>
                        <div id="iecExportButtons" class="iec-export-buttons"></div>
                    </div>
                    @endif

                    <table class="table table-striped custom-table mb-0" id="picTable" style="min-width: 1000px; width: 100%;">

                        <thead>
                            <tr class="inc-thead-row">
                                @if(in_array('Incubation Manager', $userRoles))
                                <th class="text-center iec-check-column"><input type="checkbox" id="selectAllIecApplications" aria-label="Select all visible applications"></th>
                                @else
                                <th>#</th>
                                @endif
                                <th class="text-center">Action</th>
                                <th>Reference #</th>
                                <th>Company/Individual</th>
                                <!--                 <th>Applicant Type</th>
 -->
                                <th>Applied Date</th>
                                <th>IEC Date</th>
                                <th>Pitch Deck</th>
                                <th>Status</th>
                                <th>Domain</th>
                                <th>Assigned For</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody4">
                            @forelse ($pendingPIC as $items)
                            @php
                            $document = $documentsByStartup->get($items->startup_id, collect());
                            $pitchDeck = $document->first();
                            $assignDepartment = $items->department;
                            if (strpos($assignDepartment, ',') !== false) {
                            $departmentValues = explode(',', $assignDepartment);
                            $lastDepartment = trim(end($departmentValues));
                            } else {
                            $lastDepartment = trim($assignDepartment);
                            }
                            $assignedVertical = $items->vertical_switch_status == '1' ? $lastDepartment : $items->department;
                            @endphp
                            <tr class="table-row">
                                @if(in_array('Incubation Manager', $userRoles))
                                <td class="text-center iec-check-column">
                                    <input type="checkbox" class="iec-application-check" value="{{ $items->startup_id }}" aria-label="Select {{ $items->incubation_ref_no }}">
                                </td>
                                @else
                                <td>{{ $loop->iteration }}</td>
                                @endif
                                @if(in_array('Incubation Manager', $userRoles))
                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                            <i class="fa fa-dot-circle-o text-purple"></i> Actions
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <!-- @if($items->feedback_override_status=='1')
                                            <a class="dropdown-item action-button overridefeedback" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-application-feedback="" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#overridefeedback">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Feedback
                                            </a>
                                            @endif -->
                                            @if (in_array($items->equity_revenue_sharing_action, [0, 3]))
                                            <a class="dropdown-item action-button equity_sharing" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#equity_sharing">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Approve Application
                                            </a>
                                            @endif
                                            @if( $items->equity_revenue_sharing_action == '2')
                                            <a class="dropdown-item action-button application_approve" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#application_approve">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Approve Application
                                            </a>
                                            @endif
                                          
                                            <a class="dropdown-item action-button application_reject" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#application_reject">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Application Reject
                                            </a>
                                            @if(in_array('Incubation Manager', $userRoles))
                                            
                                            <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Switch Vertical
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                @else
                                <td><span>N/A</span></td>
                                @endif
                                <td>
                                    <a href="{{ url('form/incubation/' . $items->startup_id) }}">
                                        {{ $items->incubation_ref_no }}
                                    </a>
                                </td>
                                <td>
                                    <a class="dropdown-item launch-application-modal"
                                        data-toggle="modal"
                                        data-target="#launch-application-modal"
                                        data-ref-no="{{ $items->incubation_ref_no }}"
                                        data-application-id="{{ $items->startup_id }}"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"
                                        style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
                                        <i class="fas fa-comment-dots mr-2" style="color: #0d6efd;"></i>
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a>
                                </td>
                                <td>{{ $items->apply_date }}</td>
                                <td class="iec-date-cell" data-application-id="{{ $items->startup_id }}">{{ $items->iec_date ? \Carbon\Carbon::parse($items->iec_date)->format('d M Y') : '—' }}</td>
                                <td>

                                    @php
                                    $document = $documentsByStartup->get($items->startup_id, collect());
                                    $pitchDeck = $document->first();

                                    // Generate a random key from the pitch deck file name
                                    $key = hash('sha256', basename($pitchDeck->pitch_deck)); // Generates a 64-character hash from the filename
                                    $iv = '1234567890abcdef'; // You can still use a static IV or generate it randomly

                                    // Encrypt the pitch deck file name
                                    $encryptedFileName = customEncrypt(basename($pitchDeck->pitch_deck), $key, $iv);
                                    @endphp


                                    <!-- Blade Button with Encrypted File Name -->
                                    <button type="button" class="btn btn-outline-info view-presentation-file" data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"><i class="la la-file-pdf-o"></i> View </button>

                                </td>
                                @if( $items->equity_revenue_sharing_action == '0' )
                                <td> <span style="color: green;">Pending<sup class="badge bg-inverse-danger">Review Application(PIC)</sup></span></td>
                                @elseif( $items->equity_revenue_sharing_action == 1)
                                <td>
                                    <span style="color: green;">Pending<sup class="badge bg-inverse-danger">Equity-Revenue Sharing</sup></span><br>
                                </td>
                                @elseif( $items->equity_revenue_sharing_action == 2 )
                                <td>
                                    <span style="color: green;">Accepted<sup class="badge bg-inverse-danger">Equity-Revenue Sharing by Startup</sup></span><br>
                                </td>
                                @elseif( $items->equity_revenue_sharing_action == 3 )
                                <td>
                                    <span style="color: green;">Rejected<sup class="badge bg-inverse-danger">Equity-Revenue Sharing by Startup</sup></span><br>
                                </td>
                                @endif
                                <td>{{ $assignedVertical }}</td>
                                <td>
                                    @if($items->equity_revenue_sharing_action == 2 || $items->equity_revenue_sharing_action == 3)
                                    Approve/Reject
                                    @else
                                    Feedback Override / Equity sharing
                                    @endif
                                </td>
                            </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 5,6 -->
                <div id="mom_upload1" class="table-container fade-in" style="margin-top: 20px; overflow-x: auto; max-width: 100%;">

                    <table class="table table-striped custom-table mb-0" id="momUploadTable1" style="width: 100%;">

                        <thead>
                            <tr style="background-color: #f2f2f2;">
                            <tr>
                                <th>#</th>
                                <th class="text-center">Action</th>
                                <th>Reference #</th>
                                <th>Company/Individual</th>
                                <th>Applied Date</th>
                                <th>Pitch Deck</th>
                                <th>Status</th>
                                <th>Domain</th>
                                <th>Assigned For</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody5">
                            @forelse($pendingLegalTeam as $items)
                            @php
                            $document = $documentsByStartup->get($items->startup_id, collect());
                            $pitchDeck = $document->first();
                            // Extract the last department value once
                            $assignDepartment = $items->department;
                            if (strpos($assignDepartment, ',') !== false) {
                            $departmentValues = explode(',', $assignDepartment);
                            $lastDepartment = trim(end($departmentValues)); // Get the last department value and trim any spaces
                            } else {
                            $lastDepartment = trim($assignDepartment); // No commas, use the department as is and trim any spaces
                            }

                            // Determine assigned vertical based on the vertical switch status
                            $assignedVertical = $items->vertical_switch_status == '1' ? $lastDepartment : $items->department;
                            @endphp

                            <tr class="table-row">
                                <td>{{ $loop->iteration }}</td>

                                @if(in_array('Legal Team', $userRoles) || in_array('Incubation Manager', $userRoles) || in_array('PIC', $userRoles))

                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                            <i class="fa fa-dot-circle-o text-purple"></i> Actions

                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            @if (in_array('Vertical Head', $userRoles) && in_array('Legal Team', $userRoles) && ($items->eec_status == 0 || $items->eec_status == null) && $items->equity_revenue_sharing_action=='2' && $items->upload_document_status=='1')
                                            <a class="dropdown-item action-button eec" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#eec">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> EEC
                                            </a>
                                            @endif
                                            @if($items->unsatifaction_reason == '' && in_array('Vertical Head', $userRoles) && $items->upload_document_status=='1' && $items->equity_revenue_sharing_action != '1' && $items->upload_document_status=='1')
                                            <a class="dropdown-item action-button satisfied" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#satisfied">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Satisfied
                                            </a>
                                            @endif
                                            @if((in_array('Legal Team', $userRoles) && ($items->equity_revenue_sharing_action=='2' && $items->upload_document_status=='1' && ($items->document_satisfaction_status=='0' || $items->document_satisfaction_status=='2'))) || ( $items->upload_document_status=='0' && $items->incubatee_action == '1' ))

                                            <a class="dropdown-item action-button" href="{{ url('form/incubation_docReview/' . $items->startup_id) }}">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Doc Review
                                            </a>
                                            @endif
                                            @if(in_array('Incubation Manager', $userRoles))
                                            <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Switch Vertical
                                            </a>
                                            @endif
                                            @if(in_array('Incubation Manager', $userRoles))
                                            <a class="dropdown-item action-button reject_after_eec" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#reject_after_eec">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Reject Application
                                            </a>
                                            @endif
                                            <!--     @if(in_array('Vertical Head', $userRoles) && ($items->eec_status != '0' || $items->eec_status != null))
                                                <span>N/A</span>
                                                @endif -->
                                            @if((in_array('Vertical Head', $userRoles) && in_array('Legal Team', $userRoles)) || in_array('Legal Team', $userRoles))
                                            @if(($items->l3_action == '1' && $items->equity_revenue_sharing_action == '0') || ($items->l3_action == '1' && $items->equity_revenue_sharing_action == '1') || ($items->l3_action == '1' && $items->equity_revenue_sharing_action == '2' && $items->upload_document_status=='0') )
                                            <span>N/A</span>
                                            @endif
                                            @endif

                                        </div>
                                    </div>
                                </td>
                                @else
                                <td><span>N/A</span></td>
                                @endif
                                <td>
                                    <a href="{{ url('form/incubation/' . $items->startup_id) }}">
                                        {{ $items->incubation_ref_no }}
                                    </a>
                                </td>
                                <td>
                                    <a class="dropdown-item launch-application-modal"
                                        data-toggle="modal"
                                        data-target="#launch-application-modal"
                                        data-ref-no="{{ $items->incubation_ref_no }}"
                                        data-application-id="{{ $items->startup_id }}"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"
                                        style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
                                        <i class="fas fa-comment-dots mr-2" style="color: #0d6efd;"></i>
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a>
                                </td>
                                <td>{{ $items->apply_date }}</td>
                                <td>
                                    @php
                                    $document = $documentsByStartup->get($items->startup_id, collect());
                                    $pitchDeck = $document->first();

                                    // Generate a random key from the pitch deck file name
                                    $key = hash('sha256', basename($pitchDeck->pitch_deck)); // Generates a 64-character hash from the filename
                                    $iv = '1234567890abcdef'; // You can still use a static IV or generate it randomly

                                    // Encrypt the pitch deck file name
                                    $encryptedFileName = customEncrypt(basename($pitchDeck->pitch_deck), $key, $iv);
                                    @endphp


                                    <!-- Blade Button with Encrypted File Name -->
                                    <button type="button"
                                        class="btn btn-outline-info view-presentation-file"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}">
                                        <i class="la la-file-pdf-o"></i> View
                                    </button>
                                </td>
                                @if($items->upload_document_status=='0' || ($items->l3_action == 1 && $items->equity_revenue_sharing_action == '1'))
                                <td> <span style="color: green;">Pending<sup class="badge bg-inverse-danger">document-Upload by Startup</sup></span></td>

                                @elseif(( $items->eec_status == '0' && $items->mom_upload_status == 0)||( $items->eec_status == null && $items->mom_upload_status == 0))
                                <td> <span style="color: green;">Pending<sup class="badge bg-inverse-danger">EEC</sup></span></td>
                                @elseif( $items->eec_status == 1 && $items->mom_upload_status == 0 && $items->document_satisfaction_status == '0')
                                <td>
                                    <span style="color: green;">Pending<sup class="badge bg-inverse-danger">Doc-Review</sup></span><br>
                                    @if($items->eec_status == 1 && $items->mom_upload_status == 0)
                                    Approved For EEC: Yes<br>
                                    Exec. Minutes Uploaded: No
                                    @else
                                    EEC Done: Yes<br>
                                    Exec. Minutes Uploaded: No<br>
                                    @endif
                                    @if($items->upload_document_status == '1')
                                    <br>Doc Upload by Startup: Yes
                                    @else
                                    Doc Upload by Startup: No

                                    @endif
                                </td>
                                @elseif( $items->eec_status == 1 && $items->mom_upload_status == 1 && $items->document_satisfaction_status == '0')
                                <td>
                                    <span style="color: green;">Pending<sup class="badge bg-inverse-danger">Doc-Review</sup></span><br>
                                    EEC Done: Yes<br>
                                    Exec. Minutes Uploaded: Yes
                                    @if($items->upload_document_status == '1')
                                    Doc Upload by Startup: Yes
                                    @else
                                    Doc Upload by Startup: No

                                    @endif
                                </td>
                                @elseif( $items->upload_document_status == '1' && $items->document_satisfaction_status != '1')
                                <td>
                                    <span style="color: green;">Pending<sup class="badge bg-inverse-danger">Doc-Review</sup></span><br>
                                    Doc Uploaded by Startup: Yes
                                </td>
                                @else
                                <td> <span style="color: green;">Approved<sup class="badge bg-inverse-success">EEC</sup></span></td>
                                @endif

                                <td>{{ $assignedVertical }}</td>

                                @if($items->eec_status == 0)
                                <td>
                                    EEC Meeting
                                </td>
                                @elseif($items->eec_status == 1 && $items->document_satisfaction_status != 1)
                                <td>
                                    Document Review
                                </td>
                                @endif

                            </tr>
                            @empty

                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="mom_upload" class="table-container fade-in" style="margin-top: 20px; overflow-x: auto; max-width: 100%;">

                    <table class="table table-striped custom-table mb-0" id="momUploadTable" style="min-width: 600px; width: 100%;">

                        <thead>
                            <tr style="background-color: #f2f2f2;">
                            <tr>
                                <th>#</th>
                                <th class="text-center">Action</th>
                                <th>Reference #</th>
                                <th>Company/Individual</th>
                                <th>Applied Date</th>
                                <th>Pitch Deck</th>
                                <th>Status</th>
                                <th>Domain</th>
                                <th>Assigned For</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody6">
                            @forelse ($pendingForMOM as $items)
                            @php
                            $document = $documentsByStartup->get($items->startup_id, collect());
                            $pitchDeck = $document->first();
                            // Extract the last department value once
                            $assignDepartment = $items->department;
                            if (strpos($assignDepartment, ',') !== false) {
                            $departmentValues = explode(',', $assignDepartment);
                            $lastDepartment = trim(end($departmentValues)); // Get the last department value and trim any spaces
                            } else {
                            $lastDepartment = trim($assignDepartment); // No commas, use the department as is and trim any spaces
                            }

                            // Determine assigned vertical based on the vertical switch status
                            $assignedVertical = $items->vertical_switch_status == '1' ? $lastDepartment : $items->department;
                            @endphp
                            <tr class="table-row">
                                <td>{{ $loop->iteration }}</td>
                                @if( in_array('Incubation Manager', $userRoles)|| in_array('PIC', $userRoles))

                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                            <i class="fa fa-dot-circle-o text-purple"></i> Actions</a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <!--    @if(in_array('Vertical Head', $userRoles) && $department == $assignedVertical)
                                            <a class="dropdown-item action-button upload_mom" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#upload_mom">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Upload MOM
                                            </a>
                                            @elseif(in_array('Vertical Head', $userRoles))
                                            <span>N/A</span>
                                            @endif -->

                                            @if(in_array('Incubation Manager', $userRoles))
                                            <a class="dropdown-item action-button upload_mom" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#upload_mom">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Upload MOM
                                            </a>
                                            <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Switch Vertical
                                            </a>

                                            <a class="dropdown-item action-button reject_after_eec" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#reject_after_eec">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Reject Application
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                @else
                                <td><span>N/A</span></td>
                                @endif
                                <td>
                                    <a href="{{ url('form/incubation/' . $items->startup_id) }}">
                                        {{ $items->incubation_ref_no }}
                                    </a>
                                </td>
                                <td>
                                    <a class="dropdown-item launch-application-modal"
                                        data-toggle="modal"
                                        data-target="#launch-application-modal"
                                        data-ref-no="{{ $items->incubation_ref_no }}"
                                        data-application-id="{{ $items->startup_id }}"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"
                                        style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
                                        <i class="fas fa-comment-dots mr-2" style="color: #0d6efd;"></i>
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a>
                                </td>

                                <td>{{ $items->apply_date }}</td>
                                <td>
                                    <!--  <a href="#" class="btn btn-outline-info view-file" 
                                    data-toggle="modal" 
                                    data-target="#uniqueFileModal" 
                                    data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                                    <i class="la la-file-pdf-o"></i> View
                                </a> -->
                                    @php
                                    $document = $documentsByStartup->get($items->startup_id, collect());
                                    $pitchDeck = $document->first();

                                    // Generate a random key from the pitch deck file name
                                    $key = hash('sha256', basename($pitchDeck->pitch_deck)); // Generates a 64-character hash from the filename
                                    $iv = '1234567890abcdef'; // You can still use a static IV or generate it randomly

                                    // Encrypt the pitch deck file name
                                    $encryptedFileName = customEncrypt(basename($pitchDeck->pitch_deck), $key, $iv);
                                    @endphp


                                    <!-- Blade Button with Encrypted File Name -->
                                    <button type="button"
                                        class="btn btn-outline-info view-presentation-file"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}">
                                        <i class="la la-file-pdf-o"></i> View
                                    </button>
                                </td>
                                <!--------------------------------------------------------------------------- For Vertical Head ----------------------------------------------------------------------------------->
                                @if($items->eec_status!='' && $items->mom_upload_status=='0')
                                <td> <span style="color: green;">Pending<sup class="badge bg-inverse-danger">MOM-Upload</sup></span></td>
                                @endif
                                <!-- changeee -->
                                <td>{{ $assignedVertical  }}</td>

                                @if($items->mom_upload_status==0)
                                <td>
                                    MoM upload
                                </td>
                                @endif

                            </tr>
                            @empty

                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 7,8 -->
                <div id="mou_upload" class="table-container fade-in" style="margin-top: 20px; overflow-x: hidden; max-width: 100%;">
                    <table class="table table-striped custom-table mb-0" id="mouUploadTable" style="min-width: 600px; width: 100%;">
                        <thead>
                            <tr class="inc-thead-row">
                                <th>#</th>
                                <th class="text-center">Action</th>
                                <th>Reference #</th>
                                <th>Company/Individual</th>
                                <!--                 <th>Applicant Type</th>
 -->
                                <th>Applied Date</th>
                                <th>Pitch Deck</th>
                                <th>Status</th>
                                <th>Domain</th>
                                <th>Assigned For</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody7">
                            @forelse ($pendingForMOU as $items)
                            @php
                            $document = $documentsByStartup->get($items->startup_id, collect());
                            $pitchDeck = $document->first();
                            // Extract the last department value once
                            $assignDepartment = $items->department;
                            if (strpos($assignDepartment, ',') !== false) {
                            $departmentValues = explode(',', $assignDepartment);
                            $lastDepartment = trim(end($departmentValues)); // Get the last department value and trim any spaces
                            } else {
                            $lastDepartment = trim($assignDepartment); // No commas, use the department as is and trim any spaces
                            }

                            // Determine assigned vertical based on the vertical switch status
                            $assignedVertical = $items->vertical_switch_status == '1' ? $lastDepartment : $items->department;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                @if(in_array('Legal Team', $userRoles) && in_array('Vertical Head', $userRoles) || in_array('PIC', $userRoles))
                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                            <i class="fa fa-dot-circle-o text-purple"></i> Actions
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            @if(in_array('Legal Team', $userRoles))
                                            <a class="dropdown-item action-button upload_mou" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#upload_mou">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Upload Agreement
                                            </a>
                                            @endif
                                            @if(in_array('Incubation Manager', $userRoles))
                                            <a class="dropdown-item action-button reject_after_eec" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#reject_after_eec">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Reject Application
                                            </a>
                                            @endif
                                            @if(in_array('Incubation Manager', $userRoles))
                                            <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Switch Vertical
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                @else
                                <td><span>N/A</span></td>
                                @endif
                                <td>
                                    <a href="{{ url('form/incubation/' . $items->startup_id) }}">
                                        {{ $items->incubation_ref_no }}
                                    </a>
                                </td>
                                <td>
                                    <a class="dropdown-item "
                                        data-toggle="modal"
                                        data-target="#launch-application-modal"
                                        data-ref-no="{{ $items->incubation_ref_no }}"
                                        data-application-id="{{ $items->startup_id }}"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"
                                        style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
                                        <i class="fas fa-comment-dots mr-2" style="color: #0d6efd;"></i>
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a>
                                </td>

                                <td>{{ $items->apply_date }}</td>
                                <td>
                                    <!--   <a href="#" class="btn btn-outline-info view-file" 
                        data-toggle="modal" 
                        data-target="#uniqueFileModal" 
                        data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                        <i class="la la-file-pdf-o"></i> View
                </a> -->
                                    @php
                                    $document = $documentsByStartup->get($items->startup_id, collect());
                                    $pitchDeck = $document->first();

                                    // Generate a random key from the pitch deck file name
                                    $key = hash('sha256', basename($pitchDeck->pitch_deck)); // Generates a 64-character hash from the filename
                                    $iv = '1234567890abcdef'; // You can still use a static IV or generate it randomly

                                    // Encrypt the pitch deck file name
                                    $encryptedFileName = customEncrypt(basename($pitchDeck->pitch_deck), $key, $iv);
                                    @endphp


                                    <!-- Blade Button with Encrypted File Name -->
                                    <button type="button"
                                        class="btn btn-outline-info view-presentation-file"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}">
                                        <i class="la la-file-pdf-o"></i> View
                                    </button>
                                </td>
                                <td> <span style="color: green;">Agreement upload<sup class="badge bg-inverse-danger">Pending</sup></span></td>
                                @if($items->department != '')
                                <td>{{ $assignedVertical }}</td>
                                @if($items->mou_upload_status==0)
                                <td>
                                    Agreement upload
                                </td>
                                @endif
                                @else
                                <td>N/A</td>
                                <td>Vertical </td>
                                @endif
                            </tr>
                            @empty
                            <!-- <tr>
                <td colspan="10" class="text-center">No Application Available in this stage!!</td>
            </tr> -->
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div id="final_approval" class="table-container fade-in" style="margin-top: 20px; overflow-x: auto; max-width: 100%;">

                    <table class="table table-striped custom-table mb-0" id="finalApprovalTable" style="min-width: 600px; width: 100%;">

                        <thead>
                            <tr style="background-color: #f2f2f2;">
                            <tr>
                                <th>#</th>
                                <th class="text-center">Action</th>
                                <th>Reference #</th>
                                <th>Company/Individual</th>
                                <!--                                 <th>Applicant Type</th>
 -->
                                <th>Applied Date</th>
                                <th>Pitch Deck</th>
                                <th>Status</th>
                                <th>Domain</th>
                                <th>Assigned For</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody8">
                            @forelse ($pendingForFinalProcess as $items)
                            @php
                            // print_r( $items);
                            $document = $documentsByStartup->get($items->startup_id, collect());
                            $pitchDeck = $document->first();
                            // Extract the last department value once
                            $assignDepartment = $items->department;
                            if (strpos($assignDepartment, ',') !== false) {
                            $departmentValues = explode(',', $assignDepartment);
                            $lastDepartment = trim(end($departmentValues)); // Get the last department value and trim any spaces
                            } else {
                            $lastDepartment = trim($assignDepartment); // No commas, use the department as is and trim any spaces
                            }

                            // Determine assigned vertical based on the vertical switch status
                            $assignedVertical = $items->vertical_switch_status == '1' ? $lastDepartment : $items->department;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                @if(in_array('Incubation Manager', $userRoles))

                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                            <i class="fa fa-dot-circle-o text-purple"></i> Actions

                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item action-button finalapproval" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#finalapproval">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Final Approval
                                            </a>
                                            <a class="dropdown-item action-button finalreject" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#finalreject">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Final Reject
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                @else

                                <td><span>N/A</span></td>
                                @endif
                                <td>
                                    <a href="{{ url('form/incubation/' . $items->startup_id) }}">
                                        {{ $items->incubation_ref_no }}
                                    </a>
                                </td>
                                <td>
                                    <a class="dropdown-item launch-application-modal"
                                        data-toggle="modal"
                                        data-target="#launch-application-modal"
                                        data-ref-no="{{ $items->incubation_ref_no }}"
                                        data-application-id="{{ $items->startup_id }}"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"
                                        style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
                                        <i class="fas fa-comment-dots mr-2" style="color: #0d6efd;"></i>
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a>
                                </td>
                                <td>{{ $items->apply_date }}</td>
                                <td>
                                    <!--     <a href="#" class="btn btn-outline-info view-file" 
                                    data-toggle="modal" 
                                    data-target="#uniqueFileModal" 
                                    data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                                    <i class="la la-file-pdf-o"></i> View
                                    </a>  -->
                                    @php
                                    $document = $documentsByStartup->get($items->startup_id, collect());
                                    $pitchDeck = $document->first();

                                    // Generate a random key from the pitch deck file name
                                    $key = hash('sha256', basename($pitchDeck->pitch_deck)); // Generates a 64-character hash from the filename
                                    $iv = '1234567890abcdef'; // You can still use a static IV or generate it randomly

                                    // Encrypt the pitch deck file name
                                    $encryptedFileName = customEncrypt(basename($pitchDeck->pitch_deck), $key, $iv);
                                    @endphp


                                    <!-- Blade Button with Encrypted File Name -->
                                    <button type="button"
                                        class="btn btn-outline-info view-presentation-file"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}">
                                        <i class="la la-file-pdf-o"></i> View
                                    </button>
                                </td>

                                @if($items->l3_final_action == 1)
                                <td>
                                    <span style="color: green;">Incubated</span>
                                </td>
                                @elseif($items->l3_final_action == 0)
                                <td>
                                    <span style="color: green;">Pending<sup class="badge bg-inverse-danger">PIC-Approval</sup></span>
                                </td>
                                @elseif($items->l3_final_action == 2)
                                <td>
                                    <span style="color: red;">Rejected</span>
                                </td>
                                @endif


                                <td>{{ $assignedVertical  }}</td>
                                <td>
                                    Final Approval
                                </td>

                            </tr>
                            @empty
                            <!--   <tr>
                                <td colspan="10" class="text-center">No Application Available in this stage!!</td>
                            </tr> -->
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- /Page Content -->
    </div>
</div>
<!-- <div class="modal fade" id="presentationFilePathModal1" tabindex="-1">
  <div class="modal-dialog modal-lg"> 
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Presentation PDF</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <iframe id="pdfViewer" width="100%" height="600px"></iframe>
      </div>
    </div>
  </div>
</div> -->

<!-- /Page Wrapper -->
<!-- <div class="modal fade" id="uniqueFileModal" tabindex="-1" role="dialog" aria-labelledby="uniqueFileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uniqueFileModalLabel">File Viewer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <iframe id="uniqueFileViewer" style="width: 100%; height: 1100px;"></iframe>
            </div>
        </div>
    </div>
</div> -->
<!-- Modal for the first view -->


<!--  <script>
       $(document).ready(function() {
    // Cache loaded PDFs to minimize repeated AJAX requests
     var pdfCache = {};

    // Handle file viewing
    $('.view-file').click(function() {
        var fileUrl = $(this).data('file-url');
        console.log('File URL:', fileUrl); // Debugging

        if (!fileUrl) {
            console.error('No file URL found for this element.');
            return;
        }

        // Check if the PDF is cached
        if (pdfCache[fileUrl]) {
            loadPdfInModal(pdfCache[fileUrl]);
        } else {
            // If not cached, fetch and cache it
            fetchAndLoadPdf(fileUrl);
        }
    });

    function fetchAndLoadPdf(fileUrl) {
        var encodedFilename = encodeURIComponent(fileUrl.split('/').pop());
        var requestUrl = '/view-document/' + encodedFilename;

        // Show the spinner and hide the iframe
        $('#spinner').show();
        $('#uniqueFileViewer').hide();

        // Perform the AJAX request
        $.ajax({
            url: requestUrl,
            method: 'GET',
            xhrFields: {
                responseType: 'blob' // Specify response type as blob
            },
            success: function(response) {
                console.log('AJAX Request Successful'); // Debugging
                var fileViewerUrl = URL.createObjectURL(response); // Create object URL from response
                pdfCache[fileUrl] = fileViewerUrl; // Cache the PDF

                // Load the PDF in the modal
                loadPdfInModal(fileViewerUrl);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching file:', error);
                alert('Missing file');
                $('#spinner').hide(); // Hide spinner on error
            }
        });
    }

    function loadPdfInModal(fileViewerUrl) {
        // Set the new file URL in the iframe
        $('#uniqueFileViewer').attr('src', fileViewerUrl);

        // Bind to the load event of the iframe
        $('#uniqueFileViewer').on('load', function() {
            // Hide the spinner and show the iframe when it's loaded
            $('#spinner').hide();
            $('#uniqueFileViewer').show();
        });

        $('#uniqueFileModal').modal('show'); // Show the modal after loading the file
    }

    // Optionally, clear the viewer when the modal is hidden
    $('#uniqueFileModal').on('hidden.bs.modal', function() {
        $('#uniqueFileViewer').attr('src', '');
        $('#spinner').hide(); // Ensure the spinner is hidden
    });
});
</script>  -->
<!-- Spinner Overlay -->
<!-- Spinner Overlay -->
<div id="pdf-loading-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255, 255, 255, 0.9); z-index: 9999;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: #343a40;">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
            <!--             <span class="visually-hidden">Loading ...</span>
 -->
        </div>
        <p style="margin-top: 15px; font-size: 1.25rem; font-weight: 500; color: #343a40;">Preparing your document, please wait...</p>
    </div>
</div>


<script>
    $(document).ready(function() {
        $('.view-presentation-file').off('click').on('click', function() {
            var presentationFileName = $(this).data('presentation-file');
            var pitchdeck = $(this).data('pitchdeck');

            console.log('Presentation File Name:', presentationFileName);
            console.log('Pitch Deck:', pitchdeck);

            // Show spinner overlay
            $('#pdf-loading-overlay').show();

            $.ajax({
                url: '/view-document', // Adjust the URL to match the POST route
                method: 'POST', // Use POST method
                data: {
                    presentation_file_name: presentationFileName,
                    pitchdeck: pitchdeck,
                    _token: '{{ csrf_token() }}' // CSRF token for Laravel
                },
                xhrFields: {
                    responseType: 'blob'
                },
                success: function(response) {
                    // Hide spinner overlay
                    $('#pdf-loading-overlay').hide();

                    // Check if response has content
                    if (response.size === 0) {
                        alert('File not available.');
                        return;
                    }

                    console.log('AJAX Request Successful');
                    var pdfUrl = URL.createObjectURL(response);
                    console.log('Generated PDF URL:', pdfUrl);

                    // Open the PDF in a new tab
                    window.open(pdfUrl, '_blank');
                },
                error: function(xhr, status, error) {
                    // Hide spinner overlay
                    $('#pdf-loading-overlay').hide();

                    // Check for 404 Not Found error
                    if (xhr.status === 404) {
                        alert('File not available.');
                    } else {
                        console.error('AJAX Error:', error);
                        console.log('Status:', status);
                        console.log('XHR Object:', xhr);
                    }
                }
            });
        });
    });
</script>

<script src="{{ URL::to('assets/js/sweet.js') }}"></script>

@if(session('success_message'))
<script>
    var successMessage = {!!json_encode(session('success_message')) !!};
    console.log('Success Message:', successMessage); // Output to console
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: successMessage || 'Success!',
        confirmButtonText: 'OK'
    });
</script>
@endif

@if(session('error_message'))
<script>
    var errorMessage = { !! json_encode(session('error_message')) !!};
    console.log('Error Message:', errorMessage); // Output to console
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: errorMessage || 'An error occurred.',
        confirmButtonText: 'OK'
    });
</script>
@endif

@if(session('warning_message'))
<script>
    var warningMessage = {!! json_encode(session('warning_message')) !!};
    console.log('Warning Message:', warningMessage); // Output to console
    Swal.fire({
        icon: 'warning',
        title: 'Warning',
        text: warningMessage || 'An error occurred.',
        confirmButtonText: 'OK'
    });
</script>

@endif
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- $.fn.DataTable.ext.errMode = 'none'; -->
<script>
    $(document).ready(function() {
        $.fn.DataTable.ext.errMode = 'none';

        var activeTable = null;

        function initializeDataTable(tableId) {
            if (activeTable && $.fn.DataTable.isDataTable(activeTable.table().node())) {
                activeTable.destroy(); // Destroy the previously initialized DataTable
                activeTable = null; // Reset the activeTable variable
            }

            if ($(tableId).length) {
                try {
                    activeTable = $(tableId).DataTable({
                        dom: 'lBfrtip',
                        lengthMenu: [10, 25, 50, 75, 100],
                        buttons: ['excel', 'pdf', 'print'],
                        order: [
                            [1, 'asc'] // Sorting by the second column
                        ]
                    });
                    console.log(`Initialized DataTable for: ${tableId}`);
                } catch (e) {
                    console.error(`Failed to initialize DataTable for: ${tableId}`, e);
                }
            } else {
                console.warn(`Table not found: ${tableId}`);
            }
        }

        // Initialize DataTable for "New Application" by default
        initializeDataTable('#newApplicationTable');

        // Handle button clicks
        $('.step-link').on('click', function() {
            var target = $(this).data('target');
            var tableId = '#' + target + 'Table'; // Construct the table ID dynamically
            initializeDataTable(tableId);
        });
    });
</script>




<script>
    function validateFileById(fileInputId) {
        var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
        var maxFileSize = 512 * 1024; // 512 KB

        var fileInput = document.getElementById(fileInputId);
        var file = fileInput.files[0];

        // Check if a file is selected
        if (!file) {
            alert('Please select a file.');
            return false;
        }

        // Check file type
        if (!allowedExtensions.test(file.name.toLowerCase())) {
            alert('Invalid file type. Please upload a file with a valid extension (jpg, jpeg, png).');
            fileInput.value = '';
            return false;
        }

        // Check file size
        if (file.size > maxFileSize) {
            alert('File size exceeds the limit (512 KB). Please choose a smaller file.');
            fileInput.value = '';
            return false;
        }

        // If validation passes, update the hidden field value
        document.getElementById('e_image').value = file.name;

        // Optionally, you can display a preview of the selected image
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-image').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
</script>
 

<script>
    var userRoles = @json($userRoles);
    $(document).ready(function() {
        var currentRatingApplicationId = null;
        var currentRatingDraft = null;

        // Function to handle the setting of modal fields
        function setModalFields(button) {
        // alert('lkewjfoewjfewpojfewojewpo===================');
            var refNo = $(button).data('ref-no');
            var appId = $(button).data('application-id');
            var equity_revenue_sharing = $(button).data('equity_revenue_sharing');
            var targetModal = $(button).data('target');

            // Keep an application's unsaved values when its modal is reopened,
            // but clear them when switching to a different application.
            if (targetModal === '#rateApplication') {
                var isSameRatingApplication = currentRatingApplicationId === String(appId);

                if (currentRatingApplicationId !== null && !isSameRatingApplication) {
                    $(targetModal).find('form').each(function() {
                        this.reset();
                    });
                    $(targetModal).find('#feedbackCharCount').text('0 / 200 characters');
                    $(targetModal).find('#charNum').text('0/200');
                    currentRatingDraft = null;
                } else if (isSameRatingApplication && currentRatingDraft) {
                    $.each(currentRatingDraft, function(name, value) {
                        $(targetModal).find('[name="' + name + '"]').val(value);
                    });
                }
                currentRatingApplicationId = String(appId);
            }

            // alert('-----------'+targetModal);
            // Retrieve and parse the feedback JSON
            var feedbackJson = $(button).data('application-feedback');
            var feedbackData = feedbackJson ? JSON.parse(feedbackJson) : {};
            // Set the refNo and appId in the hidden input fields in the target modal
            $(targetModal).find('.modal_ref_no').val(refNo);
            $(targetModal).find('.application_id').val(appId);
             var presentationFileName = $(button).data('presentation-file');
            var pitchdeck = $(button).data('pitchdeck');
            var ajaxUrl = window.location.origin + '{{ route('viewForCompanyDetails', [], false) }}';
            

            // Log the initial URL for debugging purposes
            console.log('Initial URL:', presentationFileName);
            console.log('Initial URL:', ajaxUrl);

            // Ensure the URL uses HTTPS if the current page is loaded over HTTPS
            if (window.location.protocol === 'https:' && ajaxUrl.startsWith('http:')) {
                ajaxUrl = ajaxUrl.replace('http:', 'https:');
            }

            $.ajax({
                /* url: '{{ route("viewForEditCompanyProfile") }}', */
                url: ajaxUrl, // Use the dynamically constructed URL with the correct protocol
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    refNo: refNo,
                    applicationId: appId,
                    modalName: targetModal,
                    presentation_file_name: presentationFileName,
                    pitchdeck: pitchdeck,
                },
                success: function(response) {

                    $(targetModal).find('.modal_ref_no').val(refNo);
                    $(targetModal).find('.application_id').val(appId);

                    if (targetModal === '#launch-application-modal') {
                          // 🔒 Fix mixed content URLs
        if (window.location.protocol === 'https:' && response.pitch_deck && response.pitch_deck.startsWith('http:')) {
            response.pitch_deck = response.pitch_deck.replace('http:', 'https:');
        }

        if (window.location.protocol === 'https:' && response.iec_mom && response.iec_mom.startsWith('http:')) {
            response.iec_mom = response.iec_mom.replace('http:', 'https:');
        }
               // MoM
if (response.iec_mom) {
    resetPDF();
    $('#pdf-error').hide().text('');
    $('#pdf-viewer').show();
    loadPDF(response.iec_mom);
} else {
    resetPDF();
    $('#pdf-viewer').hide();
    $('#pdf-error').show().text('No Minutes of Meeting PDF uploaded.');
}

// Pitch Deck
if (response.pitch_deck) {
    resetPitchDeck();
    $('#pitchdeck-error').hide().text('');
    $('#pitchdeck-viewer').show();
    loadPitchDeck(response.pitch_deck);
} else {
    resetPitchDeck();
    $('#pitchdeck-viewer').hide();
    $('#pitchdeck-error').show().text('No Pitch Deck uploaded.');
}


                    
                        $(targetModal).find('#startup_id').text(response.startup_id);
                        $(targetModal).find('#startupname').text(response.startup_name);
                        $(targetModal).find('#applicantType').text(response.applicant_type);
                        var logoPath = response.company_logo;

                        // Fallback if logo is missing or null
                        if (!logoPath || logoPath.trim() === '') {
                            logoPath = '{{ asset("assets/images/default-entity.png") }}';
                        } else {
                            logoPath = '{{ url("storage/uploads/incubationApplication/incubation_documents") }}/' + logoPath.split('/').pop();
                        }

                        // Set image src
                        $(targetModal).find('#company_logo').attr('src', logoPath);
                        $(targetModal).find('#description').text(response.description);

                        if (response.cofounders && Array.isArray(response.cofounders)) {
    let teamMembersHtml = '';
    let teamCVsHtml = '';

    response.cofounders.forEach(cofounder => {
        const name = cofounder.name ?? '';
        const position = cofounder.position ?? '';
        const cv = cofounder.cv ?? '';
        const kyc = cofounder.kyc ?? '';

        // Team Members display
        if (name) {
            teamMembersHtml += `<span>${name}`;
            if (position) teamMembersHtml += ` – ${position}`;
            teamMembersHtml += `</span><br>`;
        }

        // CV and KYC display
        let cvLinks = '';
        if (cv) {
            const cvUrl = `{{ route('viewDocuments', ['filename' => '__CV__']) }}`.replace('__CV__', cv);
            cvLinks += `<a href="${cvUrl}" class="btn btn-outline-secondary btn-sm mr-2 view-file" 
                        data-file-url="${cvUrl}" target="_blank">
                        <i class="fas fa-file-alt mr-1"></i> CV (${name})
                    </a>`;
        }

        if (kyc) {
            const kycUrl = `{{ route('viewDocuments', ['filename' => '__KYC__']) }}`.replace('__KYC__', kyc);
            cvLinks += `<a href="${kycUrl}" class="btn btn-outline-secondary btn-sm mr-2 view-file" 
                        data-file-url="${kycUrl}" target="_blank">
                        <i class="fas fa-id-card mr-1"></i> KYC (${name})
                    </a>`;
        }

        teamCVsHtml += cvLinks + '<br>';
    });

    $(targetModal).find('#team-members-cell').html(teamMembersHtml || '<i>No team members available</i>');
    $(targetModal).find('#team-cvs-cell').html(teamCVsHtml || '<i>No documents available</i>');
} else {
    $(targetModal).find('#team-members-cell').html('<i>No team members available</i>');
    $(targetModal).find('#team-cvs-cell').html('<i>No documents available</i>');
}



                        if (response.website) {
                            const linkHtml = `<a href="${response.website}" target="_blank">${response.website}</a>`;
                            $(targetModal).find('#websiteLink').html(linkHtml);
                        } else {
                            $(targetModal).find('#websiteLink').html('<i>Not provided</i>');
                        }
                        
                        $(targetModal).find('#domain').text(response.domain);
                        $(targetModal).find('#registered_office_address').text(response.registered_office_address);
                        $(targetModal).find('#employment_permanent').text(response.employment_permanent);
                        $(targetModal).find('#employment_contractual').text(response.employment_contractual);
                        $(targetModal).find('#startup_stage').text(response.startup_stage_name || 'N/A');
                        $(targetModal).find('#product_stage').text(response.product_stage_name || 'N/A');
                        console.log("Revenue Response: ", response.revenue);
                        if (response.revenue && response.revenue.length > 0) {
                            let html = '';
                            response.revenue.forEach(function(rev) {
                                html += `
            <tr>
                <td>${rev.financial_year ?? 'N/A'}</td>
                <td>${rev.total_revenue ?? 'N/A'}</td>
                <td>${rev.turnover ?? 'N/A'}</td>
                <td>${rev.netprofit ?? 'N/A'}</td>
                <td>${rev.percentage_of_revenue_share ?? 'N/A'}</td>
            </tr>`;
                            });
                            $(targetModal).find('#revenueData').html(html);
                        } else {
                            $(targetModal).find('#revenueData').html('<tr><td colspan="5">No revenue data available.</td></tr>');
                        }
                       console.log("Funding Details: ", response.fundings);

if (response.fundings && response.fundings.length > 0) {
    let fundHTML = '';
    response.fundings.forEach(function (fund) {
        let fundTypes = [];
        if (fund.equity) fundTypes.push('Equity');
        if (fund.debt) fundTypes.push('Debt');
        if (fund.fund_grant) fundTypes.push('Grant');
        if (fund.csr) fundTypes.push('CSR');

        let totalAmount = 
            (parseFloat(fund.equity || 0) +
             parseFloat(fund.debt || 0) +
             parseFloat(fund.fund_grant || 0) +
             parseFloat(fund.csr || 0));

        fundHTML += `
            <tr>
                <td>${fund.source || 'N/A'}</td>
                <td>${fundTypes.join(', ') || 'N/A'}</td>
                <td>₹${totalAmount.toLocaleString('en-IN')}</td>
                <td>${fund.year ? '01-Jan-' + fund.year : 'N/A'}</td>
            </tr>`;
    });
    $(targetModal).find('#fundingData').html(fundHTML);
} else {
    $(targetModal).find('#fundingData').html('<tr><td colspan="4">No funding data available.</td></tr>');
}

                        if (response.patent) {
                            const patent = response.patent;
                            let patentHtml = `
        <tr>
            <th>Patent Filed or Granted?</th>
            <td>${patent.patent_number ? 'Yes' : 'No'}</td>
        </tr>
        <tr>
            <th>Title of the Patent</th>
            <td>${patent.patent_title ?? 'N/A'}</td>
        </tr>
        <tr>
            <th>Patent Number</th>
            <td>${patent.patent_number ?? 'N/A'}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>${patent.publication_number ? 'Published' : 'Filed'}</td>
        </tr>
    `;
                            $(targetModal).find('#patentSection tbody').html(patentHtml);
                        } else {
                            $(targetModal).find('#patentSection tbody').html('<tr><td colspan="2">No patent details available.</td></tr>');
                        }

const criteria = {
    1: {
        label: 'Market Demographics',
        description: 'Is there market size and demographic analysis?'
    },
    2: {
        label: 'Concept Maturity',
        description: 'Can the concept be realized into a product?'
    },
    3: {
        label: 'Product Maturity',
        description: 'Is the product functionally feasible?'
    },
    4: {
        label: 'Novelty',
        description: 'Is the idea/concept new and unique?'
    },
    5: {
        label: 'Competition Validation',
        description: 'Is the product’s market competitiveness validated?'
    },
    6: {
        label: 'Patent Strategy',
        description: 'Is there a strategy to handle patents?'
    },
    7: {
        label: 'Competitor Response',
        description: 'Is there evaluation of competitors?'
    },
    8: {
        label: 'Technology Expertise',
        description: 'Is there a capable technical team?'
    },
    9: {
        label: 'Profitability',
        description: 'Is profitability demonstrated?'
    },
    10: {
        label: 'Scalability',
        description: 'Are there plans for future growth?'
    }
};

// Clear previous data
$('#vh_feedbacks').html('');
$('#pm_feedbacks').html('');

// Helper function
function getStarsHtml(score) {
    if (score == null) return '☆☆☆☆☆';
    const rounded = Math.round(score / 2);
    return '★'.repeat(rounded) + '☆'.repeat(5 - rounded);
}

// Clear existing feedbacks
$('#vh_feedbacks').empty();
$('#pm_feedbacks').empty();
$('#vh_name').text('N/A');
$('#pm_name').text('N/A');

// === Portfolio Manager Ratings (Role 2) ===
if (response.ratings && response.ratings[3]) {
    const pm = response.ratings[3];  // Correct role 2
    $('#pm_name').text(pm.name || 'N/A');

    pm.feedbacks.forEach((rating, index) => {
        const crit = criteria[index + 1];
        const stars = getStarsHtml(rating);

        const html = `
            <div class="border p-2 mb-3 rounded">
                <strong>${crit.label}:</strong> <span class="text-danger">*</span>
                <div class="text-muted">${crit.description}</div>
                <div class="mt-1">
                    <span class="text-warning" style="font-size: 1.1rem;">${stars}</span>
                    <span class="ml-2">(${rating ?? 0}/10)</span>
                </div>
                <div class="text-muted mt-1"><em>${pm.comment ?? '—'}</em></div>
            </div>
        `;
        $('#pm_feedbacks').append(html);
    });
} else {
    $('#pm_feedbacks').html('<div class="text-muted">No feedback available.</div>');
}

// === Vertical Head Ratings (Role 3) ===
if (response.ratings && response.ratings[2]) {
    const vh = response.ratings[2];  // Correct role 3
    $('#vh_name').text(vh.name || 'N/A');

    vh.feedbacks.forEach((rating, index) => {
        const crit = criteria[index + 1];
        const stars = getStarsHtml(rating);

        const html = `
            <div class="border p-2 mb-3 rounded">
                <strong>${crit.label}:</strong> <span class="text-danger">*</span>
                <div class="text-muted">${crit.description}</div>
                <div class="mt-1">
                    <span class="text-warning" style="font-size: 1.1rem;">${stars}</span>
                    <span class="ml-2">(${rating ?? 0}/10)</span>
                </div>
                <div class="text-muted mt-1"><em>${vh.comment ?? '—'}</em></div>
            </div>
        `;
        $('#vh_feedbacks').append(html);
    });
} else {
    $('#vh_feedbacks').html('<div class="text-muted">No feedback available.</div>');
}

// Optional: Log response
console.log("pitch_deck:", response.pitch_deck);

                        $(targetModal).find('#companystage').val(response.stage_of_startup);
                        $(targetModal).find('#contactNumber').val(response.mobile_number);
                        $(targetModal).find('#cin').val(response.cin);
                        $(targetModal).find('#dpiit').val(response.dpiit);
                        $(targetModal).find('#companyPan').val(response.company_pan);
                        $(targetModal).find('#womenPromoter').val(response.women_promoter);
                        $(targetModal).find('#iitkAlumni').val(response.iitk_alumni);
                        $(targetModal).find('#misLink').val(response.mis_link);
                        $(targetModal).find('#modeOfIncubation').val(response.mode_of_incubation);
                        $(targetModal).find('#agreementDate').val(response.agreement_date);
                        $(targetModal).find('#expiryDate').val(response.expiry_date);
                        $(targetModal).find('#dateOfIncorporation').val(response.date_of_incorporate);
                        $(targetModal).find('#companyDescription').val(response.description);
                        // Text-based insertion for the table
                        $(targetModal).find('#problem_statement_cell').text(response.problem_headline ?? 'N/A');
                        $(targetModal).find('#solution_offering_cell').text(response.solution_description ?? 'N/A');
                        $(targetModal).find('#business_model_cell').text(response.business_model ?? 'N/A');
                    }

                },
                error: function(error) {
                    console.error("Error loading modal content:", error);
                }
            });

            // Split the equity_revenue_sharing value by comma
            /*  if (userRoles.includes('Incubatees') || userRoles.includes('PIC')) {
                 var equityRevenueArray = equity_revenue_sharing.split(',');

                 $(targetModal).find('input[name="equity_value"]').val(equityRevenueArray[0].trim());
                 $(targetModal).find('input[name="revenue"]').val(equityRevenueArray[1].trim());
             } */

            // Clear the current dropdown options except the first one
            $(targetModal).find('.vertical_name').find('option:not(:first)').remove();

            // Populate the dropdown with the allDepartments values
            var allDepartments = $('#all_departments').val();
            $('#modal_all_departments').val(allDepartments);

            if (allDepartments) {
                var departmentsArray = allDepartments.split(',');
                $.each(departmentsArray, function(index, value) {
                    $('#vertical_name').append($('<option>', {
                        value: value.trim(),
                        text: value.trim()
                    }));
                });
                $.each(departmentsArray, function(index, value) {
                    $('#vertical_name1').append($('<option>', {
                        value: value.trim(),
                        text: value.trim()
                    }));
                });
            }

            // Process the feedback data
            $.each(feedbackData, function(key, value) {
                if (key.startsWith('feedback') || key === 'comment') {
                    // Assuming you have inputs with names like 'rating1', 'rating2', etc.
                    var inputName = key === 'comment' ? 'comment' : 'rating' + key.replace('feedback', '');
                    $(targetModal).find('input[name="' + inputName + '"]').val(value);
                }
            });
        }

        // Event listener for dropdown items
        $('.dropdown-item').click(function() {
            setModalFields(this);
        });

        $('[id="rateApplication"]').on('hide.bs.modal', function() {
            currentRatingDraft = {};
            $(this).find('form').first().find(':input[name]').each(function() {
                currentRatingDraft[this.name] = $(this).val();
            });
        });

        $('#assign_vertical_form').submit(function() {
            $('#assign_vertical_save').attr('disabled', true);
        }); 
    });
</script>

<script>
    $(document).ready(function() {
        // Initialize all DataTables
        var table1 = $('#incubationDatatable1').DataTable({ paging: true, pageLength: 10, lengthChange: false, dom: 'Bfrtip', buttons: [
            { extend: 'excelHtml5', text: 'Excel', title: 'Incubation Data' },
            { extend: 'pdfHtml5', text: 'PDF', title: 'Incubation Data' },
            { extend: 'print', text: 'Print', title: 'Incubation Data' }
        ]});
        var table2 = $('#portfolioManagerTable').DataTable({ paging: true, pageLength: 10, lengthChange: false, dom: 'Bfrtip', buttons: [
            { extend: 'excelHtml5', text: 'Excel', title: 'Incubation Data' },
            { extend: 'pdfHtml5', text: 'PDF', title: 'Incubation Data' },
            { extend: 'print', text: 'Print', title: 'Incubation Data' }
        ]});
        var table3 = $('#verticalHeadTable').DataTable({ paging: true, pageLength: 10, lengthChange: false, dom: 'Bfrtip', buttons: [
            { extend: 'excelHtml5', text: 'Excel', title: 'Incubation Data' },
            { extend: 'pdfHtml5', text: 'PDF', title: 'Incubation Data' },
            { extend: 'print', text: 'Print', title: 'Incubation Data' }
        ]});
        var table4 = $('#picTable').DataTable({ paging: true, pageLength: 10, lengthChange: false, dom: 'frtip', buttons: [
            { extend: 'excelHtml5', text: 'Excel', title: 'Incubation Data', exportOptions: { columns: ':not(.iec-check-column)' } },
            { extend: 'pdfHtml5', text: 'PDF', title: 'Incubation Data', exportOptions: { columns: ':not(.iec-check-column)' } },
            { extend: 'print', text: 'Print', title: 'Incubation Data', exportOptions: { columns: ':not(.iec-check-column)' } }
        ]});
        table4.buttons().container().appendTo('#iecExportButtons');

        const $iecDate = $('#bulkIecDate');
        const $iecDone = $('#assignIecDateButton');
        const $iecCount = $('#iecSelectedCount');
        const $selectAllIec = $('#selectAllIecApplications');

        function selectedIecIds() {
            return table4.$('.iec-application-check:checked').map(function () { return Number(this.value); }).get();
        }

        function refreshIecBulkState() {
            const ids = selectedIecIds();
            $iecCount.text(ids.length + ' selected');
            $iecDone.prop('disabled', ids.length === 0 || !$iecDate.val());

            const pageChecks = $(table4.rows({ page: 'current', search: 'applied' }).nodes()).find('.iec-application-check');
            const checkedOnPage = pageChecks.filter(':checked').length;
            $selectAllIec.prop('checked', pageChecks.length > 0 && checkedOnPage === pageChecks.length);
            $selectAllIec.prop('indeterminate', checkedOnPage > 0 && checkedOnPage < pageChecks.length);
        }

        $('#picTable').on('change', '.iec-application-check', refreshIecBulkState);
        $iecDate.on('change', refreshIecBulkState);
        $selectAllIec.on('change', function () {
            $(table4.rows({ page: 'current', search: 'applied' }).nodes())
                .find('.iec-application-check')
                .prop('checked', this.checked);
            refreshIecBulkState();
        });
        table4.on('draw', refreshIecBulkState);

        $iecDone.on('click', async function () {
            const applicationIds = selectedIecIds();
            const iecDate = $iecDate.val();
            if (!applicationIds.length || !iecDate) return;

            const confirmation = await Swal.fire({
                title: 'Assign IEC date?',
                text: `Assign ${iecDate} to ${applicationIds.length} selected application(s)?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Done',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#c66227'
            });
            if (!confirmation.isConfirmed) return;

            $iecDone.prop('disabled', true);
            try {
                const response = await fetch(@json(route('form.assign-iec-date')), {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token())
                    },
                    body: JSON.stringify({ application_ids: applicationIds, iec_date: iecDate })
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'IEC date could not be assigned.');

                const formattedDate = new Date(iecDate + 'T00:00:00').toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                applicationIds.forEach(function (id) {
                    const cell = table4.$(`.iec-date-cell[data-application-id="${id}"]`).get(0);
                    if (cell) table4.cell(cell).data(formattedDate);
                });
                table4.$('.iec-application-check:checked').prop('checked', false);
                $selectAllIec.prop('checked', false).prop('indeterminate', false);
                refreshIecBulkState();
                await Swal.fire({ icon: 'success', title: 'IEC Date Assigned', text: data.message, timer: 2200, showConfirmButton: false });
            } catch (error) {
                refreshIecBulkState();
                await Swal.fire({ icon: 'error', title: 'Unable to assign date', text: error.message });
            }
        });
        var table5 = $('#momUploadTable1').DataTable({ paging: true, pageLength: 10, lengthChange: false, dom: 'Bfrtip', buttons: [
            { extend: 'excelHtml5', text: 'Excel', title: 'Incubation Data' },
            { extend: 'pdfHtml5', text: 'PDF', title: 'Incubation Data' },
            { extend: 'print', text: 'Print', title: 'Incubation Data' }
        ]});
        var table6 = $('#momUploadTable').DataTable({ paging: true, pageLength: 10, lengthChange: false, dom: 'Bfrtip', buttons: [
            { extend: 'excelHtml5', text: 'Excel', title: 'Incubation Data' },
            { extend: 'pdfHtml5', text: 'PDF', title: 'Incubation Data' },
            { extend: 'print', text: 'Print', title: 'Incubation Data' }
        ]});
        var table7 = $('#mouUploadTable').DataTable({ paging: true, pageLength: 10, lengthChange: false, dom: 'Bfrtip', buttons: [
            { extend: 'excelHtml5', text: 'Excel', title: 'Incubation Data' },
            { extend: 'pdfHtml5', text: 'PDF', title: 'Incubation Data' },
            { extend: 'print', text: 'Print', title: 'Incubation Data' }
        ]});
        var table8 = $('#finalApprovalTable').DataTable({ paging: true, pageLength: 10, lengthChange: false, dom: 'Bfrtip', buttons: [
            { extend: 'excelHtml5', text: 'Excel', title: 'Incubation Data' },
            { extend: 'pdfHtml5', text: 'PDF', title: 'Incubation Data' },
            { extend: 'print', text: 'Print', title: 'Incubation Data' }
        ]});

        // Hide DataTable filter elements
        $('.dataTables_filter').hide();

        var tables = [table1, table2, table3, table4, table5, table6, table7, table8];

        function hideAllTables() {
            $('.table-container').hide();
        }

        function deactivateAllButtons() {
            $('.step-link').removeClass('active');
        }

        function setActiveTable(target) {
            hideAllTables();
            deactivateAllButtons();

            $('#' + target).show();

            var button = $('.step-link[data-target="' + target + '"]');
            button.addClass('active');

            // Save active tab in localStorage
            localStorage.setItem('activeTab', target);
            console.log("💾 Saved activeTab:", target);

            if (target === 'pic_table') {
                hidePicTableElements();
            }
        }

        function hidePicTableElements() {
            $('#picTable_wrapper .dataTables_filter').hide();
            $('#picTable_wrapper .dataTables_length').hide();
        }

        $('.step-link').on('click', function() {
            var target = $(this).data('target');
            setActiveTable(target);
        });

        // Search across all tables
        $('#searchInput').on('keyup', function() {
            var searchTerm = $(this).val();
            var foundInTable = false;

            tables.forEach(function(table) {
                table.search(searchTerm).draw();
                if (table.rows({ filter: 'applied' }).count() > 0) {
                    foundInTable = true;
                }
            });

            if (foundInTable) {
                $('.step-link').each(function(i) {
                    var buttonTarget = $(this).data('target');
                    if (tables[i].rows({ filter: 'applied' }).count() > 0) {
                        setActiveTable(buttonTarget);
                        return false;
                    }
                });
            } else {
                deactivateAllButtons();
            }
        });

        // Hide all tables initially
        hideAllTables();

        // Roles from backend
        const userRoles = @json($userRoles);

        // Load last active tab OR decide based on role
        var savedTab = localStorage.getItem('activeTab');
        console.log("📂 Loaded savedTab:", savedTab);

        let defaultTable;

        if (savedTab && $('#' + savedTab).length) {
            defaultTable = savedTab;
        } else {
            // ✅ Role-based defaults
            if ((userRoles.includes("Legal Team") && userRoles.includes("Vertical Head")) || userRoles.includes("Legal Team")) {
                defaultTable = "mom_upload1"; // Legal Team
            } else if (userRoles.includes("Vertical Head")) {
                defaultTable = "vertical_head";
            } else if (userRoles.includes("Portfolio Manager")) {
                defaultTable = "portfolio_manager";
            } else {
                defaultTable = "new_application"; // Incubation Manager or any other role
            }
        }

        setActiveTable(defaultTable);

        // ✅ Clear localStorage on logout
        $('#logoutBtn').on('click', function() {
            localStorage.removeItem('activeTab');
            console.log("🗑️ Removed activeTab from localStorage");
        });
    });
</script>


<!-- File viewer modal -->
<div class="modal fade" id="uniqueFileModal" tabindex="-1" role="dialog" aria-labelledby="uniqueFileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uniqueFileModalLabel">File Viewer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div id="spinner" class="py-4 text-center" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                <iframe id="uniqueFileViewer" title="File viewer"></iframe>
            </div>
        </div>
    </div>
</div>




<div class="modal fade" id="uniquePresentationFileModal" tabindex="-1" role="dialog" aria-labelledby="uniquePresentationFileModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="width: 600px;">
            <div class="modal-header">
                <h5 class="modal-title" id="uniquePresentationFileModalLabel">PDF Viewer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <iframe id="uniquePdfViewer" style="width: 100%; height: 700px;"></iframe>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        // Variable to hold the current object URL
        var currentPdfUrl = null;

        $('.view-unique-presentation-file').click(function() {
            var presentationFileName = $(this).data('presentation-file');
            console.log(':', presentationFileName); // Debugging

            // Show the modal and display the loading spinner
            $('#uniquePresentationFileModal').modal('show');
            $('.loading-spinner').show();
            $('#uniquePdfViewer').hide();

            // Clear the iframe src to prevent displaying old content
            $('#uniquePdfViewer').attr('src', '');

            // Perform AJAX request to fetch the PDF file
            $.ajax({
                url: '/fetch-pdf/' + presentationFileName, // Adjust URL to match route
                method: 'GET',
                xhrFields: {
                    responseType: 'blob' // Specify response type as blob
                },
                success: function(response) {
                    console.log('AJAX Request Successful'); // Debugging

                    // Revoke the previous object URL if it exists
                    if (currentPdfUrl) {
                        URL.revokeObjectURL(currentPdfUrl);
                    }

                    // Create a new object URL from the response
                    var pdfUrl = URL.createObjectURL(response);
                    currentPdfUrl = pdfUrl; // Update the current PDF URL

                    console.log('PDF URL:', pdfUrl); // Debugging

                    // Hide the loading spinner and show the iframe with the new PDF
                    $('.loading-spinner').hide();
                    $('#uniquePdfViewer').attr('src', pdfUrl).show();
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching PDF:', error);
                    alert('Error fetching PDF: ' + xhr.responseText);
                    $('.loading-spinner').hide(); // Hide spinner on error as well
                }
            });
        });
    });
</script>



<script>
$(document).ready(function () {
    $(document).on('click', '.view-file', function () {
        let fileUrl = $(this).data('file-url');
        console.log('File URL:', fileUrl);

        if (!fileUrl) {
            console.error('No file URL found for this element.');
            return;
        }

        // Ensure HTTPS compatibility
        if (location.protocol === 'https:' && fileUrl.startsWith('http:')) {
            fileUrl = fileUrl.replace('http:', 'https:');
        }

        const cacheBustedUrl = fileUrl + '?t=' + new Date().getTime();

        // Clear iframe and hide before loading
        const iframe = $('#uniqueFileViewer');
        iframe.attr('src', 'about:blank').hide();
        $('#spinner').show();

        $.ajax({
            url: cacheBustedUrl,
            method: 'GET',
            xhrFields: {
                responseType: 'blob'
            },
            success: function (response) {
                console.log('AJAX Request Successful');
                const fileBlob = new Blob([response], { type: response.type });
                const fileViewerUrl = URL.createObjectURL(fileBlob);
               
                
                $('#spinner').hide();
                iframe.attr('src', fileViewerUrl).show();
            },
            error: function (xhr, status, error) {
                console.error('Error fetching file:', error);
                $('#spinner').hide();
                alert('File not found or inaccessible.');
            }
        });
    });

    $('#uniqueFileModal').on('hidden.bs.modal', function () {
        $('#uniqueFileViewer').attr('src', 'about:blank').hide();
        $('#spinner').hide();
    });
});
</script>
@if(strtolower(auth()->user()->email ?? '') === 'pradeepk@iitkfirst.com')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const moveUrl = @json(route('form/move-to-program'));
    const csrfToken = @json(csrf_token());
    const programs = @json($programs->values());

    document.querySelectorAll('tr.table-row').forEach(function (row) {
        const applicationLink = row.querySelector('a[href*="form/incubation/"]');
        const actionCell = row.querySelector('.dropdown-action')?.closest('td');
        if (!applicationLink || !actionCell || actionCell.querySelector('.move-program-form')) return;

        const match = applicationLink.getAttribute('href').match(/form\/incubation\/(\d+)/);
        if (!match) return;

        const form = document.createElement('form');
        form.action = moveUrl;
        form.method = 'POST';
        form.className = 'move-program-form mt-1';

        const options = programs.map(function (name) {
            const escaped = String(name)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
            return '<option value="' + escaped + '">' + escaped + '</option>';
        }).join('');

        form.innerHTML =
            '<input type="hidden" name="_token" value="' + csrfToken + '">' +
            '<input type="hidden" name="application_id" value="' + match[1] + '">' +
            '<select name="program_name" class="form-control form-control-sm mb-1" required>' +
                '<option value="">Change program</option>' + options +
            '</select>' +
            '<button type="submit" class="btn btn-sm btn-primary">Move &amp; Reset</button>';

        form.addEventListener('submit', function (event) {
            if (!confirm('Move this application and reset its workflow to Incubation Manager stage?')) {
                event.preventDefault();
            }
        });

        actionCell.innerHTML = '';
        actionCell.appendChild(form);
    });
});
</script>
@endif

@endsection
