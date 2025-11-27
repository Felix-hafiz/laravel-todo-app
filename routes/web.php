<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/todo');
});

Route::get('/todo', [TodoController::class, 'get']);

Route::post('/todo', [TodoController::class, 'create']);

Route::delete('/todo/{id}', [TodoController::class, 'delete']);

Route::put('/todo/{id}', [TodoController::class, 'update']);
