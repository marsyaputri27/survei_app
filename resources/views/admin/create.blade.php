@extends('layouts.app')

@section('title', 'Tambah Pertanyaan')

@section('content')
  <h1 class="mb-4">Tambah Pertanyaan Baru</h1>

  <form method="POST" action="{{ route('questions.store') }}">
    @csrf
    <div class="mb-3">
      <label for="text" class="form-label">Pertanyaan</label>
      <input type="text" class="form-control" name="text" id="text" required>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
  </form>
@endsection
