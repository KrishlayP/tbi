<?php

use App\Models\Incubation;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\IncubationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserRoleController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/** for displaying file from local storage */

/** for side bar menu active */
if (!function_exists('set_active')) {
    function set_active($route)
    {
        if (is_array($route)) {
            return in_array(Request::path(), $route) ? 'active' : '';
        }
        return Request::path() == $route ? 'active' : '';
    }
}


Route::get('/', function () {
    return view('auth.login');
});

Route::group(['middleware' => 'auth'], function () {
    Route::get('home', function () {
        return view('home');
    });
});

Auth::routes();

Route::group(['namespace' => 'App\Http\Controllers\Auth'], function () {
    // -----------------------------login----------------------------------------//
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::post('/login', 'authenticate')->middleware('throttle:5,1');
        Route::post('/logout', 'logout')->middleware('auth')->name('logout');
    });

    // ------------------------------ register ----------------------------------//
    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'register')->name('register');
        Route::post('/register', 'storeUser')->name('register');
    });

    // ----------------------------- forget password ----------------------------//
    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::get('forget-password', 'getEmail')->name('forget-password');
        Route::post('forget-password', 'postEmail')->middleware('throttle:5,1')->name('forget-password');
    });

    // ----------------------------- reset password -----------------------------//
    Route::controller(ResetPasswordController::class)->group(function () {
        Route::get('password/reset/{token}', 'ResetPasswordController@getPassword')->name('password.reset');
        Route::post('reset-password', 'updatePassword')->middleware('throttle:5,1');
    });
});

