@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
  <h1 class="mb-4">Dashboard Admin</h1>

  <a href="{{ route('questions.create') }}" class="btn btn-success mb-3">+ Tambah Pertanyaan</a>
  <a href="{{ route('admin.export-PDF') }}" class="btn btn-danger mb-3">Export PDF</a>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!----import library chart.js untuk grafik batang ------->

  @foreach($questions as $q)
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="card-title">{{ $q->text }}</h5>

        <!------tempat chart di gambar nanti setiap grafik akan isi id chart-------->
        <canvas id="chart-{{ $q->id }}" height="150"></canvas> 

        {{-- Tombol --}}
        <a href="{{ route('questions.edit', $q->id) }}" class="btn btn-warning btn-sm mt-3">Edit</a>
        <form action="{{ route('questions.destroy', $q->id) }}" method="POST" style="display:inline;">
          @csrf
          @method('DELETE')
          <button class="btn btn-danger btn-sm mt-3" onclick="return confirm('Yakin hapus?')">Hapus</button>
        </form>
      </div>
    </div>

    <script>
      //nah disini kita ambil dulu id chartnya kan, trus juga kasih tau kalo ke browser kalo kita mau buat grafis 2d di canvas ini
      const ctx{{ $q->id }} = document.getElementById('chart-{{ $q->id }}').getContext('2d');

      const chart{{ $q->id }} = new Chart(ctx{{ $q->id }}, { // nah buat deh grafis per pertanyaannya
        type: 'bar',// dengan type diagram batangan
        data: {
          labels: [1, 2, 3, 4, 5], // nh ini yang ada di sumbu x
          datasets: [{
            label: 'Jumlah Responden', // ini yang ada di atas itu
            data: [
              {{ $q->answers->where('answer', 1)->count() }}, // nah ini itu yang ada di sumbu y kayak pertanyaan ini yang jawab 1 berapa
              {{ $q->answers->where('answer', 2)->count() }},
              {{ $q->answers->where('answer', 3)->count() }},
              {{ $q->answers->where('answer', 4)->count() }},
              {{ $q->answers->where('answer', 5)->count() }},
            ],
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          scales: {
            y: { // ini mengatur sumbu y 
              beginAtZero: true,// mulai dari 0
              precision: 0 // tidak ada koma
            }
          }
        }
      });
    </script>
  @endforeach
@endsection
