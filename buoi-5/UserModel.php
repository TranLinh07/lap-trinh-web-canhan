<?php
class UserModel
{
    private PDO $pdo;

    public function __construct()
    {
        $dsn = 'mysql:host=127.0.0.1;port=3307;dbname=quizz_btl;charset=utf8mb4';
        try {
            $this->pdo = new PDO($dsn, 'root', '', [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('Lỗi kết nối CSDL: ' . htmlspecialchars($e->getMessage()));
        }
    }

    public function getAll(string $keyword = ''): array
    {
        if ($keyword !== '') {
            $stmt = $this->pdo->prepare(
                'SELECT id, full_name, email, created_at FROM users WHERE full_name LIKE ? OR email LIKE ? ORDER BY id DESC'
            );
            $like = "%{$keyword}%";
            $stmt->execute([$like, $like]);
            return $stmt->fetchAll();
        }
        $stmt = $this->pdo->prepare('SELECT id, full_name, email, created_at FROM users ORDER BY id DESC');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, full_name, email FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function emailExists(string $email, int $excludeId = 0): bool
    {
        $stmt = $this->pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
        $stmt->execute([$email, $excludeId]);
        return (bool)$stmt->fetch();
    }

    public function create(string $name, string $email, string $password): void
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $hash]);
    }

    public function update(int $id, string $name, string $email, string $password = ''): void
    {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare('UPDATE users SET full_name = ?, email = ?, password_hash = ? WHERE id = ?');
            $stmt->execute([$name, $email, $hash, $id]);
        } else {
            $stmt = $this->pdo->prepare('UPDATE users SET full_name = ?, email = ? WHERE id = ?');
            $stmt->execute([$name, $email, $id]);
        }
    }

    public function deleteById(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
    }
}
