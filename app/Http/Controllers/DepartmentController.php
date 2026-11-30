<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function treasury(): View
    {
        return view('departments.treasury');
    }

    public function economicPlanningAndDecentralization(): View
    {
        return view('departments.economic-planning-and-decentralization');
    }

    public function accountantGeneral(): View
    {
        return view('departments.accountant-general');
    }

    public function nationalStatisticalOffice(): View
    {
        return view('departments.national-statistical-office');
    }
}
