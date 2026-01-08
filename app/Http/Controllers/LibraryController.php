<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IssuedBook;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    // Show library form
    public function showForm()
    {
        return view('library-form');
    }

    // Store issued book
    public function store(Request $request)
    {
        $request->validate([
            'book_id'     => 'required',
            'book_name'   => 'required',
            'author'      => 'required',
            'category'    => 'required',
            'issue_date'  => 'required|date',
            'return_date' => 'required|date|after_or_equal:issue_date',
        ]);

        IssuedBook::create([
            'user_id'     => Auth::id(),
            'book_id'     => $request->book_id,
            'book_name'   => $request->book_name,
            'author'      => $request->author,
            'category'    => $request->category,
            'issue_date'  => $request->issue_date,
            'return_date' => $request->return_date,
        ]);

        return back()->with('success', 'Book Issued Successfully');
    }

    // ✅ MY BOOKS WITH PAGINATION (FIXED)
    public function myBooks()
    {
        $books = IssuedBook::where('user_id', Auth::id())
                    ->orderBy('id', 'desc')
                    ->paginate(10); // 🔴 IMPORTANT: paginate(), NOT get()

        return view('my-books', compact('books'));
    }

    // Edit (only return date editable)
    public function edit($id)
    {
        $book = IssuedBook::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('edit-book', compact('book'));
    }

    // Update only return date
    public function update(Request $request, $id)
    {
        $book = IssuedBook::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'return_date' => 'required|date|after_or_equal:' . $book->return_date,
        ]);

        $book->update([
            'return_date' => $request->return_date,
        ]);

        return redirect('/my-books')->with('success', 'Return date updated successfully');
    }

    // Delete
    public function destroy($id)
    {
        $book = IssuedBook::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $book->delete();

        return redirect('/my-books')->with('success', 'Book record deleted');
    }
}
