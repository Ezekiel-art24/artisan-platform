<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Core\Database;

function ask(string $label): string
{
    echo "$label: ";
    return trim((string) fgets(STDIN));
}

$name = ask('Name');
$email = strtolower(ask('Email'));
$password = ask('Password (8 characters or more, visible while typing)');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
    fwrite(STDERR, "Not created: enter a name, a valid email and a password of 8 characters or more.\n");
    exit(1);
}

try {
    $statement = Database::connection()->prepare(
        "INSERT INTO users (name, email, password_hash, role, consented_at) VALUES (?, ?, ?, 'admin', NOW())"
    );
    $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
    echo "Administrator created.\n";
} catch (PDOException $e) {
    $duplicate = ($e->errorInfo[1] ?? 0) === 1062;
    fwrite(STDERR, $duplicate ? "That email already has an account.\n" : 'Database error: ' . $e->getMessage() . "\n");
    exit(1);
}
