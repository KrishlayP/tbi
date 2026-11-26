<?php

namespace App\Http\Controllers;

use DB;
use Illuminate\Http\Request;
use App\Models\CompanySettings;
use App\Models\RolesPermissions;
use Brian2694\Toastr\Facades\Toastr;

/**
 * Class: SettingController
 * 
 * Description: Handles various settings in the HRMS application such as company settings, roles & permissions,
 * localization, salary settings, and email settings.
 * @author Rahul Tiwari
 * @copyright (c) 2023
 */
class SettingController extends Controller
{
    /** 
     * Displays company settings page.
     *
     * @return \Illuminate\View\View
     */
    public function companySettings()
    {
        $companySettings = CompanySettings::where('id', 1)->first();
        return view('settings.companysettings', compact('companySettings'));
    }

    /** 
     * Saves company settings record.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function saveRecord(Request $request)
    {
        // Fetch existing or create a new CompanySettings model
        $companySettings = CompanySettings::findOrNew(1);

        // Update or set the company settings attributes based on form input
        $companySettings->company_name = $request->input('company_name');
        $companySettings->contact_person = $request->input('contact_person');
        $companySettings->address = $request->input('address');
        $companySettings->country = $request->input('country');
        $companySettings->state_province = $request->input('state_province');
        $companySettings->city = $request->input('city');
        $companySettings->postal_code = $request->input('postal_code');
        $companySettings->email = $request->input('email');
        $companySettings->phone_number = $request->input('phone_number');
        $companySettings->mobile_number = $request->input('mobile_number');
        $companySettings->fax = $request->input('fax');
        $companySettings->website_url = $request->input('website_url');

        // Save the updated or newly created company settings
        $companySettings->save();

        // Fetch the updated company settings
        $companySettings = CompanySettings::findOrNew(1);

        // Pass the updated company settings data to the view
        return view('settings.companysettings', compact('companySettings'));

    }

    /** 
     * Displays roles & permissions page.
     *
     * @return \Illuminate\View\View
     */
    public function rolesPermissions()
    {
        $rolesPermissions = RolesPermissions::all();
        return view('settings.rolespermissions', compact('rolesPermissions'));
    }

    /** 
     * Adds role permissions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function addRecord(Request $request)
    {
        $request->validate([
            'roleName' => 'required|string|max:255',
        ]);

        try {
            // Check if role name exists, if not, create a new role
            // Add logic to add role permissions

            Toastr::success('Created new role successfully', 'Success');
            return redirect()->back();
        } catch (\Exception $e) {
            Toastr::error('Failed to add Role', 'Error');
            return redirect()->back();
        }
    }

    /** edit roles permissions */
    public function editRolesPermissions(Request $request)
    {
        DB::beginTransaction();
        try {
            $id = $request->id;
            $roleName = $request->roleName;

            $update = [
                'id' => $id,
                'permissions_name' => $roleName,
            ];

            RolesPermissions::where('id', $id)->update($update);
            DB::commit();
            Toastr::success('Role Name updated successfully :)', 'Success');
            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Role Name update fail :)', 'Error');
            return redirect()->back();
        }
    }

    /** delete roles permissions */
    public function deleteRolesPermissions(Request $request)
    {
        try {
            RolesPermissions::destroy($request->id);
            Toastr::success('Role Name deleted successfully :)', 'Success');
            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollback();
            Toastr::error('Role Name delete fail :)', 'Error');
            return redirect()->back();
        }
    }

    /** localization */
    public function localizationIndex()
    {
        return view('settings.localization');
    }

    /** salary settings */
    public function salarySettingsIndex()
    {
        return view('settings.salary-settings');
    }

    /** email Settings */
    public function emailSettingsIndex()
    {
        return view('settings.email-settings');
    }
}
