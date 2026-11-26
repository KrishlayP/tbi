/* SIIC Portal JavaScript
 * Shared interactions for login and incubation application pages.
 */

/* SIIC Portal shared interactions. Page initializers only run when their markup exists. */
(function () {
    var configElement = document.getElementById('siic-portal-config');
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var parseJson = function (value, fallback) {
        if (!value) return fallback;
        try { return JSON.parse(value); } catch (error) { return fallback; }
    };
 
    window.SIICPortal = {
        csrfToken: configElement ? configElement.dataset.csrfToken : (csrfMeta ? csrfMeta.content : ''),
        validationErrors: configElement ? parseJson(configElement.dataset.validationErrors, {}) : {},
        successMessage: configElement ? configElement.dataset.successMessage : '',
        errorMessage: configElement ? configElement.dataset.errorMessage : '',
        warningMessage: configElement ? configElement.dataset.warningMessage : ''
    };
})();

$(document).ready(function () {
    var partnerCount = 1; // Initialize the partner count

    // Function to add a new partner table
    function addPartnerTable() {
        partnerCount++;
        var newTable = $(".partner_table:first").clone();
        newTable.find('input, select').val(''); // Clear input values
        newTable.find('h4 small').text('Details of Co-Founder / Partners - ' + partnerCount);
        newTable.appendTo("#container"); // Append to the container
    }

    // Function to delete the last partner table
    function deletePartnerTable() {
        if (partnerCount > 1) {
            // Remove the last partner table
            $("#container .partner_table:last").remove();
            partnerCount--;
        }
    }

    // Add Partner button click event
    $("#add_partner").on("click", function () {
        addPartnerTable();
    });

    // Delete Partner button click event
    $("#delete_partner").on("click", function () {
        deletePartnerTable();
    });


    $("#already_incubated").change(function () {

        if (this.value === "yes") {
            $("#incubated_name").prop('disabled', false);
            $("#incubated_details").prop('disabled', false);
            $("#incubated_noc").prop('disabled', false);
            $("#year_of_incorp").prop('disabled', false);
        } else {
            $("#incubated_name").prop('disabled', true);
            $("#incubated_details").prop('disabled', true);
            $("#incubated_noc").prop('disabled', true);
            $("#year_of_incorp").prop('disabled', true);
            $("#year_of_incorp").val('');

        }
    });
    $("#already_incubated_program").change(function () {

        if (this.value === "yes") {
            $("#program_name").prop('disabled', false);

        } else {
            $("#program_name").prop('disabled', true);

        }
    });

    $("#received_debt_equity").change(function () {
        if (this.value === "yes") {
            $("#amount_debt_equity").prop('disabled', false).prop('required', true);
        } else {
            $("#amount_debt_equity").prop('disabled', true).prop('required', false);
        }
    });
    $("#applicant_type").change(function () {
        if (this.value === "Company") {
            $("#company_name").prop('disabled', false);
            $("#cin_field").prop('disabled', false);
            $("#company_pan_number").prop('disabled', false);
            $("#company_full_address").prop('disabled', false);
            $("#image").prop('disabled', false);

        } else if (this.value === "Individual") {
            $("#company_name").prop('disabled', false);
            $("#cin_field").prop('disabled', true);
            $("#company_pan_number").prop('disabled', true);
            $("#company_full_address").prop('disabled', false);
            $("#image").prop('disabled', false);

        } else {
            $("#company_name").prop('disabled', false);
            $("#cin_field").prop('disabled', true); //enable the input field
            $("#company_pan_number").prop('disabled', true);
            $("#company_full_address").prop('disabled', false);
            $("#image").prop('disabled', false);
        }


    });


});

$(document).ready(function () {
    $('#cin_field').on('input', function () {
        var cin = $(this).val();
        var company_pan_number = $('#company_pan_number').val();

        if (cin.length > 0) {

            $.ajax({
                url: '/check-cin',
                type: 'POST',
                data: {
                    _token: window.SIICPortal.csrfToken,
                    cin: cin
                },
                success: function (response) {
                    if (response.exists) {
                        alert('You have already applied within the last 3 months and cannot submit a new application before 3 months.');
                        $('#cin_field').val('');
                        $('#company_pan_number').val('');

                    } else {
                        // Handle any other success logic here
                    }
                },
                error: function (error) {
                    console.error("Error checking CIN number:", error);
                }
            });
        }
    });
});
 
