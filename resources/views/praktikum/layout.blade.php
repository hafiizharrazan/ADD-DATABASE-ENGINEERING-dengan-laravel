<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Praktikum Akademik')</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 52rem; margin: 2rem auto; padding: 0 1rem; line-height: 1.5; color: #1f2937; }
        nav a { margin-right: 1rem; }
        label { display: block; margin-bottom: .75rem; }
        input:not([type=checkbox]), textarea { display: block; width: 100%; padding: .5rem; box-sizing: border-box; }
        button { padding: .5rem 1rem; cursor: pointer; }
        .error { color: #b91c1c; }
        .table-wrap { overflow-x: auto; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #d1d5db; padding: .5rem; text-align: left; }
        [role=status] { background: #dcfce7; color: #166534; padding: .5rem 1rem; border-radius: .25rem; }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>