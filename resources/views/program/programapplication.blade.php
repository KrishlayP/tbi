@extends('layouts.master')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/program-applications-workflow.css') }}?v={{ filemtime(public_path('assets/css/program-applications-workflow.css')) }}">
@endsection
@section('content')
@include('incubation.modal')
@include('program.programmodal')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<style>
    .hover-highlight:hover {
        text-decoration: underline;
        color: #0a58ca !important;
        /* Slightly darker blue on hover */
        cursor: pointer;
    }

    .launch-application-modal:hover i {
        color: #0a58ca;
    }
</style>

<style>
    .come-from-modal.right .modal-dialog {
        position: fixed;
        margin: 0;
        top: 0;
        right: -50%;
        width: 50vw;
        max-width: none;
        height: 100%;
        transform: translate3d(0, 0, 0);
        transition: right 0.4s ease-out, opacity 0.3s ease-in-out;
    }

    .come-from-modal.right.fade.show .modal-dialog {
        right: 0;
    }

    .come-from-modal.right .modal-content {
        height: 100%;
        overflow-y: auto;
        border-radius: 0;
    }

    .come-from-modal.right .modal-body {
        padding: 15px 15px 80px;
    }

    /* Optional: hide Bootstrap modal backdrop if you want full view */
    .modal-backdrop {
        opacity: 0.2;
    }
</style>

{{-- message --}}
{!! Toastr::message() !!}
@php // print_r($allDepartments); @endphp
<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid program-application-workspace">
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
                    <div class="program-search-wrap">
                        <label for="searchInput" class="sr-only">Search applications</label>
                        <input type="text" id="searchInput" class="form-control" placeholder="Search applications...">
                        <i class="la la-search" aria-hidden="true"></i>
                    </div>
                </div>
            </div>
        </div>
        @php
        $i = 1;
        $role_name = Auth::user()->role_name;
        @endphp

        @if(!in_array('Incubatees', $userRoles))
        <div class="step-container">
            @if(in_array('Incubatees', $userRoles))
            <div id="buttonIncubatees" class="step-link" data-target="incubatees">
                <a href="#">
                    <div class="upper-triangle"></div>
                    <div class="lower-triangle"></div>
                    <div>Incubatees</div>
                </a>
            </div>
            @else
            <div id="buttonNewApplication" class="step-link" data-target="new_application">
                <a href="#">
                    <div class="upper-triangle"></div>
                    <div class="lower-triangle"></div>
                    <div>Incubation Manager</div>
                </a>
            </div>
            @endif

            <div id="buttonMOMUpload1" class="step-link" data-target="mom_upload1">
                <a href="#mom_upload1">
                    <div class="upper-triangle"></div>
                    <div class="lower-triangle"></div>
                    <div>Legal Team & Agreement</div>
                </a>
            </div>

            <div id="buttonFinalApproval" class="step-link" data-target="final_approval">
                <a href="#final_approval">
                    <div class="upper-triangle"></div>
                    <div class="lower-triangle"></div>
                    <div>Onboarding</div>
                </a>
            </div>
        </div>

        @endif

        <input type="hidden" id="all_departments" value="{{ implode(',', $allDepartments) }}">
        <div class="row">
            <div class="col-md-12">
                <!------------------------------------------------------------------------------------------------------------>
                <div id="new_application" class="table-container fade-in" style="margin-top: 20px; overflow-x: auto; max-width: 100%;">
                    <table class="table table-striped custom-table mb-0" id="incubationDatatable1" style="min-width: 1000px; width: 100%;">
                        <thead style="background-color: #f2f2f2;">
                            <tr>
                                <th>#</th>
                                <th class="text-center">Action</th>
                                <th>Reference #</th>
                                <th>Company/Individual</th>
                                <th>Applied Date</th>
                                <th>Pitch Deck</th>
                                <th>Status</th>
                                <th>Domain</th>
                                <th>Program</th>
                            </tr>
                        </thead>
                      <tbody id="tableBody1">
    @forelse($newApplication as $items)
    @php
   // dd($items);
        $document = getDocumentById($items->startup_id)->first();
        $lastDepartment = collect(explode(',', $items->department))->filter()->last();
        $assignedVertical = $items->vertical_switch_status == '1' ? trim($lastDepartment) : trim($items->department);
        $canAct = in_array('Incubation Manager', $userRoles);
        $canChangeProgram = strtolower(auth()->user()->email ?? '') === 'pradeepk@iitkfirst.com';
        $key = hash('sha256', basename($document->pitch_deck ?? ''));
        $iv = '1234567890abcdef';
        $encryptedFileName = customEncrypt(basename($document->pitch_deck ?? ''), $key, $iv);
        
    @endphp

    <tr class="table-row">
        <td>{{ $loop->iteration }}</td>

        <td class="text-right">
            @if($canAct || $canChangeProgram)
            <div class="dropdown dropdown-action">
                <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown">
                    <i class="fa fa-dot-circle-o text-purple"></i> Actions
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    @if($canAct)
                    @if($items->application_status == 0 && ((isset($items->reason_for_rejection) && $items->equity_revenue_sharing_action == 3) || $items->equity_revenue_sharing_action == 2))
                    <a class="dropdown-item rejectionModal"
                        href="javascript:void(0);"
                        data-toggle="modal"
                        data-target="#rejectionModal"
                        data-application-id="{{ $items->startup_id }}"
                        data-ref-no="{{ $items->incubation_ref_no }}"
                        data-reason="{{ $items->reason_for_rejection }}"
                        data-equity-revenue-sharing="{{ $items->equity_revenue_sharing }}"
                        data-equity-revenue-sharing-action="{{ $items->equity_revenue_sharing_action }}">
                        <i class="fa fa-eye text-primary"></i> Review Startup Response
                    </a>
                    @endif

                    @if(empty($items->department))
                    <a class="dropdown-item assignVertical"
                        data-toggle="modal"
                        data-ref-no="{{ $items->incubation_ref_no }}"
                        data-application-id="{{ $items->startup_id }}"
                        data-all-departments="{{ implode(',', $allDepartments) }}"
                        data-target="#assign_vertical_modal"
                        title="Assign a vertical (domain/sector) to this application">
                        <i class="fa fa-tags text-black"></i> Set Business Vertical
                    </a>
                    @endif

                    @if(!empty($items->department))
                    <a class="dropdown-item action-button switch_vertical"
                        data-toggle="modal"
                        data-id="{{ $items->id }}"
                        data-ref-no="{{ $items->incubation_ref_no }}"
                        data-application-id="{{ $items->startup_id }}"
                        data-all-departments="{{ implode(',', $allDepartments) }}"
                        data-target="#switch_vertical">
                        <i class="fa fa-toggle-on text-black"></i> Switch Vertical
                    </a>
                    @endif
                    @endif

                    @include('program._change_program_action')
                </div>
            </div>
            @else
            <span>N/A</span>
            @endif
        </td>

        <td>
            <a href="{{ url('form/incubation/' . $items->startup_id) }}">
                {{ $items->incubation_ref_no }}
            </a>
        </td>

