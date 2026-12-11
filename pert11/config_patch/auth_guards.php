<?php
// config/auth.php -> UBAH BAGIAN 'guards' (sekitar baris 38) menjadi:

'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],

    'api' => [
        'driver' => 'jwt',
        'provider' => 'users',
    ],
],
