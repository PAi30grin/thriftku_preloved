<?php
class Listing extends Model
{
    public function allApproved(): array
    {
        $sql = "SELECT l.*, k.nama_kategori, u.nama AS nama_penjual
                FROM listing_barang l
                JOIN kategori k ON l.kategori_id = k.id
                JOIN users u ON l.user_id = u.id
                WHERE l.status = 'approved'
                ORDER BY l.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function allWithRelasi(): array
    {
        $sql = "SELECT l.*, k.nama_kategori, u.nama AS nama_penjual
                FROM listing_barang l
                JOIN kategori k ON l.kategori_id = k.id
                JOIN users u ON l.user_id = u.id
                ORDER BY l.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT l.*, k.nama_kategori FROM listing_barang l
             JOIN kategori k ON l.kategori_id = k.id
             WHERE l.user_id = ? ORDER BY l.created_at DESC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT l.*, k.nama_kategori, u.nama AS nama_penjual, u.id AS penjual_id
                FROM listing_barang l
                JOIN kategori k ON l.kategori_id = k.id
                JOIN users u ON l.user_id = u.id
                WHERE l.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO listing_barang (user_id, kategori_id, nama_barang, deskripsi, harga, kondisi, foto, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['user_id'], $data['kategori_id'], $data['nama_barang'],
            $data['deskripsi'], $data['harga'], $data['kondisi'],
            $data['foto'], $data['status'] ?? 'pending',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db->prepare(
            'UPDATE listing_barang SET kategori_id=?, nama_barang=?, deskripsi=?, harga=?, kondisi=? WHERE id=?'
        );
        $stmt->execute([
            $data['kategori_id'], $data['nama_barang'], $data['deskripsi'],
            $data['harga'], $data['kondisi'], $id,
        ]);
    }

    public function updateFoto(int $id, string $foto): void
    {
        $stmt = $this->db->prepare('UPDATE listing_barang SET foto = ? WHERE id = ?');
        $stmt->execute([$foto, $id]);
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE listing_barang SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM listing_barang WHERE id = ?');
        $stmt->execute([$id]);
    }
}