<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductsCompany;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {

        try {

            $query = Product::with(['category', 'productCompany']);

            if ($request->filled('category')) {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            }

            if ($request->filled('company')) {
                $query->whereHas('productCompany', function ($q) use ($request) {
                    $q->where('slug', $request->company);
                });
            }

            if ($request->filled('search')) {
                $query->where('title', 'LIKE', '%' . $request->search . '%');
            }

            if ($request->boolean('company_wise')) {

                $products = $query->get();

                $grouped = $products
                    ->groupBy(function ($item) {
                        return $item->category?->name ?? 'Uncategorized';
                    })
                    ->map(function ($items, $categoryName) {

                        return [
                            'category' => $categoryName,
                            'products' => $items->values()
                        ];
                    })
                    ->values();

                $company = null;

                if ($request->filled('company')) {
                    $company = ProductsCompany::where('slug', $request->company)->first();
                }

                return response()->json([
                    'success' => true,
                    'type' => 'grouped',
                    'data' => [
                        'company' => $company,
                        'products' => $grouped
                    ]
                ], 200);
            }

            $data = $query->paginate(12);

            return response()->json([
                'success' => true,
                'type' => 'normal',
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
            'subtitle' => 'nullable|string|max:255',
            'rate' => 'nullable|numeric',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:product_categories,id',
            'product_company_id' => 'required|exists:products_companies,id',
            'status' => 'required|boolean'
        ]);

        $data = [
            'title' => $request->title,
            'slug' => $this->generateSlug(Product::class, $request->title, $request->product_id ?? null),
            'subtitle' => $request->subtitle,
            'rate' => $request->rate,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'product_company_id' => $request->product_company_id,
            'status' => $request->status,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageUpload(
                $request,
                'image',
                'uploads/images/product'
            );
        }

        if (empty($request->product_id)) {
            $product = Product::create($data);
        } else {
            $product = Product::findOrFail($request->product_id);

            if ($request->hasFile('image') && $product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            $product->update($data);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product saved successfully',
            'data' => $product
        ]);
    }

    public function show($slug)
    {
        try {
            $product = Product::where('slug', $slug)
                ->with(['category','productCompany'])
                ->firstOrFail();

            $relatedProducts = Product::where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->inRandomOrder()
                ->take(4)
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'product' => $product,
                    'related_products' => $relatedProducts
                ],
            ], 200);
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
            $product = Product::findOrFail($id);

            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 422);
        }
    }
}
