<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ApiDataHelper
{
    /**
     * Parsing response dari API berdasarkan URL.
     */
    public static function arrayResponse(string $url, array $responseData): array
    {
        // if (str_contains($url, 'https://tourism.surabaya.go.id/api/kominfo/event?startDate=2022-01-01&endDate=2024-12-01')) {
        //     return $responseData['data']['data'] ?? [];
        // }

        if (str_contains($url, 'https://tourism.surabaya.go.id/api/kominfo/event?startDate=2025-01-01&endDate=2025-12-01')) {
            return $responseData['data']['data'] ?? [];
        }

        if (str_contains($url, 'https://tourism.surabaya.go.id/api/kominfo/event-category')) {
            return $responseData['data'] ?? [];
        }

        if (str_contains($url, 'https://surabaya.go.id/api/data/news')) {
            return $responseData['data'] ?? [];
        }


        throw new \Exception("Unsupported API endpoint for URL: $url");
    }

    /**
     * Menyiapkan data untuk di-insert ke database berdasarkan URL.
     */
    public static function arrayInsert(string $url, array $data): array
    {
        // dd($data, $url, str_contains($url, 'http://172.18.1.178:4040/api/v1/public/surabaya.go.id/post/info?limit=1000&page=1&orderColumn=publish_date&orderBy=desc'));
        $insertData = [];
        if (str_contains($url, 'event-category')) {
            foreach ($data as $item) {
                $insertData[] = [
                    'id_category_event' => $item['idCategoryEvent'],
                    'uuid_category_event' => $item['uuidCategoryEvent'],
                    'nama_category_event' => $item['namaCategoryEvent'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            // Menambahkan kategori event "Info" secara statis
            $insertData[] = [
                'id_category_event' => 66,
                'uuid_category_event' => "9912ac34-bd39-42bc-a953-8e0f8c0d676d",
                'nama_category_event' => 'Info',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        } elseif (str_contains($url, 'event?startDate')) {
            foreach ($data as $item) {
                $insertData[] = [
                    'id_event' => $item['id'] ?? null,
                    'organizer' => $item['organizer'] ?? null,
                    'address' => $item['address'] ?? null,
                    'latitude' => $item['latitude'] ?? null,
                    'longitude' => $item['longitude'] ?? null,
                    'start_date' => $item['startDate'] ?? null,
                    'end_date' => $item['endDate'] ?? null,
                    'name_indonesia' => $item['nameIndonesia'] ?? null,
                    'name_inggris' => $item['nameInggris'] ?? null,
                    'description_indonesia' => $item['descriptionIndonesia'] ?? null,
                    'description_inggris' => $item['descriptionInggris'] ?? null,
                    'event_thumbnail' => $item['eventThumbnail'] ?? null,
                    'id_kategori_event' => isset($item['idKategoriEvent']) ? $item['idKategoriEvent'] : null, // Use the array directly
                    // 'id_kategori_event' => json_encode($item['idKategoriEvent'] ?? null),
                    'link_detail_event' => $item['linkDetailEvent'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'color' => sprintf('#%06X', mt_rand(0, 0xFFFFFF)),
                    'opd' => 'disbudporapar',
                ];
            }
        } elseif (str_contains($url, 'http://172.18.1.178:4040/api/v1/public/surabaya.go.id/post/info?limit=1000&page=1&orderColumn=publish_date&orderBy=desc')) {
            $data = $data['data'];
            $insertData = [];

            foreach ($data as $item) {
                $event_thumbnail = null;
                if (isset($item['featureImageUrl']) && str_contains($item['featureImageUrl'], '/uploads/pictures/')) {
                    $event_thumbnail = 'https://www.surabaya.go.id' . $item['featureImageUrl'];
                } else {
                    $event_thumbnail = 'https://www.surabaya.go.id/uploads/images/posts/post_' . $item['id'] . '/' . $item['featureImageUrl'];
                }
                $insertData[] = [
                    'id_event' => $item['id'] ?? null,
                    'organizer' => $item['organizer'] ?? null,
                    'address' => $item['address'] ?? null,
                    'latitude' => $item['latitude'] ?? null,
                    'longitude' => $item['longitude'] ?? null,
                    'start_date' => $item['publishDate']['Time'] ?? null,
                    'end_date' => $item['endDate'] ?? null,
                    'name_indonesia' => $item['title'] ?? null,
                    'name_inggris' => $item['nameInggris'] ?? null,
                    'description_indonesia' => $item['descriptionIndonesia'] ?? null,
                    'description_inggris' => $item['descriptionInggris'] ?? null,
                    'event_thumbnail' => $event_thumbnail,
                    'id_kategori_event' => json_encode([66]),
                    'link_detail_event' => 'https://www.surabaya.go.id/id/agenda/' . ($item['id'] ?? '') . '/' . ($item['slug'] ?? ''),
                    'created_at' => now(),
                    'updated_at' => now(),
                    'color' => sprintf('#%06X', mt_rand(0, 0xFFFFFF)),
                    'opd' => 'ikp',
                ];
            }
        } else {
            throw new \Exception("Unsupported data structure for URL: $url");
        }
        return $insertData;
    }
}
