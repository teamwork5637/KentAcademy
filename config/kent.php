<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Kent Academy CRM
    |--------------------------------------------------------------------------
    */

    'name' => env('KENT_NAME', 'Kent Academy CRM'),

    'version' => '1.0.0',

    'locale' => env('APP_LOCALE', 'ru'),

    'fallback_locale' => 'en',

    'supported_locales' => [
        'ru' => [
            'name' => 'Русский',
            'flag' => '🇷🇺',
            'rtl' => false,
        ],

        'en' => [
            'name' => 'English',
            'flag' => '🇬🇧',
            'rtl' => false,
        ],

        'tr' => [
            'name' => 'Türkçe',
            'flag' => '🇹🇷',
            'rtl' => false,
        ],

        'az' => [
            'name' => 'Azərbaycan',
            'flag' => '🇦🇿',
            'rtl' => false,
        ],

        'tk' => [
            'name' => 'Türkmen',
            'flag' => '🇹🇲',
            'rtl' => false,
        ],

        'ar' => [
            'name' => 'العربية',
            'flag' => '🇸🇦',
            'rtl' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Theme
    |--------------------------------------------------------------------------
    */

    'theme' => [

        'default' => 'light',

        'allow_dark_mode' => true,

        'colors' => [

            'primary' => '#2563EB',

            'success' => '#10B981',

            'warning' => '#F59E0B',

            'danger' => '#EF4444',

            'info' => '#0EA5E9',

            'background' => '#F8FAFC',

            'surface' => '#FFFFFF',

            'border' => '#E5E7EB',

            'text' => '#111827',

            'muted' => '#6B7280',
        ],

        'radius' => [

            'sm' => '8px',

            'md' => '12px',

            'lg' => '18px',

            'xl' => '24px',
        ],

        'shadow' => [

            'sm' => '0 1px 3px rgba(0,0,0,.05)',

            'md' => '0 8px 20px rgba(0,0,0,.06)',

            'lg' => '0 16px 40px rgba(0,0,0,.08)',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Student Status
    |--------------------------------------------------------------------------
    */

    'student_statuses' => [

        'new',

        'processing',

        'documents_uploaded',

        'documents_verified',

        'submitted',

        'waiting',

        'accepted',

        'rejected',
    ],

    /*
    |--------------------------------------------------------------------------
    | CRM Modules
    |--------------------------------------------------------------------------
    */

    'modules' => [

        'dashboard' => true,

        'students' => true,

        'documents' => true,

        'conversation' => true,

        'timeline' => true,

        'comments' => true,

        'finance' => false,

        'agents' => false,

        'universities' => false,

        'notifications' => true,
    ],

];