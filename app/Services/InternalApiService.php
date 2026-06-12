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
        if (empty($this->baseUrl)) {
            \Illuminate\Support\Facades\Log::warning('INTERNAL_API_URL belum diisi di file .env');
            return [];
        }

        try {
            // Tambahkan withoutVerifying() di sini
            $response = \Illuminate\Support\Facades\Http::timeout(15)->withoutVerifying()->get($this->baseUrl . '/vendor_kontraktor');

            if ($response->successful()) {
                return $response->json()['data'] ?? [];
            }

            \Illuminate\Support\Facades\Log::warning('Gagal fetch Vendor API: ' . $response->status());
            return [];
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error Vendor API Connection: ' . $e->getMessage());
            return [];
        }
    }

    public function getSupervisors()
    {
        if (empty($this->baseUrl)) {
            return [];
        }

        try {
            // Tambahkan withoutVerifying() di sini juga
            $response = \Illuminate\Support\Facades\Http::timeout(15)->withoutVerifying()->get($this->baseUrl . '/user_supervisor');

            if ($response->successful()) {
                return $response->json()['data'] ?? [];
            }
            return [];
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error PIC API Connection: ' . $e->getMessage());
            return [];
        }
    }
}
