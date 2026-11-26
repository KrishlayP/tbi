

<!-- satisfied with document Modal -->
<div class="modal custom-modal fade" id="satisfied_prgm" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="form-header">
                    <h3>Verified Documents</h3>
                    <p>Are you satisfied with uploaded documents?</p>
                </div>
                <div class="modal-btn delete-action">
                    <form action="{{ route('form/satisfied/prgm') }}" id="satisfied_form" method="POST">
                        @csrf
                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">
                        <div class="row">
                            <div class="col-6">
                                <button type="submit" id="satisfied_submit" class="btn btn-primary continue-btn submit-btn">Satisfied</button>
                            </div>
                            <div class="col-6">
                                <a href="javascript:void(0);" data-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
                            </div>
                        </div>
                    </form>
                    <script>
                        document.getElementById('satisfied_form').addEventListener('submit', function(event) {

                            document.getElementById('satisfied_submit').setAttribute('disabled', 'true');
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /satisfied with document Modal -->
<!-- Final Approval - Upload Incubation Certificate Modal -->
<div id="incbncertificate" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="incbncertificateLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="form-header">
                <h3>Approve Application</h3>
                <p>Are you sure want to approve this incubation application?</p>
            </div>

            <form id="uploadIncubationCertificateForm" method="POST" action="{{ route('upload.incubation.certificate') }}" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">


                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="application_id" name="application_id">

                    <!--  <div class="form-group">
            <label for="certificate_file">Select Certificate (PDF/Image)</label>
            <input type="file" class="form-control" name="certificate_file" id="certificate_file" accept=".pdf,.jpg,.jpeg,.png" required>
          </div> -->
                    <div class="row">
                        <div class="col-6">
                            <button type="submit" class="btn btn-primary continue-btn submit-btn">Approve</button>
                        </div>
                        <div class="col-6">
                            <a href="javascript:void(0);" data-dismiss="modal" id="approve_submit" class="btn btn-primary cancel-btn">Cancel</a>
                        </div>
                    </div>
                </div>

                <!--  <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Upload</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        </div> -->

            </form>

        </div>
    </div>
</div>
<!-----------------------------equity_sharing Modal ----------------------------------------------------------------->

<div class="modal custom-modal fade" id="program_equity_sharing" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="container-fluid">
                    <form action="{{ route('form/program_equity_sharing') }}" id="override_equity" method="POST">
                        @csrf
                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">
                        <input type="hidden" class="equity_sharing" name="equity">
                        <input type="hidden" id="equity_revenue_sharing_action" name="equity_revenue_sharing_action">

                        @if(in_array('PIC', $userRoles))
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Equity Sharing:<small style="color: red;">*</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="equity_value" min="1" max="10" class="form-control">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Revenue Sharing:<small style="color: red;">*</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="revenue" min="1" max="10" class="form-control">
                            </div>
                        </div>

                        @elseif(in_array('Incubatees', $userRoles))
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Equity Sharing:<small style="color: red;">*</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="equity_value" min="1" max="10" class="form-control" readonly>
                            </div>
                        </div>
                        <!-- <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Revenue Sharing:<small style="color: red;">*</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="revenue" min="1" max="10" class="form-control" readonly>
                            </div>
                        </div> -->
                        <div class="form-group row" id="rejection_reason_group" style="display: none;">
                            <label class="col-sm-4 col-form-label">Reason for Rejection:<small style="color: red;"> *</small></label>
                            <div class="col-sm-8">
                                <textarea name="reason_for_rejection" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        @endif

                        <div class="modal-footer">
                            @if(in_array('PIC', $userRoles))
                            <button type="submit" style="width: 100%;" class="btn btn-primary" name="equity" value="submit">Submit</button>
                            @elseif(in_array('Incubatees', $userRoles))
                            <button type="button" class="btn btn-danger" id="reject-btn">Reject</button>
                            <button type="submit" class="btn btn-success" name="action" value="approve">Accept</button>
                            @endif
                        </div>
                        <!-- Hidden submit button for reject after reason -->
                        <button type="submit" id="final-reject-submit" name="action" value="reject" style="display: none;"></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const reasonGroup = document.getElementById('rejection_reason_group');
        const rejectBtn = document.getElementById('reject-btn');
        const finalRejectSubmit = document.getElementById('final-reject-submit');
        const form = document.getElementById('override_equity');

        // Reject button logic
        rejectBtn?.addEventListener('click', function() {
            document.getElementById('equity_revenue_sharing_action').value = 'reject';

            if (reasonGroup.style.display === 'none') {
                reasonGroup.style.display = 'flex';
                rejectBtn.textContent = 'Submit Rejection';
            } else {
                // Check for reason input
                const reason = document.querySelector('textarea[name="reason_for_rejection"]').value.trim();
                if (!reason) {
                    alert("Please provide a reason for rejection.");
                    return;
                }
                finalRejectSubmit.click(); // trigger hidden submit button
            }
        });

        // Accept button logic
        form.addEventListener('submit', function(e) {
            const action = document.getElementById('equity_revenue_sharing_action').value;

            // Fill values from hidden equity string
            const equityInput = document.querySelector('.equity_sharing')?.value || '';
            const [equityVal, revenueVal] = equityInput.split(',').map(item => item.trim());

            const equityField = document.querySelector('input[name="equity_value"]');
            const revenueField = document.querySelector('input[name="revenue"]');

            if (equityField && !equityField.value) equityField.value = equityVal || '';
            if (revenueField && !revenueField.value) revenueField.value = revenueVal || '';
        });
    });
