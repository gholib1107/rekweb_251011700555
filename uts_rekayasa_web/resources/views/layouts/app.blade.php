<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Katalog Produk</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 16px;
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
            background: #fff;
            line-height: 1.5;
        }

        .wrapper {
            max-width: 1100px;
            margin: 0 auto;
            padding: 16px 18px 20px;
            border: 1px solid #bbb;
            border-radius: 8px;
            background: #fdfdfd;
        }

        /* Menu atas */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 4px 16px;
            border-bottom: 2px solid #ddd;
        }

        .tabs { display: flex; flex-wrap: wrap; gap: 4px 22px; }

        .tabs a {
            padding: 6px 0;
            margin-bottom: -2px;
            color: #555;
            text-decoration: none;
            border-bottom: 3px solid transparent;
        }

        .tabs a:hover { color: #111; }

        .tabs a.active {
            color: #111;
            font-weight: bold;
            border-bottom-color: #4f46e5;
        }

        .user { padding: 6px 0; color: #333; font-size: 15px; }

        h2 { font-size: 18px; margin: 18px 0 12px; }

        /* Komponen dasar */
        .box {
            padding: 16px;
            background: #eef2f7;
            border: 1px solid #dde3ee;
            border-radius: 6px;
        }

        .center { text-align: center; }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            font: inherit;
            color: #fff;
            background: #4f46e5;
            border: 0;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover { background: #4338ca; }

        .btn-light { color: #333; background: #fff; border: 1px solid #bbb; }
        .btn-light:hover { background: #f1f3f7; }

        .alert {
            margin-bottom: 12px;
            padding: 10px 14px;
            border-radius: 6px;
        }

        .alert-success { background: #e6f6ec; border: 1px solid #b9e3c8; color: #1d6b3a; }
        .alert-error { background: #fdecec; border: 1px solid #f3c1c1; color: #a12a2a; }
        .alert-error ul { margin: 4px 0 0; padding-left: 18px; }

        footer {
            margin-top: 20px;
            padding-top: 12px;
            border-top: 1px solid #ddd;
            font-size: 13px;
            color: #777;
            text-align: center;
        }

        @media (max-width: 520px) {
            body { padding: 8px; }
            .wrapper { padding: 12px; }
            .tabs { gap: 4px 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>

<div class="wrapper">

    <div class="topbar">
        <nav class="tabs">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Products</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
        </nav>
        <!-- <div class="user">Super Admin ▾</div> -->
    </div>

    @yield('content')

    <footer>Website UTS Rekayasa Web - Laravel</footer>

</div>

</body>
</html>
