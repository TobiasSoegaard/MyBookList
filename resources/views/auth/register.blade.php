<!DOCTYPE html>
<html>
<head>
    <title>Register - MyBookList</title>
</head>
<body>

    <h1>Register</h1>

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <div>
            <label for="name">Name</label>
            <input type="text" name="name" id="name"
                   value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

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

        <button type="submit">Register</button>
    </form>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

</body>
</html>