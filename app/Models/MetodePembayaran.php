<?php
class MetodePembayaran extends Model
{
    public function findByUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM metode_pembayaran WHERE user_id = ? ORDER BY created_at DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM metode_pembayaran WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO metode_pembayaran (user_id, jenis, penyedia, nomor_tujuan, atas_nama) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['user_id'],
            $data['jenis'],
            $data['penyedia'],
            $data['nomor_tujuan'],
            $data['atas_nama'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id, int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM metode_pembayaran WHERE id = ? AND user_id = ?');
        $stmt->execute([$id, $userId]);
    }
}
