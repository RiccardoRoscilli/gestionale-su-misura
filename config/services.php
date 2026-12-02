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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Task Manager Integration
    |--------------------------------------------------------------------------
    |
    | Configuration for integrating with the task management system
    | to automatically create tickets from website leads.
    |
    */

    'leads' => [
        // Indirizzo che riceve l'avviso a ogni nuova richiesta dal form
        'notify_email' => env('LEADS_NOTIFY_EMAIL', 'info@modulioscommerce.com'),
    ],

    'task_manager' => [
        'url' => env('TASK_MANAGER_URL', 'http://localhost:8001'),
        'api_key' => env('TASK_MANAGER_API_KEY'),
        'timeout' => env('TASK_MANAGER_TIMEOUT', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Tracking: Google parte sempre in modalità consenso v2 (senza cookie
    | finché il visitatore non accetta), Meta e OpenAI solo dopo il consenso
    |--------------------------------------------------------------------------
    */

    'tracking' => [
        'ga_measurement_id' => env('GA_MEASUREMENT_ID'),
        // Google Ads: ID tipo AW-123456789 e etichette delle azioni di conversione (facoltative:
        // in alternativa si importano in Ads gli eventi di GA4 generate_lead e contact_click)
        'google_ads_id' => env('GOOGLE_ADS_ID'),
        'google_ads_lead_label' => env('GOOGLE_ADS_LEAD_LABEL'),
        'google_ads_contact_label' => env('GOOGLE_ADS_CONTACT_LABEL'),
        'meta_pixel_id' => env('META_PIXEL_ID'),
        // Pixel di ChatGPT Ads (OpenAI): l'ID non è segreto, è visibile nel codice della pagina
        'openai_pixel_id' => env('OPENAI_ADS_PIXEL_ID', 'W8xUPjg2F8cKW2XcJZJATj'),
    ],

];
