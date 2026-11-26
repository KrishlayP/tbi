<!-----------------------------------------------------End Upload Company Logo Modal---------------------------------------------------------->
<!-- <div class="modal" id="uploadCompanyLogoModal" tabindex="-1" aria-labelledby="uploadCompanyLogoModal" aria-hidden="true">
 -->
<div id="uploadCompanyLogoModal" class="modal custom-modal" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Add Logo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('form/updateLogo') }}" id="edit-CompanyProfile" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">
                        <div class="form-group">
                            <label for="companyLogo">Startup Logo</label><em _ngcontent-bbi-c196=""
                                style="color: red;">(only png, jpg, jpeg allowed size - 512kb.)</em>
                            <input type="file" class="form-control" name="company_logo" id="companyLogo"
                                accept="image/*" required>
                        </div>
                        <script>
                            document.getElementById('companyLogo').addEventListener('change', function () {
                                const file = this.files[0];
                                if (file) {
                                    const fileSize = file.size / 1024; // Convert bytes to KB
                                    const fileType = file.type;

                                    const allowedTypes = ['image/png', 'image/jpg', 'image/jpeg'];

                                    // Check file type
                                    if (!allowedTypes.includes(fileType)) {
                                        alert('Only PNG, JPG, and JPEG formats are allowed.');
                                        this.value = ''; // Reset the input
                                        return;
                                    }

                                    // Check file size (limit to 512KB)
                                    if (fileSize > 512) {
                                        alert('File size exceeds 512KB.');
                                        this.value = ''; // Reset the input
                                    }
                                }
                            });
                        </script>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>



<!-----------------------------------------------Modal For Editimg by startup company profile------------------------------------------------------------------------- -->
<div class="modal fade" id="editCompanyProfile" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Company Profile111111</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/editCompanyProfile') }}" id="edit-CompanyProfile" method="POST">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="application_id" name="application_id">
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" value="startup" name="edit_by">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="companyName">Company Name</label>
                                <input type="text" class="form-control" id="companyName" name="company_name"
                                    maxlength="100" placeholder="Enter company Name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="companystage">Company/Startup Stage</label>
                                <select name="companystage" id="companystage" class="form-control" required>
                                    <option value="" disabled selected>Select Stage</option>
                                    <option value="Ideation">Ideation</option>
                                    <option value="Early Stage">Early Stage</option>
                                    <option value="Early Traction">Early Traction</option>
                                    <option value="Go to Market">Go to Market</option>
                                    <option value="MVP">MVP</option>
                                    <option value="Validation">Validation</option>
                                    <option value="Seed">Seed</option>
                                    <option value="Early Stage">Early Stage</option>
                                    <option value="Growth">Growth</option>
                                    <option value="Expansion">Expansion</option>
                                    <option value="Maturity">Maturity</option>
                                    <option value="Exit or Renewal">Exit or Renewal</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="companyEmail">Company Email-Id</label>
                                <input type="email" class="form-control" id="companyEmail" name="company_email"
                                    maxlength="100" placeholder="Enter company email" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="contactNumber">Company's Contact Number</label>
                                <input type="tel" class="form-control" id="contactNumber" name="contact_number"
                                    placeholder="Enter contact number" pattern="[6789][0-9]{9}" required
                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0, 10);">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cin">CIN</label>
                                <input type="text" class="form-control" id="cin" name="cin" placeholder="Enter CIN"
                                    maxlength="21">
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="dpiit">DPIIT</label>
                                <input type="text" class="form-control" id="dpiit" name="dpiit"
                                    placeholder="Enter DPIIT" maxlength="10">
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="companyPan">Company PAN No.</label>
                                <input type="text" class="form-control" id="companyPan" name="company_pan"
                                    placeholder="Enter Company PAN No." maxlength="10"
                                    pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}"
                                    title="Please enter a valid PAN number in the format ABCDE1234F" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="websiteLink">Website Link</label>
                                <input type="url" class="form-control" id="websiteLink" name="website_link"
                                    placeholder="Enter Website Link" required>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="womenPromoter">Women Promoter</label>
                                <select class="form-control" id="womenPromoter_2" name="women_promoter">
                                    <option value="" selected>-- Select --</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>


                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="iitkAlumni">IITK Alumni</label>
                                <input type="text" class="form-control" id="iitkAlumni_2" name="iitk_alumni"
                                    placeholder="Enter IITK Alumni info">
                            </div>
                        </div>
                        
                    </div>
                    <div class="row">
                        <!-- <div class="col-md-6">
                            <div class="form-group">
                                <label for="misLink">MIS-Link</label>
                                <input type="url" class="form-control" id="misLink" name="mis_link" placeholder="Enter MIS-Link" required>
                            </div>
                        </div> -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modeOfIncubation">Mode Of Incubation</label>
                                <select class="form-control" id="modeOfIncubation" name="mode_of_incubation">
                                    <option value="" selected>-- Select --</option>
                                    <option value="Physical">Physical</option>
                                    <option value="Vertual">Vertual</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="companyStatus">Status</label>
                                <select class="form-control" id="companyStatus" name="company_status" disabled>
                                    <option value="New Application">New Application</option>
                                    <option value="Incubated">Incubated</option>
                                    <option value="Graduated">Graduated</option>
                                    <option value="Dropped off">Dropped off</option>
                                </select>

                            </div>
                            <!-- New field for Year of Incorporation -->
                            <div class="form-group">
                                <label for="yearOfIncorporation">Year of Incorporation</label>
                                <input type="date" class="form-control" id="yearOfIncorporation"
                                    name="year_of_incorporation" placeholder="Enter year of incorporation">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="companyDescription">Company Description </label>
                                <textarea class="form-control" id="companyDescription" name="company_description"
                                    rows="5" maxlength="1500" placeholder="Enter company description"
                                    required></textarea>
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-----------------------------------------------Modal For Editimg by PM company profile------------------------------------------------------------------------- -->
<div class="modal fade" id="editCompanyProfileByPM" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Company Profile</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/editCompanyProfile') }}" id="edit-CompanyProfile" method="POST">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="application_id" name="application_id">
                    <input type="hidden" value="PM" name="edit_by">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="companyName">Company Name</label>
                                <input type="text" class="form-control" id="companyName" name="company_name"
                                    maxlength="100" placeholder="Enter company name">
                            </div>
                        </div>
                         <div class="col-md-6">
                            <div class="form-group">
                                <label for="companyAdd">Company Address</label>
                                <input type="text" class="form-control" id="companyAdd" name="company_add"
                                    maxlength="100" placeholder="Enter company name">
                            </div>
                        </div>
                    </div>
                  
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="companyEmail">Company Email-Id</label>
                                <input type="email" class="form-control" id="companyEmail" name="company_email"
                                    placeholder="Enter company email">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="contactNumber">Company's Contact Number</label>
                                <input type="tel" class="form-control" id="contactNumber" name="contact_number"
                                    placeholder="Enter contact number" pattern="[6789][0-9]{9}" 
                                    onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0, 10);">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cin">CIN</label>
                                <input type="text" class="form-control" id="cin" name="cin" placeholder="Enter CIN"
                                    maxlength="21">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="dpiit">DPIIT</label>
                                <input type="text" class="form-control" id="dpiit" name="dpiit"
                                    placeholder="Enter DPIIT" maxlength="10">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                       <div class="col-md-6">
                        <div class="form-group">
                            <label for="companyPan">Company PAN No.</label>
                            <input type="text" class="form-control" id="companyPan" name="company_pan"
                                placeholder="Enter Company PAN No." maxlength="10"
                                pattern="([A-Z]{5}[0-9]{4}[A-Z]{1}|NA)"
                                title="Please enter a valid PAN number in the format ABCDE1234F or 'NA'">
                        </div>
                    </div>

                      <div class="col-md-6">
    <div class="form-group">
        <label for="websiteLink">Website Link</label>
        <input type="text" class="form-control" id="websiteLink" name="website_link"
            placeholder="e.g., https://www.xyz.com">
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('form');

        if (form) {
            form.addEventListener('submit', function (e) {
                const input = document.getElementById('websiteLink');
                let value = input.value.trim();

                // Auto-prepend https:// if protocol is missing
                if (value && !value.startsWith('http://') && !value.startsWith('https://')) {
                    value = 'https://' + value;
                }

                // Simple regex to validate final URL format
                const pattern = /^(https?:\/\/)[^\s/$.?#].[^\s]*$/i;
                if (value && !pattern.test(value)) {
                    e.preventDefault();
                    alert('Please enter a valid URL (e.g., https://www.example.com)');
                    return false;
                }

                input.value = value; // Update input value with prepended protocol
            });
        }
    });
