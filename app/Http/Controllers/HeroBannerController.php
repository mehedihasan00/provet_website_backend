<?php

namespace App\Http\Controllers;

use App\Models\HeroBanner;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HeroBannerController extends Controller
{
    public function index(Request $request)
    {

        try {

            $heroBanners = HeroBanner::latest()->get();

            return response()->json([
                'success' => true,
                'data' => $heroBanners
            ], 200);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'data' => [],
                'message' => $th->getMessage()
            ], 422);
        }
    }

    public function indexWeb(Request $request)
    {

        try {

            $heroBanners = HeroBanner::where('status', 1)
                ->latest()
                ->get();

            return response()->json([
                'success' => true,
                'data' => $heroBanners
            ], 200);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'data' => [],
                'message' => $th->getMessage()
            ], 422);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        try {
            $data = [
                'title' => $request->title,
                'slug' => $this->generateSlug(HeroBanner::class, $request->title, $request->hero_banner_id ?? null),
                'subtitle' => $request->subtitle,
                'status' => $request->status,
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUpload(
                    $request,
                    'image',
                    'uploads/images/heroBanners'
                );
            }

            if (empty($request->hero_banner_id)) {
                $heroBannerData = HeroBanner::create($data);
            } else {

                $heroBannerData = HeroBanner::findOrFail($request->hero_banner_id);

                if ($request->hasFile('image') && $heroBannerData->image && file_exists(public_path($heroBannerData->image))) {
                    unlink(public_path($heroBannerData->image));
                }

                $heroBannerData->update($data);

            }

            return response()->json([
                'success' => true,
                'message' => 'Hero banner saved successfully',
                'data' => $heroBannerData
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 422);
        }
    }

    public function show($id)
    {
        try {
            $heroBannerData = HeroBanner::where('id', $id)
                ->firstOrFail();
            return response()->json([
                'success' => true,
                'data' => $heroBannerData,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => $th->getMessage()
            ], 422);
        }
    }

    public function destroy($id)
    {
        try {
            $heroBannerData = HeroBanner::findOrFail($id);

            if ($heroBannerData->image && file_exists(public_path($heroBannerData->image))) {
                unlink(public_path($heroBannerData->image));
            }

            $heroBannerData->delete();

            return response()->json([
                'success' => true,
                'message' => 'Hero banner deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 422);
        }
    }
}
