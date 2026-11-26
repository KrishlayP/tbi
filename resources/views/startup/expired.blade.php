@extends('layouts.master')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/centralised-startups.css') }}?v={{ file_exists(public_path('assets/css/centralised-startups.css')) ? filemtime(public_path('assets/css/centralised-startups.css')) : '1' }}">
@endsection
@section('content')
@include('startup.incubatedstartupmodal')
@include('incubation.modal')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<style>
    /* Download Button Hover */
    #downloadBtn:hover {
        background-color: #28a745;
        font-weight: bold;
        color: #fff;
    }

    #downloadBtn:hover::after {
        color: #fff;
    }

    /* Table Styling */
    #incubationDatatable {
        width: 100%;
        table-layout: fixed; /* Fixed layout for column widths */
    }

    #incubationDatatable th,
    #incubationDatatable td {
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        position: relative;
        word-wrap: break-word;
    }

    /* Ensure all td content is visible on hover */
    #incubationDatatable td:hover {
        white-space: normal;
        overflow: visible;
        text-overflow: clip;
    }

    /* Flex container for action buttons inside table cell */
    .action-cell {
        display: flex;
        justify-content: flex-end; /* aligns items to the right */
        align-items: center;
        gap: 5px; /* space between buttons/text */
    }

    /* Column widths */
    .col-1 { width: 5%; }
    .col-2 { width: 5%; }
    .col-3 { width: 18%; }
    .col-4 { width: 15%; }
    .col-5 { width: 10%; }
    .col-6 { width: 10%; }
    .col-7 { width: 10%; }
    .col-8 { width: 10%; }
    .col-9 { width: 10%; }
    .col-10 { width: 8%; }

    /* Hover highlight for links */
    .hover-highlight:hover {
        text-decoration: underline;
        color: #0a58ca !important;
        cursor: pointer;
    }

    .launch-application-modal:hover i {
        color: #0a58ca;
    }

    /* Right slide modal */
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

    /* Responsive Table */
    @media (max-width: 1200px) {
        #incubationDatatable th, #incubationDatatable td {
            font-size: 13px;
            padding: 6px;
        }
    }

    @media (max-width: 768px) {
        #incubationDatatable th, #incubationDatatable td {
            font-size: 12px;
            padding: 4px;
        }
    }
</style>