Route::group(['namespace' => 'App\Http\Controllers'], function () {
    // ----------------------------- main dashboard ------------------------------//
    Route::controller(HomeController::class)->group(function () {
        Route::get('/home', 'index')->name('home');
        Route::get('em/dashboard', 'emDashboard')->name('em/dashboard');
        Route::get('incubatees/dashboard', 'incubateesDashboard')->name('incubatees/dashboard');
        Route::get('/images/{filename}', 'HomeController@getImage')->name('images.show');
        Route::post('event/store', 'postStore')->middleware('auth')->name('event/store');
        Route::get('calendar', 'showCalendar')->name('calendar');
        Route::post('/viewDomainApplications', 'HomeController@viewDomainApplications')->name('viewDomainApplications');
    });

    // ----------------------------- lock screen --------------------------------//
    Route::controller(LockScreen::class)->group(function () {
        Route::get('lock_screen', 'lockScreen')->middleware('auth')->name('lock_screen');
        Route::post('unlock', 'unlock')->middleware(['auth', 'throttle:5,1'])->name('unlock');
    });

    // -----------------------------settings-------------------------------------//
    Route::controller(SettingController::class)->group(function () {
        Route::get('company/settings/page', 'companySettings')->middleware(['auth', 'can:admin-access'])->name('company/settings/page');
        /** index page */
        Route::post('company/settings/save', 'saveRecord')->middleware(['auth', 'can:admin-access'])->name('company/settings/save');
        /** save record or update */
        Route::get('roles/permissions/page', 'rolesPermissions')->middleware(['auth', 'can:admin-access'])->name('roles/permissions/page');
        Route::post('roles/permissions/save', 'addRecord')->middleware(['auth', 'can:admin-access'])->name('roles/permissions/save');
        Route::post('roles/permissions/update', 'editRolesPermissions')->middleware(['auth', 'can:admin-access'])->name('roles/permissions/update');
        Route::post('roles/permissions/delete', 'deleteRolesPermissions')->middleware(['auth', 'can:admin-access'])->name('roles/permissions/delete');
        Route::get('localization/page', 'localizationIndex')->middleware(['auth', 'can:admin-access'])->name('localization/page');
        /** index page localization */
        Route::get('salary/settings/page', 'salarySettingsIndex')->middleware(['auth', 'can:admin-access'])->name('salary/settings/page');
        /** index page salary settings */
        Route::get('email/settings/page', 'emailSettingsIndex')->middleware(['auth', 'can:admin-access'])->name('email/settings/page');
        /** index page email settings */
    });

    // ----------------------------- manage users -------d-----------------------//
    Route::controller(UserManagementController::class)->group(function () {
        Route::get('profile_user', 'profile')->middleware('auth')->name('profile_user');
        Route::post('profile/information/save', 'profileInformation')->middleware('auth')->name('profile/information/save');
        Route::post('profile/personalinformation/save', 'personalInformation')->middleware('auth')->name('profile/personalinformation/save');
        Route::post('profile/emergencycontact/save', 'emergencycontact')->middleware('auth')->name('profile/emergencycontact/save');
        Route::get('userManagement', 'index')->middleware('auth')->name('userManagement');
        Route::post('update', 'update')->middleware('auth')->name('update');
        Route::post('user-management/addNewUserSave', 'UserManagementController@Save')->middleware(['auth', 'can:admin-access'])->name('addNewUserSave');
        Route::post('user-management/saveRecord', 'UserManagementController@saveRecord')->middleware(['auth', 'can:admin-access'])->name('Save');
        Route::post('module_permission', 'module_permission')->middleware(['auth', 'can:admin-access'])->name('module_permission');
        Route::post('user/delete', 'delete')->middleware(['auth', 'can:admin-access'])->name('user/delete');
        Route::post('user/makeApprover', 'makeApprover')->middleware(['auth', 'can:admin-access'])->name('user/makeApprover');
        Route::get('activity/log', 'activityLog')->middleware(['auth', 'can:admin-access'])->name('activity/log');
        Route::get('activity/login/logout', 'activityLogInLogOut')->middleware(['auth', 'can:admin-access'])->name('activity/login/logout');
        Route::get('change/password', 'changePasswordView')->middleware('auth')->name('change/password');
        Route::post('change/password/db', 'changePasswordDB')->middleware(['auth', 'throttle:5,1'])->name('change/password/db');
        Route::post('user/qualifications/save', 'UserManagementController@saveUserQualifications')->middleware('auth')->name('user/qualifications/save');
        Route::post('user/expertise/save', 'UserManagementController@saveUserExpertise')->middleware('auth')->name('user/expertise/save');
        Route::post('user/profile/emergency/contact/save', 'emergencyContactSaveOrUpdate')->middleware('auth')->name('user/profile/emergency/contact/save');
        /** save or update emergency contact */
        Route::get('get-users-data', 'getUsersData')->name('get-users-data');
    });

    Route::controller(PDFController::class)->group(function () {
        Route::get('generate-pdf', 'generatePDF')->middleware('auth')->name('form/employee/reports/page');
    });



    // ---------------------------- form employee ---------------------------//
    
    // ------------------------Start Up dummy  View -------------------------//
    Route::controller(StartupController::class)->group(function () {
        Route::get('graduated/startups', 'index')->middleware(['auth', 'can:internal-access'])->name('graduated/startups');
        Route::get('rejected/startups', 'rejected')->middleware(['auth', 'can:internal-access'])->name('rejected/startups');
        Route::get('centralised/startups', 'centralised')->middleware(['auth', 'can:internal-access'])->name('centralised/startups');
        Route::get('centralised/startups/export', 'exportIncubatedStartups')->middleware(['auth', 'can:internal-access'])->name('centralised.startups.export');
        Route::get('reincubated/startups', 'reincubated')->middleware(['auth', 'can:internal-access'])->name('reincubated/startups');
        Route::get('startup_details/{startup_id}/{hashFragment}', 'viewDetails')->middleware(['auth', 'can:internal-access'])->name('startup_details/{startup_id}/{hashFragment}');
        Route::post('/filter-results', 'filterResults')->middleware(['auth', 'can:internal-access'])->name('filter.results');
        Route::get('expired/startups', 'expired')->middleware(['auth', 'can:internal-access'])->name('expired/startups');
        Route::post('graduate-startup', 'graduateStartup')->middleware(['auth', 'can:internal-access'])->name('graduate.startup');
        Route::get('/download-Grant-Forms', 'StartupController@download_GrantForms')->middleware('auth');
        Route::post('/download-grant-template','StartupController@downloadGrantTemplate')->name('download.grant-template')->middleware('auth');
;

    });




    // --------------------------- Incubation  -------------------------//
    Route::controller(IncubationController::class)->group(function () {
        Route::get('incubation/dashboard/index', 'incubationDashboard')->middleware('auth')->name('incubation/dashboard/index');
        Route::get('incubation/incubationApplication', 'incubationApplication')->name('incubation/incubationApplication');
        Route::get('incubation/applicationform', 'index')->name('incubation/applicationform');
        Route::get('incubation/applications/export-results', 'exportApprovedRejected')->middleware(['auth', 'can:internal-access'])->name('incubation.applications.export-results');
        Route::get('application/timeline/search', 'searchApplicationTimeline')->middleware(['auth', 'can:internal-access'])->name('application.timeline.search');
        Route::post('form/assign-iec-date', 'assignIecDate')->middleware(['auth', 'can:internal-access'])->name('form.assign-iec-date');
        Route::post('form/assignvertical', 'assignVertical')->middleware(['auth', 'can:internal-access'])->name('form/assignvertical');
        Route::post('form/switch_vertical', 'switchVertical')->middleware(['auth', 'can:internal-access'])->name('form/switch_vertical');
        Route::post('form/rateapplication', 'rateApplication')->middleware(['auth', 'can:internal-access'])->name('form/rateapplication');
        Route::post('form/overridefeedback', 'overrideFeedback')->middleware(['auth', 'can:internal-access'])->name('form/overridefeedback');
        Route::post('form/approve', 'approve')->middleware(['auth', 'can:internal-access'])->name('form/approve');
        Route::post('form/reject', 'reject')->middleware(['auth', 'can:internal-access'])->name('form/reject');
        Route::post('form/not_applicable/{variableName}', 'IncubationController@not_applicable')->middleware(['auth', 'can:internal-access'])->name('form/not_applicable');
/*         Route::get('form/incubation/{incubationid}', 'IncubationController@viewApplicationDetails')->middleware('auth')->name('form.incubation.details');
 */        Route::get('form/incubation/{incubationid}', 'IncubationController@viewApplicationDetails')->middleware('auth')->name('form/incubation/{incubationid}');
      Route::get('form/incubation_docReview/{incubationid}', 'IncubationController@incubation_docReview')->middleware('auth')->name('form/incubation_docReview/{incubationid}');
        Route::post('form/applicationsubmit1', 'applicationsubmit1')->name('form/applicationsubmit1');
        Route::post('form/satisfied', 'satisfied')->middleware(['auth', 'can:internal-access'])->name('form/satisfied');
        Route::post('form/eec', 'eec')->middleware(['auth', 'can:internal-access'])->name('form/eec');
        Route::post('form/unsatisfied', 'unsatisfied')->middleware(['auth', 'can:internal-access'])->name('form/unsatisfied');
        Route::post('form/uploadmom', 'uploadmom')->middleware(['auth', 'can:internal-access'])->name('form/uploadmom');
        Route::post('form/uploadmou', 'uploadmou')->middleware(['auth', 'can:internal-access'])->name('form/uploadmou');
        Route::post('form/finalapproval', 'finalapproval')->middleware(['auth', 'can:internal-access'])->name('form/finalapproval');
        Route::post('form/finalreject', 'finalreject')->middleware(['auth', 'can:internal-access'])->name('form/finalreject');
        Route::post('form/upload_documents', 'upload_documents')->middleware('auth')->name('form/upload_documents');
        // routes/web.php or routes/api.php
        Route::post('/upload-files', 'IncubationController@uploadSelectedDocuments')->middleware('auth');
        Route::post('/upload-multiple-files', 'IncubationController@move_documents')->middleware('auth')->name('upload.documents');
        //Route::get('', 'IncubationController@downloadFile')->middleware('auth')->name('download.forms');


// Route::post('/upload-selected-documents', 'IncubationController@uploadSelectedDocuments')->name('upload.selected.documents');

        Route::get('form/startup/pdf/{id}', 'startup_PDF')->middleware('auth')->name('form/startup/pdf');
        Route::get('form/startup/{startupId}/graduation-certificate', 'downloadGraduationCertificate')->middleware('auth')->name('graduation-certificate.download');
        Route::get('incubation/view/{ref_no}', 'IncubationController@viewApplicationDetails')->middleware('auth')->name('incubation/view');
        Route::put('/reupload-cv/{id}', 'IncubationController@reuploadCv')->middleware('auth')->name('reupload.cv');
        Route::put('/reupload-Kyc/{id}', 'IncubationController@reuploadKyc')->middleware('auth')->name('reupload.kyc');
        Route::put('/document/comment', 'IncubationController@submitComment')->middleware('auth')->name('document.comment');
        Route::get('/incubation', 'IncubationController@index')->middleware('auth')->name('incubation.index');
        Route::post('form/unsatisfied_comment', 'unsatisfied_comment')->middleware(['auth', 'can:internal-access'])->name('form/unsatisfied_comment');
        Route::post('/save-rejection-reason', 'IncubationController@saveRejectionReason')->middleware(['auth', 'can:internal-access'])->name('save-rejection-reason');
        // Route::post('/request-documents', 'IncubationController@requestDocuments')->name('request-documents');
        Route::post('/request-documents/{application_id}', 'IncubationController@requestDocuments')->middleware('auth')->name('request-documents');
        Route::post('/saveMultiRejectionReason', 'IncubationController@saveMultiRejectionReason')->middleware('auth')->name('save-rejection-reason');
        Route::get('/startup_documents/{filename}', 'IncubationController@show')->middleware('auth')->name('startup_documents.show');
        Route::get('view/document/{filename}', 'IncubationController@viewDocument')->middleware('auth')->name('view.file');
        Route::get('view/legal-document/{filename}', 'IncubationController@viewLegalDocument')->middleware('auth')->name('viewlegal.file');
        Route::get('/override-feedback/{applicationId}', 'IncubationController@fetchOverrideFeedback')->middleware('auth')->name('override-feedback');
        Route::get('/comments/{id}', 'IncubationController@showComments')->middleware('auth')->name('comments.show');
        Route::get('/documents/{id}',  'IncubationController@show')->middleware('auth')->name('documents.show');
        Route::post('/submit-comment', 'IncubationController@submitComment')->middleware('auth');
        Route::post('/upload-file', 'IncubationController@requestedFileUpload')->middleware('auth');
        Route::get('/fetch-pdf/{filename}', 'IncubationController@fetchPdf')->middleware('auth');
        Route::post('form/equity_sharing', 'equity_sharing')->name('form/equity_sharing');
        Route::get('view-document/{filename}', 'IncubationController@uploadedviewDocument')->middleware('auth')->name('viewDocuments');
        Route::post('/check-cin', 'IncubationController@checkCin')->name('check-cin');
        Route::post('/check-pan-email', 'IncubationController@checkPanEmail')->name('check-pan-email');
        Route::get('storage/uploads/incubationApplication/incubation_documents/{filename}', 'IncubationController@showImage')->middleware('auth');
        Route::post('/view-document', 'IncubationController@uploadedviewDocument1')->middleware('auth');
        Route::get('/download-zip-files', 'IncubationController@downloadFile')->middleware('auth')->name('download.forms');
        Route::get('/download-pitchdeck', function () {
    $path = storage_path('app/public/uploads/incubationApplication/SIIC_Pitch_Deck_Template.pptx');
    return response()->download($path, 'SIIC_Pitch_Deck_Template.pptx');
});


    });

        // ----------------------- Incubation Sub-Controllers  --------------------------//
        // Phase A: Dashboard Reads (migrated to Incubation\DashboardReadController)
        Route::controller(\App\Http\Controllers\Incubation\DashboardReadController::class)->group(function () {
            Route::post('viewForEditCompanyProfile', 'viewForEditCompanyProfile')->middleware('auth')->name('viewForEditCompanyProfile');
            Route::post('viewForCompanyDetails', 'viewForCompanyDetails')->middleware('auth')->name('viewForCompanyDetails');
            Route::post('get-cofounders', 'getCofoundersByStartupId')->middleware('auth')->name('get-cofounders');
        });

        // Phase B: Achievements (migrated to Incubation\AchievementController)
        Route::controller(\App\Http\Controllers\Incubation\AchievementController::class)->group(function () {
            Route::post('form/addAward', 'add_award')->middleware('auth')->name('form/addAward');
            Route::post('form/addPatent', 'add_patent')->middleware('auth')->name('form/addPatent');
            Route::post('form/addCopyright', 'add_copyright')->middleware('auth')->name('form/addCopyright');
            Route::post('/get-patent-details', 'getPatentDetails')->middleware('auth')->name('getPatentDetails');
            Route::post('/get-copyright-details', 'getCopyrightDetails')->middleware('auth')->name('getCopyrightDetails');
            Route::post('/get-award-details', 'getAwardDetails')->middleware('auth')->name('getAwardDetails');
            Route::post('/update-patent-details', 'update_patent_details')->middleware('auth')->name('/update-patent-details');
            Route::post('/update-award-details', 'update_award')->middleware('auth')->name('update.award.details');
            Route::post('/update-copyright-details', 'update_copyright')->middleware('auth')->name('update.copyright.details');
        });

        // Phase C: Documents (migrated to Incubation\StartupDocumentController)
        Route::controller(\App\Http\Controllers\Incubation\StartupDocumentController::class)->group(function () {
            Route::post('form/uploadStartupDocuments/{id}', 'upload_startupDocuments')->middleware('auth')->name('form/uploadStartupDocuments');
            Route::post('form/uploadBalancesheet/{id}', 'uploadBalanceSheet')->middleware('auth')->name('form/uploadBalancesheet');
            Route::get('/fetch-pdf/{filename}', 'fetchPdf')->middleware('auth');
            Route::get('/fetch-grantdoc/{filename}', 'fetchPdf_grantdocs')->middleware('auth');
            Route::get('storage/uploads/incubationApplication/incubation_documents/{filename}', 'showImage')->middleware('auth');
            Route::get('view/legal-document/{filename}', 'viewLegalDocument')->middleware('auth')->name('viewlegal.file');
            Route::get('/download-user-manual', 'downloadUserManual')->middleware('auth')->name('download.user.manual');
        });

        // Phase D: Financials (migrated to Incubation\FinancialController)
        Route::controller(\App\Http\Controllers\Incubation\FinancialController::class)->group(function () {
            Route::post('form/addFunding', 'add_fund')->middleware('auth')->name('form/addFunding');
            Route::post('form/editFunding', 'edit_fund')->middleware('auth')->name('form/editFunding');
            Route::post('form/addRevenue', 'add_revenue')->middleware('auth')->name('form/addRevenue');
            Route::post('form/AddEquity', 'add_equity')->middleware('auth')->name('form/AddEquity');
            Route::post('/form/UpdateEquity', 'update_equity')->middleware('auth')->name('form/UpdateEquity');
        });

        // Phase E: Founder + Company Profile
        Route::controller(\App\Http\Controllers\Incubation\FounderController::class)->group(function () {
            Route::post('form/editFounderProfile', 'update_founderProfile')->middleware('auth')->name('form/editFounderProfile');
        });

        Route::controller(\App\Http\Controllers\Incubation\CompanyProfileController::class)->group(function () {
            Route::post('form/editCompanyProfile', 'update_CompanyProfile')->middleware('auth')->name('form/editCompanyProfile');
            Route::post('form/updateLogo', 'update_CompanyLogo')->middleware('auth')->name('form/updateLogo');
        });

        // Phase F: Agreements (migrated to Incubation\AgreementController)
        Route::controller(\App\Http\Controllers\Incubation\AgreementController::class)->group(function () {
            Route::post('/submit-agreements', 'store_startupAgreement')->middleware('auth')->name('/submit-agreements');
            Route::post('/edit-agreements', 'edit_startupAgreement')->middleware('auth')->name('/edit-agreements');
            Route::get('/get-agreements/{startupId}', 'getStartupAgreements')->middleware('auth');
            Route::get('view_grant/document/{filename}', 'viewgrant_Document')->middleware('auth')->name('view_grant.file');
            Route::post('/document/satisfied', 'satisfiedAction')->middleware('auth')->name('/document/satisfied');
            Route::post('/grant-agreement/upload', 'upload_grantAgreement')->middleware('auth')->name('/grant-agreement/upload');
        });

        // Keep unrelated route that was inside the old group
        Route::get('view/document/{filename}', 'IncubationController@viewDocument')->middleware('auth')->name('view.file');

        

});

