<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class TestController extends Controller
{
    public function page1()
    {
        return Inertia::render('Page1');
    }

    public function page2(Request $request)
    {
        // $data['fn'] = $request['firstname'];
        // $data['ln'] = $request['lastname'];
        $up = $request['unitprice'];
        $qu = $request['quantity'];
        $total = $up * $qu;
        return Inertia::render('Page2')->with('total', $total);
    }
}