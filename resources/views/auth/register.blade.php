
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h1>Create Account</h1>

@if ($errors->any())
    @foreach ($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach
@endif

<form method="POST" action="{{ route('register.submit') }}">
    @csrf

    <label>Name:</label><br>
    <input type="text" name="name"
           value="{{ old('name') }}" required>
    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email"
           value="{{ old('email') }}" required>
    <br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required>
    <br><br>

    <label>Confirm Password:</label><br>
    <input type="password"
           name="password_confirmation" required>
    <br><br>

    <button type="submit">Register</button>
</form>

<p>
    Already have an account?
    <a href="{{ route('login') }}">Login Here</a>
</p>

</body>
</html>
