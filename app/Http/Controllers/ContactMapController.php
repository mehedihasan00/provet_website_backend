<?php

namespace App\Http\Controllers;

use App\Models\ContactMap;
use Illuminate\Http\Request;

class ContactMapController extends Controller
{
    public function index()
    {

        try {
            $contactMaps = ContactMap::latest()->get();

            return response()->json([
                'success' => true,
                'data' => $contactMaps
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
            'address' => 'required|string',
            'google_map_link' => 'required|string',
            'map_embed_code' => 'required|string',
        ]);

        try {
            $data = [
                'address' => $request->address,
                'google_map_link' => $request->google_map_link,
                'map_embed_code' => $request->map_embed_code,
            ];

            if (empty($request->contact_map_id)) {
                $categoryData = ContactMap::create($data);
            } else {

                $categoryData = ContactMap::findOrFail($request->contact_map_id);
                $categoryData->update($data);
            }

            return response()->json([
                'success' => true,
                'message' => 'Contact map saved successfully',
                'data' => $categoryData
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
            $contactMap = ContactMap::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $contactMap,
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
