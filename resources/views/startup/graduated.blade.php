@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/centralised-startups.css') }}?v={{ file_exists(public_path('assets/css/centralised-startups.css')) ? filemtime(public_path('assets/css/centralised-startups.css')) : '1' }}">
@endsection

@section('content')

@include('startup.incubatedstartupmodal')
@include('incubation.modal')

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<style>
    /* ================= COMMON ================= */
    #incubationDatatable {
        table-layout: fixed;
        width: 100%;
    }

    #incubationDatatable th,
    #incubationDatatable td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        text-align: center;
        vertical-align: middle;
    }

    .hover-highlight:hover {
        text-decoration: underline;
        color: #0a58ca !important;
        cursor: pointer;
    }

    /* ================= BUTTONS ================= */
    #downloadBtn:hover {
        background-color: #28a745;
        font-weight: bold;
        color: #fff;
    }

    /* ================= MODAL SLIDE ================= */
    .come-from-modal.right .modal-dialog {
        position: fixed;
        top: 0;
        right: -50%;
        width: 50vw;
        height: 100%;
        transition: right 0.4s ease;
    }

    .come-from-modal.right.show .modal-dialog {
        right: 0;
    }

    .come-from-modal.right .modal-content {
        height: 100%;
        overflow-y: auto;
        border-radius: 0;
    }

    .modal-backdrop {
        opacity: 0.2;
    }

    /* ================= COLUMN WIDTHS ================= */
    .col-1 { width: 5%; }
    .col-3 { width: 18%; }
    .col-4 { width: 15%; }
    .col-5,
    .col-6,
    .col-7,
    .col-8 { width: 10%; }
    .col-10 { width: 8%; }
</style>

<div class="page-wrapper">
    <div class="content container-fluid centralised-startups-page">

        {{-- HEADER --}}
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Graduated Startups <span id="year"></span></h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Graduated Startups</li>
                    </ul>
                </div>
            </div>
        </div>

        {!! Toastr::message() !!}
        <input type="hidden" id="all_departments" value="{{ implode(',', $allDepartments) }}">

        {{-- TABLE --}}
        <div class="table-responsive centralised-table-shell">
            <table class="table table-striped custom-table mb-0" id="incubationDatatable">
                <thead>
                    <tr>
                        <th>#</th>
                        @if(in_array('Legal Team', $userRoles) || in_array('Incubation Manager', $userRoles))
                            <th>Actions</th>
                        @endif
                        <th>Reference #</th>
                        <th>Startup Name</th>
                        <th>Vertical</th>
                        <th>Incorporation Date</th>
                        <th>Incubation Mode</th>
                        <th>Agreement Date</th>
                        <th>Expiry Date</th>
                        <th>Program</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($graduated_startups as $i => $items)

                        @php
                            $document = getDocumentById($items->id)->first();
                            $key = hash('sha256', basename($document->pitch_deck ?? ''));
                            $encryptedFile = $document ? customEncrypt(basename($document->pitch_deck), $key, '1234567890abcdef') : null;

                            $agreement = getAgreementDates($items->id);
                            $agreementDate = $agreement?->start_date ? \Carbon\Carbon::parse($agreement->start_date)->format('d M Y') : 'NA';
                            $expiryDate = $agreement?->end_date ? \Carbon\Carbon::parse($agreement->end_date)->format('d M Y') : 'NA';
                        @endphp

                        <tr>
                            <td>{{ $i+1 }}</td>

                            {{-- ACTIONS --}}
                            @if(in_array('Legal Team', $userRoles) || in_array('Incubation Manager', $userRoles))
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-white dropdown-toggle" data-toggle="dropdown">Actions</button>
                                    <div class="dropdown-menu dropdown-menu-right">

                                        @if(in_array('Legal Team', $userRoles))
                                            <a class="dropdown-item upload_agreement_modal"
                                               data-toggle="modal"
                                               data-target="#upload_agreement_modal"
                                               data-id="{{ $items->id }}"
                                               data-ref-no="{{ $items->incubation_ref_no }}">
                                               Re-Incubate
                                            </a>
                                        @endif

                                        @if(in_array('Incubation Manager', $userRoles))
                                            <a class="dropdown-item switch_vertical"
                                               data-toggle="modal"
                                               data-target="#switch_vertical"
                                               data-id="{{ $items->id }}"
                                               data-ref-no="{{ $items->incubation_ref_no }}">
                                               Switch Vertical
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            @endif

                            <td>
                                <a href="{{ url('form/incubation/'.$items->id) }}">
                                    {{ $items->incubation_ref_no }}
                                </a>
                            </td>

                            <td>
                                <a class="launch-application-modal hover-highlight"
                                   data-toggle="modal"
                                   data-target="#launch-application-modal"
                                   data-ref-no="{{ $items->incubation_ref_no }}"
                                   data-application-id="{{ $items->id }}"
                                   data-presentation-file="{{ $encryptedFile }}"
                                   data-pitchdeck="{{ basename($document->pitch_deck ?? '') }}">
                                    {{ $items->startup_name }}
                                </a>
                            </td>

                            <td>{{ $items->domain ?? 'NA' }}</td>
                            <td>{{ $items->date_of_incorporate ?? 'NA' }}</td>
                            <td>{{ $items->mode_of_incubation ?? 'NA' }}</td>
                            <td>{{ $agreementDate }}</td>
                            <td>
                                <span class="badge badge-secondary">{{ $expiryDate }}</span>
                            </td>
                            <td>{{ $items->iitk_alumni === 'FEP' ? 'FEP' : $items->program_name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- ===================== JS ===================== --}}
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
<script>
const userRoles = @json($userRoles);

$(document).ready(function () {

    /* ================= DATATABLE ================= */
    const table = $('#incubationDatatable').DataTable({
        dom: 'lBfrtip',
        buttons: ['excel', 'pdf', 'print'],
        lengthMenu: [10, 25, 50, 100]
    });

    /* ================= MODAL AJAX ================= */
    $('.launch-application-modal').on('click', function () {

        const refNo = $(this).data('ref-no');
        const appId = $(this).data('application-id');
        const encryptedFile = $(this).data('presentation-file');
        const pitchdeck = $(this).data('pitchdeck');

        $.ajax({
            url: "{{ route('viewForCompanyDetails') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                refNo,
                applicationId: appId,
                presentation_file_name: encryptedFile,
                pitchdeck
            },
            success(response) {

                $('#startupname').text(response.startup_name);
                $('#startup_id').text(response.startup_id);
                $('#domain').text(response.domain);
                $('#description').text(response.description);

                // Logo
                const logo = response.company_logo
                    ? "{{ url('storage/uploads/incubationApplication/incubation_documents') }}/" + response.company_logo.split('/').pop()
                    : "{{ asset('assets/images/default-entity.png') }}";

                $('#company_logo').attr('src', logo);

                // Website
                $('#websiteLink').html(
                    response.website
                        ? `<a href="${response.website}" target="_blank">${response.website}</a>`
                        : '<i>Not provided</i>'
                );

                // Team
                let members = '', docs = '';
                (response.cofounders || []).forEach(c => {
                    members += `<div>${c.name} - ${c.position}</div>`;
                    if (c.cv) docs += `<a target="_blank" href="/viewDocuments/${c.cv}">CV (${c.name})</a><br>`;
                    if (c.kyc) docs += `<a target="_blank" href="/viewDocuments/${c.kyc}">KYC (${c.name})</a><br>`;
                });

                $('#team-members-cell').html(members || 'N/A');
                $('#team-cvs-cell').html(docs || 'N/A');
            }
        });
    });

});
</script>

@endsection
