<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>MyBookList</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>



<body>

    <header>
        <div class="header-content">
            <h1>MyBookList</h1>

            <nav>
                <a href="/">My Books</a>
                <a href="/books/create">Add Book</a>
                <a href="/update">Edit Book</a>
                
                @guest
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Create Account</a>
                @endguest

                @auth
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <span class="username">Hello, {{ Auth::user()->name }}</span>
                        <button type="submit" class="logout-button">Logout</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <article>
           <h2>{{ $book->title }}</h2>

            <p>Author: {{ $book->author }}</p>

            @if ($book->cover)
                <img
                    src="{{ str_starts_with($book->cover, 'images/')
                    ? asset($book->cover)
                    : asset('storage/' . $book->cover) }}"
                    alt="{{ $book->title }}"
                >
            @endif

            <p>Genre: {{ $book->genre ?? 'Not specified' }}</p>
            <p>Description: {{ $book->description ?? 'No description available.' }}</p>
            <p>Status: {{ $book->status ?? 'Not specified' }}</p>
            <p>Score: {{ $book->score !== null ? $book->score . '/10' : 'Not rated' }}</p>



            <h3>Review</h3>
            <p>{{ $book->review ?? 'No review yet.' }}</p>

            <a href="/update">Edit Book</a>
        </article>
    </main>

    <footer>
        <p>MyBookList</p>
    </footer>

</body>

</html>