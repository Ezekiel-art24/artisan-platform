<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDOStatement;

final class UserRepository
{
    public function findById(int $id): ?array
    {
        return $this->run('SELECT * FROM users WHERE id = ?', [$id])->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        return $this->run('SELECT * FROM users WHERE email = ?', [$email])->fetch() ?: null;
    }

    public function create(string $name, string $email, string $password, string $role, ?string $phone): int
    {
        $this->run(
            'INSERT INTO users (name, email, password_hash, role, phone, consented_at) VALUES (?, ?, ?, ?, ?, NOW())',
            [$name, $email, password_hash($password, PASSWORD_DEFAULT), $role, $phone]
        );
        return (int) Database::connection()->lastInsertId();
    }

    public function recentFailures(string $email, string $ip): int
    {
        return (int) $this->run(
            'SELECT COUNT(*) FROM login_attempts WHERE email = ? AND ip = ? AND attempted_at > NOW() - INTERVAL 15 MINUTE',
            [$email, $ip]
        )->fetchColumn();
    }

    public function recordFailure(string $email, string $ip): void
    {
        $this->run('INSERT INTO login_attempts (email, ip) VALUES (?, ?)', [$email, $ip]);
    }

    public function clearFailures(string $email, string $ip): void
    {
        $this->run('DELETE FROM login_attempts WHERE email = ? AND ip = ?', [$email, $ip]);
    }

    private function run(string $sql, array $values): PDOStatement
    {
        $query = Database::connection()->prepare($sql);
        $query->execute($values);
        return $query;
    }
}
