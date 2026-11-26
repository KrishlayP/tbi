@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css">
<link rel="stylesheet" href="{{ asset('assets/css/checkbox-style.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/programs-list.css') }}?v={{ filemtime(public_path('assets/css/programs-list.css')) }}">
@endsection

@section('content')
<div class="page-wrapper">
    <div class="content container-fluid programs-list-page">
        <!-- Page Header -->
        <div class="programs-page-header">
            <div class="programs-title-row">
                <span class="programs-title-icon"><i class="la la-layer-group"></i></span>
                <div>
                    <h1>Programs List</h1>
                    <ol class="programs-breadcrumb"><li><a href="{{ route('home') }}">Dashboard</a></li><li>Program</li><li>Programs List</li></ol>
                </div>
            </div>
            <p>View and manage all incubation and innovation programs.</p>
        </div>

        <section class="programs-summary" aria-label="Program summary">
            <article class="program-summary-card summary-total"><span class="program-summary-icon"><i class="la la-layer-group"></i></span><span><small>Total Programs</small><strong>{{ $programs->count() }}</strong></span></article>
            <article class="program-summary-card summary-active"><span class="program-summary-icon"><i class="la la-play-circle"></i></span><span><small>Active Programs</small><strong>{{ $programs->where('status', 1)->count() }}</strong></span></article>
            <article class="program-summary-card summary-inactive"><span class="program-summary-icon"><i class="la la-pause-circle"></i></span><span><small>Inactive Programs</small><strong>{{ $programs->where('status', 0)->count() }}</strong></span></article>
            <article class="program-summary-card summary-applications"><span class="program-summary-icon"><i class="la la-file-alt"></i></span><span><small>Total Applications</small><strong>{{ number_format($programs->sum('applications_count')) }}</strong></span></article>
        </section>

        <!-- Flash Message -->
        {!! Toastr::message() !!}

        <!-- Add Program Modal -->
    <!-- Auto-show modal if validation errors exist (from Laravel) -->

<div class="modal fade" id="addProgramModal" tabindex="-1" role="dialog" aria-labelledby="addProgramLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form id="addProgramForm" action="{{ route('program.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Program</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>

                <div class="modal-body">

                    {{-- Laravel validation error block --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Custom front-end validation message --}}
                    <div id="date-error" class="alert alert-warning d-none">
                        End Date must be greater than or equal to Start Date.
                    </div>

                    <div class="form-group">
                        <label>Program Name <span class="text-danger">*</span></label>
                        <input type="text" name="program_name" class="form-control" value="{{ old('program_name') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Program Manager <span class="text-danger">*</span></label>
                        <select name="program_manager" class="form-control" required>
                            <option value="">-- Select Manager --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('program_manager') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ old('start_date') }}">
                    </div>

                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}">
                    </div>

                    <div class="form-group">
                        <label>Avatar (Logo)</label>
                        <input type="file" name="avatar" class="form-control-file" accept=".png, .jpg, .jpeg">
                        <small class="form-text text-muted">Allowed formats: .png, .jpg, .jpeg | Max size: 512 KB</small>
                    </div>

                    <div class="form-group form-check">
                        <input type="checkbox" name="status" class="form-check-input" id="statusCheck" {{ old('status', 'on') ? 'checked' : '' }}>
                        <label class="form-check-label" for="statusCheck">Active</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
    document.getElementById('addProgramForm').addEventListener('submit', function (e) {
        const start = document.getElementById('start_date').value;
        const end = document.getElementById('end_date').value;
        const errorBox = document.getElementById('date-error');

        if (start && end && new Date(end) < new Date(start)) {
            e.preventDefault(); // Stop form from submitting
            errorBox.classList.remove('d-none'); // Show warning
            return false;
        } else {
            errorBox.classList.add('d-none'); // Hide warning
        }
    });
</script>

        <!-- End Add Modal -->

        <!-- Program Table -->
        <div class="program-list-actions">
            @if(in_array('Incubation Manager', $userRoles))
            <a href="#" class="program-add-btn" data-toggle="modal" data-target="#addProgramModal"><i class="la la-plus-circle"></i> Add Program</a>
            @endif
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive programs-table-card">
                    <table id="programListTable" class="table table-striped custom-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Logo</th>
                                <th>Title</th>
                                <th>Status</th>
<!--                                 <th>Description</th>
 -->                               
                                <th>Manager</th>
                                 <th>Stats</th>
                                <th>Created Date</th>
                                 @if(in_array('Incubation Manager', $userRoles))
                                <th>Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($programs as $program)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ $program->avatar ? asset('storage/uploads/images/' . $program->avatar) : asset('assets/images/default-entity.png') }}"
                                        alt="Logo" width="40" height="40" class="rounded-circle"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}';">
                                </td>

                                <td>{{ $program->name }}</td>
                              <td>
                                @if($program->status == 1)
                                    <span class="program-status is-active"><span class="program-status-dot"></span>Active</span>
                                @else
                                    <span class="program-status is-inactive"><span class="program-status-dot"></span>Inactive</span>
                                @endif
                            </td>

