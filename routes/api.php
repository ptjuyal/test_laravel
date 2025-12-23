<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\MenuController;

Route::post('/auth/login', [AuthController::class, 'login']);


Route::get('/test', function () {
    return response()->json([
        'message' => 'Laravel API working'
    ]);
});
Route::get('/menus', [MenuController::class, 'index']);
/*Route::get('/menus', function () {
    return response()->json([
        'message' => 'menus data'
    ]);
});*/

?>