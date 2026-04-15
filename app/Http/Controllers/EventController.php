<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    public function showEvent()
    {
        return view('event-detail');
    }

    public function showCheckout()
    {
        return view('checkout');
    }
}