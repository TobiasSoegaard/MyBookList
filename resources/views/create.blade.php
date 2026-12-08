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
        <h2>Add a book</h2>

        <form id="book-form" action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="title">Title</label>
                <input type="text" id="title" name="title" placeholder="insert title" required>
            </div>
    
            <div>
                <label for="author">Author</label>
                <input type="text" id="author" name="author" placeholder="insert author" required>
            </div>

            <div>
                <label for="cover">Cover</label>
                <input type="file" id="cover" name="cover" accept="image/*">
            </div>

            <div>
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="reading">Reading</option>
                    <option value="completed">Completed</option>
                    <option value="planned">Plan to read</option>
                    <option value="dropped">Dropped</option>
                    <option value="onhold">On hold</option>
                    <option value="jeff">My name jeff xD</option>
                </select>
            </div>
    
            <div>
                <label for="score">Score</label>
                <select id="score" name="score">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                    <option value="7">7</option>
                    <option value="8">8</option>
                    <option value="9">9</option>
                    <option value="10">10</option>
                    <option value="67">67</option>
                </select>
            </div>
    
            <div>
                <label for="review">Review</label>
                <textarea id="review" name="review" rows="5" cols="40" placeholder="Insert review here"></textarea>
            </div>
    
            <div class="buttons">
                <input type="reset" value="Reset">
                <button type="submit">Add book</button>
            </div>

        </form>

    </main>

    <footer>
        <p>MyBookList</p>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>