$(document).ready(function () {

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function isValidPAN(pan) {
        return /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/.test(pan);
    }

    $(document).on('blur', '.partner-email, .partner-pan', function () {

        const $row = $(this).closest('tr');
        const emailInput = $row.find('.partner-email');
        const panInput = $row.find('.partner-pan');

        const email = emailInput.val().trim();
        const panNo = panInput.val().trim().toUpperCase();

        // ❌ If neither email nor PAN is valid, do nothing
        if (!isValidEmail(email) && !isValidPAN(panNo)) {
            return;
        }

        $.ajax({
            url: '/check-pan-email',
            type: 'POST',
            data: {
                _token: window.SIICPortal.csrfToken,
                email: isValidEmail(email) ? email : null,
                pan_no: isValidPAN(panNo) ? panNo : null
            },
            success: function (response) {

                if (response.founder_exists) {
                    alert('An application with this co-founder email already exists. Please enter a different email ID.');
                    emailInput.val('');
                }

                if (response.recent_application) {
                    alert('This user has already applied within the last 3 months.');
                    panInput.val('');
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
            }
        });
    });

});

function addRow() {
    // Create a new fieldset
    var newFieldset = $('<fieldset class="border p-2">' +
        '<legend class="w-auto">New Funds Raised Till Date * INR (in lakhs)</legend>' +
        '<div class="row" style="text-align: left;">' +
        '<div class="col-md-12">' +
        '<table class="table table-hover table-white">' +
        '<tbody>' +
        '<tr>' +
        '<td colspan="3"><label for="source">Source:</label><input class="form-control" type="text" maxlength="250" placeholder="Please enter some text" name="source[]" ></td>' +
        '</tr>' +
        '<tr>' +
        '<td><label for="source">Equity(INR):</label><input class="form-control funding-number-input" style="width: 100%;" type="text" maxlength="10" placeholder="Please enter a number" value="0" name="equity[]"></td>' +
        '<td><label for="source">Debt(INR):</label><input class="form-control funding-number-input" style="width: 100%;" type="text" maxlength="10" placeholder="Please enter a number" value="0" name="debt[]"></td>' +
        '<td><label for="source">Grant(INR):</label><input class="form-control funding-number-input" style="width: 100%;" type="text" maxlength="10" placeholder="Please enter a number" value="0" name="grant[]"></td>' +
        '</tr>' +
        '<tr>' +
        '<td><button class="btn btn-danger delete-row-btn" type="button">Delete Row</button></td>' +
        '<td></td>' +
        '<td></td>' +
        '</tr>' +
        '</tbody>' +
        '</table>' +
        '</div>' +
        '</div>' +
        '</fieldset>');

    // Append the new fieldset to the container
    $('#container').append(newFieldset);
}

function deleteRow(button) {
    // Remove the parent fieldset when the "Delete Row" button is clicked
    $(button).closest('fieldset').remove();
}

document.addEventListener('DOMContentLoaded', function () {
    var mobileSidebarClose = document.querySelector('.sidebar-mobile-close');
    if (mobileSidebarClose) {
        mobileSidebarClose.addEventListener('click', function () {
            document.documentElement.classList.remove('menu-opened');
            document.querySelector('.main-wrapper')?.classList.remove('slide-nav');
            document.querySelector('.sidebar-overlay')?.classList.remove('opened');
        });
    }

    var applicationForm = document.getElementById('applicationForm');
    if (!applicationForm) return;
    var formSteps = Array.prototype.slice.call(document.querySelectorAll('.form-step'));
    var stepIndicators = Array.prototype.slice.call(document.querySelectorAll('.progress-step'));
    var currentStep = 0;
    var requiredFields = [
        'applicant_type', 'company_name', 'company_full_address', 'already_incubated',
        'iitk_alumni', 'already_incubated_program', 'partner_name', 'partner_contactNumber',
        'partner_email', 'partner_pan', 'partner_cv', 'partner_kyc', 'problem_headline',
        'solution_description', 'company_vision', 'business_model', 'intellectual_property',
        'business_potential', 'company_sectors', 'investment_interest', 'exit_offer',
        'suitable_reason', 'specific_support_needed', 'video_url_link', 'presentation_file', 'info_file'
    ];
    var fieldLabels = {
        applicant_type: 'Applicant type', company_name: 'Company name', cin_field: 'CIN',
        company_pan_number: 'Company PAN', company_full_address: 'Registered address',
        already_incubated: 'Incubation association', year: 'Year of association',
        incubated_name: 'TBI/Incubator name', iitk_alumni: 'IITK Alumni/FEP status',
        already_incubated_program: 'Program selection', program_name: 'Program name',
        partner_name: 'Founder name', partner_contactNumber: 'Founder contact number',
        partner_email: 'Founder email', partner_pan: 'Founder PAN', partner_cv: 'Founder CV',
        partner_kyc: 'Founder KYC', problem_headline: 'Problem statement',
        solution_description: 'Proposed solution', company_vision: 'Vision statement',
        business_model: 'Business model', intellectual_property: 'IP and patent status',
        business_potential: 'Scaling potential', company_sectors: 'Industry and sub-category',
        investment_interest: 'Investment interests and awards', exit_offer: 'Exit offer',
        suitable_reason: 'Team suitability', specific_support_needed: 'Support required',
        video_url_link: 'Video URL', presentation_file: 'Pitch deck', info_file: 'DPIIT certificate',
        website_link: 'Website URL', partner_linkedIn: 'LinkedIn URL'
    };

    function baseName(field) {
        return (field.name || '').replace(/\[\]$/, '');
    }

    function isEmpty(field) {
        return field.type === 'file' ? !field.files.length : !String(field.value || '').trim();
    }

    function isRequired(field) {
        var name = baseName(field);
        if (requiredFields.indexOf(name) !== -1) return true;
        if (name === 'cin_field' || name === 'company_pan_number') {
            return document.getElementById('applicant_type').value === 'Company';
        }
        if (name === 'year' || name === 'incubated_name') {
            return document.getElementById('already_incubated').value === 'yes';
        }
        if (name === 'program_name') {
            return document.getElementById('already_incubated_program').value === 'yes';
        }
        return false;
    }

    function validUrl(value) {
        try {
            var url = new URL(value);
            return url.protocol === 'http:' || url.protocol === 'https:';
        } catch (error) {
            return false;
        }
    }

    function setFieldState(field, message) {
        var existingError = field.parentElement.querySelector('.realtime-error[data-for="' + baseName(field) + '"]');
        if (existingError) existingError.remove();

        field.classList.remove('is-invalid-field', 'is-valid-field');
        if (message) {
            field.classList.add('is-invalid-field');
            var errorElement = document.createElement('small');
            errorElement.className = 'realtime-error';
            errorElement.dataset.for = baseName(field);
            errorElement.textContent = message;
            field.insertAdjacentElement('afterend', errorElement);
            return false;
        }

        if (!isEmpty(field)) field.classList.add('is-valid-field');
        return true;
    }

    function validateField(field) {
        if (!field.name || field.disabled || field.type === 'hidden' || field.type === 'submit' || field.type === 'button') {
            return true;
        }

        var name = baseName(field);
        var value = String(field.value || '').trim();
        var label = fieldLabels[name] || 'This field';

        if (isRequired(field) && isEmpty(field)) {
            return setFieldState(field, label + ' is required.');
        }
        if (isEmpty(field)) return setFieldState(field, '');

        if (field.maxLength > 0 && value.length > field.maxLength) {
            return setFieldState(field, label + ' must not exceed ' + field.maxLength + ' characters.');
        }
        if ((name === 'company_pan_number' || name === 'partner_pan') && !/^[A-Z]{5}[0-9]{4}[A-Z]$/.test(value.toUpperCase())) {
            return setFieldState(field, label + ' must be in the format ABCDE1234F.');
        }
        if (name === 'cin_field' && !/^[A-Z0-9]{21}$/.test(value.toUpperCase())) {
            return setFieldState(field, 'CIN must contain exactly 21 letters and numbers.');
        }
        if (name === 'partner_contactNumber' && !/^[6-9][0-9]{9}$/.test(value)) {
            return setFieldState(field, 'Enter a valid 10-digit Indian mobile number.');
        }
        if (name === 'partner_email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            return setFieldState(field, 'Enter a valid email address.');
        }
        if (['website_link', 'video_url_link', 'partner_linkedIn'].indexOf(name) !== -1 && !validUrl(value)) {
            return setFieldState(field, label + ' must begin with http:// or https://.');
        }
        if (['equity', 'debt', 'grant'].indexOf(name) !== -1 && (!/^\d+$/.test(value) || Number(value) < 0)) {
            return setFieldState(field, 'Enter a valid non-negative whole number.');
        }
        if (field.type === 'file') {
            var file = field.files[0];
            var isLogo = name === 'images';
            var allowedTypes = isLogo ? ['image/png', 'image/jpeg'] : ['application/pdf'];
            var maxBytes = isLogo ? 512 * 1024 : (name === 'presentation_file' ? 5 * 1024 * 1024 : (name === 'info_file' ? 3 * 1024 * 1024 : 1024 * 1024));
            if (allowedTypes.indexOf(file.type) === -1) {
                return setFieldState(field, isLogo ? 'Upload a PNG, JPG or JPEG image.' : 'Upload a PDF file only.');
            }
            if (file.size > maxBytes) {
                return setFieldState(field, label + ' exceeds the allowed file size.');
            }
        }

        if (name === 'company_pan_number' || name === 'partner_pan' || name === 'cin_field') {
            field.value = value.toUpperCase();
        }
        return setFieldState(field, '');
    }

    function getCardTop() {
        var card = document.querySelector('.application-card');
        if (!card) {
            card = applicationForm;
        }
        if (!card) return 0;
        var rect = card.getBoundingClientRect();
        var currentY = window.pageYOffset || document.documentElement.scrollTop;
        return Math.max(0, Math.ceil(rect.top + currentY));
    }

    var isAutoScrolling = false;
    var scrollEndTimeout = null;

    function smoothScrollTo(targetY, callback) {
        targetY = Math.max(0, Math.round(targetY));
        var currentY = Math.round(window.pageYOffset || document.documentElement.scrollTop);

        if (Math.abs(currentY - targetY) < 3) {
            if (callback) callback();
            return;
        }

        isAutoScrolling = true;
        if (scrollEndTimeout) clearTimeout(scrollEndTimeout);

        try {
            window.scrollTo({
                top: targetY,
                behavior: 'smooth'
            });
        } catch (err) {
            window.scrollTo(0, targetY);
        }

        var startTime = Date.now();
        var checkInterval = setInterval(function () {
            var nowY = Math.round(window.pageYOffset || document.documentElement.scrollTop);
            var elapsed = Date.now() - startTime;
            if (Math.abs(nowY - targetY) < 3 || elapsed > 700) {
                clearInterval(checkInterval);
                scrollEndTimeout = setTimeout(function () {
                    isAutoScrolling = false;
                    if (callback) callback();
                }, 50);
            }
        }, 25);
    }

    function showStep(stepIndex) {
        currentStep = Math.max(0, Math.min(stepIndex, formSteps.length - 1));

        formSteps.forEach(function (step, index) {
            step.classList.toggle('active', index === currentStep);
        });

        stepIndicators.forEach(function (indicator, index) {
            indicator.classList.toggle('active', index === currentStep);
            indicator.classList.toggle('completed', index < currentStep);
        });

        smoothScrollTo(getCardTop());
    }

    function validateStep(stepIndex) {
        var fields = formSteps[stepIndex].querySelectorAll('input, select, textarea');
        var firstInvalid = null;
        var valid = true;
        for (var i = 0; i < fields.length; i++) {
            if (!validateField(fields[i])) {
                valid = false;
                if (!firstInvalid) firstInvalid = fields[i];
            }
        }
        if (firstInvalid) {
            firstInvalid.focus({ preventScroll: true });
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return valid;
    }

    applicationForm.addEventListener('focusout', function (event) {
        if (event.target.matches('input, select, textarea')) validateField(event.target);
    });

    applicationForm.addEventListener('input', function (event) {
        if (event.target.classList.contains('is-invalid-field')) validateField(event.target);
    });

    applicationForm.addEventListener('change', function (event) {
        if (event.target.matches('input, select, textarea')) validateField(event.target);
        if (['applicant_type', 'already_incubated', 'already_incubated_program'].indexOf(event.target.id) !== -1) {
            applicationForm.querySelectorAll('input, select, textarea').forEach(function (field) {
                if (!field.disabled) validateField(field);
            });
        }
    });

    document.querySelectorAll('.next-step').forEach(function (button) {
        button.addEventListener('click', function () {
            if (validateStep(currentStep)) {
                showStep(currentStep + 1);
            }
        });
    });

    document.querySelectorAll('.prev-step').forEach(function (button) {
        button.addEventListener('click', function () {
            showStep(currentStep - 1);
        });
    });

    applicationForm.addEventListener('submit', function (event) {
        for (var i = 0; i < formSteps.length; i++) {
            if (!validateStep(i)) {
                event.preventDefault();
                showStep(i);
                return;
            }
        }
        document.getElementById('submit').setAttribute('disabled', 'true');
    });

    var serverErrors = window.SIICPortal.validationErrors;
    Object.keys(serverErrors).forEach(function (errorKey) {
        var match = errorKey.match(/^(.+)\.(\d+)$/);
        var name = match ? match[1] : errorKey;
        var index = match ? Number(match[2]) : 0;
        var fields = applicationForm.querySelectorAll('[name="' + name + '"], [name="' + name + '[]"]');
        if (fields[index]) setFieldState(fields[index], serverErrors[errorKey][0]);
    });

    var firstServerInvalid = applicationForm.querySelector('.is-invalid-field');
    if (firstServerInvalid) {
        var invalidStep = formSteps.findIndex(function (step) { return step.contains(firstServerInvalid); });
        if (invalidStep >= 0) showStep(invalidStep);
    }

    var lastWheelTime = 0;
    var wheelStartScrollY = 0;

    window.addEventListener('wheel', function (e) {
        if (Math.abs(e.deltaY) < 2) return;

        var now = Date.now();
        var currentY = window.pageYOffset || document.documentElement.scrollTop;
        var cardTop = getCardTop();

        if (now - lastWheelTime > 160) {
            wheelStartScrollY = currentY;
        }
        lastWheelTime = now;

        if (isAutoScrolling) {
            e.preventDefault();
            return;
        }

        // In header zone:
        if (currentY < cardTop - 15) {
            if (e.deltaY > 0) {
                e.preventDefault();
                smoothScrollTo(cardTop);
                return;
            }
            if (e.deltaY < 0 && currentY > 5) {
                e.preventDefault();
                smoothScrollTo(0);
            }
        } else {
            // At or near form top, scrolling up:
            if (currentY <= cardTop + 8 && e.deltaY < 0) {
                if (wheelStartScrollY > cardTop + 50) {
                    return; // Let user finish scrolling to the top of the form first
                }
                e.preventDefault();
                smoothScrollTo(0);
            }
        }
    }, { passive: false });

    var touchStartY = 0;
    var touchStartScrollY = 0;

    window.addEventListener('touchstart', function (e) {
        if (e.touches.length === 1) {
            touchStartY = e.touches[0].clientY;
            touchStartScrollY = window.pageYOffset || document.documentElement.scrollTop;
        }
    }, { passive: true });

    window.addEventListener('touchend', function (e) {
        if (isAutoScrolling) return;
        if (e.changedTouches.length !== 1) return;

        var touchEndY = e.changedTouches[0].clientY;
        var deltaY = touchStartY - touchEndY; // > 0 means swiped up (scroll down)
        var cardTop = getCardTop();

        if (Math.abs(deltaY) < 18) return;

        if (deltaY > 0 && touchStartScrollY < cardTop - 15) {
            smoothScrollTo(cardTop);
        } else if (deltaY < 0 && touchStartScrollY <= cardTop + 10) {
            smoothScrollTo(0);
        }
    }, { passive: true });

    window.addEventListener('keydown', function (e) {
        if (isAutoScrolling) return;
        var activeTag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
        if (activeTag === 'input' || activeTag === 'textarea' || activeTag === 'select') return;

        var currentY = window.pageYOffset || document.documentElement.scrollTop;
        var cardTop = getCardTop();

        if ((e.key === 'ArrowDown' || e.key === 'PageDown' || e.key === ' ') && currentY < cardTop - 15) {
            e.preventDefault();
            smoothScrollTo(cardTop);
        } else if ((e.key === 'ArrowUp' || e.key === 'PageUp') && currentY <= cardTop + 8 && currentY > 5) {
            e.preventDefault();
            smoothScrollTo(0);
        }
    });

    var scrollSnapTimer = null;
    window.addEventListener('scroll', function () {
        if (isAutoScrolling) return;

        clearTimeout(scrollSnapTimer);
        scrollSnapTimer = setTimeout(function () {
            var currentY = window.pageYOffset || document.documentElement.scrollTop;
            var cardTop = getCardTop();

            if (currentY > 15 && currentY < cardTop - 15) {
                if (currentY >= cardTop * 0.45) {
                    smoothScrollTo(cardTop);
                } else {
                    smoothScrollTo(0);
                }
            }
        }, 140);
    }, { passive: true });
});

var rowIdx = 2;
$("#addBtn").on("click", function () {
    // Adding a row inside the tbody.
    $("#tableEstimate tbody").append(`
      <tr id="R${++rowIdx}">
    <td class="row-index text-left" style="width: 2%;"><p>${rowIdx}</p></td>
    <td style="width: 18%;"><input class="form-control" style="width: 100%;" type="text" maxlength="250" placeholder="Enter Name" name="partner_name[]"></td>
    <td style="width: 13%;"><input class="form-control partner-contact-input" style="width: 100%;" type="text" placeholder="Contact No" name="partner_contactNumber[]" pattern="[6789][0-9]{9}"></td>
    <td style="width: 18%;"><input class="form-control" style="width: 100%;" type="email" placeholder="Email-Id" name="partner_email[]"></td>
    <td style="width: 13%;"><input class="form-control " style="width: 100%;" type="text" maxlength="10" placeholder="Pan No." pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" name="partner_pan[]"></td>
    <td style="width: 10%;"><input class="form-control" style="width: 100%;" type="text" placeholder="LinkedIn URL" name="partner_linkedIn[]"></td>
    <td style="width: 13%;"><input type="file" name="partner_cv[]" id="partner_cv" class="form-control" style="height: 43px;" accept="application/pdf" /></td>
    <td style="width: 13%;"><input type="file" name="partner_kyc[]" id="partner_kyc" class="form-control" style="height: 43px;" accept="application/pdf" /></td>
    <td style="width: 8%;"><a href="javascript:void(0)" class="text-danger font-18 remove" title="Remove"><i class="fa fa-trash-o"></i></a></td>
</tr>
`);
});

$("#tableEstimate tbody").on("click", ".remove", function () {
    // Getting all the rows next to the row
    // containing the clicked button
    var child = $(this).closest("tr").nextAll();
    // Iterating across all the rows
    // obtained to change the index
    child.each(function () {
        // Getting <tr> id.
        var id = $(this).attr("id");

        // Getting the <p> inside the .row-index class.
        var idx = $(this).children(".row-index").children("p");

        // Gets the row number from <tr> id.
        var dig = parseInt(id.substring(1));

        // Modifying row index.
        idx.html(`${dig - 1}`);

        // Modifying row id.
        $(this).attr("id", `R${dig - 1}`);
    });

    // Removing the current row.
    $(this).closest("tr").remove();

    // Decreasing total number of rows by 1.
    rowIdx--;
});

$("#tableEstimate tbody").on("input", ".unit_price", function () {
    var unit_price = parseFloat($(this).val());
    var qty = parseFloat($(this).closest("tr").find(".qty").val());
    var total = $(this).closest("tr").find(".total");
    total.val(unit_price * qty);

    calc_total();
});

$("#tableEstimate tbody").on("input", ".qty", function () {
    var qty = parseFloat($(this).val());
    var unit_price = parseFloat($(this).closest("tr").find(".unit_price").val());
    var total = $(this).closest("tr").find(".total");
    total.val(unit_price * qty);
    calc_total();
});

function calc_total() {
    var sum = 0;
    $(".total").each(function () {
        sum += parseFloat($(this).val());
    });
    $(".subtotal").text(sum);

    var amounts = sum;
    var tax = 100;
    $(document).on("change keyup blur", "#qty", function () {
        var qty = $("#qty").val();
        var discount = $(".discount").val();
        $(".total").val(amounts * qty);
        $("#sum_total").val(amounts * qty);
        $("#tax_1").val((amounts * qty) / tax);
        $("#grand_total").val((parseInt(amounts)) - (parseInt(discount)));
    });
}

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

document.addEventListener('DOMContentLoaded', function () {
    var applicationForm = document.getElementById('applicationForm');
    if (applicationForm) {
        var logoInput = document.getElementById('image');
        if (logoInput) {
            logoInput.addEventListener('change', function () {
                validateFileById('image');
            });
        }

        var companyNameInput = document.getElementById('company_name');
        if (companyNameInput) {
            companyNameInput.addEventListener('keypress', function (event) {
                if (event.key.length === 1 && !/[a-zA-Z0-9-_ .:]/.test(event.key)) {
                    event.preventDefault();
                }
            });
        }

        applicationForm.addEventListener('input', function (event) {
            if (event.target.classList.contains('partner-contact-input')) {
                event.target.value = event.target.value.replace(/[^0-9]/g, '').substring(0, 10);
            }
            if (event.target.classList.contains('funding-number-input')) {
                event.target.value = event.target.value.replace(/[^0-9]/g, '').substring(0, 10);
            }
        });

        var addFundingRowButton = document.getElementById('addFundingRow');
        if (addFundingRowButton) {
            addFundingRowButton.addEventListener('click', addRow);
        }

        var fundingContainer = document.getElementById('container');
        if (fundingContainer) {
            fundingContainer.addEventListener('click', function (event) {
                var deleteButton = event.target.closest('.delete-row-btn');
                if (deleteButton) deleteRow(deleteButton);
            });
        }
    }

    var passwordInput = document.getElementById('password');
    var passwordToggle = document.getElementById('passwordToggle');
    if (passwordInput && passwordToggle && !passwordToggle.dataset.portalBound) {
        passwordToggle.dataset.portalBound = 'true';
        passwordToggle.addEventListener('click', function () {
            var showPassword = passwordInput.type === 'password';
            passwordInput.type = showPassword ? 'text' : 'password';
            passwordToggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            passwordToggle.querySelector('i').className = showPassword ? 'fa fa-eye-slash' : 'fa fa-eye';
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swal === 'undefined' || !window.SIICPortal) return;

    if (window.SIICPortal.successMessage) {
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: window.SIICPortal.successMessage,
            confirmButtonText: 'OK'
        }).then(function () {
            window.location.href = 'https://siicincubator.com/';
        });
        window.setTimeout(function () {
            window.location.href = 'https://siicincubator.com/';
        }, 5000);
    } else if (window.SIICPortal.errorMessage) {
        Swal.fire({ icon: 'error', title: 'Error', text: window.SIICPortal.errorMessage, confirmButtonText: 'OK' });
    } else if (window.SIICPortal.warningMessage) {
        Swal.fire({ icon: 'warning', title: 'Warning', text: window.SIICPortal.warningMessage, confirmButtonText: 'OK' });
    }
});

