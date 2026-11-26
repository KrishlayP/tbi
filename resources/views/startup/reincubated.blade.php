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
<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Re-Incubated Startups <span id="year"></span></h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Incubation</li>
                    </ul>
                </div>
                <div class="col-auto float-right ml-auto">
                </div>
            </div>
        </div>


        @php
        $i=1;
        $agreementDate=null;
        $expiry_date=null;
        $color=null;
        // print_r($centralised_startups);
        @endphp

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
                                <th>Reference</th>
                                <th>Name of the startup</th>
                                <th>Vertical</th>
<!--                                 <th>Date Of Incorporation</th>
 -->                                <th>Mode of incubation</th>
                                <th>Share Transfer Status</th>
                                <th>Agreement Date</th>
                                <th>Expiry Date</th>
                            </tr>
                        </thead>
                        @foreach ($reincubated_startups as $items)
                        
                        @php
                        $getAgreementDetails = getAgreementDates($items->id);

                        if (!empty($getAgreementDetails) && $getAgreementDetails->start_date && $getAgreementDetails->end_date) {
                            $agreementDate = $getAgreementDetails->start_date;
                            $expiry_date = $getAgreementDetails->end_date;
                        }

                        //Use full namespace for Carbon
                        $expiryDate = !empty($expiry_date) ? \Carbon\Carbon::parse($expiry_date) : null;
                        $currentDate = \Carbon\Carbon::now();

                        $color = 'black'; // Default color if expiry date is NA

                        if ($expiryDate) {
    $diffInDays = $currentDate->diffInDays($expiryDate, false); // Get difference in days (can be negative)

    if ($diffInDays > 60) {
    // Expiry date is in the future and more than 2 months away
    $color = 'green';
    $textColor = 'white';
} elseif ($diffInDays > 10 && $diffInDays <= 60) {
    // Expiry date is within the next 2 months but more than 10 days away
    $color = 'yellow';
    $textColor = 'black';
} elseif ($diffInDays > 0 && $diffInDays <= 10) {
    // Expiry date is within the next 10 days
    $color = 'red';
    $textColor = 'white';
} elseif ($diffInDays <= 0) {
    // Expiry date has passed
    $color = 'red';
    $textColor = 'white';
}

} else {
    // No expiry date provided
    $color = 'gray';
    $textColor = 'white';
}

                        $agreementDate = !empty($agreementDate) ? \Carbon\Carbon::parse($agreementDate)->format('d M Y') : 'NA';

                        $formattedDate = !empty($expiry_date) ? \Carbon\Carbon::parse($expiry_date)->format('d M Y') : 'NA';

                    @endphp
       
                        <tr>
                            <td class="id">{{ $i }}</td>
                            <td>
                                <a href="{{ url('form/incubation/' . $items->id) }}">
                                    {{ $items->incubation_ref_no }}
                                </a>
                            </td>
                            <td><a href="{{ url('/form/incubation/'.$items->id) }}">{{$items->startup_name}}</a></td>
                            <td>{{ isset($items->domain) ? $items->domain : 'NA'}}</td>
<!--                             <td>{{ isset($items->date_of_incorporate) ? $items->date_of_incorporate : 'NA' }}</td>
 -->                            <td>{{ isset($items->mode_of_incubation) ? $items->mode_of_incubation :  'NA'}}</td>
                            <td>{{ !empty($items->status_of_revenue_share) ? $items->status_of_revenue_share : 'NA' }}</td>
                            <td>{{ !empty($agreementDate) ? $agreementDate : 'NA' }}</td>
                           
                            <td>
                            <button style="background-color: {{ $color }}; 
                                        color: {{ $textColor }}; 
                                        border: none; 
                                        border-radius: 10px; 
                                        cursor: pointer; 
                                        white-space: nowrap; 
                                        padding: 5px 10px;">
                                {{ !empty($formattedDate) ? $formattedDate : 'NA' }}
                            </button>

                            </td>
                        </tr>
                       


                        @php
                        $i++;
                        @endphp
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
    $(document).ready(function() {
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
        $('#incubationDatatable tbody').on('click', 'tr', function() {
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
    });
</script>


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
        reader.onload = function(e) {
            document.getElementById('preview-image').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
</script>
@endsection