
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h1>Login</h1>

@if ($errors->any())
    @foreach ($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<form method="POST" action="{{ route('login.submit') }}">
    @csrf

    <label>Email:</label><br>
    <input type="email" name="email"
           value="{{ old('email') }}" required>
    <br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Login</button>
</form>

<p>
    Don't have an account?
    <a href="{{ route('register') }}">Register Here</a>
</p>

</body>
</html>
