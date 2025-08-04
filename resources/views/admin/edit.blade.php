@extends('layouts.app')

@section('title', 'Edit Pertanyaan')

@section('content')
  <h1 class="mb-4">Edit Pertanyaan</h1>

  <form method="POST" action="{{ route('questions.update', $question->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label for="text" class="form-label">Pertanyaan</label>
      <input type="text" class="form-control" name="text" id="text" value="{{ $question->text }}" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
  </form>
@endsection
