<!DOCTYPE html>
<html>
<head>
    <title>Hasil Survei</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; }
        h1 { text-align: center; }
    </style>
</head>
<body>
    <h1>Hasil Survei</h1>

    @php
        $grouped = $answers ->groupBy('response_id'); // mengemlompokkan satu respon id misal id 14 dia nilai survei nya ada 3,4,5
    @endphp

    @foreach ($grouped as $response_id => $answerGroup ) <!--semua jawaban yang berdasarkan response_id itu di simpan di answerGroup-->
        <h3>ID Respon: {{$response_id}}</h3>
        <p>Tanggal: {{ optional($answerGroup->first())->created_at?->format('d-m-Y') ?? '-' }}</p>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pertanyaan</th>
                    <th>Skor</th>
                    
                </tr>
            </thead>
            <tbody>
                @foreach ($answerGroup as $index => $answer) <!--perulangan ini berdasarkan respon id misal dengan id 12 dia isi nilai survei misal 3,4,5 nah nanti kalo ada respon id yang main beda table--->
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $answer->question->text }}</td>
                    <td>{{ $answer->answer }}</td>
                  
                </tr>
                @endforeach
            </tbody>
        </table>
        <br>
    @endforeach
        
</body>
</html>
