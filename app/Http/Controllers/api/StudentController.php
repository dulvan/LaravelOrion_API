<?php

namespace App\Http\Controllers\api;

use App\Models\Student;
use Illuminate\Http\Request;
use Orion\Concerns\DisableAuthorization;
use Orion\Http\Controllers\Controller;
use Orion\Concerns\DisablePagination;


class StudentController extends Controller
{
    use DisablePagination;
    use DisableAuthorization;
    protected $model = Student::class;
}
