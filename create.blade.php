@extends('components/layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
<form action="/siswa" method="POST">
    @csrf
    <input type="text" name="nama" placeholder="Nama" required>
    <input type="text" name="kelas" placeholder="Kelas" required>
    <button type="submit">Simpan</button>
</form>
@endsection
