<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class PrenotazioneController extends Controller
{
    public function indexCampi()
    {
        return response()->json([
            'campi' => [
                ['id' => 1, 'nome' => 'Campo Tennis 1'],
                ['id' => 2, 'nome' => 'Campo Padel 2']
            ]
        ]);
    }
}

