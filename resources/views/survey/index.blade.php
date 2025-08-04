@extends('layouts.app')

@section('title', 'Isi Survei')

@section('content')
  <h1 class="mb-4">Isi Survei</h1>

  <form method="POST" action="{{ route('survey.submit') }}">
    @csrf
    @foreach ($questions as $q)
      <div class="mb-3">
        <p><strong>{{ $q->text }}</strong></p>
        @for ($i = 1; $i <= 5; $i++) <!--looping 1-5 -->
          <div class="form-check form-check-inline"><!--menggunakan form check nah disini pakek inline biar horizontal-->
            <input class="form-check-input" type="radio" name="answers[{{ $q->id }}]" value="{{ $i }}" required>
            <!---setiap user yang mengisi survei nantinya nilai saat mengisi survey di simpan berdasarkan id pertanyaan--->
            <label class="form-check-label">{{ $i }}</label>
            <!----nanti kan ada radio button tu nanti samping nya ada angka yang udah di looping dari 1-5----->
          </div>
        @endfor
      </div>
    @endforeach
    <button type="submit" class="btn btn-primary">Kirim Jawaban</button>
  </form>

  <a href="{{ route('login') }}" class="btn btn-secondary mt-3">Login sebagai Admin</a>
@endsection
