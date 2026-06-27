<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Partner;

class PartnerController extends Controller
{
    public function index(Request $request)
    {

        try {
            $query = Partner::query();

            if ($request->has('search')) {
                $search = $request->search;
                $query->where('name', 'LIKE', "%{$search}%");
            }

            $partners = $query->orderBy('id', 'desc')->paginate(12);

            return response()->json([
                'success' => true,
                'data' => $partners,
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
            $query = Partner::query();

            if ($request->has('search')) {
                $search = $request->search;
                $query->where('name', 'LIKE', "%{$search}%");
            }

            $partners = $query->where('status', 1)->orderBy('id', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $partners,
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
        DB::beginTransaction();
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        try {

            $data = [
                'name' => $request->name,
                'status' => $request->status,
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUpload(
                    $request,
                    'image',
                    'uploads/images/partners'
                );
            }

            if (empty($request->partner_id)) {
                $partner = Partner::create($data);
            } else {

                $partner = Partner::findOrFail($request->partner_id);

                if ($request->hasFile('image') && $partner->image && file_exists(public_path($partner->image))) {
                    unlink(public_path($partner->image));
                }

                $partner->update($data);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Partner saved successfully',
                'data' => $partner
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 422);
        }
    }

    public function show($id)
    {
        try {
            $partner = Partner::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $partner,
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
            $partner = Partner::findOrFail($id);
            $partner->delete();
            return response()->json([
                'success' => true,
                'message' => 'Partner deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 422);
        }
    }

}
