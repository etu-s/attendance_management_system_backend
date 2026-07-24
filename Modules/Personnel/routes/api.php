<?php

use Illuminate\Support\Facades\Route;
use Modules\Personnel\Http\Controllers\PersonnelController;
use Modules\Personnel\Http\Controllers\PersonnelEmployeeController;
use Modules\Personnel\Http\Controllers\PersonnelDepartmentController;
use Modules\Personnel\Http\Controllers\PersonnelPositionController;
use Modules\Personnel\Http\Controllers\PersonnelCompanyController;
use Modules\Personnel\Http\Controllers\PersonnelAreaController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('personnel', PersonnelController::class)->names('personnel');
    Route::apiResource('personnel-employees', PersonnelEmployeeController::class)->names('personnel-employees');
    Route::apiResource('personnel-departments', PersonnelDepartmentController::class)->names('personnel-departments');
    Route::apiResource('personnel-positions', PersonnelPositionController::class)->names('personnel-positions');
    Route::apiResource('personnel-companies', PersonnelCompanyController::class)->names('personnel-companies');
    Route::apiResource('personnel-areas', PersonnelAreaController::class)->names('personnel-areas');
});
