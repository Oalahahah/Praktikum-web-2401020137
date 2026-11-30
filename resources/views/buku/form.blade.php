<!DOCTYPE html>
<html>
<head>
    <title>Form Buku</title>
</head>
<body>

<h1>
    {{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}
</h1>

<form method="POST"
action="{{ $buku->exists
    ? route('buku.update', $buku)
    : route('buku.store') }}">

    @csrf

    @if($buku->exists)
        @method('PUT')
    @endif

    <p>
        Kode Buku:
        <input type="text" name="kode"
        value="{{ old('kode', $buku->kode) }}">
    </p>

    <p>
        Judul:
        <input type="text" name="judul"
        value="{{ old('judul', $buku->judul) }}">
    </p>

    <p>
        Kategori:

        <select name="kategori_id">
            @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}"
                @selected(old('kategori_id', $buku->kategori_id) == $kategori->id)>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
    </p>

    @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <button type="submit">Simpan</button>

</form>

<a href="{{ route('buku.index') }}">Kembali</a>

</body>
</html>
