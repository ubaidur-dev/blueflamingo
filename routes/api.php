<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// Stripe webhook for recurring service subscriptions is provided by the
// cms-builder/services package's own routes/webhook.php, if installed.
