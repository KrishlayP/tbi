@extends('layouts.master')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/incubatee-details.css') }}?v={{ file_exists(public_path('assets/css/incubatee-details.css')) ? filemtime(public_path('assets/css/incubatee-details.css')) : '1' }}">
@endsection
@section('content')
@include('incubation.incubateeUpdateModal')
@include('startup.incubatedstartupmodal')
@include('program.programmodal')


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
    .company-profile-card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #e1e1e1;
        border-radius: 8px;
        background-color: #ffffff;
    }
</style>  
@php
    $i = 1;
    $assignedVertical=null;
    $copyrightCount=0;
    $mentorCount=0;
    $patentCount=0;
    $awardCount=0;

    $logedin_users_email = Auth::user()->email;
    $count = $startup_founders->count();
    $role_name = Auth::user()->role_name;
    $firstItem = $startup_founders->first();
    $incubationFormItem = $incubation_details->first(); 
 
    if($firstItem->applicant_type != 'NA'){

        $assignDepartment = $incubationFormItem->department;
        if (strpos($assignDepartment, ',') !== false) {
        $departmentValues = explode(',', $assignDepartment);
        $lastDepartment = trim(end($departmentValues)); // Get the last department value and trim any spaces
        } else {
        $lastDepartment = trim($assignDepartment); // No commas, use the department as is and trim any spaces
        }
        // Determine assigned vertical based on the vertical switch status
        
        $assignedVertical = $incubationFormItem->vertical_switch_status == '1' ? $lastDepartment : $incubationFormItem->department;
        //print_r($assignedVertical);
    }

    $financialYears = getFinacialYearByStartupId($firstItem->startup_id);
    $EquityDetails = getEquityByStartupId($firstItem->startup_id);

    $getAgreementDetails = getAgreementDetails($firstItem->startup_id);

    if ($getAgreementDetails->isNotEmpty()) {
    $agreementDate = $getAgreementDetails->first()->agreement_date;
    $expiry_date = $getAgreementDetails->first()->expiry_date;
    }

    $document = getDocumentById($firstItem->startup_id);
    $pitchDeck = $document->first();

    $mentorDetails = getMentorByStartupId($firstItem->startup_id);
    $mentorCount = $mentorDetails->count();

    $awardDetails = getAwardsByStartupId($firstItem->startup_id);
    $awardCount = $awardDetails->count();

    $patentDetails = getPatentByStartupId($firstItem->startup_id);
    $patentCount = $patentDetails->count();

    $copyrightDetails = getCopyrightByStartupId($firstItem->startup_id);
    $copyrightCount = $copyrightDetails->count();
    $associated_program = getProgramsById($firstItem->startup_id);

@endphp

{{-- message --}}
{!! Toastr::message() !!}
 
<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid incubation-details-page">

        <!-- Page Header -->
        <div class="startup-detail-hero" style="display: flex; align-items: center; gap: 10px;">

        @if (!empty($firstItem) && empty($firstItem->company_logo))
        
            <img style="height: 64px; width: 64px; border-radius: 50%; object-fit: contain;" src="{{ asset('assets/images/default-entity.png') }}">
            @elseif (!empty($firstItem) && !empty($firstItem->company_logo))
                <img style="height: 150px; width: 200px; border-radius: 50%; object-fit: contain;" src="{{ url('storage/uploads/incubationApplication/incubation_documents/'.basename($firstItem->company_logo)) }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'">
            @else
                <img style="height: 64px; width: 64px; border-radius: 50%; object-fit: contain;" src="{{ asset('assets/images/default-entity.png') }}">
            @endif

            <div class="startup-detail-heading">
                <h2 style="margin-bottom: 0; padding-bottom: 4px;">{{ $firstItem->startup_name ?? 'null' }}</h2>
                <strong><div style="color: gray;">
                    {{ $firstItem->incubation_ref_no ?? '' }}&nbsp;&nbsp;</div>
                </strong>
            </div>
            <div class="startup-detail-actions">
                <button type="button" class="application-timeline-trigger" id="applicationTimelineTrigger" aria-controls="applicationTimelineDrawer" aria-expanded="false">
                    <i class="la la-history" aria-hidden="true"></i>
                    <span>Application Timeline</span>
                    <span class="application-timeline-trigger-count">{{ $applicationTimeline['completed'] }}/{{ $applicationTimeline['total'] }}</span>
                </button>
                @if (!empty($associated_program))
                <a href="{{ route('program/programapplication') }}" class="startup-detail-back">Back</a>
                @else
                <a href="{{ route('incubation/applicationform') }}" class="startup-detail-back">Back</a>
                @endif
            </div>
        </div> 

        <div class="application-timeline-backdrop" id="applicationTimelineBackdrop" hidden></div>
        <aside class="application-timeline-drawer" id="applicationTimelineDrawer" aria-hidden="true" aria-labelledby="applicationTimelineTitle">
            <div class="application-timeline-header">
                <div>
                    <span class="application-timeline-kicker">{{ $applicationTimeline['type'] }}</span>
                    <div class="application-timeline-title-line">
                        <h3 id="applicationTimelineTitle">Application Timeline</h3>
                        <p>{{ $firstItem->incubation_ref_no ?? '' }}</p>
                    </div>
                </div>
                <button type="button" class="application-timeline-close" id="applicationTimelineClose" aria-label="Close application timeline">
                    <i class="la la-times" aria-hidden="true"></i>
                </button>
            </div>

            <div class="application-timeline-summary">
                <div class="application-timeline-current">
                    <strong><span>Current Step:</span> {{ $applicationTimeline['current_step'] }}</strong>
                    @if($applicationTimeline['days_in_current_step'] !== null)
                    <small><i class="la la-clock" aria-hidden="true"></i> In this step for {{ $applicationTimeline['days_in_current_step'] }} {{ $applicationTimeline['days_in_current_step'] === 1 ? 'day' : 'days' }}</small>
                    @else
                    <small>Stage start date is not recorded</small>
                    @endif
                </div>
                <div class="application-timeline-progress-card">
                    <strong>{{ $applicationTimeline['completed'] }}/{{ $applicationTimeline['total'] }} <span>Completed</span></strong>
                    <div class="application-timeline-progress-track"><span style="width: {{ $applicationTimeline['total'] > 0 ? ($applicationTimeline['completed'] / $applicationTimeline['total']) * 100 : 0 }}%"></span></div>
                    <small>{{ $applicationTimeline['remaining'] }} Remaining</small>
                </div>
            </div>

            <div class="application-timeline-list">
                @foreach($applicationTimeline['steps'] as $timelineStep)
                <article class="application-timeline-step is-{{ $timelineStep['state'] }}">
                    <div class="application-timeline-marker">
                        @if($timelineStep['state'] === 'complete')
                        <i class="la la-check" aria-hidden="true"></i>
                        @else
                        <span>{{ str_pad($timelineStep['number'], 2, '0', STR_PAD_LEFT) }}</span>
                        @endif
                    </div>
                    <div class="application-timeline-step-body">
                        <div class="application-timeline-step-title">
                            <h4>{{ $timelineStep['label'] }}</h4>
                            <span>{{ ucfirst($timelineStep['state']) }}</span>
                        </div>
                        <p>{{ $timelineStep['description'] }}</p>
                        <div class="application-timeline-meta">
                            @if($timelineStep['approver'])
                            <span><i class="la la-user-check" aria-hidden="true"></i> {{ $timelineStep['state'] === 'complete' ? $timelineStep['actor_label'] : 'Assigned to' }} {{ $timelineStep['approver'] }}</span>
                            @elseif($timelineStep['state'] === 'complete')
                            <span><i class="la la-user" aria-hidden="true"></i> {{ $timelineStep['actor_label'] }} not recorded</span>
                            @endif
                            @if($timelineStep['date'])
                            <span><i class="la la-calendar" aria-hidden="true"></i> {{ \Carbon\Carbon::parse($timelineStep['date'])->format('d M Y') }}</span>
                            @elseif($timelineStep['state'] === 'complete')
                            <span><i class="la la-calendar" aria-hidden="true"></i> Date not recorded</span>
                            @endif
                            <span><i class="la la-clock" aria-hidden="true"></i>
                                @if($timelineStep['duration_days'] !== null)
                                    {{ $timelineStep['duration_days'] }} {{ $timelineStep['duration_days'] === 1 ? 'day' : 'days' }} in this step
                                @else
                                    Duration not recorded
                                @endif
                            </span>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </aside>
        <br>
        @if (isset($incubationFormItem))
        @if(in_array('Incubatees', $userRoles))
        <div class="px-3 py-2 mb-2" style="border: 1px solid rgb(223, 226, 232); border-radius: 2vh;">
            <div>
                <div class="mb-2">
                    @foreach ($incubation_process_details as $incubationProcessItems)
                    @php
                    $progressPercentage = 0;
                    // Ensure incubationProcessItems is an object
                    if (is_object($incubationProcessItems)) {
                    // Determine progress based on different conditions
                    if ($incubationProcessItems->incubationManager_action == 0) {
                    $progressPercentage = 10;
                    } elseif ($incubationProcessItems->incubationManager_action == 1 && $incubationProcessItems->switched_vertical_head_action == 0) {
                    $progressPercentage = 20;
                    } elseif ($incubationProcessItems->feedback_status == 0 && $incubationProcessItems->switched_vertical_head_action == 1 && $incubationProcessItems->incubationManager_action == 1) {
                    $progressPercentage = 20;
                    } elseif ($incubationProcessItems->feedback_status == 1 && $incubationProcessItems->feedback_override_status == 0 && $incubationProcessItems->l3_action == 0) {
                    $progressPercentage = 25;
                    } elseif ($incubationProcessItems->feedback_override_status == 1 && $incubationProcessItems->feedback_status == 1 && $incubationProcessItems->l3_action == 0) {
                    $progressPercentage = 30;
                    } elseif ($incubationProcessItems->l3_action == 1 && $incubationProcessItems->upload_document_status == 0) {
                    $progressPercentage = 50;
                    } elseif ($incubationProcessItems->upload_document_status == 1 && $incubationProcessItems->document_satisfaction_status == 0) {
                    $progressPercentage = 60;
                    } elseif ($incubationProcessItems->upload_document_status == 1 && $incubationProcessItems->document_satisfaction_status == 2) {
                    $progressPercentage = 60;
                    } elseif ($incubationProcessItems->document_satisfaction_status == 1 && $incubationProcessItems->mom_upload_status == 0) {
                    $progressPercentage = 70;
                    } elseif ($incubationProcessItems->mom_upload_status == 1 && $incubationProcessItems->mou_upload_status == 0) {
                    $progressPercentage = 80;
                    } elseif ($incubationProcessItems->mou_upload_status == 1 && $incubationProcessItems->l3_final_action == 0) {
                    $progressPercentage = 90;
                    } elseif ($incubationProcessItems->application_status == 2 && $incubationProcessItems->l3_final_action == 2) {
                    $progressPercentage = 0;
                    } else {
                    $progressPercentage = 100;
                    }
                    } else {
                    $progressPercentage = 0;
                    }
                    @endphp

                    <div class="progress" style="height: 20px; margin-bottom: 10px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $progressPercentage }}%;" aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $progressPercentage }}%
                        </div>
                    </div>
                    @endforeach
                </div>

                <div>
                    <div role="button" tabindex="0"><i class="simple-icon-arrow-down"></i><span class="ms-1 text-danger">&nbsp;Application Status</span></div>
                    <div class="collapse show" style="">
                        <div class="table-responsive">
                            <table class="table table-striped custom-table mb-0" id="incubatees" style="width:100%">
                            <thead>
                                @foreach ($incubation_details as $items)
                                <tr>
                                    <th>#</th>
                                    <th class="text-center">Action</th>
                                    <th>Reference #</th>
                                    <th>Company/Individual</th>
                                    <th>Applied Date</th>
                                    <th>Applicant Type</th>
                                    <th>Pitch Deck</th>
                                    @if($items->equity_revenue_sharing_action == 1)
                                    <th>Status</th>
                                    @elseif($items->equity_revenue_sharing_action == 1 && $items->upload_document_status == 0)
                                    <th>Status</th>
                                    @elseif($items->equity_revenue_sharing_action == 2 && $items->upload_document_status == 0)
                                    <th>Status</th>
                                    @elseif (in_array($items->l3_final_action, [1, 2]))
                                    <th>Status</th>
                                    @endif

                                    <th>Domain</th>
                                    <th>Assigned For</th>
                                </tr>
                                @endforeach
                            </thead>
                            <tbody>
                                @foreach ($incubation_details as $items)

                                @php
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
                                    @if(in_array('Incubatees', $userRoles))
                                    
                                  <td class="text-right">
    @if (in_array($items->equity_revenue_sharing_action, [1]))
        @if (!empty($associated_program)) 

        <a class="dropdown btn btn-sm btn-outline-success rounded-pill px-3 py-1 font-weight-semibold shadow-sm action-button program_equity_sharing"
           data-toggle="modal"
           data-id="{{ $items->id }}"
           data-ref-no="{{ $items->incubation_ref_no }}"
           data-equity_revenue_sharing="{{ $items->equity_revenue_sharing }}"
           data-application-id="{{ $items->id }}"
           data-all-departments="{{ implode(',', $allDepartments) }}"
           data-target="#program_equity_sharing">
            <i class="fa fa-toggle-on mr-2"></i> Accept T&C Program
        </a>
        @else
        <a class="dropdown btn btn-sm btn-outline-success rounded-pill px-3 py-1 font-weight-semibold shadow-sm action-button equity_sharing"
           data-toggle="modal"
           data-id="{{ $items->id }}"
           data-ref-no="{{ $items->incubation_ref_no }}"
           data-equity_revenue_sharing="{{ $items->equity_revenue_sharing }}"
           data-application-id="{{ $items->id }}"
           data-all-departments="{{ implode(',', $allDepartments) }}"
           data-target="#equity_sharing">
            <i class="fa fa-toggle-on mr-2"></i> Accept T&C 
        </a>
        @endif

    @else

        @if(
            in_array($items->l3_action, [1]) &&
            $items->application_status == '1' &&
            $items->document_satisfaction_status != '1' &&
            $items->equity_revenue_sharing_action == '2' &&
            (is_null($items->unsatifaction_reason) || $items->unsatifaction_reason == '')
        )
            <a class="dropdown btn btn-sm btn-outline-primary rounded-pill px-3 py-1 font-weight-bold shadow-sm leaveDelete"
               data-id="{{ $items->id }}"
               data-ref-no="{{ $items->incubation_ref_no }}"
               data-application-id="{{ $items->startup_id }}"
               href="#"
               data-toggle="modal"
               data-target="#re_upload_documents">
                <i class="fa fa-upload mr-2"></i> Upload Documents
            </a>
        @elseif(
            in_array($items->l3_action, [1]) &&
            $items->application_status == '1' &&
            $items->document_satisfaction_status == '2' &&
            $items->upload_document_status == '1' &&
            $items->equity_revenue_sharing_action == '2' &&
            $items->unsatifaction_reason != 'NULL'
        )
            <a class="btn btn-sm btn-outline-warning rounded-pill px-3 py-1 font-weight-semibold shadow-sm action-button"
               href="{{ url('form/incubation_docReview/' . $items->startup_id) }}">
                <i class="fa fa-toggle-on mr-2"></i> Re-upload Document
            </a>
        @else
            <span class="text-muted font-weight-semibold">
                <i class="fa fa-toggle-on mr-2"></i> N/A
            </span>
        @endif
    @endif
