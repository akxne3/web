<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class PageController extends Controller
{
    public function home() {
        return Inertia::render('Home');
    }

    public function products() {
        return Inertia::render('Products');
    }

    public function about() {
        return Inertia::render('About');
    }

    public function contact() {
        return Inertia::render('Contact');
    }
}