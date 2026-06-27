<?php

namespace App\Http\Controllers;

use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductCategoryController extends Controller
{
    public function index(Request $request)
    {

        try {

            $categories = ProductCategory::with('companies')

                ->when($request->company_id, function ($query) use ($request) {
                    $query->whereHas('companies', function ($q) use ($request) {
                        $q->where('products_companies.id', $request->company_id);
                    });
                })

                ->latest()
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
                Rule::unique('product_categories', 'name')->ignore($request->category_id),
            ],
            'status' => 'required|boolean',
            'company_ids' => 'required|array',
            'company_ids.*' => 'exists:products_companies,id'
        ]);

        try {
            $data = [
                'name' => $request->name,
                'slug' => $this->generateSlug(ProductCategory::class, $request->name, $request->category_id ?? null),
                'status' => $request->status,
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUpload(
                    $request,
                    'image',
                    'uploads/images/productCategories'
                );
            }

            if(empty($request->category_id)) {
                $categoryData = ProductCategory::create($data);

                if ($request->company_ids) {
                    $categoryData->companies()->sync($request->company_ids);
                }
            }else{

                $categoryData = ProductCategory::findOrFail($request->category_id);

                if ($request->hasFile('image') && $categoryData->image && file_exists(public_path($categoryData->image))) {
                    unlink(public_path($categoryData->image));
                }

                $categoryData->update($data);

                if ($request->company_ids) {
                    $categoryData->companies()->sync($request->company_ids);
                }
            }

            return response()->json([
                'success'=>true,
                'message'=> 'Product category saved successfully',
                'data' => $categoryData
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success'=>false,
                'message'=>$th->getMessage()
            ], 422);
        }
    }

    public function show($slug)
    {
        try {
            $category = ProductCategory::where('slug', $slug)
                ->with('companies')
                ->firstOrFail();
            return response()->json([
                'success' => true,
                'data' => $category,
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success'=> false,
                'data' => null,
                'message' => $th->getMessage()
            ], 422);
        }
    }
}
