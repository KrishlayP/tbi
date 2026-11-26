@extends('layouts.master')
@section('content')
@include('incubation.modal')
<button type="button" class="btn btn-primary" id="loadModal">
    Open Modal
</button>
<div id="modalContainer"></div>
<script>
    document.getElementById('loadModal').addEventListener('click', function() {
        fetch('/load-incubation-modal')
            .then(response => response.text())
            .then(html => {
                document.getElementById('modalContainer').innerHTML = html;
                $('#myModal').modal('show');
            })
            .catch(error => console.error('Error loading modal:', error));
    });
</script>
<style>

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

<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid">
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
                <div class="col-md-9" style="text-align: right;">
                    <div class="col-md-6 text-md-right">
                        @if($isUser == 1 && $firstItem != null && $firstItem->l3_action == 1 && $firstItem->upload_document_status == 0 && $firstItem->application_status == 1 && $firstItem->document_satisfaction_status == 0)
                        <a id="downloadBtn" href="{{ url('storage/uploads/incubationApplication/AGREEMENT_FORMS.zip') }}" class="btn btn-primary" title="Please Fill and Upload PDF Documents">Download Agreement Forms</a>
                        @endif
                    </div>
                </div>
            </div>  
        </div>

    <!-- Search input -->
    <div class="form-group" style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: 20px;">
        <label style="margin-bottom: 0; font-weight: bold; margin-right: 10px; font-size: 1rem; color: #333;">Search:</label>
        <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search ..."  style=" width: 220px; border-radius: 5px; border: 1px solid #007bff; padding: 8px; font-size: 0.9rem; transition: border-color 0.3s;"onfocus="this.style.borderColor='#0056b3';" onblur="this.style.borderColor='#007bff';">
    </div>
        
    @if(!in_array('Incubatees', $userRoles))

<style>
    .step-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 5px; /* Add gap for spacing between items */
        width: 100%;
        height: auto; /* Allow dynamic height */
    }

        <style>
            .step-container {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                gap: 5px;
                /* Add gap for spacing between items */
                width: 100%;
                height: auto;
                /* Allow dynamic height */
            }

            .step-link {
                flex: 1 1 10%;
                /* Allows each step to scale */
                text-align: center;
                line-height: 30px;
                height: 30px;
                position: relative;
                margin: 5px 0;
                /* Vertical margin for better spacing on wrap */
                transition: all 0.8s;
                overflow: hidden;
                min-width: 100px;
                /* Set a minimum width for each step */
            }

            .step-link a {
                text-decoration: none;
                color: inherit;
                display: block;
                height: 100%;
                position: relative;
                z-index: 1;
            }

            .upper-triangle,
            .lower-triangle {
                position: absolute;
                width: 100%;
                background: rgba(0, 0, 0, 0.2);
                transition: all 0.8s;
                z-index: -1;
            }

            .upper-triangle {
                height: 50%;
                top: 0;
                transform: skew(45deg);
            }

            .lower-triangle {
                height: 50%;
                top: 50%;
                transform: skew(-45deg);
            }

            /* Responsive styles */
            @media (max-width: 992px) {
                .step-link {
                    flex: 1 1 20%;
                    /* Adjusts each step to take more width on medium screens */
                    line-height: 26px;
                    font-size: 12px;
                }
            }

    .step-link a {
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
        position: relative;
        z-index: 1;
    }

    .upper-triangle,
    .lower-triangle {
        position: absolute;
        width: 100%;
        background: rgba(0, 0, 0, 0.2);
        transition: all 0.8s;
        z-index: -1;
    }

    .upper-triangle {
        height: 50%;
        top: 0;
        transform: skew(45deg);
    }

    .lower-triangle {
        height: 50%;
        top: 50%;
        transform: skew(-45deg);
    }

    /* Responsive styles */
    @media (max-width: 992px) {
        .step-link {
            flex: 1 1 20%; /* Adjusts each step to take more width on medium screens */
            line-height: 26px;
            font-size: 12px;
        }
    }

    @media (max-width: 768px) {
        .step-link {
            flex: 1 1 45%; /* Each item takes 45% width on smaller screens */
            line-height: 24px;
            font-size: 12px;
        }
    }

    @media (max-width: 576px) {
        .step-link {
            flex: 1 1 100%; /* Each item takes full width on mobile */
            line-height: 20px;
            font-size: 10px;
        }
    }
