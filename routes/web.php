
<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

Route::get('/', function () { // Теперь  это ГЛАВНАЯ страница
    return view('report.index');
})->name('report.index');

Route::get("/reports/create", function () {
    return view("report.create");
})->name("report.create");

Route::get("/", [ReportController::class, "index"])->name("report.index");

Route::delete("/reports/{report}", [ReportController::class, "destroy"])->name("reports.destroy");

Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.edit');
Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');