<!--                                 <td>{{ Str::limit($program->description, 100) }}</td>
 -->                               


                                <td><span class="program-manager"><i class="la la-user"></i>{{ optional($program->manager)->name ?? 'N/A' }}</span></td>
                                 <td>
                                    <button type="button" class="program-application-stat js-program-applications" data-program-id="{{ $program->id }}" data-program-name="{{ $program->name }}">
                                        <span class="program-stat-icon"><i class="la la-file-alt"></i></span>
                                        <span><small>Total Applications</small><strong>{{ $program->applications_count }}</strong></span>
                                    </button>
                                </td>
                                                                <td>{{ optional($program->created_at)->format('d-m-Y') ?? 'N/A' }}</td>

                                @if(in_array('Incubation Manager', $userRoles))
                                <td>
                                    <div class="program-row-actions">
                                        <a href="{{ route('program/programapplication') }}" class="program-action view" title="View applications"><i class="la la-eye"></i></a>
                                        <a href="#" class="program-action edit" data-toggle="modal" data-target="#editProgramModal{{ $program->id }}" title="Edit program"><i class="la la-pen"></i></a>
                                        <a href="#" class="program-action delete" data-toggle="modal" data-target="#deleteProgramModal{{ $program->id }}" title="Delete program"><i class="la la-trash"></i></a>
                                    </div>
                                </td>
                                @endif

                            </tr>
                            @php //print_r($program); @endphp
                            <!-- Edit Modal -->
<div class="modal fade" id="editProgramModal{{ $program->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('program.update', $program->id) }}" enctype="multipart/form-data" id="editProgramForm{{ $program->id }}">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Program</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    
                    {{-- Custom front-end validation message --}}
                    <div id="date-error-{{ $program->id }}" class="alert alert-warning d-none">
                        End Date must be greater than or equal to Start Date.
                    </div>

                    <div class="form-group">
                        <label>Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ $program->name }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Description <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" required>{{ $program->description }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" id="start_date_{{ $program->id }}" value="{{ $program->start_date }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" id="end_date_{{ $program->id }}" value="{{ $program->end_date }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Avatar</label>
                        <input type="file" name="avatar" class="form-control" accept=".png, .jpg, .jpeg">
                        <small class="form-text text-muted">
                            Allowed formats: .png, .jpg, .jpeg | Max size: 512 KB
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1" {{ $program->status ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$program->status ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- JavaScript Validation --}}
<script>
    document.getElementById('editProgramForm{{ $program->id }}').addEventListener('submit', function (e) {
        const start = document.getElementById('start_date_{{ $program->id }}').value;
        const end = document.getElementById('end_date_{{ $program->id }}').value;
        const errorBox = document.getElementById('date-error-{{ $program->id }}');

        if (start && end && new Date(end) < new Date(start)) {
            e.preventDefault();
            errorBox.classList.remove('d-none');
            return false;
        } else {
            errorBox.classList.add('d-none');
        }
    });
