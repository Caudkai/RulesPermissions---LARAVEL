<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aqui você pode registrar rotas para sua API. Elas serão prefixadas com /api
| e terão o middleware 'api'.
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
