<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Laravel App')</title>
</head>

<body>
    <header>
        <h1>My Website</h1>
        <x-navbar/>
    </header>
    <main>
        @yield('content')
    </main>
</body>

</html>