</td>



                                    @else
                                    <td>N/A</td>
                                    @endif
                                    <td>
                                        <a href="#">
                                            {{ $items->incubation_ref_no }}
                                        </a>
                                    </td>
                                    <td>{{ $items->startup_name }}</td>
                                    <td>{{ $items->apply_date }}</td>
                                    <td>{{ $items->applicant_type }}</td>
                                    <td>
                                  
                                    <a href="#" class="btn btn-outline-info view-file" 
                                    data-toggle="modal" 
                                    data-target="#uniqueFileModal" 
                                    data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->pitch_deck)]) }}">
                                    <i class="la la-file-pdf-o"></i> View
                                    </a>
                                    </td>
                                    <!-- changee -->
                                    @if($items->equity_revenue_sharing_action == 1 || (($items->equity_revenue_sharing_action == 1|| $items->equity_revenue_sharing_action == 2) && $items->upload_document_status == 0)||(in_array($items->l3_final_action, [1, 2])) )
                                    <td>
                                        @if($items->equity_revenue_sharing_action == '1' && $items->upload_document_status == '0')
                                        <span style="color: green;">Pending<sup class="badge bg-inverse-danger">Equity-Revenue Sharing</sup></span><br>
                                        Equity-Revenue by PIC: {{ $items->equity_revenue_sharing }}
                                        @elseif($items->equity_revenue_sharing_action == '2' && $items->application_status == '0')
                                        <span style="color: green;">Accepted<sup class="badge bg-inverse-danger">Equity-Revenue Sharing</sup></span><br>
                                        <span style="color: green;">Pending<sup class="badge bg-inverse-danger">Approval From PIC</sup></span>
                                        @elseif($items->equity_revenue_sharing_action == '2' && $items->application_status == '1' && $items->l3_final_action == '0')
                                        <span style="color: green;">Accepted<sup class="badge bg-inverse-danger">Equity-Revenue Sharing</sup></span><br>
                                        <span style="color: green;">Approved<sup class="badge bg-inverse-danger">Approval From PIC</sup></span>
                                        @elseif($items->equity_revenue_sharing_action == '2' && $items->application_status == '2' && $items->l3_final_action == '0')
                                        <span style="color: green;">Accepted<sup class="badge bg-inverse-danger">Equity-Revenue Sharing</sup></span><br>
                                        <span style="color: green;">Rejected<sup class="badge bg-inverse-danger">Approval From PIC</sup></span>
                                        @elseif($items->equity_revenue_sharing_action == '3' && $items->l3_final_action == '0')
                                        <span style="color: green;">Rejected<sup class="badge bg-inverse-danger">Equity-Revenue Sharing</sup></span>
                                        @elseif($items->l3_final_action == '1')
                                        <span style="color: green;">Incubated</span>
                                        @elseif($items->l3_final_action == '2')
                                        <span style="color: red;">Rejected</span>
                                        @endif
                                    </td>
                                    @endif

                                    <td>{{ $items->department != '' ? $assignedVertical : 'None' }}</td>

                                <td>
                                    @if($items->equity_revenue_sharing_action == 1 && $items->upload_document_status == 0)
                                    Equity-Revenue acceptance
                                    @elseif($items->equity_revenue_sharing_action == 2 && $items->upload_document_status == 0)
                                    Document Upload
                                    @else
                                    Internal Process
                                    @endif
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
        @endif
        @endif
        
        @if(!in_array('Incubatees', $userRoles))

        @php
        if ($incubationFormItem !== null && $incubationFormItem->department !== null) {
                    $departmentArray = explode(',', $incubationFormItem->department);
                    $lastDepartment = end($departmentArray);
                    $lastDepartment = trim($lastDepartment);
        }
        if ($incubationFormItem !== null){
            
                $PM_name = getNameByUserID($incubationFormItem->portfolioManager_id);
                $incubationManagerName = getNameByUserID($incubationFormItem->incubationManager_id);
                $appHandenledByVH = getNameByUserID($incubationFormItem->assigned_vertical_head_id);

                $verticalHeadName = getVerticalHeadNameByDept($incubationFormItem->domain);
                if ($verticalHeadName && is_array($verticalHeadName)) {
                // Proceed to access the array safely
                $verticalHead = $verticalHeadName['vertical_head_name'];
                } else {
                    // Handle the case where the function returns false
                    Log::warning('No vertical head name found for domain: ' . $incubationFormItem->domain);
                    $verticalHead = null; // or provide a default value if necessary
                }
        }
      
        @endphp

        <div class="card border-0 shadow-lg p-4 mb-4 rounded-3 startup-summary-card" style="background-color: #ffffff; border: 2px solid #007bff; box-shadow: 0px 4px 12px rgba(0, 123, 255, 0.2);">
            <div class="row mb-3">
                <!-- Left Section: Domain, Incubation Info -->
                <div class="col-md-5">
                    <ul class="list-unstyled">
                        <li><strong>Email:</strong> {{ $firstItem->email}}</li>
                        @if(!empty($firstItem->domain))
                        <li><strong>Domain Name:</strong> {{ $firstItem->domain ?? 'NA' }}</li>
                        @endif
                        @if(!empty( $incubationFormItem->applicant_type))
                        <li><strong>Incubated As:</strong> {{ $incubationFormItem->applicant_type ?? 'NA' }}</li>
                        @endif
                        @if(!empty( $incubationFormItem->already_incubated))
                        <li><strong>Associated with other TBI/Incubator:</strong> {{ $incubationFormItem->already_incubated ?? 'NA' }}</li>
                        @endif
                    </ul>
                </div>

                <div class="col-md-7">
    <ul class="list-unstyled">

        @if(!empty($incubationFormItem->incubated_name))
            <li>
                <strong>Incubator Name:</strong>
                {{ $incubationFormItem->incubated_name }}
            </li>
        @endif

        @if(!empty($incubationManagerName))
            <li>
                <strong>Incubation Manager Name:</strong>
                {{ $incubationManagerName }}
            </li>
        @endif

        @if(!empty($verticalHeadName))
            <li>
                <strong>Vertical Head Name:</strong>
                {{ $verticalHead }}
            </li>
             @php
    $vhName = is_array($verticalHeadName)
        ? ($verticalHeadName['vertical_head_name'] ?? reset($verticalHeadName))
        : $verticalHeadName;

    $handledBy = is_array($appHandenledByVH)
        ? ($appHandenledByVH['vertical_head_name'] ?? reset($appHandenledByVH))
        : $appHandenledByVH;
@endphp

@if(
    !empty($handledBy) &&
    strtolower(trim($vhName)) != strtolower(trim($handledBy))
)
    <li>
        <strong>Application Handled by:</strong>
        {{ $handledBy }}

        <span class="text-muted">
            (Application handled by previous Vertical Head)
        </span>
    </li>
@endif
        @endif


        @if(!empty($firstItem->portfolio_manager))
            <li>
                <strong>Portfolio Manager Name:</strong>
                {{ $firstItem->portfolio_manager }}
            </li>
        @endif

    </ul>
