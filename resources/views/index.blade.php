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
                <a href="/read">View Book</a>
                <a href="/update">Edit Book</a>
            </nav>  
        </div>
    </header>
    

    <main>
        <div class="page-header">
            <h2>My Books</h2>
            <p>My personal book collection</p>
        </div>

        <section class="book-list">

            @foreach ($books as $book)
                <div class="book-entry">
                    <a href="{{ route('books.show', $book->id) }}">
                        <span class="book-number">{{ $loop->iteration }}</span>
                        <span class="book-title">{{ $book->title }}</span>
                    </a>

                    <button class="remove-button">Remove</button>
                </div>
            @endforeach
        
        </section>

        <button id="add-book">Load more</button>
    </main>

    <footer>
        <p>MyBookList</p>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
