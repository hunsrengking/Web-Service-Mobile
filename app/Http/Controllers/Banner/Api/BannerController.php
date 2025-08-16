<?php

namespace App\Http\Controllers\Banner\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use App\Models\Status;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class BannerController extends Controller
{

     public function getActiveBanners(Request $request)
    {
        try {
            $banners = Banner::where('status_id', 1) // Active status
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($banner) {
                    return [
                        'id' => $banner->id,
                        'title' => $banner->title,
                        'image_url' => asset('storage/' . $banner->image),
                        'description' => $banner->description,
                        'created_at' => $banner->created_at->toDateTimeString(),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $banners,
                'message' => 'Active banners retrieved successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve banners.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get banner details by ID
     */
    public function getBannerDetails($id)
    {
        try {
            $banner = Banner::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $banner->id,
                    'title' => $banner->title,
                    'image_url' => asset('storage/' . $banner->image),
                    'description' => $banner->description,
                    'status_id' => $banner->status_id,
                    'created_at' => $banner->created_at->toDateTimeString(),
                ],
                'message' => 'Banner details retrieved successfully.'
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Banner not found.'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve banner details.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get banners with pagination (for admin panel)
     */
    public function getBannersWithPagination(Request $request)
    {
        try {
            $perPage = $request->input('per_page', 10);
            $status = $request->input('status');

            $query = Banner::query();

            if ($status) {
                $query->where('status_id', $status);
            } else {
                $query->where('status_id', '!=', 4); // Exclude deleted
            }

            $banners = $query->orderBy('created_at', 'desc')
                ->paginate($perPage)
                ->through(function ($banner) {
                    return [
                        'id' => $banner->id,
                        'title' => $banner->title,
                        'image_url' => asset('storage/' . $banner->image),
                        'status_id' => $banner->status_id,
                        'created_at' => $banner->created_at->toDateTimeString(),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'banners' => $banners->items(),
                    'pagination' => [
                        'total' => $banners->total(),
                        'per_page' => $banners->perPage(),
                        'current_page' => $banners->currentPage(),
                        'last_page' => $banners->lastPage(),
                    ]
                ],
                'message' => 'Banners retrieved successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve banners.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // // Display a listing of Banners with full URLs
    // public function index(Request $request)
    // {
    //     try {
    //         $perPage = $request->input('per_page', 10);
    //         $banners = Banner::where('status_id', '!=', 4)
    //             ->with(['status'])
    //             ->paginate($perPage);

    //         // Transform banners to include full image URLs
    //         $transformedBanners = $banners->getCollection()->map(function ($banner) {
    //             return [
    //                 'id' => $banner->id,
    //                 'title' => $banner->title,
    //                 'image_url' => asset('storage/' . $banner->image),
    //                 'description' => $banner->description,
    //                 'status' => $banner->status->name,
    //                 'status_id' => $banner->status_id,
    //                 'created_at' => $banner->created_at->toDateTimeString(),
    //                 'updated_at' => $banner->updated_at->toDateTimeString(),
    //             ];
    //         });

    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'banners' => $transformedBanners,
    //                 'pagination' => [
    //                     'total' => $banners->total(),
    //                     'per_page' => $banners->perPage(),
    //                     'current_page' => $banners->currentPage(),
    //                     'last_page' => $banners->lastPage(),
    //                     'from' => $banners->firstItem(),
    //                     'to' => $banners->lastItem()
    //                 ]
    //             ],
    //             'message' => 'Banners retrieved successfully.'
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to retrieve banners.',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    // // Store a new Banner
    // public function store(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'title' => 'required|string|max:255',
    //         'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //         'description' => 'nullable|string|max:1000',
    //         'status_id' => ['nullable', Rule::exists('statuses', 'id')],
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Validation errors',
    //             'errors' => $validator->errors()
    //         ], 422);
    //     }

    //     try {
    //         $imagePath = $request->file('image')->store('banners', 'public');

    //         $banner = Banner::create([
    //             'title' => $request->title,
    //             'image' => $imagePath,
    //             'description' => $request->description,
    //             'status_id' => $request->status_id ?? 2,
    //             'created_by' => Auth::id(),
    //         ]);

    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'id' => $banner->id,
    //                 'title' => $banner->title,
    //                 'image_url' => asset('storage/' . $banner->image),
    //                 'description' => $banner->description,
    //                 'status_id' => $banner->status_id,
    //                 'created_at' => $banner->created_at->toDateTimeString(),
    //             ],
    //             'message' => 'Banner created successfully.'
    //         ], 201);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to create banner.',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    // // Get a single Banner
    // public function show($id)
    // {
    //     try {
    //         $banner = Banner::with(['status'])->findOrFail($id);

    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'id' => $banner->id,
    //                 'title' => $banner->title,
    //                 'image_url' => asset('storage/' . $banner->image),
    //                 'description' => $banner->description,
    //                 'status' => $banner->status->name,
    //                 'status_id' => $banner->status_id,
    //                 'created_at' => $banner->created_at->toDateTimeString(),
    //                 'updated_at' => $banner->updated_at->toDateTimeString(),
    //             ],
    //             'message' => 'Banner retrieved successfully.'
    //         ]);
    //     } catch (ModelNotFoundException $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Banner not found.'
    //         ], 404);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to retrieve banner.',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    // // Update a Banner
    // public function update(Request $request, $id)
    // {
    //     try {
    //         $banner = Banner::findOrFail($id);

    //         $validator = Validator::make($request->all(), [
    //             'title' => 'sometimes|string|max:255',
    //             'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //             'description' => 'nullable|string|max:1000',
    //             'status_id' => ['sometimes', Rule::exists('statuses', 'id')],
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Validation errors',
    //                 'errors' => $validator->errors()
    //             ], 422);
    //         }

    //         $data = $request->only(['title', 'description', 'status_id']);

    //         if ($request->hasFile('image')) {
    //             // Delete old image
    //             Storage::disk('public')->delete($banner->image);
    //             // Store new image
    //             $data['image'] = $request->file('image')->store('banners', 'public');
    //         }

    //         $banner->update($data);

    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'id' => $banner->id,
    //                 'title' => $banner->title,
    //                 'image_url' => asset('storage/' . $banner->image),
    //                 'description' => $banner->description,
    //                 'status_id' => $banner->status_id,
    //                 'updated_at' => $banner->updated_at->toDateTimeString(),
    //             ],
    //             'message' => 'Banner updated successfully.'
    //         ]);
    //     } catch (ModelNotFoundException $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Banner not found.'
    //         ], 404);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to update banner.',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    // // Delete a Banner (soft delete by changing status)
    // public function destroy($id)
    // {
    //     try {
    //         $banner = Banner::findOrFail($id);
    //         $banner->update(['status_id' => 4]);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Banner deleted successfully.'
    //         ]);
    //     } catch (ModelNotFoundException $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Banner not found.'
    //         ], 404);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to delete banner.',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    // // Change Banner status (for enable/disable/activate)
    // public function changeStatus($id, Request $request)
    // {
    //     try {
    //         $validator = Validator::make($request->all(), [
    //             'status_id' => ['required', Rule::exists('statuses', 'id')],
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Validation errors',
    //                 'errors' => $validator->errors()
    //             ], 422);
    //         }

    //         $banner = Banner::findOrFail($id);
    //         $banner->update(['status_id' => $request->status_id]);

    //         $statusMessages = [
    //             1 => 'Banner activated successfully.',
    //             2 => 'Banner set to inactive successfully.',
    //             3 => 'Banner disabled successfully.',
    //         ];

    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'id' => $banner->id,
    //                 'status_id' => $banner->status_id,
    //             ],
    //             'message' => $statusMessages[$request->status_id] ?? 'Banner status updated successfully.'
    //         ]);
    //     } catch (ModelNotFoundException $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Banner not found.'
    //         ], 404);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to update banner status.',
    //             'error' => $e->getMessage()
    //         ], 500);
    //     }
    // }
}