</div>
            </div>

            <!-- Progress Section -->
            <div class="progress-section mb-4">
                @foreach ($incubation_process_details as $incubationProcessItems)
                @php
                //print_r($incubationProcessItems);
                $progressPercentage = 0;
                if (is_object($incubationProcessItems)) {
                    if($incubationFormItem->status != 'Incubated' || $incubationFormItem->status != 'Graduated'){
                    // Determine progress based on different conditions
                    if ($incubationProcessItems->incubationManager_action == 0) {
                    $progressPercentage = 10;
                    } elseif ($incubationProcessItems->incubationManager_action == 1 && $incubationProcessItems->switched_vertical_head_action == 0) {
                    $progressPercentage = 20;
                    } elseif ($incubationProcessItems->feedback_status == 0 && $incubationProcessItems->switched_vertical_head_action == 1 && $incubationProcessItems->incubationManager_action == 1) {
                    $progressPercentage = 20;
                    } elseif ($incubationProcessItems->feedback_status == 1 && $incubationProcessItems->feedback_override_status == 0 && $incubationProcessItems->l3_action == 0) {
                    $progressPercentage = 25;
                    } elseif ($incubationProcessItems->feedback_override_status == 1 && $incubationProcessItems->feedback_status == 1 && $incubationProcessItems->l3_action == 0) {
                    $progressPercentage = 30;
                    } elseif ($incubationProcessItems->l3_action == 1 && $incubationProcessItems->upload_document_status == 0) {
                    $progressPercentage = 50;
                    } elseif ($incubationProcessItems->upload_document_status == 1 && $incubationProcessItems->document_satisfaction_status == 0) {
                    $progressPercentage = 60;
                    } elseif ($incubationProcessItems->upload_document_status == 1 && $incubationProcessItems->document_satisfaction_status == 2) {
                    $progressPercentage = 60;
                    } elseif ($incubationProcessItems->document_satisfaction_status == 1 && $incubationProcessItems->mom_upload_status == 0) {
                    $progressPercentage = 70;
                    } elseif ($incubationProcessItems->mom_upload_status == 1 && $incubationProcessItems->mou_upload_status == 0) {
                    $progressPercentage = 80;
                    } elseif ($incubationProcessItems->mou_upload_status == 1 && $incubationProcessItems->l3_final_action == 0) {
                    $progressPercentage = 90;
                    } elseif ($incubationProcessItems->application_status == 2 && $incubationProcessItems->l3_final_action == 2) {
                    $progressPercentage = 0;
                    } else {
                    $progressPercentage = 100;
                    }
                } else {
                    $progressPercentage = 100;
                    }  
                    } else {
                    // Handle case where $incubationProcessItems is not an object
                    $progressPercentage = 0;
                    }
                @endphp

                <div class="progress rounded-3 mb-3" style="height: 24px;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $progressPercentage }}%;" aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0" aria-valuemax="100">
                        <span class="fw-bold">{{ $progressPercentage }}%</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        <br>
        <div class="startup-detail-tabs" style="width: 100%; height: 30px; white-space: nowrap; overflow: hidden;">
            <div id="company_profile" class="step-link" style="display: inline-block; width: 10.5%; text-align: center; line-height: 30px; height: 30px; position: relative; margin: 0 0.25%; transition: all 0.8s;" data-target="companyprofile">
                <a href="#" style="text-decoration: none; color: inherit;">
                    <div class="upper-triangle" style="position: absolute; height: 50%; width: 100%; top: 0; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div class="lower-triangle" style="position: absolute; height: 50%; width: 100%; top: 50%; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(-45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div style="position: relative; z-index: 1;">Company Profile</div>
                </a>
            </div>
            <div id="CoFounders" class="step-link" style="display: inline-block; width: 10.5%; text-align: center; line-height: 30px; height: 30px; position: relative; margin: 0 0.25%; transition: all 0.8s;" data-target="cofounders">
                <a href="#cofounders" style="text-decoration: none; color: inherit;">
                    <div class="upper-triangle" style="position: absolute; height: 50%; width: 100%; top: 0; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div class="lower-triangle" style="position: absolute; height: 50%; width: 100%; top: 50%; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(-45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div style="position: relative; z-index: 1;">Co Founders</div>
                </a>
            </div>
            
            <div id="Analytics" class="step-link" style="display: inline-block; width: 10.5%; text-align: center; line-height: 30px; height: 30px; position: relative; margin: 0 0.25%; transition: all 0.8s;" data-target="analytics">
                <a href="#analytics" style="text-decoration: none; color: inherit;">
                    <div class="upper-triangle" style="position: absolute; height: 50%; width: 100%; top: 0; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div class="lower-triangle" style="position: absolute; height: 50%; width: 100%; top: 50%; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(-45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div style="position: relative; z-index: 1;">Analytics</div>
                </a>
            </div>
            <div id="IncubationAgreements" class="step-link" style="display: inline-block; width: 10.5%; text-align: center; line-height: 30px; height: 30px; position: relative; margin: 0 0.25%; transition: all 0.8s;" data-target="incubationagreements">
                <a href="#incubationagreements" style="text-decoration: none; color: inherit;">
                    <div class="upper-triangle" style="position: absolute; height: 50%; width: 100%; top: 0; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div class="lower-triangle" style="position: absolute; height: 50%; width: 100%; top: 50%; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(-45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div style="position: relative; z-index: 1;">Incubation Agreements</div>
                </a>
            </div>
            <div id="buttonMOMUpload1" class="step-link" style="display: inline-block; width: 10.5%; text-align: center; line-height: 30px; height: 30px; position: relative; margin: 0 0.25%; transition: all 0.8s;" data-target="financials_details">
                <a href="#financials_details" style="text-decoration: none; color: inherit;">
                    <div class="upper-triangle" style="position: absolute; height: 50%; width: 100%; top: 0; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div class="lower-triangle" style="position: absolute; height: 50%; width: 100%; top: 50%; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(-45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div style="position: relative; z-index: 1;">Financials</div>
                </a>
            </div>
            <div id="fundinghistory" class="step-link" style="display: inline-block; width: 10.5%; text-align: center; line-height: 30px; height: 30px; position: relative; margin: 0 0.25%; transition: all 0.8s;" data-target="funding_history">
                <a href="#funding_history" style="text-decoration: none; color: inherit;">
                    <div class="upper-triangle" style="position: absolute; height: 50%; width: 100%; top: 0; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div class="lower-triangle" style="position: absolute; height: 50%; width: 100%; top: 50%; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(-45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div style="position: relative; z-index: 1;">Funding History</div>
                </a>
            </div>
           
            @if($firstItem->applicant_type != 'NA')

            <div id="documentation" class="step-link" style="display: inline-block; width: 10.5%; text-align: center; line-height: 30px; height: 30px; position: relative; margin: 0 0.25%; transition: all 0.8s;" data-target="documents">
                <a href="#documents" style="text-decoration: none; color: inherit;">
                    <div class="upper-triangle" style="position: absolute; height: 50%; width: 100%; top: 0; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div class="lower-triangle" style="position: absolute; height: 50%; width: 100%; top: 50%; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(-45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div style="position: relative; z-index: 1;">Documentation</div>
                </a>
            </div>

           

            <div id="application" class="step-link" style="display: inline-block; width: 10.5%; text-align: center; line-height: 30px; height: 30px; position: relative; margin: 0 0.25%; transition: all 0.8s;" data-target="startup_information">
                <a href="#startup_information" style="text-decoration: none; color: inherit;">
                    <div class="upper-triangle" style="position: absolute; height: 50%; width: 100%; top: 0; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div class="lower-triangle" style="position: absolute; height: 50%; width: 100%; top: 50%; left: 0; background: rgba(0, 0, 0, 0.2); transform: skew(-45deg); transition: all 0.8s; z-index: -1;"></div>
                    <div style="position: relative; z-index: 1;">Application</div>
                </a>
            </div>
            @endif
        </div>
        <!------------------------------------------------------company profile------------------------------------------------------------------------------------------------------------------->
        @php //print_r( $department);// print_r($userRoles); @endphp
        @foreach ($company_details as $items) 
        <div class="rounded-lg bg-light p-4 company-profile-card" id="companyprofile">
            <div class="profile-card">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="company_profile">
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <div class="section-title" style="color: #007bff;">Company Profile</div>

                            @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles)) 
                            <a class="dropdown action-button editCompanyProfileByPM ml-auto" data-toggle="modal" data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $items->id }}" data-target="#editCompanyProfileByPM" style="color: #007bff; text-decoration: none;">
                            <i class="fa fa-edit mr-1"></i>Edit</a>
                            @endif

                        </div>
                        <div class="row pt-4">
                            <div class="col-sm-4 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="info-title">Startup Logo</div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                                    <a class="dropdown action-button uploadCompanyLogoModal" data-toggle="modal" data-ref-no="{{ $items->incubation_ref_no }}" data-application-id="{{ $firstItem->startup_id }}" data-target="#uploadCompanyLogoModal">
                                        <i class="fa fa-edit mr-1" style="color: #4863A0;"></i>Add Logo
                                    </a>
                                    @else
                                    <a class="dropdown action-button uploadCompanyLogoModal disabled-link" 
                                        data-toggle="modal" 
                                        data-ref-no="{{ $items->incubation_ref_no }}" 
                                        data-application-id="{{ $firstItem->startup_id }}" 
                                        data-target="#uploadCompanyLogoModal" 
                                        aria-disabled="true" 
                                        style="pointer-events: none; opacity: 0.6;">
                                            <i class="fa fa-edit mr-1" style="color: #4863A0;"></i>Add Logo
                                    </a>
                                    @endif
                                </div>
                                <div class="mt-1 info-content" style="color: #6c757d;">
                                    @if(! $items->apply_date)
                                    Not updated yet
                                    @endif

                                </div>
                            </div>
                            <div class="col-sm-4 mb-3">
                            <div class="d-flex align-items-center">
                            <div class="info-title">Apply Date</div></div>
                            <div class="mt-1 info-content" style="color: #4863A0;">{{ $items->apply_date ? date('d F Y', strtotime($items->apply_date)) : 'Not updated yet' }}
                            </div>
                            </div>
                            <div class="col-sm-4 mb-3">
                            <div class="info-title" >Status</div>
                            <div class="mt-1 info-content" style="color: #4863A0;">
                            @if ($items->status == 'New Application')
                                Active
                            @elseif ($items->status == 'Incubated')
                                Incubated
                            @elseif ($items->status == 'Graduated')
                                Graduated
                            @elseif ($items->status == 'Dropped off')
                                Dropped off
                            @else
                                {{ $items->status ?? 'Not updated yet' }}
                            @endif
                        </div>

                        </div>


                            <div class="col-sm-8 mb-3">
                                <div class="info-title" >Company's Description</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">{{ $items->description ?? 'Not updated yet' }}</div>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <div class="info-title" >Company/Startup Stage</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">{{ $items->stage_of_startup ?? 'Not updated yet' }}</div>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <div class="info-title" >Company's Email</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">{{ $items->email_id ?? 'Not updated yet' }}</div>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <div class="info-title" >Company's Contact Number</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">{{ $items->mobile_number ?? 'Not updated yet' }}</div>
                            </div>
                            
                            <div class="col-sm-4 mb-3">
                                <div class="info-title" >Mode Of Incubation</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">{{ $items->mode_of_incubation ?? 'Not updated yet' }}</div>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <div class="info-title" >Agreement Date</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">
                                    {{ isset($agreementDate) ? date('d F Y', strtotime($agreementDate)) : 'Not updated yet' }}
                                </div>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <div class="info-title">Expiry Date</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">
                                    {{ isset($expiry_date) ? date('d F Y', strtotime($expiry_date)) : 'Not updated yet' }}
                                </div>
                            </div>
                            <div class="col-sm-4 mb-3">
                            <div class="info-title">Company's PAN</div>
                            <div class="mt-1 info-content" style="color: #4863A0;">{{ $items->company_pan ?? 'Not updated yet' }}</div>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <div class="info-title">Date Of Incorporation</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">
                                    {{ isset($items->date_of_incorporate) ? date('d F Y', strtotime($items->date_of_incorporate)) : 'Not updated yet' }}
                                </div>
                            </div>

                            <div class="col-sm-4 mb-3">
                                <div class="info-title">Website</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">
                                <a href="{{ $items->website ?? '#' }}" target="_blank" style="color: #3F5199;"> {{ $items->website ?? 'Not updated yet' }}</a>
                                </div>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <div class="info-title" >CIN</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">
                                    {{ $items->cin ?? 'Not updated yet' }}
                                </div>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <div class="info-title">Year of incubation</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">{{ $items->year_of_incubation ?? 'Not updated yet' }}</div>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <div class="info-title">Is Women Led</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">
                                    {{ $items->women_promoter == 'Yes' ? 'Yes - ' . ($items->women_promoter_name ?? 'Not updated yet') : 'Not updated yet' }}
                                </div>

                            </div>
                            <div class="col-sm-4 mb-3">
                            <div class="info-title">Employment</div>
                            <div class="mt-1 info-content" style="color: #4863A0;">
                                Permanent: {{ $items->employment_permanent ?? 'Not available' }} <br>
                                Contractual: {{ $items->employment_contractual ?? 'Not available' }}
                            </div>
                        </div>

                            <div class="col-sm-4 mb-3">
                                <div class="info-title">DPIIT</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">{{ $items->dpiit ?? 'Not updated yet' }}</div>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <div class="info-title">Registered Address</div>
                                <div class="mt-1 info-content" style="color: #4863A0;">{{ $items->registered_office_address ?? 'Not updated yet' }}</div>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <div class="info-title">IITK Alumni</div>
                                @if($items->iitk_alumni == 'Alumni')
                                    <div class="mt-1 info-content" style="color: #4863A0;">
                                        {{ 'Alumni - ' . ($items->iitk_alumni_name ?? 'Not updated yet') }}
                                    </div>
                                @else
                                    <div class="mt-1 info-content" style="color: #4863A0;">
                                        Not updated yet
                                    </div>
                                @endif
                          
                        
                           <!--  <div class="col-sm-4 mb-3">
    <div class="info-title" style="color: #4863A0;">Terms and Condition for Incubation :</div>
    <div class="mt-1 info-content">
    <strong>Equity:</strong> 
    {{ isset($equityPercent) ? $equityPercent . '%' : 'Not updated yet' }}
</div>
<div class="mt-1 info-content">
    <strong>Revenue:</strong> 
    {{ isset($revenuePercent) ? $revenuePercent . '%' : 'Not updated yet' }}
</div>

</div> -->

                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

            <!---------------------------------------------------------------------Co-founder/Director/Promoter------------------------------------------------------------------------------------>
            <div class="rounded-lg bg-light p-4 company-profile-card" id="cofounders">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="documentation">
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <div class="title">
                                <h4>Co-founder/Director/Promoter </h4>
                            </div>
                            @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                            <div>
                                <a class="dropdown action-button addCoFounderModal" data-toggle="modal" data-startup-id="{{ $firstItem->startup_id }}" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-target="#addCoFounderModal">
                                    <i class="fa fa-edit mr-1"></i>Add Co-founder/Director/Promoter</a>
                                    @if(in_array('Legal Team', $userRoles))
                                    <a class="dropdown action-button deleteCoFounderModal" data-toggle="modal" data-startup-id="{{ $firstItem->startup_id }}" data-target="#deleteCoFounderModal">
                                    <i class="fa fa-edit mr-1"></i>Delete</a>
                                    @endif
                            </div>
                            @endif

                        </div>
                        <br>
                        <div class="row">
                            @foreach ($startup_founders as $items)
                             <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header d-flex align-items-center">
                                        <div class="initials">
                                            <div class="profile-img">
                                                <a href="#">
                                                    @if (empty($items->founder_image))
                                                    <img class="inline-block rounded img-fluid" id="preview-image" src="{{ asset('assets/images/default-entity.png') }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'">
                                                    @else
                                                    
                                                    <img class="inline-block rounded img-fluid" style="height: 64px; width: 64px; border-radius: 50%; object-fit: contain;" src="{{ asset('storage/uploads/incubationApplication/incubation_documents/' . basename($items->founder_image)) }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'" alt="Founder Image">
                                                    @endif
                                                </a>
                                            </div>
                                        </div>
                                        <div class="info ml-3">
                                            <button type="button" style="color: #3F5199; font-weight: bold; font-style: italic;" class="btn btn-link p-0" title="Sharadchandra Lohokare">{{ $items->name}}</button>
                                            <div class="email" style="color: #17a2b8; font-style: italic; " title="sharadchandra.lohokare@jyoshrobot.com">{{ $items->email }}</div>
                                            <div class="role" style="color: #ffc107; font-style: italic;" title="Founder">{{ $items->position }}</div>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex justify-content-between align-items-center bg-light">
                                    <div class="action-buttons d-flex align-items-center">

                                    <a class="dropdown btn-sm mr-2  viewProfileModal" data-toggle="modal" data-id="{{ $items->id }}" data-startup-id="{{ $items->startup_id }}" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-founder-img="{{ url('storage/uploads/incubationApplication/incubation_documents/'.basename($items->founder_image)) }}" data-target="#viewProfileModal">
                                        <i class="fas fa-eye mr-1"></i> View Profile </a>

                                        @if (!empty($items->cv))
                                            <a href="#" class="btn btn-outline-secondary btn-sm mr-2 view-file" 
                                            data-toggle="modal" 
                                            data-target="#uniqueFileModal" 
                                            data-file-url="{{ route('viewDocuments', ['filename' => $items->cv]) }}">
                                            <i class="fas fa-file-alt mr-1"></i> CV
                                            </a>
                                        @endif

                                        @if (!empty($items->kyc))
                                            <a href="#" class="btn btn-outline-secondary btn-sm mr-2 view-file" 
                                            data-toggle="modal" 
                                            data-target="#uniqueFileModal" 
                                            data-file-url="{{ route('viewDocuments', ['filename' => $items->kyc]) }}">
                                            <i class="fas fa-id-card mr-1"></i> KYC
                                            </a>
                                        @endif

                                    </div>
                                    @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))

                                        <a class="dropdown action-button editFounderModal" data-toggle="modal" data-id="{{ $items->id }}" data-startup-id="{{ $items->startup_id }}" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-target="#editFounderModal">
                                            <i class="fa fa-edit mr-1"></i>Edit </a>
                                            @endif
                                    </div>
                               
<!-- <script>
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
    </script> -->
   


                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <!-------------------------------------------------------------//End Co-founder/Director/Promoter------------------------------->
        

            <div class="rounded-lg bg-light p-4 company-profile-card" id="analytics">
                <div class="card funding-history-card shadow-sm" style="border: 1px solid #dee2e6; border-radius: 0.25rem;">
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-2" style="border-bottom: 1px solid #dee2e6; padding: 1rem;">
                        <h4 class="title">Analytics</h4>
                        @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Select what to add">
                                Add
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="border: 1px solid #ddd; border-radius: 0.25rem; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);">
                                <a class="dropdown action-button addAwardModal" data-toggle="modal" data-startup-id="{{ $firstItem->startup_id }}" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-target="#addAwardModal" style="color: #007bff; font-weight: 500; border-radius: 0.25rem; padding: 10px 15px; text-align: center; display: block; transition: background-color 0.2s ease, color 0.2s ease;">
                                    Add an Award
                                </a>
                                <a class="dropdown action-button addPatentModal" data-toggle="modal" data-startup-id="{{ $firstItem->startup_id }}" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-target="#addPatentModal" style="color: #007bff; font-weight: 500; border-radius: 0.25rem; padding: 10px 15px; text-align: center; display: block; transition: background-color 0.2s ease, color 0.2s ease;">
                                    Add a Patent
                                </a>

                                <a class="dropdown action-button addCopyrightModal" data-toggle="modal" data-startup-id="{{ $firstItem->startup_id }}" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-target="#addCopyrightModal" style="color: #007bff; font-weight: 500; border-radius: 0.25rem; padding: 10px 15px; text-align: center; display: block; transition: background-color 0.2s ease, color 0.2s ease;">
                                    Add a Copyright
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex align-items-center" style="border: none;">
                                        <div class="icon-container bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas fa-lightbulb"></i>
                                        </div>@php
                                        $dataUserRole = is_array($userRoles) ? implode(',', $userRoles) : $userRoles;
                                        $incubation_financialsCount = $incubation_financials->count();
                                        @endphp

                                        <div class="content-container flex-grow-1 ml-3">
                                            <h5 class="mb-1" style="font-size: 1rem; font-weight: 500;">Total Patents</h5>
                                            <p class="text-muted mb-0" style="font-size: 0.875rem;">
                                            <a href="javascript:void(0);" class="patent-link" data-toggle="modal" data-target="#patentDetailsModal" data-startup-id="{{ $firstItem->startup_id }}" data-user-role="{{ is_array($userRoles) ? implode(',', $userRoles) : $userRoles }}" data-email="{{ Auth::user()->email }}" data-count="{{ $patentCount }}" style="color: blue; text-decoration: underline;">
                                                {{ $patentCount }}
                                            </a>

                                            </p>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center" style="border: none;">
                                        <div class="icon-container bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas fa-copyright"></i>
                                        </div>
                                        <div class="content-container flex-grow-1 ml-3">
                                            <h5 class="mb-1" style="font-size: 1rem; font-weight: 500;">Total Copyrights</h5>
                                            <p class="text-muted mb-0" style="font-size: 0.875rem;">
                                                <a href="javascript:void(0);" class="copyright-link" data-toggle="modal" data-target="#copyrightDetailsModal" data-startup-id="{{ $firstItem->startup_id }}" data-user-role="{{ is_array($userRoles) ? implode(',', $userRoles) : $userRoles }}" data-email="{{ Auth::user()->email }}" data-count="{{ $copyrightCount }}" style="color: blue; text-decoration: underline;">
                                                    {{ $copyrightCount }}
                                                </a>
                                            </p>
                                        </div>
                                    </li>
                                    <li class="list-group-item d-flex align-items-center" style="border: none;">
                                        <div class="icon-container bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas fa-trophy"></i>
                                        </div>
                                        <div class="content-container flex-grow-1 ml-3">
                                            <h5 class="mb-1" style="font-size: 1rem; font-weight: 500;">Total Awards</h5>
                                            <p class="text-muted mb-0" style="font-size: 0.875rem;">
                                                <a href="javascript:void(0);" class="award-link" data-startup-id="{{ $firstItem->startup_id }}" data-count="{{ $awardCount }}" style="color: blue; text-decoration: underline;" data-user-role="{{ is_array($userRoles) ? implode(',', $userRoles) : $userRoles }}" data-email="{{ Auth::user()->email }}"  data-target="#awardDetailsModal">
                                                    {{ $awardCount }}
                                                </a>

                                            </p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <script>
                                $(document).ready(function() {
// Handle the click event on the patent link
$('.patent-link').on('click', function () {
    var startupId = $(this).data('startup-id');
    var user_role = $(this).data('user-role');
    var email = $(this).data('email');

 //   alert("kwjwjwj"+user_role);

    // AJAX request to fetch patent details
    $.ajax({
        url: '/get-patent-details', // Replace with your actual route
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            startup_id: startupId,
        },
        success: function (response) {
            var modal = $('#patentDetailsModal');
            var patentCounter = 1;
            console.log('Response:', response);

            // Clear previous table rows
            modal.find('tbody').empty();

            // Populate the table with new data
            $.each(response.patents, function (index, patent) {
              //  alert("lerlrklkrere");

                if( user_role == 'Legal Team' || user_role == 'Incubatees'){
                    var table = modal.find('table');
    var tbody = modal.find('tbody');

    // Check if the table already has a header
    if (table.find('thead').length === 0) {
        table.prepend(
            `<thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Patent Title</th>
                    <th>Patent Number</th>
                    <th>Status of Patent</th>
                    <th>Publication Country</th>
                    <th>Filing Date<br>(YYYY-MM-DD)</th>
                    <th>Action</th>

                </tr>
            </thead>`
        );
    }
                modal.find('tbody').append(
                    `<tr data-patent-id="${patent.id}">
                        <td>${patentCounter}</td>
                        <td class="editable patent-title"><input type="text" class="form-control" value="${patent.patent_title}"></td>
                        <td class="editable patent-number"><input type="text" class="form-control" value="${patent.patent_number}"></td>
                        <td class="editable patent-status"><input type="text" class="form-control" value="${patent.status_of_patent}"></td>
                        <td class="editable patent-country"><input type="text" class="form-control" value="${patent.publication_country}"></td>
                        <td class="editable patent-filing-date"><input type="text" class="form-control" value="${patent.filing_date}"></td>
                       <td>
                            <button class="btn btn-success btn-sm save-btn">Save</button>
                        </td>
                    </tr>`
                );
                }else{
                    var table = modal.find('table');
    var tbody = modal.find('tbody');

    // Check if the table already has a header
    if (table.find('thead').length === 0) {
        table.prepend(
            `<thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Patent Title</th>
                    <th>Patent Number</th>
                    <th>Status of Patent</th>
                    <th>Publication Country</th>
                    <th>Filing Date</th>
                </tr>
            </thead>`
        );
    }
    modal.find('tbody').append(
    '<tr>' +
        '<td>' + patentCounter + '</td>' +
        '<td>' + patent.patent_title + '</td>' +
        '<td>' + patent.patent_number + '</td>' +
        '<td>' + patent.status_of_patent + '</td>' +
        '<td>' + patent.publication_country + '</td>' +
        '<td>' + patent.filing_date + '</td>' +
        '<td><span class="text-muted">View Only</span></td>' +
    '</tr>'
);

                }
                patentCounter++;
            });

            // Show the modal
/*             modal.modal('show');
 */        },
        error: function (error) {
            console.error("Error fetching patent details:", error);
        },
    });
});

// Save button handler
$(document).on('click', '.save-btn', function () {
    var row = $(this).closest('tr');
    var patentId = row.data('patent-id');
    var updatedData = {
        patent_title: row.find('.patent-title input').val(),
        patent_number: row.find('.patent-number input').val(),
        status_of_patent: row.find('.patent-status input').val(),
        publication_country: row.find('.patent-country input').val(),
        filing_date: row.find('.patent-filing-date input').val(),
    };

    // AJAX request to update patent details
    $.ajax({
        url: '/update-patent-details', // Replace with your actual update route
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            patent_id: patentId,
            ...updatedData,
        },
        success: function (response) {
            alert('Patent details updated successfully.');
        },
        error: function (error) {
            console.error("Error updating patent details:", error);
        },
    });
});

// Cancel button handler
$(document).on('click', '.cancel-btn', function () {
    var row = $(this).closest('tr');
    row.find('.editable input').each(function () {
        var originalValue = $(this).attr('value');
        $(this).val(originalValue);
    });
});



                                  // Handle the click event on the copyright link
$('.copyright-link').on('click', function () {
    var startupId = $(this).data('startup-id');
    var userRole = $(this).data('user-role');
    var email = $(this).data('email');
//alert("nefrewrewr"+userRole);
    // AJAX request to fetch copyright details
    $.ajax({
        url: '/get-copyright-details', // Replace with your actual route
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            startup_id: startupId,
        },
        success: function (response) {

            var modal = $('#copyrightDetailsModal');
            var copyrightCounter = 1;

            // Clear previous table rows
            modal.find('tbody').empty();
            console.log('Response:', response);

            // Populate the table with new data
            $.each(response.copyright, function (index, copyright) {
                if (userRole === 'Legal Team' || userRole == 'Incubatees') {
                    var table = modal.find('table');
                    var tbody = modal.find('tbody');
                    // Add table header if not present
                    if (table.find('thead').length === 0) {
                        table.prepend(`
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Copyright Title</th>
                                    <th>Owner Name</th>
                                    <th>Registration Number</th>
                                    <th>Issue Date</th>
                                    <th>Duration</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        `);
                    }

                    tbody.append(`
                        <tr data-copyright-id="${copyright.id}">
                            <td>${copyrightCounter}</td>
                            <td class="editable copyright-title"><input type="text" class="form-control" value="${copyright.copyright_title}"></td>
                            <td class="editable owner-name"><input type="text" class="form-control" value="${copyright.owner_name}"></td>
                            <td class="editable registration-number"><input type="text" class="form-control" value="${copyright.registration_number}"></td>
                            <td class="editable issue-date"><input type="date" class="form-control" value="${copyright.issue_date}"></td>
                            <td class="editable duration"><input type="number" class="form-control" value="${copyright.duration}"></td>
                            <td>
                                <button class="btn btn-success btn-sm save-btn">Save</button>
                            </td>
                        </tr>
                    `);
                } else {
                    // Read-only view
                    modal.find('tbody').append(`
                        <tr>
                            <td>${copyrightCounter}</td>
                            <td>${copyright.copyright_title}</td>
                            <td>${copyright.owner_name}</td>
                            <td>${copyright.registration_number}</td>
                            <td>${copyright.issue_date}</td>
                            <td>${copyright.duration}</td>
                            <td>
                                <span class="text-muted">View Only</span>
                            </td>
                        </tr>
                    `);
                }
                copyrightCounter++;
            });

            // Show the modal
          //  modal.modal('show');
        },
        error: function (error) {
            console.error("Error fetching copyright details:", error);
        },
    });
});

