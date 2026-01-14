<?php

use Illuminate\Support\Facades\Route;

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', function () {
            return view('welcome');
        });
    });
}

Route::get('nice', function () {
    $tenant1 = App\Models\Tenant::create(['id' => 'foo']);
    $tenant1->domains()->create(['domain' => 'foo.localhost']);
});