<div class="page-wrapper">
    <div class="content container-fluid centralised-startups-page">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Expired Startups <span id="year"></span></h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Expired Startups</li>
                    </ul>
                </div>
            </div>
        </div>

        {!! Toastr::message() !!}
                <input type="hidden" id="all_departments" value="{{ implode(',', $allDepartments) }}">

        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive centralised-table-shell">
                    <table class="table table-striped custom-table mb-0" id="incubationDatatable">
                        <thead>
                            <tr>
                                <th class="col-1">#</th>
                                @if(in_array('Legal Team', $userRoles) || in_array('Incubation Manager', $userRoles))
                                <th class="col-2">Actions</th>
                                @endif
                                <th class="col-3">Reference #</th>
                                <th class="col-4">Startup Name</th>
                                <th class="col-5">Vertical</th>
                                <th class="col-6">Applied Date</th>
                                <th class="col-7">Agreement Date</th>
                                <th class="col-8">Expiry Date</th>
                                <th class="col-10">Program Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($expired_startups as $index => $items)
                            @php
                          //  print_r( $items);
                                $getAgreementDetails = getAgreementDates($items->id);
                                $agreementDate = !empty($getAgreementDetails->start_date) ? \Carbon\Carbon::parse($getAgreementDetails->start_date)->format('d M Y') : 'NA';
                                $expiryDate = !empty($getAgreementDetails->end_date) ? \Carbon\Carbon::parse($getAgreementDetails->end_date)->format('d M Y') : 'NA';
                                $apply_date = !empty($items->apply_date) ? \Carbon\Carbon::parse($items->apply_date)->format('d M Y') : 'NA';
                                $color = 'red'; $textColor = 'white';
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                @if(in_array('Legal Team', $userRoles))
                                <td class="action-cell">
                                    <div class="dropdown">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#"
                                           data-toggle="dropdown" aria-expanded="false">
                                            Action <i class="fa fa-dot-circle-o text-purple"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item graduateinprogress" data-toggle="modal"
                                               data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}"
                                               data-application-id="{{ $items->id }}" data-target="#graduate_in_progress">
                                               <i class="fa fa-toggle-on" style="color:black;"></i> Graduate
                                            </a>
                                            <a class="dropdown-item upload_agreement_modal" data-toggle="modal"
                                               data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}"
                                               data-startup-id="{{ $items->id }}" data-target="#upload_agreement_modal">
                                               <i class="fa fa-toggle-on" style="color:black;"></i> Re-Incubate
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                @elseif(in_array('Incubation Manager', $userRoles))
                                <td class="action-cell">
                                    <div class="dropdown">
                                        <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#"
                                           data-toggle="dropdown" aria-expanded="false">
                                           <i class="fa fa-dot-circle-o text-purple"></i> Actions
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item switch_vertical" data-toggle="modal"
                                               data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}"
                                               data-application-id="{{ $items->id }}"
                                               data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                               <i class="fa fa-toggle-on" style="color:black;"></i> Switch Vertical
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                @endif
                                <td>
                                    <a href="{{ url('form/incubation/' . $items->id) }}">
                                        {{ $items->incubation_ref_no }}
                                    </a>
                                </td>
                                <td>
                                    <a class="dropdown launch-application-modal" data-toggle="modal"
                                       data-target="#launch-application-modal"
                                       data-ref-no="{{ $items->incubation_ref_no }}"
                                       data-application-id="{{ $items->id }}"
                                       style="color:#0056b3;">
                                        <span class="hover-highlight">{{ $items->startup_name }}</span>
                                    </a>
                                </td>
                                <td>{{ $items->domain }}</td>
                                <td>{{ $apply_date }}</td>
                                <td>{{ $agreementDate }}</td>
                                <td>
                                    <button style="background-color:{{ $color }}; color:{{ $textColor }}; border:none; border-radius:10px; padding:5px 10px;">
                                        {{ $expiryDate }}
                                    </button>
                                </td>
                                <td>{{ $items->iitk_alumni === 'FEP' ? $items->iitk_alumni : $items->program_name }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
 <!-- Graduate In Progress Modal -->
        <div class="modal fade" id="graduate_in_progress" tabindex="-1" role="dialog"
            aria-labelledby="graduate_in_progressLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="graduate_in_progressLabel">Graduate Startup</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form id="graduate_form" method="POST" action="{{ route('graduate.startup') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" id="graduate_id">
                        <input type="hidden" name="application_id" id="graduate_application_id">
                        <input type="hidden" name="ref_no" id="graduate_ref_no">
                        <input type="hidden" name="all_departments" id="graduate_all_departments">

                        <div class="modal-body">
                            <div class="form-group">
                                <label for="graduate_documents">Upload Graduation Certificate:<br>
                                    <small style="color: red;"> (max size 2 mb)</small>
                                </label>
                                <input type="file" name="graduate_documents[]" id="graduate_documents"
                                    class="form-control-file">
                            </div>
                            <div class="form-group">
                                <label for="graduate_notes">Comments:</label>
                                <textarea class="form-control" name="graduate_notes" id="graduate_notes"
                                    rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
<!--                             <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
 -->                            <button type="submit" class="btn btn-primary">Proceed with Graduation</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


       <script>
            $(document).ready(function () {
                // Populate the graduate modal
                $('.graduateinprogress').on('click', function () {
                    var startupId = $(this).data('id');
                    var refNo = $(this).data('ref-no');
                    var allDepartments = $(this).data('all-departments');

                    // Populate graduate modal fields
                    $('#graduate_id').val(startupId);
                    $('#graduate_ref_no').val(refNo);
                    $('#graduate_all_departments').val(allDepartments);

                    // Optionally, you can clear the previous content for a fresh modal
                    $('#graduate_notes').val(''); // Clear the notes field
                    $('input[name="graduate_documents[]"]').prop('checked', false); // Uncheck all checkboxes
                });

            });
            document.getElementById('graduate_documents').addEventListener('change', function () {
                    const file = this.files[0];
                    if (file) {
                        const fileType = file.type;
                        const fileSize = file.size; // File size in bytes

                        // Check if the file is a valid PDF type
                        const validFileType = 'application/pdf';
                        if (fileType !== validFileType) {
                            alert('Invalid file type. Please upload a PDF file.');
                            this.value = ''; // Clear the input field
                            return;
                        }

                        // Check if the file size exceeds 2 MB
                        if (fileSize > 2 * 1024 * 1024) {
                            alert('File size exceeds 2 MB. Please upload a smaller file.');
                            this.value = ''; // Clear the input field
                        }
                    }
                });


        </script>
        <script src="{{ URL::to('assets/js/sweet.js') }}"></script>

@if(session('success_message'))
<script>
    var successMessage = {!! json_encode(session('success_message')) !!};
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
    var errorMessage = {!! json_encode(session('error_message')) !!};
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

<!-- DataTable Script -->
 <script>
    var userRoles = @json($userRoles);

    $(document).ready(function () {
        function setModalFields(button) {
            var refNo = $(button).data('ref-no');
            var appId = $(button).data('application-id');
            var targetModal = $(button).data('target');

            var feedbackJson = $(button).data('application-feedback');
            var feedbackData = feedbackJson ? JSON.parse(feedbackJson) : {};

            $(targetModal).find('.modal_ref_no').val(refNo);
            $(targetModal).find('.application_id').val(appId);
            var allDepartments = $('#all_departments').val();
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


            $.each(feedbackData, function (key, value) {
                if (key.startsWith('feedback') || key === 'comment') {
                    var inputName = key === 'comment' ? 'comment' : 'rating' + key.replace('feedback', '');
                    $(targetModal).find('input[name="' + inputName + '"]').val(value);
                }
            });
        }

        $('.dropdown-item').click(function () {
          //  alert("kjeflkefie iwjeiw");
            setModalFields(this);
        });

        $('#assign_vertical_form').submit(function () {
            $('#assign_vertical_save').attr('disabled', true);
        });
    });
</script>
<script>
$(document).ready(function () {
    var incubationDatatable = $('#incubationDatatable').DataTable({
        responsive: true,
        dom: 'lBfrtip',
        lengthMenu: [10, 25, 50, 75, 100],
        buttons: ['excel','pdf','print']
    });

    // Store page state
    $('#incubationDatatable tbody').on('click', 'tr', function () {
        var currentPage = incubationDatatable.page.info().page;
        var searchQuery = $('#incubationDatatable_filter input').val();
        localStorage.setItem('incubationDatatablePageState', JSON.stringify({currentPage, searchQuery}));
    });

    // Restore page state
    var storedPageState = localStorage.getItem('incubationDatatablePageState');
    if(storedPageState) {
        var state = JSON.parse(storedPageState);
        incubationDatatable.search(state.searchQuery).draw();
        incubationDatatable.page(state.currentPage).draw(false);
        localStorage.removeItem('incubationDatatablePageState');
    }
});
</script>
@endsection
