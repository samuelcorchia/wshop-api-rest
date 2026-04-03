<?php

return [
    'admin@wshop.com' => [
        'id'       => 1,
        'password' => password_hash('admin123', PASSWORD_BCRYPT),
        'role'     => 'admin'
    ],
    'user@wshop.com' => [
        'id'       => 2,
        'password' => password_hash('user123', PASSWORD_BCRYPT),
        'role'     => 'staff'
    ],
    'user2@wshop.com' => [
        'id'       => 2,
        'password' => password_hash('user123', PASSWORD_BCRYPT),
        'role'     => 'staff'
    ],
];