</script>
<!-- --------------------------------------- -->
<!-- Review Startup Response Modal -->
<div id="rejectionModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="rejectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">

            <!-- Header (not red) -->
            <div class="modal-header">
                <h5 class="modal-title" id="rejectionModalLabel">Review Startup Response</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <input type="hidden" class="modal_ref_no" name="ref_no">
                <input type="hidden" class="application_id" name="application_id">

                <div class="form-group mb-3">
                    <label class="font-weight-bold mb-1">Current Status:</label><br>
                    <span id="current-status-badge" class="badge badge-warning text-uppercase py-2 px-3"></span>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold mb-1">Reason for Rejection:</label>
                    <div class="border rounded p-3 bg-light text-muted" id="rejection-reason-text">
                        <!-- Populated via JS -->
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold mb-1">Equity Proposed:</label>
                    <div class="border rounded p-2 bg-light text-dark" id="equity-info">--</div>
                </div>

               <!--  <div class="form-group mb-3">
                    <label class="font-weight-bold mb-1">Revenue Sharing Proposed:</label>
                    <div class="border rounded p-2 bg-light text-dark" id="revenue-info">--</div>
                </div> -->
            </div>

            <!-- Footer Buttons -->
            <div class="modal-footer">
                <form method="POST" action="{{ route('accept_response') }}">
                    @csrf
                    <!--     <input type="hidden" name="application_id" id="accept_application_id">
 -->
                    <input type="hidden" class="application_id" name="application_id">
                                    <input type="hidden" class="modal_ref_no" name="ref_no">

                    <button type="submit" class="btn btn-success">
                        <i class="fa fa-check mr-1"></i> Approve
                    </button>
                </form>

                <form method="POST" action="{{ route('reject_response') }}">
                    @csrf
                    <!-- <input type="hidden" name="application_id" id="reject_application_id"> -->
                    <input type="hidden" class="application_id" name="application_id">
                    <button type="submit" class="btn btn-danger">
                        <i class="fa fa-times mr-1"></i> Reject Again
                    </button>
                </form>

                <form method="POST" action="">
                    @csrf
                    <!-- <input type="hidden" name="application_id" id="negotiate_application_id"> -->
                    <input type="hidden" class="application_id" name="application_id">
                    <button type="submit" class="btn btn-warning" disabled>
                        <i class="fa fa-handshake mr-1"></i> Negotiate
                    </button>
                </form>

                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>


        </div>
    </div>
</div>
<!-- ----------------------------- -->
<div class="modal custom-modal fade" id="uploadprogram_mou" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Upload Agreement</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('form/uploadprogram_mou') }}" id="uploadmou_form" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="application_id" name="application_id">

                    {{-- Laravel validation errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Frontend date logic error --}}
                    <div id="date-error" class="alert alert-warning d-none mt-2">
                        Expiry Date must be greater than or equal to Agreement Date.
                    </div>

                    <div class="row mt-2">
                        <div class="col-5">
                            <label>Upload Agreement <small class="text-danger">*(max size 2 MB)</small></label>
                        </div>
                        <div class="col-7">
                            <input type="file" name="upload_mou" id="uploadMou" class="form-control" accept=".pdf" required />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-5">
                            <label for="start_date">Agreement Date <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-7">
                            <input type="date" name="start_date" id="start_date1" class="form-control" required />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-5">
                            <label for="end_date">Expiry Date</label>
                        </div>
                        <div class="col-7">
                            <input type="date" name="end_date" id="end_date1" class="form-control"  />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-5">
                            <label>Date Of Incorporation:<small class="text-danger"> *</small></label>
                        </div>
                        @php
                            $currentYear = date("Y");
                            $endYear = 1901;
                        @endphp
                        <div class="col-7">
                            <input id="year_of_incorp" name="year" type="date" class="form-control" required min="{{ $endYear }}-01-01" max="{{ $currentYear }}-12-31">
                        </div>
                    </div>

                    <div class="submit-section mt-4">
                        <button type="submit" id="uploadmou_submit" class="btn btn-primary w-100">Submit</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    //alert("Script is working!");
    const form = document.getElementById('uploadmou_form');
    const startDate = document.getElementById('start_date1');
    const endDate = document.getElementById('end_date1');
    const incorpDate = document.getElementById('year_of_incorp');
    const fileInput = document.getElementById('uploadMou');
    const dateError = document.getElementById('date-error');
    const submitBtn = document.getElementById('uploadmou_submit');

    // Prevent typing/pasting in date fields
    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.addEventListener('keydown', e => e.preventDefault());
        input.addEventListener('paste', e => e.preventDefault());
    });

    // Disable Expiry Date by default
    endDate.disabled = true;

    // Enable Expiry Date only after selecting Agreement Date
    startDate.addEventListener('change', function () {
        if (startDate.value) {
            endDate.disabled = false;
            endDate.min = startDate.value;
            endDate.value = ''; // reset previously selected date
            dateError.classList.add('d-none');
        } else {
            endDate.disabled = true;
            endDate.value = '';
        }
    });

    // File size validation
    fileInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file && file.size > 2 * 1024 * 1024) {
            alert("File size must not exceed 2 MB.");
            e.target.value = '';
        }
    });

    // Form submission validation
    form.addEventListener('submit', function (e) {
        const start = new Date(startDate.value);
        const end = new Date(endDate.value);

        dateError.classList.add('d-none');

        if (endDate.value && end < start) {
            e.preventDefault();
            dateError.classList.remove('d-none');
            return false;
        }

        submitBtn.disabled = true;
    });
});
</script>
