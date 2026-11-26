@extends('layouts.incubation')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/siic-portal-theme.css') }}">
@endsection

@section('content')

@php
$apply_date=date("Y-m-d");
@endphp

<div id="siic-portal-config"
     hidden
     data-csrf-token="{{ csrf_token() }}"
     data-validation-errors="{{ e(json_encode($errors->toArray())) }}"
     data-success-message="{{ e(session('success_message', '')) }}"
     data-error-message="{{ e(session('error_message', '')) }}"
     data-warning-message="{{ e(session('warning_message', '')) }}"></div>

<div class="main-wrapper fluid-width">
    <div class="application-hero">
        <div class="application-hero-inner">
            <div class="application-hero-copy">
                <span class="eyebrow">INCUBATION AT SIIC IIT KANPUR</span>
                <h2>Incubation Application Form</h2>
                <p>Take the next step in your startup journey. Complete the application below to help our team understand your venture and evaluate it effectively.</p>
            </div>
            <div class="hero-logo-panel">
                <img src="{{ URL::to('assets/img/siic_logo_white.png') }}" alt="SIIC IIT Kanpur">
            </div>
        </div>
    </div>

    <!-- Page Wrapper -->
    <div class="page-wrapper job-wrapper">
        <!-- Page Content -->
        <div class="content container-fluid custom-form-width">
            @include('sweetalert::alert')
            {!! Toastr::message() !!}
            <div class="row">
                <div class="col-12">
                    <form id="applicationForm" action="{{ route('form/applicationsubmit1') }}" method="POST" enctype="multipart/form-data" novalidate>

                        @csrf
                        <!-- [ Main Content ] start -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card application-card">
                                    <div class="card-body">
                                        <div class="form-progress" aria-label="Application progress">
                                            <div class="progress-step active" data-step-indicator="0"><span class="step-number">1</span>Company</div>
                                            <div class="progress-step" data-step-indicator="1"><span class="step-number">2</span>Founders</div>
                                            <div class="progress-step" data-step-indicator="2"><span class="step-number">3</span>Business</div>
                                            <div class="progress-step" data-step-indicator="3"><span class="step-number">4</span>Pitch &amp; Documents</div>
                                        </div>

                                        <div class="form-step active" data-step="0">
                                            <div class="step-heading">
                                                <h3>Company Information</h3>
                                                <p>Tell us about the applicant, company and incubation history.</p>
                                            </div>
                                        <fieldset class="border p-2" id="about_company">
                                            <legend class="w-auto">About Company</legend>

                                            <div class="row align-items-stretch">
                                                <div class="col-lg-3 col-md-12 mb-3">
                                                    <div class="company-logo-upload">
                                                        <label for="image" class="company-logo-preview" title="Choose company logo">
                                                            <img id="preview-image" src="{{ URL::to('assets/img/upload_img_1.png') }}" alt="Company logo preview">
                                                            <span class="company-logo-edit"><i class="fa fa-pencil"></i></span>
                                                        </label>
                                                        <input class="d-none" type="file" id="image" name="images" accept="image/png,image/jpeg">
                                                        <input type="hidden" name="hidden_image" id="e_image" value="">
                                                        <div class="company-logo-title">Company Logo</div>
                                                        <p class="company-logo-help">PNG, JPG or JPEG only. Maximum file size: 512 KB.</p>
                                                    </div>
                                                </div>

                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group applicant-type-field">
                                                    <label>Applicant Type<small class="portal-text-red"> *</small></label>
                                                    <select name="applicant_type" id="applicant_type" class="form-control" value="{{ old('applicant_type') }}">
                                                        <option value="">Select</option>
                                                        <option value="Company">Company (If CIN Available)</option>
                                                        <option value="Individual">Individual</option>
                                                    </select>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 mb-2">
                                                        <label><span id="comp_indi_name">Company Name</span><small class="portal-text-red"> *</small></label>
                                                        <input type="text" id="company_name" name="company_name" class="form-control company-name-input" value="{{ old('company_name') }}" placeholder="Enter company name" maxlength="250">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 form-group">
                                                        <label>CIN No.</span><small class="portal-text-red"> *</small></label>
                                                        <input type="text" name="cin_field" id="cin_field" class="form-control @error('cin_field') is-invalid @enderror" value="{{ old('cin_field') }}" placeholder="Enter CIN number" maxlength="25" disabled>
                                                        @error('cin_field')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="col-lg-5 col-md-6">
                                                <div class="row">
                                                    <div class="col-md-12 form-group">
                                                        <label><span id="comp_indi_pan">Company's Registered Address</span><small class="portal-text-red">
                                                                *</small></label>
                                                        <input type="text" name="company_full_address" value="{{ old('company_full_address') }}" id="company_full_address" class="form-control" placeholder="Company full Address" maxlength="450">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 mb-2">
                                                        <label><span id="comp_indi_pan">Company PAN No.</span><small class="portal-text-red">
                                                                *</small></label>
                                                        <input type="text" name="company_pan_number" id="company_pan_number" value="{{ old('company_pan_number') }}" class="form-control @error('company_pan_number') is-invalid @enderror" placeholder="Enter company PAN No." maxlength="10" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" disabled>
                                                        @error('company_pan_number')
                                                        <span class="invalid-det" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                    </div>

                                    </fieldset>
                                    <hr>
                                    <div class="row portal-text-left">
                                        <div class="col-md-4 form-group">
                                            <label>Associated with other TBI/Incubator:<small class="portal-text-red"> *</small></label>
                                            <select name="already_incubated" id="already_incubated" class=" form-control">
                                                <option value="">Select</option>
                                                <option value="yes">Yes</option>
                                                <option value="no">No</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 form-group">

                                            <label>Year of association:<small class="portal-text-red"> *</small></label>
                                            <?php
                                            // Get the current year
                                            $currentYear = date("Y");

                                            // Set the end year to 1901
                                            $endYear = 1901;
                                            ?>

                                            <input id="year_of_incorp" name="year" type="date" class="form-control" disabled min="<?php echo $endYear; ?>-01-01" max="<?php echo $currentYear; ?>-12-31">

                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label>Name:<small class="portal-text-red"> *</small></label>
                                            <input type="text" name="incubated_name" id="incubated_name" class="form-control" value="{{ old('incubated_name') }}" maxlength="250" placeholder="Enter TBI/Incubator Name" disabled>
                                        </div>

                                    </div>
                                    <div class="row portal-text-left">
                                        <div class="col-md-4 form-group">
                                            <label>IITK Alumni/FEP:<small class="portal-text-red"> *</small></label>
                                            <select name="iitk_alumni" id="iitk_alumni" class=" form-control">
                                                <option value="">Select</option>
                                                <option value="Alumni">IITK Alumni</option>
                                                <option value="FEP">FEP</option>
                                                <option value="External">External</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 form-group">

                                            <label>Already Selected Under Program<small class="portal-text-red"> *</small></label>
                                            <select name="already_incubated_program" id="already_incubated_program" class=" form-control">
                                                <option value="">Select</option>
                                                <option value="yes">Yes</option>
                                                <option value="no">No</option>
                                            </select>
                                        </div>
                                       <div class="col-md-4 form-group">
    <label>Select Program Name:<small class="portal-text-red"> *</small></label>
    <select name="program_name" id="program_name" class="form-control" disabled>
        <option value="">Select</option>
        @foreach($programs as $programName)
            <option value="{{ $programName->name }}">{{ $programName->name }}</option>
        @endforeach
    </select>
