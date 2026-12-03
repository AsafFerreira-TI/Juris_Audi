<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AgendaController extends Controller
{
    public function index(): View
    {
        $mesAtual = now()->month;
        $anoAtual = now()->year;

        
        $audiencias = [];

        return view('agenda.index', compact(
            'mesAtual',
            'anoAtual',
            'audiencias'
        ));
    }
}
