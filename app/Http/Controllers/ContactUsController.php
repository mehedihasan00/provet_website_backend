<?php

namespace App\Http\Controllers;

use App\Models\ContactUs;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactUsController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = ContactUs::latest(); // ✅ query builder, not yet executed

            if ($request->filled('search')) {
                $query->where(function ($q) use ($request) {
                    $q->where('first_name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('email', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('phone_number', 'LIKE', '%' . $request->search . '%');
                });
            }

            $data = $query->paginate(12); // ✅ execute at the end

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
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'phone_number' => 'required|string|max:255',
            'description' => 'required|string|max:300',
        ]);

        try {
            $data = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'description' => $request->description,
            ];

            if (empty($request->contact_id)) {
                $contactData = ContactUs::create($data);
            } else {

                $contactData = ContactUs::findOrFail($request->contact_id);
                $contactData->update($data);
            }

            return response()->json([
                'success' => true,
                'message' => 'Message Submitted successfully',
                'data' => $contactData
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
            $contact = ContactUs::where('id', $id)->firstOrFail();
            return response()->json([
                'success' => true,
                'data' => $contact,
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
            $contact = ContactUs::findOrFail($id);

            $contact->delete();

            return response()->json([
                'success' => true,
                'message' => 'Contact deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 422);
        }
    }


}
