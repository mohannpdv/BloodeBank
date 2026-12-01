<?php

namespace App\Http\Controllers;

use App\Models\BlodeType;
use App\Http\Requests\StoreBlodeTypeRequest;
use App\Http\Requests\UpdateBlodeTypeRequest;

class BlodeTypeController extends Controller
{
    public function index()
    {
        return BlodeType::paginate(10);
    }

    public function store(StoreBlodeTypeRequest $request)
    {
        return BlodeType::create($request->validated());
    }

    public function show(BlodeType $blodeType)
    {
        return $blodeType->load('blodeUnits');
    }

    public function update(UpdateBlodeTypeRequest $request, BlodeType $blodeType)
    {
        $blodeType->update($request->validated());
        return $blodeType;
    }

    public function destroy(BlodeType $blodeType)
    {
        $blodeType->delete();
        return response()->json(['message' => 'تم الحذف']);
    }
}