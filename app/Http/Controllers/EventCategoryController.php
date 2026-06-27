<?php

namespace App\Http\Controllers;

use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventCategoryController extends Controller
{
    public function index()
    {

        try {
            $categories = EventCategory::latest()->get();

            return response()->json([
                'success' => true,
                'data' => $categories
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
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('event_categories', 'name')->ignore($request->category_id),
            ],
            'status' => 'required|boolean'
        ]);

        try {
            $data = [
                'name' => $request->name,
                'slug' => $this->generateSlug(EventCategory::class, $request->name, $request->category_id ?? null),
                'status' => $request->status,
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUpload(
                    $request,
                    'image',
                    'uploads/images/eventCategories'
                );
            }

            if (empty($request->category_id)) {
                $categoryData = EventCategory::create($data);
            } else {

                $categoryData = EventCategory::findOrFail($request->category_id);

                if ($request->hasFile('image') && $categoryData->image && file_exists(public_path($categoryData->image))) {
                    unlink(public_path($categoryData->image));
                }

                $categoryData->update($data);
            }

            return response()->json([
                'success' => true,
                'message' => 'Product category saved successfully',
                'data' => $categoryData
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 422);
        }
    }

    public function show($slug)
    {
        try {
            $category = EventCategory::where('slug', $slug)->firstOrFail();
            return response()->json([
                'success' => true,
                'data' => $category,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => $th->getMessage()
            ], 422);
        }
    }
}
