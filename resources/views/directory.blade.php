@extends('shop')
@section('title', $menu === 'kategori' ? 'Kategori Produk' : 'Pelanggan')
@section('content')
<section>
    <h2>Tambah {{ $menu }}</h2>
    @include('directory-form', ['item' => null])
</section>
<section>
    <table class="directory">
        <thead><tr><th>Nama</th>
            @if($menu === 'pelanggan')
                <th>Telepon</th><th>Alamat</th>
            @endif
            <th>Aksi</th>
        </tr></thead>
        <tbody>
        @forelse($rows as $row)
            <tr>
                <td>{{ $row->name }}</td>
                @if($menu === 'pelanggan')
                    <td>{{ $row->phone }}</td><td>{{ $row->address }}</td>
                @endif
                <td>
                    @php($editing = old('editing') == $row->id)
                    <div class="actions">
                        <button type="button" class="btn edit" aria-controls="edit-{{ $row->id }}"
                                aria-expanded="{{ $editing ? 'true' : 'false' }}"
                                onclick="const panel = document.getElementById(this.getAttribute('aria-controls')); panel.hidden = !panel.hidden; this.setAttribute('aria-expanded', !panel.hidden);">
                            Edit
                        </button>
                        <form method="POST" action="{{ route($menu.'.destroy', $row->id) }}" onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            <tr id="edit-{{ $row->id }}" @unless($editing) hidden @endunless>
                <td colspan="{{ $menu === 'pelanggan' ? 4 : 2 }}">
                    @include('directory-form', ['item' => $row])
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ $menu === 'pelanggan' ? 4 : 2 }}">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection
