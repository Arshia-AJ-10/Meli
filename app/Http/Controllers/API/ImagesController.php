<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Images;
use Illuminate\Http\Request;

class ImagesController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpg,jpeg,png|max:1024',
        ]);

        $file = $request->file('file');

        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('images'), $fileName);

        $image = Images::create([
            'address' => 'images/' . $fileName,
            'size' => $file->getSize(),
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'image uploaded',
            'data' => [
                'address' => asset($image->address),
                'size' => $image->size,
            ],
        ], 201);
    }

    public function list()
    {
        $images = Images::get()
            ->map(function ($image) {
                return [
                    'address' => asset($image->address),
                    'size' => $image->size,
                ];
            });

        return response()->json([
            'data' => $images,
        ], 200);
    }
}
