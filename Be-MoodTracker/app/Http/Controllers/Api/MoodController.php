<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mood;
use Illuminate\Http\Request;

class MoodController extends Controller
{
    public function index()
    {
        return response()->json(
            Mood::orderBy('favourite','desc')
            ->latest()
            ->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'mood' => 'required|string|min:3',
            'category' => 'sometimes|string|in:Senang,Sedih,Stress',
            'date' => 'required|string',
            'status' => 'nullable|boolean',
            'favourite' => 'nullable|boolean'
        ]);

        $mood = Mood::create($request->all());

        return response()->json([
            'message' => 'Mood has been Added',
            'data' => $mood,
        ], 201);
    }

    public function show(string $id)
    {
        // empty
    }

    public function update(Request $request, string $id)
    {
        $mood = Mood::findOrFail($id);
        if (!$mood){
            return response()->json([
                'message' => 'Mood Not Found',
            ], 404);
        }

        $request->validate([
            'mood' => 'required|string|min:3',
            'category' => 'required|string|in:Senang,Sedih,Stress',
            'date' => 'required|string',
        ]);

        $data = $request->all();
        $data['status'] = false;
        $data['favourite'] = false;

        $mood->update($data);

        return response()->json([
            'message' => 'Mood Updated',
            'data' => $mood,
        ],  200);
    }

    public function toggleStatus(string $id)
    {
        $mood = Mood::findOrFail($id);
        $mood->status = !$mood->status;
        $mood->update();

        return response()->json([
            'message' => 'Status updated',
            'data' => $mood,
        ]);
    }

    public function favourited(string $id)
    {
        $mood = Mood::findOrFail($id);
        $mood->favourite = !$mood->favourite;
        $mood->update();

        return response()->json([
            'message' => 'Status Favourited',
            'data' => $mood,
        ]);
    }

    public function destroy(string $id)
    {
        $mood = Mood::findOrFail($id);
        $mood->delete();
        return response()->json([
            'message' => 'Mood Deleted',
        ], 200);
    }
}
