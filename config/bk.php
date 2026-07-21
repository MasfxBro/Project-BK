<?php

return [
    'name' => env('BK_APP_NAME', 'Sistem Informasi Reward & Punishment BK'),

    'roles' => [
        'super_admin' => 'Super Admin',
        'admin' => 'Admin',
    ],

    'admin_officer_session_key' => 'admin_officer',

    'points' => [
        'total_formula' => 'total_reward + total_punishment',
    ],
];
