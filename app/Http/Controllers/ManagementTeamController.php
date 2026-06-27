<?php

namespace App\Http\Controllers;

use App\Models\ManagementTeam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManagementTeamController extends Controller
{
    public function index(Request $request)
    {

        try {
            $query = ManagementTeam::query();

            if ($request->has('search')) {
                $search = $request->search;

                $query->where('name', 'LIKE', "%{$search}%");
                $query->orWhere('designation', 'LIKE', "%{$search}%");
                $query->orWhere('mail', 'LIKE', "%{$search}%");
                $query->orWhere('phone_number', 'LIKE', "%{$search}%");
            }

            $managementTeams = $query
                ->where('status', 1)
                ->orderBy('order', 'asc')
                ->orderBy('id', 'asc')
                ->paginate(12);

            return response()->json([
                'success' => true,
                'data' => $managementTeams,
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
            $query = ManagementTeam::query();

            if ($request->has('search')) {
                $search = $request->search;

                $query->where('name', 'LIKE', "%{$search}%");
                $query->orWhere('designation', 'LIKE', "%{$search}%");
                $query->orWhere('mail', 'LIKE', "%{$search}%");
                $query->orWhere('phone_number', 'LIKE', "%{$search}%");
            }

            $managementTeams = $query->where('status', 1)
                ->orderBy('order', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $managementTeams,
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
            'designation' => 'required|string|max:255',
            'mail' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'status' => 'required|boolean'
        ]);

        try {

            $data = [
                'name' => $request->name,
                'designation' => $request->designation,
                'mail' => $request->mail,
                'phone_number' => $request->phone_number,
                'description' => $request->description ?? '',
                'order' => $request->order,
                'status' => $request->status,
            ];

            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUpload(
                    $request,
                    'image',
                    'uploads/images/managementTeams'
                );
            }

            if (empty($request->management_team_id)) {
                $managementTeam = ManagementTeam::create($data);
            } else {

                $managementTeam = ManagementTeam::findOrFail($request->management_team_id);

                if ($request->hasFile('image') && $managementTeam->image && file_exists(public_path($managementTeam->image))) {
                    unlink(public_path($managementTeam->image));
                }

                $managementTeam->update($data);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Management team saved successfully',
                'data' => $managementTeam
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
            $managementTeam = ManagementTeam::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $managementTeam,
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
            $managementTeam = ManagementTeam::findOrFail($id);
            $managementTeam->delete();
            return response()->json([
                'success' => true,
                'message' => 'Management team deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ], 422);
        }
    }
}
