<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index(Request $request)
    {

        try {
            $query = Blog::with('category');

            if ($request->has('category') && $request->category != null) {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            }

            if ($request->has('search')) {
                $query->where('title', 'LIKE', '%' . $request->search . '%');
            }

            $data = $query->paginate(12);


            return response()->json([
                'success' => true,
                'data' => $data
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
            $query = Blog::with('category');

            // Get recent blogs properly
            $recentBlogs = Blog::with('category')
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->take(3)
                ->get();

            if ($request->has('category') && $request->category != null) {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            }

            if ($request->has('search')) {
                $query->where('title', 'LIKE', '%' . $request->search . '%');
            }

            $data = $query->where('status', 1)->paginate(12);

            return response()->json([
                'success' => true,
                'data' => [
                    'blogs' => $data,
                    'recent_blogs' => $recentBlogs
                ],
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
            'description' => 'required',
            'category_id' => 'required|exists:blog_categories,id',
            'status' => 'required|boolean'
        ]);

        $data = [
            'title' => $request->title,
            'slug' => $this->generateSlug(Blog::class, $request->title, $request->blog_id ?? null),
            'description' => $request->description,
            'category_id' => $request->category_id,
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageUpload(
                $request,
                'image',
                'uploads/images/blog'
            );
        }

        if (empty($request->blog_id)) {
            $blog = Blog::create($data);
        } else {
            $blog = Blog::findOrFail($request->blog_id);

            if ($request->hasFile('image') && $blog->image && file_exists(public_path($blog->image))) {
                unlink(public_path($blog->image));
            }

            $blog->update($data);
        }

        return response()->json([
            'success' => true,
            'message' => 'Blog saved successfully',
            'data' => $blog
        ]);
    }

    public function show($slug)
    {
        try {
            $blog = Blog::where('slug', $slug)
                ->with('category')
                ->firstOrFail();

            $relatedBlogs = Blog::where('category_id', $blog->category_id)
                ->where('id', '!=', $blog->id)
                ->inRandomOrder()
                ->take(4)
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'blog' => $blog,
                    'related_blogs' => $relatedBlogs
                ],
            ]);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'data' => null,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        try {
            $blog = Blog::findOrFail($id);

            if ($blog->image && file_exists(public_path($blog->image))) {
                unlink(public_path($blog->image));
            }

            $blog->delete();

            return response()->json([
                'success' => true,
                'message' => 'Blog deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 422);
        }
    }
}
