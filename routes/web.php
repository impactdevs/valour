<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ReportTestController;
use App\Models\Tenant;
use App\Models\Sale;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get ('/', [TemplateController::class, 'home']);


Route::get('/test/send-sales-report', [ReportTestController::class, 'sendReport']);
Route::get('/test/pdf-preview', [ReportTestController::class, 'previewPDF']);

Route::get('/preview-pdf',[ReportTestController::class, 'preview']);



Route::post('/contact/send_email', [ContactController::class, 'sendEmail'])->name('contact.sendEmail');
