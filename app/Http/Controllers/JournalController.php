<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JournalController extends Controller
{
    public function index()
    {
        $journals = Auth::user()
            ->journals()
            ->latest()
            ->get();

        return view('journals.index', compact('journals'));
    }


    public function create()
    {
        return view('journals.create');
    }
    
    public function edit(Journal $journal)
    {
        return view('journals.edit', compact('journal'));
    }

    public function update(Request $request, Journal $journal)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'mood' => 'required',
        ]);

        $journal->update([
           'title' => $request->title,
            'content' => $request->content,
            'mood' => $request->mood,
        ]);

        return redirect()
        ->route('dashboard')
        ->with('success', 'Jurnal berhasil diperbarui ✨');
    }

    public function destroy(Journal $journal)
    {
        $journal->delete();
        return redirect()
        ->route('dashboard')
        ->with('success', 'Jurnal berhasil dihapus 🗑️');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'mood' => 'required',
        ]);


        Journal::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => $request->content,
            'mood' => $request->mood,
        ]);


        return redirect()
            ->route('journals.index')
            ->with('success', 'Jurnal berhasil disimpan ✨');
    }
}