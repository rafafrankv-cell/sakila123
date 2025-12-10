<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index()
    {
        $languages = Language::paginate(20);
        return view('languages.index', compact('languages'));
    }

    public function show($id)
    {
        $language = Language::with('films')->findOrFail($id);
        return view('languages.show', compact('language'));
    }

    public function create()
    {
        return view('languages.create');
    }

    public function store(Request $request)
    {
        Language::create($request->all());
        return redirect()->route('languages.index');
    }

    public function edit($id)
    {
        $language = Language::findOrFail($id);
        return view('languages.edit', compact('language'));
    }

    public function update(Request $request, $id)
    {
        $language = Language::findOrFail($id);
        $language->update($request->all());
        return redirect()->route('languages.index');
    }

    public function destroy($id)
    {
        Language::findOrFail($id)->delete();
        return redirect()->route('languages.index');
    }
}
