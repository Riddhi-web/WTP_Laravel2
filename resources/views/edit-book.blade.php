@extends('layouts.app')

@section('content')

<div style="padding:40px 0; background:#fffaf0;">
    <div style="
        width:420px;
        margin:40px auto;
        background:#ffa50061;
        padding:30px 40px;
        border-radius:12px 10%;
        box-shadow:-2px 2px 18px rgb(160 145 68 / 35%);
        font-family: Arial, Helvetica, sans-serif;
    ">

        <h3 style="
            text-align:center;
            color:#666666de;
            margin-bottom:30px;
        ">
            Update Return Date
        </h3>

        {{-- Error Messages --}}
        @if ($errors->any())
            <div style="color:#d32f2f; margin-bottom:15px;">
                <ul style="padding-left:20px;">
                    @foreach ($errors->all() as $error)
                        <li style="font-size:13px;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('my-books.update', $book->id) }}"
              style="
                display:grid;
                column-gap:25px;
                row-gap:14px;
                align-items:center;
              ">
            @csrf
            @method('PUT')

            {{-- Book ID --}}
            <label style="font-weight:600; font-size:14px; color:#666666de; text-align:right;">
                Book ID
            </label>
            <input type="text" value="{{ $book->book_id }}" readonly
                   style="
                     width:100%;
                     padding:9px 12px;
                     font-size:14px;
                     border-radius:16px 12%;
                     border:1px solid #a56f3d47;
                     background:#f3f3f3;
                   ">

            {{-- Book Name --}}
            <label style="font-weight:600; font-size:14px; color:#666666de; text-align:right;">
                Book Name
            </label>
            <input type="text" value="{{ $book->book_name }}" readonly
                   style="
                     width:100%;
                     padding:9px 12px;
                     font-size:14px;
                     border-radius:16px 12%;
                     border:1px solid #a56f3d47;
                     background:#f3f3f3;
                   ">

            {{-- Author --}}
            <label style="font-weight:600; font-size:14px; color:#666666de; text-align:right;">
                Author
            </label>
            <input type="text" value="{{ $book->author }}" readonly
                   style="
                     width:100%;
                     padding:9px 12px;
                     font-size:14px;
                     border-radius:16px 12%;
                     border:1px solid #a56f3d47;
                     background:#f3f3f3;
                   ">

            {{-- Category --}}
            <label style="font-weight:600; font-size:14px; color:#666666de; text-align:right;">
                Category
            </label>
            <input type="text" value="{{ $book->category }}" readonly
                   style="
                     width:100%;
                     padding:9px 12px;
                     font-size:14px;
                     border-radius:16px 12%;
                     border:1px solid #a56f3d47;
                     background:#f3f3f3;
                   ">

            {{-- Issue Date --}}
            <label style="font-weight:600; font-size:14px; color:#666666de; text-align:right;">
                Issue Date
            </label>
            <input type="date" value="{{ $book->issue_date }}" readonly
                   style="
                     width:100%;
                     padding:9px 12px;
                     font-size:14px;
                     border-radius:16px 12%;
                     border:1px solid #a56f3d47;
                     background:#f3f3f3;
                   ">

            {{-- Return Date (ONLY EDITABLE) --}}
            <label style="font-weight:600; font-size:14px; color:#666666de; text-align:right;">
                Return Date
            </label>
            <input type="date"
                   name="return_date"
                   value="{{ $book->return_date }}"
                   min="{{ $book->return_date }}"
                   required
                   style="
                     width:100%;
                     padding:9px 12px;
                     font-size:14px;
                     border-radius:16px 12%;
                     border:1px solid #a56f3d47;
                     outline:none;
                   ">

            {{-- Buttons --}}
            <div style="
                grid-column:1 / 3;
                display:flex;
                justify-content:center;
                gap:15px;
                margin-top:25px;
            ">
                <button type="submit"
                        style="
                          padding:10px 22px;
                          font-size:15px;
                          border-radius:6px;
                          border:none;
                          cursor:pointer;
                          background:#cf9037de;
                          color:rgb(51,34,7);
                        ">
                    Update
                </button>

                <a href="/my-books">
                    <button type="button"
                            style="
                              padding:10px 22px;
                              font-size:15px;
                              border-radius:6px;
                              border:none;
                              cursor:pointer;
                              background:#cf9037de;
                              color:#f3f0e9da;
                            ">
                        Cancel
                    </button>
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
