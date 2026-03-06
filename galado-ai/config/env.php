<?php
// Carrega variáveis de ambiente simples (substitua por phpdotenv em produção)
return [
    'DB_DSN' => getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=galado',
    'DB_USER' => getenv('DB_USER') ?: 'root',
    'DB_PASS' => getenv('DB_PASS') ?: '',
    'OPENAI_KEY' => getenv('OPENAI_KEY') ?: '',
    'JWT_SECRET' => getenv('JWT_SECRET') ?: 'changeme',
    'REDIS_URL' => getenv('REDIS_URL') ?: null,
    'STRIPE_KEY' => getenv('STRIPE_KEY') ?: ''
];
