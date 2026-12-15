@extends('layouts.dalang')
@section('title', ($item ? 'Ubah ' : 'Tambah ').$cfg['judul'])
@section('content')
<div class="adm-main" style="max-width:820px">
    <h1>{{ $item ? 'Ubah' : 'Tambah' }} · {{ $cfg['judul'] }}</h1>
    @if($errors->any())<div class="adm-ok" style="border-color:#c0392b;background:rgba(192,57,43,.15)">Ada isian yang perlu diperbaiki. Periksa pesan di bawah kolom.</div>@endif
    <form method="POST" action="{{ $item ? route('dalang.update', [$res, $item->id]) : route('dalang.store', $res) }}">
        @csrf
        @if($item) @method('PUT') @endif

        @foreach($cfg['field'] as $nama => $f)
            <div class="baris">
                @if($f['type'] === 'checkbox')
                    <label style="display:flex;gap:.6rem;align-items:center;color:var(--kertas)">
                        <input type="checkbox" name="{{ $nama }}" value="1" @checked(old($nama, $item?->{$nama})) style="width:auto"> {{ $f['label'] }}
                    </label>
                @else
                    <label for="f-{{ $nama }}">{{ $f['label'] }}</label>
                    @if($f['type'] === 'textarea')
                        <textarea id="f-{{ $nama }}" name="{{ $nama }}">{{ old($nama, $item?->{$nama}) }}</textarea>
                    @elseif($f['type'] === 'wilayah')
                        <select id="f-{{ $nama }}" name="{{ $nama }}">
                            <option value="">— pilih wilayah —</option>
                            @foreach($wilayahs as $w)<option value="{{ $w->id }}" @selected((string) old($nama, $item?->{$nama}) === (string) $w->id)>{{ $w->nama }}</option>@endforeach
                        </select>
                    @elseif($f['type'] === 'json')
                        @php($nilai = old($nama, $item ? json_encode($item->{$nama} ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) : ''))
                        <textarea id="f-{{ $nama }}" name="{{ $nama }}" spellcheck="false" style="font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.82rem;min-height:170px">{{ $nilai }}</textarea>
                        @if(! empty($f['hint']))<div style="font-size:.76rem;color:var(--redup);margin-top:.3rem">{{ $f['hint'] }}</div>@endif
                    @elseif($f['type'] === 'lines')
                        @php($nilai = old($nama, $item ? implode("\n", (array) ($item->{$nama} ?? [])) : ''))
                        <textarea id="f-{{ $nama }}" name="{{ $nama }}">{{ $nilai }}</textarea>
                    @elseif($f['type'] === 'select')
                        <select id="f-{{ $nama }}" name="{{ $nama }}">
                            @foreach($f['opsi'] as $o)<option value="{{ $o }}" @selected(old($nama, $item?->{$nama}) === $o)>{{ ucfirst($o) }}</option>@endforeach
                        </select>
                    @else
                        <input id="f-{{ $nama }}" type="{{ $f['type'] === 'number' ? 'number' : ($f['type'] === 'url' ? 'url' : 'text') }}" @if($f['type'] === 'number') step="any" @endif name="{{ $nama }}" value="{{ old($nama, $item?->{$nama}) }}">
                    @endif
                @endif
                @error($nama)<div class="galat-kolom">{{ $message }}</div>@enderror
            </div>
        @endforeach

        <div style="display:flex;gap:12px;margin-top:24px">
            <button class="btn btn-emas" type="submit">Simpan</button>
            <a class="btn btn-garis" href="{{ route('dalang.index', $res) }}">Batal</a>
        </div>
    </form>
</div>
@endsection
