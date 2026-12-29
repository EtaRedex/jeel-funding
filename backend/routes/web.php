<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json(['application' => 'Jeel Funding API', 'api' => url('/api')]));