</div>


                                    </div>

                                    <div class="step-actions">
                                        <span></span>
                                        <button type="button" class="btn btn-primary next-step">Next <i class="fa fa-arrow-right ml-1"></i></button>
                                    </div>
                                    </div>

                                    <div class="form-step" data-step="1">
                                        <div class="step-heading">
                                            <h3>Founder &amp; Team Details</h3>
                                            <p>Add the contact, KYC and professional details of the founding team.</p>
                                        </div>
                                    <div class="row">
                                        <div class="col-md-11 text">
                                            <h3><small> Please mention the details of Co-founder/Director/Promoter</small></h3>
                                        </div>
                                    </div>
                                    <hr>

                                    <div class="row portal-text-left">
                                        <div class="col-md-12">
                                            <h4><small>Details of Co-founder/Director/Promoter - 1<small class="portal-text-red"> *(Note : Partner-1 will receive the confirmation mail with credentials to login)</small></small></h4>
                                        </div>
                                    </div>

                                    <div class="row portal-text-left">
                                        <div class="col-md-12">
                                            <table class="table table-hover table-white" id="secondTable">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Name<small class="portal-text-red"> *</small></th>
                                                        <th>Contact No.<small class="portal-text-red"> *</small></th>
                                                        <th>Email<small class="portal-text-red"> *</small></th>
                                                        <th>Pan No<small class="portal-text-red"> *</small></th>
                                                        <th>LinkedIn URL</th>
                                                        <th>Upload CV<small class="portal-text-red"> *(max size 1 mb)</small></th>
                                                        <th>Upload KYC<small class="portal-text-red"> *(max size 1 mb)</small></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="portal-w-2">1</td>
                                                        <td class="portal-w-18"><input class="form-control portal-w-100" type="text" maxlength="250" placeholder="Enter Name" name="partner_name[]"></td>
                                                        <td class="portal-w-13"><input class="form-control partner-contact-input portal-w-100" type="text" placeholder="Contact No" name="partner_contactNumber[]" pattern="[6789][0-9]{9}"></td>
                                                        <td class="portal-w-18">
    <input class="form-control partner-email portal-w-100" type="email" placeholder="Email-Id" name="partner_email[]">
