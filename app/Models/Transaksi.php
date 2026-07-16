<?php
class Transaksi extends Model
{
    public function create(int $listingId, int $buyerId, string $buktiBayar, ?int $metodeId = null, ?string $metodeSnapshot = null): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO transaksi (listing_id, buyer_id, bukti_bayar, metode_pembayaran_id, metode_pembayaran_snapshot, status) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$listingId, $buyerId, $buktiBayar, $metodeId, $metodeSnapshot, 'menunggu']);
        return (int) $this->db->lastInsertId();
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT t.*, l.nama_barang, l.harga, l.user_id AS penjual_id, l.foto,
                       buyer.nama AS nama_buyer, penjual.nama AS nama_penjual
                FROM transaksi t
                JOIN listing_barang l ON t.listing_id = l.id
                JOIN users buyer ON t.buyer_id = buyer.id
                JOIN users penjual ON l.user_id = penjual.id
                WHERE t.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByPenjual(int $penjualId): array
    {
        $sql = "SELECT t.*, l.nama_barang, l.harga, buyer.nama AS nama_buyer
                FROM transaksi t
                JOIN listing_barang l ON t.listing_id = l.id
                JOIN users buyer ON t.buyer_id = buyer.id
                WHERE l.user_id = ?
                ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$penjualId]);
        return $stmt->fetchAll();
    }

    public function findByBuyer(int $buyerId): array
    {
        $sql = "SELECT t.*, l.nama_barang, l.harga, penjual.nama AS nama_penjual
                FROM transaksi t
                JOIN listing_barang l ON t.listing_id = l.id
                JOIN users penjual ON l.user_id = penjual.id
                WHERE t.buyer_id = ?
                ORDER BY t.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$buyerId]);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->db->prepare('UPDATE transaksi SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
    }

    public function all(): array
    {
        $sql = "SELECT t.*, l.nama_barang, buyer.nama AS nama_buyer, penjual.nama AS nama_penjual
                FROM transaksi t
                JOIN listing_barang l ON t.listing_id = l.id
                JOIN users buyer ON t.buyer_id = buyer.id
                JOIN users penjual ON l.user_id = penjual.id
                ORDER BY t.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }
}
