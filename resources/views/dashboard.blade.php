@extends('shell')
@section('pageTitle', 'Dashboard - Safalo Pet Shop')

@section('styles')
    main { color: #243b53; }
    .intro { margin: 12px 0 28px; }
    .intro h1 { font-size: clamp(24px, 3vw, 32px); margin: 0 0 8px; }
    .intro p { margin: 0; color: #52677d; line-height: 1.5; }
    .cards { display: grid; gap: 18px; grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .card {
        background: white; color: #243b53; text-decoration: none;
        padding: 22px; border-radius: 14px; border: 1px solid #dfe7ef;
        box-shadow: 0 3px 10px #243b5308;
        display: flex; flex-direction: column; gap: 18px;
    }
    .card h2 { margin: 0; font-size: 16px; color: #52677d; }
    .metric { margin-top: auto; color: #52677d; font-size: 14px; }
    .metric strong { font-size: 32px; color: #243b53; margin-right: 4px; overflow-wrap: anywhere; }
    .card-action {
        display: flex; align-items: center; justify-content: space-between;
        padding-top: 14px; border-top: 1px solid #e6edf3; font-size: 14px; font-weight: bold;
    }
    .card-action svg { background: #fff2d9; border-radius: 50%; padding: 6px; width: 30px; height: 30px; }
    .card:hover, .card:focus-visible { border-color: #e59616; box-shadow: 0 5px 16px #243b5314; }
    .card:hover svg, .card:focus-visible svg { background: #f5a623; }
    @media (max-width: 1190px) { .cards { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 510px) { .cards { grid-template-columns: 1fr; } }
@endsection

@section('screen')
<header class="intro">
    <h1>Dashboard Safalo Pet Shop</h1>
    <p>Selamat datang, {{ Auth::user()->name }}!</p>
</header>
<div class="cards">
    @foreach($cards as [$link, $label, $value, $unit])
        <a class="card" href="{{ route($link) }}">
            <h2>{{ $label }}</h2>
            <div class="metric"><strong>{{ number_format($value, 0, ',', '.') }}</strong> {{ $unit }}</div>
            <span class="card-action">
                {{ $link === 'products.index' ? 'Lihat produk' : 'Kelola '.strtolower($label) }}
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 12h16m-7-7 7 7-7 7"/>
                </svg>
            </span>
        </a>
    @endforeach
</div>
@endsection