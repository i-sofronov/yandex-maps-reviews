<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class ReviewsController extends Controller
{
    public function index(){
        return Inertia::render('reviews/index', []);
    }
}
