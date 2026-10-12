<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Support\Facades\Auth;

trait ResolvesDepartment
{
    protected function departmentId()
    {
        return Auth::user()->Primary_Department_id;
    }
}
