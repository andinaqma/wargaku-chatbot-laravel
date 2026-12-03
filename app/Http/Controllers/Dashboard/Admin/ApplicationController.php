<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function index()
    {
        $this->authorize('lihat aplikasi', \App\Models\Application::class);

        return view('pages.dashboard.admin.application');
    }

    public function store(Request $request)
    {
		// dd($request->input('iframe'));
        $this->authorize('tambah aplikasi', \App\Models\Application::class);

        $request->validate([
            'oauth_clients_id' => 'nullable|string|exists:oauth_clients,id',
            'application_categories_id' => 'required',
            'name' => 'required|string',
            'slug' => 'required|string',
            'auth_url' => 'nullable|string',
            'home_url' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'visibility' => 'required|string|in:public,private',
            'status' => 'required|string|in:Active,Inactive,Maintenance',
            'description' => 'nullable|string',
			'iframe' 	=> 'nullable'

        ]);
        $fileName = null;

        $existingOAuthClient = null;
        if ($request->oauth_clients_id) $existingOAuthClient = \App\Models\Application::where('oauth_clients_id', $request->oauth_clients_id)->first();
        if ($existingOAuthClient) return redirect()->route('dashboard.admin.application.index')->with('error', 'OAuth Client sudah digunakan oleh aplikasi ' . $existingOAuthClient->name);

        if ($request->hasFile('image')) {
            $folder = 'images/applications';
            $fileName = time() . '.' . $request->file('image')->getClientOriginalExtension();
            Storage::disk('public')->putFileAs($folder, $request->file('image'), $fileName);
        }

        \App\Models\Application::create([
            'oauth_clients_id' => $request->oauth_clients_id,
            'application_categories_id' => $request->application_categories_id,
            'name' => $request->name,
            'slug' => $request->slug,
            'auth_url' => $request->auth_url ?? null,
            'home_url' => $request->home_url ?? null,
            'image' => $fileName,
            'visibility' => $request->visibility,
            'status' => $request->status,
            'description' => $request->description,
			'iframe' => $request->input('iframe') ?? 0,
        ]);

        return redirect()->route('dashboard.admin.application.index')->with('success', 'Application created successfully');
    }

    public function update(Request $request, $id)
    {
        $this->authorize('edit aplikasi', \App\Models\Application::class);

        $request->validate([
            'oauth_clients_id' => 'nullable|string|exists:oauth_clients,id',
            'application_categories_id' => 'required',
            'name' => 'required|string',
            'slug' => 'required|string',
            'auth_url' => 'nullable|string',
            'home_url' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'visibility' => 'required|string|in:public,private',
            'status' => 'required|string|in:Active,Inactive,Maintenance',
            'description' => 'nullable|string',
			'iframe' 	=> 'nullable'
        ]);

        $application = \App\Models\Application::findOrFail($id);
        $folerName = 'images/applications';

        $existingOAuthClient = null;
        // if ($request->oauth_clients_id) $existingOAuthClient = \App\Models\Application::where('oauth_clients_id', $request->oauth_clients_id)->first();
        if ($request->oauth_clients_id !== $application->oauth_clients_id) $existingOAuthClient = \App\Models\Application::where('oauth_clients_id', $request->oauth_clients_id)->first();
        if ($existingOAuthClient) return redirect()->route('dashboard.admin.application.index')->with('error', 'OAuth Client sudah digunakan oleh aplikasi ' . $existingOAuthClient->name);

        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->file('image')->getClientOriginalExtension();
            // Delete old image
            Storage::disk('public')->delete('images/applications/' . $application->image);
            $imagePath = Storage::disk('public')->putFileAs($folerName, $request->file('image'), $fileName);
            $application->image = $fileName;
        }

        $application->oauth_clients_id = $request->oauth_clients_id;
        $application->application_categories_id = $request->application_categories_id;
        $application->name = $request->name;
        $application->slug = $request->slug;
        $application->auth_url = $request->auth_url;
        $application->home_url = $request->home_url;
        $application->visibility = $request->visibility;
        $application->status = $request->status;
        $application->description = $request->description;
		$application->iframe = $request->input('iframe') ?? 0;
        $application->save();

        return redirect()->route('dashboard.admin.application.index')->with('success', 'Application updated successfully');
    }

    public function destroy($id)
    {
        $this->authorize('hapus aplikasi', \App\Models\Application::class);

        $application = \App\Models\Application::findOrFail($id);
        $application->delete();
        return redirect()->route('dashboard.admin.application.index')->with('success', 'Application deleted successfully');
    }
}
