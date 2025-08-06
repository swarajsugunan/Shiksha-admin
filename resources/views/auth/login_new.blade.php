<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>Login</title>

    <style>
    body {
        background-image: url('{{ asset('images/tuition-background.jpg') }}');
        background-size: cover;
        background-position: center center;
        height: 100vh;
        margin: 0;
        font-family: Arial, sans-serif;
    }
</style>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">


</head>
<body>

    <div class="login-container">
        <h2>Login</h2>
        @if ($errors->any())
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div>
                <label for="username">UserName</label>
                <input type="username" id="username" name="username" value="{{ old('username') }}" autocomplete="off" required>
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="off" required>
            </div>
            <button type="submit">Login</button>
        </form>

        <div class="forgot-password">
            <a href="{{ route('forget.password.get') }}">Forgot Password?</a>
        </div>

    </div>

</body>
</html>
