<?php

return [

    'application_name' => env('GOOGLE_APPLICATION_NAME', 'Laravel Google Sheets'),

    'credentials' => [
        // Pastikan file JSON kamu berada di path ini
        'application_credentials_json' => storage_path('app/credentials/google-sheets.json'),
    ],

    'sheet_id' => env('GOOGLE_SHEET_ID'), // Dari .env
];
