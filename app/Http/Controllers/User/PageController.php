<?php

// app/Http/Controllers/User/PageController.php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function service()
    {
        return view('user.service');
    }

    public function about()
{
    return view('user.about');
}
    
}
