<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    // ✅ FIX: handles GET /calculator
    public function show()
    {
        return view('calculator');
    }

    // POST /calculator
  public function calculate(Request $request)
{
    $request->validate([
        'expression' => 'required'
    ]);

    // ✅ FIXED REGEX (escaped slash)
    if (!preg_match('/^[0-9+\-*\/.() ]+$/', $request->expression)) {
        return back()->withErrors(['Invalid expression']);
    }

    try {
        $result = eval("return {$request->expression};");
    } catch (\Throwable $e) {
        return back()->withErrors(['Calculation error']);
    }

    return back()->with('result', $result);
}

}
