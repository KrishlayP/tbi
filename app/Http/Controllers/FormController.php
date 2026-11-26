<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Staff;
use App\Models\User;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use DB;

/**
 * Class FormController
 *
 * @package App\Http\Controllers
 *
 * This class handles various actions related to form management in an application.
 * It includes functions for viewing and managing form records, including viewing, updating, saving, and deleting records.
 *
 * @author Rahul Tiwari
 * @copyright (c) 2023
 */
class FormController extends Controller
{
    /**
     * View the main form page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('form.form');
    }

    /**
     * View the form records.
     *
     * @return \Illuminate\View\View
     */
    public function viewRecord()
    {
        $data = DB::table('staff')->get();
        return view('view_record.viewrecord', compact('data'));
    }

    /**
     * View the details of a specific record.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function viewDetail($id)
    {
        $data = DB::table('staff')->where('id', $id)->get();
        return view('view_record.viewdetail', compact('data'));

    }

    /**
     * View the update form for a specific record.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function viewUpdate(Request $request)
    {
        try {
            $id = $request->id;
            $user_id = $request->user_id;
            $fullName = $request->fullName;
            $sex = $request->sex;
            $emailAddress = $request->emailAddress;
            $phone_number = $request->phone_number;
            $position = $request->position;
            $department = $request->department;
            $salary = $request->salary;

            $update = [

                'id' => $id,
                'user_id' => $user_id,
                'full_name' => $fullName,
                'sex' => $sex,
                'email_address' => $emailAddress,
                'phone_number' => $phone_number,
                'position' => $position,
                'department' => $department,
                'salary' => $salary,
            ];
            Staff::where('id', $request->id)->update($update);
            Toastr::success('Data updated successfully :)', 'Success');
            return redirect()->route('form/view/detail');
        } catch (\Exception $e) {

            Toastr::error('Data updated fail :)', 'Error');
            return redirect()->route('form/view/detail');
        }
    }

    /**
     * Save a new record.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function saveRecord(Request $request)
    {
        $request->validate([
            'fullName' => 'required|string|max:255',
            'sex' => 'required',
            'emailAddress' => 'required|string|email|max:255',
            'phone_number' => 'required|numeric|min:9',
            'position' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'salary' => 'required|string|max:255',
        ]);
        try {
            $fullName = $request->fullName;
            $sex = $request->sex;
            $emailAddress = $request->emailAddress;
            $phone_number = $request->phone_number;
            $position = $request->position;
            $department = $request->department;
            $salary = $request->salary;

            $Staff = new Staff();
            $Staff->full_name = $fullName;
            $Staff->sex = $sex;
            $Staff->email_address = $emailAddress;
            $Staff->phone_number = $phone_number;
            $Staff->position = $position;
            $Staff->department = $department;
            $Staff->salary = $salary;
            $Staff->save();

            Toastr::success('Data added successfully :)', 'Success');
            return redirect()->back();

        } catch (\Exception $e) {

            Toastr::error('Data added fail :)', 'Error');
            return redirect()->back();
        }
    }

    /**
     * View the delete confirmation page for a specific record.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function viewDelete($id)
    {
        $delete = Staff::find($id);
        $delete->delete();
        Toastr::success('Data deleted successfully :)', 'Success');
        return redirect()->route('form/view/detail');
    }
}
