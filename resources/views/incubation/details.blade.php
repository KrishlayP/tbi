@extends('layouts.master')
@section('content')
@include('incubation.modal')
  @php
        $pdfPath = url('storage/uploads/incubationApplication/');
        $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);

    
        $role_name = Auth::user()->role_name;
        $firstItem = $application_details->first();
       //print_r($firstItem->company_name);

        $i = 1; $j=1; $k=1;$x=1;
          $associated_program = getProgramsById($firstItem->startup_id);

        @endphp


<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            @section('content')

            <head>
                <meta name="csrf-token" content="{{ csrf_token() }}">
                <style>
                    .spinner {
                        display: none;
                        /* Hidden by default */
                        position: absolute;
                        left: 50%;
                        top: 50%;
                        transform: translate(-50%, -50%);
                        border: 16px solid #f3f3f3;
                        /* Light grey */
                        border-top: 16px solid #3498db;
                        /* Blue */
                        border-radius: 50%;
                        width: 120px;
                        height: 120px;
                        -webkit-animation: spin 2s linear infinite;
                        /* Safari */
                        animation: spin 2s linear infinite;
                    }

                    @-webkit-keyframes spin {
                        0% {
                            -webkit-transform: rotate(0deg);
                        }

                        100% {
                            -webkit-transform: rotate(360deg);
                        }
                    }

                    @keyframes spin {
                        0% {
                            transform: rotate(0deg);
                        }

                        100% {
                            transform: rotate(360deg);
                        }
                    }

                    .container {
                        position: relative;
                    }
                </style>
            </head>

            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
            <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

            <div class="page-wrapper">
                <!-- Page Content -->
                <div class="content container-fluid">
                    <!-- Page Header -->
                  <div class="page-header d-flex align-items-center justify-content-between">
    <div>
        <h3 class="page-title">Incubation Details</h3>
        <ul class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Incubation Details</li>
        </ul>
    </div>

    @if (!empty($associated_program)) 
        <a href="{{ route('program/programapplication') }}">  
            <button type="button" class="btn btn-primary">
                Back
            </button>
        </a>
    @else
        <a href="{{ route('incubation/applicationform') }}">  
            <button type="button" class="btn btn-primary">
                Back
            </button>
        </a>
    @endif
</div>

                   
                    {{-- message --}}
                    @include('sweetalert::alert')

                    {!! Toastr::message() !!}
                    <pre>      
        </pre>

                    <!-- /Page Header -->
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    {{-- <div class="d-flex justify-content-end mb-3">
                            <a href="{{ url('incubation/applicationform') }}" class="btn btn-secondary">Go Back</a>
                                </div> --}}
                                
                                <div class="profile-view">
                                    <div class="profile-img-wrap">
                                        <div class="profile-img">
                                            <a href="#">
                                                @foreach ($application_details as $items)
                                                @if (empty($items->company_logo))
                                                <img class="inline-block rounded img-fluid" id="preview-image" src="{{ asset('assets/images/default-entity.png') }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'">
                                                @else
