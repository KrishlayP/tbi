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
                    <h3 class="page-title">User Roles <span id="year"></span></h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">User Roles</li>
                    </ul>
                </div>
                @can('admin-access')
                    <div class="col-auto float-right ml-auto">
                        <a href="#" class="btn add-btn" data-toggle="modal" data-target="#add_holiday"><i class="fa fa-plus"></i> Add Holiday</a>
                    </div>
                @endcan
                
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
                                <th>Title </th>
                                <th>Holiday Date</th>
                                <th>Day</th>
                                <th>Holiday Type</th>
                                @can('admin-access')
                                <th class="text-right">Action</th>
                                @endcan
                                
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($holiday as $key => $item)
                            @php
                            $holidayDate = Carbon::parse($item->date_holiday)->format('Y-m-d');
                            @endphp
                            @php
                            $comparisonResult = $today_date > $holidayDate ? 'True' : 'False';
                            @endphp
                            <tr class="{{ $today_date > $holidayDate ? 'holiday-completed' : 'holiday-upcoming' }}">
                                {{-- changes done related to sorting features, merged key,Id in one td --}}
                                <td class="id" data-id="{{ $item->id }}">
                                    {{ ++$key }}
                                </td>
                                <td class="name_holiday">{{ $item->name_holiday }}</td>
                                <td class="date_holiday">{{ date('d F, Y', strtotime($item->date_holiday)) }}</td>
                                <td>{{ date('l', strtotime($item->date_holiday)) }}</td>
                                {{-- <td class="type_holiday">{{ $item->type_holiday }}</td> --}}

                                <td class="type_holiday">
                                    @if ($item->type_holiday == 'Optional Holiday')
                                    <button class="btn btn-warning btn-sm">{{ $item->type_holiday }}</button>

                                    
                                    @else
                                    <button class="btn btn-success btn-sm">{{ $item->type_holiday }}</button>

                                    @endif
                                </td>


                                @can('admin-access')
                                    <td class="text-right">
                                        <div class="dropdown dropdown-action">
                                        <!-- Dropdown action code -->
                                        <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                            <i class="material-icons">more_vert</i>
                                        </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item edit_holiday" data-toggle="modal" data-id="{{ $item->id }}" data-target="#edit_holiday">
                                                <i class="fa fa-pencil m-r-5"></i> Edit
                                            </a>
                                                <a class="dropdown-item delete_holiday" href="#" data-toggle="modal" data-target="#delete_holiday">
                                                    <i class="fa fa-trash-o m-r-5"></i> Delete
                                                </a>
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
    <!-- Add Holiday Modal -->
    <div class="modal custom-modal fade" id="add_holiday" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Holiday</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('form/holidays/save') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Holiday Name <span class="text-danger">*</span></label>
                            <!-- <input class="form-control" type="text" id="name_holiday" name="name_holiday"> -->
                            <input class="form-control" type="text" id="name_holiday" name="name_holiday" onkeypress="return /[a-zA-Z  .]/i.test(event.key)" maxlength="100" required>
    <small class="form-text text-muted">Only letters and spaces are allowed, maximum length is 100 characters.</small>
                        </div>
                        <div class="form-group">
                            <label>Holiday Date <span class="text-danger">*</span></label>
                            <div class="cal-icon">
                                <input class="form-control datetimepicker" type="text" id="date_holiday" name="date_holiday" required>

                            </div>
                        </div>
                        <div class="form-group">
                            <label>Holiday Type <span class="text-danger">*</span></label>
                            <select class="form-control" name="type_holiday" id="type_holiday" required>
                                <option value="">--select--</option>
                                <option value="Optional Holiday">Optional Holiday</option>
                                <option value="Public Holiday">Public Holiday</option>
                            </select>
                        </div>
                        <div class="submit-section">
                            <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Add Holiday Modal -->

    <!-- Edit Holiday Modal -->
    <div class="modal custom-modal fade" id="edit_holiday" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Holiday</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form  action="{{ route('form/holidays/update') }}" method="POST">

                        @csrf
                        <input type="hidden" name="id" id="e_id" value="">
                        <div class="form-group">
                            <label>Holiday Name <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" id="name_holiday_edit" name="name_holiday" onkeypress="return /[a-zA-Z  .]/i.test(event.key)" maxlength="100" value="" required>

                        </div>
                        <div class="form-group">
                            <label>Holiday Date <span class="text-danger">*</span></label>
                            <div class="cal-icon">
                            <input class="form-control datetimepicker" type="text" id="date_holiday_edit" name="date_holiday" required>

                            </div>
                        </div>
                        <div class="form-group">
                            <label>Holiday Type <span class="text-danger">*</span></label>
                            <select class="form-control" name="type_holiday" id="type_holiday_edit" required>
                                <option value="">--select--</option>
                                <option value="Optional Holiday">Optional Holiday</option>
                                <option value="Public Holiday">Public Holiday</option>
                            </select>
                        </div>
                        <div class="submit-section">
                            <button type="submit" class="btn btn-primary submit-btn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Edit Holiday Modal -->

    <!-- Delete Holiday Modal -->
    <div class="modal custom-modal fade" id="delete_holiday" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="form-header">
                        <h3>Delete Holiday</h3>
                        <p>Are you sure want to delete this Holiday?</p>
                    </div>
                    <div class="modal-btn delete-action">
                        <form action="{{ route('form/holidays/delete') }}" method="POST">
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
    <!-- /Delete Holiday Modal -->



</div>
<!-- /Page Wrapper -->
@section('script')


<script>
    document.getElementById("year").innerHTML = new Date().getFullYear();
    $('.datatable').find('tr.holiday-completed .dropdown-toggle').hide();

</script>
{{-- update js --}}
<script>
    $(document).on('click', '.edit_holiday', function() {
        var _this = $(this).parents('tr');
        $('#e_id').val(_this.find('.id').data('id'));
        $('#name_holiday_edit').val(_this.find('.name_holiday').text());
        $('#date_holiday_edit').val(_this.find('.date_holiday').text());
        $('#type_holiday_edit').val(_this.find('.type_holiday').text());
    });

</script>

{{-- delete model --}}
<script>
    $(document).on('click', '.delete_holiday', function() {
        var _this = $(this).parents('tr');
        $('.e_id').val(_this.find('.id').data('id'));
    });

</script>


@endsection

@endsection
