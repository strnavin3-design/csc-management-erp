<?php

return [
    'currency_code' => env('CSC_CURRENCY_CODE', 'INR'),
    'currency_symbol' => env('CSC_CURRENCY_SYMBOL', '₹'),
    'backup_disk' => env('CSC_BACKUP_DISK', 'local'),
    'backup_path' => env('CSC_BACKUP_PATH', 'backups'),
    'max_upload_kb' => (int) env('CSC_MAX_UPLOAD_KB', 5120),
    'demo_credentials_visible' => (bool) env('CSC_DEMO_CREDENTIALS_VISIBLE', false),

    // Forbidden sensitive input keys — strictly blocked across compliance-critical modules
    'forbidden_keys' => [
        'biometric',
        'biometrics',
        'fingerprint',
        'finger_print',
        'iris',
        'iris_data',
        'pid_data',
        'pin',
        'mpin',
        'atm_pin',
        'otp',
        'cvv',
        'full_aadhaar',
        'aadhaar_number',
        'aadhaar_full',
    ],
];
