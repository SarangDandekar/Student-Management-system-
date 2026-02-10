 <?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

// Is line ko change kijiye: pehle function tha, ab controller ka index use hoga
Route::get('/', [StudentController::class, 'index']);

// Yeh bilkul sahi hai
Route::post('/add-student', [StudentController::class, 'store']);