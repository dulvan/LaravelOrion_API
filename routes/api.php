<?php

use Illuminate\Http\Request;
use App\Http\Controllers\api\StudentController;
use Orion\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use Orion\Facades\Orion;


Route::group([ 'as' => 'api.' ], function () {
Orion::resource('students', StudentController::class);
});
