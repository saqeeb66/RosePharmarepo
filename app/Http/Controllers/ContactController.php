<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $printer = $request->query('printer', 'General'); // default if not passed
        return view('contact', compact('printer'));
    }
}
