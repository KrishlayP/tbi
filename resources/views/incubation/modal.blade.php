<!--  Reject By portfolio (Not Applicable) Modal -->
<div id="not_applicable" class="modal custom-modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mark as Not Applicable</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-btn delete-action">
                    <form action="{{ route('form/not_applicable', ['variableName' => 'incubationManager']) }}" id="not_applicable_form" method="POST">

                        @csrf

                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">
                        <div class="row">
                            <div class="col-6">
                                <button type="submit" id="not_applicable_submit" class="btn btn-primary continue-btn submit-btn">Submit</button>
                            </div>
                            <div class="col-6">
                                <a href="javascript:void(0);" data-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
                            </div>
                        </div>
                    </form>
                    <script>
                        document.getElementById('not_applicable_form').addEventListener('submit', function(event) {

                            document.getElementById('not_applicable_submit').setAttribute('disabled', 'true');
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Reject By portfolio Modal -->
<div id="rateApplication" class="modal custom-modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 45vw;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <label style="position:relative; top:5px;">Rate Incubation Application</label>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ route('form/rateapplication') }}" id="rate_form" method="POST">
                @csrf
                <input type="hidden" class="modal_ref_no" name="ref_no">
                <input type="hidden" class="application_id" name="application_id">

                <div class="modal-body">
                    <div class="container-fluid">

                        <!-- Startup Stage -->
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Startup Stage:<small style="color: red;"> *</small></label>
                            <div class="col-sm-8">
                                <select name="startup_value" class="form-control w-100" required>
                                    <option value="">-- Select Startup Stage --</option>
                                    <option value="Pre-Revenue">Pre-Revenue</option>
                                    <option value="Post-Revenue">Post-Revenue</option>
                                    <option value="NA">N/A</option>
                                </select>
                            </div>
                        </div>

                        <!-- Product Stage -->
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Product Stage:<small style="color: red;"> *</small></label>
                            <div class="col-sm-8">
                                <select name="companystage" class="form-control w-100" required>
                                    <option value="">-- Select Product Stage --</option>
                                    <option value="Ideation">Ideation</option>
                                    <option value="Prototype">Prototype</option>
                                    <option value="MVP">Minimum Viable Product (MVP)</option>
                                    <option value="GTM">Go to Market (GTM)</option>
                                    <option value="Scale">Scale and Commercialization</option>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <!-- Ratings Section -->
                        @php
                        $labels = [
                        1 => ['Market Demographics', 'Is there market size and demographic analysis?'],
                        2 => ['Concept Maturity', 'Can the concept be realized into a product?'],
                        3 => ['Product Maturity', 'Is the product functionally feasible?'],
                        4 => ['Novelty', 'Is the idea/concept new and unique?'],
                        5 => ['Competition Validation', 'Is the product’s market competitiveness validated?'],
                        6 => ['Patent Strategy', 'Is there a strategy to handle patents?'],
                        7 => ['Competitor Response', 'Is there evaluation of competitors?'],
                        8 => ['Technology Expertise', 'Is there a capable technical team?'],
                        9 => ['Profitability', 'Is profitability demonstrated?'],
                        10 => ['Scalability', 'Are there plans for future growth?'],
                        ];
                        @endphp

                        @foreach ($labels as $index => $label)
                        <div class="form-group row align-items-start">
                            <div class="col-sm-8">
                                <label class="col-form-label">{{ $label[0] }}:<small style="color: red;"> *</small></label>
                                <br>
                                <small>{{ $label[1] }}</small>
                            </div>
                            <div class="col-sm-4">
                                <input type="number" name="rating{{ $index }}" class="form-control w-100"
                                    placeholder="Rate out of 10"
                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                    oninput="if(this.value > 10) this.value = '10';"
                                    min="1" max="10" required>
                            </div>
                        </div>
                        @endforeach

                        <hr>

                        <!-- Feedback -->
                        <div class="form-group row">
                            <label for="feedback" class="col-sm-4 col-form-label">Feedback:<small style="color: red;"> *</small></label>
                            <div class="col-sm-8">
                                <textarea id="feedback" name="feedback" class="form-control w-100" maxlength="200" rows="4" required onkeyup="updateCharCount(this)"></textarea>
                                <div id="feedbackCharCount" class="text-muted small mt-1">0 / 200 characters</div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Cancel</button>
                    <input type="submit" class="btn btn-success" id="rate_submit" value="Submit Rating">
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function updateCharCount(textarea) {
        let length = textarea.value.length;
        if (length > 200) {
            textarea.value = textarea.value.substring(0, 200);
            length = 200;
        }
        document.getElementById('feedbackCharCount').textContent = length + ' / 200 characters';
    }

    document.getElementById('rate_form').addEventListener('submit', function() {
        document.getElementById('rate_submit').setAttribute('disabled', true);
    });
</script>

<!-- Switch Vertical Model Modal -->
<div id="switch_vertical" class="modal custom-modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Switch Vertical</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/switch_vertical') }}" id="switch_vertical_form" method="POST">

                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="application_id" name="application_id">
                    <input type="hidden" id="modal_all_departments1">

                    <!-- Other modal content -->
                    <div class="row">
                        <div class="col-md-3">
                            <label>Select Vertical <span class="text-danger">*</span></label>
                        </div>
                        <div class="col-md-9">
                            <select class="form-control" id="vertical_name1" name="vertical_name1" required>
                                <option value="">--Select Vertical--</option>
                                <!-- Options will be populated here by JavaScript -->
                            </select>
                        </div>
                    </div>
                    <hr>

                    <div style="height:10px;"></div>
                    <div class="row">
                        <div class="col-md-3">
                            <label style="top:7px; ">Reason:<small style="color: red;"> *</small></label>
                        </div>
                        <div class="col-md-9">
                            <textarea id="input-text" rows="4" class="form-control" cols="55" name="reason" maxlength="200" oninput="updateCharCount()" required></textarea>
                            <div id="char-count">200 characters remaining</div>

                            <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
                            <script>
                                function updateCharCount() {
                                    const inputText = document.getElementById("input-text");
                                    const charCount = document.getElementById("char-count");
                                    const remaining = 200 - inputText.value.length;
                                    charCount.textContent = `${remaining} characters remaining`;
                                }
                            </script>


                        </div>
                    </div>

                    <div class="submit-section">
                        <button type="submit" id="switch_vertical_save" class="btn btn-primary" style="width: 100%;">Save</button>
                    </div>

                </form>
                <script>
                    document.getElementById('switch_vertical_form').addEventListener('submit', function(event) {

                        document.getElementById('switch_vertical_save').setAttribute('disabled', 'true');
                    });
                </script>
            </div>
        </div>
    </div>
</div>
<!-- /Switch Vertical Modal -->

<!-- Rate application Modal -->
<div id="rateApplication" class="modal fade" tabindex="-1" aria-labelledby="rateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="rateModalLabel">Rate Incubation Application</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('form/rateapplication') }}" id="rate_form" method="POST">
                @csrf
                <input type="hidden" name="ref_no" class="modal_ref_no">
                <input type="hidden" name="application_id" class="application_id">

                <div class="modal-body py-4">
                    <div class="container-fluid">
                        <!-- Startup and Product Stage -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="startup_value" class="form-label fw-semibold">Startup Stage <span class="text-danger">*</span></label>
                                <select id="startup_value" name="startup_value" class="form-select" required>
                                    <option value="">Select Stage</option>
                                    <option value="Pre-Revenue">Pre-Revenue</option>
                                    <option value="Post-Revenue">Post-Revenue</option>
                                    <option value="NA">NA</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="companystage" class="form-label fw-semibold">Product Stage <span class="text-danger">*</span></label>
                                <select id="companystage" name="companystage" class="form-select" required>
                                    <option value="" disabled selected>Select Stage</option>
                                    <option value="Ideation">Ideation</option>
                                    <option value="Prototype">Prototype</option>
                                    <option value="MVP">Minimum Viable Product (MVP)</option>
                                    <option value="GTM">Go to Market (GTM)</option>
                                    <option value="Scale">Scale and Commercialization</option>
                                </select>
                            </div>
                        </div>

                        <!-- Ratings -->
                        @php
                        $ratings = [
                        'Market Demographics' => 'Is there market size and demographic analysis?',
                        'Concept Maturity' => 'Evidence the concept can be realized as a product.',
                        'Product Maturity' => 'Evidence of the product’s functional feasibility.',
                        'Novelty' => 'Is the idea or concept new and unused before?',
                        'Competition Validation' => 'Product’s competitiveness validated in market?',
                        'Patent Strategy' => 'Is there a strategy for existing/circumventing patents?',
                        'Competitor Response' => 'Is there an evaluation of potential competitor response?',
                        'Technology Expertise' => 'Does the team have development expertise?',
                        'Profitability' => 'Is there evidence of sufficient profitability?',
                        'Scalability' => 'Is there potential and planning for growth?'
                        ];
                        @endphp

                        @foreach($ratings as $label => $hint)
                        <div class="row align-items-center mb-3">
                            <div class="col-md-8">
                                <label class="form-label mb-0 fw-semibold">{{ $label }} <span class="text-danger">*</span></label>
                                <small class="text-muted d-block">{{ $hint }}</small>
                            </div>
                            <div class="col-md-4">
                                <input type="number"
                                    name="rating{{ $loop->iteration }}"
                                    class="form-control"
                                    placeholder="1 to 10"
                                    min="1"
                                    max="10"
                                    required
                                    oninput="this.value = Math.min(Math.max(this.value, 1), 10)">
                            </div>
                        </div>
                        @endforeach

                        <!-- Feedback -->
                        <div class="mb-3">
                            <label for="feedback" class="form-label fw-semibold">Feedback <span class="text-danger">*</span></label>
                            <textarea id="feedback" name="feedback" class="form-control" rows="4" maxlength="200" onkeyup="countChar(this)" required></textarea>
                            <div class="text-end">
                                <small id="charNum" class="text-muted">0/200</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light rounded-bottom-4">
                    <button type="submit" class="btn btn-primary w-100" id="rate_submit">Submit Rating</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function countChar(val) {
        const len = val.value.length;
        document.getElementById('charNum').textContent = len + "/200";
        if (len > 200) {
            val.value = val.value.substring(0, 200);
        }
    }

    document.getElementById('rate_form').addEventListener('submit', function() {
        document.getElementById('rate_submit').setAttribute('disabled', true);
    });
</script>

<!-- approve application model -->
<div class="modal custom-modal fade" id="application_approve" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="form-header">
                    <h3>Approve Application</h3>
                    <p>Are you sure want to approve this incubation application?</p>
                </div>
                <div class="modal-btn delete-action">
                    <form action="{{ route('form/approve') }}" id="approve_form" method="POST">

                        @csrf
                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">

                        <div class="row">
                            <div class="col-6">
                                <button type="submit" class="btn btn-primary continue-btn submit-btn">Approve</button>
                            </div>
                            <div class="col-6">
                                <a href="javascript:void(0);" data-dismiss="modal" id="approve_submit" class="btn btn-primary cancel-btn">Cancel</a>
                            </div>
                        </div>
                    </form>
                    <script>
                        document.getElementById('approve_form').addEventListener('submit', function(event) {

                            document.getElementById('approve_submit').setAttribute('disabled', 'true');
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /End approve application modal -->

<!-- Reject application modal -->
<div class="modal custom-modal fade" id="application_reject" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="form-header">
                    <h3>Reject Application</h3>
                    <p>Are you sure want to reject this incubation application?</p>
                </div>
                <div class="modal-btn delete-action">
                    <form action="{{ route('form/reject') }}" id="reject_form" method="POST">

                        @csrf
                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">

                        <hr>
                        <div class="form-group row">
                            <label for="feedback" class="col-sm-4 col-form-label">Reason:<small style="color: red;"> *</small></label>
                            <div class="col-sm-8">
                                <!-- <textarea id="reason" name="reason" rows="4" class="form-control" maxlength="200" onkeyup="countChar(this)" required></textarea> -->
                                <textarea id="reasonCount" name="reason" class="form-control" maxlength="200" required></textarea>
                                <div id="rCharCount">0 / 200 characters</div>

                                <script>
                                    const textarea = document.getElementById('reasonCount');
                                    const charCountDisplay = document.getElementById('rCharCount');
                                    const maxLength = textarea.getAttribute('maxlength');

                                    // Function to update character count
                                    function updateRCharCount() {
                                        const currentLength = textarea.value.length;
                                        charCountDisplay.textContent = `${currentLength} / ${maxLength} characters`;
                                    }

                                    // Event listener for input event
                                    textarea.addEventListener('input', updateRCharCount);

                                    // Initial count update
                                    updateRCharCount();
                                </script>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-6">
                                <button type="submit" id="reject_submit" class="btn btn-primary continue-btn submit-btn">Reject</button>
                            </div>
                            <div class="col-6">
                                <a href="javascript:void(0);" data-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
                            </div>
                        </div>
                    </form>
                    <script>
                        document.getElementById('reject_form').addEventListener('submit', function(event) {

                            document.getElementById('reject_submit').setAttribute('disabled', 'true');
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / end of Reject application modal -->

<!-- satisfied with document Modal -->
<div class="modal custom-modal fade" id="eec" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="form-header">
                    <h3>Good To Go For EEC Meeting</h3>
                    <p>Are you To Go For EEC Meeting?</p>
                </div>
                <div class="modal-btn delete-action">
                    <form action="{{ route('form/eec') }}" id="eec_form" method="POST">
                        @csrf
                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">
                        <div class="row">
                            <div class="col-6">
                                <button type="submit" id="eec_submit" class="btn btn-primary continue-btn submit-btn">Yes</button>
                            </div>
                            <div class="col-6">
                                <a href="javascript:void(0);" data-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
                            </div>
                        </div>
                    </form>
                    <script>
                        document.getElementById('eec_form').addEventListener('submit', function(event) {

                            document.getElementById('eec_submit').setAttribute('disabled', 'true');
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /satisfied with document Modal -->
<!-- satisfied with document Modal -->
<div class="modal custom-modal fade" id="satisfied" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="form-header">
                    <h3>Verified Documents</h3>
                    <p>Are you satisfied with uploaded documents?</p>
                </div>
                <div class="modal-btn delete-action">
                    <form action="{{ route('form/satisfied') }}" id="satisfied_form" method="POST">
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

<!-- Unsatisfied with document Modal -->
<div class="modal custom-modal fade" id="unsatisfied" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="form-header">
                    <h3>Unsatisfied</h3>
                </div>
                <div class="modal-btn delete-action">
                    <form action="{{ route('form/unsatisfied') }}" id="unsatisfied_form" method="POST">
                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">
                        <hr>
                        <div class="form-group row">
                            <label for="feedback" class="col-sm-4 col-form-label">Remark:<small style="color: red;"> *</small></label>
                            <div class="col-sm-8">
                                <textarea id="reason" name="remark" rows="4" class="form-control" maxlength="200" onkeyup="countChar(this)" required></textarea>
                                <!--    <small class="text-danger" id="charNum">0/200</small> -->
                                <script>
                                    function countChar(val) {
                                        var len = val.value.length;
                                        if (len >= 200) {
                                            val.value = val.value.substring(0, 200);
                                        } else {
                                            $('#charNum').text(len + "/200");
                                        }
                                    }
                                </script>
                            </div>
                        </div>
                        <hr>
                        @csrf
                        <input type="hidden" id="application_id" name="application_id">
                        <div class="row">
                            <div class="col-6">
                                <button type="submit" id="unsatisfied_submit" class="btn btn-primary continue-btn submit-btn">Unsatisfied</button>
                            </div>
                            <div class="col-6">
                                <a href="javascript:void(0);" data-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
                            </div>
                        </div>
                    </form>
                    <script>
                        document.getElementById('unsatisfied_form').addEventListener('submit', function(event) {

                            document.getElementById('unsatisfied_submit').setAttribute('disabled', 'true');
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Unsatisfied with document Modal -->


<!-- Upload MoM Modal -->
<div class="modal custom-modal fade" id="upload_mom" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Exec. Minutes</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/uploadmom') }}" id="uploadmom_form" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="application_id" name="application_id">


                    <div class="row">
                        <div class="col-5">
                            <label>Upload Exec. Minutes <small style="color: red;"> *(max size 2mb)</small></label>
                        </div>
                        <div class="col-7">
                            <input type="file" name="upload_mom" id="upload_mom" class="form-control" style="height: 43px;" accept="application/pdf" required />

                            <p id="message" style="color:red;"></p>

                            <script>
                                document.getElementById('upload_mom').addEventListener('change', function(event) {
                                    const file = event.target.files[0];

                                    if (file) {
                                        const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB  

                                        if (fileSizeInMB > 2) {
                                            document.getElementById('message').textContent = 'File size must not exceed 2 MB.';
                                            event.target.value = ''; // Clear the input  
                                        } else {
                                            document.getElementById('message').textContent = ''; // Clear the message if file size is fine  
                                        }
                                    }
                                });
                            </script>
                        </div>
                    </div>

                    <div class="submit-section">
                        <button type="submit" style="width: 100%;" id="uploadmom_submit" class="btn btn-primary ">Submit</button>
                    </div>
                </form>
                <script>
                    document.getElementById('uploadmom_form').addEventListener('submit', function(event) {

                        document.getElementById('uploadmom_submit').setAttribute('disabled', 'true');
                    });
                </script>
            </div>
        </div>
    </div>
</div>
<!-- /Upload MoM Modal  -->

<div class="modal custom-modal fade" id="upload_mou" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Agreement</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/uploadmou') }}" id="uploadmou_form" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="application_id" name="application_id">

                    <div class="row">
                        <div class="col-5">
                            <label>Upload Agreement <small style="color: red;"> *(max size 2 MB)</small></label>
                        </div>
                        <div class="col-7">
                            <input type="file" name="upload_mou" id="uploadMou" class="form-control" style="height: 43px;" accept=".pdf,application/pdf" required />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-5">
                            <label for="start_date">Agreement Date<span style="color: red;">*</span></label>
                        </div>
                        <div class="col-7">
                            <input type="date" name="start_date" id="start_date" class="form-control" required />
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-5">
                            <label for="end_date">Expiry Date</label>
                        </div>
                        <div class="col-7">
                            <input type="date" name="end_date" id="end_date" class="form-control" />
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-5">
                            <label>Date Of Incorporation:<small style="color: red;"> *</small></label>
                        </div>
                        <?php
                        // Get the current year
                        $currentYear = date("Y");

                        // Set the end year to 1901
                        $endYear = 1901;
                        ?>
                        <div class="col-7">

                            <input id="year_of_incorp" name="year" type="date" class="form-control" required min="<?php echo $endYear; ?>-01-01" max="<?php echo $currentYear; ?>-12-31">
                        </div>
                    </div>

                    <div class="submit-section mt-3">
                        <button style="width: 100%;" type="submit" id="uploadmou_submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Get all date input fields
                        const dateInputs = document.querySelectorAll('input[type="date"]');

                        dateInputs.forEach(input => {
                            // Prevent typing or pasting into the date input
                            input.addEventListener('keydown', function(event) {
                                event.preventDefault(); // Prevent default keyboard input
                            });
                            input.addEventListener('paste', function(event) {
                                event.preventDefault(); // Prevent pasting
                            });
                            input.addEventListener('input', function(event) {
                                event.preventDefault(); // Prevent manual input
                            });
                        });
                    });
                    document.getElementById('uploadMou').addEventListener('change', function(event) {
                        const file = event.target.files[0];

                        if (file) {
                            const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                            if (fileSizeInMB > 2) {
                                alert('File size must not exceed 2 MB.');
                                event.target.value = ''; // Clear the input
                            }
                        }
                    });

                    document.getElementById('uploadmou_form').addEventListener('submit', function(event) {
                        document.getElementById('uploadmou_submit').setAttribute('disabled', 'true');
                    });

                    document.addEventListener('DOMContentLoaded', function() {
                        const endDateInput = document.getElementById('end_date');
                        const today = new Date();
                        const formattedToday = today.toISOString().split('T')[0];
                        endDateInput.setAttribute('min', formattedToday);
                    });
                </script>
            </div>
        </div>
    </div>
</div>

<!-- Re-Upload Documents by startup Modal -->
<div class="modal custom-modal fade" id="re_upload_documents" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Documents</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="reuploaddoc_Form" action="{{route('form/upload_documents') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="application_id" name="application_id">
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>Declaration of Non-Disqualification1111<small style="color: red;"> (max size 1 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="annexure_1" id="annexure_1" class="form-control" style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('annexure_1').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 1) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 1 MB.')
                                    } else {
                                        document.getElementById('message').textContent = ''; // Clear the message if file size is fine
                                    }
                                }
                            });
                        </script>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>DPIIT certificate<small style="color: red;"> (max size 3
                                    mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="info_file" id="dpiit_crtf" class="form-control"
                                style="height: 43px;" accept=".pdf,application/pdf" />
                        </div>

                        <script>
                            document.getElementById('dpiit_crtf').addEventListener('change', function(event) {
                                const fileInput = event.target;
                                const file = fileInput.files[0];

                                if (file) {
                                    // Check file type first
                                    if (file.type !== "application/pdf") {
                                        alert("Please upload a PDF file only.");
                                        fileInput.value = ''; // Clear the input
                                        return; // Stop further validation
                                    }

                                    // Check file size (3 MB limit)
                                    const fileSizeInMB = file.size / (1024 * 1024);
                                    if (fileSizeInMB > 3) {
                                        alert('File size must not exceed 3 MB.');
                                        fileInput.value = ''; // Clear the input
                                        return;
                                    }

                                    // If validation passes, clear any previous message
                                    const messageElem = document.getElementById('message');
                                    if (messageElem) {
                                        messageElem.textContent = '';
                                    }
                                }
                            });
                        </script>

                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>Annexure 2 Draft Board Resolution<small style="color: red;"> (max size 1 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="annexure_2" id="annexure_2" class="form-control" style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('annexure_2').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 1) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 1 MB.')
                                    } else {
                                        document.getElementById('message').textContent = ''; // Clear the message if file size is fine
                                    }
                                }
                                if (file.files[0].type !== "application/pdf") {
                                    alert("Please upload a PDF file only.");
                                    // Reset the file input
                                    fileInput.value = '';
                                    return; // Abort further processing
                                }
                            });
                        </script>

                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>Project details<small style="color: red;"> (max size 1 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="eec_info" id="eec_info" class="form-control" style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('eec_info').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 1) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 1 MB.')
                                    } else {
                                        document.getElementById('message').textContent = ''; // Clear the message if file size is fine
                                    }
                                }
                                if (file.files[0].type !== "application/pdf") {
                                    alert("Please upload a PDF file only.");
                                    // Reset the file input
                                    fileInput.value = '';
                                    return; // Abort further processing
                                }
                            });
                        </script>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>Draft Incubation Agreement<small style="color: red;"> (max size 1 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="draft_agreement" id="draft_agreement" class="form-control" style="height: 43px;" accept=".docx" />
                        </div>
                        <script>
                            document.getElementById('draft_agreement').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 1) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 1 MB.')
                                    } else {
                                        document.getElementById('message').textContent = ''; // Clear the message if file size is fine
                                    }
                                }
                                if (file.files[0].type !== ".docx") {
                                    alert("Please upload a '.docx' file only.");
                                    // Reset the file input
                                    fileInput.value = '';
                                    return; // Abort further processing
                                }
                            });
                        </script>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>Article Of Association<small style="color: red;"> (max size 2 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="aoa_upload" id="aoaUpload" class="form-control" style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('aoaUpload').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 2) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 2 MB.')
                                    } else {
                                        document.getElementById('message').textContent = ''; // Clear the message if file size is fine
                                    }
                                }
                                if (file.files[0].type !== "application/pdf") {
                                    alert("Please upload a PDF file only.");
                                    // Reset the file input
                                    fileInput.value = '';
                                    return; // Abort further processing
                                }
                            });
                        </script>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>Memorandum Of Association<small style="color: red;"> (max size 2 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="upload_moa" id="uploadMoa" class="form-control" style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('uploadMoa').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 2) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 2 MB.')
                                    } else {
                                        document.getElementById('message').textContent = ''; // Clear the message if file size is fine
                                    }
                                }
                                if (file.files[0].type !== "application/pdf") {
                                    alert("Please upload a PDF file only.");
                                    // Reset the file input
                                    fileInput.value = '';
                                    return; // Abort further processing
                                }
                            });
                        </script>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>Certificate of Incorporation<small style="color: red;">(max size 2.5 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="upload_coi" id="uploadCoi" class="form-control" style="height: 43px;" accept=".pdf, application/pdf" />

                        </div>
                        <script>
                            document.getElementById('uploadCoi').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 2.5) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 2.5 MB.')
                                    } else {
                                        document.getElementById('message').textContent = ''; // Clear the message if file size is fine
                                    }
                                }
                                if (file.files[0].type !== "application/pdf") {
                                    alert("Please upload a PDF file only.");
                                    // Reset the file input
                                    fileInput.value = '';
                                    return; // Abort further processing
                                }
                            });
                        </script>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>MGT-7 field form under ROC<small style="color: red;">(max size 2 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="mgt_fields" id="mgtFields" class="form-control" style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('mgtFields').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 2) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 2 MB.')
                                    } else {
                                        document.getElementById('message').textContent = ''; // Clear the message if file size is fine
                                    }
                                }
                                if (file.files[0].type !== "application/pdf") {
                                    alert("Please upload a PDF file only.");
                                    // Reset the file input
                                    fileInput.value = '';
                                    return; // Abort further processing
                                }
                            });
                        </script>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                        </div>
                        <div class="col-6">
                            <span style="color: red; font-size: small;"> </span>(Aadhar Card and Pan Card)
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label>KYC of Directors<small style="color: red;"> (max size 2 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="upload_kyc" id="uploadKyc" class="form-control" style="height: 43px;" accept=".pdf, application/pdf" />

                        </div>

                        <script>
                            document.getElementById('uploadKyc').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 2) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 2 MB.')
                                    } else {
                                        document.getElementById('message').textContent = ''; // Clear the message if file size is fine
                                    }
                                }
                                if (file.files[0].type !== "application/pdf") {
                                    alert("Please upload a PDF file only.");
                                    // Reset the file input
                                    fileInput.value = '';
                                    return; // Abort further processing
                                }
                            });
                        </script>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>INC-20A filed form along with challan <small style="color: red;"> (max size 2 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="upload_inc" id="uploadInc" class="form-control" style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('uploadInc').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    // File size validation
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 2) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 2 MB.');
                                        return; // Abort further processing
                                    }

                                    // File type validation
                                    if (file.type !== "application/pdf") {
                                        event.target.value = ''; // Clear the input
                                        alert("Please upload a PDF file only.");
                                        return; // Abort further processing
                                    }
                                }
                            });
                        </script>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>Declaration Paid-up <small class="text-danger">(Max: 1MB)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="declr_paidup" id="Decl_Paid" class="form-control" style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('Decl_Paid').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    // File size validation
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 1) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 1 MB.');
                                        return; // Abort further processing
                                    }

                                    // File type validation
                                    if (file.type !== "application/pdf") {
                                        event.target.value = ''; // Clear the input
                                        alert("Please upload a PDF file only.");
                                        return; // Abort further processing
                                    }
                                }
                            });
                        </script>
                    </div>
                    <hr>

                    <div class="submit-section">
                        <button type="submit" style="width: 100%;" id="reuploaddoc_submit" class="btn btn-primary">Submit</button>
                    </div>

                </form>
                <script>
                    document.getElementById('reuploaddoc_Form').addEventListener('submit', function(event) {

                        document.getElementById('reuploaddoc_submit').setAttribute('disabled', 'true');
                    });
                </script>
            </div>
        </div>
    </div>