</script>


                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Stage of the startup:</label>
                            <div>
                                <select id="startup_value" name="startup_value" class="form-control">
                                    <option value="">Select Stage</option>
                                    <option value="Pre-Revenue">Pre-Revenue</option>
                                    <option value="Post-Revenue">Post-Revenue</option>
                                    <option value="NA">NA</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                                <label for="companystage">Stage of the Product:</label>
                            <div>
                                <select  id="companystage" name="companystage" class="form-control">
                                    <option value="" disabled selected>Select Stage</option>
                                    <option value="Ideation">Ideation</option>
                                    <option value="Prototype">Prototype</option>
                                    <option value="MVP">Minimum Viable Product (MVP)</option>
                                    <option value="GTM">Go to Market (GTM)</option>
                                    <option value="Scale">Scale and Commercialization</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="womenPromoter">Women Promoter</label>
                                <select class="form-control" id="womenPromoter_1" name="women_promoter">
                                    <option value="" selected>-- Select --</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="womenLedName">Women Led Name</label>
                                <input type="text" class="form-control" id="womenLedName_1" name="women_led_name"
                                    placeholder="Enter Women Led Name" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="iitkAlumni">IITK Alumni</label>
                                <select class="form-control" id="iitkAlumni_1" name="iitk_alumni">
                                    <option value="" disabled selected>Select an option</option>
                                    <option value="Alumni">IITK Alumni</option>
                                    <option value="FEP">FEP</option>
                                    <option value="External">External</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="iitkAlumniName">IITK Alumni Name</label>
                                <input type="text" class="form-control" id="iitkAlumniName_1" name="iitk_alumni_name"
                                    placeholder="Enter IITK Alumni Name" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modeOfIncubation">Mode Of Incubation</label>
                                <select class="form-control" id="modeOfIncubation" name="mode_of_incubation">
                                    <option value="" selected>-- Select --</option>
                                    <option value="Physical">Physical</option>
                                    <option value="Virtual">Virtual</option>
                                </select>
                            </div>
                        </div>
                       
                            <div class="col-md-3">
                                <label for="companyStatus">Status</label>
                                <select class="form-control" id="companyStatus" name="company_status">
                                    <option value="New Application">New Application</option>
                                    <option value="Incubated">Incubated</option>
                                    <option value="Graduated">Graduated</option>
                                    <option value="Dropped off">Dropped off</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Co-Incubation:</label>
                                <select name="already_incubated" id="already_incubated" class=" form-control">
                                    <option value="">Select (If Any)</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>
                        
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="dateOfIncorporation">Date of Incorporation</label>
                                <input type="date" class="form-control" id="dateOfIncorporation" name="date_of_incorporate">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="employmentPermanent">Emp. (Perm.):</label>
                                <input type="number" class="form-control" id="employmentPermanent" name="employment_permanent" 
                                    placeholder="Permanent Count" min="0">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="employmentContractual">Emp. (Contract.):</label>
                                <input type="number" class="form-control" id="employmentContractual" name="employment_contractual" 
                                    placeholder="Contractual Count" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="companyDescription">Company Description<small style="color: red;">(Recommended: up to 1000 characters)</small></label>
                                <textarea class="form-control" id="companyDescription" name="company_description"
                                    rows="10" maxlength="1500" placeholder="Enter company description" ></textarea>
                            </div>
                        </div>
                    </div>



                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
       // alert("ekftoirehgtoirejtoie");
        const womenPromoterField = document.getElementById('womenPromoter_1');
        const womenLedNameField = document.getElementById('womenLedName_1');
        const iitkAlumniField = document.getElementById('iitkAlumni_1');
        const iitkAlumniNameField = document.getElementById('iitkAlumniName_1');

        womenPromoterField.addEventListener('change', function () {
           // alert("kjewfrewiuhfeiuwhreoi");
            womenLedNameField.disabled = this.value !== 'Yes';
        });

        iitkAlumniField.addEventListener('change', function () {
            iitkAlumniNameField.disabled = this.value === 'None' || this.value === 'FEP';
        });
    });
</script>


<!-- -------------------------------------------------------------------------------EditFunder Profile Modal---------------------------------------------------->
<div class="modal fade" id="editFounderModal" tabindex="-1" aria-labelledby="editeditFounderModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editeditFounderModalLabel">Edit Founder Profile</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/editFounderProfile') }}" id="edit-CompanyProfile" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" value="edit" name="type">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" class="id" name="id">
                    <input type="hidden" class="modal_ref_no" name="ref_no">

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="profileName">Name</label>
                            <input type="text" class="form-control" id="profileName" name="name" maxlength="100"
                                value="" >
                            <!-- Set max length as needed -->
                        </div>
                        <div class="form-group col-md-6">
                            <label for="fatherName">Father's Name</label>
                            <input type="text" class="form-control" id="fatherName" name="father_name" maxlength="100"
                                value="">
                            <!-- Set max length as needed -->
                        </div>
                    </div>

                    <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="profileEmail">Email</label>
                        <input type="email" class="form-control" id="profileEmail" name="email" maxlength="254" value="">
                    </div>

                        <div class="form-group col-md-6">
                            <label for="contactNumber">Contact Number</label>
                            <input type="text" class="form-control" id="contactNumber" name="contact_number"
                                pattern="[6789][0-9]{9}"
                                onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0, 10);" value="">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="alternateContactNumber">Alternate Contact Number</label>
                            <input type="text" class="form-control" id="alternateContactNumber"
                                name="alternate_contact_number" pattern="[6789][0-9]{9}"
                                onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0, 10);" value="">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="panNumber">PAN No</label>
                            <input type="text" class="form-control" id="panNumber" name="pan_number" value=""
                                maxlength="10">
                        </div>

                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="highestQualification">Highest Qualification</label>
                            <input type="text" class="form-control" id="highestQualification"
                                name="highest_qualification" value="" maxlength="100">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="workExperience">Work Experience (In Years)</label>
                            <input type="number" class="form-control" id="workExperience" name="work_experience"
                                value="" maxlength="10">
                        </div>

                    </div>
                    <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="onboardingDate">Onboarding Date</label>
                        <input type="date" class="form-control" id="onboardingDate" name="onboarding_date">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="domainExpertise">Domain Expertise</label>
                            <input type="text" class="form-control" id="domainExpertise" name="domain_expertise"
                                value="" maxlength="100">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="fullTimeInVenture">Full Time In Venture</label>
                            <select class="form-control" id="fullTimeInVenture" name="full_time_in_venture" value="">
                                <option value="" selected>Select an option</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="linkedinProfile">LinkedIn Profile URL</label>
                            <input type="url" class="form-control" id="linkedinProfile" name="linkedin_profile_url"
                                value="" maxlength="2048">
                        </div>

                    </div>
                    
                    <div class="form-row">
                    <div class="form-group col-md-6">
                            <label for="din">DIN</label>
                            <input type="text" class="form-control" id="din" name="din" value="" maxlength="8">
                        </div>
                        

                        <div class="form-group col-md-6">
                            <label for="dob">Date of Birth</label>
                            <input type="date" class="form-control" id="dob" name="dob" value="" >
                        </div>

                        <script>
                            function validateFileSize() {
                                const fileInput = document.getElementById('kyc');
                                const file = fileInput.files[0];
                                const maxSize = 1 * 1024 * 1024; // 1 MB in bytes

                                if (file && file.size > maxSize) {
                                    alert('File size must be less than 1 MB.');
                                    fileInput.value = ''; // Clear the input
                                }
                            }
                        </script>


                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="address">Address</label>
                            <input type="text" class="form-control" id="address" name="address" value="" maxlength="200">
                        </div>

                        <div class="form-group col-md-6">
                        <label for="position">Position</label>
                        <select class="form-control" name="position">
                            <option value="">Select Position</option>
                            <option value="Co-founder">Co-founder</option>
                            <option value="Director">Director</option>
                            <option value="Promoter">Promoter</option>
                        </select>

                        </div>

                    </div>
                    <div class="form-row">
                    
                        <div class="form-group col-md-6">
                            <label for="founderImage">Profile Image</label>
                            <em style="color: red;">(only png, jpg, jpeg allowed size - 512kb)</em>
                            <input type="file" class="form-control" id="profile_image1" name="profile_image"
                                accept=".jpg, .jpeg, .png">
                        </div>

                        <script>
                            document.getElementById('profile_image1').addEventListener('change', function () {
                                const file = this.files[0];
                                if (file) {
                                    const fileType = file.type;
                                    const fileSize = file.size / 1024; // Convert bytes to KB

                                    // Check if the file is a valid image type (JPG, PNG, JPEG)
                                    const validImageTypes = ['image/jpeg', 'image/png'];
                                    if (!validImageTypes.includes(fileType)) {
                                        alert('Invalid file type. Please upload a PNG, JPG, or JPEG image.');
                                        this.value = ''; // Clear the input field
                                        return;
                                    }

                                    // Check if the file size exceeds 512 KB
                                    if (fileSize > 512) {
                                        alert('File size exceeds 512 KB. Please upload a smaller image.');
                                        this.value = ''; // Clear the input field
                                    }
                                }
                            });
                        </script>
                         <div class="form-group col-md-6">
                               <label for="idProofUpload">Adhar</label><em style="color: red;">(less than 1 mb)</em>
                               <input type="file" class="form-control" id="idProofUpload" name="founder_adhar"
                                   accept="application/pdf">
                           </div>
   
                           <script>
                               document.getElementById('idProofUpload').addEventListener('change', function () {
                                   const file = this.files[0]; // Get the file from input
                                   if (file) {
                                       const fileType = file.type; // Get file type
                                       const fileSize = file.size / 1024 / 1024; // Convert file size to MB
   
                                       // Validate if the file is a PDF
                                       if (fileType !== 'application/pdf') {
                                           alert('Invalid file type. Please upload a PDF file.');
                                           this.value = ''; // Clear the input
                                           return;
                                       }
   
                                       // Validate if the file size is less than 1MB
                                       if (fileSize > 1) {
                                           alert('File size exceeds 1MB. Please upload a smaller file.');
                                           this.value = ''; // Clear the input
                                       }
                                   }
                               });
                           </script>
                
                    </div>

                    <div class="form-row">
                                         
                        <div class="form-group col-md-6">
                            <label for="cv">CV</label><em style="color: red;">(less than 1 mb)</em>
                            <input type="file" class="form-control" id="cv" name="cv" accept="application/pdf"
                                onchange="validateFileSize1()">
                        </div>

                        <script>
                            function validateFileSize1() {
                                const fileInput = document.getElementById('cv');
                                const file = fileInput.files[0];
                                const maxSize = 1 * 1024 * 1024; // 1 MB in bytes

                                if (file && file.size > maxSize) {
                                    alert('File size must be less than 1 MB.');
                                    fileInput.value = ''; // Clear the input
                                }
                            }
                        </script>
                            <div class="form-group col-md-6">
                               <label for="kyc">KYC</label><em style="color: red;">(less than 1 mb)</em>
                               <input type="file" class="form-control" id="kyc1" name="kyc" accept="application/pdf">
                               <small id="kyc-error" class="text-danger"></small>
                            </div>
   
                           <script>
                               document.getElementById('kyc1').addEventListener('change', function () {
                                   const file = this.files[0];
                                   const maxSize = 2048 * 1024; // 2048 KB in bytes
   
                                   if (file && file.size > maxSize) {
                                       document.getElementById('kyc-error').textContent = "The KYC file may not be greater than 2048 kilobytes.";
                                       this.value = ''; // Clear the file input
                                   } else {
                                       document.getElementById('kyc-error').textContent = ''; // Clear the error message
                                   }
                               });
                           </script>
                    </div>
                   
                    <div class="form-row">

                    <div class="form-group col-md-6">
                        <label for="shareholderAgreementUpload">Upload Shareholder Agreement</label>
                        <input type="file" class="form-control" id="shareholderAgreementUpload1"
                           name="shareholder_agreement" accept="application/pdf">
                       <small class="form-text text-muted">Max size: 1MB</small>
                   </div> 
                   <script>
                       document.getElementById('shareholderAgreementUpload1').addEventListener('change', function () {
                           const file = this.files[0]; // Get the file from input
                           if (file) {
                               const fileType = file.type; // Get file type
                               const fileSize = file.size / 1024 / 1024; // Convert file size to MB

                               // Validate if the file is a PDF
                               if (fileType !== 'application/pdf') {
                                   alert('Invalid file type. Please upload a PDF file.');
                                   this.value = ''; // Clear the input
                                   return;
                               }

                               // Validate if the file size is less than 1MB
                               if (fileSize > 1) {
                                   alert('File size exceeds 1MB. Please upload a smaller file.');
                                   this.value = ''; // Clear the input
                               }
                           }
                       });
                   </script>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!---------------------------------------------------- View Founder Profile Modal ----------------------------------------------------------->
