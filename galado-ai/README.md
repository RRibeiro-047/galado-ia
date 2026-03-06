# Galado AI

Galado AI — plataforma SaaS de assistente pessoal por voz.

Instruções rápidas:

1. Copie `.env.example` para `.env` e preencha as chaves (DB, OPENAI_KEY, JWT_SECRET, REDIS_URL, STRIPE keys).
2. `composer install`
3. Criar banco de dados e importar `database/schema.sql`
4. Configure webserver para apontar `public/` como document root.

Stack: PHP 8.2+, MySQL, Redis, OpenAI, Stripe
