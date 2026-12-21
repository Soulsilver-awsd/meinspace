<?php

return [

    // Máximo de elementos por usuario (docs/02-reglas-de-negocio.md §3.2).
    'max_elements' => (int) env('MEINSPACE_MAX_ELEMENTS', 7),

    // Discos de almacenamiento. Avatares y fondos viven en MinIO (S3-compatible);
    // en producción solo cambian las variables MINIO_* del entorno.
    'avatar_disk' => env('MEINSPACE_AVATAR_DISK', 'avatars'),
    'background_disk' => env('MEINSPACE_BACKGROUND_DISK', 'backgrounds'),

    // Lista de referencia en la spec (§6); esta es la fuente única.
    'reserved_slugs' => [
        'login', 'register', 'logout', 'dashboard', 'profile', 'elements', 'e', 'stats',
        'forgot-password', 'reset-password', 'verify-email', 'confirm-password', 'password',
        'up', 'api', 'admin', 'storage', 'build', 'images', 'assets', 'docs', 'media',
    ],

];
