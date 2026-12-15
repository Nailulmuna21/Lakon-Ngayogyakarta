@php($ada = \App\Support\Tiket::punya($tipe, $id))
<form method="POST" action="{{ route('tiket.toggle', [$tipe, $id]) }}" class="tiket-form" data-tiket>
    @csrf
    <button type="submit" class="btn-tiket {{ $ada ? 'aktif' : '' }}" aria-pressed="{{ $ada ? 'true' : 'false' }}">
        <x-ikon n="tiket" /><span class="tx">{{ $ada ? 'Di Tiketmu' : 'Simpan Tiket' }}</span>
    </button>
</form>
