<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Models\Courier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Courier::query();

        // Search by name
        if ($request->filled('search')) {
            $keywords = explode(' ', $request->search);

            foreach ($keywords as $keyword) {
                $query->where('name', 'like', '%' . $keyword . '%');
            }
        }

        // Filter by level
        if ($request->filled('level')) {
            $levels = explode(',', $request->level);

            $query->whereIn('level', $levels);
        }

        // Sorting
        if ($request->get('sort') === 'registered_at') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $couriers = $query->paginate(
            $request->get('per_page', 10)
        );


        return response()->json($couriers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCourierRequest $request): JsonResponse
    {
        $courier = Courier::create($request->validated());

        return response()->json([
            'message' => 'Courier created successfully',
            'data' => $courier,
        ], 201);
    }


    /**
     * Display the specified resource.
     */
    public function show(Courier $courier): JsonResponse
    {
        return response()->json([
            'data' => $courier,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCourierRequest $request, Courier $courier): JsonResponse {
        $courier->update($request->validated());

        return response()->json([
            'message' => 'Courier updated successfully',
            'data' => $courier->fresh(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Courier $courier): JsonResponse
    {
        $courier->delete();

        return response()->json([
            'message' => 'Courier deleted successfully',
        ], 204);
    }
}
