@extends('layouts.master')
@section('style')
<link rel="stylesheet" href="{{ asset('assets/css/centralised-startups.css') }}?v={{ file_exists(public_path('assets/css/centralised-startups.css')) ? filemtime(public_path('assets/css/centralised-startups.css')) : '1' }}">
@endsection
@section('content')
@include('incubation.modal')

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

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
    .hover-highlight:hover {
        text-decoration: underline;
        color: #0a58ca !important;
        /* Slightly darker blue on hover */
        cursor: pointer;
    }

    .launch-application-modal:hover i {
        color: #0a58ca;
    }
</style>

<style>
    .come-from-modal.right .modal-dialog {
        position: fixed;
        margin: 0;
        top: 0;
        right: -50%;
        width: 50vw;
        max-width: none;
        height: 100%;
        transform: translate3d(0, 0, 0);
        transition: right 0.4s ease-out, opacity 0.3s ease-in-out;
    }

    .come-from-modal.right.fade.show .modal-dialog {
        right: 0;
    }

    .come-from-modal.right .modal-content {
        height: 100%;
        overflow-y: auto;
        border-radius: 0;
    }

    .come-from-modal.right .modal-body {
        padding: 15px 15px 80px;
    }

    /* Optional: hide Bootstrap modal backdrop if you want full view */
    .modal-backdrop {
        opacity: 0.2;
    }
</style>
<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid centralised-startups-page">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Incubated Startups <span id="year"></span></h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Incubation</li>
                    </ul>
                </div>
                <div class="col-auto float-right ml-auto">
                    <a href="{{ route('centralised.startups.export', [], false) }}" class="btn add-btn centralised-import-btn">
                        <i class="la la-file-download" aria-hidden="true"></i> All Startup Import
                    </a>
                </div>
            </div>
        </div>


        @php
        $i=1;
        $agreementDate=null;
        $expiry_date=null;
        $color=null;
        @endphp

        <!-- /Leave Statistics -->
        {{-- message --}}
        {!! Toastr::message() !!}
        <input type="hidden" id="all_departments" value="{{ implode(',', $allDepartments) }}">

        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive centralised-table-shell">
                    <table class="table table-striped custom-table mb-0" id="incubationDatatable">
                        <thead>
                            <tr>
                                <th>#</th>
                              @if(in_array('Incubation Manager', $userRoles))