</style>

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
                <div>New Application</div>
            </a>
        </div>
    @endif

    <!-- Remaining items with similar structure -->
    <div id="buttonPortfolioManager" class="step-link" data-target="portfolio_manager">
        <a href="#portfolio_manager">
            <div class="upper-triangle"></div>
            <div class="lower-triangle"></div>
            <div>Portfolio Manager</div>
        </a>
    </div>

    <div id="buttonVerticalHead" class="step-link" data-target="vertical_head">
        <a href="#vertical_head">
            <div class="upper-triangle"></div>
            <div class="lower-triangle"></div>
            <div>Vertical Head</div>
        </a>
    </div>

    <div id="buttonPIC" class="step-link" data-target="pic_table">
        <a href="#pic_table">
            <div class="upper-triangle"></div>
            <div class="lower-triangle"></div>
            <div>PIC</div>
        </a>
    </div>

    <div id="buttonMOMUpload1" class="step-link" data-target="mom_upload1">
        <a href="#mom_upload1">
            <div class="upper-triangle"></div>
            <div class="lower-triangle"></div>
            <div>Legal Team</div>
        </a>
    </div>

    <div id="buttonMOMUpload" class="step-link" data-target="mom_upload">
        <a href="#mom_upload">
            <div class="upper-triangle"></div>
            <div class="lower-triangle"></div>
            <div>MOM</div>
        </a>
    </div>

    <div id="buttonMOUUpload" class="step-link" data-target="mou_upload">
        <a href="#mou_upload">
            <div class="upper-triangle"></div>
            <div class="lower-triangle"></div>
            <div>Agreement</div>
        </a>
    </div>

    <div id="buttonFinalApproval" class="step-link" data-target="final_approval">
        <a href="#final_approval">
            <div class="upper-triangle"></div>
            <div class="lower-triangle"></div>
            <div>Final Action</div>
        </a>
    </div>
</div>

        @endif

        <input type="hidden" id="all_departments" value="{{ implode(',', $allDepartments) }}">
        <div class="row">
            <div class="col-md-12">
        <div id="new_application" class="table-container fade-in" style="margin-top: 20px; overflow-x: auto; max-width: 100%;">
        <table class="table table-striped custom-table mb-0" id="incubationDatatable1" style="min-width: 1000px; width: 100%;">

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
                @php $document = getDocumentById($items->startup_id); $pitchDeck = $document->first(); @endphp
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
                                    <i class="fa fa-toggle-on" style="color: black;"></i> Assign Vertical
                                </a>
                                <a class="dropdown-item action-button not_applicable" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#not_applicable">
                                    <i class="fa fa-toggle-on" style="color: black;"></i> Reject Application
                                </a>
                                @endif
                            </div>
                        </div>
                    </td>
                    @else
                    <td>N/A</td>
                    @endif
                    <td>
                        <a href="{{ url('form/incubation/' . $items->startup_id) }}">
                            {{ $items->incubation_ref_no }}
                        </a>
                    </td>
                    <td>{{ $items->startup_name }}</td>
                    <td>{{ $items->apply_date }}</td>
                    <td>
                        @if (!empty($pitchDeck->pitch_deck))
                     <!--   <a href="#" class="btn btn-outline-info view-file" 
                           data-toggle="modal" 
                           data-target="#uniqueFileModal" 
                           data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                           <i class="la la-file-pdf-o"></i> View
                        </a>  -->
                        @php 
                            $document = getDocumentById($items->startup_id); 
                            $pitchDeck = $document->first();
                            
                            // Generate a random key from the pitch deck file name
                            $key = hash('sha256', basename($pitchDeck->pitch_deck)); // Generates a 64-character hash from the filename
                            $iv = '1234567890abcdef'; // You can still use a static IV or generate it randomly

                            // Encrypt the pitch deck file name
                            $encryptedFileName = customEncrypt(basename($pitchDeck->pitch_deck), $key, $iv);
                        @endphp
                        <!-- Blade Button with Encrypted File Name -->
                        <button type="button" class="btn btn-outline-info view-presentation-file" data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"><i class="la la-file-pdf-o"></i> View </button>
                        @endif
                    </td>
                    <td>
                        <span style="color: green;">Entered<sup class="badge bg-inverse-danger">new application</sup></span>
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
                                        <iframe id="pdfViewer" src="" width="100%" height="500px"
                                            style="border: none;"></iframe>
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
    <div id="paginationControls" class="pagination"></div>
</div>
            
