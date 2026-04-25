<!DOCTYPE html>
<html lang="en" data-theme="lofi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Chirper' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-base-200">

    <nav class="navbar bg-base-100 shadow px-4">
        <div class="navbar-start">
            <a href="/" class="btn btn-ghost text-xl">
                运动 Chirper
            </a>
        </div>

        <div class="navbar-end gap-2">
            @auth
                <span class="text-sm font-medium mr-2">{{ auth()->user()->name }}</span>
                <form method="POST" action="/logout" class="inline">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm">Logout</button>
                </form>
            @else
                <a href="/login" class="btn btn-ghost btn-sm">Sign In</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Sign Up</a>
            @endauth
        </div>
    </nav>

    @if(session('success'))
    <div class="toast toast-top toast-center">
        <div class="alert alert-success">
            <span>{{ session('success') }}</span>
        </div>
    </div>
    @endif

    <main class="container mx-auto px-4 py-8 flex-1">
        {{ $slot }}
    </main>

    <footer class="footer footer-center p-5 bg-base-300 text-xs">
        <p>© 2025 Chirper</p>
    </footer>

</body>
</html>