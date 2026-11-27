<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Visão geral']);
    }

    public function requests(): View
    {
        return view('pages.app.requests', ['pageTitle' => 'Requisições']);
    }

    public function requestDetail(string $id): View
    {
        return view('pages.app.request-detail', [
            'pageTitle' => null,
            'id' => $id,
        ]);
    }

    public function quotes(): View
    {
        return view('pages.app.quotes', ['pageTitle' => 'Cotações']);
    }

    public function quoteMap(string $id): View
    {
        return view('pages.app.quote-map', [
            'pageTitle' => null,
            'id' => $id,
        ]);
    }

    public function orders(): View
    {
        return view('pages.app.orders', ['pageTitle' => 'Pedidos']);
    }

    public function suppliers(): View
    {
        return view('pages.app.suppliers', ['pageTitle' => 'Fornecedores']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