<div class="modal fade" id="viewProfileModal" tabindex="-1" aria-labelledby="viewProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="w-100 text-center">
                    <!-- Founder's Image -->
                    <div class="mb-3">
                        <img id="founderImage" class="inline-block"
                            src="{{ asset('assets/images/default-entity.png') }}"
                            style="height: 150px; width: 200px; border-radius: 50%; object-fit: contain;"
                            onerror="this.onerror=null;this.src='{{ asset('assets/images/default-entity.png') }}'"
                            alt="Founder Image">
                    </div>
                    <!-- Founder's Name and Email -->
                    <div>
                        <h5 id="founderName" class="modal-title font-weight-bold"></h5>
                        <p id="founderEmail" class="text-muted"></p>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Name:</label>
                            <p id="founderNameDetail"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-bold">DOB:</label>
                            <p id="founderDOB"></p>
                        </div>
                    </div>
                    <div class="row mb-3">

                        <div class="col-md-6">
                            <label class="font-weight-bold">Contact Number:</label>
                            <p id="founderContactNumber"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-bold">PAN No:</label>
                            <p id="founderPAN"></p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Highest Qualification:</label>
                            <p id="founderQualification"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-bold">Work Experience:</label>
                            <p id="founderExperience"></p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Position:</label>
                            <p id="founderRole"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-bold">Domain Expertise:</label>
                            <p id="founderExpertise"></p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="font-weight-bold">Full Time In Venture:</label>
                            <p id="founderFullTime"></p>
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-bold">LinkedIn URL:</label>
                            <p>
                                <a id="founderLinkedin" href="#" target="_blank" style="color: #3F5199;">Not updated yet</a>
                            </p>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<!-------------------------------- Add Co-founder Modal ----------------------------------->
<div class="modal fade" id="addCoFounderModal" tabindex="-1" aria-labelledby="addCoFounderModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCoFounderModalLabel">Add Co-Founder/Director/Promoter</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('form/editFounderProfile') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" value="add" name="type">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" class="id" name="id">
                    <input type="hidden" class="modal_ref_no" name="ref_no">

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="profileName">Name</label>
                            <input type="text" class="form-control" id="profileName" name="name"
                                placeholder="Enter your name" required maxlength="50">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="fatherName">Father's Name</label>
                            <input type="text" class="form-control" id="fatherName" name="fathers_name"
                                placeholder="Enter father's name" maxlength="50">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="profileEmail">Email</label>
                            <input type="email" class="form-control" id="profileEmail" name="email"
                                placeholder="Enter email" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="contactNumber">Contact Number</label>
                            <input type="tel" class="form-control" id="contactNumber" name="contact_number"
                                placeholder="Enter contact number" pattern="[6789][0-9]{9}"
                                onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0, 10);" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="alternateContactNumber">Alternate Contact Number</label>
                            <input type="tel" class="form-control" id="alternateContactNumber" name="alternate_contact"
                                placeholder="Enter alternate contact number"
                                onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').substring(0, 10);"
                                pattern="[6789][0-9]{9}">
                        </div>
                    
                        <div class="form-group col-md-6">
                            <label for="panNumber">PAN No</label>
                            <input type="text" class="form-control" id="panNumber" name="pan_no" value=""
                                maxlength="10" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="highestQualification">Highest Qualification</label>
                            <input type="text" class="form-control" id="highestQualification"
                                name="highest_qualification" placeholder="Enter highest qualification" maxlength="100">
                        </div>


                        <div class="form-group col-md-6">
                            <label for="workExperience">Work Experience (In Years)</label>
                            <input type="number" class="form-control" id="workExperience" name="work_experience"
                                maxlength="10" placeholder="Enter work experience">
                        </div>
                    </div>
                    <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="onboardingDate">Onboarding Date</label>
                        <input type="date" class="form-control" id="onboardingDate" name="onboarding_date">
                    
                    </div>
                        <div class="form-group col-md-6">
                            <label for="domainExpertise">Domain Expertise</label>
                            <input type="text" class="form-control" id="domainExpertise" name="domain_expertise"
                                maxlength="150" placeholder="Enter domain expertise">
                        </div>
                    </div>
                    <div class="form-row">
                        
                        <div class="form-group col-md-6">
                            <label for="fullTimeInVenture">Full Time In Venture</label>
                            <select class="form-control" id="fullTimeInVenture" name="full_time_in_venture" value="">
                                <option value="" selected>Select an option</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <script>
                            document.getElementById('profileImage').addEventListener('change', function () {
                                const file = this.files[0];
                                if (file) {
                                    const fileSize = file.size / 1024 / 1024; // Convert bytes to MB
                                    if (fileSize > 2) {
                                        alert('File size exceeds 2 MB. Please upload a smaller image.');
                                        this.value = ''; // Clear the input field
                                    }
                                }
                            });
                        </script>
              
                    <div class="form-group col-md-6">
                            <label for="linkedinProfile">LinkedIn Profile URL</label>
                            <input type="url" class="form-control" id="linkedinProfile" name="linkedin_profile_url"
                                value="" maxlength="2048" >
                        </div>
                    </div>
                    <div class="form-row">
                    <div class="form-group col-md-6">
                            <label for="din">DIN</label>
                            <input type="text" class="form-control" id="din" name="din" value="" maxlength="8">
                        </div>
                        

                        <div class="form-group col-md-6">
                            <label for="dob">Date of Birth</label>
                            <input type="date" class="form-control" id="dob" name="dob" value="">
                        </div>

                        <script>
                            function validateFileSize() {
                                const fileInput = document.getElementById('kyc');
                                const file = fileInput.files[0];
                                const maxSize = 1 * 1024 * 1024; // 1 MB in bytes

                                if (file && file.size > maxSize) {
                                    alert('File size must be less than 1 MB.');
                                    fileInput.value = ''; // Clear the input
                                }
                            }
                        </script>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="address">Address</label>
                            <input type="text" class="form-control" id="address" name="address" value="" maxlength="200">
                        </div>

                        <div class="form-group col-md-6">
                        <label for="position">Position</label>
                        <select class="form-control" name="position" id="position">
                            <option value="">Select Position</option>
                            <option value="Co-founder">Co-founder</option>
                            <option value="Director">Director</option>
                            <option value="Promoter">Promoter</option>
                        </select>

                        </div>

                    </div>
                    <div class="form-row">
                                   
                    <div class="form-group col-md-6">
                            <label for="profileImage">Profile Image</label>
                            <em style="color: red;">(max size - 512kb)</em>
                            <input type="file" class="form-control" id="profile_image" name="profile_image"
                                accept=".jpg, .jpeg, .png">
                        </div>

                        <script>
                            document.getElementById('profile_image').addEventListener('change', function () {
                                const file = this.files[0];
                                if (file) {
                                    const fileType = file.type;
                                    const fileSize = file.size / 1024; // Convert bytes to KB

                                    // Check if the file is a valid image type (JPG, PNG, JPEG)
                                    const validImageTypes = ['image/jpeg', 'image/png'];
                                    if (!validImageTypes.includes(fileType)) {
                                        alert('Invalid file type. Please upload a PNG, JPG, or JPEG image.');
                                        this.value = ''; // Clear the input field
                                        return;
                                    }

                                    // Check if the file size exceeds 512 KB
                                    if (fileSize > 512) {
                                        alert('File size exceeds 512KB. Please upload a smaller image.');
                                        this.value = ''; // Clear the input field
                                    }
                                }
                            });
                        </script>
                         <div class="form-group col-md-6">

                        <label for="idProofUpload">Adhar</label><em style="color: red;">(less than 1 mb)</em>
                        <input type="file" class="form-control" id="idProofUpload1" name="founder_adhar"
                            accept="application/pdf">
                        </div>

                        <script>
                        document.getElementById('idProofUpload1').addEventListener('change', function () {
                            const file = this.files[0]; // Get the file from input
                            if (file) {
                                const fileType = file.type; // Get file type
                                const fileSize = file.size / 1024 / 1024; // Convert file size to MB

                                // Validate if the file is a PDF
                                if (fileType !== 'application/pdf') {
                                    alert('Invalid file type. Please upload a PDF file.');
                                    this.value = ''; // Clear the input
                                    return;
                                }

                                // Validate if the file size is less than 1MB
                                if (fileSize > 1) {
                                    alert('File size exceeds 1MB. Please upload a smaller file.');
                                    this.value = ''; // Clear the input
                                }
                            }
                        });
                        </script>       
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="cv">CV</label><em style="color: red;">(less than 1 mb)</em>
                            <input type="file" class="form-control" id="cf_cv" name="cv" accept="application/pdf">
                        </div>

                        <script>
                            document.getElementById('cf_cv').addEventListener('change', function () {
                                const file = this.files[0]; // Get the file from input
                                if (file) {
                                    const fileType = file.type; // Get file type
                                    const fileSize = file.size / 1024 / 1024; // Convert file size to MB

                                    // Validate if file is PDF
                                    if (fileType !== 'application/pdf') {
                                        alert('Invalid file type. Please upload a PDF file.');
                                        this.value = ''; // Clear the input
                                        return;
                                    }

                                    // Validate if file size is less than 1MB
                                    if (fileSize > 1) {
                                        alert('File size exceeds 1MB. Please upload a smaller file.');
                                        this.value = ''; // Clear the input
                                    }
                                }
                            });
                        </script>
                     <div class="form-group col-md-6">
                                <label for="kyc">KYC</label><em style="color: red;">*(less than 1 mb)</em>
                                <input type="file" class="form-control" id="cf_kyc" name="kyc" accept="application/pdf"
                                    required>
                        </div>
                        <script>
                            document.getElementById('cf_kyc').addEventListener('change', function () {
                                const file = this.files[0]; // Get the file from input
                                if (file) {
                                    const fileType = file.type; // Get file type
                                    const fileSize = file.size / 1024 / 1024; // Convert file size to MB

                                    // Validate if file is PDF
                                    if (fileType !== 'application/pdf') {
                                        alert('Invalid file type. Please upload a PDF file.');
                                        this.value = ''; // Clear the input
                                        return;
                                    }

                                    // Validate if file size is less than 1MB
                                    if (fileSize > 1) {
                                        alert('File size exceeds 1MB. Please upload a smaller file.');
                                        this.value = ''; // Clear the input
                                    }
                                }
                            });
                        </script>
                    </div>
                                      
                    <div class="form-row">
                       
                    
                    <div class="form-group col-md-6">
                        <label for="shareholderAgreementUpload">Upload Shareholder Agreement</label>
                        <input type="file" class="form-control" id="shareholderAgreementUpload1"
                            name="shareholder_agreement" accept="application/pdf">
                        <small class="form-text text-muted">Max size: 1MB</small>
                    </div> 
                    <script>
                        document.getElementById('shareholderAgreementUpload1').addEventListener('change', function () {
                            const file = this.files[0]; // Get the file from input
                            if (file) {
                                const fileType = file.type; // Get file type
                                const fileSize = file.size / 1024 / 1024; // Convert file size to MB

                                // Validate if the file is a PDF
                                if (fileType !== 'application/pdf') {
                                    alert('Invalid file type. Please upload a PDF file.');
                                    this.value = ''; // Clear the input
                                    return;
                                }

                                // Validate if the file size is less than 1MB
                                if (fileSize > 1) {
                                    alert('File size exceeds 1MB. Please upload a smaller file.');
                                    this.value = ''; // Clear the input
                                }
                            }
                        });
                    </script>
                    </div>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal to delete co-founder  -->

