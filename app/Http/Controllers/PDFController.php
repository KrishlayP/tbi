<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use PDF;
use DB;

class PDFController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function generatePDF()
    // {
    //     $users = User::get();

    //     $data = [
    //         'title' => 'Welcome to ItSolutionStuff.com',
    //         'date' => date('m/d/Y'),
    //         'users' => $users,
    //     ];

    //     $pdf = PDF::loadView('myPDF', $data);

    //     return $pdf->download('itsolutionstuff.pdf');


    // }

    // public function generatePDF(Request $request)
    // {
    //     $employees = DB::table('employees')
    //         ->select(
    //             'id',
    //             'name',
    //             'email',
    //             // Add other columns from the employees table
    //         )
    //         ->get();

    //     $pdf = PDF::loadView('reports.employee-reports', compact('employees'));
    //     return $pdf->download('pdfview.pdf');
    // }

    public function generatePDF(Request $request)
    {
        // $employees = DB::table('employees')->get();
        $employees = DB::table('employees')
            ->join('users', 'users.user_id', '=', 'employees.employee_id')
            ->select('employees.*', 'users.*')
            ->get();

        $pdf = PDF::loadView('reports.employee-reports', compact('employees'));
        return $pdf->download('pdfview.pdf');
    }



}