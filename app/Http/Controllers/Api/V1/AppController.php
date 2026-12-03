<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ResponseHelper;
use App\Helpers\ResponseMobileHelper;
use App\Http\Controllers\Controller;
use App\Models\ApplicationCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\M_tampilan;

class AppController extends Controller
{
    //
    public function appList(ApplicationCategory $model, Request $request)
    {
        $user = $request->user();
        $search = strtolower($request->input('search', ''));
        $categories = strtolower(str_replace(['.', '*'], '', $request->input('categories', '')));

        $query = \App\Models\ApplicationCategory::with([
            'applications' => function ($q) use ($user) {
                $q->where('status', 'Active');
                $q->where('is_tampil_mobile', 't');
            },
            // eager load ke T_bookmark
            'applications.bookmark' => function ($q) use ($user) {
                $q->where('id_user', $user->id);
                $q->where('favorite', 't');
            }
        ]);

        // Filter berdasarkan nama kategori jika ada
        if (!empty($categories)) {
            $query->whereRaw('LOWER(name) LIKE ?', ["%{$categories}%"]);
        }

        // Filter berdasarkan nama atau deskripsi aplikasi, serta auth_url (dengan pencocokan persis)
        if (!empty($search)) {
            $query->whereHas('applications', function ($query) use ($search) {
                $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"])
                    ->orWhere('auth_url', $search); // Pencocokan persis untuk auth_url
            });
        }

        // Dapatkan kategori aplikasi beserta aplikasi-aplikasinya
        $applicationCategories = $query->get();

        // Filter aplikasi yang sesuai dan format hasilnya
        $filteredCategories = $applicationCategories->map(function ($category) use ($search) {
            $filteredApplications = $category->applications->filter(function ($application) use ($search) {
                return stripos($application->name, $search) !== false
                    || stripos($application->description, $search) !== false
                    || ($application->auth_url === $search); // Pencocokan persis untuk auth_url
            });

            // Hanya kembalikan kategori jika terdapat aplikasi yang cocok
            if ($filteredApplications->isNotEmpty()) {
                return [
                    "id" => $category->id,
                    "name" => $category->name,
                    "icon" => $category->icon,
                    "bg_color" => $category->bg_color,
                    "applications" => $filteredApplications->values()->toArray(),
                ];
            }
        })->filter()->values();


        return ResponseMobileHelper::sanitize(true, 'Berhasil mendapatkan data aplikasi.', $filteredCategories, 200);
    }

    public function appListPublic(ApplicationCategory $model, Request $request)
    {
        $search = strtolower($request->input('search', ''));
        $categories = strtolower(str_replace(['.', '*'], '', $request->input('categories', '')));

        $query = \App\Models\ApplicationCategory::with(['applications' => function ($q) {
            $q->where('status', 'Active')
            ->where('visibility', 'public')
            ->orderBy('name', 'asc');
        }]);

        // Filter berdasarkan nama kategori jika ada
        if (!empty($categories)) {
            $query->whereRaw('LOWER(name) LIKE ?', ["%{$categories}%"]);
        }

        // Filter berdasarkan nama atau deskripsi aplikasi, serta auth_url (dengan pencocokan persis)
        if (!empty($search)) {
            $query->whereHas('applications', function ($query) use ($search) {
                $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"])
                    ->orWhere('auth_url', $search); // Pencocokan persis untuk auth_url
            });
        }

        $query->orderBy('application_categories.name', 'asc');

        // Dapatkan kategori aplikasi beserta aplikasi-aplikasinya
        $applicationCategories = $query->get();

        // Filter aplikasi yang sesuai dan format hasilnya
        $filteredCategories = $applicationCategories->map(function ($category) use ($search) {
            $filteredApplications = $category->applications->filter(function ($application) use ($search) {
                return stripos($application->name, $search) !== false
                    || stripos($application->description, $search) !== false
                    || ($application->auth_url === $search); // Pencocokan persis untuk auth_url
            });

            // Hanya kembalikan kategori jika terdapat aplikasi yang cocok
            if ($filteredApplications->isNotEmpty()) {
                return [
                    "id" => $category->id,
                    "name" => $category->name,
                    "icon" => $category->icon,
                    "bg_color" => $category->bg_color,
                    "applications" => $filteredApplications->values()->toArray(),
                ];
            }
        })->filter()->values();


        return ResponseMobileHelper::sanitize(true, 'Berhasil mendapatkan data aplikasi.', $filteredCategories, 200);
    }

    public function KebijakanPrivasi(Request $request)
    {
        $id = $request->get('id_m_tampilan');
        if (!$id) {
            return ResponseMobileHelper::sanitize(true, 'Berikan parameter yang sesuai', [], 500);
        }
        $tampilan = M_tampilan::where('id_m_tampilan', $id)->first();
        return ResponseMobileHelper::sanitize(true, 'Berhasil.', $tampilan, 200);
    }
}
