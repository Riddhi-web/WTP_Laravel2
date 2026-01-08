<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $people = [
            [
                'name' => 'Student One',
                'roll' => '101',
                'file' => 'p1.jpg'
            ],
            [
                'name' => 'Student Two',
                'roll' => '102',
                'file' => 'p2.jpg'
            ],
        ];

        return view('index', compact('people'));
    }

    /* ✅ CONTACT FORM HANDLER */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        // For now just redirect back (later we can save to DB or mail)
        return back()->with('success', 'Message sent successfully!');
    }
}
