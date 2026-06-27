<?php

namespace App\Http\Controllers;

use App\Models\MainAbout;
use Illuminate\Http\Request;

class MainAboutController extends Controller
{
    public function index(Request $request)
    {

        try {

            $mainAbouts = MainAbout::latest()->get();

            return response()->json([
                'success' => true,
                'data' => $mainAbouts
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
            'description' => 'required|string',
            'status' => 'required|boolean',
        ]);

        try {
            $data = [
                'title' => $request->title,
                'slug' => $this->generateSlug(MainAbout::class, $request->title, $request->main_about_id ?? null),
                'description' => $request->description,
                'status' => $request->status,
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUpload(
                    $request,
                    'image',
                    'uploads/images/MainAbout'
                );
            }

            if(empty($request->main_about_id)) {
                $mainAboutData = MainAbout::create($data);
            }else{

                $mainAboutData = MainAbout::findOrFail($request->main_about_id);

                if ($request->hasFile('image') && $mainAboutData->image && file_exists(public_path($mainAboutData->image))) {
                    unlink(public_path($mainAboutData->image));
                }

                $mainAboutData->update($data);
            }

            return response()->json([
                'success'=>true,
                'message'=> 'About us Data saved successfully',
                'data' => $mainAboutData
            ]);

        } catch (\Throwable $th) {
            return response()->json([
                'success'=>false,
                'message'=>$th->getMessage()
            ], 422);
        }
    }

    public function show($id)
    {
        try {
            $mainAboutData = MainAbout::where('id', $id)->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => $mainAboutData,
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
