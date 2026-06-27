<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index(Request $request)
    {

        try {
            $query = Career::with(['department', 'jobType']);

            if ($request->has('department') && $request->department != null) {
                $query->whereHas('department', function ($q) use ($request) {
                    $q->where('slug', $request->department);
                });
            }

            if ($request->has('job_type') && $request->job_type != null) {
                $query->whereHas('jobType', function ($q) use ($request) {
                    $q->where('slug', $request->job_type);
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
            $query = Career::with(['department', 'jobType']);

            if ($request->has('department') && $request->department != null) {
                $query->whereHas('department', function ($q) use ($request) {
                    $q->where('slug', $request->department);
                });
            }

            if ($request->has('job_type') && $request->job_type != null) {
                $query->whereHas('jobType', function ($q) use ($request) {
                    $q->where('slug', $request->job_type);
                });
            }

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

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'job_type_id' => 'required|exists:job_types,id',
            'link' => 'required|string',
            'status' => 'required|boolean'
        ]);

        $data = [
            'title' => $request->title,
            'slug' => $this->generateSlug(Career::class, $request->title, $request->career_id ?? null),
            'location' => $request->location,
            'department_id' => $request->department_id,
            'job_type_id' => $request->job_type_id,
            'link' => $request->link,
            'status' => $request->status,
        ];

        if (empty($request->career_id)) {
            $career = Career::create($data);

        } else {
            $career = Career::findOrFail($request->career_id);
            $career->update($data);
        }

        return response()->json([
            'success' => true,
            'message' => 'Career saved successfully',
            'data' => $career
        ]);
    }

    public function show($slug)
    {
        try {
            $career = Career::where('slug', $slug)
                ->with('department', 'jobType')
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => $career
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
            $career = Career::findOrFail($id);
            $career->delete();

            return response()->json([
                'success' => true,
                'message' => 'Career deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 422);
        }
    }
}
