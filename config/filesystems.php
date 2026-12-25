<?php

$useCloudinaryForPublic = env('PUBLIC_FILESYSTEM_DRIVER') === 'cloudinary'
    || (empty(env('PUBLIC_FILESYSTEM_DRIVER')) && (!empty(env('CLOUDINARY_CLOUD_NAME')) || !empty(env('CLOUDINARY_URL'))));

return [

    'default' => env('FILESYSTEM_DISK', $useCloudinaryForPublic ? 'cloudinary' : 'local'),

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
        ],

        'public' => $useCloudinaryForPublic
            ? [
                'driver'     => 'cloudinary',
                'url'        => env('CLOUDINARY_URL'),
                'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
                'api_key'    => env('CLOUDINARY_API_KEY'),
                'api_secret' => env('CLOUDINARY_API_SECRET'),
                'folder'     => env('CLOUDINARY_PROFILE_FOLDER', 'himasikom_profile'),
            ]
            : [
                'driver'     => 'local',
                'root'       => storage_path('app/public'),
                'url'        => env('APP_URL') . '/storage',
                'visibility' => 'public',
            ],

        'cloudinary' => [
            'driver'     => 'cloudinary',
            'url'        => env('CLOUDINARY_URL'),
            'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
            'api_key'    => env('CLOUDINARY_API_KEY'),
            'api_secret' => env('CLOUDINARY_API_SECRET'),
            'folder'     => env('CLOUDINARY_PROFILE_FOLDER', 'himasikom_profile'),
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
        ],

    ],

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
