<?php

return [
    'project_ref' => env('SUPABASE_PROJECT_REF', 'pwpkoihcruqsxtnbajaj'),
    'url' => rtrim((string) env('SUPABASE_URL', 'https://pwpkoihcruqsxtnbajaj.supabase.co'), '/'),
    'publishable_key' => env('SUPABASE_PUBLISHABLE_KEY'),
    'secret_key' => env('SUPABASE_SECRET_KEY'),
    'jwks_url' => env('SUPABASE_JWKS_URL'),
    'storage_bucket' => env('SUPABASE_STORAGE_BUCKET', 'menu-images'),
];