// Save button handler
$(document).on('click', '.save-btn', function () {
    var row = $(this).closest('tr');
    var copyrightId = row.data('copyright-id');
    var updatedData = {
        copyright_title: row.find('.copyright-title input').val(),
        owner_name: row.find('.owner-name input').val(),
        registration_number: row.find('.registration-number input').val(),
        issue_date: row.find('.issue-date input').val(),
        duration: row.find('.duration input').val(),
    };

    // AJAX request to update copyright details
    $.ajax({
        url: '/update-copyright-details', // Replace with your actual update route
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            copyright_id: copyrightId,
            ...updatedData,
        },
        success: function (response) {

            alert('Copyright details updated successfully.');
        },
        error: function (error) {
            console.error("Error updating copyright details:", error);
        },
    });
});

                                    function getBasename(path) {
                                        return path.split('/').reverse()[0];
                                    }
/* ****************************************************************** */
$('.award-link').on('click', function () {
    var startupId = $(this).data('startup-id');
    var userRole = $(this).data('user-role');
    var email = $(this).data('email');
    // Make an AJAX request to get award details based on startupId
    $.ajax({
        url: '/get-award-details', // Replace with your actual route
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            startup_id: startupId,
        },
        success: function (response) {
            var modal = $('#awardDetailsModal');
            var table = modal.find('table');
            var tbody = modal.find('tbody');

            // Clear previous table rows
            tbody.empty();

            // Add table header if not present
            if (table.find('thead').length === 0) {

                table.prepend(`
                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                `);
            }

            // Initialize the auto-incremented ID
            var counter = 1;

            // Populate the table with new data
            $.each(response.award, function (index, award) {

                if (userRole == 'Legal Team' || userRole == 'Incubatees') {
                  //  alert("@@@@@@@@@@@@@@@@");

                    // Editable view
                    tbody.append(`
                        <tr data-award-id="${award.id}">
                            <td>${counter}</td>
                            <td class="editable award-title"><input type="text" class="form-control" value="${award.title}"></td>
                            <td class="editable award-description"><textarea class="form-control">${award.description}</textarea></td>
                            <td>
                                <button class="btn btn-success btn-sm save-award-btn">Save</button>
                            </td>
                        </tr>
                    `);
                } else {
                   // alert("!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!");

                    // Read-only view
                    tbody.append(`
                        <tr>
                            <td>${counter}</td>
                            <td>${award.title}</td>
                            <td>${award.description}</td>
                            <td>
                                <span class="text-muted">View Only</span>
                            </td>
                        </tr>
                    `);
                }
                counter++;
            });

            // Open the modal after populating it
            modal.modal('show');
        },
        error: function (error) {
            console.error("Error loading award details:", error);
        }
    });
});

// Save button handler for award updates
$(document).on('click', '.save-award-btn', function () {
    var row = $(this).closest('tr');
    var awardId = row.data('award-id'); // Get the award ID
    var updatedData = {
        title: row.find('.award-title input').val(),
        description: row.find('.award-description textarea').val()
    };

    // AJAX request to update award details
    $.ajax({
        url: '/update-award-details', // Replace with your actual update route
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            award_id: awardId,
            ...updatedData,
        },
        success: function (response) {
            alert('Award details updated successfully.');
        },
        error: function (error) {
            console.error("Error updating award details:", error);
        }
    });
});


                                });
                            </script>

                            <div class="col-md-6">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item d-flex align-items-center" style="border: none;">
                                        <div class="icon-container bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas fa-dollar-sign"></i>
                                        </div>
                                        <div class="content-container flex-grow-1 ml-3">
                                            <h5 class="mb-1" style="font-size: 1rem; font-weight: 500;">Total Funding Allocated</h5>
                                            <a href="#">{{ $incubation_financialsCount }}</a>
                                        </div>
                                    </li>
                                  
                                <!--  <li class="list-group-item d-flex align-items-center" style="border: none;">
                                        <div class="icon-container bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fas fa-handshake"></i>
                                        </div>
                                        <div class="content-container flex-grow-1 ml-3">
                                            <h5 class="mb-1" style="font-size: 1rem; font-weight: 500;">Total Meetings</h5>
                                            <p class="text-muted mb-0" style="font-size: 0.875rem;">NA</p>
                                        </div>
                                    </li> -->
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <style>


/* Base styles for the nav */
.nav-tabs {
    border-bottom: 2px solid #ddd;
    margin-bottom: 20px;
}

/* Style for each nav-link (tab button) */
.nav-tabs .nav-link {
    background: #f8f9fa; /* Light background color for non-active tabs */
    color: #007bff; /* Primary color for text */
    border: 1px solid #ddd; /* Light border */
    border-radius: 5px; /* Rounded corners for a modern look */
    padding: 8px 16px; /* Add padding for better spacing */
    margin-right: 5px; /* Add spacing between tabs */
    transition: all 0.3s ease-in-out; /* Smooth transitions */
}

/* Hover effect for tabs */
.nav-tabs .nav-link:hover {
    background: #007bff; /* Highlight background on hover */
    color: #fff; /* White text color on hover */
    border-color: #007bff; /* Match border with background */
}

/* Active tab styles */
.nav-tabs .nav-link.active {
    font-weight: bold; /* Bold font for active tab */
    background: #007bff; /* Active background color */
    color: #fff; /* White text color for active tab */
    border: 1px solid #007bff; /* Border matches background */
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1); /* Add slight shadow for depth */
}

/* Adjustments for small screens */
@media (max-width: 576px) {
    .nav-tabs .nav-link {
        font-size: 12px; /* Smaller font size for compact layout */
        padding: 6px 12px; /* Adjust padding for small screens */
    }
}
</style>

</style>
            <!-------------------------------------------------------------//End Co-founder/Director/Promoter------------------------------->
            @php
           $groupedFinancialYears = $financialYears->groupBy('financial_year');
           $details = $incubation_process_details->first();
           
           @endphp
           @if((isset($firstItem->date_of_incorporate)))

            <div class="rounded-lg bg-light p-4 company-profile-card" id="financials_details">
                <div class="tab-content">

                    <div class="tab-pane fade show active">
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <div class="title">
                                <h4 class="title">Financials</h4>
                            </div>
                        </div>
                        <br>
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <div class="title">
                                <h4 class="title font-weight-bold text-blue">Revenue</h4>
                            </div>
                        </div>
                        <div class="block border-bottom border-gray-200">
    <nav class="nav nav-tabs" role="tablist">
        @foreach($groupedFinancialYears as $year => $items)
        @php
        // Create a target ID by removing spaces and converting to lowercase
        $targetId = 'fy' . str_replace(['FY ', '-'], '', $year);
        @endphp
        <button class="nav-link {{ $loop->first ? 'active' : '' }}" 
                id="{{ $targetId }}-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#{{ $targetId }}" 
                type="button" 
                role="tab" 
                aria-controls="{{ $targetId }}" 
                aria-selected="{{ $loop->first ? 'true' : 'false' }}">
            {{ $year }}
        </button>
        @endforeach
    </nav>
</div>
<style>
.nav-link.active {
    font-weight: bold; /* Makes the active tab bold */
    color: #000; /* Optional: Sets a specific color for the active tab */
}
</style>


<div class="tab-content">
    @foreach($groupedFinancialYears as $year => $items)
    @php
    // Create a target ID by removing spaces and converting to lowercase
    $targetId = 'fy' . str_replace(['FY ', '-'], '', $year);
    @endphp
    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $targetId }}" role="tabpanel" aria-labelledby="{{ $targetId }}-tab">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Total Revenue</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Turnover</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Net ProfitLoss</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Percentage of Revenue Share Per Agreement</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Revenue Share</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Status Of Revenue Share</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Current Valuation</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">View Balancesheet</th>
                        @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td class="px-2 py-3.5 text-sm text-gray-900">
                            <input type="number" step="0.01" class="form-control total-revenue-input" data-revenudropdowne-share-percentage="{{ $details->equity_revenue_sharing ?? 0 }}" value="{{ $item->total_revenue}}" disabled>
                        </td>
                        <td class="px-2 py-3.5 text-sm text-gray-900">{{ $item->turnover ?? 'NA' }}</td>

                        <td class="px-2 py-3.5 text-sm text-gray-900">{{ $item->netprofit ?? 'NA' }}</td>

                        <td class="px-2 py-3.5 text-sm text-gray-900">{{ $item->percentage_of_revenue_share ?? 0 }}</td>
                        <td class="px-2 py-3.5 text-sm text-gray-900">
                            <span class="revenue-share">{{ $item->revenue_share ?? 0 }}</span>
                        </td>
                        <td class="px-2 py-3.5 text-sm text-gray-900">{{ $item->status_of_revenue_share ?? 'NA' }}</td>
                        <td class="px-2 py-3.5 text-sm text-gray-900">{{ $item->current_valuation ?? 'NA' }}</td>

                        <td class="px-2 py-3.5 text-sm text-gray-900">
                            @if($item->balancesheet)
                            <a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ basename($item->balancesheet) }}" data-bs-toggle="modal" data-bs-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">View</a>
                            @else
                            <span style="color: #ff0000; font-weight: bold; font-size: 0.875rem; background-color: #f8d7da; border-radius: 4px; padding: 4px 8px; border: 1px solid #f5c6cb; display: inline-block;">No file available</span>
                            @endif
                        </td>
                        @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))

                        <td class="px-2 py-3.5 text-sm text-gray-900">
                        <a class="dropdown action-button addRevenueModal" data-bs-toggle="modal" data-financial-year="{{ $item->financial_year }}" data-id="{{ $firstItem->id }}" data-startup-id="{{ $firstItem->startup_id }}" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-revenue-percentage="{{ isset($details) && $details->equity_revenue_sharing !== null ? $details->equity_revenue_sharing . '%' : 'NA' }}" data-target="#addRevenueModal">
                            <i class="fa fa-edit mr-1"></i> Update
                        </a>
                        </td>

                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get all total revenue input elements
        var revenueInputs = document.querySelectorAll('.total-revenue-input');

        // Iterate over each input to add an event listener
        revenueInputs.forEach(function(input) {
            input.addEventListener('input', function() {
                // Get the corresponding revenue share percentage
                var percentage = parseFloat(input.dataset.revenueSharePercentage);
                var totalRevenue = parseFloat(input.value);

                // Calculate the revenue share
                var revenueShare = totalRevenue * (percentage / 100);

                // Find the corresponding revenue share span and update its value
                var revenueShareSpan = input.closest('tr').querySelector('.revenue-share');
                revenueShareSpan.textContent = revenueShare.toFixed(2);
            });
        });
    });
</script>

<!----------------------------------------------- Add Equity--------------------------------------------------------------------------------------------- -->
                 
<div class="d-flex align-items-center justify-content-between border-bottom pb-2">
    <div class="title">
        <h4 class="title font-weight-bold text-blue">Equity</h4>
    </div>
    @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
    <div>
        <a class="dropdown action-button AddEquityModal" data-toggle="modal" data-startup-id="{{ $firstItem->startup_id }}" data-target="#AddEquityModal">
            <i class="fa fa-edit mr-1"></i> Add Equity </a>
    </div>
    @endif
</div>

<div class="tab-content">
@foreach($groupedFinancialYears as $year => $items)
@php
// Create a target ID by removing spaces and converting to lowercase
$targetId = 'fy' . str_replace(['FY ', '-'], '', $year);
// print_r( $year);
@endphp
    <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $targetId }}">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Total Shares</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">PaidUp Capital</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">% Equity As Per Agreement</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Total Share To Be Tansfer</th>
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">share Transfer Status</th>
                        @if(in_array('Legal Team', $userRoles))
                        <th scope="col" class="px-2 py-3.5 text-left text-sm font-semibold text-gray-900">Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php //print_r($EquityDetails);@endphp
                    @foreach($EquityDetails as $item)
                    <tr>
                        <td class="px-2 py-3.5 text-sm text-gray-900"> {{ $item->total_shares ?? 0 }}</td>
                        <td class="px-2 py-3.5 text-sm text-gray-900"><span>{{ $item->paid_up_capital ?? 0 }}</span></td>
                        <td class="px-2 py-3.5 text-sm text-gray-900"><span class="revenue-share">{{ $item->equity_percentage ?? 0 }}</span> </td>
                        <td class="px-2 py-3.5 text-sm text-gray-900">{{ $item->share_to_be_transferred ?? 'NA' }}</td>
                        <td class="px-2 py-3.5 text-sm text-gray-900">{{ $item->share_transfer_status ?? 'NA' }}</td>
                        @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))

                        <td class="px-2 py-3.5 text-sm text-gray-900">
                        <a class="dropdown action-button updateEquityModal" data-bs-toggle="modal" data-id="{{ $item->id }}" data-startup-id="{{ $firstItem->startup_id }}" data-revenue-percentage="{{ isset($details) && $details->equity_revenue_sharing !== null ? $details->equity_revenue_sharing . '%' : 'NA' }}" data-target="#updateEquityModal">
                            <i class="fa fa-edit mr-1"></i> Update
                        </a>
                        </td>

                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endforeach
</div>    
</div>
</div>
</div>
@endif
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div id="incubationagreements">
    <fieldset class="border p-2">
        <legend class="w-auto">Incubation Agreements</legend>
        <div class="row" style="text-align: left;">
            <div class="col-md-12">
                <form id="agreementForm" method="POST" onsubmit="submitForm(event)">
                    @csrf
                    <input type="hidden" class="startup_id" name="startup_id" value="{{ $firstItem->startup_id }}">
                    <input type="hidden" class="modal_ref_no" name="ref_no"  value="{{ $firstItem->incubation_ref_no }}">

                    <table class="table table-hover table-white" id="fund_raise_table">
                    <thead>
                        <tr>
                            <th>Agreement Start Date</th>
                            <th>Agreement End Date</th>
                            <th>Equity</th>
                            <th>Revenue</th>
                            <th style="width: 20%;">Remark</th>
                            <th>Upload<small style="color: red;"> (max size 1 mb)</small> / View Agreement</th>
                        </tr>
                    </thead>

                        <tbody>
                        @php
    $recordFound = false; // Flag to track if any record matches the condition
@endphp

