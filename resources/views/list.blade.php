<section class="book-list">

    @foreach ($books as $book)
        <div class="book-entry">
            <a href="{{ route('books.show', $book->id) }}">
                <span class="book-number">{{ $loop->iteration }}</span>
                <span class="book-title">{{ $book->title }}</span>
            </a>

            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="remove-button">Delete</button>
            </form>
        </div>
    @endforeach

</section>
