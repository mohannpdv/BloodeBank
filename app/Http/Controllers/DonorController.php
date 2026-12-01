<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDonorRequest;
use App\Http\Requests\UpdateDonorRequest;
use App\Models\Donor;

class DonorController extends Controller
{
    public function index()
    {
        return Donor::with('blodeType')->paginate(10);
    }

    public function store(StoreDonorRequest $request)
    {
        return Donor::create($request->validated());
    }

    public function show(Donor $donor)
    {
        return $donor->load('blodeType', 'donations.donationTests');
    }

    public function update(UpdateDonorRequest $request, Donor $donor)
    {
        $donor->update($request->validated());
        return $donor;
    }

    public function destroy(Donor $donor)
    {
        $donor->delete();
        return response()->json(['message' => 'تم الحذف']);
    }
}