<div class="modal fade" id="deleteCoFounderModal" tabindex="-1" aria-labelledby="deleteCoFounderModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteCoFounderModalLabel">Remove Co-Founder/Director/Promoter</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="dropdownForm" method="POST" action="{{ route('form/editFounderProfile') }}">
                    @csrf
                    <input type="hidden" value="delete" name="type">
                    <input type="hidden" class="startup_id" name="startup_id">

                    <div class="form-group">
                        <label for="dropdownSelect">Choose Co-Founder/Director/Promoter</label>
                        <select class="form-control" id="dropdownSelect" name="dropdown">
                            <option value="select">--Select Co-Founder/Director/Promoter-- </option>

                        </select>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="submitButton" form="dropdownForm">Submit</button>
            </div>
        </div>
        </form>

    </div>
</div>

<script>
    document.getElementById('submitButton').addEventListener('click', function (event) {
        event.preventDefault(); // Prevent the form from submitting immediately
        var confirmation = confirm('Are you sure you want to delete the co-founder?');
        if (confirmation) {
            document.getElementById('dropdownForm').submit(); // Submit the form if confirmed
        } else {
            document.getElementById('dropdownForm').reset(); // Reset the form if not confirmed
        }
    });
</script>


<!---------------------------------------------Modals For Add Award ------------------------------------------------------------------------->
<div class="modal fade" id="addAwardModal" tabindex="-1" role="dialog" aria-labelledby="addAwardModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAwardModalLabel">Add an Award</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('form/addAward') }}" id="edit-CompanyProfile" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" class="modal_ref_no" name="ref_no">

                    <div class="mb-3">
                        <label for="awardTitle" class="form-label">Title</label>
                        <input type="text" class="form-control" id="awardTitle" name="title"
                            placeholder="Enter the title" maxlength="100">
                        <div class="invalid-feedback">
                            Please enter a title (maximum 100 characters).
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="awardDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="awardDescription" name="description" rows="3"
                            placeholder="Enter a brief description"></textarea>
                        <small class="form-text text-muted">Max length: 300 characters</small>
                    </div>

                    <script>
                        document.getElementById('awardDescription').addEventListener('input', function () {
                            const maxLength = 300; // Set the maximum length
                            if (this.value.length > maxLength) {
                                this.value = this.value.substring(0, maxLength); // Trim the input to maxLength
                                alert('Maximum length of 300 characters exceeded.');
                            }
                        });
                    </script>


                    <div class="mb-3">
                        <label for="awardImage" class="form-label">Upload Image (JPG, PNG)</label>
                        <input type="file" class="form-control" id="awardImage" name="award_image"
                            accept="image/png, image/jpg, image/jpeg">
                        <div id="fileError" class="text-danger"></div>
                    </div>

                    <script>
                        document.getElementById('awardImage').addEventListener('change', function () {
                            const file = this.files[0];
                            const fileSizeLimit = 512 * 1024; // 512 KB
                            const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];

                            if (file) {
                                // Check file type
                                if (!allowedTypes.includes(file.type)) {
                                    document.getElementById('fileError').textContent = 'Only JPG, PNG, and JPEG files are allowed.';
                                    this.value = ''; // Clear the input
                                    return;
                                }

                                // Check file size
                                if (file.size > fileSizeLimit) {
                                    document.getElementById('fileError').textContent = 'File size should not exceed 512KB.';
                                    this.value = ''; // Clear the input
                                    return;
                                }

                                // Clear any previous error message if validation passes
                                document.getElementById('fileError').textContent = '';
                            }
                        });
                    </script>


                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!--------------Modal For Add a Copyright ---------------------------------->


<div class="modal fade" id="addCopyrightModal" tabindex="-1" role="dialog" aria-labelledby="addCopyrightModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCopyrightModalLabel">Add a Copyright</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('form/addCopyright') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" class="modal_ref_no" name="ref_no">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="copyrightTitle" class="form-label">Copyright Title</label>
                                <input type="text" class="form-control" id="copyrightTitle" name="copyright_title"
                                    placeholder="Enter the copyright title" maxlength="100">
                                <div class="invalid-feedback">
                                    Please enter a title for the copyright.
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="ownerName" class="form-label">Owner Name </label>
                                <input type="text" class="form-control" id="ownerName" name="owner_name"
                                    placeholder="Enter the owner name" maxlength="50" >
                                <div class="invalid-feedback">
                                    Please enter the owner's name.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="registrationNumber" class="form-label">Registration Number</label>
                        <input type="text" class="form-control" id="registrationNumber" name="registration_number"
                            placeholder="Enter the registration number" maxlength="25" >
                        <div class="invalid-feedback">
                            Please enter the registration number.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="issueDate" class="form-label">Issue Date</label>
                        <input type="date" class="form-control datepicker" id="issueDate" name="issue_date"
                            placeholder="Select the issue date" >
                        <div class="invalid-feedback">
                            Please select the issue date.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="duration" class="form-label">Duration (Years)</label>
                        <input type="number" class="form-control" id="duration" name="duration"
                            placeholder="Enter the duration in years" maxlength="5" >
                        <div class="invalid-feedback">
                            Please enter the duration in years.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="5"
                            placeholder="Enter a description" maxlength="500" ></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-----------------------Modal For Add a Petent ---------------------------------->
<div class="modal fade" id="addPatentModal" tabindex="-1" role="dialog" aria-labelledby="addPatentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPatentModalLabel">Add a Patent</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
<form method="POST" action="{{ route('form/addPatent') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" class="startup_id" name="startup_id">
    <input type="hidden" class="modal_ref_no" name="ref_no">

    <div class="card shadow">
        <div class="card-body">
            <div class="row">
                <!-- Patent Title -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="patentTitle" class="form-label">Patent Title</label>
                        <input type="text" class="form-control" id="patentTitle" name="patent_title"
                            placeholder="Enter the patent title" maxlength="150">
                        <div class="invalid-feedback">
                            Please enter a title for the patent (maximum 150 characters).
                        </div>
                    </div>
                </div>

                <!-- Patent Status -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="patentStatus" class="form-label">Patent Status </label>
                        <select class="form-control" id="patentStatus" name="patent_status"
                            onchange="togglePatentNumberRequirement()">
                            <option value="">Select Status</option>
                            <option value="filed">Filed</option>
                            <option value="granted">Granted</option>
                        </select>
                        <div class="invalid-feedback">
                            Please select the patent status.
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Patent Number -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="patentNumber" class="form-label">Patent Number</label>
                        <input type="text" class="form-control" id="patentNumber" name="patent_number"
                            placeholder="Enter the patent number" maxlength="50" >
                        <div class="invalid-feedback">
                            Please enter the patent number (maximum 50 characters).
                        </div>
                    </div>
                </div>

                <!-- Filing Date -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="filingDate" class="form-label">Patent Filing Date</label>
                        <input type="date" class="form-control datepicker" id="filingDate" name="filing_date"
                            placeholder="Select the filing date">
                        <div class="invalid-feedback">
                            Please select the filing date.
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Publication Country -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="publicationCountry" class="form-label">Publication Country</label>
                        <input type="text" class="form-control" id="publicationCountry" name="publication_country"
                            placeholder="Enter the publication country" maxlength="100">
                        <div class="invalid-feedback">
                            Please enter the Publication Country (maximum 100 characters).
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer text-end">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
</form>

<script>
    function togglePatentNumberRequirement() {
        var patentStatus = document.getElementById('patentStatus').value;
        var patentNumberInput = document.getElementById('patentNumber');

        if (patentStatus === 'filed') {
            patentNumberInput.required = false;
        } else {
            patentNumberInput.required = true;
        }
    }
</script>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!------------------------------------------------------------ Modal------------------------------------------------------->
<div class="modal fade" id="addFundingModal" tabindex="-1" aria-labelledby="addFundingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- Increased size for better content fit -->
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="addFundingModalLabel">Add New Funding</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('form/addFunding') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" class="modal_ref_no" name="ref_no">

                    <div class="row mb-3">
    <!-- Funding Type -->
    <div class="col-md-5">
        <label for="fundingType" class="form-label">Grant/Funding </label>
        <select class="form-control" id="funding_type" name="funding_type">
            <option value="" disabled selected>Select Fund Type</option>
            <option value="Grant">Grant</option>
            <option value="Debt">Debt</option>
            <option value="CSR">CSR</option>
            <option value="Equity">Equity</option>
        </select>
    </div>

    <!-- Category -->
    <div class="col-md-4">
        <label for="category" class="form-label">Category</label>
        <select class="form-control" id="category" name="category" >
            <option value="" disabled selected>Select Category</option>
            <option value="internal">Internal</option>
            <option value="external">External</option>
        </select>
    </div>

    <!-- Type -->
    <div class="col-md-3">
        <label for="type" class="form-label">Type</label>
        <select class="form-control" id="type" name="type" >
            <option value="" disabled selected>Select Type</option>
            <option value="Government">Government</option>
            <option value="Private">Private</option>
        </select>
    </div>
