<?php

namespace App\Http\Controllers;

use App\Models\Outpatient;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Disease;
use Illuminate\Http\Request;

class OutpatientController extends Controller
{
    public function index() {
        $outpatients = Outpatient::with(['patient','doctor','disease'])->get();
        return view('outpatients.index', compact('outpatients'));
    }

    public function create() {
        $patients = Patient::all();
        $doctors = Doctor::all();
        $diseases = Disease::all();
        return view('outpatients.create', compact('patients','doctors','diseases'));
    }

    public function store(Request $request) {
        Outpatient::create($request->all());
        return redirect()->route('outpatients.index');
    }

    public function edit($id) {
        $outpatient = Outpatient::findOrFail($id);
        $patients = Patient::all();
        $doctors = Doctor::all();
        $diseases = Disease::all();
        return view('outpatients.edit', compact('outpatient','patients','doctors','diseases'));
    }

    public function update(Request $request, $id) {
        $outpatient = Outpatient::findOrFail($id);
        $outpatient->update($request->all());
        return redirect()->route('outpatients.index');
    }

    public function destroy($id) {
        $outpatient = Outpatient::findOrFail($id);
        $outpatient->delete();
        return redirect()->route('outpatients.index');
    }
}
