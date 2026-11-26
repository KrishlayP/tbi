@extends('layouts.master')
@section('content')
<?php
$hour   = date("G");
$minute = date("i");
$second = date("s");
$msg = " Today is " . date("l, M. d, Y.");

if ($hour == 00 && $hour <= 9 && $minute <= 59 && $second <= 59) {
    $greet = "Good Morning,";
} else if ($hour >= 10 && $hour <= 11 && $minute <= 59 && $second <= 59) {
    $greet = "Good Day,";
} else if ($hour >= 12 && $hour <= 15 && $minute <= 59 && $second <= 59) {
    $greet = "Good Afternoon,";
} else if ($hour >= 16 && $hour <= 23 && $minute <= 59 && $second <= 59) {
    $greet = "Good Evening,";
} else {
    $greet = "";
}
?>

{!! Toastr::message() !!}
<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid">


        <div class="row">
            <div class="col-md-12">
                <div class="welcome-box">
                    <div class="welcome-img">
                        <img id="userAvatar4" onerror="setDefaultAvatar()" src="{{ URL::to('/assets/images/'. Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}">
                    </div>
                    <div class="welcome-det">
                        <h3>{{ $greet }} Welcome, {{ Session::get('name') }}!</h3>

                    </div>
                </div>
            </div>
        </div>



</div>


</div>

<!-- /Page Wrapper -->
@section('script')
<!-- /Page Wrapper -->





@endsection
@endsection

