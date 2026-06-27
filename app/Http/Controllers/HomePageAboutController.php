<?php

namespace App\Http\Controllers;

use App\Models\HomePageAbout;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HomePageAboutController extends Controller
{
    public function index(Request $request)
    {

        try {

            $homeAbouts = HomePageAbout::latest()->get();

            return response()->json([
                'success' => true,
                'data' => $homeAbouts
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
                'slug' => $this->generateSlug(HomePageAbout::class, $request->title, $request->home_about_id ?? null),
                'description' => $request->description,
                'status' => $request->status,
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUpload(
                    $request,
                    'image',
                    'uploads/images/homePageAbout'
                );
            }

            if(empty($request->home_about_id)) {
                $homeAboutData = HomePageAbout::create($data);
            }else{

                $homeAboutData = HomePageAbout::findOrFail($request->home_about_id);

                if ($request->hasFile('image') && $homeAboutData->image && file_exists(public_path($homeAboutData->image))) {
                    unlink(public_path($homeAboutData->image));
                }

                $homeAboutData->update($data);
            }

            return response()->json([
                'success'=>true,
                'message'=> 'Home page about saved successfully',
                'data' => $homeAboutData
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
            $homeAboutData = HomePageAbout::where('id', $id)->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => $homeAboutData,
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
