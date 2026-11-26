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
    @include('admin.partials.nav')
    <main class="card">
        <h1>Welcome back</h1>
        <p class="sub">Log in to continue to your account.</p>

        <!-- Real backend: add action="/login" method="POST" and remove the JS below -->
        <form id="login-form" action="{{ route('admin.update') }}" method="post">
            @csrf
            @method('PATCH')
            <input type="hidden" name="id" value="{{ session('id') }}">
            <label for="user">Username</label>
            <input name="user" type="text" autocomplete="username" placeholder="{{ $admin->user }}" />
            <label for="mdp">Password</label>
            <div class="field">
                <input id="mdp" name="mdp" type="password" autocomplete="current-password"
                    placeholder="Your password" />
            </div>
            <button class="btn" type="submit">Modifier</button>
        </form>
    </main>
</body>

</html>