</div>

                    <!-- Stage -->
                    <div class="row mb-3">

                    <div class="col-md-6">
                        <label for="stage" class="form-label">Stage</label>
                        <label for="stage">Company/Startup Stage<span
                        class="text-danger">*</span></label>
                                <select name="stage" id="stage" class="form-control">
                                    <option value="" disabled selected>Select Stage</option>
                                    <option value="Ideation">Ideation</option>
                                    <option value="Early Stage">Early Stage</option>
                                    <option value="Early Traction">Early Traction</option>
                                    <option value="Go to Market">Go to Market</option>
                                    <option value="MVP">MVP</option>
                                    <option value="Validation">Validation</option>
                                    <option value="Seed">Seed</option>
                                    <option value="Early Stage">Early Stage</option>
                                    <option value="Growth">Growth</option>
                                    <option value="Expansion">Expansion</option>
                                    <option value="Maturity">Maturity</option>
                                    <option value="Exit or Renewal">Exit or Renewal</option>
                                </select>
                    </div>

           <!-- Year Input Field -->
<div class="col-md-6">
    <label for="year" class="form-label">Year</label>
    <input type="text" 
           class="form-control" 
           id="year" 
           name="year" 
           placeholder="Enter year (e.g., 2024)" 
           pattern="^(19|20)\d{2}$" 
           title="Please enter a valid year (e.g., 1999 or 2024)" 
           maxlength="4" >
    <small class="text-muted">Only years between 1900 and the current year are allowed.</small>
</div>

<script>
document.getElementById('year').addEventListener('input', function (e) {
    const yearInput = e.target.value;
    const currentYear = new Date().getFullYear();

    // Ensure input is at most 4 characters
    if (yearInput.length > 4) {
        e.target.value = yearInput.slice(0, 4);
        return;
    }

    // Validate year: Must be between 1900 and the current year (inclusive)
    if (yearInput && (parseInt(yearInput) > currentYear || parseInt(yearInput) < 1900)) {
        e.target.setCustomValidity(`Please enter a valid year between 1900 and ${currentYear}.`);
    } else {
        e.target.setCustomValidity(''); // Reset validation message
    }
});
</script>


                    </div>
                    <!-- Fund Amount -->
                    <div class="mb-3">
                        <label for="fundAmount" class="form-label">Fund Amount <span class="text-danger">*(In Lakh)</span></label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="text" class="form-control" id="fundAmount" name="fund_amount" placeholder="Enter amount" maxlength="13" oninput="validateFundAmount(this)" pattern="^\d{1,10}(\.\d{1,2})?$" title="Only numeric values with up to 2 decimal places are allowed">
                        </div>
                    </div>

                        <script>
                        function validateFundAmount(input) {
                            // Remove all non-numeric characters except the decimal point
                            input.value = input.value.replace(/[^0-9.]/g, ''); 

                            // Allow only one decimal point
                            const parts = input.value.split('.');
                            if (parts.length > 2) {
                                input.value = parts[0] + '.' + parts[1];
                            }

                            // Restrict to 10 digits before the decimal and 2 digits after
                            if (parts[0].length > 10) {
                                input.value = parts[0].substring(0, 10) + (parts[1] ? '.' + parts[1] : '');
                            }
                            if (parts[1]?.length > 2) {
                                input.value = parts[0] + '.' + parts[1].substring(0, 2);
                            }
                        }
                        </script>


                    <!-- Funding Agency -->
                    <div class="mb-3">
                        <label for="funding_name" class="form-label">Funding Name/Scheme Name</label>
                        <input type="text" class="form-control" id="funding_name" name="funding_name" maxlength="150"  
                               placeholder="Enter agency or investors" >
                    </div>
                    <div class="mb-3">
                        <label for="funding_agency" class="form-label">Funding Agency</label>
                        <input type="text" class="form-control" id="funding_agency" name="funding_agency" 
                               placeholder="Enter institute">
                    </div>

                    <div class="form-group">
                        <label for="funding_doc">Funding Documentation</label>
                        <input type="file" class="form-control" id="funding_doc2" name="funding_doc"
                            accept="application/pdf" >
                    </div>
                    <script>
                        document.getElementById('funding_doc2').addEventListener('change', function(e) {
                            const file = e.target.files[0];
                            if (file && file.size > 1024 * 1024) { // 1 MB in bytes
                                alert('The selected file exceeds the maximum allowed size of 1 MB.');
                                e.target.value = ''; // Clear the input
                            }
                        });
                        </script>

            </div>
           <!--  <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div> -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Submit</button>

            </div>
            </form>

        </div>
    </div>
</div>

<!------------------------------------------------------------ Modal------------------------------------------------------->
<div class="modal fade" id="editFunding" tabindex="-1" aria-labelledby="editFunding" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- Increased size for better content fit -->
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editFundingModalLabel">Edit Funding</h5>
<!--                 <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
 -->                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('form/editFunding') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="id" name="id">

                    <div class="row mb-3">
                        <!-- Funding Type -->
                        <div class="col-md-5">
                        <label for="fundingType" class="form-label">Grant/Funding</label>
                        <select class="form-control select-readonly" id="fundingType" name="funding_type" >
                            <option value="" disabled selected>Select Fund Type</option>
                            <option value="Grant">Grant</option>
                            <option value="Debt">Debt</option>
                            <option value="CSR">CSR</option>
                            <option value="Equity">Equity</option>
                        </select>
                    </div>
                    <style>

                    .select-readonly {
                        pointer-events: none; /* Disables interaction */
                        background-color: #f5f5f5; /* Optional: gives it a disabled look */
                    }

                    </style>

                    <!-- Category -->
                    <div class="col-md-4">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-control" id="category" name="category" >
                            <option value="" disabled selected>Select Category</option>
                            <option value="internal">Internal</option>
                            <option value="external">External</option>
                        </select>
                    </div>

                    <!-- Type -->
                    <div class="col-md-3">
                        <label for="type" class="form-label">Type</label>
                        <select class="form-control" id="sector" name="type" >
                            <option value="" disabled selected>Select Type</option>
                            <option value="Government">Government</option>
                            <option value="Private">Private</option>
                        </select>
                    </div>
                </div>

                    <!-- Stage -->
                    <div class="row mb-3">

                    <div class="col-md-6">
                        <label for="stage" class="form-label">Stage</label>
                        <label for="stage">Company/Startup Stage</label>
                                <select name="stage" id="stage" class="form-control">
                                    <option value="" disabled selected>Select Stage</option>
                                    <option value="Ideation">Ideation</option>
                                    <option value="Early Stage">Early Stage</option>
                                    <option value="Early Traction">Early Traction</option>
                                    <option value="Go to Market">Go to Market</option>
                                    <option value="Ideation">Go to Market</option>
                                    <option value="Ideation">MVP</option>
                                    <option value="Validation">Validation</option>
                                    <option value="Seed">Seed</option>
                                    <option value="Early Stage">Early Stage</option>
                                    <option value="Growth">Growth</option>
                                    <option value="Expansion">Expansion</option>
                                    <option value="Maturity">Maturity</option>
                                    <option value="Exit or Renewal">Exit or Renewal</option>
                                </select>
                    </div>

           <!-- Year Input Field -->
<div class="col-md-6">
    <label for="year" class="form-label">Year</label>
    <input type="text" 
           class="form-control" 
           id="year" 
           name="year" 
           placeholder="Enter year (e.g., 2024)" 
           pattern="^(19|20)\d{2}$" 
           title="Please enter a valid year (e.g., 1999 or 2024)" 
           maxlength="4" >
    <small class="text-muted">Only years between 1900 and the current year are allowed.</small>
</div>

<script>
document.getElementById('year').addEventListener('input', function (e) {
    const yearInput = e.target.value;
    const currentYear = new Date().getFullYear();

    // Ensure input is at most 4 characters
    if (yearInput.length > 4) {
        e.target.value = yearInput.slice(0, 4);
        return;
    }

    // Validate year: Must be between 1900 and the current year (inclusive)
    if (yearInput && (parseInt(yearInput) > currentYear || parseInt(yearInput) < 1900)) {
        e.target.setCustomValidity(`Please enter a valid year between 1900 and ${currentYear}.`);
    } else {
        e.target.setCustomValidity(''); // Reset validation message
    }
});
</script>


                    </div>
                    <!-- Fund Amount -->
                    <div class="mb-3">
                            <label for="fundAmount" class="form-label">Fund Amount <span class="text-danger">*(In Lakh)</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" class="form-control" id="fundAmount" name="fund_amount" placeholder="Enter amount" step="0.01" min="0" max="9999999999.99" oninput="validateFundAmount(this)">
                            </div>
                        </div>

                        <script>
                        function validateFundAmount(input) {
                            // Restrict the input to numbers with up to 2 decimal places
                            const value = input.value;
                            const regex = /^\d{0,10}(\.\d{0,2})?$/;

                            if (!regex.test(value)) {
                                input.value = value.slice(0, -1); // Remove the last character if invalid
                            }
                        }
                        </script>


                    <!-- Funding Agency -->
                    <div class="mb-3">
                        <label for="funding_name" class="form-label">Funding Name/Scheme Name</label>
                        <input type="text" class="form-control" id="funding_name" name="funding_name" maxlength="150"  
                               placeholder="Enter agency or investors">
                    </div>
                    <div class="mb-3">
                        <label for="funding_agency" class="form-label">Funding Agency</label>
                        <input type="text" class="form-control" id="funding_agency" name="funding_agency" 
                               placeholder="Enter institute">
                    </div>

                    <div class="form-group">
    <label for="funding_doc">Funding Documentation</label>
    <input type="file" class="form-control" id="funding_doc1" name="funding_doc" accept="application/pdf">
</div>

<script>
document.getElementById('funding_doc1').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file && file.size > 1024 * 1024) { // 1 MB in bytes
        alert('The selected file exceeds the maximum allowed size of 1 MB.');
        e.target.value = ''; // Clear the input
    }
});
</script>
            </div>
           <!--  <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div> -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Submit</button>

            </div>
            </form>

        </div>
    </div>
</div>