@foreach ($incubation_period_details as $incubation_period_items)
    @if($incubation_period_items->agreement_file)
        @php
            $recordFound = true; // Set flag to true when a matching record is found
        @endphp
        <tr>
            <td>
                <input class="form-control" type="date" name="agmt_start[]" value="{{ $incubation_period_items->agreement_date }}" readonly />
            </td>
            <td>
                <input class="form-control" type="date" name="agmt_end[]" value="{{ $incubation_period_items->expiry_date }}" readonly />
            </td>
            <td>
                <input type="number" id="equity_value" name="equity_val[]" value="{{ $incubation_period_items->equity }}" maxlength="100" class="form-control" readonly>
            </td>
            <td>
                <input type="number" id="revenue_value" name="revenue_val[]" value="{{ $incubation_period_items->revenue }}" maxlength="100" class="form-control" readonly>
            </td> 
         <!--    <td>
                <input class="form-control" type="text" name="shares_val[]" value="{{ $incubation_period_items->share }}" required />
            </td> -->
            <td>
                <textarea class="form-control" id="remark" name="remark_val" rows="1" maxlength="1500" placeholder="Enter remark here ....." >{{ $incubation_period_items->remark }}</textarea>
            </td>
            <td>
                @if($incubation_period_items->agreement_file)
                    <a href="#" class="btn btn-outline-secondary btn-sm mr-2 view-file" 
                       data-toggle="modal" 
                       data-target="#uniqueFileModal" 
                       data-file-url="{{ route('viewlegal.file', ['filename' => $incubation_period_items->agreement_file]) }}">
                       <i class="fas fa-file-alt mr-1"></i> View Agreement
                    </a>
                @else
                    <span>No Agreement Uploaded</span>
                @endif
            </td>
             @if(in_array('Legal Team', $userRoles))
            <td><a class="dropdown action-button edit_agreement_modal" data-toggle="modal" data-id="{{ $incubation_period_items->id }}" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-application-id="{{ $incubation_period_items->id }}"  data-target="#edit_agreement_modal">
                Edit
            </a></td>
            @endif
            <td></td>
        </tr>
    @endif
@endforeach

@if(!$recordFound && !in_array('Legal Team', $userRoles))
    <tr>
        <td colspan="8" class="text-center">No records found</td>
    </tr>
@endif


                            @if(in_array('Legal Team', $userRoles))
                            <tr>
                                <td>
                                    <input class="form-control" type="date" name="agreement_start[]"  />
                                </td>
                                <td>
                                    <input class="form-control" type="date" name="agreement_end[]"  />
                                </td> 
                                <td>
                                    <input type="number"  name="equity_value[]" value="" oninput="if(this.value > 10) this.value = '0';" min="0" max="10" step="0.01" class="form-control" placeholder="Enter digit only.." >
                                </td>
                                <td>
                                    <input type="number" name="revenue_value[]"  value="" oninput="if(this.value > 10) this.value = '0';" min="0" max="10" step="0.01" class="form-control" placeholder="Enter digit only.." >
                                </td>
                             <!--    <td>
                                    <input class="form-control" type="text" name="shares[]" maxlength="5" required />
                                </td> -->
                                <td>
                                    <textarea class="form-control" id="remark" name="remark[]"
                                    rows="2" maxlength="500" placeholder="Enter remark here ....."></textarea>                                </td>
                                </td>
                                <td>
                                    <input class="form-control" type="file" name="upload_agreement[]" accept=".pdf" id="upload_agreement_0"  />
                                </td>
                                <td>
                                    <button class="btn btn-success add-row-btn" type="button" onclick="addRow()">Add Row</button>
                                </td>
                            </tr>
                        @endif
                        </tbody>
                    </table>
                    @if(in_array('Legal Team', $userRoles) )
                    <div class="text-end mt-3">
                        <button class="btn btn-primary" type="submit">Submit</button>
                    </div>
                    @endif
                </form>
            </div>
        </div>
    </fieldset>
</div>

<script>
    // Add a new row to the table
    function addRow() {
        const newRow = `
            <tr>
                <td>
                    <input class="form-control" type="date" name="agreement_start[]" />
                </td>
                <td>
                    <input class="form-control" type="date" name="agreement_end[]" />
                </td>
                <td>
                    <input type="number" id="equity_value" name="equity_value[]" placeholder="Enter digit only.." class="form-control" value="" oninput="if(this.value > 10) this.value = '0';" min="0" max="10" step="0.01" class="form-control" >
                </td>
                <td>
                    <input type="number" id="revenue_value" name="revenue_value[]" placeholder="Enter digit only.." value="" oninput="if(this.value > 10) this.value = '0';" min="0" max="10" step="0.01" class="form-control" >
                </td>
               
                <td>
                    <textarea class="form-control" id="remark" name="remark[]"
                    rows="2" maxlength="500" placeholder="Enter remark here ....."></textarea>                                
                    </td>
                </td>
                <td>
                    <input class="form-control" type="file" name="upload_agreement[]" accept=".pdf,.doc,.docx" class="upload_agreement"  />
                </td>
                <td>
                    <button class="btn btn-danger" type="button" onclick="deleteRow(this)">Delete</button>
                </td>
            </tr>`;
        $('#fund_raise_table tbody').append(newRow);
    }

    // Delete a row from the table
    function deleteRow(button) {
        $(button).closest('tr').remove();
    }

    // Submit the form data with file size validation
    function submitForm(event) {
    event.preventDefault();

    const maxFileSize = 1 * 1024 * 1024; // 1 MB in bytes
    const fileInputs = document.querySelectorAll('input[type="file"][name="upload_agreement[]"]');

    // Check if a file is selected and if it meets the size limit
  /*   for (let i = 0; i < fileInputs.length; i++) {
        const file = fileInputs[i].files[0];

        if (!file) {
            alert('Please select a file for each input.----------------------');
            return;
        }

        if (file.size > maxFileSize) {
            alert(`File "${file.name}" exceeds the 1 MB size limit.`);
            return;
        }
    }  */

    const formData = new FormData(document.getElementById("agreementForm"));

    $.ajax({
        url: '/submit-agreements', // Ensure this matches the Laravel route
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        success: function (response) {
            alert('Agreements submitted successfully!');
            location.reload();
        },
        error: function (error) {
            if (error.status === 422) {
                const errors = error.responseJSON.errors;
                console.error('Validation Errors:', errors);
                alert('Please fix the errors and try again.');
            } else {
                alert("Error submitting agreements. Please try again.");
            }
        },
    });
}

</script>
<!-- ---------------------------------Grant Agreement--------------------------------------------- -->
@php
    $associated_program = getProgramsById($firstItem->startup_id); 

    $grantAgreementDetails = getGrantAgrmtBystartuId($firstItem->startup_id);
    $grantAgreement = $grantAgreementDetails->first();
   // print_r($grantAgreement );

    $reuploadReasons = $grantAgreement ? json_decode($grantAgreement->reupload_reason, true) : [];
@endphp
@if((is_null($grantAgreement) && in_array('Incubatees', $userRoles)) || (!is_null($grantAgreement)))
<div id="grantAgreement">
    <fieldset class="border p-3 rounded shadow">
        <legend class="w-auto font-weight-bold text-primary">Grant Agreements</legend>
        
        <div class="row">
            <div class="col-md-12">
            <form id="grantAgreementForm" method="POST" onsubmit="submitForm1(event)" enctype="multipart/form-data">
   
                    @csrf
                    <input type="hidden" class="startup_id" name="startup_id" value="{{ $firstItem->startup_id }}">
                    <input type="hidden" class="modal_ref_no" name="ref_no" value="{{ $firstItem->incubation_ref_no }}">

                  <table class="table table-bordered table-hover text-center">
    <thead class="thead-dark">
        <tr>
            <th>Board Resolution For Grant<small class="text-danger">(Max: 1MB, .pdf)</small></th>             
            <th>Cancelled Cheque / Bank Statement<small class="text-danger">(Max: 512KB, .png/.jpg/.jpeg)</small></th>
            <th>Grant Agreement Draft <small class="text-danger">(Max: 1MB, .doc/.docx)</small></th>
            @if ($associated_program == 'C3ihub - Cohort 6') 
                <th>Fellowship Agreement <small class="text-danger">(Max: 1MB, .doc/.docx)</small></th>
                <th>Founder's Consent <small class="text-danger">(Max: 1MB, .pdf)</small></th>
            @endif
            @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                <th>Action</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @php
            $fileFields = [
                'board_resolution' => 'Board Resolution',
                'Cancelled_Cheque' => 'Cancelled Cheque / Bank Proof',
                'grant_agree_draft' => 'Grant Agreement Draft',
            ];

            if ($associated_program == 'C3ihub - Cohort 6') {
                $fileFields['fellowship_agmnt'] = 'Fellowship Agreement';
                $fileFields['founders_consent'] = 'Founders Consent';
            }
        @endphp
        <tr>
            @foreach ($fileFields as $field => $label)
                @php
                    $hasReuploadReason = isset($reuploadReasons[$field]) && !empty($reuploadReasons[$field]);
                    
                    $isImageField = $field === 'Cancelled_Cheque';
                    $isPdfField = $field === 'founders_consent';

                    // 🔥 NEW CONDITION FOR BOARD RESOLUTION PDF (1MB)
                    $isBoardPdf = $field === 'board_resolution';

                    if($isImageField){
                        $maxSize = '512';
                        $allowedTypes = '.png,.jpg,.jpeg';
                    }elseif($isBoardPdf){
                        $maxSize = '1024';      // 1 MB
                        $allowedTypes = '.pdf'; // Only PDF
                    }elseif($isPdfField){
                        $maxSize = '1024';
                        $allowedTypes = '.pdf';
                    }else{
                        $maxSize = '1024';
                        $allowedTypes = '.doc,.docx';
                    }
                @endphp

                <td class="p-3 align-middle">
                    @if(in_array('Incubatees', $userRoles))
                        <input type="hidden" name="role_name" value="Incubatees">

                        @if(isset($grantAgreement) && $grantAgreement->document_satisfied_action == 1)
                            <input class="form-control file-upload mb-2 {{ $hasReuploadReason ? '' : 'disabled' }}" 
                                type="file" 
                                name="{{ $field }}" 
                                accept="{{ $allowedTypes }}" 
                                {{ $hasReuploadReason ? '' : 'disabled' }}
                                onchange="validateFileSize(this, '{{ $maxSize }}')"
                            />
                        @elseif(!isset($grantAgreement) || (isset($grantAgreement) && $grantAgreement->document_satisfied_action != 2))
                            <input class="form-control file-upload mb-2" 
                                type="file" 
                                name="{{ $field }}" 
                                accept="{{ $allowedTypes }}"
                                onchange="validateFileSize(this, '{{ $maxSize }}')"
                            />
                        @endif

                        @if($grantAgreement && $grantAgreement->$field)
                            <a href="{{ route('view_grant.file', ['filename' => $grantAgreement->$field ]) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </a>
                        @endif

                    @elseif(in_array('Legal Team', $userRoles))
                        <input type="hidden" name="role_name" value="Legal Team">

                        @if($grantAgreement && $grantAgreement->$field)
                            <a href="{{ route('view_grant.file', ['filename' => $grantAgreement->$field ]) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </a>
                        @endif

                        @if(isset($grantAgreement) && 
                        ((isset($grantAgreement->reupload_reason) && !empty($grantAgreement->reupload_reason)) || 
                        (isset($grantAgreement->document_satisfied_action) && $grantAgreement->document_satisfied_action == 0)))
                        
                        <textarea class="form-control mt-2 reupload-reason" 
                                name="reupload_reason[{{ $field }}]" 
                                rows="2" 
                                placeholder="Enter reason for reupload..."
                                oninput="toggleFileUpload(this, '{{ $field }}')"
                        >{{ $reuploadReasons[$field] ?? '' }}</textarea>
                        @endif

                    @else
                        @if($grantAgreement && $grantAgreement->$field)
                            <a href="{{ route('view_grant.file', ['filename' => $grantAgreement->$field ]) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </a>
                        @else
                            <span class="text-muted">No File Uploaded</span>
                        @endif
                    @endif
                </td>
            @endforeach

            @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
            <td>
                <div class="d-flex gap-2 mt-3">
                    @if(in_array('Incubatees', $userRoles))
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-upload"></i> Upload
                        </button>
                    @endif

                    @if(in_array('Legal Team', $userRoles) && (isset($grantAgreement->document_satisfied_action) && $grantAgreement->document_satisfied_action !== 2))
                        <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                    @endif

                    @if(in_array('Legal Team', $userRoles))
                        <button type="button" class="btn btn-success btn-sm satisfied-submit" 
                                data-document-name="{{ $field }}"
                                data-reupload-reason="{{ $hasReuploadReason ? $reuploadReasons[$field] : '' }}">
                            <i class="fas fa-check-circle"></i> Satisfied
                        </button>
                    @endif
                </div>
            </td>
            @endif
        </tr>
</tbody>
</table>

<script>
    function validateFileSize(input, maxSizeKB) {
        if (input.files.length > 0) {
            let file = input.files[0];
            let fileSizeKB = file.size / 1024;
            if (fileSizeKB > maxSizeKB) {
                alert("File size exceeds the allowed limit of " + maxSizeKB + "KB.");
                input.value = "";
            }
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        $('.satisfied-submit').on('click', function () {
            var documentName = $(this).data('document-name');
            var reuploadReason = $(this).data('reupload-reason');
            $.ajax({
                url: '/document/satisfied',
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    document_name: documentName,
                    reupload_reason: reuploadReason
                },
                success: function(response) {
                    alert(response.message);
                    location.reload();
                },
                error: function(xhr) {
                    alert("Error: " + xhr.responseText);
                }
            });
        });
    });
</script>

                </form>
            </div>
        </div>
    </fieldset>
</div>
@endif
<script>
    // Enable file input only when reupload reason is entered
    function toggleFileUpload(textarea, fieldName) {
        const fileInput = document.querySelector(`input[name="${fieldName}"]`);
        if (textarea.value.trim() !== "") {
            fileInput.removeAttribute('disabled');
        } else {
            fileInput.setAttribute('disabled', 'true');
        }
    }

/*     document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.file-upload').forEach(input => {
            input.addEventListener('change', function() {
                const maxSize = 1 * 1024 * 1024; // 1MB in bytes
                const file = this.files[0];
                const allowedExtensions = /(\.doc|\.docx)$/i;

                if (file) {
                    if (file.size > maxSize) {
                        alert("File size must be less than 1 MB.");
                        this.value = ''; // Clear input
                        return;
                    }
                    if (!allowedExtensions.test(file.name)) {
                        alert("Only .doc and .docx files are allowed.");
                        this.value = ''; // Clear input
                        return;
                    }
                }
            });
        });
    }); */

    function submitForm1(event) {
        event.preventDefault();
        let form = document.getElementById("grantAgreementForm");
        let formData = new FormData(form);
        $.ajax({

            url : '/grant-agreement/upload',
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
            beforeSend: function() {
                $('.file-error').text('');
            },
            success: function(response) {
                alert(response.message);
                location.reload();
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    for (let key in errors) {
                        $(`input[name="${key}"]`).next('.file-error').text(errors[key][0]);
                    }
                } else {
                    alert("Something went wrong! Please try again.");
                }
            }
        });
    }
</script>



