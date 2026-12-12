<?php

use Illuminate\Support\Facades\Route;
use Modules\Lamaran\Http\Controllers\LamaranController;

Route::middleware(['auth'])->group(function () {
    Route::resource('lamarans', LamaranController::class)
        ->names('lamaran');
});
