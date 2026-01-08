@extends('layouts.app')

@section('content')

<div style="padding:30px">

    <h2 style="text-align:center">My Issued Books</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <p style="color:green; text-align:center;">
            {{ session('success') }}
        </p>
    @endif

    {{-- Add Button --}}
    <div style="text-align:center; margin-bottom:20px;">
        <a href="/library-form">
            <button>Add New Book</button>
        </a>
    </div>

    {{-- Table --}}
    <table border="1" width="90%" align="center" cellpadding="8">
        <tr>
            <th>Book ID</th>
            <th>Book Name</th>
            <th>Author</th>
            <th>Category</th>
            <th>Issue Date</th>
            <th>Return Date</th>
            <th>Action</th>
        </tr>

        @forelse($books as $book)
        <tr>
            <td>{{ $book->book_id }}</td>
            <td>{{ $book->book_name }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->category }}</td>
            <td>{{ $book->issue_date }}</td>
            <td>{{ $book->return_date }}</td>
            <td style="text-align:center">

                {{-- EDIT --}}
                <a href="{{ route('my-books.edit', $book->id) }}">
                    <button>Edit</button>
                </a>

                {{-- DELETE --}}
                <form method="POST"
                      action="{{ route('my-books.delete', $book->id) }}"
                      style="display:inline"
                      onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>

            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" align="center">No books issued</td>
        </tr>
        @endforelse
    </table>

    {{-- PAGINATION WITH PAGE NUMBERS --}}
    @if ($books->hasPages())
    <div style="
        margin-top:25px;
        display:flex;
        justify-content:center;
        gap:6px;
        flex-wrap:wrap;
    ">

        {{-- Previous --}}
        @if ($books->onFirstPage())
            <span style="padding:6px 12px; border:1px solid #ccc; opacity:0.5;">
                Prev
            </span>
        @else
            <a href="{{ $books->previousPageUrl() }}"
               style="padding:6px 12px; border:1px solid #ccc; text-decoration:none;">
                Prev
            </a>
        @endif

        {{-- Page Numbers --}}
        @for ($page = 1; $page <= $books->lastPage(); $page++)
            @if ($page == $books->currentPage())
                <span style="
                    padding:6px 12px;
                    border:1px solid #000;
                    background:#ddd;
                    font-weight:bold;
                ">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $books->url($page) }}"
                   style="
                     padding:6px 12px;
                     border:1px solid #ccc;
                     text-decoration:none;
                   ">
                    {{ $page }}
                </a>
            @endif
        @endfor

        {{-- Next --}}
        @if ($books->hasMorePages())
            <a href="{{ $books->nextPageUrl() }}"
               style="padding:6px 12px; border:1px solid #ccc; text-decoration:none;">
                Next
            </a>
        @else
            <span style="padding:6px 12px; border:1px solid #ccc; opacity:0.5;">
                Next
            </span>
        @endif

    </div>
    @endif

</div>

@endsection
