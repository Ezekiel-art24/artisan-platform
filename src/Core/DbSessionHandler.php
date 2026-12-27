<?php
declare(strict_types=1);

namespace App\Core;

use SessionHandlerInterface;
use SessionUpdateTimestampHandlerInterface;

// Keeps sessions in MySQL, so a redeploy does not log users out
final class DbSessionHandler implements SessionHandlerInterface, SessionUpdateTimestampHandlerInterface
{
    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        $query = $this->run('SELECT data FROM sessions WHERE id = ? AND last_activity > ?', [$id, $this->oldest()]);
        return (string) ($query->fetchColumn() ?: '');
    }

    public function write(string $id, string $data): bool
    {
        $this->run('REPLACE INTO sessions (id, data, last_activity) VALUES (?, ?, ?)', [$id, $data, time()]);
        return true;
    }

    public function validateId(string $id): bool
    {
        $query = $this->run('SELECT 1 FROM sessions WHERE id = ? AND last_activity > ?', [$id, $this->oldest()]);
        return $query->fetchColumn() !== false;
    }

    public function updateTimestamp(string $id, string $data): bool
    {
        return $this->write($id, $data);
    }

    public function destroy(string $id): bool
    {
        $this->run('DELETE FROM sessions WHERE id = ?', [$id]);
        return true;
    }

    public function gc(int $max_lifetime): int|false
    {
        return $this->run('DELETE FROM sessions WHERE last_activity < ?', [time() - $max_lifetime])->rowCount();
    }

    private function oldest(): int
    {
        return time() - (int) ini_get('session.gc_maxlifetime');
    }

    private function run(string $sql, array $values): \PDOStatement
    {
        $query = Database::connection()->prepare($sql);
        $query->execute($values);
        return $query;
    }
}
