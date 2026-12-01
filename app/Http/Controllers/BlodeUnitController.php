<?php

namespace App\Http\Controllers;

use App\Models\BlodeUnit;
use App\Http\Requests\StoreBlodeUnitRequest;
use App\Http\Requests\UpdateBlodeUnitRequest;
use Illuminate\Http\Request;

class BlodeUnitController extends Controller
{
    public function index(Request $request)
    {
        $query = BlodeUnit::with(['blodeType', 'donation']);

        if ($request->has('blood_type_id')) {
            $query->where('blood_type_id', $request->blood_type_id)
                  ->where('status', 'available');
        }

        return $query->paginate(10);
    }

    public function store(StoreBlodeUnitRequest $request)
    {
        return BlodeUnit::create($request->validated());
    }

    public function show(BlodeUnit $blodeUnit)
    {
        return $blodeUnit->load(['blodeType', 'donation']);
    }

    public function update(UpdateBlodeUnitRequest $request, BlodeUnit $blodeUnit)
    {
        $blodeUnit->update($request->validated());
        return $blodeUnit;
    }

    public function destroy(BlodeUnit $blodeUnit)
    {
        $blodeUnit->delete();
        return response()->json(['message' => 'تم الحذف']);
    }
}