<!--         <td>{{ $items->startup_name }}</td>
 -->       
        <td> <a class="dropdown-item launch-application-modal"
            data-toggle="modal"
            data-target="#launch-application-modal"
            data-ref-no="{{ $items->incubation_ref_no }}"
            data-application-id="{{ $items->startup_id }}"
            data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($document->pitch_deck) }}"
            style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
            <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a></td>
        <td>{{ $items->apply_date }}</td>

        <td>
            <button type="button" class="btn btn-outline-info view-presentation-file"
                data-presentation-file="{{ $encryptedFileName }}"
                data-pitchdeck="{{ basename($document->pitch_deck ?? '') }}">
                <i class="la la-file-pdf-o"></i> View
            </button>
        </td>

        <td class="align-middle">
            @if(!$items->mom_upload_status && !$items->department)
            <div class="mb-1">
                <span class="badge badge-pill badge-light-success px-3 py-2">
                    <i class="fas fa-file-alt text-success mr-1"></i>
                    Entered
                    <sup class="badge bg-danger text-white ml-2">New Application</sup>
                </span>
            </div>
            @endif

            @if(isset($items->reason_for_rejection) && $items->equity_revenue_sharing_action == 3)
            <div class="mb-1">
                <span class="badge badge-pill badge-light-danger px-3 py-2">
                    <i class="fas fa-times-circle text-danger mr-1"></i>
                    Rejected
                    <sup class="badge bg-dark text-white ml-2">T&C by Startup</sup>
                </span>
            </div>
            @endif

            @if($items->upload_document_status != 1 && $items->application_status == 0 && $items->equity_revenue_sharing_action == 2)
            <div class="mb-1">
               <span class="badge badge-pill badge-light-primary px-3 py-2">
    <i class="fas fa-check-circle text-success mr-1"></i>
    Accepted
    <sup class="badge bg-info text-white ml-2">T&C by Startup</sup>
