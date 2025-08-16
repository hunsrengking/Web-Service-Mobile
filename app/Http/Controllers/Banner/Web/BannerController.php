<?php

namespace App\Http\Controllers\Banner\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Status;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class BannerController extends Controller
{

    // Display a listing of Banners
    public function index()
    {
        $banners = Banner::where('status_id', '!=', 4)->paginate(10);
        return view('banners.index',compact('banners'));
    }
    // Show the form for creating a new Banner
    public function create()
    {
        $statuses = Status::all();
        return view('banners.create', compact('statuses'));
    }
    // Store a newly created Banner in storage
    public function store(Request $request)
    {
        $request->validate([
        'title' => 'required|string|max:255',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'description' => 'nullable|string|max:1000',
        // 'status_id' => ['required', Rule::exists('status', 'id')],
        ]);
        // Store the uploaded image and get the path
        $imagePath = $request->file('image')->store('banners', 'public');

        $banner = Banner::create([
            'title' => $request->title,
            'image' => $imagePath,
            'description' => $request->description,
            'status_id' => $request->status_id ?? 2, // Default to 2 (Inactive) instead of 1
            'created_by' => Auth::id(),
            'created_at' => now(),
    ]);

return redirect()->route('banners.index')->with('success', 'Banner created successfully.');
    }
    // Display the specified Banner
    public function show(string $id)
    {
        try {
            $banner = Banner::findOrFail($id);
            return view('banners.show', compact('banner'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('banners.index')->with('error', 'Banner not found.');
        }
    }

    // Show the form for editing the specified Banner
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $banner = Banner::findOrFail($id);
            $banner->update(['status_id' => 4]);
            return redirect()->route('banners.index')->with('success', 'Banner deleted successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('banners.index')->with('error', 'Banner not found.');
        }
    }
    // Disable the specified Banner
    public function disable(string $id)
    {
        try {
            $banner = Banner::findOrFail($id);
            $banner->update(['status_id' => 3]); // Assuming 3 is the   status for disabled
            return redirect()->route('banners.index')->with('success', 'Banner disabled successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('banners.index')->with('error', 'Banner not found.');

        }
    }
    // Enable the specified Banner
    public function enable(string $id)
    {
        try {
            $banner = Banner::findOrFail($id);
            $banner->update(['status_id' => 1]); // Assuming 1 is the
            // status for active
            return redirect()->route('banners.index')->with('success', 'Banner enabled successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('banners.index')->with('error', 'Banner not found.');
        }
    }
    // Activate the specified Banner
    public function Active(string $id)
    {
        try {
            $banner = Banner::findOrFail($id);
            $banner->update(['status_id' => 1]); // Assuming 1 is the
            // status for active
            return redirect()->route('banners.index')->with('success', 'Banner activated successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('banners.index')->with('error', 'Banner not found.');

        }
    }
}
