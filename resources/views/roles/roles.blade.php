@extends('layouts.master')
@section('content')

<!-- Page Wrapper -->
<div class="page-wrapper">

    <!-- Page Content -->
    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Roles <span id="year"></span></h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Roles</li>

                    </ul>
                </div>
                <div class="col-auto float-right ml-auto">
                    <a href="#" class="btn add-btn" data-toggle="modal" data-target="#add_role"><i class="fa fa-plus"></i> Add New Role</a>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
        {{-- message --}}
        {!! Toastr::message() !!}

        @php
        use Carbon\Carbon;
        $today_date = Carbon::today()->format('Y-m-d');

        @endphp
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table datatable">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Role Name </th>
                                <th>Description </th>
                                @can('admin-access')
                                    <th class="text-right">Action</th>
                                @endcan
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($role_names as $key=>$items )
                            <tr>
                                <td class="id" data-id="{{ $items->id }}">
                                    {{ ++$key }}
                                </td>

                                <td class="name">{{ $items->name }}</td>
                                <td class="description">{{ $items->description }}</td>
                                @can('admin-access')
                                    <td class="text-right">
                                        <div class="dropdown dropdown-action">
                                            <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item  edit_role" href="#" data-toggle="modal" data-target="#edit_role"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                <a class="dropdown-item delete_role" href="#" data-toggle="modal" data-target="#delete_role"><i class="fa fa-trash-o m-r-5"></i> Delete</a>

                                            </div>
                                        </div>
                                    </td>
                                @endcan
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Content -->
    <!-- Add Role Modal -->
    <div class="modal custom-modal fade" id="add_role" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('form/role/save') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Role Name <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" id="role_add" name="name" onkeypress="return /[a-zA-Z  .]/i.test(event.key)" maxlength="50" required>
                            <small class="form-text text-muted">Only letters and spaces are allowed, maximum length is 50 characters.</small>
                        </div>
                        <div class="form-group">
                            <label>Role Description <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" id="desc_add" name="description" onkeypress="return /[a-zA-Z  .]/i.test(event.key)" maxlength="250" required>
                            <small class="form-text text-muted">Only letters and spaces are allowed, maximum length is 250 characters.</small>
                        </div>
                        <div class="submit-section">
                            <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Add Role Modal -->

    <!-- Edit Role Modal -->
    <div class="modal custom-modal fade" id="edit_role" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('form/role/update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" id="e_id" value="">
                        <div class="form-group">
                            <label>Role Name <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" id="role_edit" name="name" onkeypress="return /[a-zA-Z  .]/i.test(event.key)" maxlength="50" value="" required>
                            <small class="form-text text-muted">Only letters and spaces are allowed, maximum length is 50 characters.</small>
                        </div>
                        <div class="form-group">
                            <label>Role Description <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" id="desc_edit" name="description" onkeypress="return /[a-zA-Z  .]/i.test(event.key)" maxlength="250" value="" required>
                            <small class="form-text text-muted">Only letters and spaces are allowed, maximum length is 250 characters.</small>
                        </div>

                        <div class="submit-section">
                            <button type="submit" class="btn btn-primary submit-btn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Edit Role Modal -->

    <!-- Delete Role Modal -->
    <div class="modal custom-modal fade" id="delete_role" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="form-header">
                        <h3>Delete Role</h3>
                        <p>Are you sure want to delete this Role?</p>
                    </div>
                    <div class="modal-btn delete-action">
                        <form action="{{ route('form/role/delete') }}" method="POST">

                            @csrf
                            <input type="hidden" name="id" class="e_id" value="">
                            <div class="row">
                                <div class="col-6">
                                    <button type="submit" class="btn btn-primary continue-btn submit-btn">Delete</button>
                                </div>
                                <div class="col-6">
                                    <a href="javascript:void(0);" data-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Delete Role Modal -->



</div>
<!-- /Page Wrapper -->
@section('script')

<script>
    $(document).on('click', '.edit_role', function() {
        var _this = $(this).parents('tr');
        $('#e_id').val(_this.find('.id').data('id'));
        $('#role_edit').val(_this.find('.name').text());
        $('#desc_edit').val(_this.find('.description').text());
    });

</script>

<script>
    $(document).on('click', '.delete_role', function() {
        var _this = $(this).parents('tr');
        $('.e_id').val(_this.find('.id').data('id'));
    });

</script>
@endsection

@endsection