</div>
<!-- End Re-Upload Documents by startup Modal  -->

<!--Final approval modal -->
<div class="modal custom-modal fade" id="finalapproval" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="form-header">
                    <h3>Approve Application</h3>
                    <p>Are you sure want to approve this incubation application?</p>
                </div>
                <div class="modal-btn delete-action">
                    <form action="{{ route('form/finalapproval') }}" id="finalapproval_form" method="POST">

                        @csrf
                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">

                        <div class="row">
                            <div class="col-6">
                                <button type="submit" id="finalapproval_submit" class="btn btn-primary continue-btn submit-btn">Approve</button>
                            </div>
                            <div class="col-6">
                                <a href="javascript:void(0);" data-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
                            </div>
                        </div>
                    </form>
                    <script>
                        document.getElementById('finalapproval_form').addEventListener('submit', function(event) {

                            document.getElementById('finalapproval_submit').setAttribute('disabled', 'true');
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Final approval modal  -->
<!-- Final rejection modal  -->
<div class="modal custom-modal fade" id="finalreject" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="form-header">
                    <h3>Reject Applicatio2222222222222n</h3>
                    <p>Are you sure want to reject this incubation application?</p>
                </div>
                <div class="modal-btn delete-action">
                    <form action="{{ route('form/finalreject') }}" id="finalreject_form" method="POST">

                        @csrf
                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">
                        <hr>
                        <div class="form-group row">
                            <label for="feedback" class="col-sm-4 col-form-label">Reason:<small style="color: red;"> *</small></label>
                            <div class="col-sm-8">
                                <!-- <textarea id="reason" name="reason" rows="4" class="form-control" maxlength="200" onkeyup="countChar(this)" required></textarea> -->
                                <textarea id="reasonCount1" name="reason" class="form-control" maxlength="200" required></textarea>
                                <div id="rCharCount1">0 / 200 characters</div>

                                <script>
                                    const textarea = document.getElementById('reasonCount1');
                                    const charCountDisplay = document.getElementById('rCharCount1');
                                    const maxLength = textarea.getAttribute('maxlength');

                                    // Function to update character count
                                    function updateRCharCount() {
                                        const currentLength = textarea.value.length;
                                        charCountDisplay.textContent = `${currentLength} / ${maxLength} characters`;
                                    }

                                    // Event listener for input event
                                    textarea.addEventListener('input', updateRCharCount);

                                    // Initial count update
                                    updateRCharCount();
                                </script>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-6">
                                <button type="submit" id="finalreject_submit" class="btn btn-primary continue-btn submit-btn">Reject</button>
                            </div>
                            <div class="col-6">
                                <a href="javascript:void(0);" data-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
                            </div>
                        </div>
                    </form>
                    <script>
                        document.getElementById('finalreject_form').addEventListener('submit', function(event) {

                            document.getElementById('finalreject_submit').setAttribute('disabled', 'true');
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Final rejection modal -->

<div class="modal custom-modal fade" id="equity_sharing" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="container-fluid">
                    <form action="{{ route('form/equity_sharing') }}" id="override_equity" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">
                        <input type="hidden" class="equity_sharing" name="equity">
                        <input type="hidden" id="equity_revenue_sharing_action" name="equity_revenue_sharing_action">
                        @if(in_array('Incubation Manager', $userRoles))
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Equity Sharing:<small style="color: red;">*</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="equity_value" value="" oninput="if(this.value > 10) this.value = '0';" min="0" max="10" step="0.01" class="form-control" required>
                            </div>
                        </div>
                        <!-- <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Revenue Sharing:<small style="color: red;"> *</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="revenue" id="revenueInput" class="form-control" required>
                            </div>
                        </div> -->

                        <script>
                            document.getElementById('revenueInput').addEventListener('input', function() {
                                if (this.value !== '' && this.value !== '0') {
                                    alert("You are only allowed to input 0");
                                    this.value = ''; // clear wrong input
                                }
                            });
                        </script>

                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">
                                Upload IEC Minutes:<small style="color: red;"> *</small>
                            </label>
                            <div class="col-sm-8">
                                <input type="file" name="iec_mom" id="uploadIECMoM" class="form-control"
                                    style="height: 43px;" accept=".pdf,application/pdf" required />
                            </div>
                        </div>

                        <script>
                            document.getElementById('uploadIECMoM').addEventListener('change', function(event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 2) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 2 MB.')
                                    } else {
                                        document.getElementById('message').textContent = ''; // Clear the message if file size is fine
                                    }
                                }
                                if (file.files[0].type !== "application/pdf") {
                                    alert("Please upload a PDF file only.");
                                    // Reset the file input
                                    fileInput.value = '';
                                    return; // Abort further processing
                                }
                            });
                        </script>
                        @elseif(in_array('Incubatees', $userRoles))
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Equity Sharing:<small style="color: red;"> *</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="equity_value" oninput="if(this.value > 10) this.value = '1';" min="1" max="10" step="0.01" class="form-control" required readonly>
                            </div>
                        </div>
                       <!--  <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Revenue Sharing:<small style="color: red;"> *</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="revenue" oninput="if(this.value > 10) this.value = '1';" min="1" max="10" step="0.01" class="form-control" required readonly>
                            </div>
                        </div> -->
                        @endif
                </div>
            </div>
            <div class="modal-footer">
                @if(in_array('Incubation Manager', $userRoles))
                <button type="submit" style="width: 100%;" class="btn btn-primary" name="equity" value="submit">Submit</button>

                @elseif(in_array('Incubatees', $userRoles))
                <button type="submit" class="btn btn-primary submit-btn" name="action" value="reject">Reject</button>
                <button type="submit" class="btn btn-primary submit-btn" name="action" value="approve">Accept</button>
                @endif
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Attach event listeners to the buttons
        document.querySelectorAll('.submit-btn').forEach(button => {
            button.addEventListener('click', function() {
                let actionValue = this.getAttribute('name') === 'action' ? this.getAttribute('value') : 'submit';
                document.getElementById('equity_revenue_sharing_action').value = actionValue;
                document.getElementById('equity').submit();
            });
        });

        document.getElementById('equity').addEventListener('submit', function(event) {
            // Prevent form submission
            event.preventDefault();

            // Get equity sharing value
            let equityInput = document.querySelector('.equity_sharing').value;

            // Split the value by comma and trim spaces
            let equityArray = equityInput.split(',').map(item => item.trim());

            // Assign values to equity and revenue fields
            if (document.querySelector('input[name="equity"]')) {
                document.querySelector('input[name="equity"]').value = equityArray[0] || '';
            }

            if (document.querySelector('input[name="revenue"]')) {
                document.querySelector('input[name="revenue"]').value = equityArray[1] || '';
            }

            // Now you can proceed with form submission
            // this.submit();
        });
    });
