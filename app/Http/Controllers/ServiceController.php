<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {

        try {
            $services = Service::latest()->get();

            return response()->json([
                'success' => true,
                'data' => $services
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
            'media_type' => 'required|in:image,gif',

            'file' => [
                'nullable',
                'file',
                function ($attr, $value, $fail) use ($request) {
                    $ext = $value->getClientOriginalExtension();

                    if ($request->media_type === 'image' && !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        $fail('File must be an image (jpg, jpeg, png or webp)');
                    }

                    if ($request->media_type === 'gif' && $ext !== 'gif') {
                        $fail('File must be a GIF');
                    }
                }
            ],

            'height' => 'nullable|numeric',
            'width' => 'nullable|numeric',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $data = [
            'title' => $request->title,
            'media_type' => $request->media_type,
            'height' => $request->height,
            'width' => $request->width,
            'description' => $request->description,
            'status' => $request->status,
        ];

        if ($request->hasFile('file')) {
            $data['file'] = $this->imageUpload(
                $request,
                'file',
                'uploads/images/service'
            );
        }

        if (empty($request->service_id)) {
            $service = Service::create($data);
        } else {
            $service = Service::findOrFail($request->service_id);

            if ($request->hasFile('file') && $service->file && file_exists(public_path($service->file))) {
                unlink(public_path($service->file));
            }

            $service->update($data);
        }

        return response()->json([
            'success' => true,
            'message' => 'Service saved successfully',
            'data' => $service
        ]);
    }

    public function show($id)
    {
        try {
            $service = Service::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $service,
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
            $service = Service::findOrFail($id);

            if ($service->file && file_exists(public_path($service->file))) {
                unlink(public_path($service->file));
            }

            $service->delete();

            return response()->json([
                'success' => true,
                'message' => 'Service deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 422);
        }
    }
}
