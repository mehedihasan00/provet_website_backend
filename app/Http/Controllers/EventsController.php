<?php

namespace App\Http\Controllers;

use App\Models\Events;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EventsController extends Controller
{
    public function index(Request $request)
    {

        try {
            $query = Events::query();

            if ($request->has('category') && $request->category != null) {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            }

            if ($request->has('search')) {
                $query->where('title', 'LIKE', '%' . $request->search . '%');
            }

            $data = $query->with(['category', 'images'])->paginate(12);


            return response()->json([
                'success' => true,
                'message' => 'Events fetched successfully',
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
            $today = now()->startOfDay();

            // Base query (for reuse)
            $baseQuery = Events::with(['category', 'images']);

            if ($request->has('category') && $request->category != null) {
                $baseQuery->whereHas('category', function ($q) use ($request) {
                    $q->where('slug', $request->category);
                });
            }

            if ($request->has('search')) {
                $baseQuery->where('title', 'LIKE', '%' . $request->search . '%');
            }

            $upcomingEvents = (clone $baseQuery)
                ->where('status', 1)
                ->whereDate('event_date', '>=', $today)
                ->orderBy('event_date', 'asc')
                ->get();

            $pastEvents = (clone $baseQuery)
                ->where('status', 1)
                ->whereDate('event_date', '<', $today)
                ->orderBy('event_date', 'desc')
                ->get();

            $latestEvent = (clone $baseQuery)
                ->where('status', 1)
                ->orderBy('event_date', 'desc')
                ->first();

            return response()->json([
                'success' => true,
                'message' => 'Events fetched successfully',
                'data' => [
                    'upcoming_events' => $upcomingEvents,
                    'past_events' => $pastEvents,
                    'latest_event' => $latestEvent
                ]
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => $th->getMessage()
            ], 422);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'event_date' => 'nullable',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:event_categories,id',
            'status' => 'required|boolean',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        try {
            $data = [
                'title' => $request->title,
                'slug' => $this->generateSlug( Events::class, $request->title, $request->event_id ?? null),
                'location' => $request->location,
                'event_date' => Carbon::parse($request->event_date)->format('Y-m-d'),
                'description' => $request->description,
                'category_id' => $request->category_id,
                'status' => $request->status,
            ];

            if ($request->hasFile('thumbnail')) {
                $data['thumbnail'] = $this->imageUpload(
                    $request,
                    'thumbnail',
                    'uploads/images/event'
                );

            }

            if (empty($request->event_id)) {
                $event = Events::create($data);

            } else {
                $event = Events::findOrFail($request->event_id);

                if ( $request->hasFile('thumbnail') && $event->thumbnail && file_exists(public_path($event->thumbnail)) ) {
                    unlink(public_path($event->thumbnail));
                }

                $event->update($data);
            }

            if ($request->hasFile('images')) {
                if (!empty($request->event_id)) {

                    foreach ($event->images as $oldImage) {
                        if ( $oldImage->image && file_exists(public_path($oldImage->image)) ) {
                            unlink(public_path($oldImage->image));
                        }
                        $oldImage->delete();
                    }
                }

                $images = $this->imageUpload(
                    $request,
                    'images',
                    'uploads/images/event'
                );

                foreach ((array) $images as $image) {
                    $event->images()->create([
                        'image' => $image
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Event saved successfully',
                'data' => $event->load('images', 'category')
            ]);

        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 422);
        }
    }

    public function show($slug)
    {
        try {
            $event = Events::where('slug', $slug)
                ->with(['category', 'images'])
                ->firstOrFail();

            $relatedEvents = Events::where('category_id', $event->category_id)
                ->where('id', '!=', $event->id)
                ->inRandomOrder()
                ->with(['category', 'images'])
                ->take(4)
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'event' => $event,
                    'related_events' => $relatedEvents
                ],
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
            $event = Events::findOrFail($id);

            if ($event->image && file_exists(public_path($event->image))) {
                unlink(public_path($event->image));
            }

            $event->delete();

            return response()->json([
                'success' => true,
                'message' => 'Event deleted successfully',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => $th->getMessage(),
            ], 422);
        }
    }
}
