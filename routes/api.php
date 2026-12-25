<?php

// use App\Http\Controllers\Api\FarmlandController;
use App\Http\Controllers\Api\TaskServeurController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CryptageController;

Route::prefix('farmlands')->name('farmlands.')->group(function () {

    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/', [
            TaskServeurController::class,
            'index'
        ]);
        Route::get('/month/{month}', [
            TaskServeurController::class,
            'getTasksByMonth'
        ]);
        Route::get('/player/{playerId}/{private?}', [
            TaskServeurController::class,
            'getTasksByPlayer'
        ]);
        Route::post('/create/{private?}', [
            TaskServeurController::class,
            'store'
        ]);
        Route::delete('/delete/{id}', [
            TaskServeurController::class,
            'destroy'
        ]);
        
    });

    // Route::get('/', [
    //     FarmlandController::class,
    //     'index'
    // ]);

    // Route::get('/{farmland}', [
    //     FarmlandController::class,
    //     'show'
    // ]);

    // Route::get('/{farmland}/check', [
    //     FarmlandController::class,
    //     'check'
    // ]);

    // Route::post('/{farmland}/reserve/', [
    //     FarmlandController::class,
    //     'reserve'
    // ]);

    // Route::delete('/{farmland}/reserve', [
    //     FarmlandController::class,
    //     'release'
    // ]);

});

// Route::prefix('serveur-fs25')->group(function () {

//     Route::get('/stats', [
//         \App\Http\Controllers\ServeurFs25::class,
//         'getStats'
//     ]);

//     Route::get('/ping', [
//         \App\Http\Controllers\ServeurFs25::class,
//         'ping'
//     ]);

//     Route::get('/status', [
//         \App\Http\Controllers\ServeurFs25::class,
//         'getServerStatus'
//     ]);

//     Route::get('/mods', [
//         \App\Http\Controllers\ServeurFs25::class,
//         'getMods'
//     ]);

//     Route::get('/player', [
//         \App\Http\Controllers\ServeurFs25::class,
//         'getPlayer'
//     ]);

//     Route::get('/uptime', [
//         \App\Http\Controllers\ServeurFs25::class,
//         'getUptime'
//     ]);

//     Route::get('/buy', [
//         \App\Http\Controllers\ServeurFs25::class,
//         'buy'
//     ]);

//     Route::post('/admin-serv-password', [
//         \App\Http\Controllers\ServeurFs25::class,
//         'adminServPassword'
//     ]);
// });


Route::prefix('ivao')->group(function () {

    Route::get('/', [
        \App\Http\Controllers\IvaoController::class,
        'index'
    ]);

    Route::get('/metar/{icao}', [
        \App\Http\Controllers\IvaoController::class,
        'metar'
    ]);

    Route::get('/taf/{icao}', [
        \App\Http\Controllers\IvaoController::class,
        'taf'
    ]);

    Route::get('/atis/{icao}/{position?}', [
        \App\Http\Controllers\IvaoController::class,
        'atis'
    ]);

});

Route::prefix('wow')->group(function () {

    Route::get('/', [
        \App\Http\Controllers\WowController::class,
        'index'
    ]);

    Route::get('/{zone}/{items}', [
        \App\Http\Controllers\WowController::class,
        'show'
    ]);

});


Route::prefix('cryptage')
    ->middleware('throttle:cryptage')
    ->group(function () {
        Route::post('/crypter', [CryptageController::class, 'crypter']);
        Route::post('/decrypter', [CryptageController::class, 'decrypter']);
    });