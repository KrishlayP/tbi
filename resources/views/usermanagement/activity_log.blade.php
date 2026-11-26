@extends('layouts.master')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/activity-logs.css') }}?v={{ file_exists(public_path('assets/css/activity-logs.css')) ? filemtime(public_path('assets/css/activity-logs.css')) : '1' }}">
@endsection
@section('content')
<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid activity-logs-page">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Login Activity</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Login Activity</li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- /Page Header -->

        <!-- /Search Filter -->
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive activity-table-shell">
                    <table id="activityLogTable" class="table table-hover table-striped custom-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Description</th>
                                <th>Date Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activityLog as $key => $item)
                            @php
                                $isLogout = str_contains(strtolower($item->description ?? ''), 'log out') || str_contains(strtolower($item->description ?? ''), 'logout');
                            @endphp
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td><span class="login-event-pill {{ $isLogout ? 'is-logout' : '' }}"><i class="la {{ $isLogout ? 'la-sign-out' : 'la-sign-in' }}" aria-hidden="true"></i>{{ $item->description }}</span></td>
                                <td>{{ $item->date_time }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Content -->
</div>
<script>
    //Datatable logic , for export options
    $(document).ready(function() {
        $('#activityLogTable').DataTable({
            dom: 'lBfrtip'
            , lengthMenu: [10, 25, 50, 75, 100]
            , buttons: [
                 'copy'
                ,'csv'
                ,'excel'
                ,'pdf'
                ,'print'
            ]
        });

    });

/*
columnDefs: [
{ targets: [1, 2], orderable: true }, // Enable sorting for columns 1 and 2 (indices are zero-based)
]

*/
</script>

@endsection
