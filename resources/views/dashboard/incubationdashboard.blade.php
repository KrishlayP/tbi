@extends('layouts.master')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/incubation-dashboard.css') }}?v={{ filemtime(public_path('assets/css/incubation-dashboard.css')) }}">
@endsection
@section('content')
{{-- message --}}
<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid siic-home-dashboard">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
        {{-- Font Awesome already loaded via master layout (font-awesome.min.css) — removed duplicate CDN --}}

        <style>
            #chartContainer {
    width: 100%;
    padding: 20px; /* Adjust as necessary for your design */
}

.card {
    border-radius: 0; /* Optional: removes rounded corners */
}

            .page-title {
                font-weight: 700;
                font-size: 24px;
                color: #333;
            }

            .card-header h5 {
                margin: 0;
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 18px;
                font-weight: 600;
                color: #007bff;
            }

            .card-title {
                font-size: 16px;
                font-weight: 600;
                color: #555;
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
            }

            .card-text {
                font-size: 14px;
                color: #666;
            }

            .container {
                text-align: center;
                min-width: 90%;
            }

            #chartTitle {
                margin-bottom: 20px;
                font-weight: 600;
                font-size: 18px;
                color: #333;
            }

            .ellipsis-label {
                overflow: hidden;
                white-space: nowrap;
                text-overflow: ellipsis;
                max-width: 100%;
                /* Adjust max-width as needed */
            }

            .card {
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                border: none;
                border-radius: 8px;
                margin-bottom: 20px;
            }

            .nav-pills {
                display: flex;
                justify-content: flex-end;
            }

            .card-body {
                width: 100%;
                padding: 10px;
            }

            .nav-tabs {
                border-bottom: none;

            }

            .nav-item {
                margin-bottom: -1px;
            }

            .nav-link {
                border-radius: 0;
            }

            #chartContainer {
                position: relative;
                height: 500px;
                /* Adjust as needed */
                width: 100%;
                padding: 5px;
                /* Full width */
            }

            #startupChart {
                display: block;
                width: 90% !important;
                /* Full width */
                height: 90% !important;
                /* Full height */
            }

            .row {
                margin-bottom: 20px;
            }
        </style>

<!-- Page Header -->
<div class="page-header dashboard-welcome d-flex justify-content-between align-items-center">
    <div>
        <p class="dashboard-eyebrow">Incubation Portal</p>

        <div class="dashboard-user-heading">
            <span class="dashboard-user-avatar">
                <img onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'"
                    src="{{ route('images.show', ['filename' => $authUser->avatar]) }}"
                    alt="{{ $authUser->name }}">
            </span>
            <h3 class="page-title">{{ Auth::user()->name }} <span aria-hidden="true">👋</span></h3>
        </div>
        <p class="dashboard-subtitle">Here’s the application summary and current status across domains.</p>
    </div>
 <div class="d-flex justify-content-end">
    <div class="d-flex flex-column align-items-end">
    <div class="d-flex flex-wrap justify-content-end gap-3">
        <!-- User Manual Button -->
        <a href="{{ route('download.user.manual') }}"
           class="btn dashboard-manual-btn rounded-pill d-inline-flex align-items-center gap-2">
            <i class="la la-download" aria-hidden="true"></i>
            <span>Download User Manual</span>
        </a>

        @if(isset($incubation_details) && $incubation_details->isNotEmpty())
            @php
                $associated_program = getProgramsById($incubation_details->first()->startup_id);
            @endphp

@if(in_array('Incubatees', $userRoles) &&
    in_array($associated_program, [
        'C3ihub - Cohort 6',
        'SBI Foundation LEAP Innovators for Bharat'
    ])
)

    <button type="button"
        class="btn btn-primary rounded-pill d-inline-flex align-items-center gap-2 px-4 py-2"
        id="downloadGrantBtn"
        data-program="{{ $associated_program }}">
        <i class="fas fa-download"></i>
        <span>Download Grant Agreement Forms</span>
    </button>
