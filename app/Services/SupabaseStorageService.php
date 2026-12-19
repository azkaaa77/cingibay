<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SupabaseStorageService
{
    public function isConfigured(): bool
    {
        return filled(config('supabase.url'))
            && filled(config('supabase.secret_key'))
            && filled(config('supabase.storage_bucket'));
    }

    public function uploadMenuImage(UploadedFile $file): ?string
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $bucket = (string) config('supabase.storage_bucket');
        $baseUrl = (string) config('supabase.url');
        $secretKey = (string) config('supabase.secret_key');

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $objectPath = 'menus/'.now()->format('Ymd').'-'.Str::random(12).'.'.$extension;

        $response = Http::withHeaders([
            'apikey' => $secretKey,
            'Authorization' => 'Bearer '.$secretKey,
            'Content-Type' => $file->getMimeType() ?: 'application/octet-stream',
            'x-upsert' => 'true',
        ])->withBody(
            $file->get(),
            $file->getMimeType() ?: 'application/octet-stream'
        )->post("{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}");

        if ($response->failed()) {
            return null;
        }

        return "{$baseUrl}/storage/v1/object/public/{$bucket}/{$objectPath}";
    }

    public function deleteMenuImageByUrl(?string $url): void
    {
        if (! $this->isConfigured() || ! $url) {
            return;
        }

        $bucket = (string) config('supabase.storage_bucket');
        $baseUrl = (string) config('supabase.url');
        $publicPrefix = "{$baseUrl}/storage/v1/object/public/{$bucket}/";

        if (! str_starts_with($url, $publicPrefix)) {
            return;
        }

        $objectPath = substr($url, strlen($publicPrefix));
        $secretKey = (string) config('supabase.secret_key');

        Http::withHeaders([
            'apikey' => $secretKey,
            'Authorization' => 'Bearer '.$secretKey,
        ])->delete("{$baseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
    }
}