<!------------------------------------------------------------//End Co-founder/Director/Promoter------------------------------->
 
            <div class="rounded-lg bg-light p-4 company-profile-card" id="funding_history">
                <div class="card rounded-lg bg-light p-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <div class="title">
                                <h4>Funding History </h4>
                            </div>
                            @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                            <div>
                                <a class="dropdown action-button addFundingModal" data-toggle="modal" data-startup-id="{{ $firstItem->startup_id }}" data-ref-no="{{ $firstItem->incubation_ref_no }}"data-target="#addFundingModal">
                                    <i class="fa fa-edit mr-1"></i> Add New </a>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="tab-content">
                        <div class="table-responsive">
                                <table class="table table-bordered review-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Funding Name/Scheme Name</th>
                                            <th>Funding Agency</th>
                                            <th>Funding Type</th>
                                            <th>Amount : <span class="fw-bold text-primary">(In Lakh)</span></th>
                                            <th>Source</th>
                                            <th>Sector</th>
                                            <th>Stage</th>
                                            <th>Year</th>
                                            <th>Fund Documentation</th>
                                            @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                                            <th>Action</th>
                                            @endif

                                        </tr>
                                    </thead>
                                    @php $x=1;   
                                    @endphp
                                    <tbody>
                                    @php
                                        $recordFound = false; // Flag to track if any record matches the condition
                                    @endphp

                                    @foreach ($incubation_financials as $financials_items)
                                    @php
                                        $recordFound = true; 
                                    @endphp
                                        <tr>
                                            <td style="word-wrap: break-word; overflow-wrap: break-word; word-break: break-word;">{{ $x }}</td>
                                            <td style="word-wrap: break-word; overflow-wrap: break-word; word-break: break-word;">{{ $financials_items->source }}</td>
                                            <td style="word-wrap: break-word; overflow-wrap: break-word; word-break: break-word;">{{ $financials_items->funding_agency }}</td>
                                            <td>
                                            <!-- Label Part -->
                                            <span>
                                                {{
                                                    $financials_items->equity ? 'Equity' :
                                                    ($financials_items->debt ? 'Debt' :
                                                    ($financials_items->fund_grant ? 'Grant' :
                                                    ($financials_items->csr ? 'CSR' : '')))
                                                }}
                                            </span>
                                            </td>
                                            <td>
                                            <!-- Value Part -->
                                            <span class="text-end">
                                                {{
                                                    $financials_items->equity ?: 
                                                    ($financials_items->debt ?: 
                                                    ($financials_items->fund_grant ?: 
                                                    ($financials_items->csr ?: '')))
                                                }} 
                                            </span>
                                            </td>
                                            <td><input type="text" class="form-control" value="{{ $financials_items->category }}" readonly></td> 
                                            <td><input type="text" class="form-control" value="{{ $financials_items->type }}" readonly></td> 
                                            <td><input type="text" class="form-control" value="{{ $financials_items->stage }}" readonly></td> 
                                            <td><input type="text" class="form-control" value="{{ $financials_items->year }}" readonly></td> 
                                            <td class="px-2 py-3.5 text-sm text-gray-900">
                                            @if($financials_items->fund_documentation)
                                            <a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ basename($financials_items->fund_documentation) }}" data-bs-toggle="modal" data-bs-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">View</a>
                                            @else
                                            <span style="color: #ff0000; font-weight: bold; font-size: 0.875rem; background-color: #f8d7da; border-radius: 4px; padding: 4px 8px; border: 1px solid #f5c6cb; display: inline-block;">No file available</span>
                                            @endif
                                            </td>
                                            @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))

                                            <td><a class="dropdown action-button editFunding ml-auto" data-toggle="modal"  data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}"  data-id="{{ $financials_items->id }}" data-target="#editFunding" style="color: #007bff; text-decoration: none;">
                                            <i class="fa fa-edit mr-1"></i>Edit</a></td>
                                            @endif
                                        </tr>
                                        @php $x++; @endphp
                                        @endforeach

@if(!$recordFound)
    <tr>
        <td colspan="11" class="text-center">No records found</td>
    </tr>
@endif


                                    </tbody>
                                </table>
                        </div>
                  </div>
                </div>
            </div>

            <!-------------------------------------------------------------Documentation------------------------------->

            <div class="rounded-lg bg-light p-4 company-profile-card" id="documents">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="documents">
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-2">
    <div class="title">
        <h4>Documentation</h4>
    </div>
    <div class="d-flex align-items-center gap-3">
        @if(!empty($graduationCertificateExists))
            <a href="{{ route('graduation-certificate.download', ['startupId' => $firstItem->startup_id]) }}"
               class="btn btn-success d-flex align-items-center"
               title="Download Graduation Certificate">
                <i class="bi bi-file-earmark-arrow-down me-2"></i>
                Graduation Certificate
            </a>
        @else
            <button type="button"
                    class="btn btn-secondary d-flex align-items-center"
                    title="Graduation certificate has not been uploaded"
                    disabled>
                <i class="bi bi-file-earmark-x me-2"></i>
                Graduation Certificate Not Available
            </button>
        @endif

        <!-- Download Agreement Forms Button -->
              @php     $associated_program = getProgramsById($firstItem->startup_id);
             @endphp
             @if(in_array($associated_program, [
        'C3ihub - Cohort 6' ]))
           <button type="button"
        class="btn btn-primary rounded-pill d-inline-flex align-items-center gap-2 px-4 py-2"
        id="downloadGrantBtn"
        data-program="{{ $associated_program }}">
        <i class="fas fa-download"></i>
        <span>Download Incubation Agreement </span>
    </button>
             @else
                    <button class="btn btn-primary d-flex align-items-center" id="downloadButton">
            <i class="bi bi-file-earmark-arrow-down me-2"></i> Download Incubation Templates</button>
            @endif
                                                &nbsp;
        <!-- One-Pager Template Link -->
       <!--  <a href="https://www.canva.com/design/DAGc_Wfi9uM/3rl9u-67x0QsLI9OJYA0Ww/edit" 
           target="_blank" 
           class="btn btn-outline-primary d-flex align-items-center">
            <i class="bi bi-file-earmark-text me-2"></i> One-Pager Template
        </a> -->
    </div>
</div>

<script>
    $('#downloadButton').on('click', function() {
        $.ajax({
            url: '/download-zip-files',
            method: 'GET',
            xhrFields: {
                responseType: 'blob'
            },
            success: function(data, status, xhr) {
                var link = document.createElement('a');
                var url = window.URL.createObjectURL(data);
                link.href = url;
                link.download = 'AGREEMENT_FORMS.zip';
                document.body.appendChild(link);
                link.click();
                link.remove();
                window.URL.revokeObjectURL(url);
            },
            error: function(xhr) {
                console.error('Error downloading file:', xhr);
            }
        });
    });
</script>
<script>
  $('#downloadGrantBtn').on('click', function () {
    let program = $(this).data('program');

    $.ajax({
        url: '/download-grant-template?program=' + encodeURIComponent(program),
        method: 'GET',
        xhrFields: { responseType: 'blob' },
        success: function (data) {
            const url = window.URL.createObjectURL(data);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'Grant_Agreement_Forms.zip';
            document.body.appendChild(link);
            link.click();
            link.remove();
        },
        error: function () {
            alert('File not found!');
        }
    });
});

</script>


<!-- Include Bootstrap Icons if not already included -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

                        <br>
                        <div class="row">
                            <div class="col-12">
                                <table class="table table-bordered table-striped">
                                    <thead class="thead-light">
                                        <tr>
                                            <th scope="col">Document Type</th>