use App\Http\Controllers\ProgramStartupsController;

Route::controller(ProgramStartupsController::class)->group(function () {
    Route::get('program/programapplication',  'index')->name('program/programapplication');
    Route::post('form/assignvertical_program', 'assignVertical')->middleware(['auth', 'can:internal-access'])->name('form/assignvertical_program');
    Route::post('form/move-to-program', 'moveToProgram')->middleware(['auth', 'can:internal-access'])->name('form/move-to-program');
    Route::post('form/change-program', 'changeProgram')->middleware(['auth', 'can:internal-access'])->name('form/change-program');
    Route::post('form/satisfied/prgm', 'satisfied_prgm')->middleware(['auth', 'can:internal-access'])->name('form/satisfied/prgm');
    Route::post('/program/store',  'addProgram')->name('program.store');
    Route::get('program/programdetails', 'programdetails')->middleware(['auth', 'can:internal-access'])->name('program/programdetails');
    Route::get('program/applications/list', 'programApplications')->middleware(['auth', 'can:internal-access'])->name('program.applications.list');
    Route::put('/program/{id}',  'update')->name('program.update');
    Route::delete('/program/{id}', 'destroy')->name('program.destroy');
    Route::post('/upload-incubation-certificate','uploadCertificate')->name('upload.incubation.certificate');
    Route::post('form/program_equity_sharing', 'program_equity_sharing')->name('form/program_equity_sharing');
    Route::post('/accept-response', 'acceptResponse')->name('accept_response');
    Route::post('/reject-response', 'rejectResponse')->name('reject_response');
    Route::post('form/uploadprogram_mou', 'uploadprogram_mou')->middleware(['auth', 'can:internal-access'])->name('form/uploadprogram_mou');
    Route::get('/program_logo/{filename}', 'getImage')->name('program_logo.show');


});


//----------------------------Roles and responsibility----------------//
Route::controller(RoleController::class)->group(function () {
    Route::get('form/role/page', 'rolesIndex')->middleware(['auth', 'can:admin-access'])->name('form/role/page');
    Route::post('form/role/save', 'saveRecordRole')->middleware(['auth', 'can:admin-access'])->name('form/role/save');
    Route::post('form/role/update', 'updateRecordRole')->middleware(['auth', 'can:admin-access'])->name('form/role/update');
    Route::post('form/role/delete', 'deleteRecordRole')->middleware(['auth', 'can:admin-access'])->name('form/role/delete');
});
Route::controller(UserRoleController::class)->group(function () {
    Route::get('viewUserRoles/{userId}', 'viewUserRoles')->middleware(['auth', 'can:admin-access'])->name('view.user.roles');
    Route::post('assignRoles', 'assignRoles')->middleware(['auth', 'can:admin-access'])->name('assign.roles');
    Route::post('updateUserRoles', 'updateUserRoles')->middleware(['auth', 'can:admin-access'])->name('update.roles');
    Route::post('deleteUserRoles', 'deleteUserRoles')->middleware(['auth', 'can:admin-access'])->name('delete.roles');
});
