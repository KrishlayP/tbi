@extends('layouts.master')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/user-management.css') }}?v={{ file_exists(public_path('assets/css/user-management.css')) ? filemtime(public_path('assets/css/user-management.css')) : '1' }}">
@endsection
@section('content')

<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid user-management-page">


        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">User Management</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">User</li>
                    </ul>
                </div>
                <div class="col-auto float-right ml-auto">
                    <a href="#" class="btn add-btn user-add-btn" data-toggle="modal" data-target="#add_user"><i class="fa fa-plus"></i> Add User</a>

                </div>
            </div>
        </div>

        {!! Toastr::message() !!}

        <!-- /Page Header -->
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive user-table-shell">
                    <table id="userControlTable" class="table table-striped custom-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role(s)</th>
                                <th>Department</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $key => $user)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    <strong>{{ $user->name }}</strong><br>
                                    <small class="text-muted">{{ $user->user_id }}</small>
                                </td>
                                <td>{{ $user->email }}</td>
                                @php
                                $position = $userPositions[$user->user_id] ?? null;
                                @endphp
                                <td>{{ $user->phone_number }}</td>
                                <td>
                                    @foreach($user->roles as $role)
                                    <span class="user-role-pill">
                                        {{ $role->name }}
                                    </span>
                                    @endforeach
                                </td>

                                <td style="color: {{ $user->department ? 'black' : 'red' }}">
                                    {{ $user->department ?? 'N/A' }}
                                </td>
                                <td class="user-actions-cell">
                                    <div class="user-action-group">
                                    <button class="btn user-action-btn user-action-edit userUpdate" title="Edit user" aria-label="Edit {{ $user->name }}" data-id="{{ $user->id }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}" data-role_name="{{ $user->roles->pluck('name')->join(', ') }}" data-status="{{ $user->status }}" data-department="{{ $user->department }}" data-position="{{ $user->position }}" data-phone="{{ $user->phone_number }}" data-user_roles="{{ json_encode($user->roles->pluck('id')->toArray()) }}" data-toggle="modal" data-target="#edit_user">
                                        <i class="la la-pencil" aria-hidden="true"></i>
                                    </button>

                                    @php
                                    $user_actions = $activeForAction[$user->user_id] ?? 0;
                                    @endphp
                                    @can('admin-access')
                                        <button class="btn user-action-btn user-action-delete userDelete" title="Delete user" aria-label="Delete {{ $user->name }}" data-toggle="modal" data-id="{{ $user->user_id }}" data-avatar="{{ $user->avatar }}" data-target="#delete_user">
                                           <i class="la la-trash" aria-hidden="true"></i>
                                        </button>    
                                    @endcan
                                    </div>
                                    
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Content -->
    <!-- Add User Modal -->
    <div id="add_user" class="modal custom-modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header" style="border-top: 2px solid #0e0e0e; border-bottom: 2px solid #0e0e0e; background-color:#6054a1;">
                    <h5 class="modal-title" style="color:#ecebf1;">Add New User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('addNewUserSave') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Name</label><span style="color: red;">*</span>
                                    <input class="form-control @error('name') is-invalid @enderror" type="text" id="" name="name" value="{{ old('name') }}" placeholder="Enter Name" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label>Email</label><span style="color: red;">*</span>
                                <input class="form-control" type="email" id="" name="email" placeholder="Enter Email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12" id="roleCol">
                                <div class="form-group">
                                    <label for="roles">Roles</label><span style="color: red;">*</span>
                                    <select class="form-control select2" id="roles" name="selected_roles[]" multiple="multiple" style="width: 100%;" required>
                                        @foreach($roles as $role)
                                            @if($role->name !== 'Admin') 
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-6" id="departmentCol" style="display: none;">
                                <div class="form-group">
                                    <label>Department</label><span style="color: red;">*</span>
                                    <select class="form-control" name="department" id="e_department">
                                        <option value="">Select</option>
                                        @foreach($department1 as $department)
                                        <option value="{{ $department->department }}">{{ $department->department }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Photo</label><span style="color: red;">*</span>
                                    <input class="form-control" type="file" id="image" name="images" required>
                                    <input type="hidden" name="hidden_image" id="e_image" value="">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Phone</label><span style="color: red;">*</span>
                                    <input class="form-control" type="tel" id="" name="phone" placeholder="Enter Phone" required maxlength="10">
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Password</label><span style="color: red;">*</span>
                                    <input type="password" class="form-control" name="password" placeholder="Enter Password" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Repeat Password</label><span style="color: red;">*</span>
                                    <input type="password" class="form-control" name="password_confirmation" placeholder="Choose Repeat Password" required>
                                </div>
                            </div>
                        </div>

                        <div class="submit-section">
                            <button type="submit" id="submitBtn" class="btn btn-primary submit-btn">Submit</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <!-- /Add User Modal -->
    <!-- Edit User Modal -->
    <div id="edit_user" class="modal custom-modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header" style="border-top: 2px solid #0e0e0e; border-bottom: 2px solid #0e0e0e; background-color:#6054a1;">
                    <h5 class="modal-title" style="color:#ecebf1;">Edit User's Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <br>
                <div class="modal-body">
                    <form action="{{ route('update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="user_id" id="e_id" value="">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input class="form-control" type="text" name="name" id="e_name" value="" />
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label>Email</label>
                                <input class="form-control" type="text" name="email" id="e_email" value="" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6" id="roleCol">
                                <label>Role(s)</label>
                                <select class="form-control select2" name="roles[]" id="role_dropdown" multiple="multiple">
                                    @foreach($roles as $role)
                                        @if($role->name !== 'Admin') 
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-sm-6" id="departmentCol">
                                <div class="form-group">
                                    <label>Department</label>
                                    <select class="form-control" name="department" id="e_department">
                                        <option value="">Select Department</option>
                                        @foreach($department1 as $department)
                                        <option value="{{ $department->department }}" @if(old('department')==$department->department) selected @endif>
                                            {{ $department->department }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input class="form-control" type="text" id="e_phone_number" name="phone" placeholder="Enter Phone">
                                </div>

                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Role Name</label>
                                    <input class="form-control" type="text" name="role_name" id="e_role_name" disabled value=" ">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control" class="select" name="status" id="status">
                                        <option selected disabled> --Select --</option>
                                        <option selected value="Active">Active</option>
                                        <option selected value="Inactive"> Inactive</option>
                                        <option selected value="Disable"> Disable</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label>Photo</label>
                                <input class="form-control" type="file" id="image" name="images">
                                <input type="hidden" name="hidden_image" id="e_image" value="">
                            </div>
                        </div>
                        <div class="submit-section">
                            <button type="submit" id="updateBtn" class="btn btn-primary submit-btn">Update</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <!-- /Edit User Modal -->

    <!-- Delete User Modal -->
    <div class="modal custom-modal fade" id="delete_user" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="form-header">
                        <h3>Delete User</h3>
                        <p>Are you sure want to delete?</p>
                    </div>
                    <div class="modal-btn delete-action">
                        <form action="{{ route('user/delete') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id" id="e_id41" class="e_id" value="">
                            <input type="hidden" name="avatar" id="e_avatar" value="">
                            <div class="row">
                                <div class="col-6">
                                    <button type="submit" id="deleteBtn" class="btn btn-primary continue-btn submit-btn">Delete</button>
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
    <!-- /Delete User Modal -->



</div>
<!-- /Page Wrapper -->
@section('script')

<script>
    document.getElementById('e_phone_number').addEventListener('input', function() {
        let sanitizedValue = this.value.replace(/\D/g, '');
        if (sanitizedValue.length > 10) {
            sanitizedValue = sanitizedValue.slice(0, 10);
        }
        this.value = sanitizedValue;
    });

</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('#add_user form'); // Select the form
        const submitBtn = document.getElementById('submitBtn'); // Select the submit button

        form.addEventListener('submit', function(event) {
            // Disable the button and change its text
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('#edit_user form'); // Select the form
        const updateBtn = document.getElementById('updateBtn'); // Select the submit button

        form.addEventListener('submit', function(event) {
            // Disable the button and change its text
            updateBtn.disabled = true;
            updateBtn.textContent = 'Updating...';
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('#delete_user form'); // Select the form
        const deleteBtn = document.getElementById('deleteBtn'); // Select the submit button

        form.addEventListener('submit', function(event) {
            // Disable the button and change its text
            deleteBtn.disabled = true;
            deleteBtn.textContent = 'Deleting...';
        });
    });

</script>

<script>
    $(document).on('click', '.userDelete', function() {
        // Use $(this) to reference the clicked button
        var userId = $(this).data('id');
        var avatar = $(this).data('avatar');

        // Set the hidden inputs in the modal form
        $('#e_id41').val(userId);
        $('#e_avatar').val(avatar);

    });

</script>


<script>
    $(document).ready(function() {
        // Initialize Select2
        $('#role_dropdown').select2();

        // Add event listener for Select2 change events
        $('#role_dropdown').on('select2:select select2:unselect', function() {
            toggleDepartment();
        });

        function toggleDepartment() {
            const selectedRoles = Array.from(document.getElementById('role_dropdown').selectedOptions).map(option => parseInt(option.value, 10));
            const departmentCol = document.getElementById('departmentCol');

            console.log('Selected Roles:', selectedRoles);

            // Show or hide department based on selected roles
            if (selectedRoles.includes(2) || selectedRoles.includes(3)) {
                departmentCol.style.display = 'block';
                console.log("Enable");
            } else {
                departmentCol.style.display = 'none';
                console.log("Disable");
            }
        }
    });

</script>


<script>
    $(document).ready(function() {
        // Initialize Select2 for the roles dropdown in the Add and Edit modals
        $('#roles, #role_dropdown').select2({
            placeholder: "Select Role(s)", // Placeholder text
            allowClear: true, // Allow clearing all selections
            width: '100%' // Ensure it matches the form's width
        });

        $('#roles').on('change', function() {
            console.log("roles change - toggleDepartment Dropdown to be called");
            toggleDepartmentDropdown();
        });

        /*$('#role_dropdown').on('change', function() {
            toggleDepartmentDropdown1();
        });*/

        function toggleDepartmentDropdown() {
            var selectedRoles = $('#roles').val(); // Get selected roles as an array
            var rolesRequiringDepartment = [2, 3]; // Define role IDs for 'Portfolio Manager' and 'Vertical Head'

            var enableDepartment = selectedRoles.some(role => rolesRequiringDepartment.includes(parseInt(role)));
            console.log("enableDepartment toggleDepartmentDropdown->", enableDepartment);
            if (enableDepartment) {
                $("#roleCol").removeClass("col-sm-12").addClass("col-sm-6");
                $("#departmentCol").show();
                $("#e_department").attr("required", true);
            } else {
                $("#roleCol").removeClass("col-sm-6").addClass("col-sm-12");
                $("#departmentCol").hide();
                $("#e_department").attr("required", false);
            }
        }

        function toggleDepartmentDropdown1() {
            var selectedRoles = $('#roles').val(); // Get selected roles as an array
            var rolesRequiringDepartment = [2, 3]; // Define role IDs for 'Portfolio Manager' and 'Vertical Head'

            var enableDepartment = selectedRoles.some(role => rolesRequiringDepartment.includes(parseInt(role)));
            console.log("enableDepartment toggleDepartmentDropdown->", enableDepartment);
            if (enableDepartment) {
                $("#roleCol").removeClass("col-sm-12").addClass("col-sm-6");
                $("#departmentCol").show();
            } else {
                $("#roleCol").removeClass("col-sm-6").addClass("col-sm-12");
                $("#departmentCol").hide();
            }

        }

        $('.userUpdate').on('click', function() {
            var userId = $(this).data('id');
            var name = $(this).data('name');
            var email = $(this).data('email');
            var roleName = $(this).data('role_name');
            var userRoles = $(this).data('user_roles');
            var status = $(this).data('status');
            var department = $(this).data('department');
            var phoneNumber = $(this).data('phone');

            // Set form values for edit modal
            $('#e_id').val(userId);
            $('#e_name').val(name);
            $('#e_email').val(email);
            $('#e_role_name').val(roleName);
            $('#status').val(status);
            $('#e_phone_number').val(phoneNumber);

            $('#role_dropdown').val(userRoles).trigger('change');
            

            $('#e_department option').each(function() {
                if ($(this).text().trim() === department.trim()) {
                    $(this).prop('selected', true);
                } else {
                    $(this).prop('selected', false);
                }
            });
            //$('#e_department').trigger('change');

            toggleDepartmentDropdown1();

            $('#edit_user').modal('show');
        });

        // Function to enable/disable department dropdown based on position (if applicable)
        function updateDepartmentDropdown(selectedPosition) {
            var departmentDropdown = $('#e_department');
            var disabledPositions = ["CHIEF EXECUTIVE OFFICER", "CHIEF OPERATING OFFICER", "CHIEF FINANCIAL OFFICER"];

            if (disabledPositions.includes(selectedPosition)) {
                departmentDropdown.prop('disabled', true).val(''); // Disable and clear the dropdown
            } else {
                departmentDropdown.prop('disabled', false); // Enable the dropdown
            }
        }

        $('#roles').trigger('change'); // Ensure to trigger the change event initially for the Add User modal

        //$('#role_dropdown').trigger('change');
    });

</script>

<script>
    $('#name').on('change', function() {
        $('#employee_id').val($(this).find(':selected').data('employee_id'));
        $('#email').val($(this).find(':selected').data('email'));
    });

</script>

<script>
    $(document).ready(function() {
        $('#userControlTable').DataTable({
            dom: 'lBfrtip'
            , lengthMenu: [10, 25, 50, 75, 100]
            , buttons: [
                'excel', 'pdf', 'print'
            ]
        });
    });

</script>

@endsection

@endsection