<div id="portfolio_manager" class="table-container fade-in" style="margin-top: 20px; overflow-x: auto; max-width: 100%;">
    <table class="table table-striped custom-table mb-0" id="portfolioManagerTable" style="min-width: 1000px; width: 100%;">
        <thead>
            <tr style="background-color: #f2f2f2;">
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
            $document = getDocumentById($items->startup_id);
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
                <td>{{ $loop->iteration }}</td>
                <td class="text-right">
                    <div class="dropdown dropdown-action">
                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                            <i class="fa fa-dot-circle-o text-purple"></i> Actions 
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                        @if($department == $assignedVertical)

                            <!--  <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                <i class="fa fa-toggle-on" style="color: black;"></i> Switch Vertical
                            </a> -->
                            <a class="dropdown-item action-button rateApplication" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#rateApplication">
                                <i class="fa fa-toggle-on" style="color: black;"></i> Rate Application
                            </a>
                            @else
                             @if(in_array('Incubation Manager', $userRoles))
                                <a class="dropdown-item action-button reject_after_eec" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#reject_after_eec">
                                <i class="fa fa-toggle-on" style="color: black;"></i> Reject Application </a>
                                  <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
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
                <td>{{ $items->startup_name }}</td>
                <td>{{ $items->apply_date }}</td>
                <td>
                  <!--   <a href="#" class="btn btn-outline-info view-file" data-toggle="modal" data-target="#uniqueFileModal" data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                        <i class="la la-file-pdf-o"></i> View
                    </a> --> 
                    @php 
                        $document = getDocumentById($items->startup_id); 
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
                <td><span style="color: green;">Pending<sup class="badge bg-inverse-danger">Feedback</sup></span></td>
                <td>{{ $assignedVertical }}</td>
                <td>Switch Vertical / Rate Application</td>
            </tr>
            @empty
         
            @endforelse
        </tbody>
    </table>
    <div id="paginationControls2" class="pagination"></div>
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
                            $document = getDocumentById($items->startup_id);
                            $pitchDeck = $document->first();
                            // Determine assigned vertical based on the vertical switch status
                            $assignedVertical = $items->vertical_switch_status == '1' ? $lastDepartment : $items->department;
                            @endphp
                            <tr class="table-row">
                                <td>{{ $loop->iteration }}</td>
                                @if(in_array('Vertical Head', $userRoles))
                                    <td class="text-right">
                                        @if($department == $assignedVertical)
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
                                              <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                <i class="fa fa-toggle-on" style="color: black;"></i> Switch Vertical
                            </a>
                                            </div>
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
                                        style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
                                        <i class="fas fa-comment-dots mr-2" style="color: #0d6efd;"></i>
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a>
                                </td>
                                <td>{{ $items->apply_date  }}</td>
                                <td>
                             <!--    <a href="#" class="btn btn-outline-info view-file" 
                                    data-toggle="modal" 
                                    data-target="#uniqueFileModal" 
                                    data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                                    <i class="la la-file-pdf-o"></i> View
                                    </a> -->
                                    @php 
                                        $document = getDocumentById($items->startup_id); 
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
                    <div id="paginationControls3" class="pagination"></div>
                </div>
 
                <!-- override feedback ajx -->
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

                                        <!-- Profitability -->
                                        <div class="form-group row">
                                            <div class="col-sm-8">
                                                <label class="col-form-label">{{ $label[0] }}:<small style="color: red;"> *</small></label>
                                                <br>
                                                <small>Is there evidence of adequate profitability?</small>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number" name="rating9" class="form-control" onkeypress="return event.charCode >= 48 && event.charCode <= 57" oninput="if(this.value > 10) this.value = '1';" min="1" max="10" required>
                                            </div>
                                        </div>

                                        <!-- Scalability -->
                                        <div class="form-group row">
                                            <div class="col-sm-8">
                                                <label for="rating10" class="col-form-label">Scalability:<small style="color: red;"> *</small></label>
                                                <br>
                                                <small>Is there evidence of strategies and potential for future growth?</small>
                                            </div>
                                            <div class="col-sm-4">
                                                <input type="number" name="rating10" class="form-control" onkeypress="return event.charCode >= 48 && event.charCode <= 57" oninput="if(this.value > 10) this.value = '1';" min="1" max="10" required>
                                            </div>
                                        </div>
                                        <hr>

                                        <div class="form-group row">
                                            <label for="feedback" class="col-sm-4 col-form-label">Feedback:<small style="color: red;"> *</small></label>
                                            <div class="col-sm-8">
                                                <textarea id="feedbackCount" name="feedback" class="form-control" maxlength="200" required></textarea>
                                                <div id="feedbackCharCount">0 / 200 characters</div>

                                                <script>
                                                    const textarea = document.getElementById('feedbackCount');
                                                    const charCountDisplay = document.getElementById('feedbackCharCount');
                                                    const maxLength = textarea.getAttribute('maxlength');

                                                    // Function to update character count
                                                    function updateFCharCount() {
                                                        const currentLength = textarea.value.length;
                                                        charCountDisplay.textContent = `${currentLength} / ${maxLength} characters`;
                                                    }

                                                    // Event listener for input event
                                                    textarea.addEventListener('input', updateFCharCount);

                                                    // Initial count update
                                                    updateFCharCount();
                                                </script>
                                            </div>
                                        </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary submit-btn" data-dismiss="modal">Cancel</button>
                                <input type="submit" class="btn btn-success submit-btn" id="override_submit" value="Submit">
                                </form>
                                <script>
                                    document.getElementById('override_form').addEventListener('submit', function(event) {

                                        document.getElementById('override_submit').setAttribute('disabled', 'true');
                                    });
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- override feedback ajx -->
                <script>
                    $(document).ready(function() {
                        // Function to handle file viewing
                        $('.overridefeedback').on('click', function(e) {
                            e.preventDefault();
                            var applicationId = $(this).data('application-id');
                            
                            // Construct the AJAX URL directly
                            var url = '/override-feedback/' + applicationId;

                            // Perform the AJAX request
                            $.ajax({
                                url: url,
                                method: 'GET',

                                success: function(response) {
                                    // Check if there's an error in the response
                                    if (response.error) {
                                        alert('Error: ' + response.error);
                                        return;
                                    }

                                    // Assuming response contains feedback data
                                    var feedbackData = response; // JSON object with feedback data

                                    // Assign feedback values to input fields
                                    $('input[name="rating1"]').val(feedbackData.feedback1);
                                    $('input[name="rating2"]').val(feedbackData.feedback2);
                                    $('input[name="rating3"]').val(feedbackData.feedback3);
                                    $('input[name="rating4"]').val(feedbackData.feedback4);
                                    $('input[name="rating5"]').val(feedbackData.feedback5);
                                    $('input[name="rating6"]').val(feedbackData.feedback6);
                                    $('input[name="rating7"]').val(feedbackData.feedback7);
                                    $('input[name="rating8"]').val(feedbackData.feedback8);
                                    $('input[name="rating9"]').val(feedbackData.feedback9);
                                    $('input[name="rating10"]').val(feedbackData.feedback10);

                                    $('textarea[name="feedback"]').val(feedbackData.comment);

                                    // Open the modal if it's not already open
                                    $('#overridefeedback').modal('show');
                                },
                                error: function(xhr, status, error) {
                                    // Handle error
                                    alert('AJAX request error: ' + error);
                                    // Optionally show error message
                                }
                            });
                        });
                    });
                </script>
    
    <div id="pic_table" class="table-container fade-in" style="margin-top: 20px; overflow-x: auto; max-width: 100%;">
                                    
    <table class="table table-striped custom-table mb-0" id="picTable" style="min-width: 1000px; width: 100%;">
                           
        <thead>
            <tr style="background-color: #f2f2f2;">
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
        <tbody id="tableBody4">
            @forelse ($pendingPIC as $items)
            @php
            $document = getDocumentById($items->startup_id);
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
                <td>{{ $loop->iteration }}</td>
                @if(in_array('PIC', $userRoles))
                <td class="text-right">
                    <div class="dropdown dropdown-action">
                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                            <i class="fa fa-dot-circle-o text-purple"></i> Actions
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            @if($items->feedback_override_status=='1')
                            <a class="dropdown-item action-button overridefeedback" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->startup_id }}" data-application-feedback="" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#overridefeedback">
                                <i class="fa fa-toggle-on" style="color: black;"></i> Feedback
                            </a>
                            @endif
                            @if (in_array($items->equity_revenue_sharing_action, [0, 3]))
                            <a class="dropdown-item action-button equity_sharing" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#equity_sharing">
                                <i class="fa fa-toggle-on" style="color: black;"></i> Approve Application
                            </a>
                            @endif
                            @if( $items->equity_revenue_sharing_action == '2')
                            <a class="dropdown-item action-button application_approve" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#application_approve">
                                <i class="fa fa-toggle-on" style="color: black;"></i> Application Approve
                            </a>
                            @endif
                            @if(in_array('Incubation Manager', $userRoles))
                            <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                <i class="fa fa-toggle-on" style="color: black;"></i> Switch Vertical
                            </a>
                            @endif
                            <a class="dropdown-item action-button application_reject" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#application_reject">
                                <i class="fa fa-toggle-on" style="color: black;"></i> Application Reject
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
                <td>{{ $items->startup_name }}</td>
                <td>{{ $items->apply_date }}</td>
                <td>
                 <!--    <a href="#" class="btn btn-outline-info view-file" data-toggle="modal" data-target="#uniqueFileModal" data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                        <i class="la la-file-pdf-o"></i> View
                    </a>  -->
                    @php 
                                        $document = getDocumentById($items->startup_id); 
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
    <div id="paginationControls4" class="pagination"></div>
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
                                                @if($items->unsatifaction_reason == '' && in_array('Vertical Head', $userRoles) && $items->upload_document_status=='1'  && $items->equity_revenue_sharing_action != '1' && $items->upload_document_status=='1')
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
                                                <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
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
                                    <td>{{ $items->startup_name }}</td>
                                    <td>{{ $items->apply_date }}</td>
                                    <td>
                                   <!--  <a href="#" class="btn btn-outline-info view-file" 
                                    data-toggle="modal" 
                                    data-target="#uniqueFileModal" 
                                    data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                                    <i class="la la-file-pdf-o"></i> View
                                    </a>  -->
                                    @php 
                                        $document = getDocumentById($items->startup_id); 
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
                    <div id="paginationControls5" class="pagination"></div>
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
                                                    <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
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
                                <td>{{ $items->startup_name }}</td>
                                <td>{{ $items->apply_date }}</td>
                                <td>
                               <!--  <a href="#" class="btn btn-outline-info view-file" 
                                    data-toggle="modal" 
                                    data-target="#uniqueFileModal" 
                                    data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                                    <i class="la la-file-pdf-o"></i> View
                                </a> --> 
                                @php 
                                        $document = getDocumentById($items->startup_id); 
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
                    <div id="paginationControls6" class="pagination"></div>
                </div>
         
                <!-- 7,8 -->
                <div id="mou_upload" class="table-container fade-in" style="margin-top: 20px; overflow-x: hidden; max-width: 100%;">
    <table class="table table-striped custom-table mb-0" id="mouUploadTable" style="min-width: 600px; width: 100%;">
        <thead>
            <tr style="background-color: #f2f2f2;">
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
                            <a class="dropdown-item action-button switch_vertical" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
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
                <td>{{ $items->startup_name }}</td>
                <td>{{ $items->apply_date }}</td>
                <td>
              <!--   <a href="#" class="btn btn-outline-info view-file" 
                        data-toggle="modal" 
                        data-target="#uniqueFileModal" 
                        data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                        <i class="la la-file-pdf-o"></i> View
                </a> --> 
                @php 
                                        $document = getDocumentById($items->startup_id); 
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
                                @if(in_array('PIC', $userRoles))

                                <td class="text-right">
                                    <div class="dropdown dropdown-action">
                                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#" data-toggle="dropdown" aria-expanded="false" id="action_button">
                                                                                                <i class="fa fa-dot-circle-o text-purple"></i> Actions
                                
                                                                                            </a>        <div class="dropdown-menu dropdown-menu-right">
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
                                <td>{{ $items->startup_name }}</td>
                                <td>{{ $items->apply_date }}</td>
                                <td>
                           <!--     <a href="#" class="btn btn-outline-info view-file" 
                                    data-toggle="modal" 
                                    data-target="#uniqueFileModal" 
                                    data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                                    <i class="la la-file-pdf-o"></i> View
                                    </a>  -->
                                    @php 
                                        $document = getDocumentById($items->startup_id); 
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
 -->        </div>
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
            url: '/view-document',  // Adjust the URL to match the POST route
            method: 'POST',  // Use POST method
            data: {
                presentation_file_name: presentationFileName,
                pitchdeck: pitchdeck,
                _token: '{{ csrf_token() }}'  // CSRF token for Laravel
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
    var successMessage = {!! json_encode(session('success_message')) !!};
    console.log('Success Message:', successMessage); // Output to console
    Swal.fire({
        icon: 'success'
        , title: 'Success'
        , text: successMessage || 'Success!',
        confirmButtonText: 'OK'
    });
 
</script>
@endif
 
@if(session('error_message'))
<script>
    var errorMessage = {!! json_encode(session('error_message')) !!};
    console.log('Error Message:', errorMessage); // Output to console
    Swal.fire({
        icon: 'error'
        , title: 'Error'
        , text: errorMessage || 'An error occurred.'
        , confirmButtonText: 'OK'
    });
 
</script>
@endif
 
@if(session('warning_message'))
<script>
    var warningMessage = {!! json_encode(session('warning_message')) !!};
    console.log('Warning Message:', warningMessage); // Output to console
    Swal.fire({
        icon: 'warning'
        , title: 'Warning'
        , text: warningMessage || 'An error occurred.'
        , confirmButtonText: 'OK'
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
        // Function to handle the setting of modal fields
        function setModalFields(button) {
            var refNo = $(button).data('ref-no');
            var appId = $(button).data('application-id');
            var equity_revenue_sharing = $(button).data('equity_revenue_sharing');
            var targetModal = $(button).data('target');

            // Retrieve and parse the feedback JSON
            var feedbackJson = $(button).data('application-feedback');
            var feedbackData = feedbackJson ? JSON.parse(feedbackJson) : {};
            // Set the refNo and appId in the hidden input fields in the target modal
            $(targetModal).find('.modal_ref_no').val(refNo);
            $(targetModal).find('.application_id').val(appId);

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

        $('#assign_vertical_form').submit(function() {
            $('#assign_vertical_save').attr('disabled', true);
        });
    });
</script>

<script>
$(document).ready(function() {
    // Initialize all DataTables
    var table1 = $('#incubationDatatable1').DataTable({
        "paging": false,      
        dom: 'Bfrtip', // Add the buttons control panel (B) above the table
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Excel',
                title: 'Incubation Data'
            },
            {
                extend: 'pdfHtml5',
                text: 'PDF',
                title: 'Incubation Data'
            },
            {
                extend: 'print',
                text: 'Print',
                title: 'Incubation Data'
            }
        ]
    });
    var table2 = $('#portfolioManagerTable').DataTable({
        "paging": false,
        dom: 'Bfrtip', // Add the buttons control panel (B) above the table
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Excel',
                title: 'Incubation Data'
            },
            {
                extend: 'pdfHtml5',
                text: 'PDF',
                title: 'Incubation Data'
            },
            {
                extend: 'print',
                text: 'Print',
                title: 'Incubation Data'
            }
        ]
    });
    var table3 = $('#verticalHeadTable').DataTable({
        "paging": false,
        dom: 'Bfrtip', // Add the buttons control panel (B) above the table
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Excel',
                title: 'Incubation Data'
            },
            {
                extend: 'pdfHtml5',
                text: 'PDF',
                title: 'Incubation Data'
            },
            {
                extend: 'print',
                text: 'Print',
                title: 'Incubation Data'
            }
        ]
    });
    var table4 = $('#picTable').DataTable({
        "paging": false,  // Disable pagination
      //  "dom": 't',       // 't' means table only, hides other elements like filter, print, export buttons
       // "buttons": []     // Removes buttons like print, pdf, excel
        dom: 'Bfrtip', // Add the buttons control panel (B) above the table
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Excel',
                title: 'Incubation Data'
            },
            {
                extend: 'pdfHtml5',
                text: 'PDF',
                title: 'Incubation Data'
            },
            {
                extend: 'print',
                text: 'Print',
                title: 'Incubation Data'
            }
        ]
    });
    var table5 = $('#momUploadTable1').DataTable({
        "paging": false,
        dom: 'Bfrtip', // Add the buttons control panel (B) above the table
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Excel',
                title: 'Incubation Data'
            },
            {
                extend: 'pdfHtml5',
                text: 'PDF',
                title: 'Incubation Data'
            },
            {
                extend: 'print',
                text: 'Print',
                title: 'Incubation Data'
            }
        ]
    });
    var table6 = $('#momUploadTable').DataTable({
        "paging": false,
        dom: 'Bfrtip', // Add the buttons control panel (B) above the table
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Excel',
                title: 'Incubation Data'
            },
            {
                extend: 'pdfHtml5',
                text: 'PDF',
                title: 'Incubation Data'
            },
            {
                extend: 'print',
                text: 'Print',
                title: 'Incubation Data'
            }
        ]
    });
    var table7 = $('#mouUploadTable').DataTable({
        "paging": false,
        dom: 'Bfrtip', // Add the buttons control panel (B) above the table
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Excel',
                title: 'Incubation Data'
            },
            {
                extend: 'pdfHtml5',
                text: 'PDF',
                title: 'Incubation Data'
            },
            {
                extend: 'print',
                text: 'Print',
                title: 'Incubation Data'
            }
        ]
    });
    var table8 = $('#finalApprovalTable').DataTable({
        "paging": false,
        dom: 'Bfrtip', // Add the buttons control panel (B) above the table
        buttons: [
            {
                extend: 'excelHtml5',
                text: 'Excel',
                title: 'Incubation Data'
            },
            {
                extend: 'pdfHtml5',
                text: 'PDF',
                title: 'Incubation Data'
            },
            {
                extend: 'print',
                text: 'Print',
                title: 'Incubation Data'
            }
        ]
    });

    // Hide DataTable filter elements
    $('.dataTables_filter').hide();

    // Array of all DataTables
    var tables = [table1, table2, table3, table4, table5,table6,table7,table8]; 

    // Function to hide all tables
    function hideAllTables() {
        var tableContainers = document.getElementsByClassName('table-container');
        for (var i = 0; i < tableContainers.length; i++) {
            tableContainers[i].style.display = 'none'; // Hide each container
        }
    }

    // Function to deactivate all buttons (reset styles)
    function deactivateAllButtons() {
        var buttons = document.getElementsByClassName('step-link');
        for (var i = 0; i < buttons.length; i++) {
            buttons[i].style.backgroundColor = ''; // Reset background color
            buttons[i].style.color = '#000'; // Reset text color to black
            buttons[i].style.borderRadius = '0'; // Reset border radius
            var upperTriangle = buttons[i].querySelector('.upper-triangle');
            var lowerTriangle = buttons[i].querySelector('.lower-triangle');
            if (upperTriangle && lowerTriangle) {
                upperTriangle.style.backgroundColor = 'rgba(0, 0, 0, 0.2)'; // Reset triangle color
                lowerTriangle.style.backgroundColor = 'rgba(0, 0, 0, 0.2)';
            }
        }
    }

    // Set the active table and display it
    function setActiveTable(target) {
        hideAllTables(); // Hide all tables
        deactivateAllButtons(); // Deactivate all buttons

        // Show the selected table
        document.getElementById(target).style.display = 'block';

        // Style the clicked button
        var button = document.querySelector('.step-link[data-target="' + target + '"]');
        if (button) {
            button.style.color = '#fff'; // Change text color to white
            button.style.borderRadius = '15px'; // Set border radius
            var upperTriangle = button.querySelector('.upper-triangle');
            var lowerTriangle = button.querySelector('.lower-triangle');
            if (upperTriangle && lowerTriangle) {
                upperTriangle.style.backgroundColor = '#1083d5'; // Set triangle color to blue
                lowerTriangle.style.backgroundColor = '#1083d5';
            }
        }
          // If the activated table is 'picTable', hide its buttons and search filter
          if (target === 'pic_table') {
            hidePicTableElements();
        }
    }

    // Function to hide buttons, filters, pagination, and "Show entries" dropdown for picTable