</script>
<!-- ===================================== -->
<div class="modal fade come-from-modal right" id="launch-application-modal" tabindex="-1" role="dialog" aria-labelledby="overrideModalLabel">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title">Startup Detail (<span id="startup_id"></span>)</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @csrf

            <input type="hidden" class="modal_ref_no" name="ref_no">
            <input type="hidden" class="application_id" name="application_id">

            <div class="modal-body">

                <!-- Startup Summary Section -->
                <div class="row">
                    <div class="col-md-2 text-center">
                        <img id="company_logo" class="img-thumbnail img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: contain;" src="{{ asset('assets/images/default-entity.png') }}" onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'" alt="Logo">
                    </div>
                    <div class="col-md-10">
                        <!--  <div class="d-flex justify-content-end mb-2">
                            <button class="btn btn-light border ml-2" id="print"><i class="fa fa-print"></i> Print</button>
                            <a href="javascript:void(0)" class="btn btn-success ml-2"><i class="fa fa-eye"></i> Accept</a>
                        </div> -->
                        <h4 class="mb-3">
                            <strong id="startupname" class="text-primary"></strong>
                            (<span id="applicantType" class="badge"></span>)
                        </h4>
                        <p id="description" class="text-muted">"A Never-Before-Seen Revolution in Ride-Hailing..."</p>
                        <div id="cofounder-info" class="mt-2 mb-2 text-dark">
                            <p id="cofounder-text" style="margin: 0;"></p>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Tabs -->
                <div class="row">
                    <div class="col-12">
                        <ul class="nav nav-tabs border-0" id="modalTabMenu" role="tablist">
                            <li class="nav-item mr-2" role="presentation">
                                <button class="nav-link active" id="detailsTab" data-toggle="tab" data-target="#tabDetails" type="button" role="tab">Application Details</button>
                            </li>
                            <li class="nav-item mr-2" role="presentation">
                                <button class="nav-link" id="ratingsTab" data-toggle="tab" data-target="#tabRatings" type="button" role="tab">Ratings</button>
                            </li>
                            <li class="nav-item mr-2" role="presentation">
                                <button class="nav-link" id="docTab" data-toggle="tab" data-target="#tabDocs" type="button" role="tab">Minutes Of Meeting</button>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Tab Panes -->
                <div class="tab-content mt-3" id="modalTabContent">

                    <!-- Application Details Tab -->
                    <div class="tab-pane fade show active" id="tabDetails" role="tabpanel" aria-labelledby="detailsTab">
                        <div class="card">
                            <div class="card-header"><b>Startup Information</b></div>
                            <div class="card-body">

                                <h6 class="text-primary mb-3">🔹 Basic Details</h6>
                                <table class="table table-bordered table-sm">
                                    <tbody>
                                        <!--                                         <tr><th style="width:35%;">Title of the Project</th><td>AI-Based Crop Disease Detection Platform</td></tr>
 -->
                                        <tr>
                                            <th>Website</th>
                                            <td id="websiteLink">—</td>
                                        </tr>
                                        <tr>
                                            <th>Industry Domain</th>
                                            <td id="domain">AgriTech</td>
                                        </tr>
                                        <tr>
                                            <th>Location (Head/Registered Office)</th>
                                            <td id="registered_office_address"></td>
                                        </tr>
                                        <tr>
                                            <th>Employment Permanent</th>
                                            <td id="employment_permanent"></td>
                                        </tr>
                                        <tr>
                                            <th>Employment Contractual</th>
                                            <td id="employment_contractual"></td>
                                        </tr>
                                        <tr>
                                            <th>Startup Stage</th>
                                            <td id="startup_stage"></td>
                                        </tr>
                                        <tr>
                                            <th>Product Stage</th>
                                            <td id="product_stage"></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <h6 class="text-primary mt-4 mb-3">🔹 Problem & Solution</h6>
                                <table class="table table-bordered table-sm">
                                    <tbody>
                                        <tr>
                                            <th>Problem Statement</th>
                                            <td id="problem_statement_cell">Loading...</td>
                                        </tr>
                                        <tr>
                                            <th>Solution Offering</th>
                                            <td id="solution_offering_cell">Loading...</td>
                                        </tr>
                                        <tr>
                                            <th>Business Model</th>
                                            <td id="business_model_cell">Loading...</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <h6 class="text-primary mt-4 mb-3">🔹 Team Details</h6>
                                <table class="table table-bordered table-sm">
                                    <tbody>
                                        <tr>
                                            <th>Team Members</th>
                                            <td id="team-members-cell">Loading...</td>
                                        </tr>
                                        <tr>
                                            <th>CVs of Founding Team</th>
                                            <td id="team-cvs-cell">Loading...</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <h6 class="text-primary mt-4 mb-3">🔹 Revenue Details</h6>
                                <table class="table table-bordered mt-3">
                                    <thead>
                                        <tr>
                                            <th>Financial Year</th>
                                            <th>Total Revenue</th>
                                            <th>Turnover</th>
                                            <th>Net Profit</th>
                                            <th>Revenue Share (%)</th>
                                        </tr>
                                    </thead>
                                    <tbody id="revenueData"></tbody>
                                </table>

                                <h6 style="color: red;"><i class="fa fa-dot-circle-o"></i> Funding Information</h6>
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <tr>
                                            <th>Source of Funding</th>
                                            <th>Type of Funding</th>
                                            <th>Amount (₹)</th>
                                            <th>Year</th>
                                        </tr>
                                    </thead>
                                    <tbody id="fundingData">
                                        <tr>
                                            <td colspan="4">Loading...</td>
                                        </tr>
                                    </tbody>
                                </table>


                                <h6 class="text-primary mt-4 mb-3">🔹 Intellectual Property</h6>
                                <table class="table table-bordered table-sm" id="patentSection">
                                    <tbody>
                                        <!-- Filled via AJAX -->
                                    </tbody>
                                </table>

                                <h6 class="text-primary mt-4 mb-3">🔹 Pitch Deck</h6>
                                <!-- Pitch Deck Section -->
  <style>
