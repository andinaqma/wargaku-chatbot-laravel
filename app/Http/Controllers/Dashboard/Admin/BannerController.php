<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Models\Banner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.dashboard.admin.banner');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048', // Assuming file upload
            'link' => 'nullable|url',
            'is_active' => 'boolean',
            'headline' => 'nullable|string',
            'title_color' => 'nullable|string',
        ]);

        // Set default value for is_active if not provided
        $validated['is_active'] = $request->has('is_active') ? $request->is_active : false;

        try {
            // Handle file upload
            if ($request->hasFile('image')) {
                $folder = 'images/banners';
                $fileName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $filePath = $request->file('image')->storeAs($folder, $fileName, 'public');
                $validated['image'] = $filePath; // Store file path in the database
            }

            // Create the banner
            $banner = Banner::create($validated);

            return redirect()->route('dashboard.admin.banner.index')
                ->with('success', 'Banner berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan banner: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Banner $banner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Banner $banner) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:5048', // Assuming file upload
            'link' => 'nullable|url',
            'is_active' => 'boolean',
            'headline' => 'nullable|string',
            'title_color' => 'nullable|string',
        ]);

        try {
            // Handle file upload
            if ($request->hasFile('image')) {
                $folder = 'images/banners';
                $fileName = time() . '.' . $request->file('image')->getClientOriginalExtension();
                $filePath = $request->file('image')->storeAs($folder, $fileName, 'public');
                $validated['image'] = $filePath; // Add/Update file path in the database

                // Delete the old image file from storage if a new image is uploaded
                if ($banner->image && Storage::disk('public')->exists($banner->image)) {
                    Storage::disk('public')->delete($banner->image);
                }
            }
            // Update the banner with validated data
            $banner->update($validated);

            // Redirect the user with a success message
            return redirect()->route('dashboard.admin.banner.index')->with('success', 'Banner updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'There was an error updating the banner: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $banner = Banner::findOrFail($id);

            // Delete the image file from storage if it exists
            if (!empty($banner->image) && Storage::disk('public')->exists($banner->image)) {
                Storage::disk('public')->delete($banner->image);
            }

            // Delete the banner from the database
            $banner->delete();

            // Redirect back to the banners list with a success message
            return redirect()->route('dashboard.admin.banner.index')->with('success', 'Banner berhasil dihapus.');
        } catch (\Exception $e) {
            // Redirect back with an error message if there's an exception
            return back()->with('error', 'Terjadi kesalahan saat menghapus banner: ' . $e->getMessage());
        }
    }
}
