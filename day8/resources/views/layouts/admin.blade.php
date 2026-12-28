<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite([
    'resources/css/app.css',
    'resources/js/app.js'
    ])

    <title>@yield('title', 'Admin Panel')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .header {
            background: #1e293b;
            color: white;
            padding: 18px 25px;
        }

        .header h2 {
            font-size: 22px;
        }

        .admin-container {
            display: flex;
            min-height: calc(100vh - 60px);
        }

        .sidebar {
            width: 230px;
            background: #334155;
            padding: 25px 15px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 5px;
        }

        .sidebar a:hover {
            background: #475569;
        }

        .content {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    {{-- Header --}}
    @include('admin.header')

    <div class="admin-container">

        {{-- Sidebar --}}
        @include('admin.sidebar')

        {{-- Page Content --}}
        <main class="content">
            @yield('content')
        </main>

    </div>

</body>

</html>