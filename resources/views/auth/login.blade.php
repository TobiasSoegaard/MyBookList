
<!DOCTYPE html>
<html>
<head>
    <title>Login - MyBookList</title>
</head>
<body>

    <h1>Login</h1>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <div>
            <label for="email">Email</label>
            <input type="email" name="email" id="email"
                   value="{{ old('email') }}" required>

            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Password</label>
            <input type="password" name="password" id="password"
                   required>

            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Login</button>
    </form>

</body>
</html>
