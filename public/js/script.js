console.log("JavaScript is working!");

const addBookButton = document.querySelector("#add-book");
const bookList = document.querySelector("#book-list");
const bookform = document.querySelector("#book-form");
const title = document.querySelector("#title");
const author = document.querySelector("#author");
const score = document.querySelector("#score");
const setStatus = document.querySelector("#status");
const review = document.querySelector("#review");
const reloadBooksButton = document.querySelector("#reload-books");

const validStatuses = [
    "reading",
    "completed",
    "planned",
    "dropped",
    "onhold"
];


//load more button
if(addBookButton){
    addBookButton.addEventListener("click", function() {

        const newBook = document.createElement("div");

        newBook.classList.add("book-entry");

        newBook.innerHTML = `
            <a href="read.html">
                <span class="book-number">4</span>
                <span class="book-title">Man's Search For Meaning</span>
            </a>

            <button class="remove-button">Remove</button>
        `;

        bookList.appendChild(newBook);

        //makes the new remove button work
        const newRemoveButton = newBook.querySelector(".remove-button");

        newRemoveButton.addEventListener("click", function(){
            newBook.remove();
            addBookButton.disabled = false;
        });

        //the new book can only be added once
        addBookButton.disabled = true;
    });
}

//Form validation
if(bookform){
    bookform.addEventListener("submit", function(event){
        const scoreValue = Number(score.value);

        if (title.value.trim() === ""){
            event.preventDefault();
            alert("Please enter a title");
            return;
        }

        if (author.value.trim() === ""){
            event.preventDefault();
            alert("please insert an author");
            return;
        }

        if(scoreValue < 1 || scoreValue > 10){
            event.preventDefault();
            alert("Score must be between 1 and 10.");
            return;
        }

        if(!validStatuses.includes(setStatus.value)){
            event.preventDefault();
            alert("please select a valid status");
            return;
        }
    });
}

    

    
/*function loadbooks() {
        fetch('/books/list')
            .then(response => response.text())
            .then(html => {
                document.getElementById('book-list').innerHTML = html;
            })
            .catch(error => {
                console.error('Error loading books:', error);
            });
}*/


        //load books button
function loadBooks() {
    fetch('/books/data')
        .then(response => response.json())
        .then(books => {

            // Create a new book list
            const list = document.createElement("section");
            list.classList.add("book-list");

            // Loop through all books
            books.forEach((book, index) => {

                const entry = document.createElement("div");
                entry.classList.add("book-entry");

                // Create book link
                const link = document.createElement("a");
                link.href = `/read/${book.id}`;

                // Create book number
                const number = document.createElement("span");
                number.classList.add("book-number");
                number.textContent = index + 1;

                // Create book title
                const title = document.createElement("span");
                title.classList.add("book-title");
                title.textContent = book.title;

                link.appendChild(number);
                link.appendChild(title);

                // Create delete form
                const form = document.createElement("form");
                form.action = `/books/${book.id}`;
                form.method = "POST";
                form.classList.add("delete-form");

                const csrf = document.createElement("input");
                csrf.type = "hidden";
                csrf.name = "_token";
                csrf.value = document.querySelector(
                    'meta[name="csrf-token"]'
                ).content;

                const method = document.createElement("input");
                method.type = "hidden";
                method.name = "_method";
                method.value = "DELETE";

                const deleteButton = document.createElement("button");
                deleteButton.type = "submit";
                deleteButton.classList.add("remove-button");
                deleteButton.textContent = "Delete";

                form.appendChild(csrf);
                form.appendChild(method);
                form.appendChild(deleteButton);

                // Add everything to the book entry
                entry.appendChild(link);
                entry.appendChild(form);

                // Add entry to the list
                list.appendChild(entry);
            });

            // Replace the old list with the new list
            bookList.replaceChildren(list);
        })
        .catch(error => {
            console.error("Error loading books:", error);
        });
}

// Reload books button
if (reloadBooksButton && bookList) {
    reloadBooksButton.addEventListener("click", loadBooks);
}

// Automatically load books when the page opens
if (bookList) {
    loadBooks();
}