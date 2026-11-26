<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

/**
 * Class ExpenseReportsController
 *
 * @package App\Http\Controllers
 *
 * This class handles various actions related to expense reporting in an application.
 * It includes functions for viewing different types of expense reports, such as daily reports, invoice reports,
 * leave reports, payment reports, and employee reports.
 *
 * @author Rahul Tiwari
 * @copyright (c) 2023
 */
class ExpenseReportsController extends Controller
{
    /**
     * View the main expense report page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('reports.expensereport');
    }

    /**
     * View the invoice reports page.
     *
     * @return \Illuminate\View\View
     */
    public function invoiceReports()
    {
        return view('reports.invoicereports');
    }

    /**
     * View the daily report page.
     *
     * @return \Illuminate\View\View
     */
    public function dailyReport()
    {
        return view('reports.dailyreports');
    }

    /**
     * View the leave reports page.
     * Retrieves leave data and passes it to the view.
     *
     * @return \Illuminate\View\View
     */
    public function leaveReport()
    {
        $currentYear = now()->year;

        $leaves = DB::table('leaves_admins')
            ->join('users', 'users.user_id', '=', 'leaves_admins.user_id')
            ->select('leaves_admins.*', 'users.email', 'users.user_id', 'users.name', 'users.avatar')
            ->whereYear('leaves_admins.from_date', $currentYear)
            ->whereYear('leaves_admins.to_date', $currentYear)
                    ->orderBy('leaves_admins.id', 'desc') 
            ->get();
        return view('reports.leavereports', compact('leaves'));
    }



    public function travelreport()
    {
        $currentYear = now()->year;

        $travel = DB::table('travel')
        ->join('users', 'users.user_id', '=', 'travel.user_id')
        ->join('employees', 'employees.employee_id', '=', 'travel.user_id')
        ->select('travel.*', 'users.email', 'users.user_id', 'users.name', 'users.avatar', 'employees.department', 'employees.position')
        ->whereYear('travel.trv_from_date', $currentYear)
            ->whereYear('travel.trv_to_date', $currentYear)
            ->orderBy('travel.id', 'desc')
            ->get();

        return view('reports.travelreports', compact('travel'));
    }

    
    public function archiveleaveReport($year = null)
    {
        // If $year is not provided or is not in the last 5 years, default to the current year
        $lastFiveYears = range(now()->year, now()->year - 4);
        $year = in_array($year, $lastFiveYears) ? $year : now()->year;

        // Retrieve leaves for the specified year
        $leaves = DB::table('leaves_admins')
            ->join('users', 'users.user_id', '=', 'leaves_admins.user_id')
            ->select('leaves_admins.*', 'users.email', 'users.user_id', 'users.name', 'users.avatar')
            ->whereYear('leaves_admins.to_date', $year)  
            ->orderBy('leaves_admins.id', 'desc')
            ->get();

        return view('reports.archiveleaves', compact('leaves', 'year', 'lastFiveYears'));
    }
    /**
     * View the payments report index page.
     *
     * @return \Illuminate\View\View
     */
    public function paymentsReportIndex()
    {
        return view('reports.payments-reports');
    }

    /**
     * View the employee reports index page.
     *
     * @return \Illuminate\View\View
     */
    public function employeeReportsIndex()
    {
        $employees = DB::table('employees')
            ->join('users', 'users.user_id', '=', 'employees.employee_id')
            ->select('employees.*', 'users.*')
            ->get();
        return view('reports.employee-reports', compact('employees'));
    }

}
