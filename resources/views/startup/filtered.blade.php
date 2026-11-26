@extends('layouts.master')
@section('content')
<style>
    #downloadBtn:hover {
        background-color: #28a745;
        /* Change the background color on hover */
        font-weight: bold;
        /* Increase font weight on hover */
        color: #fff;
        /* Change text color on hover */
    }

    #downloadBtn:hover::after {
        color: #fff;
        /* Change tooltip text color to white on hover */
    }
</style>
<style>
    #sidebar1 {
        position: fixed;
        top: 0;
        right: -300px;
        /* Start off-screen */
        width: 300px;
        height: 100%;
        background: #f8f9fa;
        box-shadow: -2px 0 5px rgba(0, 0, 0, 0.5);
        transition: right 0.3s ease;
        padding: 20px;
        z-index: 1000;
        overflow-y: auto;
        /* Allow scrolling if content exceeds height */
    }

    #sidebar1 h2 {
        margin-top: 0;
        /* Remove margin for the heading */
        color: #333;
        /* Darker color for contrast */
    }

    .form-group {
        margin-bottom: 20px;
        /* Space between form elements */
    }

    .form-control {
        border-radius: 5px;
        /* Consistent border radius */
        border: 1px solid #007bff;
        /* Match input borders */
        padding: 8px;
        /* Padding inside inputs */
        transition: border-color 0.3s;
        /* Transition for border color on focus */
    }

    .form-control:focus {
        border-color: #0056b3;
        /* Darker border on focus */
        box-shadow: 0 0 5px rgba(0, 86, 179, 0.5);
        /* Soft shadow for focus effect */
    }

    #filterButton {
        background-color: #007bff;
        /* Button color */
        color: white;
        /* Button text color */
        border: none;
        /* No border */
        border-radius: 5px;
        /* Match input radius */
        padding: 10px 15px;
        /* Padding for button */
        cursor: pointer;
        /* Pointer cursor */
        transition: background-color 0.3s;
        /* Transition for background color */
    }

    #filterButton:hover {
        background-color: #0056b3;
        /* Darker on hover */
    }
</style>
<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Filtered Startups <span id="year"></span></h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Filtered</li>
                    </ul>
                </div>
                <div class="col-auto float-right ml-auto">
                </div>
            </div>
        </div>
        <!-- Filters Section -->



        @php
$i = 1;
 //6print_r($centralised_startups);
        @endphp


           <div class="form-group"
                style="display: flex; justify-content: flex-end; align-items: center; margin-bottom: 20px;">
                <label
                    style="margin-bottom: 0; font-weight: bold; margin-right: 10px; font-size: 1rem; color: #333;">Filter:

                    <i class="la la-filter" style="font-size: 27px; margin-left: 10px; cursor: pointer;"
                        onclick="toggleSidebar()"></i>
                </label>
            </div>
             <form  id="filterForm" action="{{ route('filter.results') }}" method="POST">
             @csrf

    <div id="sidebar1">
        <h2>Filters</h2>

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
            <select id="programs" name="name" class="form-control">
                <option value="">All</option>
                <option value="CITI SIL 3.0">CITI SIL 3.0</option>
                <option value="GENESIS-EIR">GENESIS-EIR</option>
                <option value="MOHUA">MOHUA</option>
                <option value="TIDE-EIR">TIDE-EIR</option>
                <option value="TIDE-MVP">TIDE-MVP</option>
                <option value="TIDE-HACKATHON">TIDE-HACKATHON</option>
            </select>
        </div>

      <!--   <div class="form-group">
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

        <button class="btn btn-primary submit-btn" id="filterButton">Filter</button>


    </div>
</form>



<script>
// Event listener for the 'Filter' button
/* document.getElementById('filterButton').addEventListener('click', function (event) {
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
});
 */
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar1');
    const isOpen = sidebar.style.right === '0px';

    sidebar.style.right = isOpen ? '-300px' : '0px';  // Adjust the sidebar width
    console.log("Sidebar toggled. Current position:", isOpen ? 'closed' : 'open');
}

