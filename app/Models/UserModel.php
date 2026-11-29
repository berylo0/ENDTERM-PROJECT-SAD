<?php

namespace App\Models;

use PDO;

class UserModel
{
    /**
     * Allowed columns for updates. Password is handled separately
     * because it is optional on update.
     */
    private const UPDATABLE = ['name', 'email', 'role', 'is_active'];

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Find a single user by email address.
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $row === false ? null : $row;
    }

    /**
     * Find a single user by primary key.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $row === false ? null : $row;
    }

    /**
     * All users, ordered alphabetically.
     * Returns only safe columns: id, name, username, email, role, is_active, created_at
     * Never returns password hashes
     */
    public function all(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, name, email as username, role, is_active as status, created_at 
             FROM users ORDER BY name ASC'
        );

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Alias for all() - returns all users (alias for compatibility)
     * Returns only safe columns: id, name, username, email, role, is_active, created_at
     */
    public function findAll(): array
    {
        return $this->all();
    }

    /**
     * Insert a new user. Password must already be hashed by the caller.
     */
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO users (name, email, password, role)
             VALUES (:name, :email, :password, :role)'
        );

        $stmt->execute([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'role'     => $data['role'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Update a user. Only name, email, role, is_active and (optionally)
     * password are writable; the query is built dynamically from the
     * keys actually present in $data.
     */
    public function update(int $id, array $data): void
    {
        $fields = [];
        $params = ['id' => $id];

        foreach (self::UPDATABLE as $column) {
            if (\array_key_exists($column, $data)) {
                $fields[]           = "{$column} = :{$column}";
                $params[$column]    = $data[$column];
            }
        }

        if (\array_key_exists('password', $data) && $data['password'] !== '') {
            $fields[]           = 'password = :password';
            $params['password'] = $data['password'];
        }

        if ($fields === []) {
            return;
        }

        $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
    }
}
