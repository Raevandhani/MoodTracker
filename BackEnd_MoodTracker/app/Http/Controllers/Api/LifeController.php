<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Life;
use Illuminate\Http\Request;

class LifeController extends Controller
{
    public function index()
    {
        return response()->json(
            Life::orderBy('favourite','desc')
            ->latest()
            ->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'life' => 'required|string|min:3',
            'category' => 'sometimes|string|in:Pribadi,Kerja,Belajar',
            'date' => 'required|string',
            'status' => 'nullable|boolean',
            'favourite' => 'nullable|boolean'
        ]);

        $life = Life::create($request->all());

        return response()->json([
            'message' => 'Life has been Added',
            'data' => $life,
        ], 201);
    }

    public function show(string $id)
    {
        // empty
    }

    public function update(Request $request, string $id)
    {
        $life = Life::findOrFail($id);
        if (!$life){
            return response()->json([
                'message' => 'Life Not Found',
            ], 404);
        }

        $request->validate([
            'life' => 'required|string|min:3',
            'category' => 'required|string|in:Pribadi,Kerja,Belajar',
            'date' => 'required|string',
        ]);

        $data = $request->all();
        $data['status'] = false;
        $data['favourite'] = false;

        $life->update($data);

        return response()->json([
            'message' => 'Life Updated',
            'data' => $life,
        ],  200);
    }

    public function toggleStatus(string $id)
    {
        $life = Life::findOrFail($id);
        $life->status = !$life->status;
        $life->update();

        return response()->json([
            'message' => 'Status updated',
            'data' => $life,
        ]);
    }

    public function favourited(string $id)
    {
        $life = Life::findOrFail($id);
        $life->favourite = !$life->favourite;
        $life->update();

        return response()->json([
            'message' => 'Status Favourited',
            'data' => $life,
        ]);
    }

    public function destroy(string $id)
    {
        $life = Life::findOrFail($id);
        $life->delete();
        return response()->json([
            'message' => 'Life Deleted',
        ], 200);
    }
}
