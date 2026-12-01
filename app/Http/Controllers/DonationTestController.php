<?php

namespace App\Http\Controllers;

use App\Models\DonationTest;
use App\Http\Requests\StoreDonationTestRequest;
use App\Http\Requests\UpdateDonationTestRequest;

class DonationTestController extends Controller
{
    public function index()
    {
        return DonationTest::with('donation')->paginate(10);
    }

    public function store(StoreDonationTestRequest $request)
    {
        return DonationTest::create($request->validated());
    }

    public function show(DonationTest $donationTest)
    {
        return $donationTest->load('donation');
    }

    public function update(UpdateDonationTestRequest $request, DonationTest $donationTest)
    {
        $donationTest->update($request->validated());
        return $donationTest;
    }

    public function destroy(DonationTest $donationTest)
    {
        $donationTest->delete();
        return response()->json(['message' => 'تم الحذف']);
    }
}