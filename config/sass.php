<?php

declare(strict_types=1);

// config/saas.php  — config específica del proyecto
return [
    'plans' => [
        'free' => [
            'projects_limit' => (int) env('PLAN_FREE_PROJECTS', 3),
            'members_limit' => (int) env('PLAN_FREE_MEMBERS', 5),
            'storage_mb' => (int) env('PLAN_FREE_STORAGE', 100),
        ],
        'pro' => [
            'projects_limit' => (int) env('PLAN_PRO_PROJECTS', 50),
            'members_limit' => (int) env('PLAN_PRO_MEMBERS', 25),
            'storage_mb' => (int) env('PLAN_PRO_STORAGE', 5000),
        ],
    ],

    'features' => [
        'real_time' => (bool) env('FEATURE_REAL_TIME', true),
        'ai_assistant' => (bool) env('FEATURE_AI', false),
    ],

    'cache' => [
        'projects_ttl' => (int) env('CACHE_PROJECTS_TTL', 3600),
        'user_ttl' => (int) env('CACHE_USER_TTL', 1800),
    ],
];
