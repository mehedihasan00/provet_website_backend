<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {

        try {
            $departments = Department::latest()->get();

            return response()->json([
                'success' => true,
                'data' => $departments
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
            $departments = Department::latest()
                ->where('status', 1)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $departments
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
                Rule::unique('departments', 'name')->ignore($request->department_id),
            ],
            'status' => 'required|boolean'
        ]);

        try {
            $data = [
                'name' => $request->name,
                'slug' => $this->generateSlug(Department::class, $request->name, $request->department_id ?? null),
                'status' => $request->status,
            ];

            if (empty($request->department_id)) {
                $departmentData = Department::create($data);

            } else {

                $departmentData = Department::findOrFail($request->department_id);
                $departmentData->update($data);
            }

            return response()->json([
                'success' => true,
                'message' => 'Department saved successfully',
                'data' => $departmentData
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
            $department = Department::where('slug', $slug)->firstOrFail();
            return response()->json([
                'success' => true,
                'data' => $department,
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
