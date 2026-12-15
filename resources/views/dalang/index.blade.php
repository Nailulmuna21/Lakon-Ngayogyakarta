@extends('layouts.dalang')
@section('title', $cfg['judul'])
@section('content')
<div class="adm-main">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
        <h1>{{ $cfg['judul'] }}</h1>
        <a href="{{ route('dalang.create', $res) }}" class="btn btn-emas">+ Tambah</a>
    </div>
    @if(session('ok'))<div class="adm-ok">{{ session('ok') }}</div>@endif
    <div class="adm-tabel">
        <table>
            <thead><tr>
                @foreach($cfg['kolom'] as $label)<th>{{ $label }}</th>@endforeach
                <th style="text-align:right">Aksi</th>
            </tr></thead>
            <tbody>
            @forelse($items as $item)
                <tr>
                    @foreach($cfg['kolom'] as $kolom => $label)<td>{{ $item->{$kolom} }}</td>@endforeach
                    <td style="text-align:right;white-space:nowrap">
                        <a href="{{ route('dalang.edit', [$res, $item->id]) }}" class="btn btn-garis">Ubah</a>
                        <form method="POST" action="{{ route('dalang.destroy', [$res, $item->id]) }}" style="display:inline" onsubmit="return confirm('Hapus &quot;{{ addslashes($item->nama) }}&quot;? Tindakan ini tidak bisa dibatalkan.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-bahaya" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($cfg['kolom']) + 1 }}" style="text-align:center;color:var(--redup)">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