</span>

            </div>
            @endif

            @if($items->upload_document_status != 1 && $items->application_status == 1 && $items->equity_revenue_sharing_action == 2)
            <div class="mb-1">
                <span class="badge badge-pill badge-light-primary px-3 py-2">
                    <i class="fas fa-upload text-primary mr-1"></i>
                    Pending document upload
                    <sup class="badge bg-info text-white ml-2"> by Startup</sup>
                </span>
            </div>
            @endif

            @if($items->incubationManager_action == 0 && $items->equity_revenue_sharing_action == 1 && $items->application_status == 1)
            <div class="mb-1">
                <span class="badge badge-pill badge-light-warning px-3 py-2">
                    <i class="fas fa-hourglass-half text-warning mr-1"></i>
                    Pending T&C
                    <sup class="badge bg-secondary text-white ml-2">Acceptance</sup>
                </span>
            </div>
            @endif
        </td>

        <td>{{ $items->department ? $items->domain : 'N/A' }}</td>
        <td>{{ $items->program_name }}</td>
    </tr>
    @empty
   
    @endforelse
</tbody>


                    </table>
                    <div id="paginationControls1" class="pagination"></div>
                </div>
<!-- --------------------------------------------------------------------------------------------- -->
               <div id="assign_vertical_modal" class="modal custom-modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form action="{{ route('form/assignvertical_program') }}" id="assign_vertical_form" method="POST" enctype="multipart/form-data" class="modal-content needs-validation" novalidate>
            @csrf

            <div class="modal-header">
                <h5 class="modal-title">Assign Vertical</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>

            <div class="modal-body">
                <input type="hidden" class="modal_ref_no" name="ref_no">
                <input type="hidden" class="application_id" name="application_id">
                <input type="hidden" id="modal_all_departments" value="{{ implode(',', $allDepartments) }}">

                <!-- Vertical Dropdown -->
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Select Vertical:<span class="text-danger">*</span></label>
                    <div class="col-sm-7">
                        <select class="form-control" id="vertical_name" name="vertical_name" required>
                            <option value="">--Select Vertical--</option>
                        </select>
                        <div class="invalid-feedback">Please select a vertical.</div>
                    </div>
                </div>

     @foreach (['equity_value' => 'Equity Sharing (%)', 'revenue' => 'Revenue Sharing (%)'] as $name => $label)
    <div class="form-group row">
        <label class="col-sm-5 col-form-label">{{ $label }}:<span class="text-danger">*</span></label>
        <div class="col-sm-7">
            <input 
                type="number"
                name="{{ $name }}"
                id="{{ $name === 'revenue' ? 'revenueInput' : $name }}"
                class="form-control equity-revenue-input"
                placeholder="{{ $name === 'revenue' ? 'Only 0 is allowed' : 'Enter between 0.1 to 10' }}"
                {{ $name === 'revenue' ? 'min=0 max=0' : 'min=0 max=10 step=0.01' }}
                oninput="{{ $name === 'revenue' ? '' : 'if(this.value > 10) this.value = 0;' }}"
                required>
            <div class="invalid-feedback">
                {{ $name === 'revenue' ? 'Only 0 is allowed.' : 'Allowed range: 0 to 10. Max 2 decimal places.' }}
            </div>
        </div>
    </div>
@endforeach

<script>
// Wait until *everything* (including AJAX modals) is ready
$(document).on('input', '#revenueInput', function () {
    const value = this.value;

    // Only allow 0 or empty
    if (value !== '' && value !== '0') {
        alert("You are only allowed to input 0");
        this.value = ''; // clear wrong input
    }
});
</script>


                <!-- Revenue Years -->
                <!-- <div class="form-group row">
    <label class="col-sm-5 col-form-label">Revenue Years:<span class="text-danger">*</span></label>
    <div class="col-sm-7">
        <input type="number"
            name="revenue_years"
            class="form-control"
            min="0"
            max="20"
            placeholder="e.g. 5"
            required
            oninput="this.value = Math.min(Math.max(this.value, 0), 20);">
        <div class="invalid-feedback">Please enter years between 0 and 20.</div>
    </div>
</div> -->


                <!-- Start Year -->
              <!--   <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Start Year:<span class="text-danger">*</span></label>
                    <div class="col-sm-7">
                        <input type="text"
                            name="start_year"
                            id="start_year"
                            class="form-control"
                            placeholder="e.g. 2024"
                            required
                            maxlength="4"
                            pattern="^(20[0-9]{2}|2100)$"
                            title="Enter a 4-digit year between 2000 and 2100">
                        <div class="invalid-feedback">Enter a valid 4-digit year (2000–2100).</div>
                    </div>
                </div> -->

                <!-- End Year -->
                <!-- <div class="form-group row">
                    <label class="col-sm-5 col-form-label">End Year:<span class="text-danger">*</span></label>
                    <div class="col-sm-7">
                        <input type="text"
                            name="end_year"
                            id="end_year"
                            class="form-control"
                            placeholder="e.g. 2027"
                            required
                            maxlength="4"
                            pattern="^(20[0-9]{2}|2100)$"
                            title="Enter a 4-digit year between 2000 and 2100">
                        <div class="invalid-feedback" id="end_year_feedback">
                            Enter a valid 4-digit year (must be between 2000 and 2100, and ≥ Start Year).
                        </div>
                        <div class="alert alert-warning mt-2 d-none" id="year-error">End Year must be ≥ Start Year and not before 2024.</div>
                    </div>
                </div>
 -->
                <!-- Threshold Amount -->
             <!--    <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Threshold Amount (INR):<span class="text-danger">*</span></label>
                    <div class="col-sm-7">
                        <input type="number" name="threshold_amount" class="form-control" step="0.01" placeholder="e.g. 100000" required>
                        <div class="invalid-feedback">Please enter a valid threshold amount.</div>
                    </div>
                </div> -->
                

                <!-- Mode of Incubation -->
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Mode of Incubation:<span class="text-danger">*</span></label>
                    <div class="col-sm-7">
                        <select name="mode_of_incubation" class="form-control" required>
                            <option value="">--Select--</option>
                            <option value="Physical">Physical</option>
                            <option value="Virtual">Virtual</option>
                        </select>
                        <div class="invalid-feedback">Please select a mode.</div>
                    </div>
                </div>

                <!-- Upload MOM -->
                <div class="form-group row">
                    <label class="col-sm-5 col-form-label">Upload Exec. Minutes <small class="text-danger">*(Max: 2MB)</small></label>
                    <div class="col-sm-7">
                        <input type="file" name="upload_mom" id="upload_mom" class="form-control" accept="application/pdf" required>
                        <small id="message" class="form-text text-danger"></small>
                        <div class="invalid-feedback">Please upload a PDF file (max 2MB).</div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="submit" id="assign_vertical_save" class="btn btn-primary w-100">Save</button>
            </div>
        </form>
    </div>
</div>
<!-- ------------------------------------------------------------------------- -->
<script>
    // File size validation
    document.getElementById('upload_mom').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const fileSizeMB = file.size / (1024 * 1024);
            if (fileSizeMB > 2) {
                document.getElementById('message').textContent = 'File size must not exceed 2 MB.';
                event.target.value = '';
            } else {
                document.getElementById('message').textContent = '';
            }
        }
    });

    // Populate vertical dropdown
    $(document).ready(function () {
        $('#assign_vertical_modal').on('show.bs.modal', function () {
            const departmentsStr = $('#modal_all_departments').val();
            const uniqueDepartments = Array.from(new Set(departmentsStr.split(',')));
            const $selectVertical = $('#vertical_name');
            $selectVertical.empty().append('<option value="">--Select Vertical--</option>');
            uniqueDepartments.forEach(function (dept) {
                if (dept.trim()) {
                    $selectVertical.append($('<option></option>').val(dept).text(dept));
                }
            });
        });

        // Main form validation with custom year logic
        const form = document.getElementById('assign_vertical_form');

        form.addEventListener('submit', function (event) {
            const startYear = parseInt(document.getElementById('start_year').value);
            const endYear = parseInt(document.getElementById('end_year').value);
            const yearErrorBox = document.getElementById('year-error');
            let valid = true;

            // Custom check: end year ≥ start year and end year ≥ 2024
            if (!isNaN(startYear) && !isNaN(endYear)) {
                if (endYear < startYear || endYear < 2024) {
                    valid = false;
                    yearErrorBox.classList.remove('d-none');
                } else {
                    yearErrorBox.classList.add('d-none');
                }
            }

            if (!form.checkValidity() || !valid) {
                event.preventDefault();
                event.stopPropagation();
            } else {
                document.getElementById('assign_vertical_save').disabled = true;
            }

            form.classList.add('was-validated');
        }, false);
    });
