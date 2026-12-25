<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Supabase (PostgreSQL + Storage)
    |--------------------------------------------------------------------------
    | Data API Supabase tidak dipakai (nonaktif). Koneksi database memakai
    | driver pgsql Laravel langsung, sedangkan berkas memakai Storage REST API.
    */
    'supabase' => [
        'url' => env('SUPABASE_URL'),
        'anon_key' => env('SUPABASE_ANON_KEY'),
        'service_role_key' => env('SUPABASE_SERVICE_ROLE_KEY'),
        // Dua bucket privat: dokumen mutu/akreditasi dan gambar website.
        // Mendukung nama kanonik (SUPABASE_BUCKET_*) dan alias lama
        // (SUPABASE_DOCUMENTS_BUCKET / SUPABASE_IMAGES_BUCKET).
        'buckets' => [
            'documents' => env(
                'SUPABASE_BUCKET_DOCUMENTS',
                env('SUPABASE_DOCUMENTS_BUCKET', 'quality-documents')
            ),
            'images' => env(
                'SUPABASE_BUCKET_IMAGES',
                env('SUPABASE_IMAGES_BUCKET', 'website-images')
            ),
        ],
        // Alias kompatibilitas untuk konfigurasi lama.
        'bucket' => env(
            'SUPABASE_STORAGE_BUCKET',
            env('SUPABASE_BUCKET_DOCUMENTS', env('SUPABASE_DOCUMENTS_BUCKET', 'quality-documents'))
        ),
        'storage_driver' => env('SUPABASE_STORAGE_DRIVER', 'local'),
        'data_api_enabled' => false,
    ],

];
