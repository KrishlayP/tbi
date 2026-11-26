<div class="modal custom-modal fade" id="upload_agreement_modal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Agreement</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="add_agreementForm" onsubmit="submitForm2(event)"  enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" value="yes" name="re_incubate">


                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">Agreement Start Date</th>
                                    <th class="text-center">Agreement End Date</th>
                                    <th class="text-center">Equity</th>
                                    <th class="text-center">Revenue</th>
<!--                                     <th class="text-center"style="width: 100px;" >Shares</th>
 -->                                    <th class="text-center" style="width: 250px;">Remark</th>
                                    <th class="text-center">Upload Agreement</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input class="form-control" type="date" name="agreement_start[]" required>
                                    </td>
                                    <td>
                                        <input class="form-control" type="date" name="agreement_end[]">
                                    </td>
                                    <td>
                                    <input type="number" name="equity_value[]" oninput="if(this.value > 10) this.value = '0';" min="0" max="10"  step="0.01" class="form-control" required>

                                    </td>
                                    <td>
                                    <input type="number" name="revenue_value[]" oninput="if(this.value > 10) this.value = '0';" min="0" max="10"  step="0.01" class="form-control" required>
                                    </td>
                             
                                <td>
                                    <textarea class="form-control" id="remark" name="remark[]"
                                    rows="2" maxlength="500" placeholder="Enter remark here ....." required></textarea>                                </td>
                                </td>
                                    <td>
                                        <input class="form-control" type="file" name="upload_agreement[]" accept=".pdf" required>
                                        <small class="form-text text-muted">Max size: 1 MB</small>
                                    </td>
                                    <td class="text-center">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- <style>
    .custom-modal .modal-header {
        background-color: #007bff;
        color: white;
    }

    .custom-modal .modal-title {
        font-weight: bold;
    }

    .table thead th {
        text-align: center;
        vertical-align: middle;
    }

    .table td {
        vertical-align: middle;
    }

    .form-text.text-muted {
        font-size: 0.8rem;
    }

    .btn-primary {
        width: 100%;
    }
</style> -->

<script>
    function submitForm2(event) {
        event.preventDefault();

        const maxFileSize = 1 * 1024 * 1024; // 1 MB in bytes
        const fileInputs = document.querySelectorAll('input[type="file"][name="upload_agreement[]"]');

        // Validate each file input
        for (let fileInput of fileInputs) {
            const file = fileInput.files[0];
            if (!file) {
                alert('Please select a file for each input.');
                return;
            }

            if (file.size > maxFileSize) {
                alert(`File "${file.name}" exceeds the 1 MB size limit.`);
                return;
            }
        }

        const formData = new FormData(document.getElementById("add_agreementForm"));

        $.ajax({
            url: '/submit-agreements', // Ensure this matches the Laravel route
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            beforeSend: function () {
                $('button[type="submit"]').prop('disabled', true).text('Submitting...');
            },
            success: function (response) {
                alert('Agreements submitted successfully!');
                location.reload();
            },
            error: function (error) {
                if (error.status === 422) {
                    const errors = error.responseJSON.errors;
                    console.error('Validation Errors:', errors);
                    alert('Validation errors occurred. Please check your inputs.');
                } else {
                    alert("An error occurred while submitting agreements. Please try again.");
                }
            },
            complete: function () {
                $('button[type="submit"]').prop('disabled', false).text('Submit');
            }
        });
    }
</script>

<div class="modal custom-modal fade" id="edit_agreement_modal" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Agreement Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="edit_agreementForm" onsubmit="edit_submitForm(event)" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="id" name="id">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" value="yes" name="re_incubate">


                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center">Agreement Start Date</th>
                                    <th class="text-center">Agreement End Date</th>
                                    <th class="text-center">Equity</th>
                                    <th class="text-center">Revenue</th>
<!--                                     <th class="text-center"style="width: 100px;" >Shares</th>
 -->                                    <th class="text-center" style="width: 250px;">Remark</th>
                                    <th class="text-center">Upload Agreement</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input class="form-control" type="date" id="agreement_start" name="agreement_start" required>
                                    </td>
                                    <td>
                                        <input class="form-control" type="date" id="agreement_end" name="agreement_end">
                                    </td>
                                    <td>
                                    <input type="number" id="equity_value" name="equity_value" oninput="if(this.value > 10) this.value = '1';" min="0" max="10"  step="0.01" class="form-control" required>

                                    </td>
                                    <td>
                                    <input type="number" id="revenue_value" name="revenue_value" oninput="if(this.value > 10) this.value = '1';" min="0" max="10"  step="0.01" class="form-control" required>
                                    </td>
                             
                                <td>
                                    <textarea class="form-control" id="remark" name="remark"
                                    rows="2" maxlength="500" placeholder="Enter remark here ....." required></textarea></td>
                                </td>
                                    <td>
                                        <input class="form-control" type="file" id="upload_agreement1" name="upload_agreement1" accept=".pdf" >
                                        <small class="form-text text-muted">Max size: 1 MB</small>
                                    </td>
                                    <td class="text-center">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function edit_submitForm(event) {
        event.preventDefault();

        const maxFileSize = 1 * 1024 * 1024; // 1 MB in bytes
       /*  const fileInputs = document.querySelectorAll('input[type="file"][name="upload_agreement1"]');

        // Validate each file input
        for (let fileInput of fileInputs) {
            const file = fileInput.files[0];
          /*   if (!file) {
                alert('Please select a file for each input.1111111111111');
                return;
            } 

            if (file.size > maxFileSize) {
                alert(`File "${file.name}" exceeds the 1 MB size limit.`);
                return;
            }
        } */

        const formData = new FormData(document.getElementById("edit_agreementForm"));

        $.ajax({
            url: '/edit-agreements', // Ensure this matches the Laravel route
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            beforeSend: function () {
                $('button[type="submit"]').prop('disabled', true).text('Submitting...');
            },
            success: function (response) {
                alert('Agreements submitted successfully!');
                location.reload();
            },
            error: function (error) {
                if (error.status === 422) {
                    const errors = error.responseJSON.errors;
                    console.error('Validation Errors:', errors);
                    alert('Validation errors occurred. Please check your inputs.');
                } else {
                    alert("An error occurred while submitting agreements. Please try again.");
                }
            },
            complete: function () {
                $('button[type="submit"]').prop('disabled', false).text('Submit');
            }
        });
    }
</script>

