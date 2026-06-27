<?php

namespace App\Http\Controllers;

use App\Models\ProductsCompany;
use Illuminate\Http\Request;

class ProductsCompanyController extends Controller
{
    public function index(Request $request)
    {

        try {
            $query = ProductsCompany::with('categories');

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
            $query = ProductsCompany::with('categories');

            if ($request->has('search')) {
                $query->where('title', 'LIKE', '%' . $request->search . '%');
            }

            $data = $query->where('status', 1)->paginate(12);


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

    public function indexDropdown(Request $request)
    {

        try {
            $query = ProductsCompany::with('categories');
            $data = $query->where('status', 1)->latest()->get();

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

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|boolean'
        ]);

        $data = [
            'title' => $request->title,
            'slug' => $this->generateSlug(ProductsCompany::class, $request->title, $request->product_company_id ?? null),
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageUpload(
                $request,
                'image',
                'uploads/images/productCompany'
            );
        }

        if (empty($request->product_company_id)) {
            $productCompany = ProductsCompany::create($data);
        } else {
            $productCompany = ProductsCompany::findOrFail($request->product_company_id);

            if ($request->hasFile('image') && $productCompany->image && file_exists(public_path($productCompany->image))) {
                unlink(public_path($productCompany->image));
            }

            $productCompany->update($data);
        }

        return response()->json([
            'success' => true,
            'message' => 'Products Company saved successfully',
            'data' => $productCompany
        ]);
    }

    public function show($slug)
    {
        try {
            $productCompany = ProductsCompany::where('slug', $slug)
                ->with('categories')
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => $productCompany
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
            $productCompany = ProductsCompany::findOrFail($id);

            if ($productCompany->image && file_exists(public_path($productCompany->image))) {
                unlink(public_path($productCompany->image));
            }

            $productCompany->delete();

            return response()->json([
                'success' => true,
                'message' => 'Products Company deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 422);
        }
    }
}