<!------------------------------------------------------------ Modal------------------------------------------------------->
<div class="modal fade" id="addRevenueModal" tabindex="-1" aria-labelledby="addRevenueModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addRevenueModalLabel">Add Revenue</h5>
               <!--  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                </button>   -->          </div>
            <div class="modal-body">

                <form method="POST" action="{{ route('form/addRevenue') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="fy" name="financial_year">

                    <div class="form-group">
                        <label for="totalRevenue">Total Revenue</label>
                        <input type="number" id="totalRevenue" name="totalRevenue" class="form-control" step="0.01" maxlength="17" placeholder="Enter a numeric value with up to 2 decimal places" oninput="validateDecimalPlaces(this)">
                    </div>
                
                    <script>
                    function validateDecimalPlaces(input) {
                        // Ensure value has up to 2 decimal places
                        if (input.value.includes('.')) {
                            const parts = input.value.split('.');
                            if (parts[1]?.length > 2) {
                                input.value = parseFloat(input.value).toFixed(2);
                            }
                        }
                    }
                    </script>

                    <div class="form-group">
                        <label for="turnover">TurnOver</label>
                        <input type="text" id="turnover" name="turnover" class="form-control" maxlength="17" value="" oninput="validateDecimal(this)" pattern="^\d+(\.\d{0,2})?$" title="Only numeric values with up to 2 decimal places are allowed" placeholder="Enter a numeric value with up to 2 decimal places">
                    </div>
                    <script>
                    function validateDecimal(input) {
                        // Allow only numbers and up to 2 decimal places
                        input.value = input.value.replace(/[^0-9.]/g, ''); // Remove non-numeric characters except the dot
                        if (input.value.includes('.')) {
                            const parts = input.value.split('.');
                            if (parts.length > 2) {
                                // Prevent multiple dots
                                input.value = parts[0] + '.' + parts[1];
                            }
                            if (parts[1]?.length > 2) {
                                // Restrict to two decimal places
                                input.value = parts[0] + '.' + parts[1].substring(0, 2);
                            }
                        }
                    }
                    </script>
                
                    <div class="form-group">
                        <label for="netprofit">Net Profit</label>
                        <input type="text" id="netprofit" name="netprofit" class="form-control" maxlength="17" value="" oninput="validateDecimal(this)"  pattern="^\d+(\.\d{0,2})?$" title="Only numeric values with up to 2 decimal places are allowed" placeholder="Only numeric values with up to 2 decimal places are allowed">
                    </div>
                    <script>
                    function validateDecimal(input) {
                        // Allow only numbers and up to 2 decimal places
                        input.value = input.value.replace(/[^0-9.]/g, ''); // Remove non-numeric characters except the dot
                        if (input.value.includes('.')) {
                            const parts = input.value.split('.');
                            if (parts.length > 2) {
                                // Prevent multiple dots
                                input.value = parts[0] + '.' + parts[1];
                            }
                            if (parts[1]?.length > 2) {
                                // Restrict to two decimal places
                                input.value = parts[0] + '.' + parts[1].substring(0, 2);
                            }
                        }
                    }
                    </script>


                    <div class="form-group">
                        <label for="revenueSharePercentage">Percentage of Revenue Share Per Agreement</label>
                         <input type="number" id="revenueSharePercentage" name="revenueSharePercentage" class="form-control" min="1" max="10" value="" >
                    </div>

                    <div class="form-group">
                        <label for="revenueShare">Revenue Share</label>
                        <input type="text"  id="revenueShare"  name="revenueShare"  class="form-control" maxlength="17"  value=""  oninput="validateDecimal(this)" pattern="^\d+(\.\d{0,2})?$" placeholder="Only numeric values with up to 2 decimal places are allowed">
                    </div>
                        <script>
                        function validateDecimal(input) {
                            // Allow only numbers and up to 2 decimal places
                            input.value = input.value.replace(/[^0-9.]/g, ''); // Allow only digits and periods
                            if (input.value.includes('.')) {
                                const parts = input.value.split('.');
                                if (parts[1] && parts[1].length > 2) {
                                    input.value = parts[0] + '.' + parts[1].substring(0, 2); // Limit to 2 decimal places
                                }
                            }
                        }
                        </script>

                    <div class="form-group">
                        <label for="currentvaluation">Current Valuation</label>
                        <input type="number" id="currentvaluation" name="currentvaluation" class="form-control" maxlength="17" step="0.01" value="" placeholder="Enter a value up to 2 decimal places">
                    </div>

                    <div class="form-group">
                        <label for="revenueShareStatus">Status Of Revenue Share</label>
                        <select id="revenueShareStatus" name="revenueShareStatus" class="form-control">
                            <option value="" disabled selected>-- Select Status --</option>
                            <option value="Pending" {{ (isset($item) && $item->status_of_revenue_share == 'Pending') ? 'selected' : '' }}>Pending</option>
                            <option value="Done" {{ (isset($item) && $item->status_of_revenue_share == 'Done') ? 'selected' : '' }}>Done</option>
                        </select>
                    </div>


                    <div class="form-group">
                        <label for="balanceSheet">Upload Balance Sheet</label>
                        <input type="file" class="form-control" id="upload_balancesheet" name="upload_balancesheet"
                            accept="application/pdf" >
                    </div>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
            </form>

            <script>
                document.getElementById('totalRevenue').addEventListener('input', function () {
                    const totalRevenue = parseFloat(this.value);
                    const revenueSharePercentage = parseFloat(document.getElementById('revenueSharePercentage').value);

                    if (!isNaN(totalRevenue) && !isNaN(revenueSharePercentage)) {
                        const revenueShare = (totalRevenue * revenueSharePercentage) / 100;
                        document.getElementById('revenueShare').value = revenueShare.toFixed(2);
                    } else {
                        document.getElementById('revenueShare').value = '';
                    }
                });
            </script>
        </div>
        </form>
    </div>
</div>
<!-- --------------------------Add Equity---------------------------------------------------- -->

<!-- Edit Revenue Form Modal -->
<div class="modal fade" id="AddEquityModal" tabindex="-1" aria-labelledby="addEquityModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEquityModalLabel">Add Equity</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('form/AddEquity') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" class="modal_ref_no" name="ref_no">

                    <div class="form-group">
                        <label for="totalShares">Total Shares</label>
                        <input type="number" id="totalShares" name="totalShares" max="99999999999" class="form-control" value="">
                    </div>

                    <div class="form-group">
                        <label for="paidUpCapital">Paid Up Capital</label>
                        <input type="number" id="paidUpCapital" name="paidUpCapital" max="99999999999"
                            class="form-control" value="">
                    </div>

                    <div class="form-group">
                        <label for="equityPercentage">Percentage of Equity As Per Agreement</label>
                        <input type="number" id="equityPercentage" name="equityPercentage" max="10" class="form-control"
                            value="">
                    </div>

                    <div class="form-group">
                        <label for="totalShareToBeTransferred">Total Share To Be Transferred</label>
                        <input type="number" id="totalShareToBeTransferred" name="totalShareToBeTransferred"
                            class="form-control" value="">
                    </div>

                    <div class="form-group">
                        <label for="shareTransferStatus">Share Transfer Status</label>
                        <select id="shareTransferStatus" name="shareTransferStatus" class="form-control">
                            <option value="" disabled selected>-- Select Status --</option>
                            <option value="Pending">Pending</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
            </div>

                    <div class="modal-footer">
<!--                         <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
 -->                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
        
        </div>
    </div>
</div>
<!-- Update Equity Form Modal -->
<div class="modal fade" id="updateEquityModal" tabindex="-1" aria-labelledby="updateEquityModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateEquityModalLabel">Update Equity Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button> </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('form/UpdateEquity') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" class="id" name="id">

                    <div class="form-group">
                        <label for="totalShares">Total Shares</label>
                        <input type="number" id="totalShares" name="totalShares" max="99999999999" class="form-control" value="">
                    </div>

                    <div class="form-group">
                        <label for="paidUpCapital">Paid Up Capital</label>
                        <input type="number" id="paidUpCapital" name="paidUpCapital" max="99999999999" class="form-control" value="">
                    </div>

                    <div class="form-group">
                        <label for="equityPercentage">Percentage of Equity As Per Agreement</label>
                        <input type="number" id="equityPercentage" name="equityPercentage" max="10" class="form-control"
                            value="">
                    </div>

                    <div class="form-group">
                        <label for="totalShareToBeTransferred">Total Share To Be Transferred</label>
                        <input type="number" id="totalShareToBeTransferred" name="totalShareToBeTransferred"
                            class="form-control" value="">
                    </div>

                    <div class="form-group">
                        <label for="shareTransferStatus">Share Transfer Status</label>
                        <select id="shareTransferStatus" name="shareTransferStatus" class="form-control" >
                            <option value="" disabled selected>-- Select Status --</option>
                            <option value="Pending">Pending</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>
            </div>

                    <div class="modal-footer">
                       <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
        
        </div>
    </div>
</div>
<!-------------------------------------------------------------View Document Modals---------------------------------------------------------------------------------->
<!-- One Pager Modal -->
<div id="presentationFilePathModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">PDF Viewer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <iframe id="pdfViewer" style="width:100%; height:900px;" frameborder="0"></iframe>
            </div>
        </div>
    </div>
</div>