<!--                                             <th scope="col">Uploaded At</th>
 -->                                        
                                        @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                                            <th scope="col">Actions</th>
                                        @endif
                                            <th scope="col">View</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Initially visible rows -->
                                        <tr>
                                            <td>One Pager</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_onePagerFile.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if((isset($pitchDeck->one_pager) && !empty($pitchDeck->one_pager)) || $fileExists)
                                                @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                                                <td>
                                                <a class="dropdown btn btn-primary btn-sm btn-custom onePagerModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#onePagerModal">Upload</a>
                                                </td> 
                                                @endif
                                                <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ $startup_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                View</a></td>
                                            @else
                                               
                                                @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                                                <td>
                                                <a class="dropdown btn btn-primary btn-sm btn-custom onePagerModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#onePagerModal">Upload</a>
                                                </td>
                                                @endif
                                                
                                                <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif

                                            </td>
                                        </tr>
                                        @if( (!in_array('Incubatees', $userRoles)) && isset($incubationFormItem->mom_upload_status) == '1' && isset($pitchDeck->mom) && !empty($pitchDeck->mom))
                                        <tr>
                                                <td>MoM</td>
                                                <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_MOM.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                                @if(isset($pitchDeck->mom) && !empty($pitchDeck->mom) || $fileExists )
                                                
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom onePagerModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#onePagerModal" style="pointer-events: none; opacity: 0.65; cursor: not-allowed;">
                                                Upload</a></td>
                                                 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td>                    
                                                @endif
                                                    <td><a href="{{ route('viewlegal.file', ['filename' => $startup_file]) }}" class="dropdown action-button view-presentation-file-legal" data-file="{{ route('viewlegal.file', ['filename' => $startup_file]) }}" data-context="legal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                    View
                                                    </a></td>

                                                @else
                                                   
                                                    @if(in_array('Legal Team', $userRoles))
                                                        <td><a class="dropdown btn btn-primary btn-sm btn-custom onePagerModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#onePagerModal" style="pointer-events: none; opacity: 0.65; cursor: not-allowed;">
                                                        Upload</a></td>
                                                         @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                    @endif
                                                    
                                                    <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                                @endif
                                        </tr>
                                        @endif
                                        @if(isset($incubationFormItem->mou_upload_status) && $incubationFormItem->mou_upload_status == '1' && isset($pitchDeck->incubation_agreement) && !empty($pitchDeck->incubation_agreement))
    

                                        <tr>
                                        <td>Incubation Agreement</td>                                        
                                            
                                             <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_MOU.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->incubation_agreement) && !empty($pitchDeck->incubation_agreement) ||  $fileExists)
                                           
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom onePagerModal" data-toggle="modal" data-ref-no="{{ $incubationFormItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#onePagerModal" style="pointer-events: none; opacity: 0.65; cursor: not-allowed;">
                                                    Upload</a></td>
                                                @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                                <td><a href="{{ route('viewlegal.file', ['filename' => $startup_file]) }}" class="dropdown action-button view-presentation-file-legal" data-file="{{ route('viewlegal.file', ['filename' => $startup_file]) }}" data-context="legal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                View</a></td>

                                            @else
                                           
                                                @if(in_array('Legal Team', $userRoles))
                                                    <td><a class="dropdown btn btn-primary btn-sm btn-custom onePagerModal" data-toggle="modal" data-ref-no="{{ $incubationFormItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#onePagerModal" style="pointer-events: none; opacity: 0.65; cursor: not-allowed;">
                                                    Upload</a></td>
                                                     @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif                                      
                                            
                                            <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif

                                        </tr>
                                        @endif
                                        <tr>
                                            <td>Pitch Deck</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_PRESENTATION.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/incubation_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if((isset($pitchDeck->pitch_deck) && !empty($pitchDeck->pitch_deck) && $pitchDeck->pitch_deck != 'NA') || $fileExists)                                  
                                                @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                                                <td>
                                                <a class="dropdown btn btn-primary btn-sm btn-custom pitchDeckModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#pitchDeckModal">Upload</a>
                                                </td>
                                                @endif
                                                <td><a href="#" class="view-file" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;" data-toggle="modal" data-target="#uniqueFileModal" data-file-url="{{ route('viewDocuments', ['filename' => $startup_file]) }}">
                                                View </a></td>
                                            @else
                                                
                                                @if(in_array('Legal Team', $userRoles) || in_array('Incubatees', $userRoles))
                                                <td>
                                                <a class="dropdown btn btn-primary btn-sm btn-custom pitchDeckModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#pitchDeckModal">Upload</a>
                                                </td>
                                                @endif
                                                
                                                <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif

                                        </tr>
                                        <tr>
                                            <td> DPIIT certificate</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_INFORMATION.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/incubation_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->additional_info_file) && !empty($pitchDeck->additional_info_file) && $pitchDeck->additional_info_file != 'NA' || $fileExists)
                                            @if(in_array('Legal Team', $userRoles))
                                            <td><a class="dropdown btn btn-primary btn-sm btn-custom uploadAdditionalInfoModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#uploadAdditionalInfoModal">Upload</a></td>
                                            @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                
                                            @endif
                                            <td><a href="#" class="view-file" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;" data-toggle="modal" data-target="#uniqueFileModal" data-file-url="{{ route('viewDocuments', ['filename' => basename($pitchDeck->additional_info_file)]) }}">View</a>
                                            
                                            @else
                                          
                                                @if(in_array('Legal Team', $userRoles))
                                                    <td><a class="dropdown btn btn-primary btn-sm btn-custom uploadAdditionalInfoModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#uploadAdditionalInfoModal">Upload</a></td>
                                            @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                               
                                                <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif

                                            </td>
                                        </tr>
                                        
                                        <!-- Additional rows initially hidden -->
                                        <tr class="additional-documents" style="display: none;">
                                            <td>Declaration of Non-Disqualification</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_annexure_1.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->declaration_of_non_disqualification) && !empty($pitchDeck->declaration_of_non_disqualification) || $fileExists)
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom declarationModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#declarationModal">Upload</a></td>
 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif                                         

                                                <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ $startup_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                View</a></td>
                                            @else
                                          
                                            @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom declarationModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#declarationModal">Upload</a></td>
                                             @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                            @endif
                                                </td>
                                                <td><span style="color: red; font-weight: 500;">File not available</span></td>

                                            @endif
                                            </td>
                                        </tr>

                                        <tr class="additional-documents" style="display: none;">
                                            <td>Annexure 2 Draft Board Resolution</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_annexure_2.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>                                    
                                            @if(isset($pitchDeck->annexure2_draft_board_resolution) && !empty($pitchDeck->annexure2_draft_board_resolution) || $fileExists)
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom annexure2Modal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#annexure2Modal">Upload</a></td>
 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                                <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ $startup_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                View
                                                </a></td>
                                            @else
                                               
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom annexure2Modal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#annexure2Modal">Upload</a></td>
                                                 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                                
                                                <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif

                                        </tr>

                                        <tr class="additional-documents" style="display: none;">

                                            <td>Project Details</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $legal_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_eec_info.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $legal_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->project_details) && !empty($pitchDeck->project_details) || $fileExists)
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom startupInfoModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#startupInfoModal">Upload</a></td>
 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                                <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ $legal_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                View</a></td>
                                            @else
                                              
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom startupInfoModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#startupInfoModal">Upload</a></td>
                                                 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @else
                                               
                                                @endif
                                                
                                                <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif
                                            
                                        </tr>

                                        <tr class="additional-documents" style="display: none;">
                                            <td>Draft Incubation Agreement</td>
                                            <?php

                                                // Construct the filename based on incubation reference number
                                                $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_draft_agreement.docx';

                                                // Define the path to your file within the storage disk
                                                $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                                // Check if the file exists
                                                $fileExists = Storage::exists($path);
                                                                                          
                                            ?>

                                            @if(isset($pitchDeck->draft_incubation_agreement) && !empty($pitchDeck->draft_incubation_agreement) || $fileExists)
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom draftIncubationAgreementModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#draftIncubationAgreementModal">Upload</a></td>
                                         @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                                <td><a href="{{ route('view.file', ['filename' => $startup_file ]) }}" 
                                                    style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                        <button type="button" class="dropdown action-button" style="color: #007bff; background: transparent; border: none; padding: 0; cursor: pointer;">
                                                            View
                                                        </button>
                                                    </a></td>
                                            @else
                                           
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom draftIncubationAgreementModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#draftIncubationAgreementModal">Upload</a></td>
                                                 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                                </td>
                                                <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif

                                        </tr>

                                        <tr class="extra-documents" style="display: none;">
                                            
                                            <td>Article Of Association</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_AOA.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->article_of_association) && !empty($pitchDeck->article_of_association) || $fileExists )
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom articleOfAssociationModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#articleOfAssociationModal">Upload</a></td>
 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                                <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{  $startup_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                View</a></td>
                                            @else
                                            
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom articleOfAssociationModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#articleOfAssociationModal">Upload</a></td>
                                                 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                                </td>
                                                <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif
                                            
                                        </tr>
                                        <tr class="extra-documents" style="display: none;">
                                            <td>Memorandum Of Association</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_MOA.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->memorandum_of_association) && !empty($pitchDeck->memorandum_of_association) || $fileExists )
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom memorandumOfAssociationModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#memorandumOfAssociationModal">Upload</a></td>
 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                                <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ $startup_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                View</a></td>
                                            @else
                                        
                                            @if(in_array('Legal Team', $userRoles))
    
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom memorandumOfAssociationModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#memorandumOfAssociationModal">Upload</a></td>
                                             @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                            @endif
                                            
                                            <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif
                                          
                                        </tr>
                                        <tr class="extra-documents" style="display: none;">
                                            <td>Certificate of Incorporation</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_COI.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->certificate_of_incorporation) && !empty($pitchDeck->certificate_of_incorporation) || $fileExists)
                                                @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom certificateOfIncorporationModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#certificateOfIncorporationModal">Upload</a></td>
 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                                <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ $startup_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                View</a></td>
                                            @else
                                           <!--  <td>Not Uploaded</td> -->
                                            
                                            @if(in_array('Legal Team', $userRoles))
    
                                            <td><a class="dropdown btn btn-primary btn-sm btn-custom certificateOfIncorporationModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#certificateOfIncorporationModal">Upload</a></td>
                                             @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                         
                                            @endif
                                            
                                            <td><span style="color: red; font-weight: 500;">File not available</span></td>

                                            @endif
                                        </tr>

                                        <tr class="extra-documents" style="display: none;">
                                            <td>MGT-7 field form under ROC</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_mgt_fields.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->mgt_field_form_under_roc) && !empty($pitchDeck->mgt_field_form_under_roc) || $fileExists)
                                            @if(in_array('Legal Team', $userRoles))
                                            <td><a class="dropdown btn btn-primary btn-sm btn-custom mgt7Modal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#mgt7Modal">Upload</a></td>
 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                            @endif          
                                            <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ $startup_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">View</a></td>
                                            @else
                                            
                                            @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom mgt7Modal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#mgt7Modal">Upload</a></td>
                                                 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                            @endif
                                            </td>
                                            <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif
                                            
                                        </tr>
                                         <tr class="extra-documents" style="display: none;">
                                            <td>AOC-4</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_AOC_4.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->aoc) && !empty($pitchDeck->aoc) || $fileExists)
                                            @if(in_array('Legal Team', $userRoles))
                                            <td><a class="dropdown btn btn-primary btn-sm btn-custom aocModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#aocModal">Upload</a></td>

                                            @endif          
                                            <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ $startup_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">View</a></td>
                                            @else
                                            
                                            @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom aocModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#aocModal">Upload</a></td>
                                            @endif
                                            </td>
                                            <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif
                                            
                                        </tr>
                                        
                                        <tr class="extra-documents" style="display: none;">
                                            <td>KYC of Directors</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_KYC.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->kyc_of_directors) && !empty($pitchDeck->kyc_of_directors) || $fileExists)
                                            @if(in_array('Legal Team', $userRoles))
                                            <td><a class="dropdown btn btn-primary btn-sm btn-custom kycDirectorsModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#kycDirectorsModal">Upload</a></td>
 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                                @endif
                                                <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ $startup_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                View</a></td>
                                            @else
                                           
                                            @if(in_array('Legal Team', $userRoles))
                                            <td><a class="dropdown btn btn-primary btn-sm btn-custom kycDirectorsModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#kycDirectorsModal">Upload</a></td>
                                             @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                            @endif
                                            
                                            <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif
                                            </td>
                                        </tr>
                                        <tr class="extra-documents" style="display: none;">
                                            <td>INC-20A filed form along with challan</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file = str_replace('/', '_', $firstItem->incubation_ref_no) . '_INC_20.pdf';

                                            // Define the path to your file within the storage disk
                                            $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;

                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->inc_form) && !empty($pitchDeck->inc_form) || $fileExists)
                                            @if(in_array('Legal Team', $userRoles))
                                            <td><a class="dropdown btn btn-primary btn-sm btn-custom inc20AModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#inc20AModal">Upload</a></td>
 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                            @endif
                                            <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ $startup_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                            View</a></td>
                                            @else
                                            
                                            @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom inc20AModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#inc20AModal">Upload</a></td>
                                                 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                            @endif
                                            </td>
                                            <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif
                                            
                                        </tr>
                                        <tr class="extra-documents" style="display: none;">
                                            <td>Declaration Paid-up</td>
                                            <?php
                                            
                                            // Construct the filename based on incubation reference number
                                            $startup_file1 = str_replace('/', '_', $firstItem->incubation_ref_no) . '_declr_paidup.pdf';
                                            $startup_file2 = str_replace('/', '_', $firstItem->incubation_ref_no) . '_declr_paidup.docx';

                                            // Full storage paths
                                            $fullPath1 = storage_path("app/public/uploads/incubationApplication/startup_documents/") . $startup_file1;
                                            $fullPath2 = storage_path("app/public/uploads/incubationApplication/startup_documents/") . $startup_file2;

                                            // Check file existence
                                            $file1Exists = file_exists($fullPath1);
                                            $file2Exists = file_exists($fullPath2);
                                            // Define the path to your file within the storage disk
                                           // $path = 'public/uploads/incubationApplication/startup_documents/' . $startup_file;
                                           if ($file1Exists) {
                                            $startup_file = $startup_file1;
                                           
                                            }
                                            if ($file2Exists) {
                                                $startup_file = $startup_file2;
                                            }
                                            if (!$file1Exists && !$file2Exists) {
                                                $startup_file=null;
                                            }
                                          
                                            // Check if the file exists
                                            $fileExists = Storage::exists($path);
                                                                                        
                                            ?>
                                            @if(isset($pitchDeck->declaration_paid_up) && !empty($pitchDeck->declaration_paid_up) || $fileExists)
                                            @if(in_array('Legal Team', $userRoles))
                                            <td><a class="dropdown btn btn-primary btn-sm btn-custom DeclPaidupModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#DeclPaidupModal">Upload</a></td>
 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                            @endif
                                                @if(str_ends_with($startup_file, '.pdf'))
                                                <td><a href="javascript:void(0);" class="dropdown action-button view-presentation-file" data-presentation-file="{{ $startup_file }}" data-toggle="modal" data-target="#presentationFilePathModal" style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                View</a></td>
                                                @elseif(str_ends_with($startup_file, '.docx'))
                                                <td><a href="{{ route('view.file', ['filename' => $startup_file ]) }}" 
                                                    style="color: #007bff; font-weight: 500; border: 1px solid #007bff; border-radius: 5px; padding: 3px 8px; text-align: center; text-decoration: none; transition: all 0.3s ease; display: inline-block; max-width: 60px; overflow: hidden; white-space: nowrap;">
                                                        <button type="button" class="dropdown action-button" style="color: #007bff; background: transparent; border: none; padding: 0; cursor: pointer;">
                                                            View
                                                        </button>
                                                    </a></td>
                                                @else
                                                <td><span style="color: red; font-weight: 500;">File not available</span></td>

                                                @endif
                                               
                                            @else
                                            
                                            @if(in_array('Legal Team', $userRoles))
                                                <td><a class="dropdown btn btn-primary btn-sm btn-custom DeclPaidupModal" data-toggle="modal" data-ref-no="{{ $firstItem->incubation_ref_no }}" data-startup-id="{{ $firstItem->startup_id }}" data-target="#DeclPaidupModal">Upload</a></td>
                                                 @elseif(in_array('Incubatees', $userRoles))
                                                <td>NA</td> 
                                            @endif
                                            </td>
                                            <td><span style="color: red; font-weight: 500;">File not available</span></td>
                                            @endif
                                            
                                        </tr>
                                    </tbody>
                                </table>
                                <!-- See More Documents link -->
                                <div class="text-center mt-3">
                                    <a href="javascript:void(0);" id="seeMoreDocs" class="btn btn-outline-primary btn-sm">See More Documents</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const seeMoreLink = document.getElementById('seeMoreDocs');
                    const additionalDocuments = document.querySelectorAll('.additional-documents');
                    const extraDocuments = document.querySelectorAll('.extra-documents');

                    seeMoreLink.addEventListener('click', function() {
                        if (seeMoreLink.textContent.includes('See More')) {
                            additionalDocuments.forEach(function(row) {
                                row.style.display = 'table-row';
                            });
                            extraDocuments.forEach(function(row) {
                                row.style.display = 'table-row';
                            });
                            seeMoreLink.textContent = 'See Less Documents';
                        } else {
                            additionalDocuments.forEach(function(row) {
                                row.style.display = 'none';
                            });
                            extraDocuments.forEach(function(row) {
                                row.style.display = 'none';
                            });
                            seeMoreLink.textContent = 'See More Documents';
                        }
                    });
                });
            </script>
            
            <!---------------------------------------------------------------------------------------------->
            <!-------------------------------------------------------------//STARTUP/PRODUCT INFORMATION------------------------------->
            @if($firstItem->applicant_type != 'NA')

            <div class="rounded-lg bg-light p-4 company-profile-card" id="startup_information">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="documentation">
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2">
                            <h4 class="title" style="font-size: 24px; color: #2c3e50;">STARTUP/PRODUCT INFORMATION</h4>
                        </div>
                        <br>
                        <div id="accordion" class="accordion">
    @foreach ($incubation_details as $items)
    <div class="card mb-3">
        <!-- Problem Statement -->
        <div class="card-header">
            <h4 class="card-title">
                <a data-bs-toggle="collapse" href="#problem{{ $items->id }}">
                    Problem statement in one line (e.g., Uber: Waiting time for cabs is too long)
                    <span class="icon float-end">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 15.75L12 8.25l7.5 7.5"></path>
                        </svg>
                    </span>
                </a>
            </h4>
        </div>
        <div id="problem{{ $items->id }}" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">{{ $items->problem_headline }}</div>
        </div>
    </div>

    <!-- Solution -->
    <div class="card mb-3">
        <div class="card-header">
            <h4 class="card-title">
                <a data-bs-toggle="collapse" href="#solution{{ $items->id }}">
                    Does your solution solve this problem? How?
                    <span class="icon float-end">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 15.75L12 8.25l7.5 7.5"></path>
                        </svg>
                    </span>
                </a>
            </h4>
        </div>
        <div id="solution{{ $items->id }}" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">{{ $items->solution_description }}</div>
        </div>
    </div>

    <!-- Vision -->
    <div class="card mb-3">
        <div class="card-header">
            <h4 class="card-title">
                <a data-bs-toggle="collapse" href="#vision{{ $items->id }}">
                    A compelling vision of your company and the depth of customer engagement
                    <span class="icon float-end">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 15.75L12 8.25l7.5 7.5"></path>
                        </svg>
                    </span>
                </a>
            </h4>
        </div>
        <div id="vision{{ $items->id }}" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">{{ $items->company_vision }}</div>
        </div>
    </div>

    <!-- Business Model -->
    <div class="card mb-3">
        <div class="card-header">
            <h4 class="card-title">
                <a data-bs-toggle="collapse" href="#businessModel{{ $items->id }}">
                    Business model (Who will pay? How much?)
                    <span class="icon float-end">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 15.75L12 8.25l7.5 7.5"></path>
                        </svg>
                    </span>
                </a>
            </h4>
        </div>
        <div id="businessModel{{ $items->id }}" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">{{ $items->business_model }}</div>
        </div>
    </div>

    <!-- Intellectual Property -->
    <div class="card mb-3">
        <div class="card-header">
            <h4 class="card-title">
                <a data-bs-toggle="collapse" href="#ip{{ $items->id }}">
                    Intellectual property involved, Patent filing status
                    <span class="icon float-end">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 15.75L12 8.25l7.5 7.5"></path>
                        </svg>
                    </span>
                </a>
            </h4>
        </div>
        <div id="ip{{ $items->id }}" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">{{ $items->intellectual_property }}</div>
        </div>
    </div>

    <!-- Scaling Potential -->
    <div class="card mb-3">
        <div class="card-header">
            <h4 class="card-title">
                <a data-bs-toggle="collapse" href="#scaling{{ $items->id }}">
                    Scaling potential of the business
                    <span class="icon float-end">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 15.75L12 8.25l7.5 7.5"></path>
                        </svg>
                    </span>
                </a>
            </h4>
        </div>
        <div id="scaling{{ $items->id }}" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">{{ $items->potential_of_business }}</div>
        </div>
    </div>

 <!-- Sector and sub-sector -->
 <div class="card mb-3">
        <div class="card-header">
            <h4 class="card-title">
                <a data-bs-toggle="collapse" href="#sector{{ $items->id }}">
                Sector and sub-sector of the company         
                
                <span class="icon float-end">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 15.75L12 8.25l7.5 7.5"></path>
                        </svg>
                    </span>
                </a>
            </h4>
        </div>
        <div id="sector{{ $items->id }}" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">{{ $items->sector }}</div>
        </div>
    </div>
</div>

<!-- Investment interests  -->
<div class="card mb-3">
        <div class="card-header">
            <h4 class="card-title">
                <a data-bs-toggle="collapse" href="#investinterest{{ $items->id }}">
                Investment interests if any, Awards or recognitions if any (Similar companies fundraising history, Awards of national or international importance with details in 1 or 2 sentences)                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 15.75L12 8.25l7.5 7.5"></path>
                        </svg>
                    </span>
                </a>
            </h4>
        </div>
        <div id="investinterest{{ $items->id }}" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">{{ $items->investment_interest }}</div>
        </div>
    </div>
</div>
<!-- team suitable for project -->
<div class="card mb-3">
        <div class="card-header">
            <h4 class="card-title">
                <a data-bs-toggle="collapse" href="#suitable{{ $items->id }}">
                Why is your team suitable for carrying out the project (indicate relevant education, experience, diversity, etc. in 2 to 3 sentences) 
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 15.75L12 8.25l7.5 7.5"></path>
                        </svg>
                    </span>
                </a>
            </h4>
        </div>
        <div id="suitable{{ $items->id }}" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">{{ $items->suitable_reason }}</div>
        </div>
    </div>
</div>
<!-- Anticipating crucial backing -->
<div class="card mb-3">
        <div class="card-header">
            <h4 class="card-title">
                <a data-bs-toggle="collapse" href="#anticipation{{ $items->id }}">
                Anticipating crucial backing
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 15.75L12 8.25l7.5 7.5"></path>
                        </svg>
                    </span>
                </a>
            </h4>
        </div>
        <div id="anticipation{{ $items->id }}" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">{{ $items->specific_support_needed }}</div>
        </div>
    </div>

<!-- URL link for video -->
<div class="card mb-3">
        <div class="card-header">
            <h4 class="card-title">
                <a data-bs-toggle="collapse" href="#urllink{{ $items->id }}">
                URL link for video          
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4.5 15.75L12 8.25l7.5 7.5"></path>
                        </svg>
                    </span>
                </a>
            </h4>
        </div>
        <div id="urllink{{ $items->id }}" class="collapse" data-bs-parent="#accordion">
            <div class="card-body">{{ $items->video_url_link }}</div>
        </div>
    </div>
</div>

                            <hr>
                            @endforeach
                        </div>
                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
                    </div>
                </div>
            </div>
@endif
            <!---------------------------------------------------------------------------------------------->
        
        <!-- /Page Content -->
    </div>
    <!-- /Page Wrapper -->
