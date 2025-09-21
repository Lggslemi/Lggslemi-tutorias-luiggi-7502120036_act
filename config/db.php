<?php
return [
    'dsn' => 'mysql:host=127.0.0.1;dbname=tutorias_luiggi_7502120036;charset=utf8mb4',
    'user' => 'root',
    'pass' => '',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
    'app' => [
        'base_url' => 'http://localhost:8000', 
        'jwt_secret' => '1234'
    ]
];
