<?php

return [
    // Адрес, который зашивается в QR. Если пусто, берётся APP_URL.
    'public_url' => env('ATTENDANCE_PUBLIC_URL'),

    // Как часто меняется QR-код, в секундах.
    'qr_rotate_seconds' => (int) env('ATTENDANCE_QR_SECONDS', 10),

    // Сколько минут после сканирования есть у студента, чтобы войти в аккаунт.
    'scan_pass_minutes' => 5,

    // Максимальный размер файлов (КБ).
    'max_upload_kb' => 20480,
];