</script>


                <!------------------------------------------------------------------------------------------------------------------------------------------------------>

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
                                <th>Program</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody2">
                            @forelse($pendingLegalTeam as $items)
                            @php
                            $document = getDocumentById($items->startup_id);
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

                                @if(in_array('Legal Team', $userRoles) || in_array('Incubation Manager', $userRoles) || in_array('PIC', $userRoles) || strtolower(auth()->user()->email ?? '') === 'pradeepk@iitkfirst.com')

                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                            <i class="fa fa-dot-circle-o text-purple"></i> Actions

                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
 @if((in_array('Legal Team', $userRoles) && ($items->equity_revenue_sharing_action=='2' && $items->upload_document_status=='1' && ($items->document_satisfaction_status=='0' || $items->document_satisfaction_status=='2'))) || ( $items->upload_document_status=='0' && $items->incubatee_action == '1' ))

                                            <a class="dropdown-item action-button" href="{{ url('form/incubation_docReview/' . $items->startup_id) }}">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Doc Review
                                            </a>
                                            @endif
                                            @if($items->unsatifaction_reason == '' && in_array('Vertical Head', $userRoles) && $items->upload_document_status=='1' && $items->equity_revenue_sharing_action != '1' && $items->upload_document_status=='1' && $items->document_satisfaction_status != '1')
                                            <a class="dropdown-item action-button satisfied_prgm" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#satisfied_prgm">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Satisfied
                                            </a>
                                            @endif
                                           
                                            @if((in_array('Legal Team', $userRoles) && $items->document_satisfaction_status == '1' && $items->upload_document_status == '1' && $items->mou_upload_status == '0'))

                                            <a class="dropdown-item action-button uploadprogram_mou" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#uploadprogram_mou">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Upload Agreement
                                            </a>
                                            @endif
                                            @if(in_array('Incubation Manager', $userRoles))
                                            <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Switch Vertical
                                            </a>
                                            @endif

                                            @if((in_array('Vertical Head', $userRoles) && in_array('Legal Team', $userRoles)) || in_array('Legal Team', $userRoles))
                                            @if(($items->l3_action == '1' && $items->equity_revenue_sharing_action == '0') || ($items->l3_action == '1' && $items->equity_revenue_sharing_action == '1') || ($items->l3_action == '1' && $items->equity_revenue_sharing_action == '2' && $items->upload_document_status=='0') )
                                            <span>N/A</span>
                                            @endif
                                             @endif

                                            @include('program._change_program_action')

                                        </div>
                                    </div>
                                </td>
                                @else
                                <td><span>N/A</span></td>
                                @endif
                                 @php
                                    $document = getDocumentById($items->startup_id);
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
<!--                                 <td>{{ $items->startup_name }}</td>
 -->                               
                          <td>   <a class="dropdown-item launch-application-modal"
                                        data-toggle="modal"
                                        data-target="#launch-application-modal"
                                        data-ref-no="{{ $items->incubation_ref_no }}"
                                        data-application-id="{{ $items->startup_id }}"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"
                                        style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a></td>
                                <td>{{ $items->apply_date }}</td>
                                <td>

                                   


                                    <button type="button" class="btn btn-outline-info view-presentation-file" data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}">
                                        <i class="la la-file-pdf-o"></i> View</button>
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
                              
                                @elseif( $items->upload_document_status == '1' && $items->document_satisfaction_status != '1')
                                <td>
                                    <span style="color: green;">Pending<sup class="badge bg-inverse-danger">Doc-Review</sup></span><br>
                                    Doc Uploaded by Startup: Yes
                                </td>
                                @else
                                <td> <span style="color: green;">Approved<sup class="badge bg-inverse-success">Documents</sup></span></td>
                                @endif

                                <td>{{ $assignedVertical }}</td>


                                <td>{{ $items->program_name }}</td>

                            </tr>
                            @empty

                            @endforelse
                        </tbody>
                    </table>
                    <div id="paginationControls2" class="pagination"></div>
                </div>

                <!----------------------------------------------------------------------------------------------------------------------------->
                <div id="final_approval" class="table-container fade-in" style="margin-top: 20px; overflow-x: auto; max-width: 100%;">

                    <table class="table table-striped custom-table mb-0" id="finalApprovalTable" style="min-width: 600px; width: 100%;">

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
                                <th>Program</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody3">
                            @forelse ($pendingForFinalProcess as $items)
                            @php
                            // print_r( $items);
                            $document = getDocumentById($items->startup_id);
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
                                @if(in_array('Incubation Manager', $userRoles) || strtolower(auth()->user()->email ?? '') === 'pradeepk@iitkfirst.com')

                                <td class="text-right">
                                    <div class="dropdown-item dropdown-action">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                            <i class="fa fa-dot-circle-o text-purple"></i> Actions

                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            @if(in_array('Incubation Manager', $userRoles))
                                            <a class="dropdown-item action-button incbncertificate" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-target="#incbncertificate">
                                                <i class="fa fa-toggle-on" style="color: black;"></i> Approve Application
                                            </a>
                                            @endif
                                            @include('program._change_program_action')
                                        </div>
                                    </div>
                                </td>
                                @else

                                <td><span>N/A</span></td>
                                @endif
                                 @php
                                    $document = getDocumentById($items->startup_id);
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
                                <td> <a class="dropdown-item launch-application-modal"
                                        data-toggle="modal"
                                        data-target="#launch-application-modal"
                                        data-ref-no="{{ $items->incubation_ref_no }}"
                                        data-application-id="{{ $items->startup_id }}"
                                        data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"
                                        style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a></td>
                                <td>{{ $items->apply_date }}</td>
                                <td>
                                   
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
                                    <span style="color: green;">Pending<sup class="badge bg-inverse-danger">Onboarding Action</sup></span>
                                </td>
                                @elseif($items->l3_final_action == 2)
                                <td>
                                    <span style="color: red;">Rejected</span>
                                </td>
                                @endif
                                <td>{{ $assignedVertical  }}</td>
                                <td>{{ $items->program_name }}</td>
                            </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                    <div id="paginationControls3" class="pagination"></div>
                </div>
            </div>
            <!------------------------------------------------------------------------------------------------------------------------------------------->
        </div>
    </div>
    <!-- /Page Content -->
