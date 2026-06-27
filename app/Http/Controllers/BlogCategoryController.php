<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlogCategoryController extends Controller
{
    public function index()
    {

        try {
            $categories = BlogCategory::latest()->get();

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

    public function indexWeb()
    {

        try {
            $categories = BlogCategory::latest()
                ->where('status', 1)
                ->get();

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
                Rule::unique('blog_categories', 'name')->ignore($request->blogs_category_id),
            ],
            'status' => 'required|boolean'
        ]);

        try {
            $data = [
                'name' => $request->name,
                'slug' => $this->generateSlug(BlogCategory::class, $request->name, $request->blogs_category_id ?? null),
                'status' => $request->status,
            ];

            if (empty($request->blogs_category_id)) {
                $categoryData = BlogCategory::create($data);
            } else {

                $categoryData = BlogCategory::findOrFail($request->blogs_category_id);
                $categoryData->update($data);
            }

            return response()->json([
                'success' => true,
                'message' => 'Blog category saved successfully',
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
            $category = BlogCategory::where('slug', $slug)->firstOrFail();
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
