<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - PerpusKu</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f5f3ff; color: #1f2937; }
        nav { background: #6d28d9; padding: 12px 24px; display: flex; gap: 16px; align-items: center; }
        nav, nav a { color: #fff; text-decoration: none; }
        main { max-width: 800px; margin: 24px auto; background: #fff; padding: 24px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #e5e7eb; }
        input { display: block; width: 100%; box-sizing: border-box; padding: 8px; margin: 4px 0 12px; }
        button, .btn { background: #6d28d9; color: #fff; border: 0; border-radius: 6px; padding: 6px 12px; cursor: pointer; text-decoration: none; }
        .danger { background: #dc2626; }
        form.inline { display: inline; }
        .ok { background: #dcfce7; padding: 10px; } .err { background: #fee2e2; padding: 10px; }
    </style>
</head>
<body>
    @include('partials.navbar')
    <main>
        @if (session('success')) <p class="ok">{{ session('success') }}</p> @endif
        @if (session('error')) <p class="err">{{ session('error') }}</p> @endif
        @if ($errors->any()) <p class="err">{{ $errors->first() }}</p> @endif

        @yield('content')
    </main>
</body>
</html>
