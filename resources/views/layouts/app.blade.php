<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>

    {{-- CSS / Bootstrap / Tailwind links can go here --}}
</head>
<body>

    {{-- Navbar --}}
    <header>
        <h1>My App</h1>
    </header>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>