</script>
                            <!-- Delete Confirmation Modal -->
                            <div class="modal fade" id="deleteProgramModal{{ $program->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $program->id }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <form method="POST" action="{{ route('program.destroy', $program->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="deleteModalLabel{{ $program->id }}">Confirm Deletion</h5>
                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to delete the program <strong>{{ $program->name }}</strong>? This action cannot be undone.
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- --------------- -->
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- End Program Table -->

        <div class="modal fade program-applications-modal" id="programApplicationsModal" tabindex="-1" role="dialog" aria-labelledby="programApplicationsTitle" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div>
                            <span class="program-modal-eyebrow">Application Directory</span>
                            <h5 class="modal-title" id="programApplicationsTitle">Applications</h5>
                        </div>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="program-application-tabs" role="tablist">
                            <button type="button" class="active" data-period="all">All Applications</button>
                            <button type="button" data-period="year">This Year</button>
                            <button type="button" data-period="month">This Month</button>
                        </div>
                        <div class="program-modal-loader" aria-live="polite"><span></span><strong>Loading applications...</strong></div>
                        <div class="program-modal-table-wrap">
                            <table id="programApplicationsTable" class="table custom-table w-100">
                                <thead><tr><th>#</th><th>Reference #</th><th>Startup</th><th>Applied Date</th><th>Program</th></tr></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<!-- Scripts -->
<script src="{{ URL::to('assets/js/sweet.js') }}"></script>

@if(session('success_message'))
<script>
    var successMessage = {!! json_encode(session('success_message')) !!};
    console.log('Success Message:', successMessage);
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
        text: warningMessage || 'Something went wrong.',
        confirmButtonText: 'OK'
    });
</script>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#programListTable').DataTable({
            dom: '<"program-table-toolbar"Bf>rt<"program-table-footer"ip>',
            pageLength: 10,
            lengthChange: false,
            ordering: true,
            autoWidth: false,
            buttons: [
                { extend: 'excelHtml5', text: '<i class="la la-file-excel"></i> Export Excel', title: 'Programs List', exportOptions: { columns: ':not(:last-child)' } },
                { extend: 'pdfHtml5', text: '<i class="la la-file-pdf"></i> Export PDF', title: 'Programs List', exportOptions: { columns: ':not(:last-child)' } },
                { extend: 'print', text: '<i class="la la-print"></i> Print', title: 'Programs List', exportOptions: { columns: ':not(:last-child)' } }
            ],
            language: {
                search: '',
                searchPlaceholder: 'Search programs by title, manager...',
                info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                paginate: { previous: 'Previous', next: 'Next' }
            }
        });

        const addProgramButton = document.querySelector('.program-add-btn');
        const dataTableButtons = document.querySelector('#programListTable_wrapper .dt-buttons');
        if (addProgramButton && dataTableButtons) {
            dataTableButtons.prepend(addProgramButton);
            document.querySelector('.program-list-actions')?.remove();
        }

        let modalApplications = [];
        let modalPeriod = 'all';
        const applicationTable = $('#programApplicationsTable').DataTable({
            dom: '<"program-modal-toolbar"Bf>rt<"program-modal-footer"ip>',
            data: [],
            pageLength: 10,
            lengthChange: false,
            ordering: true,
            autoWidth: false,
            columns: [
                { data: null, render: function (_, __, ___, meta) { return meta.row + meta.settings._iDisplayStart + 1; }, orderable: false },
                { data: 'incubation_ref_no', defaultContent: 'N/A', render: $.fn.dataTable.render.text() },
                { data: 'startup_name', defaultContent: 'N/A', render: $.fn.dataTable.render.text() },
                { data: 'apply_date', defaultContent: 'N/A', render: function (value) {
                    if (!value) return 'N/A';
                    const date = new Date(value);
                    return Number.isNaN(date.getTime()) ? value : date.toLocaleDateString('en-GB');
                }},
                { data: 'program_name', defaultContent: 'N/A', render: $.fn.dataTable.render.text() }
            ],
            buttons: [
                { extend: 'excelHtml5', text: '<i class="la la-file-excel"></i> Excel', title: function () { return $('#programApplicationsTitle').text(); } },
                { extend: 'pdfHtml5', text: '<i class="la la-file-pdf"></i> PDF', title: function () { return $('#programApplicationsTitle').text(); } },
                { extend: 'print', text: '<i class="la la-print"></i> Print', title: function () { return $('#programApplicationsTitle').text(); } }
            ],
            language: {
                search: '',
                searchPlaceholder: 'Search applications...',
                emptyTable: 'No applications found',
                info: 'Showing _START_ to _END_ of _TOTAL_ applications',
                paginate: { previous: 'Previous', next: 'Next' }
            }
        });

        function applicationsForPeriod(period) {
            if (period === 'all') return modalApplications;
            const now = new Date();
            return modalApplications.filter(function (application) {
                if (!application.apply_date) return false;
                const date = new Date(application.apply_date);
                if (Number.isNaN(date.getTime()) || date.getFullYear() !== now.getFullYear()) return false;
                return period === 'year' || date.getMonth() === now.getMonth();
            });
        }

        function renderApplicationPeriod(period) {
            modalPeriod = period;
            applicationTable.clear().rows.add(applicationsForPeriod(period)).draw();
        }

        $('.program-application-tabs').on('click', 'button', function () {
            $('.program-application-tabs button').removeClass('active');
            $(this).addClass('active');
            renderApplicationPeriod($(this).data('period'));
        });

        $(document).on('click', '.js-program-applications', function () {
            const programId = $(this).data('program-id');
            const programName = $(this).data('program-name') || 'All Programs';
            modalPeriod = 'all';
            $('#programApplicationsTitle').text(programName + ' Applications');
            $('.program-application-tabs button').removeClass('active').first().addClass('active');
            $('.program-modal-loader').addClass('is-visible');
            $('.program-modal-table-wrap').addClass('is-loading');
            modalApplications = [];
            renderApplicationPeriod('all');
            $('#programApplicationsModal').modal('show');

            $.ajax({
                url: '{{ route('program.applications.list') }}',
                data: programId ? { program_id: programId } : {},
                dataType: 'json'
            }).done(function (response) {
                modalApplications = Array.isArray(response.applications) ? response.applications : [];
                renderApplicationPeriod(modalPeriod);
            }).fail(function () {
                modalApplications = [];
                renderApplicationPeriod('all');
                toastr.error('Applications could not be loaded. Please try again.');
            }).always(function () {
                $('.program-modal-loader').removeClass('is-visible');
                $('.program-modal-table-wrap').removeClass('is-loading');
            });
        });

        $('#programApplicationsModal').on('shown.bs.modal', function () {
            applicationTable.columns.adjust();
        });
    });
</script>
@endsection
