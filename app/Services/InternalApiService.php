<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\Response;

class InternalApiService
{
    protected $baseUrl;

    public function __construct()
    {
        // Ambil URL, jika kosong berikan nilai string kosong ''
        $this->baseUrl = rtrim(env('INTERNAL_API_URL', ''), '/');
    }

    public function getVendors()
    {
        // VALIDASI: Jika URL di .env kosong, jangan lanjut (Cegah Error Scheme '')
        if (empty($this->baseUrl)) {
            Log::warning('INTERNAL_API_URL belum diisi di file .env');
            return []; // Kembalikan array kosong agar halaman tetap jalan
        }

        try {
            /** @var Response $response */
            $response = Http::timeout(5)->get($this->baseUrl . '/vendor_kontraktor');

            if ($response->successful()) {
                return $response->json()['data'] ?? [];
            }

            Log::warning('Gagal fetch Vendor API: ' . $response->status());
            return [];
        } catch (\Exception $e) {
            Log::error('Error Vendor API Connection: ' . $e->getMessage());
            return [];
        }
    }

    public function getSupervisors()
    {
        // VALIDASI SAMA
        if (empty($this->baseUrl)) {
            return [];
        }

        try {
            /** @var Response $response */
            $response = Http::timeout(5)->get($this->baseUrl . '/user_supervisor');

            if ($response->successful()) {
                return $response->json()['data'] ?? [];
            }
            return [];
        } catch (\Exception $e) {
            Log::error('Error PIC API Connection: ' . $e->getMessage());
            return [];
        }
    }
}
