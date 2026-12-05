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
                <a href="/create">Add Book</a>
                <a href="/read">View Book</a>
                <a href="/update">Edit Book</a>
            </nav>
        </div>
    </header>

    <main>
        <article>
            <h2>The Courage To Be Disliked</h2>
            <p>Author: Ichiro Kishimi, Fumitake Koga</p>
            <p>Status: Completed</p>
            <p>Score: 10/10</p>
            
            <h3>Review</h3>
            <p>
                epcic book
            </p>

            <a href="/update">Edit Book</a>
        </article>
    </main>

    <footer>
        <p>MyBookList</p>
    </footer>

</body>

</html>