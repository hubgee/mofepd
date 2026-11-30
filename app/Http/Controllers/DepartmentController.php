<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function treasury(): View
    {
        return view('departments.treasury');
    }
}
