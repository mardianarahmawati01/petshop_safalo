<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('pageTitle')</title>
    <style>
        @yield('styles')
        * { box-sizing: border-box; }
        body { margin: 0; display: grid; grid-template-columns: 250px minmax(0, 1fr); background: #f4f6f9; font-family: Arial, sans-serif; }
        main { min-width: 0; padding: 32px; }
        .sidebar { position: sticky; top: 0; height: 100vh; overflow-y: auto; background: #243b53; color: white; padding: 25px 20px; font: 16px/1.35 Arial, sans-serif; }
        .brand { text-align: center; margin-bottom: 28px; }
        .brand strong { display: block; font-size: 24px; color: #f5a623; }
        .brand small { color: #d4dfeb; font-size: 12px; }
        .sidebar a, .sidebar button { display: block; padding: 12px 15px; border-radius: 8px; color: white; text-decoration: none; }
        .sidebar a { margin-bottom: 6px; }
        .sidebar a:hover { background: #39556f; }
        .sidebar a.active { background: #f5a623; color: #172e44; font-weight: bold; }
        .sidebar button { font: inherit; cursor: pointer; border: 0; }
        .sidebar .logout { margin-top: 24px; width: 100%; background: #bd392f; }
        .sidebar .logout:hover { background: #a12c23; }
        .sidebar .toggle { display: none; background: #39556f; }
        @media (max-width: 768px) {
            body { display: block; }
            main { padding: 16px; }
            .sidebar { position: static; height: auto; padding: 12px 16px; }
            .brand { display: flex; align-items: center; justify-content: space-between; margin: 0; }
            .brand small { display: none; }
            .sidebar .toggle { display: block; padding: 8px 14px; }
            .sidebar nav { margin-top: 12px; }
            .brand:has([aria-expanded="false"]) + nav { display: none; }
        }
        @media print {
            body { display: block; }
            .sidebar { display: none; }
            main { padding: 0; }
        }
        .actions { display: flex; align-items: center; gap: 8px; }
        .actions .btn {
            margin: 0;
            padding: 8px 12px;
            font: bold 14px Arial, sans-serif;
            border: none;
            cursor: pointer;
        }
        .directory th { background: #263b50; color: white; }
        .directory th:last-child { width: 1%; }
        .actions .btn { border-radius: 6px; color: white; }
        .actions a.btn, .actions button.edit { background: #263b50; }
        .actions button.btn:not(.edit) { background: #b42318; }
        .actions .btn:hover { filter: brightness(1.2); }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <strong>SAFALO</strong>
            <small>Pet Shop Management System</small>
            <button class="toggle" type="button" aria-controls="navigation" aria-expanded="false"
                    onclick="this.setAttribute('aria-expanded', this.getAttribute('aria-expanded') !== 'true')">☰ Menu</button>
        </div>
        <nav id="navigation" aria-label="Menu utama">
            @foreach([
                'dashboard' => 'Dashboard',
                'products.index' => 'Data Produk',
                'kategori' => 'Kategori Produk',
                'stok.masuk' => 'Stok Masuk',
                'stok.keluar' => 'Stok Keluar',
                'pelanggan' => 'Data Pelanggan',
                'transaksi' => 'Transaksi',
                'penjualan' => 'Penjualan',
                'laporan' => 'Laporan',
            ] as $link => $label)
                @php($active = request()->routeIs($link, $link === 'products.index' ? 'products.*' : $link.'.*'))
                <a href="{{ route($link) }}"@if($active) class="active" aria-current="page"@endif>{{ $label }}</a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout">Logout</button>
            </form>
        </nav>
    </aside>
    <main>
        @yield('screen')
    </main>
</body>
</html>