</div>
</div>

<!-- /Page Wrapper -->
<div class="modal fade" id="uniqueFileModal" tabindex="-1" role="dialog" aria-labelledby="uniqueFileModalLabel" aria-hidden="true">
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
</div>

<!-- Spinner Overlay -->
<div id="pdf-loading-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255, 255, 255, 0.9); z-index: 9999;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: #343a40;">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
            <!--<span class="visually-hidden">Loading ...</span>-->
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const userRoles = @json($userRoles);
        const userId = @json(auth()->id() ?? 'guest'); // unique per user, or "guest"
        const searchInput = document.getElementById('searchInput');
        const rowsPerPage = 10;

        const tableIds = ['incubationDatatable1', 'momUploadTable1', 'finalApprovalTable'];
        const tables = {};
        const tableData = {};

        // Initialize DataTables
        tableIds.forEach(id => {
            if (document.getElementById(id)) {
                tables[id] = $(`#${id}`).DataTable({
                    paging: false,
                    dom: 'Bfrtip',
                    buttons: ['excel', 'pdf', 'print']
                });
            }
        });

        $('.dataTables_filter').hide();

        function hideAllTables() {
            document.querySelectorAll('.table-container').forEach(el => el.style.display = 'none');
        }

        function deactivateAllButtons() {
            document.querySelectorAll('.step-link').forEach(btn => {
                btn.classList.remove('active');
            });
        }

        function setActiveTable(target) {
            hideAllTables();
            deactivateAllButtons();

            const tableEl = document.getElementById(target);
            if (tableEl) tableEl.style.display = 'block';

            const button = document.querySelector(`.step-link[data-target="${target}"]`);
            if (button) {
                button.classList.add('active');
            }

            // Save active tab per user
            localStorage.setItem('activeTab_' + userId, target);
        }

        // Button click
        document.querySelectorAll('.step-link').forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-target');
                setActiveTable(target);
            });
        });

        // Search across all tables
        $('#searchInput').on('keyup', function() {
            const term = this.value;
            let found = false;

            tableIds.forEach((id, index) => {
                const table = tables[id];
                table.search(term).draw();

                if (table.rows({ filter: 'applied' }).count()) {
                    if (!found) {
                        setActiveTable(document.querySelectorAll('.step-link')[index].dataset.target);
                        found = true;
                    }
                }
            });

            if (!found) deactivateAllButtons();
        });

        // Restore last active tab OR set default
        const savedTab = localStorage.getItem('activeTab_' + userId);

        let defaultTable = 'new_application'; // fallback

        if ((userRoles.includes("Legal Team") && userRoles.includes("Vertical Head")) || userRoles.includes("Legal Team")) {
            defaultTable = 'mom_upload1';
        }

        if (savedTab && document.getElementById(savedTab)) {
            setActiveTable(savedTab);
        } else {
            setActiveTable(defaultTable);
        }

        // ✅ Clear localStorage on logout
        $('#logoutBtn').on('click', function() {
            localStorage.removeItem('activeTab_' + userId);
        });

        // Rest of your modal + pagination code unchanged ...
    });
