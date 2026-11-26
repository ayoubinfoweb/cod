<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="{{ asset('js/admin.js') }}"></script>
    <title>Signup</title>

</head>

<body>
    <main class="card">
        <h1>Welcome back</h1>
        <p class="sub">Login to continue to your account.</p>

        <!-- Real backend: add action="/login" method="POST" and remove the JS below -->
        <form action="{{ Route('admin.singup') }}" method="POST">

            @csrf
            <label for="user">Username</label>
            <input name="user" type="text" autocomplete="username" placeholder="Your username" />

            <label for="mdp">Password</label>
                <input name="mdp" type="password" autocomplete="current-password"
                    placeholder="Your password" />

            <button class="btn" type="submit">Signup</button>
        </form>
    </main>
</body>

</html>
