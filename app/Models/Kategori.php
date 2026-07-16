<?php
class Kategori extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM kategori ORDER BY nama_kategori ASC')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM kategori WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $nama): int
    {
        $stmt = $this->db->prepare('INSERT INTO kategori (nama_kategori) VALUES (?)');
        $stmt->execute([$nama]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $nama): void
    {
        $stmt = $this->db->prepare('UPDATE kategori SET nama_kategori = ? WHERE id = ?');
        $stmt->execute([$nama, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM kategori WHERE id = ?');
        $stmt->execute([$id]);
    }
}