</td>
<td class="portal-w-13">
    <input class="form-control partner-pan @error('partner_pan.0') is-invalid @enderror portal-w-100" type="text" maxlength="10" placeholder="Pan No." pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" name="partner_pan[]">
    @error('partner_pan.0')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</td>

                                                        <td class="portal-w-10"><input class="form-control portal-w-100" type="text" placeholder="LinkedIn URL" name="partner_linkedIn[]"></td>
                                                        <td class="portal-w-13"><input type="file" name="partner_cv[]" id="partner_cv[]" class="form-control portal-h-43" accept="application/pdf" /></td>
                                                        <td class="portal-w-13"><input type="file" name="partner_kyc[]" id="partner_kyc[]" class="form-control portal-h-43" accept="application/pdf" /></td>
                                                        <td class="portal-w-0"></td>
                                                    </tr>







                                                </tbody>
                                            </table>
                                            <hr>
                                        </div>
                                    </div>

                                    <div class="row portal-text-left">
                                        <div class="col-md-12">
                                            <h4><small>Co-founder/Director/Promoter - 2</small><small class="portal-text-red">*</small></h4>
                                        </div>
                                    </div>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12">
                                            <table class="table table-hover table-white" id="tableEstimate">
                                                <tbody>
                                                    <tr>
                                                        <td class="portal-w-2">2</td>
                                                        <td class="portal-w-18"><input class="form-control portal-w-100" type="text" maxlength="250" placeholder="Enter Name" name="partner_name[]"></td>
                                                        <td class="portal-w-13"><input class="form-control partner-contact-input portal-w-100" type="text" placeholder="Contact No" name="partner_contactNumber[]" pattern="[6789][0-9]{9}"></td>
                                                        <td class="portal-w-18"><input class="form-control unit_price portal-w-100" type="email" placeholder="Email-Id" name="partner_email[]"></td>
                                                        <td class="portal-w-13"><input class="form-control @error('partner_pan.1') is-invalid @enderror portal-w-100" type="text" maxlength="10" placeholder="Pan No." name="partner_pan[]"></td>
                                                        @error('partner_pan.1')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                        @enderror
                                                        <td class="portal-w-10"><input class="form-control qty portal-w-100" type="text" placeholder="LinkedIn URL" name="partner_linkedIn[]"></td>
                                                        <td class="portal-w-13"><input type="file" name="partner_cv[]" id="partner_cv[]" class="form-control portal-h-43" accept="application/pdf" /></td>
                                                        <td class="portal-w-13"><input type="file" name="partner_kyc[]" id="partner_kyc[]" class="form-control portal-h-43" accept="application/pdf" /></td>
                                                        <td class="portal-w-8"><a href="javascript:void(0)" class="text-success font-18" title="Add" id="addBtn"><i class="fa fa-plus"></i></a></td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <hr>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <label><b>Website URL:</b></small></label>
                                            <input name="website_link" value="{{ old('website_link') }}" class="form-control" id="" maxlength="450" rows="1">
                                        </div>
                                    </div>

                                    <div class="step-actions">
                                        <button type="button" class="btn btn-outline-secondary prev-step"><i class="fa fa-arrow-left mr-1"></i> Previous</button>
                                        <button type="button" class="btn btn-primary next-step">Next <i class="fa fa-arrow-right ml-1"></i></button>
                                    </div>
                                    </div>

                                    <div class="form-step" data-step="2">
                                        <div class="step-heading">
                                            <h3>Business &amp; Funding</h3>
                                            <p>Describe the problem, solution, business potential and funding raised.</p>
                                        </div>
                                    <hr>
                                    <div class="row">
                                        <div class="text">
                                            <h3><small>Please provide an abstract of the entire project, including:</small></h3>
                                        </div>
                                        <!-- </div> -->
                                    </div>
                                    <hr>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <label>Problem statement in one line<small class="portal-text-red"> *</small><br><small>Hint: (e.g., "Uber: Waiting time for cabs is too long")</small></label>
                                            <textarea name="problem_headline" class="form-control" maxlength="450" rows="1">{{ old('problem_headline') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <!--                                                 <label>Please describe how your proposed solution addresses the stated problem.<small class="portal-text-red"> *(Max Char : 3000)</small></label>
 --> <label>Proposed Solution<small class="portal-text-red"> *(Max Char : 3000)</small></label>
                                            <textarea name="solution_description" class="form-control" id="" maxlength="3000" rows="2">{{ old('solution_description') }}</textarea>

                                        </div>
                                    </div>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <!--                                                 <label>Provide a succinct description of your company's vision and the extent of customer engagement, supported by relevant data from market research and insights gained from customer interviews (2-3 lines). <small class="portal-text-red"> *(Max Char : 1500)</small></label>
 -->
                                            <label>Vision Statement: (2-3 lines). <small class="portal-text-red"> *(Max Char : 1500)</small></label>

                                            <textarea name="company_vision" class="form-control" id="" maxlength="1500" rows="2">{{ old('company_vision') }}</textarea>

                                        </div>
                                    </div>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <!--                                                 <label>Explai n your business model, including details about your target customers, pricing strategy, and expected pricing levels in 1-2 lines.<small class="portal-text-red"> *(Max Char : 1500)</small></label> -->
                                            <label>
                                                Business model - who will pay, why will they pay and how much will they pay? (1-2 lines)<small class="portal-text-red"> *(Max Char : 1500)</small></label>
                                            <textarea name="business_model" class="form-control" id="" maxlength="1500" rows="2">{{ old('business_model') }}</textarea>

                                        </div>
                                    </div>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <!--                                                 <label>Describe any intellectual property involved and provide the current patent filing status in 1 line.<small class="portal-text-red"> *</small></label>
 --> <label>Intellectual Property and Patent Status: (1 line)<small class="portal-text-red"> *</small></label>
                                            <textarea name="intellectual_property" class="form-control" id="" maxlength="500" rows="1">{{ old('intellectual_property') }}</textarea>

                                        </div>
                                    </div>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <!--                                                 <label>Describe the business's potential for scalability in 1 line.<small class="portal-text-red">*</small></label>
 --> <label>Scaling potential of the business (1 line)<small class="portal-text-red">*</small></label>
                                            <textarea name="business_potential" class="form-control" id="" maxlength="500" rows="1">{{ old('business_potential') }}</textarea>

                                        </div>
                                    </div>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <!--                                                 <label>Specify the industry and its sub-category in which the company operates.<small class="portal-text-red"> *</small></label>
 --> <label>Specify the industry and its sub-category in which the company operates:<small class="portal-text-red"> *</small></label>
                                            <textarea name="company_sectors" class="form-control" id="" maxlength="500" rows="1">{{ old('company_sectors') }}</textarea>

                                        </div>
                                    </div>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <!--                                                 <label>Please share any investment interests your company has and any notable awards or recognitions received. This could include similar companies' fundraising history and any significant national or international awards with relevant details in one or two sentences.<small class="portal-text-red">*(Max Char : 1500)</small></label>
 --> <label>Investment Interests and Awards:<small class="portal-text-red">*(Max Char : 1500)</small></label>
                                            <textarea name="investment_interest" class="form-control" id="" maxlength="1500" rows="2">{{ old('investment_interest') }}</textarea>

                                        </div>
                                    </div>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <!--  <label>What exit strategy do you propose to offer us after successful fundraising?<small class="portal-text-red">*(Max Char : 3000)</small></label> -->
                                            <label>How will you offer an exit to us ?<small class="portal-text-red">*(Max Char : 3000)</small></label>
                                            <textarea name="exit_offer" class="form-control" id="" maxlength="3000" rows="2">{{ old('exit_offer') }}</textarea>

                                        </div>
                                    </div>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <!-- <label>Why is your team well-suited to execute this project? Please highlight relevant education, experience, diversity, and other qualifications in 2 to 3 sentences.<small class="portal-text-red">*(Max Char : 1500)</small></label> -->
                                            <label>Why is your team well-suited to execute this project? (2 to 3 sentences)<small class="portal-text-red">*(Max Char : 1500)</small></label>
                                            <textarea name="suitable_reason" class="form-control" id="" maxlength="1500" rows="2">{{ old('suitable_reason') }}</textarea>

                                        </div>
                                    </div>
                                    <div id="container">
                                        <fieldset class="border p-2">
                                            <legend class="w-auto">Funds Raised Till Date * INR (in lakhs)</legend>
                                            <div class="row portal-text-left">
                                                <div class="col-md-12">
                                                    <table class="table table-hover table-white" id="fund_raise_table">
                                                        <tbody>
                                                            <tr>
                                                                <td colspan="3"><label for="source">Source:</label><input class="form-control" type="text" maxlength="250" placeholder="Enter the source name" name="source[]"></td>
                                                            </tr>
                                                            <tr>
                                                                <td><label for="equity">Equity(INR):</label><input class="form-control funding-number-input portal-w-100" type="text" maxlength="10" placeholder="Please enter a number" value="0" name="equity[]"></td>
                                                                <td><label for="debt">Debt(INR):</label><input class="form-control funding-number-input portal-w-100" type="text" maxlength="10" placeholder="Please enter a number" value="0" name="debt[]"></td>
                                                                <td><label for="grant">Grant(INR):</label><input class="form-control funding-number-input portal-w-100" type="text" maxlength="10" placeholder="Please enter a number" value="0" name="grant[]"></td>
                                                            </tr>
                                                            <tr>
                                                                <!-- Specify type="button" to prevent default form submission -->
                                                                <td><button class="btn btn-success add-row-btn" id="addFundingRow" type="button">Add Row</button></td>
                                                                <td></td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>



                                    <div class="step-actions">
                                        <button type="button" class="btn btn-outline-secondary prev-step"><i class="fa fa-arrow-left mr-1"></i> Previous</button>
                                        <button type="button" class="btn btn-primary next-step">Next<i class="fa fa-arrow-right ml-1"></i></button>
                                    </div>
                                    </div>

                                    <div class="form-step" data-step="3">
                                        <div class="step-heading">
                                            <h3>Pitch &amp; Supporting Documents</h3>
                                            <p>Share your support requirements, mandatory video and application documents.</p>
                                        </div>
                                    <br>
                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <label>What support you expect from the Incubator?<small class="portal-text-red">*</small><br><small>(How can we help you to achieve your goal)</small></label>
                                            {{-- <label>Anticipating crucial backing: (2-3 lines)<small class="portal-text-red">*</small><br><small>(How can we help you to achieve your goal)</small></label> --}}
                                            <textarea name="specific_support_needed" class="form-control" id="" maxlength="1500" rows="2">{{ old('specific_support_needed') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="row portal-text-left">
                                        <div class="col-md-12 form-group">
                                            <div class="mb-2">
                                                <a href="{{ asset('assets/videos/incubation_pitch_deck_compressed.mp4') }}"
                                                   target="_blank"
                                                   rel="noopener"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fa fa-play-circle"></i> How to Record Yourself
                                                </a>
                                                <a href="{{ asset('assets/videos/incubation_pitch_deck_compressed.mp4') }}"
                                                   download="incubation_pitch_deck_compressed.mp4"
                                                   class="btn btn-sm btn-outline-primary ml-1">
                                                    <i class="fa fa-download"></i> Download Video
                                                </a>
                                            </div>
                                            <label>
                                                URL link for video<small class="portal-text-red">*</small>
                                                <small class="portal-text-red">(This video is mandatory for the evaluation of your application.)</small>
                                            </label>
                                            <textarea name="video_url_link" class="form-control" id="" maxlength="1500" rows="1">{{ old('video_url_link') }}</textarea>
                                        </div>
                                    </div>


                                    <div class="row portal-text-left">
                                       <div class="col-md-6 form-group">
    <label>
        Upload your presentation or idea pitch <small class="portal-text-red"> *</small> &nbsp;<a href="{{ url('/download-pitchdeck') }}"
   class="btn btn-sm btn-outline-primary">
   <i class="fa fa-download"></i> Download Sample Pitch Deck Template
</a>

<br>
        <small>(Accepted formats: PDF | File size limit: 5MB)</small>
    </label>
    <input type="file" name="presentation_file" class="form-control" id="presentation" accept="application/pdf" />

    <!-- Download Sample Pitch Deck Link -->
    <div class="mt-2">

    </div>
</div>


                                        <div class="col-md-6 form-group">
                                            <label>
                                                Upload  DPIIT certificate<small class="portal-text-red">*</small><br>
                                                <small>(Accepted formats: PDF File size limit: 3MB)</small>
                                            </label>
                                            <input type="file" name="info_file" class="form-control" id="infoFile" accept="application/pdf"/>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="step-actions">
                                                <button type="button" class="btn btn-outline-secondary prev-step"><i class="fa fa-arrow-left mr-1"></i> Previous</button>
                                                <button type="submit" name="submit" id="submit" class="btn btn-primary">Submit Application <i class="fa fa-check ml-1"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
            </div>
            <!-- [ Main Content ] end -->
            </form>
        </div>
        </div>
    </div>
</div>


<!-- /Page Wrapper -->
</div>


@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="{{ URL::to('assets/js/sweet.js') }}"></script>
<script src="{{ asset('assets/js/siic-portal.js') }}?v={{ filemtime(public_path('assets/js/siic-portal.js')) }}"></script>
@endsection
