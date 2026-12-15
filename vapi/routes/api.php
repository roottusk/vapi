<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| vAPI challenge routes (prefix /vapi from RouteServiceProvider)
| Auth is applied via lab.* middleware — intentional weaknesses stay in
| middleware/controllers for the OWASP exercises.
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/* Flag Submit Dashboard */
Route::get('dashboard/flag', 'App\Http\Controllers\FlagController@verify');

/* API1 — BOLA: auth required, object id not owned */
Route::post('api1/user', 'App\Http\Controllers\API1UsersController@store');
Route::middleware('lab.basic:App\\Models\\API1Users')->group(function () {
    Route::get('api1/user/{id}', 'App\Http\Controllers\API1UsersController@show');
    Route::put('api1/user/{id}', 'App\Http\Controllers\API1UsersController@update');
});

/* API2 — Broken authentication / token */
Route::post('api2/user/login', 'App\Http\Controllers\API2UsersController@login');
Route::middleware('lab.token:App\\Models\\API2Users,token')->get(
    'api2/user/details',
    'App\Http\Controllers\API2UsersController@show'
);

/* API3 — Excessive data exposure (APK-driven) */
Route::post('api3/user', 'App\Http\Controllers\API3UsersController@store');
Route::post('api3/user/login', 'App\Http\Controllers\API3UsersController@login');
Route::get('api3/comment', 'App\Http\Controllers\API3CommentsController@show');
Route::post('api3/comment', 'App\Http\Controllers\API3CommentsController@store');

/* API4 — OTP without rate limit, then static API key */
Route::post('api4/login', 'App\Http\Controllers\API4UsersController@login');
Route::post('api4/otp/verify', 'App\Http\Controllers\API4UsersController@verify');
Route::middleware('lab.apikey')->get('api4/user', 'App\Http\Controllers\API4UsersController@show');

/* API5 — BFLA: owned object read vs unrestricted list */
Route::post('api5/user', 'App\Http\Controllers\API5UsersController@store');
Route::middleware('lab.basic:App\\Models\\API5Users,owned')->get(
    'api5/user/{id}',
    'App\Http\Controllers\API5UsersController@show'
);
Route::middleware('lab.basic:App\\Models\\API5Users')->get(
    'api5/users',
    'App\Http\Controllers\API5UsersController@showall'
);

/* API6 — Mass assignment */
Route::post('api6/user', 'App\Http\Controllers\API6UsersController@store');
Route::middleware('lab.basic:App\\Models\\API6Users')->get(
    'api6/user/me',
    'App\Http\Controllers\API6UsersController@show'
);

/* API7 — Session + CORS misconfiguration */
Route::post('api7/user', 'App\Http\Controllers\API7UsersController@store');
Route::get('api7/user/login', 'App\Http\Controllers\API7UsersController@login')
    ->middleware('lab.basic:App\\Models\\API7Users');
Route::get('api7/user/logout', 'App\Http\Controllers\API7UsersController@logout');
Route::middleware('lab.session:App\\Models\\API7Users')->get(
    'api7/user/key',
    'App\Http\Controllers\API7UsersController@showkey'
);

/* API8 — Injection at login; authkey for secret */
Route::post('api8/user/login', 'App\Http\Controllers\API8UsersController@login');
Route::middleware('lab.authkey:App\\Models\\API8Users,authkey')->get(
    'api8/user/secret',
    'App\Http\Controllers\API8UsersController@showsecret'
);

/* API9 — Improper assets: v1 unthrottled, v2 throttled */
Route::post('api9/v1/user/login', 'App\Http\Controllers\API9UsersController@login');
Route::post('api9/v2/user/login', 'App\Http\Controllers\API9UsersController@login')
    ->middleware('throttle:5,1');

/* API10 — No logging/monitoring */
Route::get('api10/user/flag', 'App\Http\Controllers\API10UsersController@flag');

/* Arena: JustWeakToken */
Route::post('jwt/user', 'App\Http\Controllers\JustWeakTokenController@store');
Route::middleware('lab.jwt')->get('jwt/user', 'App\Http\Controllers\JustWeakTokenController@show');

/* Arena: ServerSurfer (SSRF) */
Route::get('serversurfer', 'App\Http\Controllers\SurferController@show');

/* Arena: StickyNotes */
Route::post('stickynotes', 'App\Http\Controllers\StickyNotesController@store');
Route::get('stickynotes', 'App\Http\Controllers\StickyNotesController@show');
