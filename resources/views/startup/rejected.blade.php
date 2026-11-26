@extends('layouts.master')

@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/rejected-startups.css') }}?v={{ filemtime(public_path('assets/css/rejected-startups.css')) }}">
@endsection

@section('content')
<div class="page-wrapper">
    <div class="content container-fluid rejected-startups-page">
        {!! Toastr::message() !!}

        <header class="rejected-page-header">
            <div class="rejected-title-row">
                <span class="rejected-title-icon"><i class="la la-times"></i></span>
                <div>
                    <h1>Rejected Startups</h1>
                    <ol class="rejected-breadcrumb">
                        <li><a href="{{ route('home') }}">Dashboard</a></li>
                        <li>Incubation</li>
                        <li aria-current="page">Rejected Startups</li>
                    </ol>
                </div>
            </div>
            <p>List of startup applications that were rejected with recorded reasons.</p>
        </header>

        <section class="rejected-stats" aria-label="Rejected startup summary">
            <article class="rejected-stat stat-rejected-total"><span class="rejected-stat-icon"><i class="la la-times"></i></span><span><small>Total Rejected</small><strong>{{ number_format($rejectedStats['total']) }}</strong></span></article>
            <article class="rejected-stat stat-rejected-year"><span class="rejected-stat-icon"><i class="la la-calendar-check"></i></span><span><small>This Year</small><strong>{{ number_format($rejectedStats['year']) }}</strong></span></article>
            <article class="rejected-stat stat-rejected-month"><span class="rejected-stat-icon"><i class="la la-calendar"></i></span><span><small>This Month</small><strong>{{ number_format($rejectedStats['month']) }}</strong></span></article>
            <article class="rejected-stat stat-rejected-domains"><span class="rejected-stat-icon"><i class="la la-building"></i></span><span><small>Domains</small><strong>{{ number_format($rejectedStats['domains']) }}</strong></span></article>
        </section>

        <section class="rejected-table-card">
            <div class="table-responsive">
                <table class="table mb-0" id="incubationDatatable">
                    <thead><tr><th>#</th><th>Reference #</th><th>Name of the Startup</th><th>Vertical</th><th>Applied Date</th><th>Rejected Reason</th><th>Actions</th></tr></thead>
                    <tbody>
                        @foreach ($centralised_startups as $items)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><a class="rejected-reference" href="{{ url('form/incubation/' . $items->id) }}">{{ $items->incubation_ref_no ?: 'NA' }}</a></td>
                            <td><a class="rejected-startup-name" href="{{ url('form/incubation/' . $items->id) }}"><i class="la la-building"></i>{{ $items->startup_name ?: 'NA' }}</a></td>
                            <td><span class="rejected-domain-pill">{{ $items->domain ?: 'NA' }}</span></td>
                            <td data-order="{{ $items->apply_date ?: '' }}"><span class="rejected-date"><i class="la la-calendar"></i>{{ $items->apply_date ? \Carbon\Carbon::parse($items->apply_date)->format('Y-m-d') : 'NA' }}</span></td>
                            <td class="rejected-reason">{{ $rejectionReasons[$items->id] ?? 'NA' }}</td>
                            <td><a class="rejected-view-btn" href="{{ url('form/incubation/' . $items->id) }}" aria-label="View {{ $items->startup_name }}"><i class="la la-eye"></i></a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<script>
$(function () {
    const table = $('#incubationDatatable').DataTable({
        dom: '<"rejected-table-toolbar"Bf>rt<"rejected-table-footer"ip>',
        pageLength: 10,
        lengthChange: false,
        order: [[4, 'desc']],
        buttons: [
            { extend: 'excelHtml5', text: '<i class="la la-file-excel"></i> Export Excel', title: 'Rejected Startups', exportOptions: { columns: ':not(:last-child)' } },
            { extend: 'pdfHtml5', text: '<i class="la la-file-pdf"></i> Export PDF', title: 'Rejected Startups', exportOptions: { columns: ':not(:last-child)' } },
            { extend: 'print', text: '<i class="la la-print"></i> Print', title: 'Rejected Startups', exportOptions: { columns: ':not(:last-child)' } }
        ],
        language: { search: '', searchPlaceholder: 'Search by reference no., startup name, domain...', info: 'Showing _START_ to _END_ of _TOTAL_ entries', paginate: { previous: 'Previous', next: 'Next' } }
    });

    $('#incubationDatatable tbody').on('click', 'a', function () {
        localStorage.setItem('rejectedStartupsTableState', JSON.stringify({ page: table.page.info().page, search: table.search() }));
    });

    const storedState = localStorage.getItem('rejectedStartupsTableState');
    if (storedState) {
        const state = JSON.parse(storedState);
        table.search(state.search || '').draw();
        table.page(state.page || 0).draw(false);
        localStorage.removeItem('rejectedStartupsTableState');
    }
});
</script>
@endsection
