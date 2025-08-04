<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Answer;
use Barryvdh\DomPDF\Facade\Pdf;// ini untuk export pdf

class AdminController extends Controller
{
    public function dashboard()
    {
        $questions = Question::with('answers')->get(); //ambil semua pertanyaan dan juga jawabannya 
        return view('admin.dashboard', compact('questions'));
    }

    public function exportPDF()
    {
        $answers = Answer::with('question', 'response')->get(); //ambil jawaban beserta pertanyaannya 

        $pdf = Pdf::loadView('admin.export-pdf', compact('answers')); //buat pdf yang nantinya di dalamnya berisi answers di atas tu
        return $pdf->download('hasil-survei.pdf');// dan nanti kembalikan dan download dengan nama hasil-survei.pdf
    }
}
