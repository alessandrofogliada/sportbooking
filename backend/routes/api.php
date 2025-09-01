<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PrenotazioneController;

Route::get('/campi', [PrenotazioneController::class, 'indexCampi']);
