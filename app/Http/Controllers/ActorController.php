<?php

namespace App\Http\Controllers;

use App\Models\Actor;
use Illuminate\Http\Request;

class ActorController extends Controller
{
    public function index()
    {
        $actors = Actor::paginate(20);
        return view('actors.index', compact('actors'));
    }

    public function show($id)
    {
        $actor = Actor::with('films')->findOrFail($id);
        return view('actors.show', compact('actor'));
    }

    public function create()
    {
        return view('actors.create');
    }

    public function store(Request $request)
    {
        Actor::create($request->all());
        return redirect()->route('actors.index');
    }

    public function edit($id)
    {
        $actor = Actor::findOrFail($id);
        return view('actors.edit', compact('actor'));
    }

    public function update(Request $request, $id)
    {
        $actor = Actor::findOrFail($id);
        $actor->update($request->all());
        return redirect()->route('actors.index');
    }

    public function destroy($id)
    {
        Actor::findOrFail($id)->delete();
        return redirect()->route('actors.index');
    }
}
