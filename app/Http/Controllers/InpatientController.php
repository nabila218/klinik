<?php

namespace App\Http\Controllers;

use App\Models\Inpatient;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Disease;
use Illuminate\Http\Request;

class InpatientController extends Controller
{
    public function index() {
        $inpatients = Inpatient::with(['patient','doctor','disease'])->get();
        return view('inpatients.index', compact('inpatients'));
    }

    public function create()
{
    $patients = Patient::all();
    $doctors = Doctor::all();
    $diseases = Disease::all(); // tambahkan ini
    return view('inpatients.create', compact('patients', 'doctors', 'diseases'));
}

    public function store(Request $request) {
        Inpatient::create($request->all());
        return redirect()->route('inpatients.index');
    }

    public function edit($id) {
        $inpatient = Inpatient::findOrFail($id);
        $patients = Patient::all();
        $doctors = Doctor::all();
        $diseases = Disease::all();
        return view('inpatients.edit', compact('inpatient','patients','doctors','diseases'));
    }

    public function update(Request $request, $id) {
        $inpatient = Inpatient::findOrFail($id);
        $inpatient->update($request->all());
        return redirect()->route('inpatients.index');
    }

    public function destroy($id) {
        $inpatient = Inpatient::findOrFail($id);
        $inpatient->delete();
        return redirect()->route('inpatients.index');
    }
}
