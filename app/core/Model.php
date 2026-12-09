<?php
/** Induk semua Model: menyediakan akses ke database. */
abstract class Model
{
    protected static function db(): PDO
    {
        return Database::pdo();
    }
}
