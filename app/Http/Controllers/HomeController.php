<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $bestSellers = Menu::query()
            ->bestSellerSeblak()
            ->orderByDesc('is_available')
            ->orderBy('id')
            ->take(6)
            ->get();

        return view('home', [
            'bestSellers' => $bestSellers,
        ]);
    }
}
