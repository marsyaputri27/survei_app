<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Response;
use App\Models\Answer;

class SurveyController extends Controller
{
    public function index()
    {
        $questions = Question::all();
        return view('survey.index', compact('questions'));
        
    }

    public function submit(Request $request)
    {
        $response = Response::create([ // nah ini buat di database table dengan nama response 
            'user_id' => auth()->id(), // id user udah ada
            'survey_id' => $request->survey_id,// id survey sesuai sama berapa kali user mengisi dan mengirim 
        ]);
        foreach ($request->answers as $question_id => $value) { 
            Answer::create([
                'response_id' => $response->id,    // mengaitkan jawaban ini dengan respon survei
                'question_id' => $question_id,     // ID pertanyaan
                'answer' => $value,                // nilai jawaban dari user
                // nah ini itu semuanya berkaitan ibarat respon id itu yang mengisi dan nanti mengisi jawaban ke setiap question nya begitu lah
            ]);
        }
        return redirect('/')->with('success', 'Terima kasih sudah mengisi survei!');
    }
}