.pdf-loader {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 200px;
}

</style>                            <!-- Pitch Deck Section -->
<div class="card">
    <div class="card-body text-center">

        <!-- Loader -->
        <div id="pitchdeck-loader" class="pdf-loader">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading Pitch Deck...</span>
            </div>
            <p>Loading Pitch Deck...</p>
        </div>

        <!-- Pitch Deck Viewer -->
        <div id="pitchdeck-viewer" style="display:none;">
            <div id="pitchdeck-controls" class="mb-2">
                <button id="prevPitch" class="btn btn-sm btn-secondary">Previous</button>
                <span>Page: <span id="pitch_page_num">0</span> / <span id="pitch_page_count">0</span></span>
                <button id="nextPitch" class="btn btn-sm btn-secondary">Next</button>
            </div>
            <canvas id="pitchdeck-render" style="border:1px solid #625353ff; width:100%;"></canvas>
        </div>

        <!-- Error Message -->
        <div id="pitchdeck-error" class="text-danger" style="display:none;"></div>

    </div>
</div>

                                <script>
                                    let pitchDoc = null,
                                        pitchPageNum = 1,
                                        pitchRendering = false,
                                        pitchPagePending = null,
                                        pitchCanvas = document.getElementById('pitchdeck-render'),
                                        pitchCtx = pitchCanvas.getContext('2d'),
                                        pitchScale = 1.2;

                                    function renderPitchPage(num) {
                                        pitchRendering = true;
                                        pitchDoc.getPage(num).then(function(page) {
                                            let viewport = page.getViewport({
                                                scale: pitchScale
                                            });
                                            pitchCanvas.height = viewport.height;
                                            pitchCanvas.width = viewport.width;

                                            let renderContext = {
                                                canvasContext: pitchCtx,
                                                viewport: viewport
                                            };
                                            let renderTask = page.render(renderContext);

                                            renderTask.promise.then(function() {
                                                pitchRendering = false;
                                                document.getElementById('pitch_page_num').textContent = num;
                                                if (pitchPagePending !== null) {
                                                    renderPitchPage(pitchPagePending);
                                                    pitchPagePending = null;
                                                }
                                            });
                                        });
                                    }

                                    function queueRenderPitchPage(num) {
                                        if (pitchRendering) {
                                            pitchPagePending = num;
                                        } else {
                                            renderPitchPage(num);
                                        }
                                    }

                                    document.getElementById('prevPitch').addEventListener('click', function() {
                                        if (pitchPageNum <= 1) return;
                                        pitchPageNum--;
                                        queueRenderPitchPage(pitchPageNum);
                                    });

                                    document.getElementById('nextPitch').addEventListener('click', function() {
                                        if (pitchPageNum >= pitchDoc.numPages) return;
                                        pitchPageNum++;
                                        queueRenderPitchPage(pitchPageNum);
                                    });

                                   function loadPitchDeck(url) {
    $('#pitchdeck-loader').show();
    $('#pitchdeck-viewer').hide();

    let noCacheUrl = url + '?t=' + new Date().getTime();

    pdfjsLib.getDocument(noCacheUrl).promise.then(function(pdfDoc_) {
        pitchDoc = pdfDoc_;
        document.getElementById('pitch_page_count').textContent = pitchDoc.numPages;

        renderPitchPage(pitchPageNum);

        // Once loaded
        $('#pitchdeck-loader').hide();
        $('#pitchdeck-viewer').show();
    }).catch(function(error) {
        $('#pitchdeck-loader').hide();
        $('#pitchdeck-error').show().text('Failed to load Pitch Deck.');
        console.error("Pitch Deck load error:", error);
    });
}

                                </script>

                            </div>
                        </div>
                    </div>

                    <!-- Ratings Tab -->
                    <div class="tab-pane fade" id="tabRatings" role="tabpanel" aria-labelledby="ratingsTab">
                        <div class="card">
                            <div class="card-header"><b>Ratings</b></div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- Portfolio Manager Column --}}
                                    <div class="col-md-6">
                                        <h5 class="text-primary">Portfolio Manager</h5>
                                        <p><strong>Name:</strong> <span id="pm_name">N/A</span></p>
                                        <div id="pm_feedbacks"></div>
                                    </div>
                                    {{-- Vertical Head Column --}}
                                    <div class="col-md-6 border-right">
                                        <h5 class="text-success">Vertical Head</h5>
                                        <p><strong>Name:</strong> <span id="vh_name">N/A</span></p>
                                        <div id="vh_feedbacks"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- MoM Tab -->
                    <!-- Minutes of Meeting Tab -->
                    <div class="tab-pane fade" id="tabDocs" role="tabpanel" aria-labelledby="docTab">
                        <div class="card">
                            <div class="card-header"><b>Minutes Of Meeting</b></div>
                            <div class="card-body text-center">

                                <!-- PDF Viewer -->
                                <div id="pdf-viewer">
                                    <div id="pdf-controls" class="mb-2">
                                        <button id="prevPage" class="btn btn-sm btn-secondary">Previous</button>
                                        <span>Page: <span id="page_num">0</span> / <span id="page_count">0</span></span>
                                        <button id="nextPage" class="btn btn-sm btn-secondary">Next</button>
                                    </div>
                                    <canvas id="pdf-render" style="border:1px solid #625353ff; width:100%;"></canvas>
                                </div>

                                <!-- Error Message -->
                                <div id="pdf-error" class="text-danger" style="display:none;"></div>

                            </div>
                        </div>
                    </div>
                </div> <!-- /.tab-content -->

            </div> <!-- /.modal-body -->

        </div> <!-- /.modal-content -->
    </div> <!-- /.modal-dialog -->
