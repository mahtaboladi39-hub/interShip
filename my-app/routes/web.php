   <?php

   use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/index', [HomeController::class, 'index']);
   Route::get('/index', function () {
       return view('index');
   });