<!-------------------------------------------------------------Upload Document Modals---------------------------------------------------------------------------------->
<!-- One Pager Upload Modal -->
<div class="modal fade" id="onePagerModal" tabindex="-1" role="dialog" aria-labelledby="onePagerModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="onePagerModalLabel">Upload One Pager</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/uploadStartupDocuments', 'onePager') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">

                    <div class="form-group">
                        <label for="onePagerFile">Select File</label>
                        <small style="color: red;"> (max size 1 MB)</small>
                        <input type="file" class="form-control" id="onePagerFile" name="onePagerFile"
                            accept=".pdf, application/pdf" required>
                    </div>
                    <script>
                        document.getElementById('onePagerFile').addEventListener('change', function (event) {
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

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>


            </div>
        </div>
    </div>
</div>

<!-- Investor Pitch Deck Upload Modal -->
<div class="modal fade" id="pitchDeckModal" tabindex="-1" role="dialog" aria-labelledby="pitchDeckModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="presentation_file">Upload Pitch Deck</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/uploadStartupDocuments', 'presentation_file') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">

                    <div class="form-group">
                        <label for="presentation_file">Select File</label><small style="color: red;"> (max size 5
                            MB)</small>
                        <input type="file" class="form-control" id="presentation_file" name="presentation_file"
                            accept=".pdf,application/pdf">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>

                <script>
                    document.getElementById('presentation_file').addEventListener('change', function (event) {
                        const fileInput = event.target;
                        const file = fileInput.files[0];

                        if (file) {
                            // Check file size
                            const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                            if (fileSizeInMB > 5) {
                                alert('File size must not exceed 5 MB.');
                                fileInput.value = ''; // Clear the input if the file size is too large
                                return; // Stop further execution
                            }

                            // Check if the file is a PDF
                            const allowedType = "application/pdf";
                            if (file.type !== allowedType) {
                                alert('Please upload a PDF file only.');
                                fileInput.value = ''; // Clear the input if the file is not a PDF
                                return; // Stop further execution
                            }
                        }
                    });
                </script>

            </div>
        </div>
    </div>
</div>
<!-- Additional Information Upload Modal -->
<div class="modal fade" id="uploadAdditionalInfoModal" tabindex="-1" role="dialog" aria-labelledby="info_file"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="info_file">Upload Additional Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadStartupDocuments', 'info_file') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">

                    <div class="form-group">
                        <label for="info_file">Select File</label><small style="color: red;"> (PDF only, max size 3
                            MB)</small>
                        <input type="file" class="form-control" id="info_file" name="info_file"
                            accept=".pdf,application/pdf">
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('info_file').addEventListener('change', function (event) {
        const fileInput = event.target;
        const file = fileInput.files[0];

        if (file) {
            // Check file size
            const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

            if (fileSizeInMB > 3) {
                alert('File size must not exceed 3 MB.');
                fileInput.value = ''; // Clear the input if the file size is too large
                return; // Stop further execution
            }

            // Check if the file is a PDF
            const allowedType = "application/pdf";
            if (file.type !== allowedType) {
                alert('Please upload a PDF file only.');
                fileInput.value = ''; // Clear the input if the file is not a PDF
                return; // Stop further execution
            }
        }
    });
</script>

<!-- Declaration of Non-Disqualification Upload Modal -->
<div class="modal fade" id="declarationModal" tabindex="-1" role="dialog" aria-labelledby="declarationModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="declarationModalLabel">Upload Declaration of Non-Disqualification</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadStartupDocuments', 'annexure_1') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="declarationFile">Select File</label><span class="text-danger">* (PDF only, max size
                            1 MB)</span>
                        <input type="file" class="form-control" id="declarationFile" name="annexure_1"
                            accept=".pdf,application/pdf">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
                <script>
                    document.getElementById('declarationFile').addEventListener('change', function (event) {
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
        </div>
    </div>
</div>
<!-- DPIIT Certificate Upload Modal -->
<div class="modal fade" id="dpiitModal" tabindex="-1" role="dialog" aria-labelledby="dpiitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dpiitModalLabel">Upload DPIIT Certificate</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/uploadStartupDocuments', 'info_file') }}" method="POST" enctype="multipart/form-data" id="dpiitUploadForm">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">

                    <div class="row mb-3 align-items-center">
                        <div class="col-6">
                            <label for="dpiit_crtf">DPIIT Certificate <small style="color: red;">(PDF only, max size 3 MB)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="info_file" id="dpiit_crtf1" class="form-control" style="height: 43px;" accept=".pdf,application/pdf" required />
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>

                <script>
                    document.getElementById('dpiit_crtf1').addEventListener('change', function (event) {
                        const fileInput = event.target;
                        const file = fileInput.files[0];

                        if (file) {
                            // Validate file type
                            if (file.type !== "application/pdf") {
                                alert("Please upload a PDF file only.");
                                fileInput.value = '';
                                return;
                            }

                            // Validate file size (max 3 MB)
                            const fileSizeInMB = file.size / (1024 * 1024);
                            if (fileSizeInMB > 3) {
                                alert("File size must not exceed 3 MB.");
                                fileInput.value = '';
                                return;
                            }
                        }
                    });
                </script>
            </div>
        </div>
    </div>
</div>


<!-- Annexure 2 Draft Board Resolution Upload Modal -->
<div class="modal fade" id="annexure2Modal" tabindex="-1" role="dialog" aria-labelledby="annexure2ModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="annexure2ModalLabel">Upload Annexure 2 Draft Board Resolution</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadStartupDocuments', 'annexure_2') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="annexure2File">Select File</label><small style="color: red;"> (max size 1
                            mb)</small>
                        <input type="file" class="form-control" id="annexure_21" name="annexure_2"
                            accept=".pdf,application/pdf">
                    </div>
                    <script>
                        document.getElementById('annexure_21').addEventListener('change', function (event) {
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
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Information about the Startup Upload Modal -->
<div class="modal fade" id="startupInfoModal" tabindex="-1" role="dialog" aria-labelledby="startupInfoModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="startupInfoModalLabel">Upload Project details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadStartupDocuments', 'eec_info') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="startupInfoFile">Select File</label><small style="color: red;"> (max size 1
                            mb)</small>
                        <input type="file" class="form-control" id="eec_info" name="eec_info"
                            accept=".pdf,application/pdf">
                    </div>
                    <script>
                        document.getElementById('eec_info').addEventListener('change', function (event) {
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
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Draft Incubation Agreement Upload Modal -->
<div class="modal fade" id="draftIncubationAgreementModal" tabindex="-1" role="dialog"
    aria-labelledby="draftIncubationAgreementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="draft_agreement">Upload Draft Incubation Agreement</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadStartupDocuments', 'draft_agreement') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="draftIncubationAgreementFile">Select File</label><small style="color: red;"> (max
                            size 1 mb)</small>
                        <input type="file" class="form-control" id="draft_agreement" name="draft_agreement"
                            accept=".docx">
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                    <script>
                        document.getElementById('draft_agreement').addEventListener('change', function (event) {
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
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Article Of Association Upload Modal -->
<div class="modal fade" id="articleOfAssociationModal" tabindex="-1" role="dialog"
    aria-labelledby="articleOfAssociationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="articleOfAssociationModalLabel">Upload Article Of Association</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadStartupDocuments', 'aoa_upload') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="aoa_upload">Select File</label><small style="color: red;"> (max size 5 mb)</small>
                        <input type="file" class="form-control" id="aoa_upload" name="aoa_upload"
                            accept=".pdf,application/pdf">
                    </div>
                    <script>
                        document.getElementById('aoa_upload').addEventListener('change', function (event) {
                            const file = event.target.files[0];

                            if (file) {
                                const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                if (fileSizeInMB > 5.1) {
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
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Memorandum Of Association Upload Modal -->
<div class="modal fade" id="memorandumOfAssociationModal" tabindex="-1" role="dialog"
    aria-labelledby="memorandumOfAssociationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Memorandum Of Association</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadStartupDocuments', 'upload_moa') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="upload_moa">Select File</label><small style="color: red;"> (max size 5 mb)</small>
                        <input type="file" class="form-control" id="upload_moa" name="upload_moa"
                            accept=".pdf,application/pdf">
                    </div>
                    <script>
                        document.getElementById('upload_moa').addEventListener('change', function (event) {
                            const file = event.target.files[0];

                            if (file) {
                                const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                if (fileSizeInMB > 5.1) {
                                    event.target.value = ''; // Clear the input
                                    alert('File size must not exceed 5 MB.')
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
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Certificate of Incorporation Upload Modal -->
<div class="modal fade" id="certificateOfIncorporationModal" tabindex="-1" role="dialog"
    aria-labelledby="certificateOfIncorporationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="upload_coi">Upload Certificate of Incorporation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadStartupDocuments', 'upload_coi') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="upload_coi">Select File</label><small style="color: red;">(max size 2.5 mb)</small>
                        <input type="file" class="form-control" id="upload_coi" name="upload_coi"
                            accept=".pdf,application/pdf">
                    </div>
                    <script>
                        document.getElementById('upload_coi').addEventListener('change', function (event) {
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
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- MGT-7 Field Form under ROC Upload Modal -->
<div class="modal fade" id="mgt7Modal" tabindex="-1" role="dialog" aria-labelledby="mgt7ModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mgt_fields">Upload MGT-7 Field Form under ROC</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadStartupDocuments', 'mgt_fields') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="mgt7File">Select File</label><small style="color: red;">(max size 10 mb)</small>
                        <input type="file" class="form-control" id="mgt_fields" name="mgt_fields"
                            accept=".pdf,application/pdf">
                    </div>
                    <script>
                        document.getElementById('mgt_fields').addEventListener('change', function (event) {
                            const file = event.target.files[0];

                            if (file) {
                                const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                if (fileSizeInMB > 10) {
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
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- AOC-4 Field Form under ROC Upload Modal -->
<div class="modal fade" id="aocModal" tabindex="-1" role="dialog" aria-labelledby="aocModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="aocModal">Upload AOC-4 Field </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadStartupDocuments', 'aoc_fields') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="mgt7File">Select File</label><small style="color: red;">(max size 10 mb)</small>
                        <input type="file" class="form-control" id="aoc_fields1" name="aoc_fields"
                            accept=".pdf,application/pdf">
                    </div>
                    <script>
                        document.getElementById('aoc_fields1').addEventListener('change', function (event) {
                            const file = event.target.files[0];

                            if (file) {
                                const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                if (fileSizeInMB > 10.1) {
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
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- KYC of Directors Upload Modal -->
<div class="modal fade" id="kycDirectorsModal" tabindex="-1" role="dialog" aria-labelledby="kycDirectorsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="upload_kyc">Upload KYC of Directors</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadStartupDocuments', 'upload_kyc') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="kycDirectorsFile">Select File</label><small style="color: red;"> (max size 2
                            mb)</small>
                        <input type="file" class="form-control" id="upload_kyc" name="upload_kyc"
                            accept=".pdf,application/pdf">
                    </div>
                    <script>
                        document.getElementById('upload_kyc').addEventListener('change', function (event) {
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
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- INC-20A Filed Form along with Challan Upload Modal -->
<div class="modal fade" id="inc20AModal" tabindex="-1" role="dialog" aria-labelledby="inc20AModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="upload_inc">Upload INC-20A Filed Form along with Challan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/uploadStartupDocuments', 'upload_inc') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="inc20AFile">Select File</label><small style="color: red;"> (max size 2 mb)</small>
                        <input type="file" class="form-control" id="upload_inc" name="upload_inc"
                            accept=".pdf,application/pdf">
                    </div>
                    <script>
                        document.getElementById('upload_inc').addEventListener('change', function (event) {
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
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!------------------------------ Declaration Paid-up Upload Modal-------------------------------- -->
<div class="modal fade" id="DeclPaidupModal" tabindex="-1" role="dialog" aria-labelledby="DeclPaidupModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="decl_daidup">Declaration Paid-up</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/uploadStartupDocuments', 'declr_paidup') }}" id="edit-CompanyProfile"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <div class="form-group">
                        <label for="inc20AFile">Select File</label><small style="color: red;"> (max size 1 mb)</small>
                        <input type="file" class="form-control" id="Decl_Paid" name="declr_paidup"
                            accept=".pdf,application/pdf">
                    </div>
                    <script>
                        document.getElementById('Decl_Paid').addEventListener('change', function (event) {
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
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-----------------------------View Balance Sheet ----------------------------------------------------------------->
<div class="modal fade" id="viewBalancesheet" tabindex="-1" role="dialog" aria-labelledby="viewBalancesheet"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="upload_kyc">Upload BalanceSheet</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{ route('form/uploadBalancesheet', 'upload_kyc') }}" id="" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="startup_id" name="startup_id">
                    <input type="hidden" class="fy" name="fy">
                    <div class="form-group">
                        <label for="upload_balancesheet">Select File</label><small style="color: red;"> (max size 1
                            mb)</small>
                        <input type="file" class="form-control" id="upload_balancesheet" name="upload_balancesheet"
                            accept=".pdf,application/pdf" required>
                    </div>
                    <script>
                        document.getElementById('upload_balancesheet').addEventListener('change', function (event) {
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
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-----------------------------Incubation Manager equity_sharing Modal ----------------------------------------------------------------->

<div class="modal custom-modal fade" id="equity_sharing" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div class="container-fluid">
                    <form action="{{ route('form/equity_sharing') }}" id="override_equity" method="POST">
                        @csrf
                        <input type="hidden" class="modal_ref_no" name="ref_no">
                        <input type="hidden" class="application_id" name="application_id">
                        <input type="hidden" class="equity_sharing" name="equity">
                        <input type="hidden" id="equity_revenue_sharing_action" name="equity_revenue_sharing_action">
                        @if(in_array('Incubation Manager', $userRoles))
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Equity Sharing:<small
                                    style="color: red;">*</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="equity_value" value=""
                                    oninput="if(this.value > 10) this.value = '1';" min="1" max="10"
                                    class="form-control" >
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Revenue Sharing:<small style="color: red;">
                                    *</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="revenue" value=""
                                    oninput="if(this.value > 10) this.value = '1';" min="1" max="10"
                                    class="form-control">
                            </div>
                        </div>
                        @elseif(in_array('Incubatees', $userRoles))
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Equity Sharing:<small style="color: red;">
                                    *</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="equity_value" oninput="if(this.value > 10) this.value = '1';"
                                    min="1" max="10" class="form-control"  readonly>
                            </div>
                        </div>
                       <!--  <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Revenue Sharing:<small style="color: red;">
                                    *</small></label>
                            <div class="col-sm-8">
                                <input type="number" name="revenue" oninput="if(this.value > 10) this.value = '1';"
                                    min="1" max="10" class="form-control" readonly>
                            </div>
                        </div> -->
                        @endif
                </div>
            </div>
            <div class="modal-footer">
                @if(in_array('Incubation Manager', $userRoles))
                <button type="submit" style="width: 100%;" class="btn btn-primary" name="equity"
                    value="submit">Submit</button>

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
    document.addEventListener('DOMContentLoaded', function () {
        // Attach event listeners to the buttons
        document.querySelectorAll('.submit-btn').forEach(button => {
            button.addEventListener('click', function () {
                let actionValue = this.getAttribute('name') === 'action' ? this.getAttribute('value') : 'submit';
                document.getElementById('equity_revenue_sharing_action').value = actionValue;
                document.getElementById('equity').submit();
            });
        });

        document.getElementById('equity').addEventListener('submit', function (event) {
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
                <form id="reuploaddoc_Form" action="{{route('form/upload_documents') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" class="modal_ref_no" name="ref_no">
                    <input type="hidden" class="application_id" name="application_id">
                    <hr>

                    <div class="row">
                        <div class="col-6">
                            <label>Declaration of Non-Disqualification<small style="color: red;"> (max size 1
                                    mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="annexure_1" id="annexure_1" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('annexure_1').addEventListener('change', function (event) {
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
                            <label>DPIIT certificate<small style="color: red;"> (max size 3
                                    mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="info_file" id="dpiit_crtf" class="form-control"
                                style="height: 43px;" accept=".pdf,application/pdf" />
                        </div>

                        <script>
                            document.getElementById('dpiit_crtf').addEventListener('change', function (event) {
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
                                    if(messageElem) {
                                        messageElem.textContent = '';
                                    }
                                }
                            });
                        </script>

                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <label>Board resolution for Incubation<small style="color: red;"> (max size 1
                                    mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="annexure_2" id="annexure_2" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('annexure_2').addEventListener('change', function (event) {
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
                            <label>Project Details<small style="color: red;"> (max size 1
                                    mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="eec_info" id="eec_info" class="form-control" style="height: 43px;"
                                accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('eec_info').addEventListener('change', function (event) {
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
                            <input type="file" name="draft_agreement" id="draft_agreement1" class="form-control"
                                style="height: 43px;" accept=".docx" />
                        </div>
                        <script>
                            document.getElementById('draft_agreement1').addEventListener('change', function (event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 1.1) {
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
                            <input type="file" name="aoa_upload" id="aoaUpload" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('aoaUpload').addEventListener('change', function (event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 2.1) {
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
                            <input type="file" name="upload_moa" id="uploadMoa" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('uploadMoa').addEventListener('change', function (event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 2.1) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 5 MB.')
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
                            <label>Certificate of Incorporation<small style="color: red;">(max size 2.5
                                    mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="upload_coi" id="uploadCoi" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />

                        </div>
                        <script>
                            document.getElementById('uploadCoi').addEventListener('change', function (event) {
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
                            <label>MGT-7 field form under ROC<small style="color: red;">(max size 10 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="mgt_fields" id="mgtFields" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('mgtFields').addEventListener('change', function (event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 10.1) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 5 MB.')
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
                            <label>AOC-4<small style="color: red;">(max size 10 mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="aoc_fields" id="aocFields" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('aocFields').addEventListener('change', function (event) {
                                const file = event.target.files[0];

                                if (file) {
                                    const fileSizeInMB = file.size / (1024 * 1024); // Convert bytes to MB

                                    if (fileSizeInMB > 10.1) {
                                        event.target.value = ''; // Clear the input
                                        alert('File size must not exceed 10 MB.')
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
                            <input type="file" name="upload_kyc" id="uploadKyc" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />

                        </div>

                        <script>
                            document.getElementById('uploadKyc').addEventListener('change', function (event) {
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
                            <label>INC-20A filed form along with challan <small style="color: red;"> (max size 2
                                    mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="upload_inc" id="uploadInc" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('uploadInc').addEventListener('change', function (event) {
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
                            <input type="file" name="declr_paidup"  id="Decl_Paid" class="form-control" style="height: 43px;" accept=".pdf, application/pdf" />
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
                <div id="documentUploadSection" style="display: none;">

                 <div class="row">
                        <div class="col-6">
                            <label>Fellowship Agreement<small style="color: red;"> (max size 2
                                    mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="upload_fellowship_agreement" id="uploadFellowAgree" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('uploadFellowAgree').addEventListener('change', function (event) {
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
                            <label>Grant Agreement Draft<small style="color: red;"> (max size 2
                                    mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="upload_grant_agreement" id="uploadGrantAgree" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('uploadFellowAgree').addEventListener('change', function (event) {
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
                            <label>Board Resolution For Grant<small style="color: red;"> (max size 2
                                    mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="upload_BR_grant" id="uploadBR_grant" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('uploadBR_grant').addEventListener('change', function (event) {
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
                            <label>Founder Consent<small style="color: red;"> (max size 2
                                    mb)</small></label>
                        </div>
                        <div class="col-6">
                            <input type="file" name="upload_founder_consent" id="uploadFellowAgree" class="form-control"
                                style="height: 43px;" accept=".pdf, application/pdf" />
                        </div>
                        <script>
                            document.getElementById('uploadFellowAgree').addEventListener('change', function (event) {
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
                </div>

                    <div class="submit-section">
                        <button type="submit" style="width: 100%;" id="reuploaddoc_submit"
                            class="btn btn-primary">Submit</button>
                    </div>

                </form>
                <script>
                    document.getElementById('reuploaddoc_Form').addEventListener('submit', function (event) {

                        document.getElementById('reuploaddoc_submit').setAttribute('disabled', 'true');
                    });
                </script>
            </div>
        </div>
    </div>
</div>
<!-- End Re-Upload Documents by startup Modal  -->
<div class="modal fade" id="patentDetailsModal" tabindex="-1" role="dialog" aria-labelledby="patentDetailsLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="patentDetailsLabel">Patent Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <input type="hidden" class="modal_ref_no" name="ref_no">
            <input type="hidden" class="startup_id" name="startup_id">
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                         <thead class="thead-dark">
                            <tr>
<!--                                 <th scope="col">Patent Application No</th>
                                  -->                                
                                <th scope="col">S.No</th>
                                <th scope="col">Title</th>
                                <th scope="col">Patent Number</th>
                                <th scope="col">Patent Status</th>
                                <th scope="col">Publication Country</th>
                                <th scope="col">Filing Date</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Rows will be populated by AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<!-- -------------------------------------------------------------------- -->

<div class="modal fade" id="copyrightDetailsModal" tabindex="-1" role="dialog" aria-labelledby="copyrightDetailsLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="copyrightDetailsLabel">Copyright Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <input type="hidden" class="modal_ref_no" name="ref_no">
            <input type="hidden" class="startup_id" name="startup_id">
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                          <thead class="thead-dark">
                            <tr>
                                <th scope="col">S.No.</th>
                                <th scope="col">Title</th>
                                <th scope="col">Owner</th>
                                <th scope="col">Registration Number</th>
                                <th scope="col">Issue Date</th>
                                <th scope="col">Duration (Years)</th>
                                <th scope="col">Action</th>

                            </tr>
                        </thead> 
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- -------------------------------------------------------- -->

<div class="modal fade" id="awardDetailsModal" tabindex="-1" role="dialog" aria-labelledby="awardDetailsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="awardDetailsLabel">Award Details</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                      <!--   <thead class="thead-dark">
                            <tr>
                                <th scope="col">S.No</th>
                                <th scope="col">Title</th>
                                <th scope="col">Description</th>
                            </tr>
                        </thead> -->
                        <tbody>
                            <!-- Dynamically populated rows -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!------------------------------------>
<div id="pdfViewerModal1" class="modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Award Image</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <img id="awardImage" src="" alt="Award Image" class="img-fluid">
            </div>
        </div>
    </div>
</div>
