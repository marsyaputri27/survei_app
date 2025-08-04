<?php

namespace App\Http\Controllers;
use App\Models\Question; 
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::all(); // Ambil semua pertanyaan dari database
        return view('questions.index', compact('questions')); // arahkan ke file blade
    }

    public function create()
    {
        return view('admin.create'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) // nah ini itu untuk menambahkan pertanyaan 
    {
        $request->validate([
        'text' => 'required|string|max:255', // dengan kategori segini 
    ]);

    Question::create([
        'text' => $request->input('text'),
    ]);

    return redirect()->route('admin.dashboard')->with('success', 'Pertanyaan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) // nah edit nya berdasarkan id
    {
           $question = Question::findOrFail($id);
            return view('admin.edit', compact('question')); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $question = Question::findOrFail($id); // ambil perttanyaan yang mau di edit berdasarkan id
        $question->text = $request->input('text');// ubah dalam bentuk text
        $question->save();// simpan kembali ke database

        return redirect()->route('admin.dashboard')->with('success', 'Pertanyaan berhasil diperbarui!');
   }
 
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $question = Question::findOrFail($id); // hapus berdasarkan id
        $question->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Pertanyaan berhasil dihapus!');
    }
}
