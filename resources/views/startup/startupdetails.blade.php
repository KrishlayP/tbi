@extends('layouts.master')
@section('content')

<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12">
                    <h3 class="page-title">Incubation Details</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Incubation Details</li>
                    </ul>
                </div>
            </div>
        </div>
        {{-- message --}}
        @include('sweetalert::alert')

        {!! Toastr::message() !!}

        <pre>
        @php  
        
        $firstItem = $startups->first(); 
      // echo"==============================================="; print_r($hashFragment);
        $i = 1; $j=1; $k=1;$x=1; 
        
        @endphp
        </pre>

        <!-- /Page Header -->
        <div class="card mb-0">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        {{-- <div class="d-flex justify-content-end mb-3">
                            <a href="{{ url('incubation/applicationform') }}" class="btn btn-secondary">Go Back</a>
                    </div> --}}
                    <div class="profile-view">
                        <div class="profile-img-wrap">
                            <div class="profile-img">
                                <a href="#">
                                    <img class="inline-block rounded img-fluid" id="preview-image" src="{{ asset('assets/images/default-entity.png') }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'">
                                    <br><br>
                                </a>
                            </div>
                        </div>

                        <div class="profile-basic">
                            <div class="row">
                                <div class="col-md-4">
                                    <h3 class="user-name m-t-0 mb-0">
                                        {{ $firstItem->Startup_Names }}
                                    </h3>
                                    <h6 class="text-muted"></h6>
                                    <!--   <small class="text-muted">Apply Date: </small> -->
                                </div>
                                <div class="col-md-4">
                                    @foreach ($startups as $items)
                                    <ul class="personal-info">

                                        <li>
                                            <b>Vertical: </b> <a>{{ $items->Vertical}}</a>
                                        </li>
                                        <li>
                                            <b>Year of Incubation:</b> <a>{{ isset($items->Year_of_Incubation) ? $items->Year_of_Incubation : 'N/A' }}</a>


                                        </li>

                                        <li>
                                            <b> Mode of incubation: </b> <a>{{ $items->Mode_of_incubation}}</a>
                                        </li>
                                        <li>
                                            <b>Website Link: </b> <a>{{ $items->Website}}</a>
                                        </li>

                                        @php
                                        $i++;
                                        @endphp
                                    </ul>
                                    @endforeach
                                </div>
                                <div class="col-md-4">
                                    @foreach ($startups as $items)
                                    <ul class="personal-info">

                                        <li>
                                            <b>Co-Founder:</b> <a>{{ $items->Co_Founder}}</a>
                                        </li>
                                        <li>
                                            <b>Email ID: </b> <a>{{ $items->Email_ID}}</a>
                                        </li>
                                        <li>
                                            <b>Mobile number:</b> <a>{{ $items->Mobile_number}}</a>
                                        </li>
                                        <li>
                                            <b>City: </b> <a>{{ $items->City}}</a>
                                        </li>
                                        @php
                                        $i++;
                                        @endphp
                                    </ul>
                                    @endforeach
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card tab-box">
        <div class="row user-tabs">
            <div class="col-lg-12 col-md-12 col-sm-12 line-tabs">
                <ul class="nav nav-tabs nav-tabs-bottom">
                    <li class="nav-item"><a href="#application_details" data-toggle="tab" class="nav-link active">Applicant Details</a></li>
                    <!--  <li class="nav-item"><a href="#cofounders" data-toggle="tab" class="nav-link">Co-Founder / Partners Details</a></li>
                        <li class="nav-item"><a href="#abstract_of_project" data-toggle="tab" class="nav-link">Abstract of Project</a></li>
                        <li class="nav-item"><a href="#financials" data-toggle="tab" class="nav-link">Financials</a></li> -->


                </ul>
            </div>
        </div>
    </div>

    <!-- Financials -->
    <div id="application_details" class="pro-overview tab-pane fade show active">
        <div class="card">
            <div class="card-body">
                <section class="review-section information">
                    <div class="review-header text-center">
                        <h3 class="review-title">Startup Basic Information</h3>
                    </div>
                    <div class="row">
                        <div class="col-md-12 col-sm-12">
                            <div class="table-responsive">
                                <table class="table table-bordered table-nowrap review-table mb-0">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <form>
                                                    <div class="form-group">
                                                        <label for="name">Women Entrepreneur :</label>
                                                        <input type="text" class="form-control" value="{{ !is_null($firstItem->Women_Entrepreneur) && $firstItem->Women_Entrepreneur !== '' ? $firstItem->Women_Entrepreneur : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="depart3">IIT K Alumni :</label>
                                                        <input type="text" class="form-control" value="{{ !is_null($firstItem->IITK_Alumni) && $firstItem->IITK_Alumni !== '' ? $firstItem->IITK_Alumni : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="departa">Date Of Incorporation :</label>
                                                        <input type="text" class="form-control" value="{{ isset($firstItem->Date_Of_Incorporation) ? $firstItem->Date_Of_Incorporation : '' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="qualif">Agreement date : </label>
                                                        <input type="text" class="form-control" value="{{ !empty($firstItem->Agreement_date) ? $firstItem->Agreement_date : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="qualif">Expiry date : </label>
                                                        <input type="text" class="form-control" value="{{ !empty($firstItem->Expiry_date) ? $firstItem->Expiry_date : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="qualif">Description:</label>
                                                        <textarea class="form-control" style="height: 150px;">{{ !empty($firstItem->Description) ? $firstItem->Description : 'NA' }}</textarea>

                                                    </div>

                                                </form>
                                            </td>
                                            <td>
                                                <form>
                                                    <div class="form-group">
                                                        <label for="doj">Status of Share Transfer :</label>
                                                        <input type="text" class="form-control" value="{{ isset($firstItem->Status_of_Share_Transfer) ? $firstItem->Status_of_Share_Transfer : '' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="doj">Equity/Revenue :</label>
                                                        <input type="text" class="form-control" value="{{ isset($firstItem->Equity_Revenue_Sharing	) ? $firstItem->Equity_Revenue_Sharing	 : '' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="doc">Select from the options :</label>
                                                        <input type="text" class="form-control" value="{{ !empty($firstItem->type) ? $firstItem->type : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="qualif1">CIN :</label>
                                                        <input type="text" class="form-control" value="{{ !empty($firstItem->CIN) ? $firstItem->CIN : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="qualif1">DIN :</label>
                                                        <input type="text" class="form-control" value="{{ !empty($firstItem->DIN) ? $firstItem->DIN : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="qualif1">DPIIT registration no.</label>
                                                        <input type="text" class="form-control" value="{{ !empty($firstItem->DPIIT) ? $firstItem->DPIIT : 'NA' }}">
                                                    </div>
                                                    @if($hashFragment != 'graduated')
                                                    <div class="form-group">
                                                        <label for="qualif1">City Headquarters</label>
                                                        <input type="text" class="form-control" value="{{ isset($firstItem->City_Headquarters) && !empty($firstItem->City_Headquarters) ? $firstItem->City_Headquarters : 'NA' }}">
                                                    </div>
                                                    @endif
                                                </form>
                                            </td>
                                            <td>
                                                <form>
                                                    <div class="form-group">
                                                        <label for="name1"> Awards Received :</label>
                                                        <input type="text" class="form-control" value="{{ !empty($firstItem->Awards_Received) ? $firstItem->Awards_Received : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="depart1">No. of Patents filed : </label>
                                                        <input type="text" class="form-control" value="{{ !is_null($firstItem->No_of_Patents_filed) && $firstItem->No_of_Patents_filed !== '' ? $firstItem->No_of_Patents_filed : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="depart1">Type of Patent : </label>
                                                        <input type="text" class="form-control" value="{{ isset($firstItem->Type_of_Patent) && !empty($firstItem->Type_of_Patent) ? $firstItem->Type_of_Patent : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="depart1">Title of the Patent : </label>
                                                        <input type="text" class="form-control" value="{{ !is_null($firstItem->Title_of_the_Patent) && $firstItem->Title_of_the_Patent !== '' ? $firstItem->Title_of_the_Patent : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="depart1">Patent filing Date : </label>
                                                        <input type="text" class="form-control" value="{{ !is_null($firstItem->Patent_filing_Date) && $firstItem->Patent_filing_Date !== '' ? $firstItem->Patent_filing_Date : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="depart1">Patent No. : </label>
                                                        <input type="text" class="form-control" value="{{ !is_null($firstItem->Patent_No) && $firstItem->Patent_No !== '' ? $firstItem->Patent_No : 'NA' }}">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="depart1"> Publication country : </label>
                                                        <input type="text" class="form-control" value="{{ !is_null($firstItem->Publication_country) && $firstItem->Publication_country !== '' ? $firstItem->Publication_country : 'NA' }}">
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                </tbody>

                <!-- ... (remaining code) ... -->

                </table>
            </div>
        </div>
    </div>
    </section>
</div>
</div>

<!-- /Page Content -->

<script src="{{ URL::to('assets/js/sweet.js') }}"></script>
@if(session('success_message'))
<script>
    var successMessage = {!!json_encode(session('success_message')) !!};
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
    var errorMessage = {!!json_encode(session('error_message')) !!};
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
    var warningMessage = {!!json_encode(session('warning_message')) !!};
    console.log('Warning Message:', warningMessage); // Output to console
    Swal.fire({
        icon: 'warning',
        title: 'Warning',
        text: warningMessage || 'An error occurred.',
        confirmButtonText: 'OK'
    });
</script>
@endif

@endsection