function hidePicTableElements() {
    $('#picTable_wrapper .dataTables_filter').hide();   // Hide search filter for picTable
    $('#picTable_wrapper .dataTables_paginate').hide(); // Hide pagination controls for picTable
    $('#picTable_wrapper .dataTables_length').hide();   // Hide the "Show entries" dropdown
}


    // Event listener for button clicks to switch tables
    var buttons = document.getElementsByClassName('step-link');
    for (var i = 0; i < buttons.length; i++) {
        buttons[i].addEventListener('click', function() {
            var target = this.getAttribute('data-target');
            setActiveTable(target); // Set the active table
        });
    }

    // Apply a search to all DataTables
    $('#searchInput').on('keyup', function() {
        var searchTerm = $(this).val();
        var foundInTable = false; // Flag to check if any table has results

        // Search through all tables
        tables.forEach(function(table) {
            table.search(searchTerm).draw(); // Search in the current table

            // Check if there are any visible rows after search
            if (table.rows({ filter: 'applied' }).count() > 0) {
                foundInTable = true; // Set flag if found
            }
        });

        // If a table has results, activate the corresponding button
        if (foundInTable) {
            for (var j = 0; j < buttons.length; j++) {
                var buttonTarget = buttons[j].getAttribute('data-target');
                if (tables[j].rows({ filter: 'applied' }).count() > 0) {
                    setActiveTable(buttonTarget); // Activate the button of the table with results
                    break; // Exit the loop after finding the first match
                }
            }
        } else {
            deactivateAllButtons(); // If no results, deactivate all buttons
        }
    });

    // Hide all tables on page load
    hideAllTables();

    // Display a specific default table based on user roles
    @if(!in_array('Incubatees', $userRoles))
        var defaultTable = 'new_application';
    @else
        var defaultTable = 'incubatees';
    @endif

    // Show the default table
    document.getElementById(defaultTable).style.display = 'block';

    // Style the default button on page load
    var defaultButton = document.querySelector('.step-link[data-target="' + defaultTable + '"]');
    if (defaultButton) {
        defaultButton.style.color = '#fff'; // Change text color to white
        defaultButton.style.borderRadius = '15px'; // Set border radius
        var defaultUpperTriangle = defaultButton.querySelector('.upper-triangle');
        var defaultLowerTriangle = defaultButton.querySelector('.lower-triangle');
        if (defaultUpperTriangle && defaultLowerTriangle) {
            defaultUpperTriangle.style.backgroundColor = '#1083d5'; // Set triangle color to blue for default button
            defaultLowerTriangle.style.backgroundColor = '#1083d5';
        }
    }
});
</script>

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