@endif

        @endif
    </div>

    @if(strtolower(Auth::user()->email) === 'pradeepk@iitkfirst.com')
    <details class="dashboard-export-menu">
        <summary><i class="la la-file-export"></i><span>Export Report</span><i class="la la-angle-down export-chevron"></i></summary>
        <div class="dashboard-export-panel">
            <div class="dashboard-export-heading">
                <span class="dashboard-export-icon"><i class="la la-file-excel"></i></span>
                <span><strong>Export Applications</strong><small>Choose report columns and date range.</small></span>
            </div>
            <form method="GET" action="{{ route('incubation.applications.export-results') }}" class="dashboard-export-form">
                <fieldset class="dashboard-export-options">
                    <legend>Include details</legend>
                    <label><input type="checkbox" id="domain_filter" name="domain_filter" value="1" {{ old('domain_filter') ? 'checked' : '' }}><span>Domain</span></label>
                    <label><input type="checkbox" id="eec_filter" name="eec_filter" value="1" {{ old('eec_filter') ? 'checked' : '' }}><span>EEC</span></label>
                    <label><input type="checkbox" id="iec_filter" name="iec_filter" value="1" {{ old('iec_filter') ? 'checked' : '' }}><span>IEC</span></label>
                </fieldset>
                <div class="dashboard-export-field export-domain-field">
                    <label for="export_domain"><i class="la la-filter"></i> Domain</label>
                    <select id="export_domain" name="domain" disabled>
                        <option value="">Select Domain</option>
                        @foreach($allfilterDepartments as $filterDepartment)
                            <option value="{{ $filterDepartment->department }}" {{ old('domain') === $filterDepartment->department ? 'selected' : '' }}>{{ $filterDepartment->department }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="dashboard-export-field">
                    <label for="from_month"><i class="la la-calendar"></i> From</label>
                    <input type="month" id="from_month" name="from_month" value="{{ now()->format('Y-m') }}" required>
                </div>
                <div class="dashboard-export-field">
                    <label for="to_month"><i class="la la-calendar-check"></i> To</label>
                    <input type="month" id="to_month" name="to_month" value="{{ now()->format('Y-m') }}" required>
                </div>
                <button type="submit" class="dashboard-export-submit" title="Download approved and rejected applications"><i class="la la-download"></i> Download Excel</button>
            </form>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const domainCheckbox = document.getElementById('domain_filter');
                    const domainSelect = document.getElementById('export_domain');

                    function syncDomainFilter() {
                        domainSelect.disabled = !domainCheckbox.checked;
                        domainSelect.required = domainCheckbox.checked;

                        if (!domainCheckbox.checked) {
                            domainSelect.value = '';
                        }
                    }

                    domainCheckbox.addEventListener('change', syncDomainFilter);
                    syncDomainFilter();
                });
            </script>
        </div>
    </details>
    @endif
</div>

</div>
</div>

