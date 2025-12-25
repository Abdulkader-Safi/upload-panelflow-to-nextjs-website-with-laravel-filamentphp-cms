<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Slideshow;
use Illuminate\Http\JsonResponse;

class SlideshowController extends Controller
{
    public function index(): JsonResponse
    {
        $slideshows = Slideshow::where('is_active', true)
            ->select(['id', 'name', 'slug'])
            ->orderBy('name')
            ->get();

        return response()->json($slideshows);
    }

    public function show(string $slug): JsonResponse
    {
        $slideshow = Slideshow::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return response()->json([
            'id' => $slideshow->id,
            'name' => $slideshow->name,
            'slug' => $slideshow->slug,
            'is_active' => $slideshow->is_active,
            'created_at' => $slideshow->created_at,
            'updated_at' => $slideshow->updated_at,
        ]);
    }
}
