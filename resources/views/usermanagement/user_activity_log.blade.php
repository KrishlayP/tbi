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
                        <h3 class="page-title">Activity Log</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Activity Log</li>
                        </ul>
                    </div>
                </div>
            </div>
			<!-- /Page Header -->

            <!-- /Search Filter -->
            <div class="row">
                <div class="col-md-12">
                    <div class="table-responsive activity-table-shell">
                        <table id="userActivityLogTable"  class="table table-striped custom-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Full Name</th>
                                    <th>Email Address</th>
                                    <th>Phone Number</th>
                                    <th>Status</th>
                                    <th>Role Name</th>
                                    <th>Modify</th>
                                    <th>Date Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($activityLog as $key => $item)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $item->user_name }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->phone_number }}</td>
                                        <td><span class="log-status-pill">{{ $item->status }}</span></td>
                                        <td><span class="log-role-pill">{{ $item->role_name }}</span></td>
                                        <td><span class="log-change-text">{{ $item->modify_user }}</span></td>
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
    $(document).ready(function() {
        $('#userActivityLogTable').DataTable({
            dom: 'lBfrtip'
            , lengthMenu: [10, 25, 50, 75, 100]
            , buttons: [
                'copy'
                , 'csv'
                , 'excel'
                , 'pdf'
                , 'print'
            ]
        });
    });
</script>

@endsection

