<?php

namespace App\Http\Controllers;

use App\Models\Disease;
use Illuminate\Http\Request;

class DiseaseController extends Controller
{
    public function index() {
        $diseases = Disease::all();
        return view('diseases.index', compact('diseases'));
    }

    public function create() {
        return view('diseases.create');
    }

    public function store(Request $request) {
        Disease::create($request->all());
        return redirect()->route('diseases.index');
    }

    public function edit($id) {
        $disease = Disease::findOrFail($id);
        return view('diseases.edit', compact('disease'));
    }

    public function update(Request $request, $id) {
        $disease = Disease::findOrFail($id);
        $disease->update($request->all());
        return redirect()->route('diseases.index');
    }

    public function destroy($id) {
        $disease = Disease::findOrFail($id);
        $disease->delete();
        return redirect()->route('diseases.index');
    }
}

