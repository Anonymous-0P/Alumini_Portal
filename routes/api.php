<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TenantResolveController;

Route::get('/tenant/{subdomain}', [TenantResolveController::class,'resolve']);
