<?php
/** MODEL User: akses tabel users. */
class User extends Model
{
    public static function findByUsername(string $username): ?array
    {
        $st = self::db()->prepare('SELECT id, username, name, password_hash FROM users WHERE username = :u LIMIT 1');
        $st->execute([':u' => $username]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function create(string $username, string $name, string $password): int
    {
        $st = self::db()->prepare('INSERT INTO users (username, name, password_hash) VALUES (:u, :n, :h)');
        $st->execute([':u' => $username, ':n' => $name, ':h' => password_hash($password, PASSWORD_DEFAULT)]);
        return (int) self::db()->lastInsertId();
    }
}