</script>



<script>
    var userRoles = @json($userRoles);
    $(document).ready(function() {
        // Function to handle the setting of modal fields
        function setModalFields1(button) {
            var refNo = $(button).data('ref-no');
            var appId = $(button).data('application-id');
            var equity_revenue_sharing = $(button).data('equity-revenue-sharing');
            var targetModal = $(button).data('target');
        //     alert('-----------'+targetModal+equity_revenue_sharing);
            // Retrieve and parse the feedback JSON
            var feedbackJson = $(button).data('application-feedback');
            var feedbackData = feedbackJson ? JSON.parse(feedbackJson) : {};
            // Set the refNo and appId in the hidden input fields in the target modal
            $(targetModal).find('.modal_ref_no').val(refNo);
            $(targetModal).find('.application_id').val(appId);
             var presentationFileName = $(button).data('presentation-file');
            var pitchdeck = $(button).data('pitchdeck');
            var ajaxUrl = window.location.origin + '{{ route('viewForCompanyDetails', [], false) }}';
             var allDepartments = $('#all_departments').val();
            //alert(allDepartments);
            $('#modal_all_departments').val(allDepartments);

          if (allDepartments) {
    var departmentsArray = allDepartments.split(',');

    // ⭐ FIX: Remove old options first
    $('#vertical_name, #vertical_name1')
        .empty()
        .append('<option value="">Select Vertical</option>');

    $.each(departmentsArray, function (_, value) {
        $('#vertical_name, #vertical_name1').append($('<option>', {
            value: value.trim(),
            text: value.trim()
        }));
    });
}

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
                 //   alert("---"+response);
console.log("pitch_deck:", response);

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
console.log("pitch_deck:", response);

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
            //  if (userRoles.includes('Incubatees') || userRoles.includes('PIC')) {
               var equityRevenueArray = equity_revenue_sharing.split(',');

$('#equity-info').text(equityRevenueArray[0].trim());
$('#revenue-info').text(equityRevenueArray[1].trim());

          //   } 

            // Clear the current dropdown options except the first one
            $(targetModal).find('.vertical_name').find('option:not(:first)').remove();

            // Populate the dropdown with the allDepartments values
           /*  var allDepartments = $('#all_departments').val();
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
            } */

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
            setModalFields1(this);
        });

        $('#assign_vertical_form').submit(function() {
            $('#assign_vertical_save').attr('disabled', true);
        }); 
    });
</script>

@endsection