<!-- <script>
    $('#downloadButton').on('click', function() {
        //alert("elfjrogjroij");
        $.ajax({
            url: '/download-Grant-Forms',
            method: 'GET',
            xhrFields: {
                responseType: 'blob' // Important for handling file download
            },
            success: function(data, status, xhr) {
                var link = document.createElement('a');
                var url = window.URL.createObjectURL(data);
                link.href = url;
                link.download = 'GrantAGREEMENT_FORMS.zip';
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
</script> -->
<script>
$('#downloadGrantBtn').on('click', function () {

    let program = $(this).data('program');
    let ajaxUrl = "{{ route('download.grant-template') }}";

    // ✅ Fix Mixed Content (HTTP → HTTPS)
    if (window.location.protocol === 'https:' && ajaxUrl.startsWith('http:')) {
        ajaxUrl = ajaxUrl.replace('http:', 'https:');
    }

    $.ajax({
        url: ajaxUrl,
        method: 'POST',
        data: { 
            program: program,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        xhrFields: { responseType: 'blob' },

        success: function (data) {
            const url = window.URL.createObjectURL(data);
            const a = document.createElement('a');
            a.href = url;
            a.download = "Grant_Agreement_Forms.zip";
            document.body.appendChild(a);
            a.click();
            a.remove();
        },

        error: function (xhr) {
            console.log(xhr);
            alert('File not found or download failed!');
        }
    });

});
</script>


        <!-- /Page Header -->
        @if(!in_array('Incubatees', $userRoles))
                         <form  id="filterForm" action="{{ route('filter.results') }}" method="POST">
                         @csrf

                <div id="sidebar1">
                    <div class="filter-drawer-header">
                        <div>
                            <span class="filter-drawer-kicker">Dashboard</span>
                            <h2>Filter Applications</h2>
                            <p>Narrow results using the options below.</p>
                        </div>
                        <button type="button" class="filter-drawer-close" onclick="toggleSidebar()" aria-label="Close filters">
                            <i class="la la-times" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="filter-drawer-fields">

                    <div class="form-group">
                        <label for="categoryFilter">Category</label>
                        <select id="categoryFilter" name="category" class="form-control">
                            <option value="">All Categories</option>
                            @foreach ($allfilterDepartments as $department)
                                <option value="{{ $department->department }}">{{ $department->department }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="yearfilter">Year</label>
                        <select id="yearfilter" name="year" class="form-control">
                            <option value="">All Years</option>
                            @for ($i = date('Y'); $i >= 2010; $i--)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="form-group">
    <label for="monthfilter">Month</label>
    <select id="monthfilter" name="month" class="form-control">
        <option value="">All Months</option>
        <option value="1">January</option>
        <option value="2">February</option>
        <option value="3">March</option>
        <option value="4">April</option>
        <option value="5">May</option>
        <option value="6">June</option>
        <option value="7">July</option>
        <option value="8">August</option>
        <option value="9">September</option>
        <option value="10">October</option>
        <option value="11">November</option>
        <option value="12">December</option>
    </select>
</div>


                    <div class="form-group">
                        <label for="statusfilter">Status</label>
                        <select id="statusfilter" name="status" class="form-control">
                            <option value="">Status</option>
                            <option value="Incubated">Incubated</option>
                            <option value="Rejected">Rejected</option>
                            <option value="Expired">Expired</option>
                            <option value="New Application">New Application</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="womenfilter">Women Led</label>
                        <select id="womenfilter" name="women_led" class="form-control">
                            <option value="">All</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="alumnifilter">IITK Alumni/FEP</label>
                        <select id="alumnifilter" name="iitk_alumni" class="form-control">
                            <option value="">All</option>
                            <option value="Alumni">IITK Alumni</option>
                            <option value="FEP">FEP</option>
                            <option value="External">External</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="programs">Programs</label>
                        <select name="name" id="programs" class="form-control">
                        <option value="">Select</option>
                        @foreach($programs as $programName)
                            <option value="{{ $programName->name }}">{{ $programName->name }}</option>
                        @endforeach
                        </select>
                    </div>

                   <!--  <div class="form-group">
                        <label for="revenuefilter">Revenue Generated</label>
                        <select id="revenuefilter" name="revenue" class="form-control">
                            <option value="">Select Revenue Range</option>
                            <option value="1-10 Lakhs" data-min="1" data-max="1000000">1 - 10 Lakhs</option>
                            <option value="11-25 Lakhs" data-min="1100000" data-max="2500000">11 - 25 Lakhs</option>
                            <option value="26-50 Lakhs" data-min="2600000" data-max="5000000">26 - 50 Lakhs</option>
                            <option value="51-75 Lakhs" data-min="5100000" data-max="7500000">51 - 75 Lakhs</option>
                            <option value="76 Lakhs - 1 Crore" data-min="7600000" data-max="10000000">76 Lakhs - 1 Crore</option>
                            <option value="1-2 Crores" data-min="10000000" data-max="20000000">1 - 2 Crores</option>
                            <option value="2-5 Crores" data-min="20000000" data-max="50000000">2 - 5 Crores</option>
                            <option value="5-10 Crores" data-min="50000000" data-max="100000000">5 - 10 Crores</option>
                            <option value="Above 10 Crores" data-min="100000000" data-max="100000000000000">Above 10 Crores</option>
                        </select>
                    </div> -->

                    </div>

                    <div class="filter-drawer-actions">
                        <button type="reset" class="btn filter-reset-btn">Reset</button>
                        <button class="btn submit-btn" id="filterButton"><i class="la la-filter"></i> Apply Filters</button>
                    </div>


                </div>
            </form>
            <button type="button" class="filter-drawer-backdrop" onclick="toggleSidebar()" aria-label="Close filter panel"></button>



            <script>
            // Event listener for the 'Filter' button
           /*  document.getElementById('filterButton').addEventListener('click', function (event) {
                event.preventDefault();  // Prevent default form submission

                const revenueSelect = document.getElementById('revenuefilter');
                const selectedOption = revenueSelect.options[revenueSelect.selectedIndex];

                const minRevenue = selectedOption.getAttribute('data-min');
                const maxRevenue = selectedOption.getAttribute('data-max');

                let form = document.getElementById('filterForm');

                // Check if hidden inputs already exist, if they do, remove them
                let existingMinRevenueInput = document.querySelector('input[name="min_revenue"]');
                let existingMaxRevenueInput = document.querySelector('input[name="max_revenue"]');

                if (existingMinRevenueInput) existingMinRevenueInput.remove();
                if (existingMaxRevenueInput) existingMaxRevenueInput.remove();

                // If a revenue range is selected, add hidden input fields
                if (minRevenue && maxRevenue) {
                    let minRevenueInput = document.createElement('input');
                    minRevenueInput.type = 'hidden';
                    minRevenueInput.name = 'min_revenue';
                    minRevenueInput.value = minRevenue;
                    form.appendChild(minRevenueInput);

                    let maxRevenueInput = document.createElement('input');
                    maxRevenueInput.type = 'hidden';
                    maxRevenueInput.name = 'max_revenue';
                    maxRevenueInput.value = maxRevenue;
                    form.appendChild(maxRevenueInput);
                }

                // Submit the form
                form.submit();
            }); */

            function toggleSidebar() {
                const sidebar = document.getElementById('sidebar1');
                const isOpen = sidebar.classList.toggle('is-open');
                document.body.classList.toggle('dashboard-filter-open', isOpen);
            }

            // Close the sidebar if clicking outside of it
            document.addEventListener('click', function (event) {
                const sidebar = document.getElementById('sidebar1');
                const filterButton = document.getElementById('filterButton');
                const filterTrigger = document.getElementById('dashboardFilterTrigger');

                if (!sidebar.contains(event.target) && !filterButton.contains(event.target) && (!filterTrigger || !filterTrigger.contains(event.target))) {
                    if (sidebar.classList.contains('is-open')) {
                        toggleSidebar();
                    }
                }
            });
            </script>

                        <div>
                            <div class="dashboard-main">
                                <!-- New Row with 5 Cards -->
                                <div class="col-md-12">
                                    <div class="dashboard-stats-grid">
                                        <div>
                                            <a class="dashboard-stat-card stat-total">
                                                <span class="dashboard-stat-icon"><i class="la la-layer-group"></i></span>
                                                <span><small>Total Applications</small><strong>{{ number_format($total) }}</strong></span>
                                            </a>
                                        </div>
                                        <div>
                                            <a href="{{ route('incubation/applicationform') }}"
                                                class="dashboard-stat-card stat-new">
                                                <span class="dashboard-stat-icon"><i class="la la-file-alt"></i></span>
                                                <span><small>New Applications</small><strong>{{ number_format($new) }}</strong></span>
                                            </a>
                                        </div>
                                        <div>
                                            <a href="{{ route('centralised/startups') }}" class="dashboard-stat-card stat-incubated">
                                                <span class="dashboard-stat-icon"><i class="la la-rocket"></i></span>
                                                <span><small>Incubated</small><strong>{{ number_format($incubated) }}</strong></span>
                                            </a>
                                        </div>
                                       <!--  <div class="col-md-4 d-flex">
                                            <a href="{{ route('reincubated/startups') }}" class="card flex-fill shadow-sm border-0"
                                                style="background-color: #bdb2fc;">
                                                <div class="card-body text-center">
                                                    <h5 class="card-title text-danger">Re-Incubated</h5>
                                                    <p class="card-text text-dark"></p>
                                                </div>
                                            </a>
                                        </div> -->
                                        <div>
                                            <a href="{{ route('graduated/startups') }}" class="dashboard-stat-card stat-graduated">
                                                <span class="dashboard-stat-icon"><i class="la la-graduation-cap"></i></span>
                                                <span><small>Graduated</small><strong>{{ number_format($graduated) }}</strong></span>
                                            </a>
                                        </div>
                                        <div>
                                            <a href="{{ route('rejected/startups') }}" class="dashboard-stat-card stat-rejected">
                                                <span class="dashboard-stat-icon"><i class="la la-times-circle"></i></span>
                                                <span><small>Rejected</small><strong>{{ number_format($rejected) }}</strong></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal -->
                                <div class="row justify-content-center dashboard-domain-row">
                                    <div class="col-md-12"> <!-- Adjust the column width as necessary -->
                                        <div class="card dashboard-domain-card">

                                            <div class="card-header dashboard-section-header">
                                                <h5 class="card-title">
                                                    <i class="la la-layer-group" aria-hidden="true"></i> Domainwise Application Status
                                                </h5>
                                                <div class="dashboard-domain-actions">
                                                    <button type="button" class="dashboard-timeline-button" id="dashboardTimelineTrigger" aria-controls="dashboardTimelineDrawer" aria-expanded="false">
                                                        <i class="la la-history" aria-hidden="true"></i>
                                                        <span>Application Timeline</span>
                                                    </button>
                                                <div class="dashboard-domain-select">
                                                    <label for="domain_name" class="sr-only">Select Domain</label>
                                                    <select class="form-control" id="domain_name" name="domain_name" required>
                                                        <option value="">--Select Domain--</option>
                                                        @foreach($allfilterDepartments as $department)
                                                            <option value="{{ $department->department }}">{{ $department->department }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                </div>
                                            </div>
                                            <form method="POST" action="/your-form-action-url">
                                                @csrf

                                                <div class="form-row dashboard-domain-grid">
                                                    <div class="domain-stage domain-stage-portfolio">
                                                        <div class="domain-stage-heading">
                                                            <span><strong>Portfolio Manager</strong></span>
                                                        </div>
                                                        <div class="domain-stage-metrics single-metric">
                                                            <div class="domain-stage-metric"><span>Rate Application</span><strong class="count-pending" id="portfolio_manager_count">0</strong></div>
                                                        </div>
                                                    </div>

                                                    <div class="domain-stage domain-stage-vertical">
                                                        <div class="domain-stage-heading">
                                                            <span><strong>Vertical Head Action</strong></span>
                                                        </div>
                                                        <div class="domain-stage-metrics">
                                                            <div class="domain-stage-metric"><span>Review Feedback</span><strong class="count-pending" id="vh_action_feedback_count">0</strong></div>
                                                            <div class="domain-stage-metric"><span>MoM Upload</span><strong class="count-complete" id="vh_action_mom_count">0</strong></div>
                                                        </div>
                                                    </div>

                                                    <div class="domain-stage domain-stage-legal">
                                                        <div class="domain-stage-heading">
                                                            <span><strong>Under Legal Team</strong></span>
                                                        </div>
                                                        <div class="domain-stage-metrics">
                                                            <div class="domain-stage-metric"><span>Pending EEC</span><strong class="count-pending" id="legal_team_pending_count">0</strong></div>
                                                            <div class="domain-stage-metric"><span>Agreement</span><strong class="count-complete" id="legal_team_agreement_count">0</strong></div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <div class="dashboard-timeline-backdrop" id="dashboardTimelineBackdrop" hidden></div>
                                <aside class="dashboard-timeline-drawer" id="dashboardTimelineDrawer" aria-hidden="true" aria-labelledby="dashboardTimelineTitle">
                                    <header class="dashboard-timeline-header">
                                        <div>
                                            <span>APPLICATION TRACKER</span>
                                            <h3 id="dashboardTimelineTitle">Application Timeline</h3>
                                        </div>
                                        <button type="button" id="dashboardTimelineClose" aria-label="Close application timeline"><i class="la la-times"></i></button>
                                    </header>
                                    <div class="dashboard-timeline-search">
                                        <label for="dashboardTimelineSearch">Search application</label>
                                        <div class="dashboard-timeline-search-field">
                                            <i class="la la-search" aria-hidden="true"></i>
                                            <input type="search" id="dashboardTimelineSearch" autocomplete="off" placeholder="Application ID, reference number or startup name">
                                            <span class="dashboard-timeline-spinner" id="dashboardTimelineSpinner" hidden></span>
                                        </div>
                                        <div class="dashboard-timeline-results" id="dashboardTimelineResults" hidden></div>
                                    </div>
                                    <div class="dashboard-timeline-content" id="dashboardTimelineContent">
                                        <div class="dashboard-timeline-empty">
                                            <i class="la la-search"></i>
                                            <strong>Find an application</strong>
                                            <p>Search by application ID, reference number or startup name to see its complete journey.</p>
                                        </div>
                                    </div>
                                </aside>




                                <!-- JavaScript -->
                                <script>
                                    $(document).ready(function () {
                                        const domainCountsUrl = @json(route('viewDomainApplications', [], false));

                                        if ($.fn.select2) {
                                            $('#domain_name').select2({
                                                width: '100%',
                                                placeholder: 'Select Domain',
                                                allowClear: true,
                                                dropdownCssClass: 'domain-select-dropdown',
                                                selectionCssClass: 'domain-select-selection'
                                            });
                                        }

                                        // Set all count fields to 0 by default
                                        resetCountsToZero();

                                        // Handle domain selection change
                                        $('#domain_name').on('change', function () {
                                            var selectedDomain = $(this).val(); // Get the selected domain

                                            // Reset counts to 0 if no domain is selected
                                            if (!selectedDomain) {
                                                resetCountsToZero();
                                                return;
                                            }

                                            setCountsLoading(true);

                                            // Make the AJAX call to fetch domain-specific counts
                                            $.ajax({
                                                url: domainCountsUrl,
                                                type: 'POST',
                                                data: {
                                                    _token: '{{ csrf_token() }}', // CSRF token
                                                    selectedDomain: selectedDomain
                                                },
                                                success: function (response) {
                                                    // Update the counts with the response data
                                                    $('#portfolio_manager_count').text(response.counts.pendingPortfolioManager || 0);
                                                    $('#vh_action_feedback_count').text(response.counts.pendingforfeedbackbyVH || 0);
                                                    $('#vh_action_mom_count').text(response.counts.pendingForMOM || 0); // Update as needed
                                                    $('#legal_team_pending_count').text(response.counts.pendingForEEC || 0);
                                                    $('#legal_team_agreement_count').text(response.counts.pendingForMOU || 0); // Update as needed
                                                },
                                                error: function (xhr, status, error) {
                                                    console.error('AJAX call failed:', error);
                                                    resetCountsToZero(); // Reset to 0 in case of error
                                                },
                                                complete: function () {
                                                    setCountsLoading(false);
                                                }
                                            });
                                        });

                                        function setCountsLoading(isLoading) {
                                            $('.dashboard-domain-grid').toggleClass('is-loading', isLoading);
                                            $('#domain_name').prop('disabled', isLoading);
                                        }

                                        // Function to reset all counts to 0
                                        function resetCountsToZero() {
                                            $('#portfolio_manager_count').text(0);
                                            $('#vh_action_feedback_count').text(0);
                                            $('#vh_action_mom_count').text(0);
                                            $('#legal_team_pending_count').text(0);
                                            $('#legal_team_agreement_count').text(0);
                                        }
                                    });
                                </script>


                                <section class="dashboard-analytics-grid" aria-label="Incubation analytics">
                                    <article class="dashboard-analytics-card" id="domainAnalytics">
                                        <h5><i class="la la-building"></i> Domain Wise Startups</h5>
                                        <div class="dashboard-chart-canvas"><canvas id="domainStartupChart"></canvas></div>
                                    </article>
                                    <article class="dashboard-analytics-card" id="stageAnalytics">
                                        <h5><i class="la la-layer-group"></i> Stage Wise Startups</h5>
                                        <div class="dashboard-chart-canvas"><canvas id="stageStartupChart"></canvas></div>
                                    </article>
                                    <aside class="dashboard-insights-card">
                                        <h5><i class="la la-chart-line"></i> Key Insights</h5>
                                        <div class="dashboard-insight-item">
                                            <span class="insight-icon"><i class="la la-layer-group"></i></span>
                                            <span><small>Top Domain</small><strong>{{ $keyInsights['domain']['label'] }} ({{ number_format($keyInsights['domain']['percentage'], 1) }}%)</strong></span>
                                        </div>
                                        <div class="dashboard-insight-item">
                                            <span class="insight-icon"><i class="la la-rocket"></i></span>
                                            <span><small>Highest Stage</small><strong>{{ $keyInsights['stage']['label'] }} ({{ number_format($keyInsights['stage']['percentage'], 1) }}%)</strong></span>
                                        </div>
                                        <div class="dashboard-insight-item">
                                            <span class="insight-icon"><i class="la la-calendar-check"></i></span>
                                            <span><small>Most Registrations</small><strong>Year {{ $keyInsights['registration']['label'] }} ({{ number_format($keyInsights['registration']['count']) }})</strong></span>
                                        </div>
                                        <div class="dashboard-insight-item current-year-insight">
                                            <span class="insight-icon"><i class="la la-calendar-plus"></i></span>
                                            <span><small>Current Year Registrations</small><strong>{{ $keyInsights['current_year']['year'] }}: {{ number_format($keyInsights['current_year']['count']) }} applications</strong></span>
                                        </div>
                                    </aside>
                                </section>

                            </div>

                            <script>
                                document.addEventListener('DOMContentLoaded', function () {
                                    const chartData = {
                                        domain: {
                                            title: "Domain Wise Startups",
                                            labels: {!! json_encode(array_keys($domainData)) !!},
                                            data: {!! json_encode(array_values($domainData)) !!}
                                        },
                                        status: {
                                            title: "Stage Wise Startups",
                                            labels: {!! json_encode(array_keys($statusData)) !!},
                                            data: {!! json_encode(array_values($statusData)) !!}
                                        }
                                    };

                                    const palettePairs = [
                                        ['#c66227', '#fa925b'],
                                        ['#792626', '#bd5a50'],
                                        ['#c47a12', '#ffc45e'],
                                        ['#246f8a', '#62bad4'],
                                        ['#b9364a', '#ed7c87'],
                                        ['#60447e', '#a88bc6'],
                                        ['#247451', '#62bd91'],
                                        ['#475569', '#94a3b8']
                                    ];

                                    function chartShades(context, count, vertical = false) {
                                        return Array.from({ length: count }, (_, index) => {
                                            const pair = palettePairs[index % palettePairs.length];
                                            const gradient = vertical
                                                ? context.createLinearGradient(0, context.canvas.height, 0, 0)
                                                : context.createLinearGradient(0, 0, context.canvas.width, context.canvas.height);
                                            gradient.addColorStop(0, pair[0]);
                                            gradient.addColorStop(1, pair[1]);
                                            return gradient;
                                        });
                                    }
                                    const centerTextPlugin = {
                                        id: 'dashboardCenterText',
                                        afterDraw(chart) {
                                            const { ctx, chartArea } = chart;
                                            if (!chartArea) return;
                                            const total = chart.data.datasets[0].data.reduce((sum, value) => sum + (Number(value) || 0), 0);
                                            const x = (chartArea.left + chartArea.right) / 2;
                                            const y = (chartArea.top + chartArea.bottom) / 2;
                                            ctx.save();
                                            ctx.textAlign = 'center';
                                            ctx.textBaseline = 'middle';
                                            ctx.fillStyle = '#172033';
                                            ctx.font = '700 17px CircularStd, Segoe UI, sans-serif';
                                            ctx.fillText(total.toLocaleString(), x, y - 5);
                                            ctx.fillStyle = '#667085';
                                            ctx.font = '600 9px CircularStd, Segoe UI, sans-serif';
                                            ctx.fillText('Applications', x, y + 11);
                                            ctx.restore();
                                        }
                                    };

                                    function createDoughnut(canvasId, dataset) {
                                        const canvas = document.getElementById(canvasId);
                                        if (!canvas) return;

                                        const context = canvas.getContext('2d');
                                        new Chart(context, {
                                            type: 'doughnut',
                                            plugins: [centerTextPlugin],
                                            data: {
                                                labels: dataset.labels,
                                                datasets: [{
                                                    data: dataset.data,
                                                    backgroundColor: chartShades(context, dataset.labels.length),
                                                    borderColor: '#fff',
                                                    borderWidth: 2,
                                                    hoverOffset: 4
                                                }]
                                            },
                                            options: {
                                                responsive: true,
                                                maintainAspectRatio: false,
                                                cutout: '66%',
                                                plugins: {
                                                    legend: {
                                                        position: 'right',
                                                        labels: { boxWidth: 9, boxHeight: 9, padding: 11, font: { size: 10, weight: '600' } }
                                                    },
                                                    tooltip: { displayColors: true }
                                                }
                                            }
                                        });
                                    }

                                    function createStageBar(canvasId, dataset) {
                                        const canvas = document.getElementById(canvasId);
                                        if (!canvas) return;

                                        const valueLabelsPlugin = {
                                            id: 'stageValueLabels',
                                            afterDatasetsDraw(chart) {
                                                const { ctx } = chart;
                                                const meta = chart.getDatasetMeta(0);
                                                ctx.save();
                                                ctx.fillStyle = '#273043';
                                                ctx.font = '600 10px CircularStd, Segoe UI, sans-serif';
                                                ctx.textAlign = 'center';
                                                ctx.textBaseline = 'bottom';
                                                meta.data.forEach((bar, index) => {
                                                    const value = Number(chart.data.datasets[0].data[index]) || 0;
                                                    ctx.fillText(value.toLocaleString(), bar.x, bar.y - 6);
                                                });
                                                ctx.restore();
                                            }
                                        };

                                        const context = canvas.getContext('2d');
                                        new Chart(context, {
                                            type: 'bar',
                                            plugins: [valueLabelsPlugin],
                                            data: {
                                                labels: dataset.labels,
                                                datasets: [{
                                                    data: dataset.data,
                                                    backgroundColor: chartShades(context, dataset.labels.length, true),
                                                    borderRadius: {
                                                        topLeft: 6,
                                                        topRight: 6,
                                                        bottomLeft: 0,
                                                        bottomRight: 0
                                                    },
                                                    borderSkipped: 'bottom',
                                                    categoryPercentage: .72,
                                                    barPercentage: .78,
                                                    maxBarThickness: 46
                                                }]
                                            },
                                            options: {
                                                responsive: true,
                                                maintainAspectRatio: false,
                                                plugins: {
                                                    legend: { display: false },
                                                    tooltip: { displayColors: true }
                                                },
                                                scales: {
                                                    x: {
                                                        grid: { display: false, drawBorder: false },
                                                        ticks: { color: '#667085', maxRotation: 28, minRotation: 28, padding: 5, font: { size: 9, weight: '600' } },
                                                        title: { display: true, text: 'Stage', color: '#667085', font: { size: 10, weight: '600' } }
                                                    },
                                                    y: {
                                                        beginAtZero: true,
                                                        grace: '12%',
                                                        grid: { color: 'rgba(148,163,184,.18)', borderDash: [4, 4], drawBorder: false },
                                                        ticks: { precision: 0, color: '#7a8493', padding: 5, font: { size: 9 } }
                                                    }
                                                }
                                            }
                                        });
                                    }

                                    createDoughnut('domainStartupChart', chartData.domain);
                                    createStageBar('stageStartupChart', chartData.status);

                                });
                            </script>
                        </div>
        @else
                    <div class="page-header">
                        <div class="row">
                            <div class="col-sm-12">
                                <h3 class="page-title"> Dashboard</h3>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                                    <li class="breadcrumb-item">Application</li>
                                    <li class="breadcrumb-item active">Application Dashboard</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- /Page Header -->


                    <div class="row incubatee-home-grid">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-12 col-md-6 text-center d-flex">
                                    <div class="card flex-fill">
                                        <div class="card-body">
                                            <h3 class="card-title">Incubation Center</h3>
                                            <iframe
                                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28562.16420737471!2d80.21432002589906!3d26.511422623836037!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399c3701aaaaaaab%3A0x48d958b7f0df483!2sSIIC%2C%20IIT%20Kanpur!5e0!3m2!1sen!2sin!4v1721814806336!5m2!1sen!2sin"
                                                width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                                                referrerpolicy="no-referrer-when-downgrade">
                                            </iframe>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-6 d-flex">
                                    <div class="card flex-fill">
                                        <div class="card-body">
                                            @if (in_array('Incubatees', $userRoles))
                                                <h3 class="card-title text-center">Your Application</h3>
                                                <ul class="list-group">
                                                    @foreach ($incubation_details as $detail)
                                                        <li class="list-group-item list-group-item-action">
                                                            {{ $detail->incubation_ref_no }}
                                                            <span class="float-right text-sm text-muted">{{ $detail->startup_name }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <h3 class="card-title text-center">New Application</h3>
                                                <ul class="list-group" style="max-height: 700px; overflow-y: auto;">
                                                    <li class="list-group-item list-group-item-action" style="font-weight: bold;">
                                                        Application Number <span class="float-right"
                                                            style="font-weight: bold;">Company</span>
                                                    </li>
                                                    @if($incubation_details->isEmpty())
                                                        <li class="list-group-item list-group-item-action text-center" style="color: red;">
                                                            No new applications
                                                        </li>
                                                    @else
                                                        @foreach ($incubation_details as $detail)
                                                            <li class="list-group-item list-group-item-action">
                                                                {{ $detail->incubation_ref_no }}
                                                                <span class="float-right text-sm text-muted">{{ $detail->startup_name }}</span>
                                                            </li>
                                                        @endforeach
                                                    @endif
                                                </ul>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>



                </div>
                <!-- /Page Content -->
            </div>
            <!-- /Page Wrapper -->


            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
            <script>
                // Initialize the map
                var map = L.map('mapp').setView([20.5937, 78.9629], 5); // Center it on India

                // Add a tile layer to the map
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);
            </script>
        @endif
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
{{-- jQuery already loaded in master.blade.php — duplicate CDN removed for performance --}}
<script>
    (function () {
        const endpoint = @json(route('application.timeline.search'));
        const trigger = document.getElementById('dashboardTimelineTrigger');
        const drawer = document.getElementById('dashboardTimelineDrawer');
        const closeButton = document.getElementById('dashboardTimelineClose');
        const backdrop = document.getElementById('dashboardTimelineBackdrop');
        const searchInput = document.getElementById('dashboardTimelineSearch');
        const resultsBox = document.getElementById('dashboardTimelineResults');
        const content = document.getElementById('dashboardTimelineContent');
        const spinner = document.getElementById('dashboardTimelineSpinner');
        let debounceTimer;
        let activeRequest;

        if (!trigger || !drawer) return;

        const escapeHtml = (value) => String(value ?? '').replace(/[&<>'"]/g, (character) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'
        })[character]);

        function openDrawer() {
            backdrop.hidden = false;
            requestAnimationFrame(() => {
                drawer.classList.add('is-open');
                backdrop.classList.add('is-visible');
            });
            drawer.setAttribute('aria-hidden', 'false');
            trigger.setAttribute('aria-expanded', 'true');
            document.body.classList.add('dashboard-timeline-open');
            setTimeout(() => searchInput.focus(), 180);
        }

        function closeDrawer() {
            drawer.classList.remove('is-open');
            backdrop.classList.remove('is-visible');
            drawer.setAttribute('aria-hidden', 'true');
            trigger.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('dashboard-timeline-open');
            setTimeout(() => { backdrop.hidden = true; }, 220);
        }

        function setLoading(isLoading) {
            spinner.hidden = !isLoading;
        }

        function formatDate(value) {
            if (!value) return 'Date not recorded';
            const date = new Date(value);
            if (Number.isNaN(date.getTime())) return escapeHtml(value);
            return date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
        }

        function renderResults(results) {
            if (!results.length) {
                resultsBox.innerHTML = '<div class="dashboard-timeline-no-result">No matching application found</div>';
            } else {
                resultsBox.innerHTML = results.map(item => `
                    <button type="button" class="dashboard-timeline-result" data-application-id="${item.id}">
                        <span><strong>${escapeHtml(item.name || 'Unnamed startup')}</strong><small>${escapeHtml(item.reference || ('Application #' + item.id))}</small></span>
                        <em>${escapeHtml(item.type)} · ${item.steps} steps</em>
                    </button>
                `).join('');
            }
            resultsBox.hidden = false;
        }

        function renderTimeline(payload) {
            const timeline = payload.timeline;
            const application = payload.application;
            const percent = timeline.total ? Math.round((timeline.completed / timeline.total) * 100) : 0;
            const steps = timeline.steps.map(step => `
                <article class="dashboard-timeline-step is-${escapeHtml(step.state)}">
                    <div class="dashboard-timeline-marker">${step.state === 'complete' ? '<i class="la la-check"></i>' : String(step.number).padStart(2, '0')}</div>
                    <div class="dashboard-timeline-step-card">
                        <div class="dashboard-timeline-step-title"><strong>${escapeHtml(step.label)}</strong><span>${escapeHtml(step.state)}</span></div>
                        ${step.state !== 'pending' ? `<p>${escapeHtml(step.description)}</p>` : ''}
                        ${step.state !== 'pending' ? `<div class="dashboard-timeline-meta">
                            ${step.approver ? `<span><i class="la la-user-check"></i> ${escapeHtml(step.state === 'complete' ? step.actor_label : 'Assigned to')} ${escapeHtml(step.approver)}</span>` : (step.state === 'complete' ? `<span><i class="la la-user"></i> ${escapeHtml(step.actor_label)} not recorded</span>` : '')}
                            <span><i class="la la-calendar"></i> ${formatDate(step.date)}</span>
                            <span><i class="la la-clock"></i> ${step.duration_days === null ? 'Duration not recorded' : `${step.duration_days} ${step.duration_days === 1 ? 'day' : 'days'} in this step`}</span>
                        </div>` : ''}
                    </div>
                </article>
            `).join('');

            content.innerHTML = `
                <div class="dashboard-timeline-application-head">
                    <span>${escapeHtml(timeline.type)}</span>
                    <strong>${escapeHtml(application.name)}</strong>
                    <small>${escapeHtml(application.reference)}</small>
                </div>
                <div class="dashboard-timeline-summary">
                    <div><strong><span>Current Step:</span> ${escapeHtml(timeline.current_step)}</strong><small><i class="la la-clock"></i> ${timeline.days_in_current_step === null ? 'Stage start date not recorded' : `In this step for ${timeline.days_in_current_step} ${timeline.days_in_current_step === 1 ? 'day' : 'days'}`}</small></div>
                    <div class="dashboard-timeline-progress"><strong>${timeline.completed}/${timeline.total} <span>Completed</span></strong><div><span style="width:${percent}%"></span></div><small>${timeline.remaining} Remaining</small></div>
                </div>
                <div class="dashboard-timeline-steps">${steps}</div>
            `;
        }

        async function requestJson(url) {
            if (activeRequest) activeRequest.abort();
            activeRequest = new AbortController();
            setLoading(true);
            try {
                const response = await fetch(url, { headers: { Accept: 'application/json' }, signal: activeRequest.signal });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || 'Unable to load application timeline.');
                return data;
            } finally {
                setLoading(false);
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const query = this.value.trim();
            if (query.length < 2) {
                resultsBox.hidden = true;
                resultsBox.innerHTML = '';
                return;
            }
            debounceTimer = setTimeout(async () => {
                try {
                    const data = await requestJson(`${endpoint}?q=${encodeURIComponent(query)}`);
                    renderResults(data.results || []);
                } catch (error) {
                    if (error.name !== 'AbortError') renderResults([]);
                }
            }, 280);
        });

        resultsBox.addEventListener('click', async function (event) {
            const result = event.target.closest('[data-application-id]');
            if (!result) return;
            resultsBox.hidden = true;
            content.innerHTML = '<div class="dashboard-timeline-loading">Loading application timeline…</div>';
            try {
                const data = await requestJson(`${endpoint}?application_id=${encodeURIComponent(result.dataset.applicationId)}`);
                renderTimeline(data);
            } catch (error) {
                if (error.name !== 'AbortError') content.innerHTML = `<div class="dashboard-timeline-empty"><strong>Unable to load timeline</strong><p>${escapeHtml(error.message)}</p></div>`;
            }
        });

        trigger.addEventListener('click', openDrawer);
        closeButton.addEventListener('click', closeDrawer);
        backdrop.addEventListener('click', closeDrawer);
        document.addEventListener('keydown', event => { if (event.key === 'Escape' && drawer.classList.contains('is-open')) closeDrawer(); });
    })();
</script>
<!-- /Page Wrapper -->
@endsection
