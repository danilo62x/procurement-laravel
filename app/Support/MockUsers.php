<?php

namespace App\Support;

/**
 * Autenticação fictícia (espelha procurement/react src/stores/auth.ts).
 *
 * Qualquer e-mail/senha não vazios entram. A conta sugerida na tela de login
 * é compras@suprir.com / demo123.
 */
class MockUsers
{
    public const DEMO_EMAIL = 'compras@suprir.com';

    public const DEMO_PASSWORD = 'demo123';

    /**
     * @return array{id:int,name:string,email:string,role:string,organization:string}|null
     */
    public function authenticate(string $email, string $password): ?array
    {
        if ($email === '' || $password === '') {
            return null;
        }

        $isDemo = $email === self::DEMO_EMAIL;
        $handle = explode('@', $email)[0] ?: 'Comprador';
        $raw = trim((string) preg_replace('/[._-]/', ' ', $handle)) ?: 'Comprador';
        $name = $isDemo ? 'Helena Prado' : mb_strtoupper(mb_substr($raw, 0, 1)).mb_substr($raw, 1);

        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Compradora',
            'organization' => 'Suprir',
        ];
    }

    /** @return array<string,mixed> */
    public function register(string $name, string $email): array
    {
        return [
            'id' => 1,
            'name' => $name,
            'email' => $email,
            'role' => 'Compradora',
            'organization' => '',
        ];
    }
}