<!-- -------------------------------------------------------  -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const rowsPerPage = 2; // Number of rows per page
    const searchInput = document.getElementById('searchInput');
    
    const tableData = {}; // Object to store original data for each table

    function paginateTable(tableId, tableBodyId, paginationControlsId, rowsPerPage) {
        let currentPage = 1;
        let currentSortOrder = 'asc'; // Default sort order is ascending

        // Store original rows in tableData
        const originalRows = Array.from(document.querySelectorAll(`#${tableBodyId} .table-row`));
        tableData[tableId] = originalRows; // Store original rows for this table

        function paginate(rows) {
            const totalPages = Math.ceil(rows.length / rowsPerPage);

            // Hide all rows
            const allRows = Array.from(document.querySelectorAll(`#${tableBodyId} .table-row`));
            allRows.forEach(row => row.style.display = 'none');

            // Show rows for the current page
            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = startIndex + rowsPerPage;
            for (let i = startIndex; i < endIndex && i < rows.length; i++) {
                rows[i].style.display = '';
            }

            // Create pagination controls
            const paginationControls = document.getElementById(paginationControlsId);
            paginationControls.innerHTML = '';

            if (currentPage > 1) {
                const prevButton = createPaginationButton('Previous', () => {
                    currentPage--;
                    paginate(rows);
                });
                paginationControls.appendChild(prevButton);
            }

            for (let i = 1; i <= totalPages; i++) {
                const pageButton = createPaginationButton(i, () => {
                    currentPage = i;
                    paginate(rows);
                }, i === currentPage);
                paginationControls.appendChild(pageButton);
            }

            if (currentPage < totalPages) {
                const nextButton = createPaginationButton('Next', () => {
                    currentPage++;
                    paginate(rows);
                });
                paginationControls.appendChild(nextButton);
            }
        }

        function createPaginationButton(text, onClick, isActive = false) {
            const button = document.createElement('a');
            button.href = '#';
            button.textContent = text;
            button.style.margin = '0 5px';
            button.style.padding = '5px 10px';
            button.style.border = '1px solid #ddd';
            button.style.borderRadius = '3px';
            button.style.backgroundColor = isActive ? '#007bff' : '#f8f9fa';
            button.style.color = isActive ? '#fff' : '#007bff';
            button.style.textDecoration = 'none';
            button.addEventListener('click', (e) => {
                e.preventDefault();
                onClick();
            });
            return button;
        }

        function sortTable(columnIndex) {
            const rows = Array.from(document.querySelectorAll(`#${tableBodyId} .table-row`));
            const sortedRows = rows.sort((a, b) => {
                const aText = a.cells[columnIndex].textContent.trim();
                const bText = b.cells[columnIndex].textContent.trim();

                return currentSortOrder === 'asc' ? (aText > bText ? 1 : -1) : (aText < bText ? 1 : -1);
            });

            currentSortOrder = currentSortOrder === 'asc' ? 'desc' : 'asc';
            paginate(sortedRows); // Call paginate with the sorted rows
        }

        // Add event listeners to table headers for sorting
        const tableHeaders = document.querySelectorAll(`#${tableId} th`);
        tableHeaders.forEach((header, index) => {
            header.style.cursor = 'pointer'; // Indicate that headers are clickable
            header.addEventListener('click', () => {
                sortTable(index);
            });
        });

        // Search functionality
        searchInput.addEventListener('input', () => {
            const searchTerm = searchInput.value.toLowerCase();
            const allRows = tableData[tableId]; // Get original rows for this table
            let filteredRows;

            if (searchTerm) {
                filteredRows = allRows.filter(row => {
                    const cells = Array.from(row.cells);
                    return cells.some(cell => cell.textContent.toLowerCase().includes(searchTerm));
                });
                currentPage = 1; // Reset to first page on search
            } else {
                filteredRows = allRows; // If search term is empty, reset to original rows
            }

            paginate(filteredRows); // Paginate filtered or original rows
        });

        paginate(originalRows); // Initial pagination
    }

    // Initialize pagination with sorting for all tables
    paginateTable('myTable', 'tableBody', 'paginationControls', rowsPerPage);
    paginateTable('incubationDatatable1', 'tableBody', 'paginationControls', 10);
    paginateTable('portfolioManagerTable', 'tableBody2', 'paginationControls2', 10);
    paginateTable('verticalHeadTable', 'tableBody3', 'paginationControls3', 10);
    paginateTable('picTable', 'tableBody4', 'paginationControls4', 10);
    paginateTable('momUploadTable1', 'tableBody5', 'paginationControls5', 10);
    paginateTable('momUploadTable', 'tableBody6', 'paginationControls6', 10);
    paginateTable('mom_upload', 'tableBody7', 'paginationControls7', 10);
    paginateTable('finalApprovalTable', 'tableBody8', 'paginationControls8', 10);
});
</script>

@endsection