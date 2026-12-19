@extends('shell')

@section('pageTitle')@yield('title') | Safalo Pet Shop
@endsection

@section('styles')

* { box-sizing:border-box }
body { margin:0; background:#f4f6f9; color:#243b53; font:15px/1.5 Arial,sans-serif }
section { background:white; padding:22px; margin:18px 0; border-radius:12px; overflow:auto }
h2 { margin-top:0; font-size:19px }
.fields { display:flex; flex-wrap:wrap; gap:14px; align-items:end }
label { flex:1 1 155px; min-width:0 }
input,select,button { font:inherit; padding:9px; border:1px solid #bac8d6; border-radius:6px }
input,select { display:block; width:100%; margin-top:5px }
button { background:#243b53; color:white; border-color:transparent; cursor:pointer }
.danger,.error { color:#a72424; background:#ffeded }
.success { color:#146642; background:#ddf6e9 }
.error,.success { padding:12px }
table { width:100%; border-collapse:collapse; text-align:left }
td,th { padding:12px; border-bottom:1px solid #e3e9ef }
th { background:#eef3f8 }
summary { cursor:pointer; color:#155790 }
details form { min-width:200px; padding:10px 0 }
@media print { nav, form, button { display:none } main { width:100% } section { overflow:visible; padding:0 } }
@endsection

@section('screen')
<h1>@yield('title')</h1>
    @if(session('success'))
        <p class="success" role="status">{{ session('success') }}</p>
    @endif
    @foreach($errors->all() as $message)
        <p class="error" role="alert">{{ $message }}</p>
    @endforeach
    @yield('content')
@endsection
