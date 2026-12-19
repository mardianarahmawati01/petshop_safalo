@php($restore = old('editing') == ($item->id ?? null))
<form class="fields" method="POST" action="{{ $item ? route($menu.'.update', $item->id) : route($menu.'.store') }}">
    @csrf
    @if($item)
        @method('PUT')
        <input type="hidden" name="editing" value="{{ $item->id }}">
    @endif
    <label>Nama<input name="name" value="{{ $restore ? old('name', $item->name ?? '') : ($item->name ?? '') }}" required></label>
    @if($menu === 'pelanggan')
        <label>Telepon<input type="tel" name="phone" value="{{ $restore ? old('phone', $item->phone ?? '') : ($item->phone ?? '') }}"></label>
        <label>Alamat<input name="address" value="{{ $restore ? old('address', $item->address ?? '') : ($item->address ?? '') }}"></label>
    @endif
    <button>Simpan</button>
</form>
