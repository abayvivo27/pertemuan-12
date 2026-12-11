<?php

declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

class Buku
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, kode, judul, penulis, tahun_terbit, stok FROM buku ORDER BY id DESC'
        );

        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, kode, judul, penulis, tahun_terbit, stok FROM buku WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    /**
     * @param array{kode: string, judul: string, penulis: string, tahun_terbit: int, stok: int} $data
     */
    public function insert(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO buku (kode, judul, penulis, tahun_terbit, stok)
             VALUES (:kode, :judul, :penulis, :tahun_terbit, :stok)'
        );

        return $stmt->execute([
            ':kode' => $data['kode'],
            ':judul' => $data['judul'],
            ':penulis' => $data['penulis'],
            ':tahun_terbit' => $data['tahun_terbit'],
            ':stok' => $data['stok'],
        ]);
    }

    /**
     * @param array{kode: string, judul: string, penulis: string, tahun_terbit: int, stok: int} $data
     */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE buku
             SET kode = :kode,
                 judul = :judul,
                 penulis = :penulis,
                 tahun_terbit = :tahun_terbit,
                 stok = :stok
             WHERE id = :id'
        );

        return $stmt->execute([
            ':id' => $id,
            ':kode' => $data['kode'],
            ':judul' => $data['judul'],
            ':penulis' => $data['penulis'],
            ':tahun_terbit' => $data['tahun_terbit'],
            ':stok' => $data['stok'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM buku WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }
}
