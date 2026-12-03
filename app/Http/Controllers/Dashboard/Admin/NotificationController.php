<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = SiteNotification::latest()->get();

        return view('pages.dashboard.admin.notification.index', compact('notifications'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : false;

        try {
            SiteNotification::create($validated);

            return redirect()->route('dashboard.admin.notifications.index')
                ->with('success', 'Notifikasi berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan saat menambahkan notifikasi: ' . $e->getMessage());
        }
    }

    public function edit(SiteNotification $notification)
    {
        //
    }

    public function update(Request $request, SiteNotification $notification)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:500',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : false;

        try {
            $notification->update($validated);

            return redirect()->route('dashboard.admin.notifications.index')
                ->with('success', 'Notifikasi berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui notifikasi: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $notification = SiteNotification::findOrFail($id);
            $notification->delete();

            return redirect()->route('dashboard.admin.notifications.index')
                ->with('success', 'Notifikasi berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus notifikasi: ' . $e->getMessage());
        }
    }
}
