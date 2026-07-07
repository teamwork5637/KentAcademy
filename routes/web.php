<?php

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



use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Models\Student;
use App\Http\Controllers\FrontendController;
use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentAuthController;
use App\Http\Controllers\StudentMessagesController;

Route::get('/student/login',
    [StudentAuthController::class,'loginForm'])
    ->name('student.login');

Route::post('/student/login',
    [StudentAuthController::class,'login'])
    ->name('student.login.post');

Route::post('/student/logout',
    [StudentAuthController::class,'logout'])
    ->name('student.logout');

Route::get('/student/document/{index}', [
    StudentDashboardController::class,
    'viewDocument'
])->name('student.document');

Route::middleware('auth:student')->group(function () {

    Route::get('/student/dashboard',
        [StudentDashboardController::class, 'index'])
        ->name('student.dashboard');

    Route::post('/student/upload-document',
        [StudentDashboardController::class, 'uploadDocument'])
        ->name('student.upload.document');

    Route::post('/student/delete-document/{index}',
    [StudentDashboardController::class, 'deleteDocument'])
    ->name('student.delete.document');
/*
Route::get('/student/messages', [StudentMessagesController::class, 'index'])
    ->name('student.messages');

Route::post('/student/messages', [StudentMessagesController::class, 'store'])
    ->name('student.messages.store');
*/
});

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
], function () {

    Route::get('/', [FrontendController::class, 'home']);

    Route::post('/apply', function (Request $request) {

        Student::create([
            'full_name'  => $request->full_name,
            'phone'      => $request->phone,
            'country'    => $request->country,
            'university' => $request->university,
            'status'     => 'new',
        ]);

return response()->json([
    'success' => true,
    'message' => __('site.application_sent')
]);

});

Route::get('/document/{file}', function ($file) {

    $path = 'students/' . $file;

    if (!Storage::disk('public')->exists($path)) {
        abort(404);
    }

    return response()->file(
        storage_path('app/public/' . $path)
    );
});

});
