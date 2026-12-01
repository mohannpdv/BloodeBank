<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;

class PatientController extends Controller
{
    public function index()
    {
        return Patient::paginate(10);
    }

    public function store(StorePatientRequest $request)
    {
        return Patient::create($request->validated());
    }

    public function show(Patient $patient)
    {
        return $patient->load('transfusions');
    }

    public function update(UpdatePatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());
        return $patient;
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return response()->json(['message' => 'تم الحذف']);
    }
}