<th>Actions</th>
@endif
                                <th>Reference</th>
                                <th>Name of the startup</th>
                                <th>Vertical</th>
                                <!--                                 <th>Date Of Incorporation</th>
 -->
                                <th>Mode of incubation</th>
                                <!--                                 <th>Share Transfer Status</th>
 -->
                                <th>Agreement Date</th>
                                <th>Expiry Date</th>
                                <th>Program Name</th>
                            </tr>
                        </thead>
                        @foreach ($centralised_startups as $items)

                        @php
                        $getAgreementDetails = getAgreementDates($items->id);


                        $document = getDocumentById($items->id);
                        $pitchDeck = $document->first();

                        // Generate a random key from the pitch deck file name
                        $key = hash('sha256', basename($pitchDeck->pitch_deck)); // Generates a 64-character hash from the filename
                        $iv = '1234567890abcdef'; // You can still use a static IV or generate it randomly

                        // Encrypt the pitch deck file name
                        $encryptedFileName = customEncrypt(basename($pitchDeck->pitch_deck), $key, $iv);

                        $agreementDate = $getAgreementDetails?->start_date ?? null;
                        $expiry_date = $getAgreementDetails?->end_date ?? null;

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
                            $color='yellow' ;
                            $textColor='black' ;
                            } elseif ($diffInDays> 0 && $diffInDays <= 10) {
                                // Expiry date is within the next 10 days
                                $color='red' ;
                                $textColor='white' ;
                                } elseif ($diffInDays <=0) {
                                // Expiry date has passed
                                $color='red' ;
                                $textColor='white' ;
                                }

                                } else {
                                // No expiry date provided
                                $color='gray' ;
                                $textColor='white' ;
                                }

                                $agreementDate=!empty($agreementDate) ? \Carbon\Carbon::parse($agreementDate)->format('d M Y') : 'NA';

                                $formattedDate = !empty($expiry_date) ? \Carbon\Carbon::parse($expiry_date)->format('d M Y') : 'NA';

                                @endphp

                                <tr>
                                    <td class="id">{{ $i }}</td>
                                    @if(in_array('Incubation Manager', $userRoles) )
                                    <td class="text-right">
                                        <div class="dropdown">
                                            <a class="btn btn-white btn-sm btn-rounded dropdown-toggle" href="#"
                                                data-toggle="dropdown" aria-expanded="false">
                                                <i class="fa fa-dot-circle-o text-purple"></i> Actions
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-right">
                                                <a class="dropdown-item switch_vertical" data-toggle="modal"
                                                    data-id="{{ $items->id }}" data-ref-no="{{ $items->incubation_ref_no }}"
                                                    data-application-id="{{ $items->id }}"
                                                    data-all-departments="{{ implode(',', $allDepartments) }}" data-target="#switch_vertical">
                                                    <i class="fa fa-toggle-on" style="color:black;"></i> Switch Vertical
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    @endif
                                    <td class="centralised-reference">
                                        <a href="{{ url('form/incubation/' . $items->id) }}">
                                            {{ $items->incubation_ref_no }}
                                        </a>
                                    </td>
                                    <td class="centralised-startup-name"> <a class="dropdown launch-application-modal"
                                            data-toggle="modal"
                                            data-target="#launch-application-modal"
                                            data-ref-no="{{ $items->incubation_ref_no }}"
                                            data-application-id="{{ $items->id }}"
                                            data-presentation-file="{{ $encryptedFileName }}" data-pitchdeck="{{ basename($pitchDeck->pitch_deck) }}"
                                            style="display: inline-block; font-weight: 500; color: #0056b3; text-decoration: none; transition: all 0.2s ease-in-out;">
                                            <span class="hover-highlight">{{ $items->startup_name }}</span>
                                        </a></td>
                                    <td class="centralised-domain">{{ isset($items->domain) ? $items->domain : 'NA'}}</td>
                                    <!--                             <td>{{ isset($items->date_of_incorporate) ? $items->date_of_incorporate : 'NA' }}</td>
 -->
                                    <td><span class="centralised-value-pill {{ empty($items->mode_of_incubation) ? 'is-muted' : '' }}">{{ isset($items->mode_of_incubation) ? $items->mode_of_incubation :  'NA'}}</span></td>
                                    <!--                             <td>{{ !empty($items->status_of_revenue_share) ? $items->status_of_revenue_share : 'NA' }}</td>
 -->
                                    <td>{{ !empty($agreementDate) ? $agreementDate : 'NA' }}</td>

                                    <td>
                                        <span class="centralised-expiry-pill expiry-{{ $color }}">
                                            {{ !empty($formattedDate) ? $formattedDate : 'NA' }}
                                        </span>

                                    </td>
                                    <td>{{ $items->iitk_alumni === 'FEP' ? $items->iitk_alumni : $items->program_name }}</td>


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
<script>
    var userRoles = @json($userRoles);

    $(document).ready(function() {
        function setModalFields(button) {
            var refNo = $(button).data('ref-no');
            var appId = $(button).data('application-id');
            var targetModal = $(button).data('target');

            var feedbackJson = $(button).data('application-feedback');
            var feedbackData = feedbackJson ? JSON.parse(feedbackJson) : {};

            $(targetModal).find('.modal_ref_no').val(refNo);
            $(targetModal).find('.application_id').val(appId);
            var allDepartments = $('#all_departments').val();
            //alert(allDepartments);
            $('#modal_all_departments').val(allDepartments);

            if (allDepartments) {
                var departmentsArray = allDepartments.split(',');

                // ⭐ FIX: Remove old options first
                $('#vertical_name, #vertical_name1')
                    .empty()
                    .append('<option value="">Select Vertical</option>');

                $.each(departmentsArray, function(_, value) {
                    $('#vertical_name, #vertical_name1').append($('<option>', {
                        value: value.trim(),
                        text: value.trim()
                    }));
                });
            }


            $.each(feedbackData, function(key, value) {
                if (key.startsWith('feedback') || key === 'comment') {
                    var inputName = key === 'comment' ? 'comment' : 'rating' + key.replace('feedback', '');
                    $(targetModal).find('input[name="' + inputName + '"]').val(value);
                }
            });
        }

        $('.dropdown-item').click(function() {
            //  alert("kjeflkefie iwjeiw");
            setModalFields(this);
        });

        $('#assign_vertical_form').submit(function() {
            $('#assign_vertical_save').attr('disabled', true);
        });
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
<script>
    var userRoles = @json($userRoles);
    $(document).ready(function() {
        // Function to handle the setting of modal fields
        function setModalFields1(button) {
            var refNo = $(button).data('ref-no');
            var appId = $(button).data('application-id');
            var equity_revenue_sharing = $(button).data('equity_revenue_sharing');
            var targetModal = $(button).data('target');
            // alert('-----------'+targetModal);
            // Retrieve and parse the feedback JSON
            var feedbackJson = $(button).data('application-feedback');
            var feedbackData = feedbackJson ? JSON.parse(feedbackJson) : {};
            // Set the refNo and appId in the hidden input fields in the target modal
            $(targetModal).find('.modal_ref_no').val(refNo);
            $(targetModal).find('.application_id').val(appId);
            var presentationFileName = $(button).data('presentation-file');
            var pitchdeck = $(button).data('pitchdeck');
            var ajaxUrl = window.location.origin + '{{ route('viewForCompanyDetails', [], false) }}';

            // Log the initial URL for debugging purposes
            console.log('Initial URL:', presentationFileName);
            console.log('Initial URL:', ajaxUrl);

            // Ensure the URL uses HTTPS if the current page is loaded over HTTPS
            if (window.location.protocol === 'https:' && ajaxUrl.startsWith('http:')) {
                ajaxUrl = ajaxUrl.replace('http:', 'https:');
            }

            $.ajax({
                /* url: '{{ route("viewForEditCompanyProfile") }}', */
                url: ajaxUrl, // Use the dynamically constructed URL with the correct protocol
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    refNo: refNo,
                    applicationId: appId,
                    modalName: targetModal,
                    presentation_file_name: presentationFileName,
                    pitchdeck: pitchdeck,
                },
                success: function(response) {

                    $(targetModal).find('.modal_ref_no').val(refNo);
                    $(targetModal).find('.application_id').val(appId);

                    if (targetModal === '#launch-application-modal') {
                        // 🔒 Fix mixed content URLs
                        if (window.location.protocol === 'https:' && response.pitch_deck && response.pitch_deck.startsWith('http:')) {
                            response.pitch_deck = response.pitch_deck.replace('http:', 'https:');
                        }

                        if (window.location.protocol === 'https:' && response.iec_mom && response.iec_mom.startsWith('http:')) {
                            response.iec_mom = response.iec_mom.replace('http:', 'https:');
                        }
                        // MoM
                        if (response.iec_mom) {
                            resetPDF();
                            $('#pdf-error').hide().text('');
                            $('#pdf-viewer').show();
                            loadPDF(response.iec_mom);
                        } else {
                            resetPDF();
                            $('#pdf-viewer').hide();
                            $('#pdf-error').show().text('No Minutes of Meeting PDF uploaded.');
                        }

                        // Pitch Deck
                        if (response.pitch_deck) {
                            resetPitchDeck();
                            $('#pitchdeck-error').hide().text('');
                            $('#pitchdeck-viewer').show();
                            loadPitchDeck(response.pitch_deck);
                        } else {
                            resetPitchDeck();
                            $('#pitchdeck-viewer').hide();
                            $('#pitchdeck-error').show().text('No Pitch Deck uploaded.');
                        }



                        $(targetModal).find('#startup_id').text(response.startup_id);
                        $(targetModal).find('#startupname').text(response.startup_name);
                        $(targetModal).find('#applicantType').text(response.applicant_type);
                        var logoPath = response.company_logo;

                        // Fallback if logo is missing or null
                        if (!logoPath || logoPath.trim() === '') {
                            logoPath = '{{ asset("assets/images/default-entity.png") }}';
                        } else {
                            logoPath = '{{ url("storage/uploads/incubationApplication/incubation_documents") }}/' + logoPath.split('/').pop();
                        }

                        // Set image src
                        $(targetModal).find('#company_logo').attr('src', logoPath);
                        $(targetModal).find('#description').text(response.description);

                        if (response.cofounders && Array.isArray(response.cofounders)) {
                            let teamMembersHtml = '';
                            let teamCVsHtml = '';

                            response.cofounders.forEach(cofounder => {
                                const name = cofounder.name ?? '';
                                const position = cofounder.position ?? '';
                                const cv = cofounder.cv ?? '';
                                const kyc = cofounder.kyc ?? '';

                                // Team Members display
                                if (name) {
                                    teamMembersHtml += `<span>${name}`;
                                    if (position) teamMembersHtml += ` – ${position}`;
                                    teamMembersHtml += `</span><br>`;
                                }

                                // CV and KYC display
                                let cvLinks = '';
                                if (cv) {
                                    const cvUrl = `{{ route('viewDocuments', ['filename' => '__CV__']) }}`.replace('__CV__', cv);
                                    cvLinks += `<a href="${cvUrl}" class="btn btn-outline-secondary btn-sm mr-2 view-file" 
                        data-file-url="${cvUrl}" target="_blank">
                        <i class="fas fa-file-alt mr-1"></i> CV (${name})
                    </a>`;
                                }

                                if (kyc) {
                                    const kycUrl = `{{ route('viewDocuments', ['filename' => '__KYC__']) }}`.replace('__KYC__', kyc);
                                    cvLinks += `<a href="${kycUrl}" class="btn btn-outline-secondary btn-sm mr-2 view-file" 
                        data-file-url="${kycUrl}" target="_blank">
                        <i class="fas fa-id-card mr-1"></i> KYC (${name})
                    </a>`;
                                }

                                teamCVsHtml += cvLinks + '<br>';
                            });

                            $(targetModal).find('#team-members-cell').html(teamMembersHtml || '<i>No team members available</i>');
                            $(targetModal).find('#team-cvs-cell').html(teamCVsHtml || '<i>No documents available</i>');
                        } else {
                            $(targetModal).find('#team-members-cell').html('<i>No team members available</i>');
                            $(targetModal).find('#team-cvs-cell').html('<i>No documents available</i>');
                        }



                        if (response.website) {
                            const linkHtml = `<a href="${response.website}" target="_blank">${response.website}</a>`;
                            $(targetModal).find('#websiteLink').html(linkHtml);
                        } else {
                            $(targetModal).find('#websiteLink').html('<i>Not provided</i>');
                        }

                        $(targetModal).find('#domain').text(response.domain);
                        $(targetModal).find('#registered_office_address').text(response.registered_office_address);
                        $(targetModal).find('#employment_permanent').text(response.employment_permanent);
                        $(targetModal).find('#employment_contractual').text(response.employment_contractual);
                        $(targetModal).find('#startup_stage').text(response.startup_stage_name || 'N/A');
                        $(targetModal).find('#product_stage').text(response.product_stage_name || 'N/A');
                        console.log("Revenue Response: ", response.revenue);
                        if (response.revenue && response.revenue.length > 0) {
                            let html = '';
                            response.revenue.forEach(function(rev) {
                                html += `
            <tr>
                <td>${rev.financial_year ?? 'N/A'}</td>
                <td>${rev.total_revenue ?? 'N/A'}</td>
                <td>${rev.turnover ?? 'N/A'}</td>
                <td>${rev.netprofit ?? 'N/A'}</td>
                <td>${rev.percentage_of_revenue_share ?? 'N/A'}</td>
            </tr>`;
                            });
                            $(targetModal).find('#revenueData').html(html);
                        } else {
                            $(targetModal).find('#revenueData').html('<tr><td colspan="5">No revenue data available.</td></tr>');
                        }
                        console.log("Funding Details: ", response.fundings);

                        if (response.fundings && response.fundings.length > 0) {
                            let fundHTML = '';
                            response.fundings.forEach(function(fund) {
                                let fundTypes = [];
                                if (fund.equity) fundTypes.push('Equity');
                                if (fund.debt) fundTypes.push('Debt');
                                if (fund.fund_grant) fundTypes.push('Grant');
                                if (fund.csr) fundTypes.push('CSR');

                                let totalAmount =
                                    (parseFloat(fund.equity || 0) +
                                        parseFloat(fund.debt || 0) +
                                        parseFloat(fund.fund_grant || 0) +
                                        parseFloat(fund.csr || 0));

                                fundHTML += `
            <tr>
                <td>${fund.source || 'N/A'}</td>
                <td>${fundTypes.join(', ') || 'N/A'}</td>
                <td>₹${totalAmount.toLocaleString('en-IN')}</td>
                <td>${fund.year ? '01-Jan-' + fund.year : 'N/A'}</td>
            </tr>`;
                            });
                            $(targetModal).find('#fundingData').html(fundHTML);
                        } else {
                            $(targetModal).find('#fundingData').html('<tr><td colspan="4">No funding data available.</td></tr>');
                        }

                        if (response.patent) {
                            const patent = response.patent;
                            let patentHtml = `
        <tr>
            <th>Patent Filed or Granted?</th>
            <td>${patent.patent_number ? 'Yes' : 'No'}</td>
        </tr>
        <tr>
            <th>Title of the Patent</th>
            <td>${patent.patent_title ?? 'N/A'}</td>
        </tr>
        <tr>
            <th>Patent Number</th>
            <td>${patent.patent_number ?? 'N/A'}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>${patent.publication_number ? 'Published' : 'Filed'}</td>
        </tr>
    `;
                            $(targetModal).find('#patentSection tbody').html(patentHtml);
                        } else {
                            $(targetModal).find('#patentSection tbody').html('<tr><td colspan="2">No patent details available.</td></tr>');
                        }

                        const criteria = {
                            1: {
                                label: 'Market Demographics',
                                description: 'Is there market size and demographic analysis?'
                            },
                            2: {
                                label: 'Concept Maturity',
                                description: 'Can the concept be realized into a product?'
                            },
                            3: {
                                label: 'Product Maturity',
                                description: 'Is the product functionally feasible?'
                            },
                            4: {
                                label: 'Novelty',
                                description: 'Is the idea/concept new and unique?'
                            },
                            5: {
                                label: 'Competition Validation',
                                description: 'Is the product’s market competitiveness validated?'
                            },
                            6: {
                                label: 'Patent Strategy',
                                description: 'Is there a strategy to handle patents?'
                            },
                            7: {
                                label: 'Competitor Response',
                                description: 'Is there evaluation of competitors?'
                            },
                            8: {
                                label: 'Technology Expertise',
                                description: 'Is there a capable technical team?'
                            },
                            9: {
                                label: 'Profitability',
                                description: 'Is profitability demonstrated?'
                            },
                            10: {
                                label: 'Scalability',
                                description: 'Are there plans for future growth?'
                            }
                        };

                        // Clear previous data
                        $('#vh_feedbacks').html('');
                        $('#pm_feedbacks').html('');

                        // Helper function
                        function getStarsHtml(score) {
                            if (score == null) return '☆☆☆☆☆';
                            const rounded = Math.round(score / 2);
                            return '★'.repeat(rounded) + '☆'.repeat(5 - rounded);
                        }

                        // Clear existing feedbacks
                        $('#vh_feedbacks').empty();
                        $('#pm_feedbacks').empty();
                        $('#vh_name').text('N/A');
                        $('#pm_name').text('N/A');

                        // === Portfolio Manager Ratings (Role 2) ===
                        if (response.ratings && response.ratings[3]) {
                            const pm = response.ratings[3]; // Correct role 2
                            $('#pm_name').text(pm.name || 'N/A');

                            pm.feedbacks.forEach((rating, index) => {
                                const crit = criteria[index + 1];
                                const stars = getStarsHtml(rating);

                                const html = `
            <div class="border p-2 mb-3 rounded">
                <strong>${crit.label}:</strong> <span class="text-danger">*</span>
                <div class="text-muted">${crit.description}</div>
                <div class="mt-1">
                    <span class="text-warning" style="font-size: 1.1rem;">${stars}</span>
                    <span class="ml-2">(${rating ?? 0}/10)</span>
                </div>
                <div class="text-muted mt-1"><em>${pm.comment ?? '—'}</em></div>
            </div>
        `;
                                $('#pm_feedbacks').append(html);
                            });
                        } else {
                            $('#pm_feedbacks').html('<div class="text-muted">No feedback available.</div>');
                        }

                        // === Vertical Head Ratings (Role 3) ===
                        if (response.ratings && response.ratings[2]) {
                            const vh = response.ratings[2]; // Correct role 3
                            $('#vh_name').text(vh.name || 'N/A');

                            vh.feedbacks.forEach((rating, index) => {
                                const crit = criteria[index + 1];
                                const stars = getStarsHtml(rating);

                                const html = `
            <div class="border p-2 mb-3 rounded">
                <strong>${crit.label}:</strong> <span class="text-danger">*</span>
                <div class="text-muted">${crit.description}</div>
                <div class="mt-1">
                    <span class="text-warning" style="font-size: 1.1rem;">${stars}</span>
                    <span class="ml-2">(${rating ?? 0}/10)</span>
                </div>
                <div class="text-muted mt-1"><em>${vh.comment ?? '—'}</em></div>
            </div>
        `;
                                $('#vh_feedbacks').append(html);
                            });
                        } else {
                            $('#vh_feedbacks').html('<div class="text-muted">No feedback available.</div>');
                        }

                        // Optional: Log response
                        console.log("pitch_deck:", response.pitch_deck);

                        $(targetModal).find('#companystage').val(response.stage_of_startup);
                        $(targetModal).find('#contactNumber').val(response.mobile_number);
                        $(targetModal).find('#cin').val(response.cin);
                        $(targetModal).find('#dpiit').val(response.dpiit);
                        $(targetModal).find('#companyPan').val(response.company_pan);
                        $(targetModal).find('#womenPromoter').val(response.women_promoter);
                        $(targetModal).find('#iitkAlumni').val(response.iitk_alumni);
                        $(targetModal).find('#misLink').val(response.mis_link);
                        $(targetModal).find('#modeOfIncubation').val(response.mode_of_incubation);
                        $(targetModal).find('#agreementDate').val(response.agreement_date);
                        $(targetModal).find('#expiryDate').val(response.expiry_date);
                        $(targetModal).find('#dateOfIncorporation').val(response.date_of_incorporate);
                        $(targetModal).find('#companyDescription').val(response.description);
                        // Text-based insertion for the table
                        $(targetModal).find('#problem_statement_cell').text(response.problem_headline ?? 'N/A');
                        $(targetModal).find('#solution_offering_cell').text(response.solution_description ?? 'N/A');
                        $(targetModal).find('#business_model_cell').text(response.business_model ?? 'N/A');
                    }

                },
                error: function(error) {
                    console.error("Error loading modal content:", error);
                }
            });

            // Split the equity_revenue_sharing value by comma
            /*  if (userRoles.includes('Incubatees') || userRoles.includes('PIC')) {
                 var equityRevenueArray = equity_revenue_sharing.split(',');

                 $(targetModal).find('input[name="equity_value"]').val(equityRevenueArray[0].trim());
                 $(targetModal).find('input[name="revenue"]').val(equityRevenueArray[1].trim());
             } */

            // Clear the current dropdown options except the first one
            $(targetModal).find('.vertical_name').find('option:not(:first)').remove();



            // Process the feedback data
            $.each(feedbackData, function(key, value) {
                if (key.startsWith('feedback') || key === 'comment') {
                    // Assuming you have inputs with names like 'rating1', 'rating2', etc.
                    var inputName = key === 'comment' ? 'comment' : 'rating' + key.replace('feedback', '');
                    $(targetModal).find('input[name="' + inputName + '"]').val(value);
                }
            });
            // Populate the dropdown with the allDepartments values
            /*    var allDepartments = $('#all_departments').val();
            $('#modal_all_departments').val(allDepartments);
alert(allDepartments);
            if (allDepartments) {
                var departmentsArray = allDepartments.split(',');
                $.each(departmentsArray, function (_, value) {
                    $('#vertical_name, #vertical_name1').append($('<option>', {
                        value: value.trim(),
                        text: value.trim()
                    }));
                });
            } */
        }

        // Event listener for dropdown items
        $('.dropdown').click(function() {
            setModalFields1(this);
        });

        $('#assign_vertical_form').submit(function() {
            $('#assign_vertical_save').attr('disabled', true);
        });
    });
</script>
@endsection