</div> <!-- /.modal -->
<script>
    let pdfDoc = null,
        pageNum = 1,
        pageRendering = false,
        pageNumPending = null,
        scale = 1.2,
        canvas = document.getElementById('pdf-render'),
        ctx = canvas.getContext('2d');

    function renderPage(num) {
        pageRendering = true;
        pdfDoc.getPage(num).then(function(page) {
            let viewport = page.getViewport({
                scale: scale
            });
            canvas.height = viewport.height;
            canvas.width = viewport.width;

            let renderContext = {
                canvasContext: ctx,
                viewport: viewport
            };
            let renderTask = page.render(renderContext);

            renderTask.promise.then(function() {
                pageRendering = false;
                document.getElementById('page_num').textContent = num;
                if (pageNumPending !== null) {
                    renderPage(pageNumPending);
                    pageNumPending = null;
                }
            });
        });
    }

    function queueRenderPage(num) {
        if (pageRendering) {
            pageNumPending = num;
        } else {
            renderPage(num);
        }
    }

    document.getElementById('prevPage').addEventListener('click', function() {
        if (pageNum <= 1) return;
        pageNum--;
        queueRenderPage(pageNum);
    });

    document.getElementById('nextPage').addEventListener('click', function() {
        if (pageNum >= pdfDoc.numPages) return;
        pageNum++;
        queueRenderPage(pageNum);
    });

    function loadPDF(url) {
        // prevent cache by appending a timestamp
        let noCacheUrl = url + '?t=' + new Date().getTime();

        pdfjsLib.getDocument(noCacheUrl).promise.then(function(pdfDoc_) {
            pdfDoc = pdfDoc_;
            document.getElementById('page_count').textContent = pdfDoc.numPages;
            renderPage(pageNum);
        });
    }

    function resetPDF() {
        pdfDoc = null;
        pageNum = 1;
        document.getElementById('page_num').textContent = "0";
        document.getElementById('page_count').textContent = "0";
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        canvas.width = canvas.height = 0; // fully reset
    }

    function resetPitchDeck() {
        pitchDoc = null;
        pitchPageNum = 1;
        document.getElementById('pitch_page_num').textContent = "0";
        document.getElementById('pitch_page_count').textContent = "0";
        pitchCtx.clearRect(0, 0, pitchCanvas.width, pitchCanvas.height);
        pitchCanvas.width = pitchCanvas.height = 0; // fully reset
    }
</script>

<div id="reject_after_eec" class="modal custom-modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Application</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/not_applicable', ['variableName' => 'afterEEC']) }}" method="POST">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="application_id" name="application_id">
                    <hr>
                    <div class="form-group row">
                        <label for="feedback" class="col-sm-4 col-form-label">Reason:<small style="color: red;"> *</small></label>
                        <div class="col-sm-8">
                            <textarea id="reason" name="reason" rows="4" class="form-control" maxlength="200" onkeyup="countChar(this)" required></textarea>
                            <script>
                                function countChar(val) {
                                    var len = val.value.length;
                                    if (len >= 200) {
                                        val.value = val.value.substring(0, 200);
                                    } else {
                                        $('#charNum').text(len + "/200");
                                    }
                                }
                            </script>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <button type="submit" id="after_eec_submit" class="btn btn-primary continue-btn submit-btn">Reject</button>
                        </div>
                        <div class="col-6">
                            <a href="javascript:void(0);" data-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
                        </div>
                    </div>
                </form>
                <script>
                    document.getElementById('after_eec_form').addEventListener('submit', function(event) {
                        document.getElementById('after_eec_submit').setAttribute('disabled', 'true');
                    });
                </script>
            </div>
        </div>
    </div>
</div>
</div>
