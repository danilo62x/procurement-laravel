<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.public.home', ['pageTitle' => null]);
    }

    public function opportunities(): View
    {
        return view('pages.public.opportunities', ['pageTitle' => 'Oportunidades']);
    }

    public function opportunity(string $slug): View
    {
        return view('pages.public.opportunity', [
            'pageTitle' => null,
            'slug' => $slug,
        ]);
    }

    public function supplierSignup(): View
    {
        return view('pages.public.supplier-signup', ['pageTitle' => 'Cadastro de fornecedor']);
    }

    public function policy(): View
    {
        return view('pages.public.policy', ['pageTitle' => 'Política de compras']);
    }
}