// Close the sidebar if clicking outside of it
document.addEventListener('click', function (event) {
    const sidebar = document.getElementById('sidebar1');
    const filterButton = document.getElementById('filterButton');
    const icon = document.querySelector('.la-filter');

    if (!sidebar.contains(event.target) && !filterButton.contains(event.target) && !icon.contains(event.target)) {
        if (sidebar.style.right === '0px') {
            toggleSidebar();
        }
    }
});
</script>


        <!-- /Leave Statistics -->
        {{-- message --}}
        {!! Toastr::message() !!}
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped custom-table mb-0" id="incubationDatatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Reference #</th>
                                <th>Name of the startup</th>
                                <th>Vertical</th>
                                <th>Status</th>
                                <th>Applied Date</th>
                                <th>Program</th>
                            </tr>
                        </thead>
                     @foreach ($centralised_startups as $items)
<tr>
    <td>{{ $i }}</td>

    <td>
        <a href="{{ url('form/incubation/' . $items->id) }}">
            {{ $items->incubation_ref_no }}
        </a>
    </td>

    <td>
        <a href="{{ url('form/incubation/' . $items->id) }}">
            {{ $items->startup_name }}
        </a>
    </td>

    <td>{{ $items->domain ?? 'NA' }}</td>

    <td>{{ $items->status ?? 'NA' }}</td>

    <td>{{ $items->apply_date ?? 'NA' }}</td>

    {{-- ✅ PROGRAM NAME --}}
    <td>
        {{ $items->program_name ?? 'NA' }}
    </td>
</tr>

@php $i++; @endphp
@endforeach


                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>
    <!-- /Page Content -->
</div>
<!-- /Page Wrapper -->
<script>
    $(document).ready(function () {
        var incubationDatatable = $('#incubationDatatable').DataTable({
            dom: 'lBfrtip',
            lengthMenu: [10, 25, 50, 75, 100],
            buttons: [
                'excel',
                'pdf',
                'print'
            ]
        });

        // Store current page state and search query when navigating to detail page
        $('#incubationDatatable tbody').on('click', 'tr', function () {
            var currentPage = incubationDatatable.page.info().page;
            var searchQuery = $('#incubationDatatable_filter input').val();
            var pageState = {
                currentPage: currentPage,
                searchQuery: searchQuery
            };
            localStorage.setItem('incubationDatatablePageState', JSON.stringify(pageState));
        });

        // Restore page state and search query when returning from detail page
        var storedPageState = localStorage.getItem('incubationDatatablePageState');
        if (storedPageState !== null) {
            var pageState = JSON.parse(storedPageState);
            incubationDatatable.search(pageState.searchQuery).draw();
            incubationDatatable.page(pageState.currentPage).draw(false);
            localStorage.removeItem('incubationDatatablePageState'); // Remove stored page state after restoring
        }

        // Filter functionality
        $('#filterBtn').on('click', function () {
            var department = $('#department').val();
            var year = $('#year').val();

            // Apply filters
            incubationDatatable
                .column(0).search(department) // Assuming the department is in the first column
                .column(1).search(year) // Assuming the year is in the second column
                .draw();
        });
    });
</script>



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
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
    function validateFileById(fileInputId) {
        var allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i;
        var maxFileSize = 512 * 1024; // 512 KB

        var fileInput = document.getElementById(fileInputId);
        var file = fileInput.files[0];

        // Check if a file is selected
        if (!file) {
            alert('Please select a file.');
            return false;
        }

        // Check file type
        if (!allowedExtensions.test(file.name.toLowerCase())) {
            alert('Invalid file type. Please upload a file with a valid extension (jpg, jpeg, png).');
            fileInput.value = '';
            return false;
        }

        // Check file size
        if (file.size > maxFileSize) {
            alert('File size exceeds the limit (512 KB). Please choose a smaller file.');
            fileInput.value = '';
            return false;
        }

        // If validation passes, update the hidden field value
        document.getElementById('e_image').value = file.name;

        // Optionally, you can display a preview of the selected image
        var reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('preview-image').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
</script>
@endsection