<!--                                                 <img class="inline-block" id="preview-image" style="border-radius: 50%;" src="{{ url('storage/uploads/incubationApplication/incubation_documents/' . $items->company_logo) }}">
 -->              
 <img style="height: 150px; width: 200px; border-radius: 50%; object-fit: contain;" src="{{ url('storage/uploads/incubationApplication/incubation_documents/'.basename($items->company_logo))  }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'">
 @endif
                                            </a>
                                        </div>
                                    </div>

                                    <div class="profile-basic">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <h3 class="user-name m-t-0 mb-0">
                                                    {{$items->startup_name }}
                                                </h3>
                                                <br>
                                                <h6 class="text-muted">{{ $items->incubation_ref_no }}</h6>
                                                <small class="text-muted">Apply Date: {{ $items->apply_date }}</small>
                                            </div>
                                            <div class="col-md-7">




                                                <ul class="personal-info">
                                                    @if(!empty($items->incubated_name))
                                                    <li>
                                                        <b>Incubated Name:</b>
                                                        {{ $items->incubated_name }}
                                                    </li>
                                                    @endif
                                                    <li>
                                                        <b>Website Link:</b>
                                                        <a>{{ $items->website ? $items->website : '----------' }}</a>
                                                    </li>
                                                    <?php
                                                    $dataArray = explode(',', $items->department);
                                                    $equityRevenue_sharing = explode(',', $items->equity_revenue_sharing);
                                                    $equity = isset($equityRevenue_sharing[0]) ? 'Equity: ' . $equityRevenue_sharing[0] : 'Equity: N/A';
                                                    $revenue = isset($equityRevenue_sharing[1]) ? 'Revenue: ' . $equityRevenue_sharing[1] : 'Revenue: N/A';
                                                    $current_verical_of_application = end($dataArray);

                                                    $current_verical_of_application;

                                                     ?>
                                                    @if(!empty($items->department))
                                                    <li>
                                                        <b>Vertical Name:</b> {{ $current_verical_of_application}}
                                                    </li>
                                                    @endif
                                                    @if(!empty($items->equity_revenue_sharing_action && $items->equity_revenue_sharing_action=='2'))
                                                    <li>
                                                        <b>Sharing:</b> {{$equity}}% And {{$revenue}}%
                                                    </li>
                                                    @endif
                                                    @if(in_array('Incubation Manager', $userRoles) || in_array('PIC', $userRoles))



                                                    <li>
                                                        @if(!empty($incubationManager))
                                                        @php

                                                        $portfolioManagerName = $incubationManager->name;
                                                        @endphp
                                                        <b>Incubation Manager: </b><a>{{$portfolioManagerName}}</a>

                                                        @endif
                                                    </li>
                                                    @endif
                                                    @php
                                                    $i++;
                                                    @endphp
                                                </ul>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-5">
                                            <!-- Place the progress bar loop here -->
                                            @foreach ($application_details as $items)
                                            <br>
                                            <br>
                                            <p>Application Progress status <strong><small>(In process)</small></strong></p>
                                            <!-- portfolio action is pending -->
                                            @if ($items->incubationManager_action == 0 )
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 10%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <!-- Vertical not assigned  -->
                                            @elseif($items->incubationManager_action == 1 && $items->switched_vertical_head_action == 0)
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 20%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <!-- switched Vertical -->
                                            @elseif($items->feedback_status == 0 && $items->switched_vertical_head_action == 1 && $items->incubationManager_action == 1)
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 20%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <!-- feedback given  -->
                                            @elseif($items->feedback_status == 1 && $items->feedback_override_status == 0 && $items->l3_action == 0)
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 30%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <!-- feedback override -->
                                            @elseif($items->feedback_override_status == 1 && $items->feedback_status == 1 && $items->l3_action == 0)
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 30%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <!-- approved  by pic for document upload -->
                                            @elseif($items->l3_action == 1 && $items->upload_document_status == 0)
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 50%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <!--document uploaded by applicant -->
                                            @elseif($items->upload_document_status == 1 && $items->document_satisfaction_status == 0 )
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 60%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <!--document unsatisfied by  legal team -->
                                            @elseif($items->upload_document_status == 1 && $items->document_satisfaction_status == 2 )
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 60%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <!--document satisfied by  legal team -->
                                            @elseif( $items->document_satisfaction_status == 1 && $items->mom_upload_status == 0)
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 70%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <!--MoM uploaded by vertical -->
                                            @elseif( $items->mom_upload_status == 1 && $items->mou_upload_status == 0)
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 80%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <!--Mou uploaded by legal team -->
                                            @elseif( $items->mou_upload_status == 1 && $items->l3_final_action == 0)
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 90%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            @elseif( $items->application_status == 2 && $items->l3_final_action == 2)
                                            <div class="progress">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 0%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            @else
                                            <div class="progress" style="width: 100%;  margin: auto;">
                                                <div class="progress-bar bg-primary" role="progressbar" style="width: 100%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            @endif
                                        </div>
                                        @if (empty($firstItem->company_logo))
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-md-7">

                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card tab-box">
                    <div class="row user-tabs">
                        <div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
                            <ul class="nav nav-tabs nav-tabs-bottom">
                               
                                <li class="nav-item">
                                    @foreach ($application_details as $items)
                                    @if($items->upload_document_status=='1')
                                    <a href="#documents" data-toggle="tab" data-ref-no="{{ $items->id }}" class="nav-link document-link active">Documents</a>
                                    @endif
                                    @endforeach
                                </li>

                            </ul>

                        </div>
                    </div>
                </div>

                <div class="tab-content">
                    <div id="documents" class="pro-overview tab-pane fade show active">
                        <div class="row">
                            <div class="col-md-6 d-flex">
                                @foreach ($application_details as $items)
                                <div class="card profile-box flex-fill" style="height: 679px; overflow-y: auto; padding-bottom:5px">
                                    @if(in_array('Legal Team', $userRoles) && $items->upload_document_status == '1' && $items->document_satisfaction_status != '1')
                                    <span class="float-right text-sm text-muted ml-2" style="margin-top: 7px;">
                                        <button class="btn btn-danger" data-toggle="modal" data-target="#multiReasonModal_{{$items->startup_id }}" data-document-name="multi-select" id="request-button">
                                            Request Multiple Doc
                                        </button>
                                    </span>
                                    @endif
                                    <div class="card-body">
                                        <h3 class="card-title text-center">Uploaded Documents</h3>

                                        <ul class="list-group">
                                        @php
                                            $documents = [
                                                'Declaration of Non-Disqualification' => 'annexure_1.pdf',
                                                'DPIIT Certificate' => 'INFORMATION.pdf',
                                                'Annexure 2 Draft Board Resolution' => 'annexure_2.pdf',
                                                'Draft Incubation Agreement' => 'draft_agreement.docx',
                                                'Project Details' => 'eec_info.pdf',
                                                'Article Of Association' => 'AOA.pdf',
                                                'Memorandum Of Association' => 'MOA.pdf',
                                                'Certificate of Incorporation' => 'COI.pdf',
                                                'MGT-7 field form under ROC' => 'mgt_fields.pdf',
                                                'AOC-4' =>'AOC_4.pdf',
                                                'KYC of Directors' => 'KYC.pdf',
                                                'INC-20A filed form along with challan' => 'INC_20.pdf',
                                                'Declaration Paid-up' => ['declr_paidup.docx', 'declr_paidup.pdf'], // Check for both formats
                                                'Exec. Minutes' => 'MOM.pdf',
                                                //'Agreement' => 'MOU.pdf'
                                            ];
                                        @endphp

                                            @foreach($documents as $label => $fileName)
                                            @php
                                      
                                            if (is_array($fileName)) {
                                              
                                                // Generate file paths
                                                $filePath1 = str_replace('/', '_', $items->incubation_ref_no) . "_{$fileName[0]}";
                                                $filePath2 = str_replace('/', '_', $items->incubation_ref_no) . "_{$fileName[1]}";

                                                // Full storage paths
                                                $fullPath1 = storage_path("app/public/uploads/incubationApplication/startup_documents/") . $filePath1;
                                                $fullPath2 = storage_path("app/public/uploads/incubationApplication/startup_documents/") . $filePath2;

                                                // Check file existence
                                                $file1Exists = file_exists($fullPath1);
                                                $file2Exists = file_exists($fullPath2);

                                                if ($file1Exists) {
                                                    $filePath = $filePath1;
                                                    $fileAvailable=true;
                                                }
                                                if ($file2Exists) {
                                                    $filePath = $filePath2;
                                                    $fileAvailable=true;

                                                }
                                                if (!$file1Exists && !$file2Exists) {
                                                    $fileAvailable=false;
                                                }

                                            } else {
                                                
                                                $filePath = str_replace('/', '_', $items->incubation_ref_no) . "_{$fileName}";
                                                $fileAvailable = $fileStatuses[$label] ?? false;
                                            }
                                           
                                            // Determine visibility of Exec. Minutes and Agreement based on status and user role
                                            if ($label === 'Exec. Minutes') {
                                                $showItem = $items->mom_upload_status == '1' && !in_array('Incubatees', $userRoles);
                                            } elseif ($label === 'Agreement') {
                                                $showItem = $items->mou_upload_status == '1';
                                            } else {
                                                $showItem = true; // Default to showing other documents
                                            }
                                           
                                            @endphp

                                            @if($showItem)
                                            <li class="list-group-item list-group-item-action" style="padding-right: 45px;">
                                                @if($label != 'Exec. Minutes' && $label != 'Agreement'   )
                                                <input type="checkbox" name="documents[]" value="{{ $label }}">
                                                @endif

                                                {{ $label }}
                                                <span class="float-right text-sm text-muted">
                                                    @if($fileAvailable)
                                                    @if(str_ends_with($filePath, '.pdf'))
                                                    <button type="button" class="btn btn-outline-info view-presentation-file" data-file="{{ route('viewlegal.file', ['filename' => $filePath]) }}">
                                                        <i class="la la-file-pdf-o"></i> View
                                                    </button>
                                                    @else
                                                    <a href="{{ route('view.file', ['filename' => $filePath]) }}" target="_blank">
                                                        <button type="button" class="btn btn-outline-info view-presentation-file">
                                                            <i class="la la-file-pdf-o"></i> View
                                                        </button>
                                                    </a>
                                                    @endif
                                                    @else
                                                    <span class="text-danger"> Not available</span>
                                                    @endif
                                                </span>
                                                @if(in_array('Legal Team', $userRoles) && $items->upload_document_status == '1' && $items->document_satisfaction_status != '1' && $label != 'Exec. Minutes' && $label != 'Agreement')
                                                <span class="float-right text-sm text-muted ml-2" style="margin-top: 7px;">
                                                    <button class="btn btn-link text-danger" data-toggle="modal" data-target="#reasonModal_{{ $items->startup_id }}" data-document-name="{{ $label }}">
                                                        Request
                                                    </button>
                                                </span>
                                                @endif
                                            </li>
                                            @endif
                                            @endforeach
                                        </ul>
                                    </div>

                                </div>
                            </div>
                            @endforeach
                            <div class="col-md-6 d-flex ">
                                <div class="card profile-box flex-fill" style="height: 679px; overflow-y: auto;">
                                    <div class="card-body">
                                        <h3 class="card-title text-center">Comments</h3>
                                        <ul id="comments-list" class="list-unstyled" style="padding-bottom:4px;">
                                            <div class="spinner"></div>
                                         <!-- @php   print_r($incubation_details); @endphp -->
                                            @forelse($incubation_details as $detail)
                                            <li>

                                                <br>
                                                @if(!empty($detail->startup_id))
                                                
                                                @else
                                                No reason provided
                                                @endif
                                            </li>
                                            @empty
                                            <li>No comments found</li>
                                            @endforelse
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal structure -->


                            <!-- jQuery -->
                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

                            <!-- JavaScript to handle button click and load PDF into the modal or download DOCX -->


                            <!-- reason for rejection -->
                             @php //print_r($incubation_details); @endphp
                            @foreach($incubation_details as $detail)
                            <div class="modal fade" doc_name=data-document-name id="reasonModal_{{ $detail->startup_id }}" tabindex="-1" role="dialog" aria-labelledby="reasonModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h3>Reason for Request Document</h3>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form method="POST" action="/save-rejection-reason" onsubmit="return validateTextarea({{ $detail->startup_id }})">
                                            @csrf
                                            <input type="hidden" name="application_id" value="{{ $detail->startup_id }}">
                                            <input type="hidden" name="doc_name" id="doc_name_{{ $detail->startup_id }}" value="">
                                            <input type="hidden" class="modal_ref_no" name="ref_no" value="{{ $detail->incubation_ref_no }}">

                                            <div class="modal-body">
                                                <textarea class="form-control rejection-reason" id="rejection_reason_{{ $detail->startup_id }}" style="resize: none;" name="rejection_reason" rows="4" required></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary" >Save Reason </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <script>
                                $(document).ready(function() {
                                    $('button[data-toggle="modal"]').on('click', function() {
                                        var documentName = $(this).data('document-name');
                                        var targetModalId = $(this).data('target');
                                        $(targetModalId).find('input[name="doc_name"]').val(documentName);
                                    });
                                });

                                function validateTextarea(applicationId) {
                                    var textarea = document.getElementById('rejection_reason_' + applicationId);
                                    if (textarea.value.includes(',')) {
                                        alert('Commas are not allowed in the rejection reason.');
                                        return false;
                                    }
                                    return true;
                                }
                            </script>


                            @endforeach

                            <!-- multiple document ----------Start -->
                            @foreach($incubation_details as $detail)
                            <div class="modal fade" id="multiReasonModal_{{ $detail->startup_id }}" tabindex="-1" role="dialog" aria-labelledby="reasonModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h3>Reason for Request Documents</h3>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form method="POST" action="/saveMultiRejectionReason" onsubmit="return validateMultiTextarea({{ $detail->startup_id }})">
                                            @csrf
                                            <input type="hidden" name="application_id" value="{{ $detail->startup_id }}">
                                            <div class="modal-body" id="modal-body-{{ $detail->startup_id }}">
                                                <!-- Dynamic textareas will be added here -->
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save Reason</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            <script>
                                $(document).ready(function() {
                                    $('#request-button').on('click', function() {
                                        var selectedDocuments = [];
                                        $('input[name="documents[]"]:checked').each(function() {
                                            selectedDocuments.push($(this).val());
                                        });
                                        // Check if no documents are selected
                                        if (selectedDocuments.length === 0) {
                                            alert('Please select at least one document.');
                                            location.reload();
                                        }

                                        var documentName = $(this).data('document-name');
                                        var targetModalId = $(this).data('target');
                                        var modalBody = $(targetModalId).find('.modal-body');

                                        // Clear previous inputs
                                        modalBody.empty();

                                        // Add new inputs and textareas for each selected document
                                        selectedDocuments.forEach(function(doc) {
                                            var docKey = doc.replace(/\s+/g, '_');
                                            modalBody.append('<div class="document-input"><input type="hidden" name="documents[]" value="' + doc + '"><label>' + doc + '</label><textarea class="form-control" name="comment_' + docKey + '" rows="2" required></textarea></div><br>');
                                        });

                                        $(targetModalId).find('input[name="doc_name"]').val(documentName);
                                    });
                                });

                                function validateTextarea(applicationId) {
                                    var textarea = document.getElementById('rejection_reason_' + applicationId);
                                    var wordCount = textarea.value.split(/\s+/).length; // Added this line

                                    if (textarea.value.includes(',')) {
                                        alert('Commas are not allowed in the rejection reason.');
                                        return false;
                                    }
                                    if (wordCount > 200) { // Added this condition
                                        alert('The rejection reason cannot exceed 200 words.');
                                        return false;
                                    }
                                    return true;
                                }

                                function validateMultiTextarea(applicationId) {
                                    var isValid = true;

                                    $('#multiReasonModal_' + applicationId + ' textarea').each(function() {
                                        var wordCount = $(this).val().split(/\s+/).length; // Added this line

                                        if ($(this).val().includes(',')) {
                                            alert('Commas are not allowed in the rejection reason.');
                                            isValid = false;
                                            return false;
                                        }
                                        if (wordCount > 200) { // Added this condition
                                            alert('The rejection reason cannot exceed 200 words.');
                                            isValid = false;
                                            return false;
                                        }
                                    });

                                    return isValid;
                                }
                            </script>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <!-- Unique Modal for Viewing Files -->
    <div class="modal fade" id="uniqueFileModal" tabindex="-1" role="dialog" aria-labelledby="uniqueFileModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 600px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="uniqueFileModalLabel">File Viewer</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <iframe id="uniqueFileViewer" style="width: 100%; height: 700px;"></iframe>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            // Handle file viewing
            $('.view-file').click(function() {
                var fileUrl = $(this).data('file-url');
                console.log('File URL:', fileUrl); // Debugging

                if (!fileUrl) {
                    console.error('No file URL found for this element.');
                    return;
                }

                var urlParts = fileUrl.split('/');
                var filename = urlParts[urlParts.length - 1];
                // Encode the filename to ensure it's URL-safe
                var encodedFilename = encodeURIComponent(filename);

                // Construct the URL for the AJAX request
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
                        console.log('File Viewer URL:', fileViewerUrl); // Debugging

                        // Set the new file URL in the iframe
                        $('#uniqueFileViewer').attr('src', fileViewerUrl);

                        // Bind to the load event of the iframe
                        $('#uniqueFileViewer').on('load', function() {
                            // Hide the spinner and show the iframe when it's loaded
                            $('#spinner').hide();
                            $('#uniqueFileViewer').show();
                        });

                        $('#uniqueFileModal').modal('show'); // Show the modal after loading the file
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching file:', error);
                        alert('Missing file');
                        $('#spinner').hide(); // Hide spinner on error
                    }
                });
            });

            // Optionally, clear the viewer when the modal is hidden
            $('#uniqueFileModal').on('hidden.bs.modal', function() {
                $('#uniqueFileViewer').attr('src', '');
                $('#spinner').hide(); // Ensure the spinner is hidden
            });
        });
    </script>


    <!-- Legal Presentation Modal -->

    <div id="custom-alert" style="display: none; position: fixed; left: 50%; top: 50%; transform: translate(-50%, -50%); background: #fff; border: 1px solid #ddd; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); z-index: 1000;">
        <div id="alert-message">
            <!-- Spinner and message will be injected here -->
        </div>
    </div>


    <!-- Unique Modal for Viewing Files -->

    <!-- Startup Documents Modal -->
    @foreach ($application_details as $items)
    <div class="modal fade" id="startupDocumentsModal_{{ $items->startup_id }}" tabindex="-1" role="dialog" aria-labelledby="startupDocumentsModalLabel_{{ $items->startup_id }}" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="width: 600px;">
                <div class="modal-header">
                    <h5 class="modal-title" id="startupDocumentsModalLabel_{{ $items->startup_id }}">Startup Documents Viewer

                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="loading-spinner" style="display: none; text-align: center; padding: 20px;">
                        <div class="spinner-border" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                    <iframe id="startupDocumentsViewer_{{ $items->startup_id }}" style="width: 100%; height: 700px; display: none;"></iframe>
                </div>
            </div>
        </div>
    </div>


    <script>
        $(document).ready(function() {
            // Function to handle file viewing in the Startup Documents Modal
            $('.view-presentation-file').click(function() {
                var fileUrl = $(this).data('file');
                var applicationId = "{{ $items->startup_id }}"; // Assuming application_id is unique for each item

                if (!fileUrl) {
                    console.error('No file URL found for this element.');
                    return;
                }

                var urlParts = fileUrl.split('/');
                var filename = urlParts[urlParts.length - 1];

                // Get the file extension
                var extension = filename.split('.').pop().toLowerCase();

                // Handle DOCX files by triggering a download
                if (extension === 'docx') {
                    window.location.href = fileUrl;
                    return; // Exit the function to prevent modal from opening
                }

                // Encode the filename to ensure it's URL-safe
                var encodedFilename = encodeURIComponent(filename);

                // Construct the URL for the AJAX request
                var url = '/view/document/' + encodedFilename;

                // Get the modal and elements for loading spinner and iframe
                var modalId = '#startupDocumentsModal_' + applicationId;
                var iframeId = '#startupDocumentsViewer_' + applicationId;
                var spinnerId = '.loading-spinner';

                // Show the modal and loading spinner
                $(modalId).modal('show');
                $(spinnerId).show();
                $(iframeId).hide();

                // Clear the iframe source to prevent displaying old content
                $(iframeId).attr('src', '');

                // Perform the AJAX request
                $.ajax({
                    url: url,
                    method: 'GET',
                    xhrFields: {
                        responseType: 'blob' // Specify response type as blob
                    },
                    success: function(response) {
                        console.log('AJAX Request Successful');
                        var fileViewerUrl = URL.createObjectURL(response);
                        console.log('File Viewer URL:', fileViewerUrl);

                        // Hide the loading spinner and show the iframe with the new file
                        $(spinnerId).hide();
                        $(iframeId).attr('src', fileViewerUrl).show();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching file:', error);
                        alert('Missing file');
                        $(spinnerId).hide(); // Hide spinner on error as well
                    }
                });
            });
        });
    </script>
    @endforeach

    <script src="{{ URL::to('assets/js/sweet.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Handle document link click
           // $('.document-link').on('click', function(e) {
                
              //  e.preventDefault(); // Prevent default link behavior
             //  var refNo = $(this).data('ref-no');
             var refNo = $('a.document-link').data('ref-no');
              // alert("=========="+refNo);

                $.ajax({
                    url: '/documents/' + refNo,
                    method: 'GET',
                    success: function(response) {
                        var documents = response.documents;
                        var newHtml = '';
                        if (documents.length > 0) {
                            documents.forEach(function(doc) {
                                newHtml += '<li style="list-style: none; margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9;">';
                                newHtml += '<div style="font-size: 16px; font-weight: bold; color: #333;">Reason for Requesting Reupload:</div><br>';

                                if (doc.unsatifaction_reason) {

    var reasons = doc.unsatifaction_reason.split(',');
    newHtml += '<ul style="padding-left: 20px;">';
    reasons.forEach(function(reason) {
        var reasonText = reason.trim();
        var reasonKey = reasonText.split(':')[0].trim().toLowerCase().replace(/\s+/g, '_');
        var reasonId = `${doc.startup_id}_${reasonKey}`;
        var strippedReasonId = reasonId.split('_').slice(1).join('_');
        var fileType = (strippedReasonId === 'draft_incubation_agreement') ?
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' :
            'application/pdf';

        newHtml += '<li style="margin-bottom: 15px;">';
        @if(in_array("Legal Team", $userRoles))
        if (strippedReasonId == 'draft_incubation_agreement') {
        newHtml += '<input type="checkbox" id="select-file-' + reasonId + '" class="select-file" style="margin-left: 10px;" /><br>';
         } @endif
        @if(in_array("Incubatees", $userRoles)) {
            newHtml += '<div style="font-size: 14px; color: #555;">' +
                '<input type="checkbox" id="select-file-' + reasonId + '" class="select-file" style="margin-left: 10px;" />' +
                reasonText + '</div><br>';
                if (strippedReasonId != 'draft_incubation_agreement') {
            newHtml += '<label for="file-input-' + reasonId + '" style="font-size: 14px; color: #333; margin-right: 10px;">Upload File:</label>' +
                '<input type="file" id="file-input-' + reasonId + '" name="' + reasonId + '" accept="' + fileType + '" class="file-input" style="border: 1px solid #ccc; padding: 6px; border-radius: 4px;" />';
            }
        } @else {
            newHtml += '<div style="font-size: 14px; color: #555;">' + reasonText + '</div><br>';
        } @endif

        newHtml += '<div class="input-group" id="input-group-' + reasonId + '" style="display: flex; align-items: center; gap: 10px;">';

        // Display file input field based on file type
        if (strippedReasonId === 'draft_incubation_agreement') {
            
            newHtml += '<label for="file-input-' + reasonId + '" style="font-size: 14px; color: #333; margin-right: 10px;">Upload File:</label>' +
                '<input type="file" id="file-input-' + reasonId + '" name="' + reasonId + '" accept="' + fileType + '" class="file-input" style="border: 1px solid #ccc; padding: 6px; border-radius: 4px;" />';
                @if(in_array("Legal Team", $userRoles))
                newHtml += '<button id="submit-all-files" style="background: #007bff; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; transition: background 0.3s;" disabled>Upload Files</button>';
                @endif
            }

        @if(in_array("Legal Team", $userRoles))
        newHtml += '<button id="show-comment-' + reasonId + '" class="alert-button" data-reason="' + reasonText + '" data-application-id="' + doc.startup_id + '" style="background: red; color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; transition: background 0.3s;">Satisfied</button>';
        @endif

        newHtml += '</div>';
        newHtml += '</li>';
    });
    newHtml += '</ul>';

    @if(in_array("Incubatees", $userRoles))
    newHtml += '<button id="submit-all-files" style="background: #007bff; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; transition: background 0.3s;" disabled>Upload Files</button>';
    @endif
} else {
    newHtml += '<div style="font-size: 14px; color: #888;">No reason provided</div>';
}


                                newHtml += '</li>';
                            });

                            $('#comments-list').html(newHtml);
                            enableFileInputs(documents);
                        } else {
                            newHtml = '<li>No comments found</li>';
                            $('#comments-list').html(newHtml);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            });

            // Handle change event for checkboxes
            $(document).on('change', '.select-file', function() {
                updateSubmitAllFilesButton();
            });

            // Handle click event for Submit All Files button
            $(document).on('click', '#submit-all-files', function() {
                handleSubmitAllFiles();
            });

            function enableFileInputs(documents) {
                var availableInputs = {
                    'declaration_of_non_disqualification': 'declaration_of_non_disqualification',
                    'DPIIT_Certificate' : 'DPIIT_Certificate',
                    'annexure_2_draft_board_resolution': 'annexure_2_draft_board_resolution',
                    'project_details': 'project_details',
                    'draft_incubation_agreement': 'draft_incubation_agreement',
                    'article_of_association': 'article_of_association',
                    'memorandum_of_association': 'memorandum_of_association',
                    'certificate_of_incorporation': 'certificate_of_incorporation',
                    'mgt-7_field_form_under_roc': 'mgt-7_field_form_under_roc',
                    'kyc_of_directors': 'kyc_of_directors',
                    'inc-20a_filed_form_along_with_challan': 'inc-20a_filed_form_along_with_challan',
                    'declaration_paid_up': 'declaration_paid_up',
                };

                documents.forEach(function(doc) {
                    var reasonText = doc.unsatifaction_reason;
                    var reasons = reasonText.split(',');

                    reasons.forEach(function(reason) {
                        reason = reason.split(':')[0].trim().toLowerCase();
                        var inputName = availableInputs[reason];
                        if (inputName) {
                            var reasonId = `${doc.application_id}_${inputName}`;
                            $(`#file-input-${reasonId}`).prop('disabled', false);
                        }
                    });
                });

                // Attach handlers separately
                attachCommentButtonHandler();
                attachFileUploadButtonHandler();
            }

            function attachCommentButtonHandler() {
                $('.alert-button').off('click').on('click', function() {
                    var reason = $(this).data('reason');
                    var applicationId = $(this).data('application-id');
                    $.ajax({
                        url: '/submit-comment',
                        method: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            reason: reason,
                            application_id: applicationId
                        },
                        success: function(response) {
                            alert('Satisfied Successfully');
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                            alert('Error: ' + xhr.responseText);
                        }
                    });
                });
            }

            function attachFileUploadButtonHandler() {
                $('.submit-button').off('click').on('click', function() {
                    var reason = $(this).data('reason');
                    var applicationId = $(this).data('application-id');
                    var fileInput = $(this).closest('.input-group').find('.file-input')[0].files[0];

                    if (!fileInput) {
                        alert('Please select a file to upload.');
                        return;
                    }

                    var formData = new FormData();
                    formData.append('file', fileInput);
                    formData.append('reason', reason);
                    formData.append('application_id', applicationId);
                    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
                    $.ajax({
                        url: '/upload-file',
                        method: 'POST',
                        processData: false,
                        contentType: false,
                        data: formData,
                        success: function(response) {
                            alert('File uploaded successfully for: ' + reason);
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            console.error('Error:', error);
                            alert('Error: ' + xhr.responseText);
                        }
                    });
                });
            }

            const fileNameMapping = {
                'declaration_of_non_disqualification': 'annexure_1.pdf',
                'DPIIT_Certificate':'INFORMATION.pdf',
                'annexure_2_draft_board_resolution': 'annexure_2.pdf',
                'project_details': 'eec_info.pdf',
                'draft_incubation_agreement': 'draft_agreement.docx',
                'article_of_association': 'AOA.pdf',
                'memorandum_of_association': 'MOA.pdf',
                'certificate_of_incorporation': 'COI.pdf',
                'mgt-7_field_form_under_roc': 'mgt_fields.pdf',
                'kyc_of_directors': 'KYC.pdf',
                'inc-20a_filed_form_along_with_challan': 'INC_20.pdf',
                'exec_minutes': 'MOM.pdf',
                'agreement': 'MOU.pdf',
                'declaration_paid_up' : 'declr_paidup.pdf',
            };

            function updateSubmitAllFilesButton() {
                var anyFileSelected = $('.select-file:checked').length > 0;
                $('#submit-all-files').prop('disabled', !anyFileSelected);
            }

            function showCustomAlert(message, isSuccess) {
                $('#alert-message').html(message);
                $('#custom-alert').show();
                if (isSuccess) {
                    setTimeout(function() {
                        $('#custom-alert').hide(); // Hide the modal after showing the success message
                    }, 3000); // Adjust timing as needed
                }
            }

            function handleSubmitAllFiles() {
                showCustomAlert('<div class="spinner"></div><div style="color:red;">Uploading files...</div>', false);

                var selectedFiles = [];
                var fileTooLarge = false; // To track if any file exceeds the size limit
                var validationFailed = false; // To track if any file is selected without a checkbox being checked

                
                $('.select-file').each(function() {
                    var reasonId = $(this).attr('id').replace('select-file-', '');
                    const split_Input_Name = reasonId.replace(/^\d+_/, '');
                    var fileInput = $(`#file-input-${reasonId}`)[0].files[0];
                    console.log(split_Input_Name);
                    var checkboxChecked = $(this).is(':checked');


                    if (fileInput) {
                        // Check file size
                        if (split_Input_Name == "mgt-7_field_form_under_roc" ) {

                            var maxFileSize = 5 * 1024 * 1024; // 2MB in bytes
                            if (fileInput.size > maxFileSize) {
                                fileTooLarge = true;
                                alert(`File "${fileInput.name}" Mgt-7 exceeds the 5MB size limit.`);
                                $(`#file-input-${reasonId}`).val(''); // Clear the file input
                                return false; // Break the loop
                            }
                        }else if(split_Input_Name == "article_of_association"){
                            var maxFileSize = 2 * 1024 * 1024; // 2MB in bytes
                            if (fileInput.size > maxFileSize) {
                                fileTooLarge = true;
                                alert(`File "${fileInput.name}" article_of_association exceeds the 5MB size limit.`);
                                $(`#file-input-${reasonId}`).val(''); // Clear the file input
                                return false; // Break the loop
                            }
                        }else if(split_Input_Name ==  "memorandum_of_association"){
                            var maxFileSize = 2 * 1024 * 1024; // 2MB in bytes
                            if (fileInput.size > maxFileSize) {
                                fileTooLarge = true;
                                alert(`File "${fileInput.name}" memorandum_of_association exceeds the 5MB size limit.`);
                                $(`#file-input-${reasonId}`).val(''); // Clear the file input
                                return false; // Break the loop
                            }
                        }else if(split_Input_Name ==  "aoc-4"){

                            var maxFileSize = 10.1 * 1024 * 1024; // 2MB in bytes
                            if (fileInput.size > maxFileSize) {
                                fileTooLarge = true;
                                alert(`File "${fileInput.name}" AOC-4 exceeds the 10 MB size limit.`);
                                $(`#file-input-${reasonId}`).val(''); // Clear the file input
                                return false; // Break the loop

                        }
                    }
                        else{

                             var maxFileSize = 2 * 1024 * 1024; // 2MB in bytes
                            if (fileInput.size > maxFileSize) {
                                fileTooLarge = true;
                                alert(`File "${fileInput.name}"  exceeds the 2MB size limit.`);
                                $(`#file-input-${reasonId}`).val(''); // Clear the file input
                                return false; // Break the loop
                            }

                        }
                       
                        if (!checkboxChecked) {
                            validationFailed = true;
                            alert(`Please check the checkbox for file "${fileInput.name}".`);
                            $(`#file-input-${reasonId}`).val(''); // Clear the file input
                            return false; // Break the loop
                        }

                        selectedFiles.push({
                            file: fileInput,
                            reasonId: reasonId
                        });
                    }
                });


                if (fileTooLarge) {
                    $('#custom-alert').hide(); // Hide the modal if any file is too large
                    return; // Stop further processing if any file is too large
                }

                if (validationFailed) {
                    $('#custom-alert').hide(); // Hide the modal if validation failed
                    return; // Stop further processing if validation failed
                }

                if (selectedFiles.length === 0) {
                    alert('Please select at least one file to upload.');
                    $('#custom-alert').hide(); // Hide the modal if no files selected
                    return;
                }

                var formData = new FormData();
                selectedFiles.forEach(function(fileObj) {
                    var renamedFile = fileNameMapping[fileObj.reasonId] || fileObj.file.name;
                    formData.append('files[]', fileObj.file, renamedFile);
                    formData.append('reason_ids[]', fileObj.reasonId);
                });

                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                $.ajax({
                    url: '/upload-multiple-files',
                    method: 'POST',
                    processData: false,
                    contentType: false,
                    data: formData,
                    success: function(response) {
                        showCustomAlert('<div>Files uploaded successfully.</div>', true);
                        alert('Files uploaded successfully.');
                        location.reload(); // Refresh the page after successful upload
                    },
                    error: function(xhr, status, error) {
                        console.error('Error uploading files:', error);
                        showCustomAlert('<div>Error: ' + xhr.responseText + '</div>', true);
                        alert('Error: ' + xhr.responseText);
                    },
                    complete: function() {
                        $('#custom-alert').hide(); // Hide the custom alert regardless of success or error
                    }
                });
            }

     //   });
    </script>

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
        var errorMessage = {!!json_encode(session('error_message')) !!};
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
        var warningMessage = {!!json_encode(session('warning_message')) !!};
        console.log('Warning Message:', warningMessage); // Output to console
        Swal.fire({
            icon: 'warning',
            title: 'Warning',
            text: warningMessage || 'An error occurred.',
            confirmButtonText: 'OK'
        });
    </script>
    @endif


    @endsection
    <div class="row">
        <div class="col-sm-12">
            <h3 class="page-title">Incubation Details</h3>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Incubation Details</li>
            </ul>
        </div>
    </div>
</div>
{{-- message --}}
@include('sweetalert::alert')

{!! Toastr::message() !!}



<pre>
        @php
        $pdfPath = url('storage/uploads/incubationApplication/');
        $pathWithoutDomain = parse_url($pdfPath, PHP_URL_PATH);

    
        $role_name = Auth::user()->role_name;
        $firstItem = $application_details->first();
       //print_r($firstItem->company_name);

        $i = 1; $j=1; $k=1;$x=1;
      
        @endphp
        </pre>

<!-- Leave Statistics -->
<!-- Main Content -->
<div class="card mb-0">
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">

                <div class="profile-view">
                    <div class="profile-img-wrap">
                        <div class="profile-img">
                            <a href="#">
                                @foreach ($application_details as $items)

                                @if (empty($items->company_logo))
                                <img class="inline-block rounded img-fluid" id="preview-image" src="{{ asset('assets/images/default-entity.png') }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'">
                                @else
                                <img class="inline-block" id="preview-image" style="border-radius: 50%;" src="{{ url('storage/uploads/incubationApplication/incubation_documents/'.$firstItem->company_logo) }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'">
                                @endif
                            </a>
                        </div>
                    </div>

                    <div class="profile-basic">
                        <div class="row">
                            <div class="col-md-5">
                                <h3 class="user-name m-t-0 mb-0">
                                    {{$items->startup_name }}
                                </h3>
                                <br>
                                <h6 class="text-muted">{{ $items->incubation_ref_no }}</h6>
                                <small class="text-muted">Apply Date: {{ $items->apply_date }}</small>
                            </div>
                            <div class="col-md-7">




                                <ul class="personal-info">
                                    @if(!empty($items->incubated_name))
                                    <li>
                                        <b>Incubated Name:</b>
                                        {{ $items->incubated_name }}
                                    </li>
                                    @endif
                                    <li>
                                        <b>Website Link:</b>
                                        <a>{{ $items->website ? $items->website : '----------' }}</a>
                                    </li>
                                    <?php
                                    $dataArray = explode(',', $items->department);

                                    $current_verical_of_application = end($dataArray);

                                    $current_verical_of_application; ?>
                                    @if(!empty($items->department))
                                    <li>
                                        <b>Vertical Name:</b> {{ $current_verical_of_application}}
                                    </li>
                                    @endif
                                    @if(in_array('Incubation Manager', $userRoles) || in_array('PIC', $userRoles))



                                    <li>
                                        @if(!empty($incubationManager))
                                        @php

                                        $portfolioManagerName = $incubationManager->name;
                                        @endphp
                                        <b>Incubation Manager: </b><a>{{$portfolioManagerName}}</a>

                                        @endif
                                    </li>
                                    @endif
                                    @php
                                    $i++;
                                    @endphp
                                </ul>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-5">
                            <!-- Place the progress bar loop here -->
                            @foreach ($application_details as $items)
                            <br>
                            <br>
                            <p>Application Progress status <strong><small>(In process)</small></strong></p>
                            <!-- portfolio action is pending -->
                            @if ($items->incubationManager_action == 0 )
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 10%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <!-- Vertical not assigned  -->
                            @elseif($items->incubationManager_action == 1 && $items->switched_vertical_head_action == 0)
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 20%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <!-- switched Vertical -->
                            @elseif($items->feedback_status == 0 && $items->switched_vertical_head_action == 1 && $items->incubationManager_action == 1)
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 20%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <!-- feedback given  -->
                            @elseif($items->feedback_status == 1 && $items->feedback_override_status == 0 && $items->l3_action == 0)
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 30%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <!-- feedback override -->
                            @elseif($items->feedback_override_status == 1 && $items->feedback_status == 1 && $items->l3_action == 0)
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 30%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <!-- approved  by pic for document upload -->
                            @elseif($items->l3_action == 1 && $items->upload_document_status == 0)
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 50%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <!--document uploaded by applicant -->
                            @elseif($items->upload_document_status == 1 && $items->document_satisfaction_status == 0 )
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 60%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <!--document unsatisfied by  legal team -->
                            @elseif($items->upload_document_status == 1 && $items->document_satisfaction_status == 2 )
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 60%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <!--document satisfied by  legal team -->
                            @elseif( $items->document_satisfaction_status == 1 && $items->mom_upload_status == 0)
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 70%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <!--MoM uploaded by vertical -->
                            @elseif( $items->mom_upload_status == 1 && $items->mou_upload_status == 0)
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 80%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <!--Mou uploaded by legal team -->
                            @elseif( $items->mou_upload_status == 1 && $items->l3_final_action == 0)
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 90%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            @elseif( $items->application_status == 2 && $items->l3_final_action == 2)
                            <div class="progress">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 0%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            @else
                            <div class="progress" style="width: 100%;  margin: auto;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: 100%" aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            @endif
                        </div>
                        @if (empty($firstItem->company_logo))

                        <div class="container">
                            <div class="row">
                                <div class="col-md-7">

                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
    <div class="card tab-box">
        <div class="row user-tabs">
            <div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
                <ul class="nav nav-tabs nav-tabs-bottom">
                    <li class="nav-item">
                        @foreach ($application_details as $items)
                        @if($items->upload_document_status=='1')
                        <a href="#documents" data-toggle="tab" data-ref-no="{{ $items->id }}" class="nav-link document-link">Documenytuiiyyuts</a>
                        @endif
                        @endforeach
                    </li>

                </ul>

            </div>
        </div>
    </div>
    <div class="tab-content">
        <!-- Profile Info Tab -->
        <div id="application_details" class="pro-overview tab-pane fade show active">
            <div class="row">
                <div class="col-md-6 d-flex">
                    <div class="card profile-box flex-fill">
                        <div class="card-body">
                            @if ($firstItem && $firstItem->applicant_type !== null)
                            @if ($firstItem->applicant_type === 'NA')
                            <h3 class="card-title">Informations</h3>
                            @else
                            <h3 class="card-title">{{ $firstItem->applicant_type }} Informations</h3>
                            @endif
                            @else
                            <h3 class="card-title">Informations</h3>
                            @endif
                            @if($firstItem && $firstItem->applicant_type == "Company" && $firstItem!='NA')
                            <ul class="personal-info">
                                <li>
                                    <div class="title">{{ $firstItem->applicant_type }} Name</div>
                                    @if (!empty($firstItem->company_name))
                                    <div class="text">{{ $firstItem->company_name}}</div>
                                    @else
                                    <div class="text">N/A</div>
                                    @endif
                                </li>

                                <li>
                                    <div class="title">CIN No. </div>
                                    @if (!empty($firstItem->cin))
                                    <div class="text">{{ $firstItem->cin }}</div>
                                    @else
                                    <div class="text">N/A</div>
                                    @endif
                                </li>
                                <li>
                                    <div class="title">PAN No.</div>
                                    @if (!empty($firstItem->pan))
                                    <div class="text">{{ $firstItem->pan }}</div>
                                    @else
                                    <div class="text">N/A</div>
                                    @endif
                                </li>
                                <li>
                                    <div class="title">Address</div>
                                    @if (!empty($firstItem->address))
                                    <div class="text">{{ $firstItem->address }}</div>
                                    @else
                                    <div class="text">N/A</div>
                                    @endif
                                </li>
                                <li>

                                </li>
                            </ul>
                            @elseif($firstItem && $firstItem->applicant_type == "Individual" && $firstItem!='NA')

                            <ul class="personal-info">
                                <li>
                                    <div class="title">{{ $firstItem->applicant_type }} Name</div>
                                    @if (!empty( $cofounder_details[0]->name))
                                    <div class="text">{{ $cofounder_details[0]->name}}</div>
                                    @else
                                    <div class="text">N/A</div>
                                    @endif
                                </li>
                                <li>
                                    <div class="title">Contact Number</div>
                                    @if (!empty($cofounder_details[0]->contact_number ))
                                    <div class="text">{{ $cofounder_details[0]->contact_number}}</div>
                                    @else
                                    <div class="text">N/A</div>
                                    @endif
                                </li>
                                <li>
                                    <div class="title">Email </div>
                                    @if (!empty($cofounder_details[0] ->email ))
                                    <div class="text">{{$cofounder_details[0] ->email }}</div>
                                    @else
                                    <div class="text">N/A</div>
                                    @endif
                                </li>
                                <li>
                                    <div class="title">PAN No.</div>
                                    @if (!empty($cofounder_details[0]->pan_no ))
                                    <div class="text">{{$cofounder_details[0]->pan_no }}</div>
                                    @else
                                    <div class="text">N/A</div>
                                    @endif
                                </li>
                                <li>
                                    <div class="title">LinkedIn URL</div>
                                    @if (!empty($cofounder_details[0]->linkedin_profile_url ))
                                    <div class="text">{{$cofounder_details[0]->linkedin_profile_url }}</div>
                                    @else
                                    <div class="text">N/A</div>
                                    @endif
                                </li>
                            </ul>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-6 d-flex">
                    <div class="card profile-box flex-fill">
                        <div class="card-body">
                            <h3 class="card-title text-center">Uploaded Documents</h3>
                            <ul class="list-group">
                                <li class="list-group-item list-group-item-action" style="padding-right: 45px;">
                                    NOC (from current incubator)
                                    <span class="float-right text-sm text-muted">
                                        @if (!empty($firstItem->incubated_noc))

                                        <a href="#" class="view-file" style="color:brown" data-toggle="modal" data-target="#dynamicFileModal" data-file-url="{{ route('viewDocuments', ['filename' =>  $items->incubated_noc ]) }}">View</a>
                                        @else
                                        <a href="#">N/A</a>

                                        @endif
                                    </span>
                                </li>
                                <li class="list-group-item list-group-item-action" style="padding-right: 45px;">
                                    Pitch-in Presentation
                                    <span class="float-right text-sm text-muted">
                                        @if (!empty($firstItem->presentation_file))

                                        <a href="#" class="view-file" style="color:brown" data-toggle="modal" data-target="#uniqueFileModal" data-file-url="{{ route('viewDocuments', ['filename' => $items->presentation_file]) }}">View</a>
                                        @else
                                        <a href="#">N/A</a>

                                        @endif     
                                    </span>
                                </li>
                                <li class="list-group-item list-group-item-action" style="padding-right: 45px;">
                                    DPIIT certificate 

                                    <span class="float-right text-sm text-muted">
                                        @if (!empty($firstItem->information_file))

                                        <a href="#" class="view-file" style="color:brown" data-toggle="modal" data-target="#uniqueFileModal" data-file-url="{{ route('viewDocuments', ['filename' => $firstItem->information_file]) }}">View</a>
                                        @else
                                        <a href="#">N/A</a>

                                        @endif </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

</div>

</div>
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
    var errorMessage = {!!json_encode(session('error_message')) !!};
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
    var warningMessage = {!!json_encode(session('warning_message')) !!};
    console.log('Warning Message:', warningMessage); // Output to console
    Swal.fire({
        icon: 'warning',
        title: 'Warning',
        text: warningMessage || 'An error occurred.',
        confirmButtonText: 'OK'
    });
</script>
@endif


@endsection
<!-- /Page Wrapper -->