</div>
 <!-- Unique Modal for Viewing Files -->
 <div class="modal fade" id="uniqueFileModal" tabindex="-1" role="dialog" aria-labelledby="uniqueFileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 900px;">
        <div class="modal-content">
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
$(document).ready(function () {
    $('.view-file').click(function () {
        var fileUrl = $(this).data('file-url');
        console.log('File URL:', fileUrl); // Debugging

        if (!fileUrl) {
            console.error('No file URL found for this element.');
            return;
        }

        // Ensure HTTPS if current page is HTTPS
        if (window.location.protocol === 'https:' && fileUrl.startsWith('http:')) {
            fileUrl = fileUrl.replace('http:', 'https:');
            console.log('Updated File URL (HTTPS):', fileUrl);
        }

        // Add cache-busting parameter
        var cacheBustedUrl = fileUrl + '?t=' + new Date().getTime();

        // Show spinner and hide iframe
        $('#spinner').show();
        $('#uniqueFileViewer').hide();
        $('#uniqueFileViewer').attr('src', 'about:blank'); // Clear iframe first

        // Fetch the file via AJAX
        $.ajax({
            url: cacheBustedUrl,
            method: 'GET',
            xhrFields: {
                responseType: 'blob' // Expect a binary file
            },
            success: function (response) {
                console.log('AJAX Request Successful');
                var fileViewerUrl = URL.createObjectURL(response); // Create object URL for blob
                $('#uniqueFileViewer').attr('src', fileViewerUrl);

                // Wait for the iframe to load before showing it
                $('#uniqueFileViewer').on('load', function () {
                    $('#spinner').hide();
                    $('#uniqueFileViewer').show();
                });
            },
            error: function (xhr, status, error) {
                console.error('Error fetching file:', error);
                alert('File not found');
                $('#spinner').hide();
            }
        });
    });

    // Cleanup when modal is closed
    $('#uniqueFileModal').on('hidden.bs.modal', function () {
        $('#uniqueFileViewer').attr('src', 'about:blank');
        $('#spinner').hide();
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
<script>
        var userRoles = @json($userRoles);
        $(document).ready(function() {

            // Event handler for legal presentation files
            $(document).on('click', '.view-presentation-file-legal', function() {
                var fileUrl = $(this).data('file');
                var context = $(this).data('context');

                // Log context for debugging
                console.log('Context:', fileUrl);
                // Check context before executing
                if (context === 'legal') {
                    var urlParts = fileUrl.split('/');
                    var filename = urlParts[urlParts.length - 1];
                    var encodedFilename = encodeURIComponent(filename);
                    console.log('File name:', encodedFilename);

                    var url = '/view/legal-document/' + encodedFilename;

                    // Show PDF in the modal
                    showPDFInModal(url, 'legalpresentation');
                }
            });
            // Function to handle the setting of modal fields
            function setModalFields(button) {
                var id = $(button).data('id');
                var startup_id = $(button).data('startup-id');
                var refNo = $(button).data('ref-no');
                var fy = $(button).data('financial-year');
                var appId = $(button).data('application-id');
                var targetModal = $(button).data('target');
                var equity_revenue_sharing = $(button).data('equity_revenue_sharing');
                var founder_img = $(button).data('founder-img');
                var revenue_percentage = $(button).data('revenue-percentage');
                var ajaxUrl = window.location.origin + '{{ route('viewForEditCompanyProfile', [], false) }}';

                // Log the initial URL for debugging purposes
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
                        id: id,
                        refNo: refNo,
                        applicationId: appId,
                        modalName: targetModal,
                        startup_id: startup_id,
                        fy: fy,
                    },
                    success: function(response) {
                        $(targetModal).find('.modal_ref_no').val(refNo);
                        $(targetModal).find('.application_id').val(appId);
                        $(targetModal).find('.startup_id').val(startup_id);
                        $(targetModal).find('.id').val(id);
                        $(targetModal).find('.fy').val(fy);
                        $(targetModal).find('.revenue-percentage').val(revenue_percentage);
                                                
                        if (targetModal === '#editCompanyProfile') {
                            //Update company details .................
                            $(targetModal).find('#companyName').val(response.startup_name);
                            $(targetModal).find('#companystage').val(response.stage_of_startup);
                            $(targetModal).find('#companyEmail').val(response.email_id);
                            $(targetModal).find('#contactNumber').val(response.mobile_number);
                            $(targetModal).find('#cin').val(response.cin);
                            $(targetModal).find('#dpiit').val(response.dpiit);
                            $(targetModal).find('#companyPan').val(response.company_pan);
                            $(targetModal).find('#websiteLink').val(response.website);
                            $(targetModal).find('#womenPromoter').val(response.women_promoter);
                            $(targetModal).find('#iitkAlumni').val(response.iitk_alumni);
                            $(targetModal).find('#misLink').val(response.mis_link);
                            $(targetModal).find('#modeOfIncubation').val(response.mode_of_incubation);
                            $(targetModal).find('#agreementDate').val(response.agreement_date);
                            $(targetModal).find('#expiryDate').val(response.expiry_date);
                            $(targetModal).find('#dateOfIncorporation').val(response.date_of_incorporate);
                            $(targetModal).find('#companyDescription').val(response.description);
                        } else if (targetModal === "#editCompanyProfileByPM") {
                         console.log(JSON.stringify(response));
                            if (response.l3_action == 1 && response.equity_revenue_sharing_action == 2 && response.application_status == 1) {
                                var equityRevenueArray = response.equity_revenue_sharing.split(',');
                                $(targetModal).find('input[name="equity_value"]').val(equityRevenueArray[0].trim()).attr('readonly', true);
                                $(targetModal).find('input[name="revenue_value"]').val(equityRevenueArray[1].trim()).attr('readonly', true);

                              /*   $(targetModal).find('#equity_value').val(equityRevenueArray[0].trim()).attr('disabled', true);
                                $(targetModal).find('#revenue_value').val(equityRevenueArray[1].trim()).attr('disabled', true); */
                            }/* else{
                                $(targetModal).find('#equity_value').val(response.stage_of_startup).attr('disabled', true);
                                $(targetModal).find('#revenue_value').val('wnejwwjewe').attr('disabled', true);
                            } */
                            $(targetModal).find('#companystage').val(response.stage_of_startup);
                            $(targetModal).find('#companyName').val(response.startup_name);
                            $(targetModal).find('#companyAdd').val(response.registered_office_address);
                            $(targetModal).find('#companyEmail').val(response.email_id);
                            $(targetModal).find('#contactNumber').val(response.mobile_number);
                            $(targetModal).find('#cin').val(response.cin);
                            $(targetModal).find('#dpiit').val(response.dpiit);
                            $(targetModal).find('#companyPan').val(response.company_pan);
                            $(targetModal).find('#websiteLink').val(response.website);
                            $(targetModal).find('#womenPromoter_1').val(response.women_promoter);    
                            $(targetModal).find('#iitkAlumni_1').val(response.iitk_alumni);
                            $(targetModal).find('#misLink').val(response.mis_link);
                            $(targetModal).find('#agreementDate').val(response.agreement_date);
                            $(targetModal).find('#expiryDate').val(response.expiry_date);
                            $(targetModal).find('#modeOfIncubation').val(response.mode_of_incubation);
                            $(targetModal).find('#dateOfIncorporation').val(response.date_of_incorporate);
                            $(targetModal).find('#companyDescription').val(response.description);
                            $(targetModal).find('#employmentPermanent').val(response.employment_permanent);
                            $(targetModal).find('#employmentContractual').val(response.employment_contractual);
                            $(targetModal).find('#womenLedName_1').val(response.women_promoter_name);
                            $(targetModal).find('#iitkAlumniName_1').val(response.iitk_alumni_name);
                            $(targetModal).find('#already_incubated').val(response.already_incubated);


                        } else if (targetModal === "#editFounderModal") {
                            //Update company details .................
                            $(targetModal).find('#profileName').val(response.name);
                            $(targetModal).find('#fatherName').val(response.fathers_name);
                            $(targetModal).find('#profileEmail').val(response.email);
                            $(targetModal).find('#contactNumber').val(response.contact_number);
                            $(targetModal).find('#alternateContactNumber').val(response.alternate_contact);
                            $(targetModal).find('#panNumber').val(response.pan_no);
                            $(targetModal).find('#highestQualification').val(response.highest_qualification);
                            $(targetModal).find('#workExperience').val(response.work_experience);
                             $(targetModal).find('#onboardingDate').val(response.onboarding_date);
                           $(targetModal).find('#domainExpertise').val(response.domain_expertise);
                            var fullTimeInVenture = response.full_time_in_venture || null; 
                            $(targetModal).find('#fullTimeInVenture').val(fullTimeInVenture);

                            $(targetModal).find('#linkedinProfile').val(response.linkedin_profile_url);
                            $(targetModal).find('#dob').val(response.dob);
                            $(targetModal).find('#address').val(response.address);
                            $(targetModal).find('#position').val(response.position);
                            $(targetModal).find('#din').val(response.din);
                            $(targetModal).find('#founderAdhar').val(response.founder_adhar);
                            $(targetModal).find('#founderProfile').val(response.founder_profile);
                        } else if (targetModal === '#viewProfileModal') {
            
                            
                            /* $('#founderImage').attr('src', founder_img ? founder_img : '/assets/images/default_image.png'); // Fallback image*/
                            $('#founderImage').attr('src', founder_img ? founder_img : "{{ asset('assets/images/default-entity.png') }}");
                            $('#founderName').text(response.name ? response.name : 'N/A');
                            $('#founderEmail').text(response.email ? response.email : 'N/A');
                            $('#founderNameDetail').text(response.name ? response.name : 'N/A');
                            $('#founderFatherName').text(response.fathers_name ? response.fathers_name : 'N/A');
                            $('#founderEmailDetail').text(response.email ? response.email : 'N/A');
                            $('#founderContactNumber').text(response.contact_number ? response.contact_number : 'N/A');
                            $('#founderAlternateContactNumber').text(response.alternate_contact ? response.alternate_contact : 'N/A');
                            $('#founderPAN').text(response.pan_no ? response.pan_no : 'N/A');
                            $('#founderQualification').text(response.highest_qualification ? response.highest_qualification : 'N/A');
                            $('#founderExperience').text(response.work_experience ? response.work_experience : 'N/A');
                            $('#founderRole').text(response.position ? response.position : 'N/A');
                            $('#founderExpertise').text(response.domain_expertise ? response.domain_expertise : 'N/A');
                            $('#founderFullTime').text(response.full_time_in_venture ? response.full_time_in_venture : 'N/A');
                            $('#founderDOB').text(response.dob ? response.dob : 'N/A');
                            $('#founderLinkedin').text(response.linkedin_profile_url ? response.linkedin_profile_url : 'N/A');

                        } else if (targetModal === '#addCoFounderModal') {
                        } else if (targetModal === '#addRevenueModal') {
                           // alert("eljr4eoi4jtoijtoi");
                            $(targetModal).find('#revenueSharePercentage').val(response.percentage_of_revenue_share);
                            $(targetModal).find('#totalRevenue').val(response.total_revenue);
                            $(targetModal).find('#revenueShare').val(response.revenue_share);
                            $(targetModal).find('#revenueShareStatus').val(response.status_of_revenue_share);
                            $(targetModal).find('#netprofit').val(response.netprofit);
                            $(targetModal).find('#turnover').val(response.turnover);
                            $(targetModal).find('#currentvaluation').val(response.current_valuation);


                            $(targetModal).modal('show');

                        }else if(targetModal === '#updateEquityModal'){
                            $(targetModal).find('#totalShares').val(response.total_shares);
                            $(targetModal).find('#paidUpCapital').val(response.paid_up_capital);
                            $(targetModal).find('#equityPercentage').val(response.equity_percentage);
                            $(targetModal).find('#totalShareToBeTransferred').val(response.share_to_be_transferred);
                            $(targetModal).find('#shareTransferStatus').val(response.share_transfer_status);

                            $(targetModal).modal('show');
                        }
                        else if(targetModal === '#editFunding'){
                            console.log(response); // Log the entire response to the console

                            if (response.debt !== null && response.debt !== undefined) {
                                console.log("Debt condition met");
                                $(targetModal).find('#fundingType').val('Debt').trigger('change');
                                $(targetModal).find('#fundAmount').val(response.debt);

                            }
                            else if (response.fund_grant !== null && response.fund_grant !== undefined) {
                                console.log("Grant condition met");
                                $(targetModal).find('#fundingType').val('Grant').trigger('change');
                                $(targetModal).find('#fundAmount').val(response.fund_grant);

                            } else if (response.csr !== null && response.csr !== undefined) {
                                console.log("CSR condition met");
                                $(targetModal).find('#fundingType').val('CSR').trigger('change');
                                $(targetModal).find('#fundAmount').val(response.csr);

                            } else if (response.equity !== null && response.equity !== undefined) {
                                console.log("Equity condition met");
                                $(targetModal).find('#fundingType').val('Equity').trigger('change');
                                $(targetModal).find('#fundAmount').val(response.equity);

                            } else {
                                console.warn('No funding details found');
                            }

                            $(targetModal).find('#category').val(response.category);
                            $(targetModal).find('#sector').val(response.sector);
                            $(targetModal).find('#year').val(response.year);
                            $(targetModal).find('#stage').val(response.stage);
                            $(targetModal).find('#sector').val(response.type);
                            $(targetModal).find('#funding_name').val(response.source);
                            $(targetModal).find('#funding_agency').val(response.funding_agency);


                          //  $(targetModal).modal('show');
                           // alert("lkjedfoiewhdoiwqhdoi"+response);
                        }
                         else if (targetModal === '#deleteCoFounderModal') {

                            // Fetch and update cofounder names for the dropdown
                            $.ajax({
                                url: '{{ route("get-cofounders") }}',
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    startup_id: startup_id,
                                },
                                success: function(cofounders) {
                                    var dropdown = $(targetModal).find('#dropdownSelect');
                                    dropdown.empty();
                                    $.each(cofounders, function(index, cofounder) {
                                        dropdown.append(new Option(cofounder.name, cofounder.id));
                                    });
                                },
                                error: function(error) {
                                    console.error("Error fetching cofounders:", error);
                                }
                            });
                        } else if (targetModal === '#edit_agreement_modal') {

                                $(targetModal).find('#agreement_start').val(response.agreement_date);
                                $(targetModal).find('#agreement_end').val(response.expiry_date);
                                $(targetModal).find('#equity_value').val(response.equity);
                                $(targetModal).find('#revenue_value').val(response.revenue);
                                $(targetModal).find('#remark').val(response.remark);

                         }
                        if (userRoles.includes('Incubatees') || userRoles.includes('PIC')) {
                            var equityRevenueArray = equity_revenue_sharing.split(',');
                            $(targetModal).find('input[name="equity_value"]').val(equityRevenueArray[0].trim());
                            $(targetModal).find('input[name="revenue"]').val(equityRevenueArray[1].trim());
                        }
                    },
                    error: function(error) {
                        console.error("Error loading modal content:", error);
                    }
                });
            }


            // Event listener for dropdown items
            $('.dropdown').click(function() {
                setModalFields(this);
            });
        });
    </script>

    <script>
   $(document).ready(function() {
    $('.view-presentation-file').click(function() {
        var presentationFileName = $(this).data('presentation-file');

        if (!presentationFileName || presentationFileName.trim() === '') { 
            alert('File not found');
            return;
        }

        console.log('Presentation File Name:', presentationFileName);
        $('#pdfViewer').attr('src', '');

        // Generate a timestamp to prevent caching
        var timestamp = new Date().getTime(); 

        $.ajax({
            url: '/fetch-pdf/' + encodeURIComponent(presentationFileName) + '?t=' + timestamp, 
            method: 'GET',
            xhrFields: {
                responseType: 'blob' 
            },
            success: function(response) {
                if (response.size === 0) { 
                    alert('File not found');
                } else {
                    console.log('AJAX Request Successful');

                    // Create a new blob URL for the PDF
                    var pdfUrl = URL.createObjectURL(response);
                    console.log('PDF URL:', pdfUrl);

                    // Set the src of the iframe without ?t=
                    $('#pdfViewer').attr('src', pdfUrl);

                    // Revoke the previous URL after a short delay to free memory
                    setTimeout(() => URL.revokeObjectURL(pdfUrl), 10000);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Request Failed:', status, error);
                alert('Failed to load the file.');
            }
        });
    });
});


    </script>
    <script>
        $(document).ready(function() {
            $('.view-presentation-file-grantAgreement').click(function() {
                var presentationFileName = $(this).data('presentation-file');

                if (!presentationFileName || presentationFileName.trim() === '') { // Check if the presentation file name is null, empty, or just whitespace
                    alert('File not found');
                    return; // Exit the function if the file name is not provided
                }

                console.log('Presentation File Name:', presentationFileName); // Debugging
                $('#pdfViewer').attr('src', '');

                // Perform AJAX request to fetch the PDF file
                $.ajax({
                    url: '/fetch-pdf/' + encodeURIComponent(presentationFileName), // Correctly encode the file name
                    method: 'GET',
                    xhrFields: {
                        responseType: 'blob' // Ensure the response is treated as a blob
                    },
                    success: function(response) {
                        if (response.size === 0) { // If the response is empty, treat it as a missing file
                            alert('File not found');
                        } else {
                            console.log('AJAX Request Successful'); // Debugging
                            var pdfUrl = URL.createObjectURL(response); // Create object URL from response
                            console.log('PDF URL:', pdfUrl); // Debugging

                            $('#pdfViewer').attr('src', pdfUrl);
                            //    $('#presentationFilePathModal').modal('show'); // Show the modal after loading the PDF
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Request Failed:', status, error);
                        alert('Failed to load the file.');
                    }
                });
            });
        });
    </script>
     <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
     <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> 
    
    <script>
        (function () {
            var trigger = document.getElementById('applicationTimelineTrigger');
            var drawer = document.getElementById('applicationTimelineDrawer');
            var closeButton = document.getElementById('applicationTimelineClose');
            var backdrop = document.getElementById('applicationTimelineBackdrop');

            if (!trigger || !drawer || !closeButton || !backdrop) return;

            function openTimeline() {
                backdrop.hidden = false;
                requestAnimationFrame(function () {
                    drawer.classList.add('is-open');
                    backdrop.classList.add('is-visible');
                });
                drawer.setAttribute('aria-hidden', 'false');
                trigger.setAttribute('aria-expanded', 'true');
                document.body.classList.add('application-timeline-open');
                closeButton.focus();
            }

            function closeTimeline() {
                drawer.classList.remove('is-open');
                backdrop.classList.remove('is-visible');
                drawer.setAttribute('aria-hidden', 'true');
                trigger.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('application-timeline-open');
                window.setTimeout(function () { backdrop.hidden = true; }, 220);
                trigger.focus();
            }

            trigger.addEventListener('click', openTimeline);
            closeButton.addEventListener('click', closeTimeline);
            backdrop.addEventListener('click', closeTimeline);
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && drawer.classList.contains('is-open')) closeTimeline();
            });
        })();
    </script>
     @endsection
