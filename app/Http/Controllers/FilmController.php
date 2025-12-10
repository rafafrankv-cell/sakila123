<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::paginate(20);
        return view('films.index', compact('films'));
    }

    public function show($id)
    {
        $film = Film::with(['actors', 'categories', 'language'])->findOrFail($id);
        return view('films.show', compact('film'));
    }

    public function create()
    {
        return view('films.create');
    }

    public function store(Request $request)
    {
        Film::create($request->all());
        return redirect()->route('films.index');
    }

    public function edit($id)
    {
        $film = Film::findOrFail($id);
        return view('films.edit', compact('film'));
    }

    public function update(Request $request, $id)
    {
        $film = Film::findOrFail($id);
        $film->update($request->all());
        return redirect()->route('films.index');
    }

    public function destroy($id)
    {
        Film::findOrFail($id)->delete();
        return redirect()->route('films.index');
    }
}

