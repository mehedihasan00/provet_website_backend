<?php

namespace App\Http\Controllers;

use App\Models\JobType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JobTypeController extends Controller
{
    public function index()
    {

        try {
            $jobTypes = JobType::latest()->get();

            return response()->json([
                'success' => true,
                'data' => $jobTypes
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
            $jobTypes = JobType::latest()
                ->where('status', 1)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $jobTypes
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
                Rule::unique('job_types', 'name')->ignore($request->job_type_id),
            ],
            'status' => 'required|boolean'
        ]);

        try {
            $data = [
                'name' => $request->name,
                'slug' => $this->generateSlug(JobType::class, $request->name, $request->job_type_id ?? null),
                'status' => $request->status,
            ];

            if (empty($request->job_type_id)) {
                $jobType = JobType::create($data);

            } else {

                $jobType = JobType::findOrFail($request->job_type_id);
                $jobType->update($data);
            }

            return response()->json([
                'success' => true,
                'message' => 'Job type saved successfully',
                'data' => $jobType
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
            $jobType = JobType::where('slug', $slug)->firstOrFail();
            return response()->json([
                'success' => true,
                'data' => $jobType,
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
